<?php

namespace Tests\Feature;

use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DeleteTaskTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_task_can_be_deleted_only_by_its_owner(): void
    {
        $ownedTask = Task::create([
            'owner' => 'owner-a',
            'title' => 'Tugas sendiri',
            'est' => 15,
        ]);
        $otherTask = Task::create([
            'owner' => 'owner-b',
            'title' => 'Tugas orang lain',
            'est' => 20,
        ]);

        $this->withSession(['owner' => 'owner-a'])
            ->deleteJson('/tasks/'.$ownedTask->id)
            ->assertOk()
            ->assertJsonPath('tasks', []);

        $this->assertDatabaseMissing('tasks', ['id' => $ownedTask->id]);

        $this->withSession(['owner' => 'owner-a'])
            ->deleteJson('/tasks/'.$otherTask->id)
            ->assertNotFound();

        $this->assertDatabaseHas('tasks', ['id' => $otherTask->id]);
    }

    public function test_deleting_a_completed_task_preserves_pet_progress(): void
    {
        $task = Task::create([
            'owner' => 'owner-a',
            'title' => 'Tugas selesai',
            'est' => 15,
            'done' => true,
        ]);

        $this->withSession(['owner' => 'owner-a'])
            ->deleteJson('/tasks/'.$task->id)
            ->assertOk()
            ->assertJsonPath('progress', 1)
            ->assertJsonPath('tasks', []);

        $this->getJson('/state')
            ->assertOk()
            ->assertJsonPath('progress', 1);
    }
}
