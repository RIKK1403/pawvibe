@php
    $isHome = request()->routeIs('home');
    $h = $isHome ? '' : route('home');
@endphp
<!-- ================= TOP NAV BAR (Shared Component Anchor) ================= -->
<header class="bg-surface-container-lowest dark:bg-inverse-surface top-0 sticky z-50 shadow-[0px_2px_8px_-2px_rgba(15,91,76,0.06),0px_1px_3px_0px_rgba(15,91,76,0.04)]">
<div class="w-full px-4 sm:px-6 xl:px-8 max-w-7xl mx-auto flex flex-wrap items-center justify-between gap-x-4 xl:flex-nowrap xl:gap-x-6 xl:h-20">
<!-- Brand Logo Anchor -->
<a class="flex shrink-0 items-center gap-3 py-3 xl:py-0 group active:scale-[0.98] transition-transform duration-150" href="{{ $h }}#home">
<div class="w-10 h-10 shrink-0 rounded-lg bg-primary-container text-on-primary flex items-center justify-center shadow-sm">
<span aria-hidden="true" class="material-symbols-outlined text-primary-fixed" style="font-variation-settings: 'FILL' 1;">pets</span>
</div>
<div class="flex flex-col whitespace-nowrap">
<span class="font-headline-md text-headline-md font-bold text-primary dark:text-primary-fixed tracking-tight leading-tight">PawVibe</span>
<span class="hidden sm:block font-label-sm text-secondary font-medium tracking-wider uppercase text-[0.65rem] leading-none">PetCare &amp; Telehealth</span>
</div>
</a>
<!-- Navigation Links: baris kedua (bisa digeser) di bawah 1280px, satu baris di desktop lebar -->
<nav aria-label="Navigasi utama" class="nav-scroll order-3 -mx-4 sm:-mx-6 flex w-[calc(100%+2rem)] sm:w-[calc(100%+3rem)] items-center gap-6 overflow-x-auto border-t border-outline-variant/20 px-4 sm:px-6 pt-2.5 pb-2 xl:order-none xl:mx-0 xl:w-auto xl:flex-1 xl:justify-center xl:gap-6 xl:overflow-visible xl:border-0 xl:p-0">
<a @if($isHome) aria-current="location" @endif class="{{ $isHome ? 'nav-tab shrink-0 whitespace-nowrap border-b-2 border-primary pb-1 font-label-md text-label-md font-semibold text-primary transition-colors' : 'nav-tab shrink-0 whitespace-nowrap border-b-2 border-transparent pb-1 font-label-md text-label-md font-medium text-on-surface-variant transition-colors hover:border-primary/40 hover:text-primary' }}" data-nav-tab href="{{ $h }}#home">Beranda</a>
<a class="nav-tab shrink-0 whitespace-nowrap border-b-2 border-transparent pb-1 font-label-md text-label-md font-medium text-on-surface-variant transition-colors hover:border-primary/40 hover:text-primary" data-nav-tab href="{{ $h }}#how-it-works">Cara Kerja</a>
<a class="nav-tab shrink-0 whitespace-nowrap border-b-2 border-transparent pb-1 font-label-md text-label-md font-medium text-on-surface-variant transition-colors hover:border-primary/40 hover:text-primary" data-nav-tab href="{{ $h }}#vets">Dokter Hewan</a>
<a class="nav-tab shrink-0 whitespace-nowrap border-b-2 border-transparent pb-1 font-label-md text-label-md font-medium text-on-surface-variant transition-colors hover:border-primary/40 hover:text-primary" data-nav-tab href="{{ $h }}#services">Layanan</a>
<a @if(!$isHome) aria-current="page" @endif class="{{ $isHome ? 'nav-tab shrink-0 whitespace-nowrap border-b-2 border-transparent pb-1 font-label-md text-label-md font-medium text-on-surface-variant transition-colors hover:border-primary/40 hover:text-primary' : 'nav-tab shrink-0 whitespace-nowrap border-b-2 border-primary pb-1 font-label-md text-label-md font-semibold text-primary transition-colors' }}" href="{{ route('chat') }}">Telekonsultasi</a>
<a class="nav-tab shrink-0 whitespace-nowrap border-b-2 border-transparent pb-1 font-label-md text-label-md font-medium text-on-surface-variant transition-colors hover:border-primary/40 hover:text-primary" data-nav-tab href="{{ $h }}#testimonials">Testimoni</a>
</nav>
<!-- Trailing Actions -->
<div class="flex shrink-0 items-center gap-2 sm:gap-3 py-3 xl:py-0">
@auth
@php($u = auth()->user())
<details class="account-menu relative">
<summary class="flex list-none cursor-pointer items-center gap-2 rounded-full border border-outline-variant/30 py-1 pl-1 pr-2 text-on-surface-variant hover:border-primary hover:text-primary transition-colors [&::-webkit-details-marker]:hidden" aria-label="Menu akun {{ $u->name }}">
<span aria-hidden="true" class="flex h-8 w-8 items-center justify-center rounded-full bg-primary-fixed text-primary font-label-sm text-[0.75rem] font-bold">{{ \Illuminate\Support\Str::of($u->name)->replaceMatches('/^Drh\.\s*/i', '')->explode(' ')->take(2)->map(fn ($w) => mb_substr($w, 0, 1))->implode('') }}</span>
<span class="hidden 2xl:block max-w-[9rem] truncate font-label-md text-label-md">{{ $u->name }}</span>
<span aria-hidden="true" class="material-symbols-outlined text-[20px]">expand_more</span>
</summary>
<div class="absolute right-0 mt-2 w-64 rounded-xl border border-outline-variant/20 bg-surface-container-lowest p-2 shadow-lg z-50">
<div class="px-3 py-2">
<p class="truncate font-label-md text-label-md font-semibold text-on-surface">{{ $u->name }}</p>
<p class="truncate font-body-sm text-[0.8rem] text-on-surface-variant">{{ $u->email }}</p>
<span class="mt-1.5 inline-block rounded-full bg-surface-container px-2 py-0.5 font-label-sm text-[0.7rem] text-primary">{{ $u->roleLabel() }}</span>
</div>
<div class="my-1 border-t border-outline-variant/20"></div>
<a class="flex items-center gap-2 rounded-lg px-3 py-2 font-label-md text-label-md text-on-surface-variant hover:bg-surface-container hover:text-primary" href="{{ route('chat') }}"><span aria-hidden="true" class="material-symbols-outlined text-[20px]">forum</span>Telekonsultasi</a>
@if ($u->isAdmin())
<a class="flex items-center gap-2 rounded-lg px-3 py-2 font-label-md text-label-md text-on-surface-variant hover:bg-surface-container hover:text-primary" href="{{ route('admin.index') }}"><span aria-hidden="true" class="material-symbols-outlined text-[20px]">admin_panel_settings</span>Admin</a>
@endif
<button class="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-left font-label-md text-label-md text-on-surface-variant hover:bg-surface-container hover:text-primary" data-open-account type="button"><span aria-hidden="true" class="material-symbols-outlined text-[20px]">pets</span>Profil hewan</button>
<form method="POST" action="{{ route('logout') }}">
@csrf
<button class="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-left font-label-md text-label-md text-error hover:bg-error-container/40" type="submit"><span aria-hidden="true" class="material-symbols-outlined text-[20px]">logout</span>Keluar</button>
</form>
</div>
</details>
@else
<a class="whitespace-nowrap px-2 font-label-md text-label-md font-medium text-on-surface-variant hover:text-primary transition-colors" href="{{ route('login') }}">Masuk</a>
@endauth
<!-- Trailing Primary Action -->
<a class="inline-flex items-center gap-2 whitespace-nowrap bg-primary text-on-primary hover:bg-primary-container px-3 sm:px-5 py-2.5 rounded-lg font-label-md text-label-md shadow-sm active:scale-[0.98] transition-all duration-150" href="{{ $h }}#booking" aria-label="Book Appointment">
<span aria-hidden="true" class="material-symbols-outlined text-primary-fixed text-[20px]">calendar_month</span>
<span class="hidden sm:inline">Book Appointment</span>
</a>
</div>
</div>
</header>
