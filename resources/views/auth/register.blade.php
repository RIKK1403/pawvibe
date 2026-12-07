@extends('layouts.app')

@section('title', 'Daftar - PawVibe')

@section('content')
<section class="flex-1 py-16 bg-background">
<div class="max-w-md w-full mx-auto px-6">
<div class="bg-surface-container-lowest p-8 rounded-2xl custom-subtle-border custom-card-shadow">
<h1 class="font-headline-md text-headline-md text-primary">Daftar Pemilik Hewan</h1>
<p class="mt-1 font-body-sm text-body-sm text-secondary">Akun dokter hewan dibuat oleh admin.</p>
<form class="mt-6 space-y-4" method="POST" action="{{ route('register.attempt') }}">
@csrf
<label class="block font-label-sm text-label-sm font-medium text-on-surface-variant" for="name">Nama lengkap
<input class="mt-1 w-full rounded-lg border border-outline-variant/40 bg-surface-container-low px-3 py-2.5 font-body-sm text-body-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary" id="name" name="name" type="text" autocomplete="name" value="{{ old('name') }}" required autofocus/>
</label>
<label class="block font-label-sm text-label-sm font-medium text-on-surface-variant" for="email">Email
<input class="mt-1 w-full rounded-lg border border-outline-variant/40 bg-surface-container-low px-3 py-2.5 font-body-sm text-body-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary" id="email" name="email" type="email" autocomplete="email" value="{{ old('email') }}" required/>
</label>
<label class="block font-label-sm text-label-sm font-medium text-on-surface-variant" for="password">Kata sandi (minimal 8 karakter)
<input class="mt-1 w-full rounded-lg border border-outline-variant/40 bg-surface-container-low px-3 py-2.5 font-body-sm text-body-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary" id="password" name="password" type="password" autocomplete="new-password" required minlength="8"/>
</label>
<label class="block font-label-sm text-label-sm font-medium text-on-surface-variant" for="password_confirmation">Ulangi kata sandi
<input class="mt-1 w-full rounded-lg border border-outline-variant/40 bg-surface-container-low px-3 py-2.5 font-body-sm text-body-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary" id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required/>
</label>
@if ($errors->any())
<ul class="font-body-sm text-body-sm text-error" role="alert">
@foreach ($errors->all() as $error)
<li>{{ $error }}</li>
@endforeach
</ul>
@endif
<button class="w-full rounded-lg bg-primary px-4 py-2.5 font-label-md text-label-md font-semibold text-on-primary hover:bg-primary-container" type="submit">Buat Akun</button>
</form>
<p class="mt-6 text-center font-body-sm text-body-sm text-secondary">Sudah punya akun? <a class="font-semibold text-primary hover:underline" href="{{ route('login') }}">Masuk</a></p>
</div>
</div>
</section>
@endsection
