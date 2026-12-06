@php
    $isHome = request()->routeIs('home');
    $h = $isHome ? '' : route('home');
@endphp
<!-- ================= FOOTER (Shared Component Anchor) ================= -->
<footer class="bg-surface-container-low dark:bg-inverse-surface docked full-width border-t border-outline-variant/20 dark:border-outline-variant/10 flat no shadows mt-auto">
<div class="w-full px-6 lg:px-12 max-w-7xl mx-auto py-12 flex flex-col md:flex-row justify-between items-center gap-6">
<!-- Left: Logo & Legal Notice -->
<div class="flex flex-col items-center md:items-start text-center md:text-left gap-2">
<a class="flex items-center gap-2" href="{{ $h }}#home">
<div class="w-8 h-8 rounded-lg bg-primary-container text-on-primary flex items-center justify-center">
<span class="material-symbols-outlined text-primary-fixed text-[18px]" data-icon="pets" data-weight="fill" style="font-variation-settings: 'FILL' 1;">pets</span>
</div>
<span class="font-headline-sm text-headline-sm font-bold text-primary dark:text-primary-fixed">PawVibe PetCare &amp; Telehealth</span>
</a>
<p class="font-label-sm text-label-sm text-on-surface-variant dark:text-surface-variant max-w-md">
          © 2024 VetCare Telehealth Services Inc. All rights reserved. Compassionate, certified clinical care for your pets.
        </p>
<p class="font-label-sm text-label-sm text-secondary text-[0.7rem]">
          Terdaftar dan diawasi oleh Perhimpunan Dokter Hewan Indonesia (PBHI). Standar Telemedisin Veteriner Nasional.
        </p>
</div>
<!-- Right: Links cluster verbatim from Shared JSON -->
<div class="flex flex-wrap justify-center md:justify-end gap-x-6 gap-y-2 text-center">
<a class="text-on-surface-variant dark:text-surface-variant hover:text-primary dark:hover:text-primary-fixed transition-colors font-label-sm text-label-sm active:opacity-80 transition-opacity duration-150" href="#">Privacy Policy</a>
<a class="text-on-surface-variant dark:text-surface-variant hover:text-primary dark:hover:text-primary-fixed transition-colors font-label-sm text-label-sm active:opacity-80 transition-opacity duration-150" href="#">Terms of Clinical Service</a>
<a class="text-on-surface-variant dark:text-surface-variant hover:text-primary dark:hover:text-primary-fixed transition-colors font-label-sm text-label-sm active:opacity-80 transition-opacity duration-150" href="#">Veterinary Accreditation</a>
<a class="text-on-surface-variant dark:text-surface-variant hover:text-primary dark:hover:text-primary-fixed transition-colors font-label-sm text-label-sm active:opacity-80 transition-opacity duration-150" href="#">Emergency Protocols</a>
<a class="text-on-surface-variant dark:text-surface-variant hover:text-primary dark:hover:text-primary-fixed transition-colors font-label-sm text-label-sm active:opacity-80 transition-opacity duration-150" href="#">Pet Poison Control</a>
</div>
</div>
</footer>
