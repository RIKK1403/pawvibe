@extends('layouts.app')

@section('title', 'Masuk - PawVibe')

@section('content')
<section class="flex-1 py-16 bg-background">
<div class="max-w-md w-full mx-auto px-6">
<div class="bg-surface-container-lowest p-8 rounded-2xl custom-subtle-border custom-card-shadow">
<h1 class="font-headline-md text-headline-md text-primary">Masuk ke PawVibe</h1>
<p class="mt-1 font-body-sm text-body-sm text-secondary">Masuk sebagai pemilik hewan, dokter hewan, atau admin.</p>
@if (session('status'))
<p class="mt-4 rounded-lg bg-surface-container-low p-3 font-body-sm text-body-sm text-primary" role="status">{{ session('status') }}</p>
@endif
<form class="mt-6 space-y-4" method="POST" action="{{ route('login.attempt') }}">
@csrf
<label class="block font-label-sm text-label-sm font-medium text-on-surface-variant" for="email">Email
<input class="mt-1 w-full rounded-lg border border-outline-variant/40 bg-surface-container-low px-3 py-2.5 font-body-sm text-body-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary" id="email" name="email" type="email" autocomplete="email" value="{{ old('email') }}" required autofocus/>
</label>
<label class="block font-label-sm text-label-sm font-medium text-on-surface-variant" for="password">Kata sandi
<input class="mt-1 w-full rounded-lg border border-outline-variant/40 bg-surface-container-low px-3 py-2.5 font-body-sm text-body-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary" id="password" name="password" type="password" autocomplete="current-password" required/>
</label>
@error('email')
<p class="font-body-sm text-body-sm text-error" role="alert">{{ $message }}</p>
@enderror
@error('password')
<p class="font-body-sm text-body-sm text-error" role="alert">{{ $message }}</p>
@enderror
<label class="flex items-center gap-2 font-body-sm text-body-sm text-secondary"><input type="checkbox" name="remember" value="1" class="rounded border-outline-variant text-primary focus:ring-primary"/> Ingat saya</label>
<button class="w-full rounded-lg bg-primary px-4 py-2.5 font-label-md text-label-md font-semibold text-on-primary hover:bg-primary-container" type="submit">Masuk</button>
</form>
<p class="mt-6 text-center font-body-sm text-body-sm text-secondary">Belum punya akun? <a class="font-semibold text-primary hover:underline" href="{{ route('register') }}">Daftar sebagai pemilik hewan</a></p>
</div>
</div>
</section>
@endsection
