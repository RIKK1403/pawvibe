@php
    $isHome = request()->routeIs('home');
    $h = $isHome ? '' : route('home');
@endphp
<!-- ================= TOP NAV BAR (Shared Component Anchor) ================= -->
<header class="bg-surface-container-lowest dark:bg-inverse-surface docked full-width top-0 sticky z-50 shadow-[0px_2px_8px_-2px_rgba(15,91,76,0.06),0px_1px_3px_0px_rgba(15,91,76,0.04)]">
<div class="w-full px-6 lg:px-12 max-w-7xl mx-auto flex flex-wrap items-center justify-between min-h-20 h-auto py-3 lg:flex-nowrap lg:py-0">
<!-- Brand Logo Anchor -->
<a class="flex items-center gap-3 group active:scale-[0.98] transition-transform duration-150" href="{{ $h }}#home">
<div class="w-10 h-10 rounded-lg bg-primary-container text-on-primary flex items-center justify-center shadow-sm">
<span class="material-symbols-outlined text-primary-fixed" data-icon="pets" data-weight="fill" style="font-variation-settings: 'FILL' 1;">pets</span>
</div>
<div class="flex flex-col">
<span class="font-headline-md text-headline-md font-bold text-primary dark:text-primary-fixed tracking-tight leading-tight">PawVibe</span>
<span class="font-label-sm text-label-sm text-secondary font-medium tracking-wider uppercase text-[0.65rem] leading-none">PetCare &amp; Telehealth</span>
</div>
</a>
<!-- Desktop Navigation Links -->
<nav aria-label="Navigasi utama" class="order-3 -mx-6 flex w-[calc(100%+3rem)] items-center gap-6 overflow-x-auto border-t border-outline-variant/20 px-6 pt-3 pb-1 lg:order-none lg:mx-0 lg:w-auto lg:justify-center lg:gap-5 lg:overflow-visible lg:border-0 lg:px-0 lg:pt-0 xl:gap-7">
<a @if($isHome) aria-current="location" @endif class="{{ $isHome ? 'nav-tab shrink-0 border-b-2 border-primary pb-1 font-label-md text-label-md font-semibold text-primary transition-colors' : 'nav-tab shrink-0 border-b-2 border-transparent pb-1 font-label-md text-label-md font-medium text-on-surface-variant transition-colors hover:border-primary/40 hover:text-primary' }}" data-nav-tab href="{{ $h }}#home">Beranda</a>
<a class="nav-tab shrink-0 border-b-2 border-transparent pb-1 font-label-md text-label-md font-medium text-on-surface-variant transition-colors hover:border-primary/40 hover:text-primary" data-nav-tab href="{{ $h }}#how-it-works">Cara Kerja</a>
<a class="nav-tab shrink-0 border-b-2 border-transparent pb-1 font-label-md text-label-md font-medium text-on-surface-variant transition-colors hover:border-primary/40 hover:text-primary" data-nav-tab href="{{ $h }}#vets">Dokter Hewan</a>
<a class="nav-tab shrink-0 border-b-2 border-transparent pb-1 font-label-md text-label-md font-medium text-on-surface-variant transition-colors hover:border-primary/40 hover:text-primary" data-nav-tab href="{{ $h }}#services">Layanan</a>
<a @if(!$isHome) aria-current="page" @endif class="{{ $isHome ? 'nav-tab shrink-0 border-b-2 border-transparent pb-1 font-label-md text-label-md font-medium text-on-surface-variant transition-colors hover:border-primary/40 hover:text-primary' : 'nav-tab shrink-0 border-b-2 border-primary pb-1 font-label-md text-label-md font-semibold text-primary transition-colors' }}" href="{{ route('chat') }}">Telekonsultasi</a>
<a class="nav-tab shrink-0 border-b-2 border-transparent pb-1 font-label-md text-label-md font-medium text-on-surface-variant transition-colors hover:border-primary/40 hover:text-primary" data-nav-tab href="{{ $h }}#testimonials">Testimoni</a>
</nav>
<!-- Trailing Actions -->
<div class="flex items-center gap-3 lg:gap-4">
<!-- Trailing Secondary / Account -->
@auth
<span class="hidden xl:inline font-label-md text-label-md text-on-surface-variant">{{ auth()->user()->name }}</span>
<span class="hidden md:inline px-2 py-0.5 rounded-full bg-surface-container text-primary font-label-sm text-label-sm">{{ auth()->user()->roleLabel() }}</span>
@if (auth()->user()->isAdmin())
<a class="font-label-md text-label-md font-medium text-on-surface-variant hover:text-primary transition-colors" href="{{ route('admin.index') }}">Admin</a>
@endif
<form method="POST" action="{{ route('logout') }}">
@csrf
<button class="font-label-md text-label-md font-medium text-on-surface-variant hover:text-primary transition-colors" type="submit">Keluar</button>
</form>
@else
<a class="font-label-md text-label-md font-medium text-on-surface-variant hover:text-primary transition-colors" href="{{ route('login') }}">Masuk</a>
@endauth
<button aria-label="Akun Pemilik Hewan" aria-haspopup="dialog" class="w-10 h-10 rounded-full border border-outline-variant/30 flex items-center justify-center text-on-surface-variant hover:text-primary hover:border-primary transition-colors active:scale-[0.98]" data-open-account type="button">
<span class="material-symbols-outlined" data-icon="account_circle">account_circle</span>
</button>
<!-- Trailing Primary Action -->
<a class="inline-flex items-center gap-2 bg-primary text-on-primary hover:bg-primary-container px-5 py-2.5 rounded-lg font-label-md text-label-md shadow-sm active:scale-[0.98] transition-all duration-150" href="{{ $h }}#booking">
<span class="material-symbols-outlined text-primary-fixed text-[20px]" data-icon="calendar_month">calendar_month</span>
<span>Book Appointment</span>
</a>
</div>
</div>
</header>
