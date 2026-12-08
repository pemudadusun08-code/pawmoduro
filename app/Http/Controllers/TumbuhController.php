<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class TumbuhController extends Controller
{
    public function index()
    {
        return view('tumbuh');
    }

    public function state(Request $request)
    {
        $owner = $this->owner($request);

        return [
            'pet' => $request->session()->get('pet'),
            'name' => $request->session()->get('pet_name'),
            'user_name' => $request->session()->get('user_name'),
            'progress' => Task::where('owner', $owner)->where('done', true)->count()
                + $request->session()->get('deleted_completed_tasks', 0),
            'tasks' => Task::where('owner', $owner)
                ->orderBy('done')->orderByDesc('created_at')->orderBy('id')
                ->get(['id', 'title', 'est', 'done']),
        ];
    }

    public function pet(Request $request)
    {
        $data = $request->validate([
            'pet' => 'required|in:plant,cat,cactus,sunflower,monstera,rabbit,turtle',
            'name' => 'nullable|string|max:20',
        ]);
        $request->session()->put('pet', $data['pet']);

        if (! empty($data['name'])) {
            $request->session()->put('pet_name', $data['name']);
        }

        return ['ok' => true];
    }

    public function welcome(Request $request)
    {
        $name = trim($request->validate(['name' => 'required|string|max:30'])['name']);
        $request->session()->put('user_name', $name);

        return ['ok' => true, 'name' => $name];
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'tasks' => 'required|array|max:8',
            'tasks.*.title' => 'required|string|max:200',
            'tasks.*.est' => 'required|integer|min:1|max:600',
        ]);
        $owner = $this->owner($request);

        foreach ($data['tasks'] as $task) {
            Task::create(['owner' => $owner, 'title' => $task['title'], 'est' => $task['est']]);
        }

        return $this->state($request);
    }

    public function done(Request $request, int $id)
    {
        Task::where('owner', $this->owner($request))->findOrFail($id)->update(['done' => true]);

        return $this->state($request);
    }

    public function destroy(Request $request, int $id)
    {
        $task = Task::where('owner', $this->owner($request))->findOrFail($id);

        if ($task->done) {
            $request->session()->increment('deleted_completed_tasks');
        }

        $task->delete();

        return $this->state($request);
    }

    public function generate(Request $request)
    {
        $text = $request->validate(['text' => 'required|string|max:2000'])['text'];
        $key = config('tumbuh.api_key');

        if (! $key) {
            return ['demo' => true, 'tasks' => $this->demoTasks($text)];
        }

        $response = Http::withHeaders(['x-api-key' => $key, 'anthropic-version' => '2023-06-01'])
            ->timeout(60)
            ->post('https://api.anthropic.com/v1/messages', [
                'model' => config('tumbuh.model'),
                'max_tokens' => 4000,
                'system' => 'Kamu asisten perencana untuk orang dengan ADHD. Ubah cerita pengguna menjadi to-do list berbahasa Indonesia. '
                    .'Pahami maksudnya, jangan sekadar memotong kalimat. Abaikan curhatan yang bukan tugas. '
                    .'Pecah tugas besar menjadi langkah kecil yang konkret, diawali kata kerja, urut sesuai prioritas, maksimal 8 butir. '
                    .'est adalah perkiraan menit (bilangan bulat). Balas HANYA JSON: {"tasks":[{"title":"...","est":15}]}',
                'messages' => [['role' => 'user', 'content' => $text]],
            ]);

        if ($response->failed()) {
            report(new \RuntimeException('Anthropic API '.$response->status().': '.$response->body()));

            return response()->json(['message' => 'AI sedang tidak bisa dihubungi. Cek API key dan log Laravel.'], 502);
        }

        $answer = collect($response->json('content'))->where('type', 'text')->implode('text', '');
        preg_match('/\{.*\}/s', $answer, $match);
        $json = json_decode($match[0] ?? '', true);

        $tasks = collect($json['tasks'] ?? [])
            ->filter(fn ($t) => is_array($t) && ! empty($t['title']))
            ->take(8)
            ->map(fn ($t) => [
                'title' => Str::limit((string) $t['title'], 190),
                'est' => min(600, max(1, (int) ($t['est'] ?? 20))),
            ])
            ->values();

        return ['tasks' => $tasks];
    }

    // Mode demo tanpa API key: mencocokkan kata kunci dengan contoh langkah kecil.
    // Ini simulasi untuk prototype, bukan AI. Tambah baris di $recipes untuk kegiatan lain.
    private function demoTasks(string $text): array
    {
        $recipes = [
            'makalah|laporan|skripsi|esai|artikel' => [['Buka dokumen dan baca ketentuannya', 5], ['Cari 3 sumber referensi', 20], ['Susun kerangka tulisan', 15], ['Tulis bagian pertama', 25]],
            'presentasi|ppt|slide' => [['Tentukan 3 poin utama', 10], ['Buat slide kasar', 25], ['Latihan presentasi sekali', 15]],
            'ujian|\buts\b|\buas\b|kuis|belajar' => [['Pilih satu materi dulu', 5], ['Baca dan catat poin penting', 25], ['Kerjakan latihan soal', 25]],
            'koding|ngoding|coding|program|website|aplikasi' => [['Tulis satu fitur yang mau dikerjakan', 5], ['Kodekan fitur itu', 40], ['Tes dan catat error', 15]],
            'lapar|makan|sarapan' => [['Siapkan makanan', 15], ['Makan tanpa buka HP', 15]],
            'masak' => [['Siapkan bahan masakan', 10], ['Masak', 25]],
            'cuci (?:piring|gelas)' => [['Cuci piring', 15]],
            'cuci (?:baju|pakaian)|laundry|nyuci' => [['Kumpulkan dan pisahkan baju kotor', 5], ['Cuci baju', 25], ['Jemur baju', 10]],
            'beres|rapi|bersih|nyapu|sapu|\bpel\b|ngepel' => [['Buang sampah yang kelihatan', 5], ['Rapikan satu area dulu', 15], ['Sapu lantai', 10]],
            'e-?mail|surel|dosen' => [['Tulis balasan singkat', 10], ['Cek sekali lalu kirim', 5]],
            'mandi' => [['Siapkan handuk lalu mandi', 15]],
            'olahraga|lari|jogging|senam' => [['Pakai baju dan sepatu olahraga', 5], ['Olahraga ringan', 20]],
            'belanja' => [['Tulis daftar belanja', 5], ['Pergi belanja', 30]],
            'ngantuk|capek|cape|lelah|pusing|stres' => [['Istirahat sebentar tanpa HP', 10], ['Minum segelas air', 2]],
        ];

        // Kata pengisi dan perasaan umum yang bukan tugas.
        $filler = '/\b(?:aku|saya|gue|gw|harus|mau|pengen|ingin|perlu|juga|banget|nih|deh|dong|sih|ya|hari ini|besok|nanti|bingung|males|malas|deadline)\b/iu';
        $parts = preg_split('/[,.;!?\n]+|\b(?:terus|trus|lalu|dan|sama|habis itu|abis itu|kemudian|tapi|setelah itu)\b/iu', mb_strtolower($text));
        $tasks = [];

        foreach ($parts as $part) {
            $clean = trim(preg_replace(['/\s+/u', $filler, '/\s+/u'], [' ', '', ' '], $part));

            if (mb_strlen($clean) < 3) {
                continue;
            }

            $steps = null;
            foreach ($recipes as $pattern => $recipe) {
                if (preg_match('/'.$pattern.'/iu', $clean)) {
                    $steps = $recipe;
                    break;
                }
            }

            foreach ($steps ?? [[Str::ucfirst($clean), 20]] as [$title, $est]) {
                $tasks[$title] = ['title' => Str::limit($title, 190), 'est' => $est];
            }
        }

        return array_slice(array_values($tasks), 0, 8);
    }

    private function owner(Request $request): string
    {
        if (! $request->session()->has('owner')) {
            $request->session()->put('owner', (string) Str::uuid());
        }

        return $request->session()->get('owner');
    }
}