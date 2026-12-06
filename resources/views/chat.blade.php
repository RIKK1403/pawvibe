@extends('layouts.app')

@section('title', 'Telekonsultasi - Chat, Voice &amp; Video Call | PawVibe PetCare &amp; Telehealth')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/chat.css') }}"/>
@endpush

@section('content')
<main class="hub flex-1 max-w-[1440px] w-full mx-auto p-hub-gutter-lg grid grid-cols-1 lg:grid-cols-12 gap-hub-gutter-lg items-start bg-light-surface">

  <!-- Toolbar: judul halaman + pengalih peran -->
  <div class="lg:col-span-12 flex flex-wrap items-center justify-between gap-hub-gutter-md">
    <div>
      <p class="font-hub-label text-hub-label-sm text-light-primary uppercase tracking-wide">Telekonsultasi Hub</p>
      <h1 class="font-hub-headline text-hub-headline-md text-light-on-surface">Chat, Voice &amp; Video Call dengan Dokter Hewan</h1>
    </div>
    <div class="shrink-0">
      <div role="tablist" aria-label="Mode tampilan pengguna" class="inline-flex p-1 rounded-[12px] bg-light-surface-container border border-light-outline-variant gap-1">
        <button type="button" role="tab" id="role-tab-owner" data-role="owner" aria-selected="true" class="px-3 py-1.5 rounded-[6px] bg-light-surface-container-lowest text-light-primary shadow-sm transition-colors duration-state-change shrink-0">
          <span class="font-hub-label text-hub-label-md">Pemilik Hewan</span>
        </button>
        <button type="button" role="tab" id="role-tab-vet" data-role="vet" aria-selected="false" class="px-3 py-1.5 rounded-[6px] text-light-on-surface-variant hover:text-light-on-surface transition-colors duration-state-change shrink-0">
          <span class="font-hub-label text-hub-label-md">Dokter Hewan</span>
        </button>
      </div>
    </div>
  </div>

  <!-- KOLOM KIRI: daftar sesi -->
  <aside class="lg:col-span-3 bg-light-surface-container-lowest rounded-[16px] border border-light-outline-variant p-hub-gutter-md flex flex-col gap-hub-gutter-md">
    <div class="flex items-center justify-between gap-hub-gutter-sm">
      <div>
        <h2 id="sidebar-list-title" class="font-hub-headline text-hub-headline-sm text-light-on-surface">Sesi Konsultasi</h2>
        <p id="sidebar-list-subtitle" class="font-hub-body text-hub-body-sm text-light-on-surface-variant">3 dokter aktif melayani</p>
      </div>
      <span role="status" class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-success-container text-on-success-container shrink-0">
        <span class="w-2 h-2 rounded-full bg-success" aria-hidden="true"></span>
        <span class="font-hub-label text-hub-label-sm">24/7 Aktif</span>
      </span>
    </div>

    <div class="relative">
      <span class="material-symbols-outlined text-hub-body-lg text-light-on-surface-variant absolute left-3 top-1/2 -translate-y-1/2" aria-hidden="true">search</span>
      <input id="thread-search" type="search" aria-label="Cari percakapan atau nama hewan" placeholder="Cari dokter atau hewan..." class="w-full pl-9 pr-3 py-2 rounded-[12px] bg-light-surface-container-low border border-light-outline-variant font-hub-body text-hub-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:outline-none focus:ring-2 focus:ring-light-primary">
    </div>

    <div class="flex flex-col gap-hub-gutter-sm" id="thread-list">
      <div data-thread class="bg-light-surface-container-lowest rounded-[12px] p-3 border-2 border-light-primary cursor-pointer flex items-start gap-3">
        <div class="relative shrink-0">
          <img src="https://lh3.googleusercontent.com/aida/ALJJyrDeBqCmPKT4k3o-rvdsgD2qfMy3VWJuMLdxrQ4fCkQIkl72csDlkC4wf0JLEpS18o_tmTGLargesB8YZqJI-6td86JLBT9UbH0FWqVzAVxnXcfK_7scIm-HQi-DeMaGWRyMnCi2r6a4TtFufE12z28ed6RApWKxz27yFzaGGmEcRjdkuA_H8YvZxiwsyULyh4SWTbUhk8PmQtzVwKjAbO4LZEInWB3xaqm8XYDdBt9vTYzse5psb1OU-ms" alt="Drh. Sarah Amanda" class="w-11 h-11 rounded-full object-cover">
          <span role="status" aria-label="Online" class="absolute bottom-0 right-0 w-3 h-3 rounded-full bg-success ring-2 ring-light-surface-container-lowest"></span>
        </div>
        <div class="flex-1 min-w-0">
          <div class="flex items-center justify-between gap-1">
            <h3 id="thread-1-name" class="font-hub-title text-hub-title-md text-light-on-surface truncate">Drh. Sarah Amanda</h3>
            <span class="font-hub-body text-hub-body-sm text-light-on-surface-variant tabular-nums shrink-0">18:42</span>
          </div>
          <p id="thread-1-pet" class="font-hub-label text-hub-label-sm text-light-primary">Boni • Kucing Domestik</p>
          <p class="font-hub-body text-hub-body-sm text-light-on-surface-variant truncate">Baik, coba dekatkan kamera ke telinga Boni ya.</p>
        </div>
      </div>

      <div data-thread class="bg-light-surface-container-lowest hover:bg-light-surface-container-low rounded-[12px] p-3 border border-light-outline-variant transition-colors duration-state-change cursor-pointer flex items-start gap-3">
        <div class="relative shrink-0">
          <img src="https://lh3.googleusercontent.com/aida/ALJJyrCrWUzT6OUK1PHExIoeYjFUqEcWNrxXlEkZE26ZVwuVWWODXpDb9_OMuHliVXvrdELxfINATUXHdSi0rq4XD3gRNZlKZ7OSP-h0KgbvZlEY4MzzyhQ1LSVar1AUFaBoanWJgfaSeEFwJYlflDOtEZ-6BkXGNhDAJA7GYBrOyPVeZY_tQ_ujE9ueKF_XFSCm-lwrh5fzOdL_sZ7JbhKT0m7AqtubHulBz9yOgWUY94RnvSNhJ7_YzWhYCZ8" alt="Drh. Kevin Prasetyo" class="w-11 h-11 rounded-full object-cover">
          <span role="status" aria-label="Online" class="absolute bottom-0 right-0 w-3 h-3 rounded-full bg-success ring-2 ring-light-surface-container-lowest"></span>
        </div>
        <div class="flex-1 min-w-0">
          <div class="flex items-center justify-between gap-1">
            <h3 id="thread-2-name" class="font-hub-title text-hub-title-md text-light-on-surface truncate">Drh. Kevin Prasetyo</h3>
            <span class="font-hub-body text-hub-body-sm text-light-on-surface-variant tabular-nums shrink-0">16:15</span>
          </div>
          <p id="thread-2-pet" class="font-hub-label text-hub-label-sm text-light-secondary">Milo • Golden Retriever</p>
          <div class="flex items-center justify-between gap-2 mt-0.5">
            <p class="font-hub-body text-hub-body-sm text-light-on-surface-variant truncate">Jadwal kontrol sendi minggu depan.</p>
            <span role="status" class="inline-flex items-center justify-center min-w-[20px] h-5 px-1.5 rounded-full bg-light-primary text-light-on-primary tabular-nums shrink-0">
              <span class="font-hub-label text-hub-label-sm">2</span>
            </span>
          </div>
        </div>
      </div>

      <div data-thread class="bg-light-surface-container-lowest hover:bg-light-surface-container-low rounded-[12px] p-3 border border-light-outline-variant transition-colors duration-state-change cursor-pointer flex items-start gap-3">
        <div role="img" aria-label="Drh. Nurul Aulia" class="w-11 h-11 rounded-full bg-light-secondary-container text-light-on-secondary-container flex items-center justify-center shrink-0">
          <span class="font-hub-label text-hub-label-lg">NA</span>
        </div>
        <div class="flex-1 min-w-0">
          <div class="flex items-center justify-between gap-1">
            <h3 id="thread-3-name" class="font-hub-title text-hub-title-md text-light-on-surface truncate">Drh. Nurul Aulia</h3>
            <span class="font-hub-body text-hub-body-sm text-light-on-surface-variant tabular-nums shrink-0">Kemarin</span>
          </div>
          <p id="thread-3-pet" class="font-hub-label text-hub-label-sm text-light-on-surface-variant">Mochi • Holland Lop</p>
          <p class="font-hub-body text-hub-body-sm text-light-on-surface-variant truncate">Resep salep kulit sudah dikirim kurir.</p>
        </div>
      </div>
      <p id="thread-empty" hidden class="hidden font-hub-body text-hub-body-sm text-light-on-surface-variant px-1">Tidak ada percakapan yang cocok.</p>
    </div>

    <div class="p-3 rounded-[12px] bg-light-surface-container-low border border-light-outline-variant flex items-center gap-hub-gutter-sm">
      <span class="material-symbols-outlined text-hub-title-md text-light-primary shrink-0" aria-hidden="true">verified_user</span>
      <p class="font-hub-body text-hub-body-sm text-light-on-surface-variant">Semua percakapan, panggilan suara, dan video terenkripsi &amp; tersimpan di rekam medis.</p>
    </div>
  </aside>

  <!-- KOLOM TENGAH: Chat + Voice Call + Video Call -->
  <section class="lg:col-span-6 bg-light-surface-container-lowest rounded-[16px] border border-light-outline-variant flex flex-col overflow-hidden min-h-[720px]">

    <header class="px-hub-gutter-lg py-hub-gutter-md border-b border-light-outline-variant flex flex-wrap items-center justify-between gap-hub-gutter-md bg-light-surface-container-lowest">
      <div class="flex items-center gap-3">
        <div class="relative">
          <img id="active-partner-avatar" src="https://lh3.googleusercontent.com/aida/ALJJyrDeBqCmPKT4k3o-rvdsgD2qfMy3VWJuMLdxrQ4fCkQIkl72csDlkC4wf0JLEpS18o_tmTGLargesB8YZqJI-6td86JLBT9UbH0FWqVzAVxnXcfK_7scIm-HQi-DeMaGWRyMnCi2r6a4TtFufE12z28ed6RApWKxz27yFzaGGmEcRjdkuA_H8YvZxiwsyULyh4SWTbUhk8PmQtzVwKjAbO4LZEInWB3xaqm8XYDdBt9vTYzse5psb1OU-ms" alt="" class="w-11 h-11 rounded-full object-cover">
          <span class="absolute bottom-0 right-0 w-3 h-3 rounded-full bg-success ring-2 ring-light-surface-container-lowest" aria-hidden="true"></span>
        </div>
        <div>
          <div class="flex items-center gap-2">
            <h2 id="active-partner-name" class="font-hub-headline text-hub-headline-sm text-light-on-surface">Drh. Sarah Amanda</h2>
            <span id="active-partner-badge-wrap" class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-light-primary-container text-light-on-primary-container font-hub-label text-hub-label-sm">
              <span class="material-symbols-outlined text-hub-body-sm" aria-hidden="true">verified</span>
              <span id="active-partner-badge">PBHI</span>
            </span>
          </div>
          <p id="active-partner-meta" class="font-hub-body text-hub-body-sm text-light-on-surface-variant">Spesialis Kucing &amp; Penyakit Dalam • Sesi Aktif (Boni)</p>
        </div>
      </div>

      <div role="tablist" aria-label="Pilih metode komunikasi" class="inline-flex p-1 rounded-[12px] bg-light-surface-container border border-light-outline-variant gap-1">
        <button type="button" role="tab" id="mode-tab-chat" data-mode="chat" aria-selected="true" aria-controls="panel-chat" class="inline-flex items-center gap-1.5 px-3 py-2 rounded-[6px] bg-light-primary text-light-on-primary transition-colors duration-state-change">
          <span class="material-symbols-outlined text-hub-body-lg" aria-hidden="true">chat</span>
          <span class="font-hub-label text-hub-label-md">Chat</span>
        </button>
        <button type="button" role="tab" id="mode-tab-voice" data-mode="voice" aria-selected="false" aria-controls="panel-voice" class="inline-flex items-center gap-1.5 px-3 py-2 rounded-[6px] text-light-on-surface-variant hover:text-light-on-surface transition-colors duration-state-change">
          <span class="material-symbols-outlined text-hub-body-lg" aria-hidden="true">call</span>
          <span class="font-hub-label text-hub-label-md">Voice Call</span>
        </button>
        <button type="button" role="tab" id="mode-tab-video" data-mode="video" aria-selected="false" aria-controls="panel-video" class="inline-flex items-center gap-1.5 px-3 py-2 rounded-[6px] text-light-on-surface-variant hover:text-light-on-surface transition-colors duration-state-change">
          <span class="material-symbols-outlined text-hub-body-lg" aria-hidden="true">videocam</span>
          <span class="font-hub-label text-hub-label-md">Video Call</span>
        </button>
      </div>
    </header>

    <!-- PANEL CHAT -->
    <div id="panel-chat" role="tabpanel" aria-labelledby="mode-tab-chat" class="flex-1 flex flex-col justify-between bg-light-surface-container-low">
      <div id="chat-messages" class="p-hub-gutter-lg flex flex-col gap-hub-gutter-md overflow-y-auto max-h-[540px]">
        <div class="flex justify-center">
          <span class="px-3 py-1 rounded-full bg-light-surface-container text-light-on-surface-variant font-hub-label text-hub-label-sm">Hari Ini • Sesi Telekonsultasi #PV-2049</span>
        </div>

        <div class="flex items-end gap-2.5 max-w-[82%]">
          <img src="https://lh3.googleusercontent.com/aida/ALJJyrDeBqCmPKT4k3o-rvdsgD2qfMy3VWJuMLdxrQ4fCkQIkl72csDlkC4wf0JLEpS18o_tmTGLargesB8YZqJI-6td86JLBT9UbH0FWqVzAVxnXcfK_7scIm-HQi-DeMaGWRyMnCi2r6a4TtFufE12z28ed6RApWKxz27yFzaGGmEcRjdkuA_H8YvZxiwsyULyh4SWTbUhk8PmQtzVwKjAbO4LZEInWB3xaqm8XYDdBt9vTYzse5psb1OU-ms" alt="Drh. Sarah" class="w-8 h-8 rounded-full object-cover shrink-0">
          <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-[16px] rounded-bl-[6px] p-3.5 flex flex-col gap-1">
            <p class="font-hub-body text-hub-body-md text-light-on-surface text-pretty">Halo Ibu Annisa! Saya Drh. Sarah. Saya sudah melihat catatan keluhan Boni yang lemas dan nafsu makannya menurun sejak pagi. Boleh kirimkan foto area telinga atau matanya, atau kita langsung Video Call sebentar?</p>
            <span class="font-hub-body text-hub-body-sm text-light-on-surface-variant tabular-nums self-end">18:36</span>
          </div>
        </div>

        <div class="flex items-end gap-2.5 max-w-[82%] self-end">
          <div class="bg-light-primary text-light-on-primary rounded-[16px] rounded-br-[6px] p-3.5 flex flex-col gap-2">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrDtk0GnsEYzH_tid2D18FQ1KFhX4cWRYcvS5Bfo0rF700_J4Wtn16V4Br18_b8vokGVWn1o7R469bpP4v5OvpPKdBNpsvxL0Vporp1ShYF86ko1Cg2NeFASPR8rMIekT88AYIBA70Y-M0uZAd9UAXE2r818br5OXWfi5ql1IQKgv_itCVbVD06NWw0i7nVT2p0K_4jccJvBv99lrOX9GCkItF99Z8RR15my4ME-foSa-5ky7L31AnNL" alt="Foto kondisi Boni di rumah" class="w-60 h-36 object-cover rounded-[12px]">
            <p class="font-hub-body text-hub-body-md text-pretty">Ini kondisi Boni barusan dok. Dia masih mau minum air hangat, tapi telinga kanannya sering digaruk.</p>
            <span class="font-hub-body text-hub-body-sm text-light-primary-container tabular-nums self-end">18:39 • Dibaca</span>
          </div>
        </div>

        <div class="flex items-end gap-2.5 max-w-[82%]">
          <img src="https://lh3.googleusercontent.com/aida/ALJJyrDeBqCmPKT4k3o-rvdsgD2qfMy3VWJuMLdxrQ4fCkQIkl72csDlkC4wf0JLEpS18o_tmTGLargesB8YZqJI-6td86JLBT9UbH0FWqVzAVxnXcfK_7scIm-HQi-DeMaGWRyMnCi2r6a4TtFufE12z28ed6RApWKxz27yFzaGGmEcRjdkuA_H8YvZxiwsyULyh4SWTbUhk8PmQtzVwKjAbO4LZEInWB3xaqm8XYDdBt9vTYzse5psb1OU-ms" alt="Drh. Sarah" class="w-8 h-8 rounded-full object-cover shrink-0">
          <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-[16px] rounded-bl-[6px] p-3.5 flex flex-col gap-2">
            <p class="font-hub-body text-hub-body-md text-light-on-surface text-pretty">Terima kasih fotonya sangat jelas. Agar saya bisa cek bagian dalam telinga dan respons pupil Boni secara langsung, silakan klik tombol <strong>Video Call</strong> atau <strong>Voice Call</strong> di atas ya.</p>
            <div class="flex flex-wrap gap-2 pt-1">
              <button type="button" data-go="video" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-[12px] bg-light-primary text-light-on-primary font-hub-label text-hub-label-md hover:opacity-90">
                <span class="material-symbols-outlined text-hub-body-md" aria-hidden="true">videocam</span>
                <span>Gabung Video Call HD</span>
              </button>
              <button type="button" data-go="voice" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-[12px] bg-light-surface-container text-light-primary font-hub-label text-hub-label-md hover:bg-light-surface-container-high">
                <span class="material-symbols-outlined text-hub-body-md" aria-hidden="true">call</span>
                <span>Panggil Suara</span>
              </button>
            </div>
            <span class="font-hub-body text-hub-body-sm text-light-on-surface-variant tabular-nums self-end">18:42</span>
          </div>
        </div>
      </div>

      <div class="p-hub-gutter-md bg-light-surface-container-lowest border-t border-light-outline-variant flex flex-col gap-2">
        <div class="flex flex-wrap items-center gap-2">
          <button type="button" data-fill="Boni sudah mau makan sedikit dok." class="px-2.5 py-1 rounded-full bg-light-surface-container-low border border-light-outline-variant font-hub-label text-hub-label-sm text-light-on-surface-variant hover:text-light-primary">+ Update nafsu makan</button>
          <button type="button" data-fill="Suhu tubuh Boni normal (38.5°C)." class="px-2.5 py-1 rounded-full bg-light-surface-container-low border border-light-outline-variant font-hub-label text-hub-label-sm text-light-on-surface-variant hover:text-light-primary">+ Kirim suhu tubuh</button>
          <button type="button" data-fill="Apakah perlu resep obat tetes telinga?" class="px-2.5 py-1 rounded-full bg-light-surface-container-low border border-light-outline-variant font-hub-label text-hub-label-sm text-light-on-surface-variant hover:text-light-primary">+ Tanya resep obat</button>
        </div>

        <form id="chat-form" class="flex items-center gap-2">
          <button type="button" data-attach aria-label="Lampirkan foto atau video gejala" class="w-10 h-10 rounded-full bg-light-surface-container-low text-light-on-surface-variant hover:text-light-primary flex items-center justify-center shrink-0">
            <span class="material-symbols-outlined text-hub-title-md" aria-hidden="true">attach_file</span>
          </button>
          <input id="chat-input" type="text" autocomplete="off" aria-label="Tulis pesan" placeholder="Tulis pesan untuk Drh. Sarah Amanda..." class="flex-1 px-4 py-2.5 rounded-full bg-light-surface-container-low border border-light-outline-variant font-hub-body text-hub-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:outline-none focus:ring-2 focus:ring-light-primary">
          <button type="submit" aria-label="Kirim pesan" class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-full bg-light-primary text-light-on-primary font-hub-label text-hub-label-lg hover:opacity-90 shrink-0">
            <span>Kirim</span>
            <span class="material-symbols-outlined text-hub-body-lg" aria-hidden="true">send</span>
          </button>
        </form>
        <input type="file" id="attach-input" accept="image/*" class="hidden" hidden>
      </div>
    </div>

    <!-- PANEL VOICE CALL -->
    <div id="panel-voice" role="tabpanel" aria-labelledby="mode-tab-voice" hidden class="hidden flex-1 flex-col justify-between bg-light-surface-container-low p-hub-gutter-xl">
      <div class="flex items-center justify-between">
        <span id="voice-badge" role="status" aria-live="polite" class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-light-surface-container text-light-on-surface-variant font-hub-label text-hub-label-md">
          <span id="voice-dot" class="w-2 h-2 rounded-full bg-light-outline" aria-hidden="true"></span>
          <span id="voice-badge-text">Menghubungkan…</span>
        </span>
        <span id="voice-timer" class="font-hub-label text-hub-label-lg text-light-on-surface tabular-nums">00:00</span>
      </div>

      <div class="my-auto py-8 flex flex-col items-center text-center gap-hub-gutter-md">
        <div class="relative">
          <div class="w-36 h-36 rounded-full p-1.5 bg-light-primary-container">
            <img id="voice-avatar" src="https://lh3.googleusercontent.com/aida/ALJJyrDeBqCmPKT4k3o-rvdsgD2qfMy3VWJuMLdxrQ4fCkQIkl72csDlkC4wf0JLEpS18o_tmTGLargesB8YZqJI-6td86JLBT9UbH0FWqVzAVxnXcfK_7scIm-HQi-DeMaGWRyMnCi2r6a4TtFufE12z28ed6RApWKxz27yFzaGGmEcRjdkuA_H8YvZxiwsyULyh4SWTbUhk8PmQtzVwKjAbO4LZEInWB3xaqm8XYDdBt9vTYzse5psb1OU-ms" alt="Drh. Sarah Amanda" class="w-full h-full rounded-full object-cover">
          </div>
          <span class="absolute bottom-2 right-2 w-8 h-8 rounded-full bg-light-primary text-light-on-primary flex items-center justify-center ring-4 ring-light-surface-container-low">
            <span class="material-symbols-outlined text-hub-body-lg" aria-hidden="true">graphic_eq</span>
          </span>
        </div>

        <div class="flex flex-col gap-1">
          <h3 id="voice-partner-name" class="font-hub-headline text-hub-headline-md text-light-on-surface">Drh. Sarah Amanda</h3>
          <p class="font-hub-body text-hub-body-md text-light-on-surface-variant">Konsultasi Suara • Boni (Kucing Domestik)</p>
        </div>

        <div id="voice-bars" class="flex items-center justify-center gap-1.5 h-10" aria-hidden="true">
          <span class="w-1.5 h-4 rounded-full bg-light-primary"></span>
          <span class="w-1.5 h-7 rounded-full bg-light-primary"></span>
          <span class="w-1.5 h-10 rounded-full bg-light-primary"></span>
          <span class="w-1.5 h-6 rounded-full bg-light-primary"></span>
          <span class="w-1.5 h-9 rounded-full bg-light-primary"></span>
          <span class="w-1.5 h-5 rounded-full bg-light-primary"></span>
          <span class="w-1.5 h-8 rounded-full bg-light-primary"></span>
          <span class="w-1.5 h-4 rounded-full bg-light-primary"></span>
        </div>
        <div class="flex flex-col items-center gap-2">
          <p id="voice-note" class="font-hub-body text-hub-body-sm text-light-on-surface-variant max-w-sm hidden"></p>
          <button type="button" id="voice-retry" hidden class="hidden px-3.5 py-2 rounded-[12px] bg-light-primary text-light-on-primary font-hub-label text-hub-label-md hover:opacity-90">Coba lagi</button>
        </div>
      </div>

      <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-[24px] p-4 flex flex-wrap items-center justify-center gap-4">
        <button type="button" data-toggle="mic" aria-pressed="false" aria-label="Bisukan mikrofon" class="w-12 h-12 rounded-full bg-light-surface-container text-light-on-surface hover:bg-light-surface-container-high flex items-center justify-center transition-colors duration-state-change">
          <span class="material-symbols-outlined text-hub-headline-sm" aria-hidden="true">mic</span>
        </button>
        <button type="button" data-toggle="speaker" aria-pressed="false" aria-label="Matikan speaker" class="w-12 h-12 rounded-full bg-light-surface-container text-light-on-surface hover:bg-light-surface-container-high flex items-center justify-center transition-colors duration-state-change">
          <span class="material-symbols-outlined text-hub-headline-sm" aria-hidden="true">volume_up</span>
        </button>
        <button type="button" data-go="video" aria-label="Beralih ke Video Call" class="inline-flex items-center gap-2 px-4 h-12 rounded-full bg-light-primary-container text-light-on-primary-container hover:opacity-90 font-hub-label text-hub-label-md">
          <span class="material-symbols-outlined text-hub-title-md" aria-hidden="true">videocam</span>
          <span>Aktifkan Video</span>
        </button>
        <button type="button" data-go="chat" aria-label="Buka chat" class="w-12 h-12 rounded-full bg-light-surface-container text-light-on-surface hover:bg-light-surface-container-high flex items-center justify-center transition-colors duration-state-change">
          <span class="material-symbols-outlined text-hub-headline-sm" aria-hidden="true">chat</span>
        </button>
        <button type="button" data-go="chat" aria-label="Akhiri panggilan suara" class="w-12 h-12 rounded-full bg-light-error text-light-on-error hover:opacity-90 flex items-center justify-center transition-opacity duration-state-change">
          <span class="material-symbols-outlined text-hub-headline-sm" aria-hidden="true">call_end</span>
        </button>
      </div>
    </div>

    <!-- PANEL VIDEO CALL -->
    <div id="panel-video" role="tabpanel" aria-labelledby="mode-tab-video" hidden class="hidden flex-1 flex-col justify-between bg-light-inverse-surface p-hub-gutter-md gap-hub-gutter-md">
      <div class="relative flex-1 min-h-[460px] rounded-[24px] overflow-hidden bg-light-on-background">
        <img id="video-main" src="https://lh3.googleusercontent.com/aida/ALJJyrDeBqCmPKT4k3o-rvdsgD2qfMy3VWJuMLdxrQ4fCkQIkl72csDlkC4wf0JLEpS18o_tmTGLargesB8YZqJI-6td86JLBT9UbH0FWqVzAVxnXcfK_7scIm-HQi-DeMaGWRyMnCi2r6a4TtFufE12z28ed6RApWKxz27yFzaGGmEcRjdkuA_H8YvZxiwsyULyh4SWTbUhk8PmQtzVwKjAbO4LZEInWB3xaqm8XYDdBt9vTYzse5psb1OU-ms" alt="Video Drh. Sarah Amanda" class="w-full h-full object-cover min-h-[460px]">

        <div class="absolute top-4 left-4 right-4 flex items-center justify-between gap-2">
          <div role="status" aria-live="polite" class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-light-inverse-surface text-light-inverse-on-surface">
            <span id="video-dot" class="w-2.5 h-2.5 rounded-full bg-light-outline" aria-hidden="true"></span>
            <span id="video-status" class="font-hub-label text-hub-label-md">Menghubungkan…</span>
            <span id="video-timer" class="font-hub-label text-hub-label-md tabular-nums">00:00</span>
          </div>

          <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-light-surface-container-lowest text-light-primary shadow-sm">
            <span class="material-symbols-outlined text-hub-body-lg" aria-hidden="true">ecg_heart</span>
            <span class="font-hub-label text-hub-label-md">Boni • Kondisi Stabil</span>
          </div>
        </div>

        <div class="absolute bottom-4 right-4 w-44 h-32 rounded-[16px] overflow-hidden border-2 border-light-surface-container-lowest shadow-lg bg-light-on-surface">
          <img id="video-pip-img" src="https://lh3.googleusercontent.com/aida/ALJJyrDtk0GnsEYzH_tid2D18FQ1KFhX4cWRYcvS5Bfo0rF700_J4Wtn16V4Br18_b8vokGVWn1o7R469bpP4v5OvpPKdBNpsvxL0Vporp1ShYF86ko1Cg2NeFASPR8rMIekT88AYIBA70Y-M0uZAd9UAXE2r818br5OXWfi5ql1IQKgv_itCVbVD06NWw0i7nVT2p0K_4jccJvBv99lrOX9GCkItF99Z8RR15my4ME-foSa-5ky7L31AnNL" alt="Kamera Pemilik Hewan dan Boni" class="w-full h-full object-cover">
          <video id="video-self" autoplay muted playsinline class="hidden w-full h-full object-cover" style="transform:scaleX(-1)"></video>
          <span class="absolute bottom-1.5 left-2 px-2 py-0.5 rounded-[6px] bg-light-inverse-surface text-light-inverse-on-surface font-hub-label text-hub-label-sm">Anda &amp; Boni</span>
        </div>

        <div class="absolute bottom-4 left-4 px-3 py-1.5 rounded-[12px] bg-light-inverse-surface text-light-inverse-on-surface">
          <p id="video-partner-name" class="font-hub-label text-hub-label-lg">Drh. Sarah Amanda</p>
          <p class="font-hub-body text-hub-body-sm text-light-primary-container">Spesialis Kucing &amp; Penyakit Dalam</p>
        </div>
      </div>

      <div class="bg-light-surface-container-lowest rounded-[24px] px-4 py-3 flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center gap-2">
          <button type="button" data-toggle="mic" aria-pressed="false" aria-label="Bisukan mikrofon" class="w-11 h-11 rounded-full bg-light-surface-container text-light-on-surface hover:bg-light-surface-container-high flex items-center justify-center transition-colors duration-state-change">
            <span class="material-symbols-outlined text-hub-title-md" aria-hidden="true">mic</span>
          </button>
          <button type="button" data-toggle="cam" aria-pressed="false" aria-label="Matikan kamera" class="w-11 h-11 rounded-full bg-light-surface-container text-light-on-surface hover:bg-light-surface-container-high flex items-center justify-center transition-colors duration-state-change">
            <span class="material-symbols-outlined text-hub-title-md" aria-hidden="true">videocam</span>
          </button>
          <button type="button" data-attach aria-label="Bagikan foto gejala" class="w-11 h-11 rounded-full bg-light-surface-container text-light-on-surface hover:bg-light-surface-container-high flex items-center justify-center transition-colors duration-state-change">
            <span class="material-symbols-outlined text-hub-title-md" aria-hidden="true">screen_share</span>
          </button>
        </div>

        <div class="flex items-center gap-2">
          <button type="button" data-go="chat" class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-full bg-light-surface-container text-light-primary hover:bg-light-surface-container-high font-hub-label text-hub-label-md">
            <span class="material-symbols-outlined text-hub-body-lg" aria-hidden="true">chat</span>
            <span>Buka Chat</span>
          </button>
          <button type="button" data-go="chat" class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-full bg-light-error text-light-on-error hover:opacity-90 font-hub-label text-hub-label-md">
            <span class="material-symbols-outlined text-hub-body-lg" aria-hidden="true">call_end</span>
            <span>Akhiri Sesi</span>
          </button>
        </div>
      </div>
    </div>
  </section>

  <!-- KOLOM KANAN -->
  <aside class="lg:col-span-3 flex flex-col gap-hub-gutter-md">
    <article class="bg-light-surface-container-lowest rounded-[16px] p-hub-gutter-md border border-light-outline-variant flex flex-col gap-hub-gutter-md">
      <header class="flex items-center justify-between gap-2">
        <div class="flex items-center gap-2.5">
          <img src="https://lh3.googleusercontent.com/aida/ALJJyrDtk0GnsEYzH_tid2D18FQ1KFhX4cWRYcvS5Bfo0rF700_J4Wtn16V4Br18_b8vokGVWn1o7R469bpP4v5OvpPKdBNpsvxL0Vporp1ShYF86ko1Cg2NeFASPR8rMIekT88AYIBA70Y-M0uZAd9UAXE2r818br5OXWfi5ql1IQKgv_itCVbVD06NWw0i7nVT2p0K_4jccJvBv99lrOX9GCkItF99Z8RR15my4ME-foSa-5ky7L31AnNL" alt="Boni" class="w-11 h-11 rounded-[12px] object-cover">
          <div>
            <h3 class="font-hub-headline text-hub-headline-sm text-light-on-surface">Boni</h3>
            <p class="font-hub-body text-hub-body-sm text-light-on-surface-variant">Kucing Domestik • 2 thn</p>
          </div>
        </div>
        <span class="px-2.5 py-1 rounded-full bg-light-primary-container text-light-on-primary-container font-hub-label text-hub-label-sm">4.2 kg</span>
      </header>

      <div class="grid grid-cols-2 gap-hub-gutter-sm pt-hub-gutter-sm border-t border-light-outline-variant">
        <div class="p-2.5 rounded-[12px] bg-light-surface-container-low">
          <p class="font-hub-label text-hub-label-sm text-light-on-surface-variant">Vaksinasi</p>
          <p class="font-hub-label text-hub-label-md text-light-primary mt-0.5">Trikat Lengkap</p>
        </div>
        <div class="p-2.5 rounded-[12px] bg-light-surface-container-low">
          <p class="font-hub-label text-hub-label-sm text-light-on-surface-variant">Alergi Obat</p>
          <p class="font-hub-label text-hub-label-md text-light-on-surface mt-0.5">Tidak Ada</p>
        </div>
      </div>
    </article>

    <article id="sidebar-owner-panel" class="bg-light-surface-container-lowest rounded-[16px] p-hub-gutter-md border border-light-outline-variant flex flex-col gap-hub-gutter-md">
      <header class="flex items-center justify-between">
        <div class="flex items-center gap-2">
          <span class="material-symbols-outlined text-hub-title-md text-light-primary" aria-hidden="true">medication</span>
          <h3 class="font-hub-title text-hub-title-md text-light-on-surface">Resep Digital &amp; Ringkasan</h3>
        </div>
      </header>
      <div class="flex flex-col gap-2.5">
        <div class="p-3 rounded-[12px] bg-light-surface-container-low border border-light-outline-variant flex flex-col gap-1">
          <div class="flex items-center justify-between">
            <span class="font-hub-label text-hub-label-md text-light-on-surface">Ofloxacin Ear Drops</span>
            <span class="px-2 py-0.5 rounded-full bg-warning-container text-on-warning-container font-hub-label text-hub-label-sm">Siap Kirim</span>
          </div>
          <p class="font-hub-body text-hub-body-sm text-light-on-surface-variant">2 tetes pada telinga kanan, 2x sehari selama 7 hari.</p>
        </div>
        <div class="flex items-center gap-2 text-light-on-surface-variant">
          <span class="material-symbols-outlined text-hub-body-lg text-light-primary" aria-hidden="true">local_shipping</span>
          <span class="font-hub-body text-hub-body-sm">Estimasi tiba 1 - 3 jam via kurir farmasi</span>
        </div>
      </div>
      <footer class="pt-hub-gutter-sm border-t border-light-outline-variant flex items-center justify-between gap-2">
        <span class="font-hub-label text-hub-label-md text-light-primary tabular-nums">Rp 65.000 /sesi</span>
        <button type="button" id="btn-redeem" class="px-3.5 py-2 rounded-[12px] bg-light-primary text-light-on-primary font-hub-label text-hub-label-md hover:opacity-90">
          <span>Tebus Obat</span>
        </button>
      </footer>
    </article>

    <article id="sidebar-vet-panel" hidden class="hidden bg-light-surface-container-lowest rounded-[16px] p-hub-gutter-md border border-light-outline-variant flex-col gap-hub-gutter-md">
      <header class="flex items-center justify-between">
        <div class="flex items-center gap-2">
          <span class="material-symbols-outlined text-hub-title-md text-light-primary" aria-hidden="true">clinical_notes</span>
          <h3 class="font-hub-title text-hub-title-md text-light-on-surface">Catatan Klinis (SOAP)</h3>
        </div>
      </header>
      <div class="flex flex-col gap-2">
        <label for="soap-notes" class="font-hub-label text-hub-label-sm text-light-on-surface-variant">Diagnosis &amp; Rencana Terapi</label>
        <textarea id="soap-notes" rows="4" class="w-full p-2.5 rounded-[12px] bg-light-surface-container-low border border-light-outline-variant font-hub-body text-hub-body-sm text-light-on-surface focus:outline-none focus:ring-2 focus:ring-light-primary">S: Pemilik melaporkan Boni sering menggaruk telinga kanan &amp; nafsu makan turun.
O: Kemerahan ringan di pinna kanan (via foto).
A: Suspek otitis eksterna ringan.</textarea>
      </div>
      <footer class="pt-hub-gutter-sm border-t border-light-outline-variant flex items-center justify-end gap-2">
        <button type="button" id="btn-save-soap" class="px-3.5 py-2 rounded-[12px] bg-light-surface-container text-light-primary font-hub-label text-hub-label-md hover:bg-light-surface-container-high">
          <span>Simpan Catatan</span>
        </button>
        <button type="button" id="btn-send-rx" class="px-3.5 py-2 rounded-[12px] bg-light-primary text-light-on-primary font-hub-label text-hub-label-md hover:opacity-90">
          <span>Kirim Resep</span>
        </button>
      </footer>
    </article>
  </aside>

  <div id="hub-toast" role="status" aria-live="polite" hidden class="hidden fixed bottom-6 left-1/2 -translate-x-1/2 px-4 py-2.5 rounded-[12px] bg-light-inverse-surface text-light-inverse-on-surface font-hub-label text-hub-label-md shadow-lg z-50 max-w-[90vw] text-center"></div>
</main>

@endsection

@push('scripts')
<script src="{{ asset('assets/js/chat.js') }}"></script>
@endpush
