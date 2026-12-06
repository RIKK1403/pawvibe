@extends('layouts.app')

@section('title', 'PawVibe PetCare &amp; Telehealth - Konsultasi Dokter Hewan 24/7')

@section('content')
<!-- ================= HERO SECTION ================= -->
<section class="relative overflow-hidden pt-8 pb-16 lg:pt-14 lg:pb-24 bg-gradient-to-b from-surface via-background to-surface" id="home">
<!-- Subtle Background Organic Radial Orbs -->
<div class="absolute -top-24 -left-24 w-96 h-96 bg-primary-fixed/25 rounded-full blur-3xl pointer-events-none"></div>
<div class="absolute top-1/3 -right-24 w-80 h-80 bg-surface-container-high rounded-full blur-3xl pointer-events-none"></div>
<div class="max-w-7xl mx-auto px-6 lg:px-12 relative z-10">
<div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
<!-- Left Column: Copy & Booking Bar -->
<div class="lg:col-span-7 flex flex-col gap-6">
<!-- Badge Status -->
<div class="inline-flex items-center gap-2 self-start bg-surface-container px-3.5 py-1.5 rounded-full border border-outline-variant/30">
<span class="w-2.5 h-2.5 rounded-full bg-primary animate-pulse"></span>
<span class="font-label-sm text-label-sm text-primary font-semibold tracking-wide">
              Layanan Medis Darurat &amp; Telekonsultasi Aktif 24/7
            </span>
</div>
<!-- Hero Headline -->
<h1 class="font-headline-xl text-headline-xl lg:font-display-lg lg:text-display-lg text-primary tracking-tight">
            Konsultasi Dokter Hewan Terbaik untuk Sahabat Setia Anda
          </h1>
<!-- Hero Subheadline -->
<p class="font-body-xl text-body-xl text-secondary max-w-2xl leading-relaxed">
            Layanan kesehatan hewan berlisensi kapan pun Anda butuhkan. Dapatkan panduan medis terpercaya melalui video call, chat dokter instan, hingga kunjungan langsung ke rumah untuk anjing, kucing, dan hewan eksotis kesayangan Anda.
          </p>
<!-- Quick Interactive Booking Widget -->
<div class="bg-surface-container-lowest p-4 lg:p-5 rounded-xl custom-subtle-border custom-card-shadow mt-2">
<div class="text-on-surface-variant font-label-md text-label-md mb-3 flex items-center gap-2">
<span class="material-symbols-outlined text-primary text-[18px]" data-icon="search_check">search_check</span>
<span>Temukan Dokter Hewan Tepat Sekarang</span>
</div>
<form class="grid grid-cols-1 md:grid-cols-3 gap-3" id="booking">
<!-- Hewan Peliharaan Select -->
<div class="flex flex-col gap-1">
<label class="font-label-sm text-label-sm text-secondary font-medium" for="pet-type">Jenis Hewan</label>
<div class="relative">
<select class="w-full bg-surface-container-low border border-outline-variant/40 rounded-lg text-on-surface font-body-sm text-body-sm px-3 py-2.5 appearance-none focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent" id="pet-type">
<option value="cat">Kucing (Feline)</option>
<option value="dog">Anjing (Canine)</option>
<option value="rabbit">Kelinci &amp; Hewan Kecil</option>
<option value="exotic">Hewan Eksotis &amp; Burung</option>
</select>
<span class="material-symbols-outlined pointer-events-none absolute right-2.5 top-3 text-secondary text-[18px]" data-icon="arrow_drop_down">arrow_drop_down</span>
</div>
</div>
<!-- Topik Konsultasi Select -->
<div class="flex flex-col gap-1">
<label class="font-label-sm text-label-sm text-secondary font-medium" for="consult-topic">Keluhan / Topik</label>
<div class="relative">
<select class="w-full bg-surface-container-low border border-outline-variant/40 rounded-lg text-on-surface font-body-sm text-body-sm px-3 py-2.5 appearance-none focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent" id="consult-topic">
<option value="general">Pemeriksaan Umum &amp; Flu</option>
<option value="nutrition">Nutrisi, Berat &amp; Diet</option>
<option value="dermatology">Dermatologi &amp; Masalah Kulit</option>
<option value="behavior">Perilaku &amp; Gejala Stres</option>
<option value="digestive">Pencernaan &amp; Muntah/Diare</option>
</select>
<span class="material-symbols-outlined pointer-events-none absolute right-2.5 top-3 text-secondary text-[18px]" data-icon="arrow_drop_down">arrow_drop_down</span>
</div>
</div>
<!-- Action Button -->
<div class="flex flex-col justify-end">
<button class="w-full h-[42px] bg-primary-container hover:bg-primary text-on-primary font-label-md text-label-md rounded-lg flex items-center justify-center gap-2 active:scale-[0.98] transition-transform duration-150" type="submit">
<span class="material-symbols-outlined text-[18px]" data-icon="search">search</span>
<span>Cari Dokter Hewan</span>
</button>
</div>
</form>
<p aria-live="polite" class="hidden mt-3 font-body-sm text-body-sm text-primary" id="search-status" role="status"></p>
</div>
<!-- Trust Badges Bar -->
<div class="grid grid-cols-3 gap-4 pt-3 border-t border-outline-variant/20 mt-2">
<div class="flex items-center gap-2">
<div class="w-8 h-8 rounded-full bg-tertiary-fixed flex items-center justify-center text-tertiary shrink-0">
<span class="material-symbols-outlined text-[18px]" data-icon="star" data-weight="fill" style="font-variation-settings: 'FILL' 1;">star</span>
</div>
<div class="flex flex-col">
<span class="font-headline-sm text-headline-sm text-primary leading-tight">4.9 / 5</span>
<span class="font-label-sm text-label-sm text-secondary">12.000+ Klien Puas</span>
</div>
</div>
<div class="flex items-center gap-2">
<div class="w-8 h-8 rounded-full bg-secondary-fixed flex items-center justify-center text-primary shrink-0">
<span class="material-symbols-outlined text-[18px]" data-icon="verified_user">verified_user</span>
</div>
<div class="flex flex-col">
<span class="font-headline-sm text-headline-sm text-primary leading-tight">150+ Dokter</span>
<span class="font-label-sm text-label-sm text-secondary">Sertifikasi PBHI</span>
</div>
</div>
<div class="flex items-center gap-2">
<div class="w-8 h-8 rounded-full bg-surface-container-high flex items-center justify-center text-primary shrink-0">
<span class="material-symbols-outlined text-[18px]" data-icon="speed">speed</span>
</div>
<div class="flex flex-col">
<span class="font-headline-sm text-headline-sm text-primary leading-tight">&lt; 5 Menit</span>
<span class="font-label-sm text-label-sm text-secondary">Respons Medis Cepat</span>
</div>
</div>
</div>
</div>
<!-- Right Column: Hero Visual Showcase & Floating Micro-Widgets -->
<div class="lg:col-span-5 relative">
<!-- Main Hero Image Frame -->
<div class="relative mx-auto max-w-md lg:max-w-none rounded-2xl overflow-hidden custom-subtle-border bg-surface-container-lowest shadow-xl">
<img class="w-full h-[450px] object-cover" data-alt="A warm, compassionate female licensed veterinarian in clean teal medical scrubs smiling gently while examining an alert, calm golden retriever puppy in a bright, modern veterinary clinic. Natural morning sunlight streams through expansive floor-to-ceiling glass windows, highlighting soothing pastel sage walls, sterile clinical equipment in soft focus, and organic wood accents. The overall atmosphere conveys profound safety, medical precision, and humanistic animal care." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBKmak1K-awODlvgOL_RRMtAYr8KyGEia2SlBLxG3muZZzI1OBWQYjQQfFQj3kOyzgsqnN6SwGoeDxadnlsUrQZkshzis_e4UmfA0CWDFOHhkTvKFJrh9LdCsneY5FesZWnjJv1Q6asl7ay7aNN446fSQgshgTwH41CIi9m5OkC5941nWs8Xbe3hpRXkDu7fIVBrLgUy2S71PwNbBlHwR47ndquG3pz69Ya6lAg11wCEe1sdK4-MX0e"/>
<div class="absolute inset-0 bg-gradient-to-t from-primary/80 via-transparent to-transparent flex items-end p-6">
<div class="text-on-primary">
<span class="px-2.5 py-1 rounded-full bg-primary-fixed text-on-primary-fixed font-label-sm text-label-sm font-semibold mb-2 inline-block">
                  Live Clinic Session
                </span>
<p class="font-headline-sm text-headline-sm font-bold">Konsultasi Tatap Muka Virtual</p>
<p class="font-body-sm text-body-sm opacity-90">Diagnosis akurat tanpa membuat hewan kesayangan Anda stres di perjalanan.</p>
</div>
</div>
</div>
<!-- Floating Consultation Card (Species / Vital Badge) -->
<div class="absolute -bottom-6 -left-6 bg-surface-container-lowest rounded-xl p-4 custom-subtle-border custom-card-shadow max-w-[260px] hidden sm:flex items-center gap-3">
<div class="w-12 h-12 rounded-lg bg-surface-container-low flex items-center justify-center text-primary shrink-0">
<span class="material-symbols-outlined text-[28px]" data-icon="ecg_heart">ecg_heart</span>
</div>
<div>
<div class="flex items-center gap-1.5">
<span class="w-2 h-2 rounded-full bg-primary"></span>
<span class="font-label-sm text-label-sm text-primary font-bold">Status: All Clear</span>
</div>
<p class="font-label-md text-label-md text-on-surface font-semibold">Milo (Golden Retriever)</p>
<p class="font-label-sm text-label-sm text-secondary">Vaksin Booster Selesai</p>
</div>
</div>
<!-- Floating Urgent Badge -->
<div class="absolute -top-4 -right-4 bg-tertiary-fixed rounded-xl p-3 custom-subtle-border shadow-lg flex items-center gap-2 max-w-[200px]">
<span class="material-symbols-outlined text-tertiary text-[24px]" data-icon="support_agent">support_agent</span>
<div>
<p class="font-label-sm text-label-sm font-bold text-on-tertiary-fixed leading-tight">Dokter Jaga 24 Jam</p>
<p class="font-label-sm text-label-sm text-tertiary text-[0.7rem] leading-none">Standby untuk darurat</p>
</div>
</div>
</div>
</div>
</div>
</section>
<!-- ================= 3 LANGKAH PRAKTIS (Cara Kerja) ================= -->
<section class="py-16 bg-surface-container-lowest custom-subtle-border border-y" id="how-it-works">
<div class="max-w-7xl mx-auto px-6 lg:px-12">
<div class="text-center max-w-2xl mx-auto mb-12">
<span class="px-3 py-1 rounded-full bg-surface-container text-primary font-label-sm text-label-sm font-semibold tracking-wider uppercase">
          Alur Mudah &amp; Ramah
        </span>
<h2 class="font-headline-lg text-headline-lg text-primary mt-2">
          3 Langkah Cepat Konsultasi dari Rumah
        </h2>
<p class="font-body-md text-body-md text-secondary mt-2">
          Perawatan medis kelas rumah sakit kini dapat diakses dalam genggaman, menjaga kenyamanan hewan tanpa rasa cemas.
        </p>
</div>
<div class="grid grid-cols-1 md:grid-cols-3 gap-8 relative">
<!-- Step 1 -->
<div class="bg-surface-container-low p-8 rounded-2xl custom-subtle-border relative group hover:bg-surface-container transition-colors duration-200">
<div class="w-12 h-12 rounded-xl bg-primary text-on-primary flex items-center justify-center font-headline-sm text-headline-sm mb-6">
            1
          </div>
<h3 class="font-headline-sm text-headline-sm text-on-surface mb-3">Pilih Dokter Spesialis</h3>
<p class="font-body-md text-body-md text-secondary leading-relaxed">
            Telusuri profil lebih dari 150+ dokter hewan berizin resmi berdasarkan pengalaman, spesialisasi jenis hewan, ulasan pemilik, dan ketersediaan waktu.
          </p>
<div class="mt-6 flex items-center gap-2 text-primary font-label-md text-label-md">
<span>Filter dokter ahli</span>
<span class="material-symbols-outlined text-[16px]" data-icon="chevron_right">chevron_right</span>
</div>
</div>
<!-- Step 2 -->
<div class="bg-surface-container-low p-8 rounded-2xl custom-subtle-border relative group hover:bg-surface-container transition-colors duration-200">
<div class="w-12 h-12 rounded-xl bg-primary text-on-primary flex items-center justify-center font-headline-sm text-headline-sm mb-6">
            2
          </div>
<h3 class="font-headline-sm text-headline-sm text-on-surface mb-3">Jadwalkan Telekonsultasi</h3>
<p class="font-body-md text-body-md text-secondary leading-relaxed">
            Pilih metode yang paling nyaman: chat cepat darurat, panggilan video definisi tinggi (HD), atau jadwalkan kunjungan dokter ke tempat tinggal Anda.
          </p>
<div class="mt-6 flex items-center gap-2 text-primary font-label-md text-label-md">
<span>Pilihan jadwal fleksibel</span>
<span class="material-symbols-outlined text-[16px]" data-icon="chevron_right">chevron_right</span>
</div>
</div>
<!-- Step 3 -->
<div class="bg-surface-container-low p-8 rounded-2xl custom-subtle-border relative group hover:bg-surface-container transition-colors duration-200">
<div class="w-12 h-12 rounded-xl bg-primary text-on-primary flex items-center justify-center font-headline-sm text-headline-sm mb-6">
            3
          </div>
<h3 class="font-headline-sm text-headline-sm text-on-surface mb-3">Resep Digital &amp; Perawatan</h3>
<p class="font-body-md text-body-md text-secondary leading-relaxed">
            Terima pet health summary resmi, petunjuk dosis obat, serta resep digital yang langsung diantar kurir ke depan pintu rumah Anda di hari yang sama.
          </p>
<div class="mt-6 flex items-center gap-2 text-primary font-label-md text-label-md">
<span>Pengantaran obat cepat</span>
<span class="material-symbols-outlined text-[16px]" data-icon="chevron_right">chevron_right</span>
</div>
</div>
</div>
</div>
</section>
<!-- ================= DOKTER HEWAN UNGGULAN (Veterinarians Showcase) ================= -->
<section class="py-20 bg-background" id="vets">
<div class="max-w-7xl mx-auto px-6 lg:px-12">
<div class="flex flex-col md:flex-row md:items-end justify-between mb-12 gap-4">
<div>
<span class="px-3 py-1 rounded-full bg-surface-container text-primary font-label-sm text-label-sm font-semibold tracking-wider uppercase">
            Tim Medis Terpercaya
          </span>
<h2 class="font-headline-lg text-headline-lg text-primary mt-2">
            Dokter Hewan Unggulan PawVibe
          </h2>
<p class="font-body-md text-body-md text-secondary mt-1">
            Didukung oleh praktisi veteriner lulusan universitas ternama dan terakreditasi resmi PBHI.
          </p>
</div>
<a class="inline-flex items-center gap-1 text-primary hover:text-primary-container font-label-md text-label-md font-semibold group" href="#vets">
<span>Lihat Semua 150+ Dokter</span>
<span class="material-symbols-outlined text-[18px] group-hover:translate-x-1 transition-transform" data-icon="arrow_forward">arrow_forward</span>
</a>
</div>
<!-- Doctor Cards Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
<!-- Card 1: Drh. Sarah Amanda -->
<div class="bg-surface-container-lowest rounded-2xl p-6 custom-subtle-border custom-card-shadow custom-card-shadow-hover transition-all duration-200 flex flex-col justify-between" data-pets="cat" data-topics="general,dermatology,digestive" data-vet-card>
<div>
<!-- Header: Photo & Online Status -->
<div class="flex items-start gap-4 mb-4">
<div class="relative">
<img class="w-16 h-16 rounded-xl object-cover" data-alt="Close up professional portrait of Drh. Sarah Amanda, an Indonesian female veterinarian with a warm, caring smile wearing clinical teal medical scrubs and a stethoscope around her neck. The studio lighting is soft and neutral, casting a calm ambiance with clean, pale mint bokeh in the background. Her posture radiates confidence, gentleness, and professional medical authority." src="https://lh3.googleusercontent.com/aida-public/AB6AXuAiLg4tV494Pq_Wpx3ugpsl2Pek3agP5Nj23-a8p5TqmBL6khrHI1vnjG9Jk6IP-PGumz_pdrH9xV86jyfIqeU3lW3qLX-ro8UhvxTduIxOc77jpaTkGqzfk-Xc4tHPx2SSm-H_tOFJ0S1V_aXWBgBeVaqaVLPMULbXcYKGtG_Flcz3MpIXpbD3rFCuCN8EHEVZLnuT3FcxSr9E1zGAc8weOo9-wZGDMoDr4VcuFb_mpT455w3hZzsd"/>
<span class="absolute -top-1 -right-1 w-3.5 h-3.5 bg-primary-fixed-dim rounded-full border-2 border-surface-container-lowest" title="Online Sekarang"></span>
</div>
<div class="flex-1">
<div class="flex items-center justify-between">
<h3 class="font-headline-sm text-headline-sm text-on-surface">Drh. Sarah Amanda</h3>
</div>
<p class="font-label-md text-label-md text-secondary font-medium">Spesialis Kucing &amp; Penyakit Dalam</p>
<div class="flex items-center gap-1.5 mt-1 text-tertiary font-label-sm text-label-sm">
<span class="material-symbols-outlined text-[16px] text-tertiary-container" data-icon="star" data-weight="fill" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="font-bold text-on-surface">4.95</span>
<span class="text-secondary">(1,420 sesi)</span>
</div>
</div>
</div>
<!-- Badges -->
<div class="flex flex-wrap gap-2 mb-4">
<span class="px-2.5 py-1 bg-surface-container text-primary font-label-sm text-label-sm rounded-md">8 Tahun Pengalaman</span>
<span class="px-2.5 py-1 bg-surface-container text-primary font-label-sm text-label-sm rounded-md">Feline Medicine Cert.</span>
</div>
<p class="font-body-sm text-body-sm text-secondary mb-6 leading-relaxed">
              Fokus mendalam pada penanganan penyakit ginjal, gastroenteritis kucing, manajemen diet lanjut usia, dan penanganan kucing cemas.
            </p>
</div>
<!-- Bottom Fee & Action -->
<div class="pt-4 border-t border-outline-variant/20 flex items-center justify-between">
<div>
<span class="font-label-sm text-label-sm text-secondary block">Biaya Konsultasi</span>
<span class="font-headline-sm text-headline-sm text-primary font-bold">Rp 65.000<span class="font-body-sm text-body-sm text-secondary font-normal"> /sesi</span></span>
</div>
<button class="bg-primary text-on-primary hover:bg-primary-container px-4 py-2 rounded-lg font-label-md text-label-md active:scale-[0.98] transition-transform" data-book-doctor="Drh. Sarah Amanda" type="button">
              Jadwalkan Konsultasi
            </button>
</div>
</div>
<!-- Card 2: Drh. Kevin Prasetyo -->
<div class="bg-surface-container-lowest rounded-2xl p-6 custom-subtle-border custom-card-shadow custom-card-shadow-hover transition-all duration-200 flex flex-col justify-between" data-pets="dog" data-topics="general,behavior" data-vet-card>
<div>
<div class="flex items-start gap-4 mb-4">
<div class="relative">
<img class="w-16 h-16 rounded-xl object-cover" data-alt="Professional portrait of Drh. Kevin Prasetyo, an Indonesian male veterinary surgeon with a reassuring, friendly demeanor wearing modern navy-teal clinical scrubs. In the background, modern medical displays show subtle vital charts in a soft-focus consultation suite. Clean natural studio lighting illuminates his face, conveying exceptional clinical precision, warmth, and reliable expertise." src="https://lh3.googleusercontent.com/aida-public/AB6AXuAcs3Bxgxb_qZET-Yq-T8T3RsXvotrJOkGOh94zlsqYCs9HCLzahil2DN2iFCuNZO5eL8i9P9_Ae5tl1xo5nR6fpXpAnOZbdeg_Ve6wYh7TMXWvP48m8UWAmyUQcc_fK1amNYJbKtrZuN9ZhkQYCra8WEudgQNvuQh0J4HzmHtJEl1w0oagG_PNufJQWGxFPYJJIeWILtgoel_dxfHWeoD3UKrO2UhsPohcgUdKadVL6c7ZoHBLvJO5"/>
<span class="absolute -top-1 -right-1 w-3.5 h-3.5 bg-primary-fixed-dim rounded-full border-2 border-surface-container-lowest" title="Online Sekarang"></span>
</div>
<div class="flex-1">
<h3 class="font-headline-sm text-headline-sm text-on-surface">Drh. Kevin Prasetyo</h3>
<p class="font-label-md text-label-md text-secondary font-medium">Spesialis Bedah &amp; Ortopedi Anjing</p>
<div class="flex items-center gap-1.5 mt-1 text-tertiary font-label-sm text-label-sm">
<span class="material-symbols-outlined text-[16px] text-tertiary-container" data-icon="star" data-weight="fill" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="font-bold text-on-surface">4.98</span>
<span class="text-secondary">(980 sesi)</span>
</div>
</div>
</div>
<div class="flex flex-wrap gap-2 mb-4">
<span class="px-2.5 py-1 bg-surface-container text-primary font-label-sm text-label-sm rounded-md">11 Tahun Pengalaman</span>
<span class="px-2.5 py-1 bg-surface-container text-primary font-label-sm text-label-sm rounded-md">Orthopedic Cert.</span>
</div>
<p class="font-body-sm text-body-sm text-secondary mb-6 leading-relaxed">
              Ahli dalam penanganan trauma tulang, gangguan sendi panggul (hip dysplasia) anjing ras besar, dan rehabilitasi fisioterapi pasca operasi.
            </p>
</div>
<div class="pt-4 border-t border-outline-variant/20 flex items-center justify-between">
<div>
<span class="font-label-sm text-label-sm text-secondary block">Biaya Konsultasi</span>
<span class="font-headline-sm text-headline-sm text-primary font-bold">Rp 85.000<span class="font-body-sm text-body-sm text-secondary font-normal"> /sesi</span></span>
</div>
<button class="bg-primary text-on-primary hover:bg-primary-container px-4 py-2 rounded-lg font-label-md text-label-md active:scale-[0.98] transition-transform" data-book-doctor="Drh. Kevin Prasetyo" type="button">
              Jadwalkan Konsultasi
            </button>
</div>
</div>
<!-- Card 3: Drh. Nurul Aulia -->
<div class="bg-surface-container-lowest rounded-2xl p-6 custom-subtle-border custom-card-shadow custom-card-shadow-hover transition-all duration-200 flex flex-col justify-between" data-pets="cat,dog,rabbit,exotic" data-topics="general,nutrition,dermatology" data-vet-card>
<div>
<div class="flex items-start gap-4 mb-4">
<div class="relative">
<img class="w-16 h-16 rounded-xl object-cover" data-alt="Warm portrait of Drh. Nurul Aulia, an Indonesian female veterinary doctor wearing an elegant hijab paired with a clean clinical white-and-sage doctor coat and stethoscope. The scene is brightly lit with gentle daylight in a modern, welcoming veterinary clinic reception. Her gentle expression radiates empathy, clinical thoroughness, and dedicated animal care." src="https://lh3.googleusercontent.com/aida-public/AB6AXuC-xm2z7NLUbvGSLvn5XWudbzibaN0SvZ0on1dfht_6FSrazvCbevtPa5Mv8L4ifrSsDS_3cyMAeX4j_JFxl9C6sx0HRCt3CEb9lldzYrXOjbAE7c4xmtm-tYyFwYJtVbMP0lnEosYT3ZwnCLH2R_HePvAML7s_RbwnD7xC_BuJxNFNWFt68xuZ0jjtVmNo1gZXyZTrgqKT7AaEL6hpSq85sP_OQeoEyiHn17vMob7aRLndXG8AvfcV"/>
<span class="absolute -top-1 -right-1 w-3.5 h-3.5 bg-primary-fixed-dim rounded-full border-2 border-surface-container-lowest" title="Online Sekarang"></span>
</div>
<div class="flex-1">
<h3 class="font-headline-sm text-headline-sm text-on-surface">Drh. Nurul Aulia</h3>
<p class="font-label-md text-label-md text-secondary font-medium">Spesialis Nutrisi Hewan &amp; Dermatologi</p>
<div class="flex items-center gap-1.5 mt-1 text-tertiary font-label-sm text-label-sm">
<span class="material-symbols-outlined text-[16px] text-tertiary-container" data-icon="star" data-weight="fill" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="font-bold text-on-surface">4.92</span>
<span class="text-secondary">(2,110 sesi)</span>
</div>
</div>
</div>
<div class="flex flex-wrap gap-2 mb-4">
<span class="px-2.5 py-1 bg-surface-container text-primary font-label-sm text-label-sm rounded-md">7 Tahun Pengalaman</span>
<span class="px-2.5 py-1 bg-surface-container text-primary font-label-sm text-label-sm rounded-md">Clinical Nutritionist</span>
</div>
<p class="font-body-sm text-body-sm text-secondary mb-6 leading-relaxed">
              Pakar mengatasi alergi kulit membandel, rontok bulu ekstrem, formulasi makanan khusus alergi makanan, dan manajemen obesitas hewan.
            </p>
</div>
<div class="pt-4 border-t border-outline-variant/20 flex items-center justify-between">
<div>
<span class="font-label-sm text-label-sm text-secondary block">Biaya Konsultasi</span>
<span class="font-headline-sm text-headline-sm text-primary font-bold">Rp 65.000<span class="font-body-sm text-body-sm text-secondary font-normal"> /sesi</span></span>
</div>
<button class="bg-primary text-on-primary hover:bg-primary-container px-4 py-2 rounded-lg font-label-md text-label-md active:scale-[0.98] transition-transform" data-book-doctor="Drh. Nurul Aulia" type="button">
              Jadwalkan Konsultasi
            </button>
</div>
</div>
</div>
</div>
</section>
<!-- ================= LAYANAN KOMPREHENSIF (Bento Grid) ================= -->
<section class="py-20 bg-surface-container-low" id="services">
<div class="max-w-7xl mx-auto px-6 lg:px-12">
<div class="text-center max-w-3xl mx-auto mb-16">
<span class="px-3 py-1 rounded-full bg-surface text-primary font-label-sm text-label-sm font-semibold tracking-wider uppercase">
          Layanan Medis Lengkap
        </span>
<h2 class="font-headline-lg text-headline-lg text-primary mt-2">
          Solusi Terintegrasi untuk Seluruh Kebutuhan Hewan Anda
        </h2>
<p class="font-body-md text-body-md text-secondary mt-2">
          Mulai dari konsultasi daring instan hingga tindakan medis langsung di hunian Anda dengan standar klinik modern.
        </p>
</div>
<!-- Bento Grid Pattern -->
<div class="grid grid-cols-1 md:grid-cols-12 gap-6">
<!-- Bento 1: Telekonsultasi Video HD (Large Span) -->
<div class="md:col-span-8 bg-surface-container-lowest p-8 rounded-2xl custom-subtle-border custom-card-shadow flex flex-col justify-between">
<div>
<div class="w-12 h-12 rounded-xl bg-primary-fixed text-primary flex items-center justify-center mb-6">
<span class="material-symbols-outlined text-[26px]" data-icon="videocam">videocam</span>
</div>
<span class="font-label-sm text-label-sm font-bold text-primary tracking-wide uppercase">Tersedia Kapan Saja</span>
<h3 class="font-headline-md text-headline-md text-primary mt-1 mb-3">Telekonsultasi Video HD 24 Jam</h3>
<p class="font-body-md text-body-md text-secondary max-w-xl leading-relaxed">
              Hubungkan kamera Anda secara instan dengan dokter hewan jaga. Perlihatkan perilaku, mata, telinga, luka luar, atau gejala fisik hewan Anda secara real-time untuk penanganan awal yang presisi tanpa keterlambatan.
            </p>
</div>
<div class="mt-8 pt-6 border-t border-outline-variant/20 flex flex-wrap items-center gap-6 text-on-surface-variant font-label-md text-label-md">
<span class="flex items-center gap-1.5"><span class="material-symbols-outlined text-primary text-[18px]" data-icon="check_circle">check_circle</span> Tanpa antre di klinik</span>
<span class="flex items-center gap-1.5"><span class="material-symbols-outlined text-primary text-[18px]" data-icon="check_circle">check_circle</span> Riwayat chat tersimpan</span>
<span class="flex items-center gap-1.5"><span class="material-symbols-outlined text-primary text-[18px]" data-icon="check_circle">check_circle</span> Rekam resep digital</span>
</div>
</div>
<!-- Bento 2: Resep Obat & Pengantaran Cepat -->
<div class="md:col-span-4 bg-surface-container-lowest p-8 rounded-2xl custom-subtle-border custom-card-shadow flex flex-col justify-between">
<div>
<div class="w-12 h-12 rounded-xl bg-secondary-fixed text-primary flex items-center justify-center mb-6">
<span class="material-symbols-outlined text-[26px]" data-icon="medication">medication</span>
</div>
<span class="font-label-sm text-label-sm font-bold text-primary tracking-wide uppercase">Farmasi Terverifikasi</span>
<h3 class="font-headline-sm text-headline-sm text-primary mt-1 mb-2">Resep Obat &amp; Antar Cepat</h3>
<p class="font-body-sm text-body-sm text-secondary leading-relaxed">
              Obat resep, salep antibiotik, vitamin imun, dan suplemen khusus diantar langsung ke depan rumah dalam hitungan jam.
            </p>
</div>
<div class="mt-6">
<span class="text-xs px-2.5 py-1 bg-surface-container text-primary font-semibold rounded-md">Instan 1 - 3 Jam Tiba</span>
</div>
</div>
<!-- Bento 3: Home Visit (Dokter Datang) -->
<div class="md:col-span-5 bg-surface-container-lowest p-8 rounded-2xl custom-subtle-border custom-card-shadow flex flex-col justify-between">
<div>
<div class="w-12 h-12 rounded-xl bg-tertiary-fixed text-tertiary flex items-center justify-center mb-6">
<span class="material-symbols-outlined text-[26px]" data-icon="home_health">home_health</span>
</div>
<span class="font-label-sm text-label-sm font-bold text-tertiary tracking-wide uppercase">Kenyamanan Maksimal</span>
<h3 class="font-headline-sm text-headline-sm text-primary mt-1 mb-2">Home Visit (Kunjungan Rumah)</h3>
<p class="font-body-sm text-body-sm text-secondary leading-relaxed">
              Untuk hewan yang trauma terhadap perjalanan mobil atau klinik asing. Dokter hewan kami datang dengan peralatan steril lengkap untuk pemeriksaan langsung dan suntik vaksin.
            </p>
</div>
<div class="mt-6 flex items-center gap-2 text-primary font-label-md text-label-md">
<span>Cek jangkauan wilayah kota Anda</span>
<span class="material-symbols-outlined text-[16px]" data-icon="chevron_right">chevron_right</span>
</div>
</div>
<!-- Bento 4: Pet Health Passport & Vaksinasi Digital -->
<div class="md:col-span-7 bg-surface-container-lowest p-8 rounded-2xl custom-subtle-border custom-card-shadow flex flex-col justify-between">
<div>
<div class="w-12 h-12 rounded-xl bg-surface-container-highest text-primary flex items-center justify-center mb-6">
<span class="material-symbols-outlined text-[26px]" data-icon="badge">badge</span>
</div>
<span class="font-label-sm text-label-sm font-bold text-primary tracking-wide uppercase">Pet Health Passport</span>
<h3 class="font-headline-md text-headline-md text-primary mt-1 mb-2">Vaksinasi &amp; Rekam Medis Digital Terpusat</h3>
<p class="font-body-md text-body-md text-secondary leading-relaxed">
              Simpan riwayat berat badan, tanggal vaksin rabies &amp; trikat, riwayat alergi obat, dan catatan laboratorium dalam satu paspor digital yang dapat diakses kapan saja melalui smartphone Anda.
            </p>
</div>
<div class="mt-6 flex items-center gap-4">
<div class="flex items-center gap-2 text-xs font-semibold text-primary bg-primary-fixed/40 px-3 py-1.5 rounded-full">
<span class="material-symbols-outlined text-[16px]" data-icon="notifications_active">notifications_active</span>
              Pengingat Jadwal Booster Otomatis
            </div>
<div class="flex items-center gap-2 text-xs font-semibold text-secondary bg-surface-container px-3 py-1.5 rounded-full">
<span class="material-symbols-outlined text-[16px]" data-icon="qr_code_2">qr_code_2</span>
              QR Identitas Pet Microchip
            </div>
</div>
</div>
</div>
</div>
</section>
<!-- ================= TESTIMONI PEMILIK HEWAN ================= -->
<section class="py-20 bg-background" id="testimonials">
<div class="max-w-7xl mx-auto px-6 lg:px-12">
<div class="text-center max-w-2xl mx-auto mb-16">
<span class="px-3 py-1 rounded-full bg-surface-container text-primary font-label-sm text-label-sm font-semibold tracking-wider uppercase">
          Kisah Nyata Sahabat PawVibe
        </span>
<h2 class="font-headline-lg text-headline-lg text-primary mt-2">
          Cerita Hangat dari Pemilik Hewan
        </h2>
<p class="font-body-md text-body-md text-secondary mt-2">
          Ketentraman hati mereka saat sang kesayangan kembali ceria dan sehat adalah komitmen tertinggi kami.
        </p>
</div>
<div class="grid grid-cols-1 md:grid-cols-3 gap-8">
<!-- Review 1 -->
<div class="bg-surface-container-lowest p-6 rounded-2xl custom-subtle-border custom-card-shadow flex flex-col justify-between">
<div>
<!-- Star Rating -->
<div class="flex items-center gap-1 text-tertiary mb-4">
<span class="material-symbols-outlined text-[20px]" data-icon="star" data-weight="fill" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-[20px]" data-icon="star" data-weight="fill" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-[20px]" data-icon="star" data-weight="fill" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-[20px]" data-icon="star" data-weight="fill" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-[20px]" data-icon="star" data-weight="fill" style="font-variation-settings: 'FILL' 1;">star</span>
</div>
<p class="font-body-md text-body-md text-on-surface italic mb-6 leading-relaxed">
              "Tengah malam jam 1 pagi kucing saya, Boni, mendadak lemas dan muntah. Panik luar biasa karena klinik dekat rumah tutup. Dokter Sarah di PawVibe langsung video call dalam 3 menit, memandu pertolongan pertama cairan dan resep darurat. Nyawa Boni terselamatkan!"
            </p>
</div>
<div class="flex items-center gap-3 pt-4 border-t border-outline-variant/20">
<img class="w-12 h-12 rounded-full object-cover" data-alt="A smiling young Indonesian woman hugging her healthy, content ginger British Shorthair cat in a sunny, tastefully decorated living room. Soft morning natural light illuminates the scene with warm amber tones and gentle sage green textures in the background, creating a deeply heartwarming impression of pet parent happiness and vitality." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBuHvyvcFfqTM_A1QgFs6z4_DqpFZOInHql0DNb0P42l9T5wx6QDEPuIshzGmddhAsOK_daOhbOlyzTnuiByl7sT7981W--4UDh4otys8DXLrulUbG_K-Jmc-uF2w60qf77uKbSFtXV-tlFTu29E3FFsjaqFT3qx5aoeBo_lfrL_BY_9EtmcawkFOW5GJro18VeQZn0dwSqGBUImkFBeA2iNkDKhJzjpk7GimodIVNrfzGtmsJiqstW"/>
<div>
<p class="font-label-md text-label-md font-bold text-on-surface">Annisa Rahmawati</p>
<p class="font-label-sm text-label-sm text-secondary">Pemilik Boni (Kucing Domestik, 2 thn)</p>
</div>
</div>
</div>
<!-- Review 2 -->
<div class="bg-surface-container-lowest p-6 rounded-2xl custom-subtle-border custom-card-shadow flex flex-col justify-between">
<div>
<div class="flex items-center gap-1 text-tertiary mb-4">
<span class="material-symbols-outlined text-[20px]" data-icon="star" data-weight="fill" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-[20px]" data-icon="star" data-weight="fill" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-[20px]" data-icon="star" data-weight="fill" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-[20px]" data-icon="star" data-weight="fill" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-[20px]" data-icon="star" data-weight="fill" style="font-variation-settings: 'FILL' 1;">star</span>
</div>
<p class="font-body-md text-body-md text-on-surface italic mb-6 leading-relaxed">
              "Layanan Home Visit sangat luar biasa. Anjing saya, Bruno, punya trauma parah masuk mobil. Drh. Kevin datang langsung dengan perlengkapan lengkap, sangat tenang dan ramah. Bruno sama sekali tidak menggonggong atau takut saat disuntik."
            </p>
</div>
<div class="flex items-center gap-3 pt-4 border-t border-outline-variant/20">
<img class="w-12 h-12 rounded-full object-cover" data-alt="Portrait of an Indonesian man in his thirties smiling proudly beside his cheerful, large Golden Retriever in a peaceful suburban backyard garden with lush greenery. Sunlight softly filters through leaves, conveying health, relaxation, and genuine companionship between owner and dog." src="https://lh3.googleusercontent.com/aida-public/AB6AXuCeN5HwMMQVphoCAenRJ_HYZFrJ7ynvjqRkryE8ALq9c033wYfSeWKKCq0GF0hxixbUWRvvnL0D_lCoHpV_EFZBCggmCYW_qCI6JSMkHojF2OsEUv9e4H4F9JfwXPVCRK07RV4x1nmXxb_NeN1dK3qIJzehiK4n4KdLHBHvQy3FqQ3u1xcg130OaHJBdC5wHt2K0DLWgkxFIAfmjwjPLogVIW9LmUOB2QMftgtUKPPjfZNxLeRX5T7X"/>
<div>
<p class="font-label-md text-label-md font-bold text-on-surface">Dimas Wicaksono</p>
<p class="font-label-sm text-label-sm text-secondary">Pemilik Bruno (Golden Retriever, 4 thn)</p>
</div>
</div>
</div>
<!-- Review 3 -->
<div class="bg-surface-container-lowest p-6 rounded-2xl custom-subtle-border custom-card-shadow flex flex-col justify-between">
<div>
<div class="flex items-center gap-1 text-tertiary mb-4">
<span class="material-symbols-outlined text-[20px]" data-icon="star" data-weight="fill" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-[20px]" data-icon="star" data-weight="fill" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-[20px]" data-icon="star" data-weight="fill" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-[20px]" data-icon="star" data-weight="fill" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined text-[20px]" data-icon="star" data-weight="fill" style="font-variation-settings: 'FILL' 1;">star</span>
</div>
<p class="font-body-md text-body-md text-on-surface italic mb-6 leading-relaxed">
              "Fitur Pet Health Passport sangat praktis. Semua jadwal vaksin dan riwayat alergi makanan kelinci saya tercatat rapi di HP. Obat racikan dermatologi dari Drh. Nurul sampai di rumah cuma dalam 1.5 jam via kurir khusus."
            </p>
</div>
<div class="flex items-center gap-3 pt-4 border-t border-outline-variant/20">
<img class="w-12 h-12 rounded-full object-cover" data-alt="Close up lifestyle portrait of a happy young Indonesian woman holding an adorable, fluffy white Netherland Dwarf rabbit gently in her hands inside a bright, modern minimalist apartment room. Clean aesthetic lighting accentuates delicate textures and pastel teal backdrop elements." src="https://lh3.googleusercontent.com/aida-public/AB6AXuAWdSCAi9eX9QBIdj-634DKaluFiqvxYAWGZAEI1KL_YI4dRY8La5WHFAW7dCaOnS2lepqMJkiKW8t0VBHTkYRYdS7gG22fOhfvtjgq7oivJpStIxIDdFvVKRJj_gkJpOuOJ74oEXfbkFvCX3jlAyeMh-EaJQbUdYVU4ugps3R7i1pIolRG0Z05sMvPJNGzYQErzum5R_CP0j1WDzHZJFJphNXC237Yxob35sD2ozCLIZaOAdnCQpSC"/>
<div>
<p class="font-label-md text-label-md font-bold text-on-surface">Clara Stephanie</p>
<p class="font-label-sm text-label-sm text-secondary">Pemilik Mochi (Holland Lop Rabbit)</p>
</div>
</div>
</div>
</div>
</div>
</section>
<!-- ================= BANNER PROMO & DARURAT MEDIS ================= -->
<section class="py-12 bg-surface">
<div class="max-w-7xl mx-auto px-6 lg:px-12">
<div class="bg-gradient-to-r from-primary via-primary-container to-primary rounded-3xl p-8 lg:p-12 text-on-primary shadow-xl relative overflow-hidden">
<!-- Background Ambient Shapes -->
<div class="absolute -right-16 -top-16 w-80 h-80 rounded-full bg-primary-fixed/10 pointer-events-none"></div>
<div class="absolute -left-12 -bottom-12 w-64 h-64 rounded-full bg-primary-fixed/10 pointer-events-none"></div>
<div class="relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
<div class="lg:col-span-8 flex flex-col gap-4">
<div class="inline-flex items-center gap-2 self-start bg-tertiary-fixed text-on-tertiary-fixed px-3 py-1 rounded-full text-xs font-bold tracking-wide uppercase">
<span class="material-symbols-outlined text-[16px]" data-icon="local_hospital">local_hospital</span>
              Ambulans &amp; Layanan Cito 24 Jam
            </div>
<h2 class="font-headline-lg text-headline-lg lg:font-headline-xl lg:text-headline-xl font-bold tracking-tight">
              Kondisi Darurat? Dokter &amp; Armada Kami Siaga Membantu
            </h2>
<p class="font-body-lg text-body-lg text-inverse-on-surface/90 max-w-2xl leading-relaxed">
              Gunakan kode promo <span class="bg-surface-container-lowest/20 px-2 py-0.5 rounded font-mono font-bold text-primary-fixed">VETBARU</span> untuk diskon 20% pada sesi konsultasi pertama Anda. Dapatkan juga rujukan cepat ke klinik rekanan terdekat jika membutuhkan tindakan bedah darurat.
            </p>
<div class="flex flex-wrap items-center gap-4 pt-2">
<a class="inline-flex items-center gap-2.5 bg-error text-on-error hover:bg-error/90 px-6 py-3 rounded-xl font-label-md text-label-md font-bold shadow-md active:scale-[0.98] transition-all" href="tel:+628007384357">
<span class="material-symbols-outlined text-[20px]" data-icon="call">call</span>
<span>Panggil Ambulans Hewan 24 Jam</span>
</a>
<a class="inline-flex items-center gap-2 bg-surface-container-lowest text-primary hover:bg-surface-container px-6 py-3 rounded-xl font-label-md text-label-md font-bold shadow-sm active:scale-[0.98] transition-all" href="#booking">
<span>Konsultasi Sekarang</span>
<span class="material-symbols-outlined text-[18px]" data-icon="arrow_forward">arrow_forward</span>
</a>
</div>
</div>
<!-- Promo Code Card Graphic -->
<div class="lg:col-span-4 flex justify-center">
<div class="bg-surface-container-lowest/10 backdrop-blur-md p-6 rounded-2xl border border-primary-fixed/20 text-center w-full max-w-sm">
<span class="material-symbols-outlined text-primary-fixed text-4xl mb-2" data-icon="verified">verified</span>
<p class="font-label-sm text-label-sm text-primary-fixed tracking-wider uppercase font-semibold">Voucher Eksklusif</p>
<p class="font-headline-md text-headline-md text-on-primary font-bold my-1">Diskon 20%</p>
<p class="font-body-sm text-body-sm text-inverse-on-surface/80 mb-4">Konsultasi dokter pertama via Chat atau Video Call</p>
<div class="border-2 border-dashed border-primary-fixed/40 bg-primary-container/60 py-2.5 px-4 rounded-lg font-mono text-lg font-bold text-primary-fixed tracking-widest">
                VETBARU
              </div>
</div>
</div>
</div>
</div>
</div>
</section>
@endsection

@push('dialogs')
<dialog aria-labelledby="appointment-title" class="w-[calc(100%-2rem)] max-w-md rounded-xl bg-surface-container-lowest p-0 text-on-surface shadow-xl" id="appointment-dialog">
<div class="p-6">
<div class="mb-5 flex items-start justify-between gap-4">
<div>
<h2 class="font-headline-md text-headline-md font-bold text-primary" id="appointment-title">Ajukan Jadwal Konsultasi</h2>
<p class="mt-1 font-body-sm text-body-sm text-secondary" id="appointment-doctor"></p>
</div>
<button aria-label="Tutup jadwal konsultasi" class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg text-secondary hover:bg-surface-container" data-close-dialog type="button">
<span aria-hidden="true" class="material-symbols-outlined">close</span>
</button>
</div>
<form class="space-y-4" id="appointment-form">
<label class="block font-label-sm text-label-sm font-medium text-on-surface-variant" for="appointment-owner">Nama pemilik
<input autocomplete="name" class="mt-1 w-full rounded-lg border border-outline-variant/40 bg-surface-container-low px-3 py-2.5 font-body-sm text-body-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary" id="appointment-owner" name="owner" required/>
</label>
<label class="block font-label-sm text-label-sm font-medium text-on-surface-variant" for="appointment-contact">Nomor WhatsApp
<input autocomplete="tel" class="mt-1 w-full rounded-lg border border-outline-variant/40 bg-surface-container-low px-3 py-2.5 font-body-sm text-body-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary" id="appointment-contact" name="contact" required type="tel"/>
</label>
<label class="block font-label-sm text-label-sm font-medium text-on-surface-variant" for="appointment-pet">Jenis hewan
<select class="mt-1 w-full rounded-lg border border-outline-variant/40 bg-surface-container-low px-3 py-2.5 font-body-sm text-body-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary" id="appointment-pet" name="petType">
<option value="cat">Kucing</option>
<option value="dog">Anjing</option>
<option value="rabbit">Kelinci</option>
<option value="exotic">Hewan eksotis &amp; burung</option>
</select>
</label>
<label class="block font-label-sm text-label-sm font-medium text-on-surface-variant" for="appointment-time">Waktu yang diinginkan
<input class="mt-1 w-full rounded-lg border border-outline-variant/40 bg-surface-container-low px-3 py-2.5 font-body-sm text-body-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary" id="appointment-time" name="appointmentTime" required type="datetime-local"/>
</label>
<p aria-live="polite" class="hidden rounded-lg bg-surface-container-low p-3 font-body-sm text-body-sm text-primary" id="appointment-status" role="status"></p>
<div class="flex justify-end gap-3 pt-2">
<button class="rounded-lg border border-outline-variant/50 px-4 py-2 font-label-md text-label-md text-on-surface-variant hover:bg-surface-container" data-close-dialog type="button">Batal</button>
<button class="rounded-lg bg-primary px-4 py-2 font-label-md text-label-md font-semibold text-on-primary hover:bg-primary-container" type="submit">Simpan Permintaan</button>
</div>
</form>
</div>
</dialog>
@endpush
