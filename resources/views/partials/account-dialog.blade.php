<dialog aria-labelledby="account-title" class="w-[calc(100%-2rem)] max-w-md rounded-xl bg-surface-container-lowest p-0 text-on-surface shadow-xl" id="account-dialog">
<div class="p-6">
<div class="mb-5 flex items-start justify-between gap-4">
<div>
<h2 class="font-headline-md text-headline-md font-bold text-primary" id="account-title">Profil Pemilik Hewan</h2>
<p class="mt-1 font-body-sm text-body-sm text-secondary">Simpan detail profil di perangkat ini.</p>
</div>
<button aria-label="Tutup profil" class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg text-secondary hover:bg-surface-container" data-close-dialog type="button">
<span aria-hidden="true" class="material-symbols-outlined">close</span>
</button>
</div>
<form class="space-y-4" id="profile-form">
<label class="block font-label-sm text-label-sm font-medium text-on-surface-variant" for="owner-name">Nama pemilik
<input autocomplete="name" class="mt-1 w-full rounded-lg border border-outline-variant/40 bg-surface-container-low px-3 py-2.5 font-body-sm text-body-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary" id="owner-name" name="ownerName" required/>
</label>
<label class="block font-label-sm text-label-sm font-medium text-on-surface-variant" for="pet-name">Nama hewan
<input class="mt-1 w-full rounded-lg border border-outline-variant/40 bg-surface-container-low px-3 py-2.5 font-body-sm text-body-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary" id="pet-name" name="petName" required/>
</label>
<label class="block font-label-sm text-label-sm font-medium text-on-surface-variant" for="profile-pet-type">Jenis hewan
<select class="mt-1 w-full rounded-lg border border-outline-variant/40 bg-surface-container-low px-3 py-2.5 font-body-sm text-body-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary" id="profile-pet-type" name="petType">
<option value="cat">Kucing</option>
<option value="dog">Anjing</option>
<option value="rabbit">Kelinci</option>
<option value="exotic">Hewan eksotis &amp; burung</option>
</select>
</label>
<p aria-live="polite" class="hidden font-body-sm text-body-sm text-primary" id="profile-status" role="status"></p>
<div class="flex justify-end gap-3 pt-2">
<button class="rounded-lg border border-outline-variant/50 px-4 py-2 font-label-md text-label-md text-on-surface-variant hover:bg-surface-container" data-close-dialog type="button">Tutup</button>
<button class="rounded-lg bg-primary px-4 py-2 font-label-md text-label-md font-semibold text-on-primary hover:bg-primary-container" type="submit">Simpan Profil</button>
</div>
</form>
</div>
</dialog>
