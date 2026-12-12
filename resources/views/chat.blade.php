@extends('layouts.app')

@section('title', 'Telekonsultasi - Chat, Voice &amp; Video Call | PawVibe PetCare &amp; Telehealth')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/chat.css') }}?v={{ filemtime(public_path('assets/css/chat.css')) }}"/>
@endpush

@section('content')
<main class="hub flex-1 max-w-[1440px] w-full mx-auto p-hub-gutter-lg grid grid-cols-1 lg:grid-cols-12 gap-hub-gutter-lg items-start bg-light-surface">

  <div class="lg:col-span-12 flex flex-wrap items-center justify-between gap-hub-gutter-md">
    <div>
      <p class="font-hub-label text-hub-label-sm text-light-primary uppercase tracking-wide">Telekonsultasi Hub</p>
      <h1 class="font-hub-headline text-hub-headline-md text-light-on-surface">Chat, Voice &amp; Video Call dengan Dokter Hewan</h1>
    </div>
    <span id="role-badge" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-light-primary-container text-light-on-primary-container font-hub-label text-hub-label-md">
      <span class="material-symbols-outlined text-hub-body-lg" aria-hidden="true">badge</span>
      <span id="role-badge-text"></span>
    </span>
  </div>

  <!-- KOLOM KIRI -->
  <aside class="lg:col-span-3 bg-light-surface-container-lowest rounded-[16px] border border-light-outline-variant p-hub-gutter-md flex flex-col gap-hub-gutter-md">
    <div class="flex items-center justify-between gap-hub-gutter-sm">
      <div>
        <h2 id="sidebar-list-title" class="font-hub-headline text-hub-headline-sm text-light-on-surface">Sesi Konsultasi</h2>
        <p id="sidebar-list-subtitle" class="font-hub-body text-hub-body-sm text-light-on-surface-variant"></p>
      </div>
      <span role="status" class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-success-container text-on-success-container shrink-0">
        <span class="w-2 h-2 rounded-full bg-success" aria-hidden="true"></span>
        <span class="font-hub-label text-hub-label-sm">24/7 Aktif</span>
      </span>
    </div>

    <a id="new-consult" hidden href="#" class="hidden inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-[12px] bg-light-primary text-light-on-primary font-hub-label text-hub-label-md hover:opacity-90">
      <span class="material-symbols-outlined text-hub-body-lg" aria-hidden="true">add</span>
      <span>Konsultasi baru</span>
    </a>

    <div class="relative">
      <span class="material-symbols-outlined text-hub-body-lg text-light-on-surface-variant absolute left-3 top-1/2 -translate-y-1/2" aria-hidden="true">search</span>
      <input id="thread-search" type="search" aria-label="Cari percakapan atau nama hewan" placeholder="Cari dokter atau hewan..." class="w-full pl-9 pr-3 py-2 rounded-[12px] bg-light-surface-container-low border border-light-outline-variant font-hub-body text-hub-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:outline-none focus:ring-2 focus:ring-light-primary">
    </div>

    <div class="flex flex-col gap-hub-gutter-sm" id="thread-list"></div>
    <p id="thread-empty" hidden class="hidden font-hub-body text-hub-body-sm text-light-on-surface-variant px-1">Belum ada percakapan.</p>

    <div class="p-3 rounded-[12px] bg-light-surface-container-low border border-light-outline-variant flex items-center gap-hub-gutter-sm">
      <span class="material-symbols-outlined text-hub-title-md text-light-primary shrink-0" aria-hidden="true">verified_user</span>
      <p class="font-hub-body text-hub-body-sm text-light-on-surface-variant">Chat dan catatan tersimpan di rekam medis. Audio dan video dikirim langsung antar perangkat (WebRTC).</p>
    </div>
  </aside>

  <!-- KOLOM TENGAH -->
  <section class="lg:col-span-6 bg-light-surface-container-lowest rounded-[16px] border border-light-outline-variant flex flex-col overflow-hidden min-h-[720px]">

    <!-- Belum ada percakapan terpilih -->
    <div id="empty-state" hidden class="hidden flex-1 flex-col items-center justify-center gap-hub-gutter-md p-hub-gutter-xl text-center bg-light-surface-container-low">
      <span class="material-symbols-outlined text-light-primary" style="font-size:48px" aria-hidden="true">forum</span>
      <h2 id="empty-title" class="font-hub-headline text-hub-headline-md text-light-on-surface">Belum ada konsultasi</h2>
      <p id="empty-text" class="font-hub-body text-hub-body-md text-light-on-surface-variant max-w-md"></p>
      <form id="start-form" hidden class="hidden w-full max-w-md flex-col gap-3 text-left">
        <label class="flex flex-col gap-1 font-hub-label text-hub-label-md text-light-on-surface-variant">Pilih dokter hewan
          <select id="start-dokter" required class="px-3 py-2.5 rounded-[12px] bg-light-surface-container-lowest border border-light-outline-variant font-hub-body text-hub-body-md text-light-on-surface"></select>
        </label>
        <label class="flex flex-col gap-1 font-hub-label text-hub-label-md text-light-on-surface-variant">Nama hewan
          <input id="start-pet" required maxlength="100" type="text" class="px-3 py-2.5 rounded-[12px] bg-light-surface-container-lowest border border-light-outline-variant font-hub-body text-hub-body-md text-light-on-surface">
        </label>
        <label class="flex flex-col gap-1 font-hub-label text-hub-label-md text-light-on-surface-variant">Jenis hewan
          <select id="start-type" class="px-3 py-2.5 rounded-[12px] bg-light-surface-container-lowest border border-light-outline-variant font-hub-body text-hub-body-md text-light-on-surface">
            <option value="cat">Kucing</option><option value="dog">Anjing</option><option value="rabbit">Kelinci</option><option value="exotic">Hewan eksotis &amp; burung</option>
          </select>
        </label>
        <button type="submit" class="px-4 py-2.5 rounded-[12px] bg-light-primary text-light-on-primary font-hub-label text-hub-label-lg hover:opacity-90">Mulai Konsultasi</button>
      </form>
    </div>

    <div id="conversation-view" class="flex flex-1 flex-col">
    <header class="px-hub-gutter-lg py-hub-gutter-md border-b border-light-outline-variant flex flex-wrap items-center justify-between gap-hub-gutter-md bg-light-surface-container-lowest">
      <div class="flex items-center gap-3">
        <div class="relative">
          <div id="active-partner-avatar" class="w-11 h-11 rounded-full bg-light-secondary-container text-light-on-secondary-container flex items-center justify-center font-hub-label text-hub-label-lg" aria-hidden="true"></div>
          <span class="absolute bottom-0 right-0 w-3 h-3 rounded-full bg-success ring-2 ring-light-surface-container-lowest" aria-hidden="true"></span>
        </div>
        <div>
          <div class="flex items-center gap-2">
            <h2 id="active-partner-name" class="font-hub-headline text-hub-headline-sm text-light-on-surface"></h2>
            <span id="active-partner-badge-wrap" class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-light-primary-container text-light-on-primary-container font-hub-label text-hub-label-sm">
              <span class="material-symbols-outlined text-hub-body-sm" aria-hidden="true">verified</span>
              <span>PBHI</span>
            </span>
          </div>
          <p id="active-partner-meta" class="font-hub-body text-hub-body-sm text-light-on-surface-variant"></p>
        </div>
      </div>

      <div role="tablist" aria-label="Pilih metode komunikasi" class="inline-flex p-1 rounded-[12px] bg-light-surface-container border border-light-outline-variant gap-1">
        <button type="button" role="tab" id="mode-tab-chat" data-mode="chat" aria-selected="true" aria-controls="panel-chat" class="inline-flex items-center gap-1.5 px-3 py-2 rounded-[6px] bg-light-primary text-light-on-primary transition-colors duration-state-change">
          <span class="material-symbols-outlined text-hub-body-lg" aria-hidden="true">chat</span><span class="font-hub-label text-hub-label-md">Chat</span>
        </button>
        <button type="button" role="tab" id="mode-tab-voice" data-mode="voice" aria-selected="false" aria-controls="panel-voice" class="inline-flex items-center gap-1.5 px-3 py-2 rounded-[6px] text-light-on-surface-variant hover:text-light-on-surface transition-colors duration-state-change">
          <span class="material-symbols-outlined text-hub-body-lg" aria-hidden="true">call</span><span class="font-hub-label text-hub-label-md">Voice Call</span>
        </button>
        <button type="button" role="tab" id="mode-tab-video" data-mode="video" aria-selected="false" aria-controls="panel-video" class="inline-flex items-center gap-1.5 px-3 py-2 rounded-[6px] text-light-on-surface-variant hover:text-light-on-surface transition-colors duration-state-change">
          <span class="material-symbols-outlined text-hub-body-lg" aria-hidden="true">videocam</span><span class="font-hub-label text-hub-label-md">Video Call</span>
        </button>
      </div>
    </header>

    <!-- PANEL CHAT -->
    <div id="panel-chat" role="tabpanel" aria-labelledby="mode-tab-chat" class="flex-1 flex flex-col justify-between bg-light-surface-container-low">
      <div id="chat-messages" class="p-hub-gutter-lg flex flex-col gap-hub-gutter-md overflow-y-auto h-[480px] max-h-[540px]">
        <div class="flex justify-center">
          <span id="chat-divider" class="px-3 py-1 rounded-full bg-light-surface-container text-light-on-surface-variant font-hub-label text-hub-label-sm"></span>
        </div>
      </div>

      <div class="p-hub-gutter-md bg-light-surface-container-lowest border-t border-light-outline-variant flex flex-col gap-2">
        <div id="chip-row" class="flex flex-wrap items-center gap-2"></div>
        <form id="chat-form" class="flex items-center gap-2">
          <button type="button" data-attach aria-label="Lampirkan foto gejala" class="w-10 h-10 rounded-full bg-light-surface-container-low text-light-on-surface-variant hover:text-light-primary flex items-center justify-center shrink-0">
            <span class="material-symbols-outlined text-hub-title-md" aria-hidden="true">attach_file</span>
          </button>
          <input id="chat-input" type="text" autocomplete="off" maxlength="2000" aria-label="Tulis pesan" placeholder="Tulis pesan..." class="flex-1 px-4 py-2.5 rounded-full bg-light-surface-container-low border border-light-outline-variant font-hub-body text-hub-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:outline-none focus:ring-2 focus:ring-light-primary">
          <button type="submit" aria-label="Kirim pesan" class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-full bg-light-primary text-light-on-primary font-hub-label text-hub-label-lg hover:opacity-90 shrink-0">
            <span>Kirim</span><span class="material-symbols-outlined text-hub-body-lg" aria-hidden="true">send</span>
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
          <span id="voice-badge-text">Siap memanggil</span>
        </span>
        <span id="voice-timer" class="font-hub-label text-hub-label-lg text-light-on-surface tabular-nums">00:00</span>
      </div>

      <div class="my-auto py-8 flex flex-col items-center text-center gap-hub-gutter-md">
        <div class="relative">
          <div class="w-36 h-36 rounded-full p-1.5 bg-light-primary-container">
            <div id="voice-avatar" class="w-full h-full rounded-full bg-light-primary text-light-on-primary flex items-center justify-center font-hub-headline text-hub-headline-lg" aria-hidden="true"></div>
          </div>
          <span class="absolute bottom-2 right-2 w-8 h-8 rounded-full bg-light-primary text-light-on-primary flex items-center justify-center ring-4 ring-light-surface-container-low">
            <span class="material-symbols-outlined text-hub-body-lg" aria-hidden="true">graphic_eq</span>
          </span>
        </div>
        <div class="flex flex-col gap-1">
          <h3 id="voice-partner-name" class="font-hub-headline text-hub-headline-md text-light-on-surface"></h3>
          <p id="voice-subtitle" class="font-hub-body text-hub-body-md text-light-on-surface-variant"></p>
        </div>
        <div id="voice-bars" class="flex items-center justify-center gap-1.5 h-10" aria-hidden="true">
          <span class="w-1.5 h-4 rounded-full bg-light-primary"></span><span class="w-1.5 h-7 rounded-full bg-light-primary"></span>
          <span class="w-1.5 h-10 rounded-full bg-light-primary"></span><span class="w-1.5 h-6 rounded-full bg-light-primary"></span>
          <span class="w-1.5 h-9 rounded-full bg-light-primary"></span><span class="w-1.5 h-5 rounded-full bg-light-primary"></span>
          <span class="w-1.5 h-8 rounded-full bg-light-primary"></span><span class="w-1.5 h-4 rounded-full bg-light-primary"></span>
        </div>
      </div>

      <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-[24px] p-4 flex flex-wrap items-center justify-center gap-4">
        <button type="button" data-toggle="mic" aria-pressed="false" aria-label="Bisukan mikrofon" class="w-12 h-12 rounded-full bg-light-surface-container text-light-on-surface hover:bg-light-surface-container-high flex items-center justify-center transition-colors duration-state-change">
          <span class="material-symbols-outlined text-hub-headline-sm" aria-hidden="true">mic</span>
        </button>
        <button type="button" data-toggle="speaker" aria-pressed="false" aria-label="Matikan speaker" class="w-12 h-12 rounded-full bg-light-surface-container text-light-on-surface hover:bg-light-surface-container-high flex items-center justify-center transition-colors duration-state-change">
          <span class="material-symbols-outlined text-hub-headline-sm" aria-hidden="true">volume_up</span>
        </button>
        <button type="button" id="voice-start" class="inline-flex items-center gap-2 px-5 h-12 rounded-full bg-light-primary text-light-on-primary hover:opacity-90 font-hub-label text-hub-label-md">
          <span class="material-symbols-outlined text-hub-title-md" aria-hidden="true">call</span><span>Mulai Panggilan</span>
        </button>
        <button type="button" data-go="chat" aria-label="Buka chat" class="w-12 h-12 rounded-full bg-light-surface-container text-light-on-surface hover:bg-light-surface-container-high flex items-center justify-center transition-colors duration-state-change">
          <span class="material-symbols-outlined text-hub-headline-sm" aria-hidden="true">chat</span>
        </button>
        <button type="button" id="voice-end" hidden aria-label="Akhiri panggilan suara" class="hidden w-12 h-12 rounded-full bg-light-error text-light-on-error hover:opacity-90 flex items-center justify-center transition-opacity duration-state-change">
          <span class="material-symbols-outlined text-hub-headline-sm" aria-hidden="true">call_end</span>
        </button>
      </div>
    </div>

    <!-- PANEL VIDEO CALL -->
    <div id="panel-video" role="tabpanel" aria-labelledby="mode-tab-video" hidden class="hidden flex-1 flex-col justify-between bg-light-inverse-surface p-hub-gutter-md gap-hub-gutter-md">
      <div class="relative flex-1 min-h-[460px] rounded-[24px] overflow-hidden bg-light-on-background">
        <div id="video-placeholder" class="absolute inset-0 flex flex-col items-center justify-center gap-3 text-light-inverse-on-surface">
          <div id="video-avatar" class="w-28 h-28 rounded-full bg-light-primary text-light-on-primary flex items-center justify-center font-hub-headline text-hub-headline-lg" aria-hidden="true"></div>
          <p id="video-hint" class="font-hub-body text-hub-body-md">Tekan “Mulai Video Call” untuk memanggil.</p>
        </div>
        <video id="video-remote" autoplay playsinline muted class="hidden absolute inset-0 w-full h-full object-cover"></video>

        <div class="absolute top-4 left-4 right-4 flex items-center justify-between gap-2">
          <div role="status" aria-live="polite" class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-light-inverse-surface text-light-inverse-on-surface">
            <span id="video-dot" class="w-2.5 h-2.5 rounded-full bg-light-outline" aria-hidden="true"></span>
            <span id="video-status" class="font-hub-label text-hub-label-md">Siap memanggil</span>
            <span id="video-timer" class="font-hub-label text-hub-label-md tabular-nums">00:00</span>
          </div>
          <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-light-surface-container-lowest text-light-primary shadow-sm">
            <span class="material-symbols-outlined text-hub-body-lg" aria-hidden="true">pets</span>
            <span id="video-pet" class="font-hub-label text-hub-label-md"></span>
          </div>
        </div>

        <div class="absolute bottom-4 right-4 w-44 h-32 rounded-[16px] overflow-hidden border-2 border-light-surface-container-lowest shadow-lg bg-light-on-surface flex items-center justify-center">
          <span id="video-self-off" class="material-symbols-outlined text-light-inverse-on-surface" style="font-size:32px" aria-hidden="true">videocam_off</span>
          <video id="video-self" autoplay muted playsinline class="hidden absolute inset-0 w-full h-full object-cover" style="transform:scaleX(-1)"></video>
          <span class="absolute bottom-1.5 left-2 px-2 py-0.5 rounded-[6px] bg-light-inverse-surface text-light-inverse-on-surface font-hub-label text-hub-label-sm">Anda</span>
        </div>

        <div class="absolute bottom-4 left-4 px-3 py-1.5 rounded-[12px] bg-light-inverse-surface text-light-inverse-on-surface">
          <p id="video-partner-name" class="font-hub-label text-hub-label-lg"></p>
          <p id="video-partner-sub" class="font-hub-body text-hub-body-sm text-light-primary-container"></p>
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
          <button type="button" data-attach aria-label="Kirim foto gejala ke chat" class="w-11 h-11 rounded-full bg-light-surface-container text-light-on-surface hover:bg-light-surface-container-high flex items-center justify-center transition-colors duration-state-change">
            <span class="material-symbols-outlined text-hub-title-md" aria-hidden="true">add_photo_alternate</span>
          </button>
        </div>
        <div class="flex items-center gap-2">
          <button type="button" id="video-start" class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-full bg-light-primary text-light-on-primary hover:opacity-90 font-hub-label text-hub-label-md">
            <span class="material-symbols-outlined text-hub-body-lg" aria-hidden="true">videocam</span><span>Mulai Video Call</span>
          </button>
          <button type="button" data-go="chat" class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-full bg-light-surface-container text-light-primary hover:bg-light-surface-container-high font-hub-label text-hub-label-md">
            <span class="material-symbols-outlined text-hub-body-lg" aria-hidden="true">chat</span><span>Buka Chat</span>
          </button>
          <button type="button" id="video-end" hidden class="hidden inline-flex items-center gap-1.5 px-4 py-2.5 rounded-full bg-light-error text-light-on-error hover:opacity-90 font-hub-label text-hub-label-md">
            <span class="material-symbols-outlined text-hub-body-lg" aria-hidden="true">call_end</span><span>Akhiri Sesi</span>
          </button>
        </div>
      </div>
    </div>
    </div>
  </section>

  <!-- KOLOM KANAN -->
  <aside id="right-col" class="lg:col-span-3 flex flex-col gap-hub-gutter-md">
    <article id="pet-card" class="bg-light-surface-container-lowest rounded-[16px] p-hub-gutter-md border border-light-outline-variant flex flex-col gap-hub-gutter-md">
      <header class="flex items-center gap-2.5">
        <div class="w-11 h-11 rounded-[12px] bg-light-primary-container text-light-on-primary-container flex items-center justify-center">
          <span class="material-symbols-outlined text-hub-title-md" aria-hidden="true">pets</span>
        </div>
        <div>
          <h3 id="pet-name" class="font-hub-headline text-hub-headline-sm text-light-on-surface"></h3>
          <p id="pet-type" class="font-hub-body text-hub-body-sm text-light-on-surface-variant"></p>
        </div>
      </header>
      <p id="pet-owner" class="font-hub-body text-hub-body-sm text-light-on-surface-variant"></p>
    </article>

    <article id="sidebar-owner-panel" hidden class="hidden bg-light-surface-container-lowest rounded-[16px] p-hub-gutter-md border border-light-outline-variant flex-col gap-hub-gutter-md">
      <header class="flex items-center gap-2">
        <span class="material-symbols-outlined text-hub-title-md text-light-primary" aria-hidden="true">medication</span>
        <h3 class="font-hub-title text-hub-title-md text-light-on-surface">Resep Digital</h3>
      </header>
      <p id="rx-view" class="font-hub-body text-hub-body-sm text-light-on-surface-variant whitespace-pre-line"></p>
    </article>

    <article id="sidebar-vet-panel" hidden class="hidden bg-light-surface-container-lowest rounded-[16px] p-hub-gutter-md border border-light-outline-variant flex-col gap-hub-gutter-md">
      <header class="flex items-center gap-2">
        <span class="material-symbols-outlined text-hub-title-md text-light-primary" aria-hidden="true">clinical_notes</span>
        <h3 class="font-hub-title text-hub-title-md text-light-on-surface">Catatan Klinis (SOAP)</h3>
      </header>
      <div class="flex flex-col gap-2">
        <label for="soap-notes" class="font-hub-label text-hub-label-sm text-light-on-surface-variant">Diagnosis &amp; Rencana Terapi</label>
        <textarea id="soap-notes" rows="4" maxlength="5000" class="w-full p-2.5 rounded-[12px] bg-light-surface-container-low border border-light-outline-variant font-hub-body text-hub-body-sm text-light-on-surface focus:outline-none focus:ring-2 focus:ring-light-primary"></textarea>
        <label for="rx-notes" class="font-hub-label text-hub-label-sm text-light-on-surface-variant">Resep obat</label>
        <textarea id="rx-notes" rows="3" maxlength="5000" class="w-full p-2.5 rounded-[12px] bg-light-surface-container-low border border-light-outline-variant font-hub-body text-hub-body-sm text-light-on-surface focus:outline-none focus:ring-2 focus:ring-light-primary"></textarea>
      </div>
      <footer class="pt-hub-gutter-sm border-t border-light-outline-variant flex items-center justify-end gap-2">
        <button type="button" id="btn-save-soap" class="px-3.5 py-2 rounded-[12px] bg-light-surface-container text-light-primary font-hub-label text-hub-label-md hover:bg-light-surface-container-high">Simpan Catatan</button>
        <button type="button" id="btn-send-rx" class="px-3.5 py-2 rounded-[12px] bg-light-primary text-light-on-primary font-hub-label text-hub-label-md hover:opacity-90">Kirim Resep</button>
      </footer>
    </article>
  </aside>

  <!-- Panggilan masuk -->
  <div id="incoming-call" role="alertdialog" aria-labelledby="incoming-title" hidden class="hidden fixed inset-0 z-50 items-center justify-center bg-black/50 p-4">
    <div class="w-full max-w-sm rounded-[24px] bg-light-surface-container-lowest p-hub-gutter-lg flex flex-col items-center gap-hub-gutter-md text-center shadow-lg">
      <div id="incoming-avatar" class="w-20 h-20 rounded-full bg-light-primary text-light-on-primary flex items-center justify-center font-hub-headline text-hub-headline-md" aria-hidden="true"></div>
      <div>
        <h2 id="incoming-title" class="font-hub-headline text-hub-headline-sm text-light-on-surface"></h2>
        <p id="incoming-sub" class="font-hub-body text-hub-body-md text-light-on-surface-variant"></p>
      </div>
      <div class="flex items-center gap-3">
        <button type="button" id="incoming-decline" class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-full bg-light-error text-light-on-error font-hub-label text-hub-label-md hover:opacity-90">
          <span class="material-symbols-outlined text-hub-body-lg" aria-hidden="true">call_end</span><span>Tolak</span>
        </button>
        <button type="button" id="incoming-accept" class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-full bg-success text-on-success font-hub-label text-hub-label-md hover:opacity-90">
          <span class="material-symbols-outlined text-hub-body-lg" aria-hidden="true">call</span><span>Terima</span>
        </button>
      </div>
    </div>
  </div>

  <audio id="remote-audio" autoplay></audio>
  <div id="hub-toast" role="status" aria-live="polite" hidden class="hidden fixed bottom-6 left-1/2 -translate-x-1/2 px-4 py-2.5 rounded-[12px] bg-light-inverse-surface text-light-inverse-on-surface font-hub-label text-hub-label-md shadow-lg z-50 max-w-[90vw] text-center"></div>
</main>

@endsection

@push('scripts')
<script>window.PAWVIBE = @json($config, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);</script>
<script src="{{ asset('assets/js/chat.js') }}?v={{ filemtime(public_path('assets/js/chat.js')) }}"></script>
@endpush
