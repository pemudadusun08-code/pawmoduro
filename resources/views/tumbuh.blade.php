<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Tumbuh Teman Fokus</title>
</head>
<body>
@verbatim
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Lexend:wght@400;500;600;700&display=swap">
<style>:root{color-scheme:light}body{margin:0;background:#E3ECE7}button{font-family:inherit;cursor:pointer}button:focus-visible,textarea:focus-visible{outline:3px solid #C9851A;outline-offset:2px}.pet-choice{transition:transform 150ms ease,box-shadow 150ms ease}.pet-choice:hover{transform:translateY(-2px);box-shadow:0 8px 20px rgba(36,92,80,.12)}.pet-choice:active{transform:scale(.99)}.header-action{transition:background-color 150ms ease,border-color 150ms ease,transform 150ms ease}.header-action:hover{background:#E7F1E9;border-color:#245C50}.header-action-strong:hover{background:#1E4F45;border-color:#1E4F45}.header-action:active{transform:translateY(1px)}.pet-walk{transform-box:fill-box;transform-origin:50% 100%;animation:pet-walk 900ms ease-in-out infinite}.pet-step-a,.pet-step-b{transform-box:fill-box;transform-origin:50% 0%;animation:pet-step 900ms ease-in-out infinite}.pet-step-b{animation-delay:-450ms}.plant-sway{transform-box:fill-box;transform-origin:50% 100%;animation:plant-sway 3.2s ease-in-out infinite}@keyframes pet-walk{0%,100%{transform:translateY(0) rotate(0)}25%{transform:translateY(-2px) rotate(1deg)}50%{transform:translateY(0) rotate(0)}75%{transform:translateY(-2px) rotate(-1deg)}}@keyframes pet-step{0%,100%{transform:rotate(7deg)}50%{transform:rotate(-7deg)}}@keyframes plant-sway{0%,100%{transform:rotate(0)}25%{transform:rotate(-2deg)}50%{transform:rotate(0)}75%{transform:rotate(2deg)}}@media(prefers-reduced-motion:reduce){.pet-choice,.header-action{transition:none}.pet-walk,.pet-step-a,.pet-step-b,.plant-sway{animation:none}}</style>
<div id="app"></div>
<template id="tpl">
<div style="width: 100%; max-width: 480px; margin: 0 auto; height: 100dvh; box-sizing: border-box; position: relative; overflow: hidden; background: #F2F6F3; color: #1E2E2B; font-family: Lexend, system-ui, sans-serif; font-size: 16px; line-height: 1.5; letter-spacing: 0.01em">

<sc-if value="{{ isLoading }}">
<div style="height: 100dvh; box-sizing: border-box; display: flex; align-items: center; justify-content: center; padding: 24px; text-align: center">
<p role="status" style="margin: 0; color: #4A5D59">Menyiapkan ruang fokusmu...</p>
</div>
</sc-if>

<sc-if value="{{ isWelcome }}">
<div style="height: 100dvh; box-sizing: border-box; overflow-y: auto; padding: 32px 22px 28px; display: flex; flex-direction: column">
<span style="align-self: flex-start; border-radius: 99px; padding: 8px 14px; background: #DDEBE3; color: #245C50; font-size: 12px; font-weight: 700; letter-spacing: .06em">RUANG KECIL UNTUK MULAI</span>
<div style="align-self: center; width: 132px; height: 132px; margin-top: 42px; display: flex; align-items: center; justify-content: center; border-radius: 42px; background: #DDEBE3">
<svg width="92" height="92" viewBox="0 0 100 100" role="img" aria-label="Tunas kecil tumbuh">
<path d="M50 72V43" stroke="#2F6F4F" stroke-width="7" stroke-linecap="round"></path>
<path d="M49 55C29 56 23 43 28 31C41 31 51 39 49 55Z" fill="#6DB287"></path>
<path d="M51 47C52 29 66 23 77 29C76 43 66 51 51 47Z" fill="#4E9A6E"></path>
<path d="M34 73H66L62 91H38Z" fill="#7C8FC0"></path>
<path d="M30 70H70V77H30Z" fill="#5F72A6"></path>
<path d="M19 26L21 19M16 22L24 23M81 63L83 56M79 60L87 61" stroke="#C9851A" stroke-width="3" stroke-linecap="round"></path>
</svg>
</div>
<sc-if value="{{ hasWelcomeName }}">
<div style="margin-top: 28px; text-align: center">
<h1 style="margin: 0; font-size: 30px; line-height: 1.2">Selamat datang, {{ userName }}!</h1>
<p style="margin: 12px 0 0; color: #4A5D59; line-height: 1.6">Senang kamu di sini. Nggak harus mengerjakan semuanya sekaligus—kita mulai dari satu langkah kecil.</p>
</div>
<button onClick="{{ continueWelcome }}" style="width: 100%; min-height: 58px; margin-top: 28px; border: 0; border-radius: 18px; background: #245C50; color: #FFFFFF; font-size: 17px; font-weight: 700">{{ continueWelcomeLabel }}</button>
</sc-if>
<sc-if value="{{ needsWelcomeName }}">
<div style="margin-top: 28px">
<h1 style="margin: 0; font-size: 30px; line-height: 1.2">Halo! Kenalan dulu, yuk.</h1>
<p style="margin: 12px 0 0; color: #4A5D59; line-height: 1.6">Nama panggilanmu siapa? Biar kami bisa menyapamu dengan hangat.</p>
</div>
<form onSubmit="{{ saveWelcome }}" style="margin-top: 22px; display: flex; flex-direction: column; gap: 12px">
<label for="welcome-name" style="font-size: 14px; font-weight: 600">Nama panggilan</label>
<input id="welcome-name" maxlength="30" required value="{{ welcomeDraft }}" onChange="{{ typeWelcomeName }}" placeholder="Contoh: Rani" style="width: 100%; min-height: 58px; box-sizing: border-box; border: 2px solid #B9D3C6; border-radius: 16px; padding: 0 16px; font-family: inherit; font-size: 17px; color: #1E2E2B">
<button type="submit" style="width: 100%; min-height: 58px; margin-top: 4px; border: 0; border-radius: 18px; background: #245C50; color: #FFFFFF; font-size: 17px; font-weight: 700">Kenalan yuk</button>
</form>
<sc-if value="{{ error }}"><p role="alert" style="margin: 12px 0 0; background: #FCEFD3; border-radius: 14px; padding: 10px 14px; font-size: 14px">{{ error }}</p></sc-if>
<div style="margin-top: auto; padding-top: 24px">
<p style="margin: 0; border-radius: 18px; padding: 14px 16px; background: #FCEFD3; color: #59451D; font-size: 14px; line-height: 1.5">Pelan-pelan saja. Istirahat juga bagian dari proses.</p>
</div>
</sc-if>
</div>
</sc-if>

<sc-if value="{{ isPick }}" hint-placeholder-val="{{ true }}">
<div style="height: 100dvh; box-sizing: border-box; overflow-y: auto; padding: 32px 20px 24px; display: flex; flex-direction: column">
<div style="display: flex; align-items: center; justify-content: space-between; gap: 8px">
<span style="display: inline-flex; align-items: center; gap: 8px; border-radius: 99px; padding: 7px 12px; background: #DDEBE3; color: #245C50; font-size: 12px; font-weight: 700; letter-spacing: .06em"><span style="display: inline-flex; width: 22px; height: 22px; align-items: center; justify-content: center; border-radius: 50%; background: #245C50; color: #FFFFFF">1</span> PILIH KATEGORI</span>
<sc-if value="{{ hasPet }}"><button onClick="{{ cancelPetChange }}" style="min-height: 44px; border: 0; background: none; color: #245C50; font-weight: 600">Batal</button></sc-if>
</div>
<div style="margin-top: 22px">
<h1 style="margin: 0; font-size: 30px; line-height: 1.2">Pilih teman fokusmu</h1>
<p style="margin: 10px 0 0; color: #4A5D59; line-height: 1.55">Pilih kategori dulu. Setelah itu, pilih jenis teman yang paling kamu suka.</p>
</div>
<div style="display: flex; flex-direction: column; gap: 14px; margin-top: 26px">
<button class="pet-choice" onClick="{{ pickPlant }}" style="width: 100%; min-height: 126px; box-sizing: border-box; display: flex; align-items: center; gap: 14px; border: 2px solid #B9D3C6; background: #FFFFFF; border-radius: 22px; padding: 16px; text-align: left; color: #1E2E2B">
<span aria-hidden="true" style="flex-shrink: 0; width: 68px; height: 68px; display: flex; align-items: center; justify-content: center; border-radius: 20px; background: #E7F1E9">
<svg width="48" height="48" viewBox="0 0 64 64" aria-hidden="true"><path d="M32 43V23" stroke="#2F6F4F" stroke-width="4" stroke-linecap="round"></path><path d="M31 34C17 35 12 25 16 17C26 17 33 24 31 34Z" fill="#6DB287"></path><path d="M33 28C34 15 44 11 51 15C51 25 44 31 33 28Z" fill="#4E9A6E"></path><path d="M21 43H43L40 58H24Z" fill="#7C8FC0"></path><path d="M18 42H46V47H18Z" fill="#5F72A6"></path></svg>
</span>
<span style="flex: 1; min-width: 0; display: flex; flex-direction: column; gap: 3px">
<span style="font-size: 20px; font-weight: 700">Tanaman</span>
<span style="color: #4A5D59; font-size: 14px; line-height: 1.4">Kaktus, bunga matahari, atau monstera.</span>
</span>
<span aria-hidden="true" style="flex-shrink: 0; color: #245C50; font-size: 28px; line-height: 1">›</span>
</button>
<button class="pet-choice" onClick="{{ pickAnimal }}" style="width: 100%; min-height: 126px; box-sizing: border-box; display: flex; align-items: center; gap: 14px; border: 2px solid #C3CFE6; background: #FFFFFF; border-radius: 22px; padding: 16px; text-align: left; color: #1E2E2B">
<span aria-hidden="true" style="flex-shrink: 0; width: 68px; height: 68px; display: flex; align-items: center; justify-content: center; border-radius: 20px; background: #E9EDF8">
<svg width="48" height="48" viewBox="0 0 64 64" aria-hidden="true"><circle cx="32" cy="39" r="13" fill="#8FA1CF"></circle><circle cx="15" cy="22" r="6" fill="#8FA1CF"></circle><circle cx="25" cy="13" r="6" fill="#8FA1CF"></circle><circle cx="39" cy="13" r="6" fill="#8FA1CF"></circle><circle cx="49" cy="22" r="6" fill="#8FA1CF"></circle></svg>
</span>
<span style="flex: 1; min-width: 0; display: flex; flex-direction: column; gap: 3px">
<span style="font-size: 20px; font-weight: 700">Hewan</span>
<span style="color: #4A5D59; font-size: 14px; line-height: 1.4">Kucing, kelinci, atau kura-kura.</span>
</span>
<span aria-hidden="true" style="flex-shrink: 0; color: #536B9A; font-size: 28px; line-height: 1">›</span>
</button>
</div>
<div style="margin-top: auto; padding-top: 24px">
<div style="display: flex; align-items: center; gap: 12px; border-radius: 18px; padding: 14px 16px; background: #FCEFD3; color: #59451D">
<span aria-hidden="true" style="flex-shrink: 0; width: 30px; height: 30px; display: flex; align-items: center; justify-content: center; border-radius: 50%; background: #F2B650; font-weight: 700">✓</span>
<span style="font-size: 14px; line-height: 1.45">Pelan-pelan saja. Satu tugas kecil sudah cukup untuk mulai.</span>
</div>
</div>
</div>
</sc-if>

<sc-if value="{{ isVariantPick }}" hint-placeholder-val="{{ false }}">
<div style="height: 100dvh; box-sizing: border-box; overflow-y: auto; padding: 24px 20px; display: flex; flex-direction: column">
<div style="display: flex; align-items: center; justify-content: space-between; gap: 8px">
<button onClick="{{ backToCategories }}" style="min-height: 44px; border: 0; background: none; color: #245C50; font-weight: 600; padding: 0">‹ Kembali</button>
<sc-if value="{{ hasPet }}"><button onClick="{{ cancelPetChange }}" style="min-height: 44px; border: 0; background: none; color: #245C50; font-weight: 600">Batal</button></sc-if>
</div>
<span style="align-self: flex-start; margin-top: 14px; display: inline-flex; align-items: center; gap: 8px; border-radius: 99px; padding: 7px 12px; background: #DDEBE3; color: #245C50; font-size: 12px; font-weight: 700; letter-spacing: .06em"><span style="display: inline-flex; width: 22px; height: 22px; align-items: center; justify-content: center; border-radius: 50%; background: #245C50; color: #FFFFFF">2</span> PILIH JENIS</span>
<div style="margin-top: 18px">
<h1 style="margin: 0; font-size: 28px; line-height: 1.2">{{ variantHeading }}</h1>
<p style="margin: 10px 0 0; color: #4A5D59; line-height: 1.5">{{ variantDescription }}</p>
</div>
<div style="display: flex; flex-direction: column; gap: 12px; margin-top: 22px">
<sc-for list="{{ variants }}" as="v">
<button class="pet-choice" onClick="{{ v.pick }}" style="width: 100%; min-height: 96px; box-sizing: border-box; display: flex; align-items: center; gap: 14px; border: 2px solid {{ v.border }}; background: #FFFFFF; border-radius: 20px; padding: 14px 16px; text-align: left; color: #1E2E2B">
<span aria-hidden="true" style="flex-shrink: 0; width: 58px; height: 58px; display: flex; align-items: center; justify-content: center; border-radius: 17px; background: {{ v.iconBg }}; font-size: 34px">{{ v.icon }}</span>
<span style="flex: 1; min-width: 0; display: flex; flex-direction: column; gap: 2px">
<span style="font-size: 18px; font-weight: 700">{{ v.title }}</span>
<span style="color: #4A5D59; font-size: 13px; line-height: 1.4">{{ v.description }}</span>
</span>
<span aria-hidden="true" style="flex-shrink: 0; color: #245C50; font-size: 26px; line-height: 1">›</span>
</button>
</sc-for>
</div>
<div style="margin-top: auto; padding-top: 20px">
<div style="display: flex; align-items: center; gap: 12px; border-radius: 18px; padding: 12px 14px; background: #FCEFD3; color: #59451D">
<span aria-hidden="true" style="flex-shrink: 0; width: 28px; height: 28px; display: flex; align-items: center; justify-content: center; border-radius: 50%; background: #F2B650; font-weight: 700">✓</span>
<span style="font-size: 14px; line-height: 1.45">Selesaikan 5 tugas untuk naik level. Istirahat tetap boleh.</span>
</div>
</div>
</div>
</sc-if>

<sc-if value="{{ isHome }}" hint-placeholder-val="{{ false }}">
<div style="height: 100dvh; display: flex; flex-direction: column">
<div style="padding: 20px 20px 12px; background: #DDEBE3; border-radius: 0 0 32px 32px; display: flex; flex-direction: column; align-items: center; gap: 4px">
<div style="align-self: stretch; display: flex; justify-content: space-between; align-items: center; gap: 8px; flex-wrap: wrap">
<div style="flex: 1; min-width: 0; display: flex; align-items: center; gap: 10px; flex-wrap: wrap"><h1 style="margin: 0; font-size: 20px; overflow-wrap: anywhere">{{ petName }}</h1><div style="display: flex; align-items: center; gap: 6px; flex-wrap: wrap">
<button class="header-action" onClick="{{ openName }}" aria-label="Ganti nama peliharaan" style="min-height: 44px; display: inline-flex; align-items: center; gap: 6px; border: 1px solid #B9D3C6; border-radius: 14px; background: #FFFFFF; padding: 0 11px; color: #245C50; font-size: 12px; font-weight: 600; white-space: nowrap">
<svg width="16" height="16" viewBox="0 0 20 20" aria-hidden="true"><path d="M4 13.5 13.8 3.7a1.8 1.8 0 0 1 2.5 0l.1.1a1.8 1.8 0 0 1 0 2.5L6.5 16.2 3 17zM11.8 5.7l2.5 2.5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"></path></svg>
<span>Ganti nama</span>
</button>
<button class="header-action header-action-strong" onClick="{{ changePet }}" aria-label="Ganti teman fokus" style="min-height: 44px; display: inline-flex; align-items: center; gap: 6px; border: 1px solid #245C50; border-radius: 14px; background: #245C50; padding: 0 11px; color: #FFFFFF; font-size: 12px; font-weight: 600; white-space: nowrap">
<svg width="16" height="16" viewBox="0 0 20 20" aria-hidden="true"><path d="M4 6h11l-2.5-2.5M16 14H5l2.5 2.5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"></path></svg>
<span>Ganti teman</span>
</button>
</div></div>
<span style="background: #FFFFFF; border-radius: 99px; padding: 4px 14px; font-size: 14px; font-weight: 600">Level {{ level }}</span>
</div>
<sc-if value="{{ isSunflower }}" hint-placeholder-val="{{ true }}">
<svg width="200" height="170" viewBox="0 0 200 170" role="img" aria-label="Tanaman peliharaanmu">
<g transform="{{ plantScale }}">
<g class="plant-sway">
<path d="M100 122 L100 {{ stemTop }}" stroke="#2F6F4F" stroke-width="7" stroke-linecap="round" fill="none"></path>
<path d="M100 108 C70 110 60 92 62 84 C82 80 98 92 100 108Z" fill="#4E9A6E"></path>
<path d="M100 100 C130 102 142 84 138 74 C116 72 102 84 100 100Z" fill="#6DB287"></path>
<g opacity="{{ s1 }}"><path d="M100 78 C74 78 64 62 66 54 C86 50 98 62 100 78Z" fill="#6DB287"></path></g>
<g opacity="{{ s2 }}"><path d="M100 64 C126 64 136 48 134 40 C114 36 102 48 100 64Z" fill="#4E9A6E"></path></g>
<g opacity="{{ s3 }}"><circle cx="100" cy="30" r="8" fill="#F2B650"></circle><path d="M92 37 100 32 108 37" stroke="#4E9A6E" stroke-width="3" fill="none" stroke-linecap="round"></path></g>
<g opacity="{{ s4 }}" fill="#F2B650"><circle cx="100" cy="20" r="11"></circle><circle cx="86" cy="31" r="11"></circle><circle cx="114" cy="31" r="11"></circle><circle cx="92" cy="46" r="11"></circle><circle cx="108" cy="46" r="11"></circle><circle cx="100" cy="34" r="9" fill="#8A5A12"></circle></g>
</g>
<path d="M62 120 H138 L128 166 H72Z" fill="#7C8FC0"></path>
<rect x="56" y="114" width="88" height="14" rx="6" fill="#5F72A6"></rect>
</g>
</svg>
</sc-if>
<sc-if value="{{ isCactus }}">
<svg width="200" height="170" viewBox="0 0 200 170" role="img" aria-label="Kaktus peliharaanmu">
<g transform="{{ plantScale }}">
<g class="plant-sway">
<path d="M100 120 L100 {{ stemTop }}" stroke="#4E9A6E" stroke-width="18" stroke-linecap="round"></path>
<sc-if value="{{ s1 }}"><path d="M91 91 H78 V76 C78 68 90 68 90 76 V82" stroke="#4E9A6E" stroke-width="11" fill="none" stroke-linecap="round" stroke-linejoin="round"></path></sc-if>
<sc-if value="{{ s2 }}"><path d="M109 78 H123 V65 C123 57 111 57 111 65 V70" stroke="#6DB287" stroke-width="11" fill="none" stroke-linecap="round" stroke-linejoin="round"></path></sc-if>
<sc-if value="{{ s3 }}"><circle cx="90" cy="55" r="5" fill="#F2B650"></circle><circle cx="110" cy="49" r="5" fill="#F2B650"></circle></sc-if>
<sc-if value="{{ s4 }}"><g fill="#F2B650"><circle cx="100" cy="27" r="9"></circle><circle cx="90" cy="38" r="9"></circle><circle cx="110" cy="38" r="9"></circle><circle cx="100" cy="38" r="6" fill="#8A5A12"></circle></g></sc-if>
</g>
<path d="M62 120 H138 L128 166 H72Z" fill="#7C8FC0"></path><rect x="56" y="114" width="88" height="14" rx="6" fill="#5F72A6"></rect>
</g>
</svg>
</sc-if>
<sc-if value="{{ isMonstera }}">
<svg width="200" height="170" viewBox="0 0 200 170" role="img" aria-label="Monstera peliharaanmu">
<g transform="{{ plantScale }}">
<g class="plant-sway">
<path d="M100 122 L100 {{ stemTop }}" stroke="#2F6F4F" stroke-width="7" stroke-linecap="round"></path>
<path d="M100 112 C72 114 60 96 64 84 C80 82 96 94 100 112Z" fill="#4E9A6E"></path>
<sc-if value="{{ s1 }}"><path d="M100 96 C126 98 140 80 136 68 C118 66 104 78 100 96Z" fill="#6DB287"></path></sc-if>
<sc-if value="{{ s2 }}"><path d="M100 76 C74 76 63 58 68 47 C84 46 98 58 100 76Z" fill="#6DB287"></path></sc-if>
<sc-if value="{{ s3 }}"><path d="M100 67 C82 68 75 54 80 46 C91 48 99 56 100 67Z" fill="#4E9A6E"></path></sc-if>
<sc-if value="{{ s4 }}"><path d="M100 60 C126 60 138 43 133 32 C116 31 103 43 100 60Z" fill="#4E9A6E"></path><path d="M124 38 L117 48 M124 38 L129 48" stroke="#DDEBE3" stroke-width="3" stroke-linecap="round"></path></sc-if>
</g>
<path d="M62 120 H138 L128 166 H72Z" fill="#7C8FC0"></path><rect x="56" y="114" width="88" height="14" rx="6" fill="#5F72A6"></rect>
</g>
</svg>
</sc-if>
<sc-if value="{{ isCat }}" hint-placeholder-val="{{ false }}">
<svg width="200" height="170" viewBox="0 0 200 170" role="img" aria-label="Kucing peliharaanmu">
<g transform="{{ petScale }}">
<g class="pet-walk">
<path d="M138 150 C176 150 176 110 160 104" stroke="#7C8FC0" stroke-width="13" fill="none" stroke-linecap="round"></path>
<ellipse class="pet-step-a" cx="76" cy="157" rx="12" ry="7" fill="#8FA1CF"></ellipse><ellipse class="pet-step-b" cx="124" cy="157" rx="12" ry="7" fill="#8FA1CF"></ellipse>
<ellipse cx="100" cy="128" rx="46" ry="36" fill="#8FA1CF"></ellipse>
<path d="M62 62 L64 22 L92 46Z M138 62 L136 22 L108 46Z" fill="#8FA1CF"></path>
<circle cx="100" cy="76" r="42" fill="#8FA1CF"></circle>
<circle cx="84" cy="72" r="5" fill="#1E2E2B"></circle><circle cx="116" cy="72" r="5" fill="#1E2E2B"></circle>
<path d="M90 88 Q95 95 100 88 Q105 95 110 88" stroke="#1E2E2B" stroke-width="3" fill="none" stroke-linecap="round"></path>
<g opacity="{{ s1 }}"><rect x="66" y="108" width="68" height="14" rx="7" fill="#F2B650"></rect><rect x="112" y="114" width="14" height="30" rx="7" fill="#F2B650"></rect></g>
<g opacity="{{ s2 }}"><circle cx="100" cy="116" r="7" fill="#FCEFD3" stroke="#C9851A" stroke-width="2"></circle></g>
<g opacity="{{ s3 }}"><path d="M61 53 65 45 69 53 77 57 69 61 65 69 61 61 53 57Z M131 66 134 60 137 66 143 69 137 72 134 78 131 72 125 69Z" fill="#F2B650"></path></g>
<g opacity="{{ s4 }}"><path d="M80 36 L82 12 L92 24 L100 8 L108 24 L118 12 L120 36Z" fill="#F2B650"></path></g>
</g>
</g>
</svg>
</sc-if>
<sc-if value="{{ isRabbit }}">
<svg width="200" height="170" viewBox="0 0 200 170" role="img" aria-label="Kelinci peliharaanmu">
<g transform="{{ petScale }}">
<g class="pet-walk">
<ellipse class="pet-step-a" cx="78" cy="157" rx="11" ry="7" fill="#E8DCCB"></ellipse><ellipse class="pet-step-b" cx="122" cy="157" rx="11" ry="7" fill="#E8DCCB"></ellipse>
<ellipse cx="100" cy="128" rx="43" ry="33" fill="#E8DCCB"></ellipse>
<path d="M73 56 C62 11 76 5 88 47 M112 47 C124 5 138 11 127 56" fill="#E8DCCB" stroke="#D8C6B0" stroke-width="3"></path>
<path d="M78 44 C72 17 78 16 82 45 M118 45 C122 16 128 17 122 44" fill="#E8A6A1"></path>
<circle cx="100" cy="78" r="39" fill="#E8DCCB"></circle>
<circle cx="86" cy="74" r="4" fill="#1E2E2B"></circle><circle cx="114" cy="74" r="4" fill="#1E2E2B"></circle>
<ellipse cx="100" cy="87" rx="5" ry="4" fill="#C9858A"></ellipse><path d="M94 94 Q100 100 106 94" stroke="#1E2E2B" stroke-width="2.5" fill="none" stroke-linecap="round"></path>
<g opacity="{{ s1 }}"><path d="M84 107 H116 L111 115 H89Z" fill="#F2B650"></path></g>
<g opacity="{{ s2 }}"><path d="M90 41 Q100 33 110 41 L100 49Z" fill="#C9858A"></path><circle cx="90" cy="41" r="4" fill="#F2B650"></circle><circle cx="110" cy="41" r="4" fill="#F2B650"></circle></g>
<g opacity="{{ s3 }}"><path d="M100 107 102 112 108 112 103 116 105 122 100 118 95 122 97 116 92 112 98 112Z" fill="#F2B650"></path></g>
<g opacity="{{ s4 }}"><circle cx="100" cy="39" r="7" fill="#F2B650"></circle><circle cx="91" cy="43" r="6" fill="#F2B650"></circle><circle cx="109" cy="43" r="6" fill="#F2B650"></circle></g>
</g>
</g>
</svg>
</sc-if>
<sc-if value="{{ isTurtle }}">
<svg width="200" height="170" viewBox="0 0 200 170" role="img" aria-label="Kura-kura peliharaanmu">
<g transform="{{ petScale }}">
<g class="pet-walk">
<ellipse cx="100" cy="112" rx="48" ry="34" fill="#6DB287" stroke="#2F6F4F" stroke-width="4"></ellipse>
<path d="M63 113 C66 82 83 68 100 68 C117 68 134 82 137 113Z" fill="#4E9A6E" stroke="#2F6F4F" stroke-width="4"></path>
<path d="M100 71 V111 M69 94 H131 M81 78 L92 94 L80 109 M119 78 L108 94 L120 109" stroke="#2F6F4F" stroke-width="3" fill="none"></path>
<circle cx="148" cy="105" r="23" fill="#8FC49A"></circle>
<circle cx="155" cy="99" r="3" fill="#1E2E2B"></circle><path d="M154 112 Q160 116 165 111" stroke="#1E2E2B" stroke-width="2" fill="none" stroke-linecap="round"></path>
<ellipse class="pet-step-a" cx="73" cy="143" rx="14" ry="8" fill="#6DB287"></ellipse><ellipse class="pet-step-b" cx="113" cy="143" rx="14" ry="8" fill="#6DB287"></ellipse>
<g opacity="{{ s1 }}"><path d="M127 86 Q140 80 151 88 L147 95 Q137 91 130 96Z" fill="#F2B650"></path></g>
<g opacity="{{ s2 }}"><circle cx="86" cy="91" r="5" fill="#F2B650"></circle><circle cx="114" cy="91" r="5" fill="#F2B650"></circle></g>
<g opacity="{{ s3 }}"><circle cx="96" cy="74" r="7" fill="#F2B650"></circle><circle cx="87" cy="78" r="6" fill="#F2B650"></circle><circle cx="105" cy="78" r="6" fill="#F2B650"></circle></g>
<g opacity="{{ s4 }}"><path d="M136 83 Q145 68 153 83 Q162 70 170 86" stroke="#F2B650" stroke-width="5" fill="none" stroke-linecap="round"></path></g>
</g>
</g>
</svg>
</sc-if>
<div style="align-self: stretch; height: 12px; background: #FFFFFF; border-radius: 99px; overflow: hidden"><div style="height: 12px; width: {{ xpWidth }}; background: #2F6F62; border-radius: 99px"></div></div>
<p style="margin: 0; font-size: 13px; color: #37504A">{{ xpText }}</p>
</div>

<div style="flex: 1; min-height: 0; overflow-y: auto; padding: 16px 20px; display: flex; flex-direction: column; gap: 10px">
<h2 style="margin: 0; font-size: 18px">Satu-satu aja</h2>
<sc-if value="{{ error }}"><p role="alert" style="margin: 0">{{ error }}</p></sc-if>
<sc-if value="{{ empty }}"><p style="margin: 0; color: #4A5D59">Belum ada tugas. Tulis sendiri atau cerita ke AI, yuk.</p></sc-if>
<sc-for list="{{ tasks }}" as="t" hint-placeholder-count="3">
<div style="flex-shrink: 0; display: flex; align-items: stretch; gap: 8px">
<button onClick="{{ t.open }}" style="flex: 1; min-width: 0; display: flex; align-items: center; gap: 14px; text-align: left; border: 2px solid {{ t.border }}; background: {{ t.bg }}; border-radius: 18px; padding: 14px 16px; color: #1E2E2B">
<span style="flex-shrink: 0; width: 28px; height: 28px; border-radius: 9px; border: 2px solid #2F6F62; background: {{ t.box }}; display: flex; align-items: center; justify-content: center">
<svg width="18" height="18" viewBox="0 0 18 18" aria-hidden="true"><path d="M3 9 L7.5 13.5 L15 5" stroke="#FFFFFF" stroke-width="3" fill="none" stroke-linecap="round" opacity="{{ t.tick }}"></path></svg>
</span>
<span style="display: flex; flex-direction: column">
<span style="font-weight: 500; text-decoration: {{ t.deco }}">{{ t.title }}</span>
<span style="font-size: 13px; color: #4A5D59">{{ t.meta }}</span>
</span>
</button>
<button onClick="{{ t.remove }}" aria-label="Hapus {{ t.title }}" style="flex-shrink: 0; min-height: 48px; align-self: center; border: 0; border-radius: 12px; background: #FCEFD3; padding: 0 12px; color: #7A351F; font-size: 14px; font-weight: 600">Hapus</button>
</div>
</sc-for>
</div>

<div style="padding: 12px 20px 20px; display: flex; flex-direction: column; gap: 10px">
<button onClick="{{ openManual }}" style="width: 100%; min-height: 64px; border-radius: 18px; font-size: 17px; font-weight: 600; line-height: 1.35; padding: 8px; border: 2px solid #245C50; background: #FFFFFF; color: #245C50">Tulis tugas sendiri<span style="display: block; font-size: 13px; font-weight: 400">Kalau kamu sudah tahu mau ngapain</span></button>
<button onClick="{{ openAI }}" style="width: 100%; min-height: 64px; border-radius: 18px; font-size: 17px; font-weight: 600; line-height: 1.35; padding: 8px; border: 0; background: #245C50; color: #FFFFFF">Cerita ke AI, buat to-do<span style="display: block; font-size: 13px; font-weight: 400">Kalau masih bingung mulai dari mana</span></button>
</div>
</div>
</sc-if>

<sc-if value="{{ isAI }}" hint-placeholder-val="{{ false }}">
<div style="height: 100dvh; box-sizing: border-box; padding: 20px; display: flex; flex-direction: column; gap: 14px">
<button onClick="{{ goHome }}" style="align-self: flex-start; min-height: 44px; border: 0; background: none; color: #245C50; font-weight: 600; padding: 0">Kembali</button>
<h1 style="margin: 0; font-size: 26px; line-height: 1.3">Mau ngerjain apa hari ini?</h1>
<p style="margin: 0; color: #4A5D59">Tulis berantakan juga nggak apa-apa.</p>
<label for="cerita" style="font-size: 14px; font-weight: 600">Ceritamu</label>
<textarea id="cerita" value="{{ text }}" onChange="{{ type }}" placeholder="Contoh: aku harus ngerjain laporan, terus cuci baju, sama bales email dosen" style="height: 150px; box-sizing: border-box; resize: none; border: 2px solid #B9D3C6; border-radius: 18px; padding: 14px; font-family: inherit; font-size: 16px; line-height: 1.6; background: #FFFFFF; color: #1E2E2B"></textarea>
<button onClick="{{ example }}" style="align-self: flex-start; min-height: 44px; border: 2px solid #C3CFE6; background: #FFFFFF; border-radius: 99px; padding: 0 16px; color: #1E2E2B">Pakai contoh</button>
<button onClick="{{ generate }}" style="min-height: 56px; border: 0; border-radius: 18px; background: #245C50; color: #FFFFFF; font-size: 17px; font-weight: 600">{{ genLabel }}</button>
<sc-if value="{{ error }}"><p role="alert" style="margin: 0; background: #FCEFD3; border-radius: 14px; padding: 10px 14px; font-size: 14px">{{ error }}</p></sc-if>
<sc-if value="{{ hasDraft }}" hint-placeholder-val="{{ false }}">
<div style="flex: 1; min-height: 0; overflow-y: auto; display: flex; flex-direction: column; gap: 8px">
<sc-for list="{{ draft }}" as="d" hint-placeholder-count="3">
<div style="flex-shrink: 0; display: flex; justify-content: space-between; align-items: center; gap: 8px; background: #FFFFFF; border-radius: 14px; padding: 6px 8px 6px 14px"><span>{{ d.title }} <small style="color: #4A5D59">± {{ d.est }} menit</small></span><button onClick="{{ d.remove }}" style="min-height: 44px; border: 0; background: none; color: #4A5D59">Hapus</button></div>
</sc-for>
</div>
<button onClick="{{ save }}" style="flex-shrink: 0; min-height: 56px; border: 0; border-radius: 18px; background: #F2B650; color: #2B1D03; font-size: 17px; font-weight: 600">Masukkan ke daftar</button>
</sc-if>
</div>
</sc-if>

<sc-if value="{{ manualOpen }}">
<div style="position: absolute; left: 0; top: 0; width: 100%; height: 100dvh; background: rgba(20,36,33,0.5); display: flex; flex-direction: column; justify-content: flex-end">
<form onSubmit="{{ addManual }}" style="max-height: 100%; overflow-y: auto; box-sizing: border-box; background: #FFFFFF; border-radius: 28px 28px 0 0; padding: 24px 20px; display: flex; flex-direction: column; gap: 12px">
<label for="manual" style="font-size: 19px; font-weight: 600">1. Mau ngerjain apa?</label>
<input id="manual" placeholder="Contoh: cuci piring" maxlength="190" required value="{{ manual }}" onChange="{{ typeManual }}" style="min-height: 56px; box-sizing: border-box; border: 2px solid #B9D3C6; border-radius: 14px; padding: 0 14px; font-family: inherit; font-size: 17px; color: #1E2E2B">
<span style="font-size: 19px; font-weight: 600">2. Kira-kira berapa lama?</span>
<span style="font-size: 14px; color: #4A5D59">Tebak saja, nggak harus pas.</span>
<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 8px">
<sc-for list="{{ durations }}" as="d">
<button type="button" aria-pressed="{{ d.on }}" onClick="{{ d.pick }}" style="min-height: 56px; border: 2px solid {{ d.border }}; border-radius: 14px; background: {{ d.bg }}; color: #1E2E2B"><span style="display: block; font-weight: 600">{{ d.min }} menit</span><span style="display: block; font-size: 13px">{{ d.hint }}</span></button>
</sc-for>
</div>
<button type="button" aria-pressed="{{ custom }}" onClick="{{ useCustom }}" style="flex-shrink: 0; min-height: 52px; border: 2px solid {{ customBorder }}; border-radius: 14px; background: {{ customBg }}; color: #1E2E2B; font-weight: 600">Atur waktu sendiri</button>
<sc-if value="{{ custom }}">
<div style="display: flex; align-items: center; gap: 8px">
<button type="button" aria-label="Kurangi 5 menit" onClick="{{ minus }}" style="width: 64px; min-height: 56px; border: 2px solid #245C50; border-radius: 14px; background: #FFFFFF; color: #245C50; font-size: 18px; font-weight: 600">−5</button>
<input id="menit" aria-label="Lama dalam menit" type="number" min="1" max="600" required value="{{ minutes }}" onChange="{{ typeMinutes }}" style="flex: 1; min-width: 0; min-height: 56px; box-sizing: border-box; border: 2px solid #B9D3C6; border-radius: 14px; text-align: center; font-family: inherit; font-size: 20px; color: #1E2E2B">
<span>menit</span>
<button type="button" aria-label="Tambah 5 menit" onClick="{{ plus }}" style="width: 64px; min-height: 56px; border: 2px solid #245C50; border-radius: 14px; background: #FFFFFF; color: #245C50; font-size: 18px; font-weight: 600">+5</button>
</div>
</sc-if>
<button type="submit" style="flex-shrink: 0; min-height: 56px; border: 0; border-radius: 18px; background: #245C50; color: #FFFFFF; font-size: 17px; font-weight: 600">Tambahkan ke daftar</button>
<button type="button" onClick="{{ closeManual }}" style="min-height: 44px; border: 0; background: none; color: #4A5D59">Batal</button>
</form>
</div>
</sc-if>

<sc-if value="{{ naming }}">
<div style="position: absolute; left: 0; top: 0; width: 100%; height: 100dvh; background: rgba(20,36,33,0.5); display: flex; flex-direction: column; justify-content: flex-end">
<form onSubmit="{{ saveName }}" style="background: #FFFFFF; border-radius: 28px 28px 0 0; padding: 24px 20px; display: flex; flex-direction: column; gap: 12px">
<label for="petname" style="font-size: 21px; font-weight: 600">Siapa nama temanmu?</label>
<span style="font-size: 14px; color: #4A5D59">Maksimal 20 huruf. Bisa diganti kapan saja.</span>
<input id="petname" maxlength="20" required value="{{ nameDraft }}" onChange="{{ typeName }}" style="min-height: 56px; box-sizing: border-box; border: 2px solid #B9D3C6; border-radius: 14px; padding: 0 14px; font-family: inherit; font-size: 18px; color: #1E2E2B">
<button type="submit" style="min-height: 56px; border: 0; border-radius: 18px; background: #245C50; color: #FFFFFF; font-size: 17px; font-weight: 600">Simpan nama</button>
<button type="button" onClick="{{ closeName }}" style="min-height: 44px; border: 0; background: none; color: #4A5D59">Nanti saja</button>
</form>
</div>
</sc-if>

<sc-if value="{{ sheet }}" hint-placeholder-val="{{ false }}">
<div style="position: absolute; left: 0; top: 0; width: 100%; height: 100dvh; background: rgba(20,36,33,0.5); display: flex; flex-direction: column; justify-content: flex-end">
<div style="background: #FFFFFF; border-radius: 28px 28px 0 0; padding: 24px 20px; display: flex; flex-direction: column; gap: 12px">
<h2 style="margin: 0; font-size: 21px">{{ curTitle }}</h2>
<sc-if value="{{ estimating }}" hint-placeholder-val="{{ false }}">
<p style="margin: 0; padding: 24px 0; text-align: center">AI lagi memperkirakan waktunya...</p>
</sc-if>
<sc-if value="{{ estimated }}" hint-placeholder-val="{{ false }}">
<div style="background: #E7EDF8; border-radius: 18px; padding: 16px"><div style="font-size: 30px; font-weight: 700">± {{ curEst }} menit</div><div>{{ sessionText }}</div></div>
<button onClick="{{ startFocus }}" style="min-height: 56px; border: 0; border-radius: 18px; background: #245C50; color: #FFFFFF; font-size: 17px; font-weight: 600">Mulai fokus</button>
</sc-if>
<sc-if value="{{ choosing }}" hint-placeholder-val="{{ true }}">
<button onClick="{{ estimate }}" style="min-height: 56px; border: 0; border-radius: 18px; background: #245C50; color: #FFFFFF; font-size: 17px; font-weight: 600">Mulai</button>
<button onClick="{{ finish }}" style="min-height: 56px; border: 2px solid #245C50; border-radius: 18px; background: #FFFFFF; color: #245C50; font-size: 17px; font-weight: 600">Selesai</button>
</sc-if>
<button onClick="{{ goHome }}" style="min-height: 44px; border: 0; background: none; color: #4A5D59">Nanti dulu</button>
</div>
</div>
</sc-if>

<sc-if value="{{ isFocus }}" hint-placeholder-val="{{ false }}">
<div style="position: absolute; left: 0; top: 0; width: 100%; height: 100dvh; box-sizing: border-box; padding: 24px; background: #142724; color: #E8F1ED; display: flex; flex-direction: column; align-items: center; gap: 12px; text-align: center; overflow-y: auto">
<p style="margin: 0; font-weight: 600; color: #9FD0BE">{{ phaseLabel }}</p>
<sc-if value="{{ error }}"><p role="alert" style="margin: 0; background: #2B4640; border-radius: 14px; padding: 10px 14px; font-size: 14px">{{ error }}</p></sc-if>
<h1 style="margin: 0; font-size: 22px; line-height: 1.35">{{ curTitle }}</h1>
<div style="position: relative; width: 260px; height: 260px">
<svg width="260" height="260" viewBox="0 0 260 260" aria-hidden="true"><circle cx="130" cy="130" r="116" fill="none" stroke="#2B4640" stroke-width="16"></circle><circle cx="130" cy="130" r="116" fill="none" stroke="#F2B650" stroke-width="16" stroke-linecap="round" stroke-dasharray="{{ dash }}" transform="rotate(-90 130 130)"></circle></svg>
<div style="position: absolute; left: 0; top: 95px; width: 260px; font-size: 52px; font-weight: 600; line-height: 70px; font-variant-numeric: tabular-nums">{{ clock }}</div>
</div>
<sc-if value="{{ away }}" hint-placeholder-val="{{ false }}">
<p style="margin: 0; background: #2B4640; border-radius: 14px; padding: 10px 14px; font-size: 14px">Tadi sempat keluar ya. Nggak apa-apa, lanjut lagi.</p>
</sc-if>
<p style="margin: 0; font-size: 14px; color: #B7CCC5">Suara latar</p>
<div style="display: flex; gap: 8px; flex-wrap: wrap; justify-content: center">
<sc-for list="{{ sounds }}" as="s" hint-placeholder-count="4">
<button onClick="{{ s.pick }}" style="min-height: 44px; border: 2px solid #4C6B63; border-radius: 99px; padding: 0 16px; background: {{ s.bg }}; color: {{ s.fg }}">{{ s.name }}</button>
</sc-for>
</div>
<div style="margin-top: auto; align-self: stretch; display: flex; flex-direction: column; gap: 10px">
<button onClick="{{ toggle }}" style="min-height: 52px; border: 2px solid #9FD0BE; border-radius: 18px; background: none; color: #E8F1ED; font-size: 16px; font-weight: 600">{{ pauseLabel }}</button>
<button onClick="{{ finish }}" style="min-height: 56px; border: 0; border-radius: 18px; background: #F2B650; color: #2B1D03; font-size: 17px; font-weight: 600">Tugas selesai</button>
<div style="display: flex; justify-content: space-between">
<button onClick="{{ stop }}" style="min-height: 44px; border: 0; background: none; color: #B7CCC5">Keluar</button>
<button onClick="{{ skip }}" style="min-height: 44px; border: 0; background: none; color: #B7CCC5">Demo: lompati timer</button>
</div>
</div>
</div>
</sc-if>

<sc-if value="{{ reward }}" hint-placeholder-val="{{ false }}">
<div style="position: absolute; left: 0; top: 0; width: 100%; height: 100dvh; background: rgba(20,36,33,0.6); display: flex; align-items: center; justify-content: center">
<div style="width: 310px; box-sizing: border-box; background: #FFFFFF; border-radius: 28px; padding: 28px 22px; text-align: center; display: flex; flex-direction: column; gap: 12px">
<h2 style="margin: 0; font-size: 24px">Satu beres!</h2>
<p style="margin: 0">Satu tugas selesai. {{ petName }} sekarang level {{ level }}.</p>
<button onClick="{{ goHome }}" style="min-height: 52px; border: 0; border-radius: 18px; background: #245C50; color: #FFFFFF; font-size: 16px; font-weight: 600">Lihat {{ petName }}</button>
</div>
</div>
</sc-if>
</div>
</template>
<script>
class DCLogic { setState(p) { Object.assign(this.state, p); this.update(); } }

class Component extends DCLogic {
  state = {
    screen: 'loading', pet: 'sunflower', category: 'plant', hasPet: false, userName: '', welcomeDraft: '', done: 0, cur: null, mode: 'choose', text: '', draft: [], thinking: false,
    left: 1500, total: 1500, phase: 'focus', running: false, sound: 'Mati', away: false, reward: false,
    tasks: [], error: '', manual: '', minutes: 15, custom: false, manualOpen: false, name: '', naming: false, nameDraft: ''
  };

  async api(url, method = 'GET', body) {
    const res = await fetch(url, {
      method,
      headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content },
      body: body ? JSON.stringify(body) : undefined
    });
    const data = await res.json().catch(() => ({}));
    if (!res.ok) throw new Error(data.message || 'Gagal terhubung ke server. Muat ulang halaman lalu coba lagi.');
    return data;
  }
  sync(data) {
    this.setState({ tasks: data.tasks, done: data.progress, error: '' });
  }
  async load() {
    try {
      const data = await this.api('/state');
      const userName = data.user_name || '';
      this.setState({
        pet: data.pet === 'plant' ? 'sunflower' : (data.pet || this.state.pet),
        name: data.name || '',
        userName,
        welcomeDraft: userName,
        hasPet: !!data.pet,
        screen: data.pet && userName ? 'home' : 'welcome'
      });
      this.sync(data);
    } catch (e) { this.setState({ screen: 'welcome', error: e.message }); }
  }
  choose(pet) {
    this.setState({ pet, screen: 'home', naming: true, nameDraft: '', hasPet: true });
    this.api('/pet', 'POST', { pet }).catch((e) => this.setState({ error: e.message }));
  }
  chooseCategory(category) {
    this.setState({ category, screen: 'variants' });
  }
  async saveWelcome(e) {
    e.preventDefault();
    const userName = this.state.welcomeDraft.trim();
    if (!userName || this.saving) return;
    this.saving = true;
    try {
      await this.api('/welcome', 'POST', { name: userName });
      this.setState({ userName, error: '' });
    } catch (e) {
      this.setState({ error: e.message });
    }
    this.saving = false;
  }

  componentDidMount() {
    this.load();
    this.timer = setInterval(() => this.tick(), 1000);
    this.onVis = () => { if (document.hidden && this.state.screen === 'focus') this.setState({ away: true }); };
    document.addEventListener('visibilitychange', this.onVis);
  }
  componentWillUnmount() {
    clearInterval(this.timer);
    clearTimeout(this.wait);
    document.removeEventListener('visibilitychange', this.onVis);
    this.stopSound();
  }

  tick() {
    const s = this.state;
    if (s.screen !== 'focus' || !s.running) return;
    if (s.left > 1) this.setState({ left: s.left - 1 });
    else this.nextPhase();
  }
  clampMin(v) {
    return Math.min(600, Math.max(1, Math.round(Number(v)) || 15));
  }
  nextPhase() {
    const toBreak = this.state.phase === 'focus';
    if (toBreak) this.remaining = Math.max(0, this.remaining - this.state.total / 60);
    const t = toBreak ? 300 : Math.min(25, this.remaining || 25) * 60;
    this.setState({ phase: toBreak ? 'break' : 'focus', left: t, total: t, running: true });
    this.syncWaterAudio();
  }

  stopSound() {
    try { if (this.src) this.src.stop(); } catch (e) {}
    this.src = null;
    if (this.audio) this.audio.pause();
    this.audio = null;
    if (this.audioSource) this.audioSource.disconnect();
    this.audioSource = null;
    if (this.audioGain) this.audioGain.disconnect();
    this.audioGain = null;
  }
  syncWaterAudio() {
    const audio = this.audio;
    if (!audio) return;
    const shouldPlay = this.state.screen === 'focus' && this.state.phase === 'focus' && this.state.running;
    if (!shouldPlay) {
      audio.pause();
      return;
    }
    if (audio.paused) {
      const fail = () => {
        if (this.audio !== audio) return;
        this.stopSound();
        this.setState({ sound: 'Mati', error: 'Suara air mengalir tidak bisa diputar. Coba pilih suara lain.' });
      };
      this.ac.resume().catch(fail);
      audio.play().catch(fail);
    }
  }
  play(name) {
    this.stopSound();
    this.setState({ sound: name, error: '' });
    if (name === 'Mati') return;
    if (name === 'Air mengalir') {
      const audio = new Audio('/audio/relaksasi-2-menit-air-mengalir.mp3');
      audio.loop = true;
      audio.volume = 1;
      this.audio = audio;
      try {
        const AC = window.AudioContext || window.webkitAudioContext;
        this.ac = this.ac || new AC();
        this.audioSource = this.ac.createMediaElementSource(audio);
        this.audioGain = this.ac.createGain();
        this.audioGain.gain.value = 2.5;
        this.audioSource.connect(this.audioGain);
        this.audioGain.connect(this.ac.destination);
        this.syncWaterAudio();
      } catch (e) {
        this.stopSound();
        this.setState({ sound: 'Mati', error: 'Suara air mengalir tidak bisa diputar. Coba pilih suara lain.' });
      }
      return;
    }
    try {
      const AC = window.AudioContext || window.webkitAudioContext;
      this.ac = this.ac || new AC();
      this.ac.resume();
      const rate = this.ac.sampleRate;
      const buf = this.ac.createBuffer(1, rate * 4, rate);
      const d = buf.getChannelData(0);
      let last = 0;
      for (let i = 0; i < d.length; i++) {
        const w = Math.random() * 2 - 1;
        if (name === 'White noise') d[i] = w * 0.12;
        else if (name === 'Brown noise') { last = (last + 0.02 * w) / 1.02; d[i] = last * 2.5; }
        else { last = last * 0.6 + w * 0.4; d[i] = last * 0.18 + (Math.random() < 0.0015 ? w * 0.4 : 0); }
      }
      this.src = this.ac.createBufferSource();
      this.src.buffer = buf;
      this.src.loop = true;
      this.src.connect(this.ac.destination);
      this.src.start();
    } catch (e) {}
  }

  async makeList() {
    const text = this.state.text.trim();
    if (!text || this.state.thinking) return;
    const run = this.run = (this.run || 0) + 1;
    this.setState({ thinking: true, draft: [], error: '' });
    try {
      const result = await this.api('/ai/tasks', 'POST', { text });
      const draft = result.tasks;
      if (run !== this.run) return;
      this.setState({ thinking: false, draft, error: !draft.length ? 'Belum ketemu tugasnya. Coba ceritakan apa yang mau dikerjakan.' : (result.demo ? 'Mode demo: to-do dibuat dengan aturan sederhana, bukan AI.' : '') });
    } catch (e) {
      if (run !== this.run) return;
      this.setState({ thinking: false, error: e.message });
    }
  }

  home() {
    clearTimeout(this.wait);
    this.run = (this.run || 0) + 1;
    this.stopSound();
    this.setState({ screen: 'home', cur: null, reward: false, running: false, sound: 'Mati', away: false, thinking: false });
  }

  async finish() {
    const task = this.state.tasks.find((x) => x.id === this.state.cur);
    if (!task || task.done || this.saving) return;
    this.saving = true;
    this.stopSound();
    try {
      this.sync(await this.api('/tasks/' + task.id + '/done', 'PATCH'));
      this.setState({ screen: 'home', cur: null, running: false, sound: 'Mati', reward: true });
    } catch (e) {
      this.setState({ screen: 'home', cur: null, running: false, sound: 'Mati', error: e.message });
    }
    this.saving = false;
  }

  renderVals() {
    const s = this.state;
    const cur = s.tasks.find((x) => x.id === s.cur);
    const level = Math.min(5, Math.floor(s.done / 5) + 1);
    const levelProgress = level === 5 && s.done >= 20 ? 5 : s.done % 5;
    const nextId = (s.tasks.find((x) => !x.done) || {}).id;
    const mm = String(Math.floor(s.left / 60)).padStart(2, '0');
    const ss = String(s.left % 60).padStart(2, '0');
    const sessions = cur ? Math.max(1, Math.ceil(cur.est / 25)) : 1;
    const scale = 0.6 + (level - 1) * 0.1;
    const variantOptions = s.category === 'plant'
      ? [
          { id: 'cactus', title: 'Kaktus', description: 'Kecil, kuat, dan berduri lucu.', icon: '🌵' },
          { id: 'sunflower', title: 'Bunga matahari', description: 'Tumbuh tinggi dan mekar cerah.', icon: '🌻' },
          { id: 'monstera', title: 'Monstera', description: 'Daun lebar yang makin rimbun.', icon: '🌿' }
        ]
      : [
          { id: 'cat', title: 'Kucing', description: 'Teman berbulu yang santai.', icon: '🐱' },
          { id: 'rabbit', title: 'Kelinci', description: 'Lembut dan suka melompat.', icon: '🐰' },
          { id: 'turtle', title: 'Kura-kura', description: 'Jalan pelan-pelan, tetap maju.', icon: '🐢' }
        ];
    const defaultNames = {
      cactus: 'Si Kaktus', sunflower: 'Si Bunga', monstera: 'Si Monstera',
      cat: 'Si Mochi', rabbit: 'Si Kelinci', turtle: 'Si Kura-kura', plant: 'Si Daun'
    };
    return {
      isLoading: s.screen === 'loading',
      isWelcome: s.screen === 'welcome',
      hasWelcomeName: !!s.userName,
      needsWelcomeName: !s.userName,
      userName: s.userName,
      welcomeDraft: s.welcomeDraft,
      typeWelcomeName: (e) => { s.welcomeDraft = e.target.value; },
      saveWelcome: (e) => this.saveWelcome(e),
      continueWelcome: () => this.setState({ screen: s.hasPet ? 'home' : 'pick' }),
      continueWelcomeLabel: s.hasPet ? 'Kembali ke teman fokus' : 'Pilih teman fokus',
      isPick: s.screen === 'pick', isVariantPick: s.screen === 'variants',
      isHome: s.screen === 'home', isAI: s.screen === 'ai', isFocus: s.screen === 'focus',
      pickPlant: () => this.chooseCategory('plant'),
      pickAnimal: () => this.chooseCategory('animal'),
      backToCategories: () => this.setState({ screen: 'pick' }),
      cancelPetChange: () => this.setState({ screen: 'home' }),
      changePet: () => this.setState({ screen: 'pick' }),
      hasPet: s.hasPet,
      variantHeading: s.category === 'plant' ? 'Pilih tanamanmu' : 'Pilih hewanmu',
      variantDescription: 'Pilih yang paling kamu suka. Tidak ada pilihan yang salah.',
      variants: variantOptions.map((v) => ({
        ...v,
        border: s.category === 'plant' ? '#B9D3C6' : '#C3CFE6',
        iconBg: s.category === 'plant' ? '#E7F1E9' : '#E9EDF8',
        pick: () => this.choose(v.id)
      })),
      empty: s.tasks.length === 0,
      isSunflower: s.pet === 'sunflower' || s.pet === 'plant',
      isCactus: s.pet === 'cactus',
      isMonstera: s.pet === 'monstera',
      isCat: s.pet === 'cat',
      isRabbit: s.pet === 'rabbit',
      isTurtle: s.pet === 'turtle',
      petName: s.name || defaultNames[s.pet] || 'Si Bunga',
      naming: s.screen === 'home' && s.naming,
      nameDraft: s.nameDraft,
      typeName: (e) => { s.nameDraft = e.target.value; },
      openName: () => this.setState({ naming: true, nameDraft: s.name }),
      closeName: () => this.setState({ naming: false }),
      saveName: async (e) => {
        e.preventDefault();
        const name = s.nameDraft.trim();
        if (!name) return;
        try {
          await this.api('/pet', 'POST', { pet: s.pet, name });
          this.setState({ name, naming: false, error: '' });
        } catch (err) { this.setState({ naming: false, error: err.message }); }
      },
      level,
      stemTop: Math.max(36, 82 - (level - 1) * 12),
      s1: level >= 2 ? 1 : 0, s2: level >= 3 ? 1 : 0, s3: level >= 4 ? 1 : 0, s4: level >= 5 ? 1 : 0,
      plantScale: 'translate(' + (100 * (1 - scale)) + ' ' + (166 * (1 - scale)) + ') scale(' + scale + ')',
      petScale: 'translate(' + (100 * (1 - scale)) + ' ' + (164 * (1 - scale)) + ') scale(' + scale + ')',
      xpWidth: Math.round(levelProgress / 5 * 100) + '%',
      xpText: level === 5 && s.done >= 20 ? 'Level maksimal! Keren, kamu sudah menyelesaikan 20 tugas.' : (5 - levelProgress) + ' tugas lagi sampai level ' + (level + 1),
      tasks: s.tasks.map((t) => ({
        ...t,
        meta: t.done ? 'Selesai' : (t.id === nextId ? 'Mulai dari sini · ' : '') + '± ' + t.est + ' menit',
        border: t.id === nextId ? '#2F6F62' : '#DCE6E1',
        bg: t.done ? '#E6EEEA' : '#FFFFFF',
        box: t.done ? '#2F6F62' : '#FFFFFF',
        tick: t.done ? 1 : 0,
        deco: t.done ? 'line-through' : 'none',
        open: () => { if (!t.done) this.setState({ cur: t.id, mode: 'choose' }); },
        remove: async () => {
          if (this.saving) return;
          this.saving = true;
          try {
            this.sync(await this.api('/tasks/' + t.id, 'DELETE'));
          } catch (e) {
            this.setState({ error: e.message });
          }
          this.saving = false;
        }
      })),
      openAI: () => this.setState({ screen: 'ai', draft: [], text: '', error: '' }),
      goHome: () => this.home(),
      text: s.text,
      type: (e) => { s.text = e.target.value; },
      example: () => this.setState({ text: 'Aku harus ngerjain makalah, terus cuci baju, sama bales email dosen' }),
      genLabel: s.thinking ? 'AI lagi menyusun...' : 'Buatkan to-do list',
      generate: () => this.makeList(),
      error: s.error,
      hasDraft: s.draft.length > 0,
      draft: s.draft.map((d, i) => ({ ...d, remove: () => this.setState({ draft: s.draft.filter((_, j) => j !== i) }) })),
      save: async () => {
        if (this.saving) return;
        this.saving = true;
        try {
          this.sync(await this.api('/tasks', 'POST', { tasks: s.draft }));
          this.setState({ screen: 'home', draft: [] });
        } catch (e) { this.setState({ error: e.message }); }
        this.saving = false;
      },
      manual: s.manual,
      manualOpen: s.screen === 'home' && s.manualOpen,
      openManual: () => this.setState({ manualOpen: true, manual: '', minutes: 15, custom: false }),
      custom: s.custom,
      customBg: s.custom ? '#FCEFD3' : '#FFFFFF',
      customBorder: s.custom ? '#8A5A12' : '#DCE6E1',
      minutes: s.minutes,
      useCustom: () => this.setState({ custom: true }),
      typeMinutes: (e) => { s.minutes = e.target.value; },
      minus: () => this.setState({ minutes: this.clampMin(Number(s.minutes) - 5) }),
      plus: () => this.setState({ minutes: this.clampMin(Number(s.minutes) + 5) }),
      closeManual: () => this.setState({ manualOpen: false }),
      durations: [[5, 'Sebentar'], [15, 'Ringan'], [25, '1 sesi fokus'], [50, '2 sesi fokus']].map(([min, hint]) => ({
        min, hint, on: !s.custom && s.minutes === min, bg: !s.custom && s.minutes === min ? '#FCEFD3' : '#FFFFFF', border: !s.custom && s.minutes === min ? '#8A5A12' : '#DCE6E1',
        pick: () => this.setState({ minutes: min, custom: false })
      })),
      typeManual: (e) => { s.manual = e.target.value; },
      addManual: async (e) => {
        e.preventDefault();
        const title = s.manual.trim();
        if (!title || this.saving) return;
        this.saving = true;
        const est = this.clampMin(s.minutes);
        try {
          const data = await this.api('/tasks', 'POST', { tasks: [{ title, est }] });
          s.manualOpen = false;
          this.sync(data);
        } catch (err) { this.setState({ error: err.message }); }
        this.saving = false;
      },
      sheet: s.screen === 'home' && !!cur,
      choosing: s.mode === 'choose', estimating: s.mode === 'wait', estimated: s.mode === 'est',
      curTitle: cur ? cur.title : '',
      curEst: cur ? cur.est : 0,
      sessionText: sessions === 1 ? '1 sesi fokus, lalu istirahat 5 menit' : sessions + ' sesi fokus (maksimal 25 menit), diselingi istirahat 5 menit',
      estimate: () => {
        this.setState({ mode: 'wait' });
        this.wait = setTimeout(() => this.setState({ mode: 'est' }), 900);
      },
      startFocus: () => {
        this.remaining = cur.est;
        const t = Math.min(25, cur.est) * 60;
        this.setState({ screen: 'focus', phase: 'focus', left: t, total: t, running: true, away: false });
        this.syncWaterAudio();
      },
      finish: () => this.finish(),
      phaseLabel: s.phase === 'focus' ? 'Mode fokus' : 'Istirahat dulu',
      clock: mm + ':' + ss,
      dash: (728.8 * s.left / s.total) + ' 728.8',
      away: s.away,
      sounds: ['Mati', 'Hujan', 'Air mengalir', 'Brown noise', 'White noise'].map((name) => ({
        name, bg: s.sound === name ? '#9FD0BE' : 'transparent', fg: s.sound === name ? '#142724' : '#E8F1ED', pick: () => this.play(name)
      })),
      pauseLabel: s.running ? 'Jeda' : 'Lanjut',
      toggle: () => {
        this.setState({ running: !s.running, away: false });
        this.syncWaterAudio();
      },
      skip: () => this.nextPhase(),
      stop: () => this.home(),
      reward: s.reward
    };
  }
}

const app = new Component();
const root = document.getElementById('app');
const tpl = document.getElementById('tpl');
function build(node, scope, parent) {
  if (node.nodeType === 8) return;
  const get = (k) => k.trim().split('.').reduce((o, p) => (o == null ? o : o[p]), scope);
  const fill = (v) => v.replace(/\{\{([^}]+)\}\}/g, (_, k) => get(k) ?? '');
  if (node.nodeType === 3) { parent.appendChild(document.createTextNode(fill(node.data))); return; }
  const whole = (a) => get(node.getAttribute(a).replace(/[{}]/g, ''));
  const kids = (sc, to) => node.childNodes.forEach((c) => build(c, sc, to));
  if (node.localName === 'sc-if') { if (whole('value')) kids(scope, parent); return; }
  if (node.localName === 'sc-for') { whole('list').forEach((item) => kids({ ...scope, [node.getAttribute('as')]: item }, parent)); return; }
  const el = document.createElementNS(node.namespaceURI, node.localName);
  for (const a of node.attributes) {
    if (a.name === 'onsubmit') el.addEventListener('submit', whole(a.name));
    else if (a.name === 'onclick') el.addEventListener('click', whole(a.name));
    else if (a.name === 'onchange') el.addEventListener('input', whole(a.name));
    else if (!(node.localName === 'textarea' && a.name === 'value')) el.setAttribute(a.name, fill(a.value));
  }
  kids(scope, el);
  if (node.localName === 'textarea') el.value = scope.text;
  parent.appendChild(el);
}
app.update = () => {
  const frag = document.createDocumentFragment();
  const vals = app.renderVals();
  tpl.content.childNodes.forEach((c) => build(c, vals, frag));
  root.replaceChildren(frag);
};
app.update();
app.componentDidMount();
</script>
@endverbatim
</body>
</html>