<!DOCTYPE html>

<html class="scroll-smooth" lang="id"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<meta name="csrf-token" content="{{ csrf_token() }}"/>
<title>@yield('title', 'PawVibe PetCare &amp; Telehealth')</title>
<!-- Google Fonts: Plus Jakarta Sans & Inter -->
<link href="https://fonts.googleapis.com" rel="preconnect"/>
<link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;family=Plus+Jakarta+Sans:wght@500;600;700;800&amp;display=swap" rel="stylesheet"/>
<!-- Material Symbols Outlined -->
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet"/>
<!-- Tailwind CSS CDN dengan plugin -->
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<script src="{{ asset('assets/js/tailwind-config.js') }}?v={{ filemtime(public_path('assets/js/tailwind-config.js')) }}"></script>
<link rel="stylesheet" href="{{ asset('assets/css/style.css') }}?v={{ filemtime(public_path('assets/css/style.css')) }}"/>
@stack('styles')
</head>
<body data-appointment-url="{{ route('appointments.store') }}" class="bg-background text-on-surface antialiased selection:bg-primary-fixed selection:text-primary min-h-screen flex flex-col">
@include('partials.header')
@if (session('status') && request()->routeIs('home'))
<p class="bg-primary-fixed/50 px-6 py-2 text-center font-body-sm text-body-sm text-primary" role="status">{{ session('status') }}</p>
@endif
@yield('content')
@include('partials.footer')
@include('partials.account-dialog')
@stack('dialogs')
<script src="{{ asset('assets/js/main.js') }}?v={{ filemtime(public_path('assets/js/main.js')) }}"></script>
@stack('scripts')
</body></html>
