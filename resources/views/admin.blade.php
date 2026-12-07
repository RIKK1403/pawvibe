@extends('layouts.app')

@section('title', 'Admin - PawVibe')

@section('content')
<section class="flex-1 py-12 bg-background">
<div class="max-w-7xl mx-auto px-6 lg:px-12 space-y-10">
<div>
<h1 class="font-headline-lg text-headline-lg text-primary">Panel Admin</h1>
<p class="font-body-md text-body-md text-secondary">Kelola akun, peran, dan janji temu.</p>
</div>

@if (session('status'))
<p class="rounded-lg bg-primary-fixed/50 p-3 font-body-sm text-body-sm text-primary" role="status">{{ session('status') }}</p>
@endif
@if ($errors->any())
<ul class="rounded-lg bg-error-container p-3 font-body-sm text-body-sm text-on-error-container" role="alert">
@foreach ($errors->all() as $error)
<li>{{ $error }}</li>
@endforeach
</ul>
@endif

<div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
@foreach ([['Pemilik hewan', $stats['users']], ['Dokter hewan', $stats['dokter']], ['Percakapan', $stats['conversations']], ['Janji temu', $stats['appointments']]] as [$label, $value])
<div class="bg-surface-container-lowest p-5 rounded-2xl custom-subtle-border custom-card-shadow">
<p class="font-label-sm text-label-sm text-secondary uppercase tracking-wide">{{ $label }}</p>
<p class="font-headline-lg text-headline-lg text-primary">{{ $value }}</p>
</div>
@endforeach
</div>

<div class="bg-surface-container-lowest p-6 rounded-2xl custom-subtle-border custom-card-shadow">
<h2 class="font-headline-sm text-headline-sm text-primary mb-4">Tambah akun</h2>
<form class="grid grid-cols-1 md:grid-cols-5 gap-3 items-end" method="POST" action="{{ route('admin.users.store') }}">
@csrf
<label class="font-label-sm text-label-sm text-on-surface-variant">Nama<input class="mt-1 w-full rounded-lg border border-outline-variant/40 bg-surface-container-low px-3 py-2.5 font-body-sm text-body-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary" name="name" required value="{{ old('name') }}"/></label>
<label class="font-label-sm text-label-sm text-on-surface-variant">Email<input class="mt-1 w-full rounded-lg border border-outline-variant/40 bg-surface-container-low px-3 py-2.5 font-body-sm text-body-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary" type="email" name="email" required value="{{ old('email') }}"/></label>
<label class="font-label-sm text-label-sm text-on-surface-variant">Kata sandi<input class="mt-1 w-full rounded-lg border border-outline-variant/40 bg-surface-container-low px-3 py-2.5 font-body-sm text-body-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary" type="password" name="password" minlength="8" required/></label>
<label class="font-label-sm text-label-sm text-on-surface-variant">Peran
<select class="mt-1 w-full rounded-lg border border-outline-variant/40 bg-surface-container-low px-3 py-2.5 font-body-sm text-body-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary" name="role">
<option value="dokter">Dokter Hewan</option>
<option value="user">Pemilik Hewan</option>
<option value="admin">Admin</option>
</select></label>
<button class="rounded-lg bg-primary px-3 py-1.5 font-label-md text-label-md font-semibold text-on-primary hover:bg-primary-container h-[42px]" type="submit">Buat akun</button>
</form>
</div>

<div class="bg-surface-container-lowest p-6 rounded-2xl custom-subtle-border custom-card-shadow overflow-x-auto">
<h2 class="font-headline-sm text-headline-sm text-primary mb-4">Pengguna</h2>
<table class="w-full text-left font-body-sm text-body-sm">
<thead class="text-secondary"><tr><th class="py-2 pr-4">Nama</th><th class="py-2 pr-4">Email</th><th class="py-2 pr-4">Peran</th><th class="py-2">Ubah peran</th></tr></thead>
<tbody>
@foreach ($users as $u)
<tr class="border-t border-outline-variant/20">
<td class="py-2 pr-4 text-on-surface">{{ $u->name }}</td>
<td class="py-2 pr-4 text-secondary">{{ $u->email }}</td>
<td class="py-2 pr-4"><span class="px-2 py-0.5 rounded-full bg-surface-container text-primary font-label-sm text-label-sm">{{ $u->roleLabel() }}</span></td>
<td class="py-2">
@if ($u->id === auth()->id())
<span class="text-secondary">Akun Anda</span>
@else
<form class="flex items-center gap-2" method="POST" action="{{ route('admin.users.role', $u) }}">
@csrf
<select class="rounded-lg border border-outline-variant/40 bg-surface-container-low px-2 py-1.5 font-body-sm text-body-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-primary" name="role" aria-label="Peran untuk {{ $u->name }}">
@foreach (['user' => 'Pemilik Hewan', 'dokter' => 'Dokter Hewan', 'admin' => 'Admin'] as $value => $label)
<option value="{{ $value }}" @selected($u->role === $value)>{{ $label }}</option>
@endforeach
</select>
<button class="rounded-lg bg-primary px-3 py-1.5 font-label-md text-label-md font-semibold text-on-primary hover:bg-primary-container" type="submit">Simpan</button>
</form>
@endif
</td>
</tr>
@endforeach
</tbody>
</table>
</div>

<div class="bg-surface-container-lowest p-6 rounded-2xl custom-subtle-border custom-card-shadow overflow-x-auto">
<h2 class="font-headline-sm text-headline-sm text-primary mb-4">Janji temu</h2>
@if ($appointments->isEmpty())
<p class="font-body-sm text-body-sm text-secondary">Belum ada permintaan jadwal dari beranda.</p>
@else
<table class="w-full text-left font-body-sm text-body-sm">
<thead class="text-secondary"><tr><th class="py-2 pr-4">#</th><th class="py-2 pr-4">Pemilik</th><th class="py-2 pr-4">Dokter</th><th class="py-2 pr-4">Hewan</th><th class="py-2 pr-4">Waktu</th><th class="py-2">Status</th></tr></thead>
<tbody>
@foreach ($appointments as $a)
<tr class="border-t border-outline-variant/20">
<td class="py-2 pr-4 text-secondary">{{ $a->appointment_id }}</td>
<td class="py-2 pr-4 text-on-surface">{{ $a->owner->name ?? '-' }}<br><span class="text-secondary">{{ $a->owner->phone ?? '' }}</span></td>
<td class="py-2 pr-4">{{ $a->veterinarian->name ?? '-' }}</td>
<td class="py-2 pr-4">{{ $a->petType->name ?? '-' }}</td>
<td class="py-2 pr-4 tabular-nums">{{ $a->appointment_time }}</td>
<td class="py-2">
<form class="flex items-center gap-2" method="POST" action="{{ route('admin.appointments.status', $a->appointment_id) }}">
@csrf
<select class="rounded-lg border border-outline-variant/40 bg-surface-container-low px-2 py-1.5 font-body-sm text-body-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-primary" name="status" aria-label="Status janji temu {{ $a->appointment_id }}">
@foreach (['pending' => 'Menunggu', 'confirmed' => 'Dikonfirmasi', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan'] as $value => $label)
<option value="{{ $value }}" @selected($a->status === $value)>{{ $label }}</option>
@endforeach
</select>
<button class="rounded-lg bg-primary px-3 py-1.5 font-label-md text-label-md font-semibold text-on-primary hover:bg-primary-container" type="submit">Simpan</button>
</form>
</td>
</tr>
@endforeach
</tbody>
</table>
@endif
</div>
</div>
</section>
@endsection
