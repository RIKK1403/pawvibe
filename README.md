# PawVibe versi Laravel

Folder ini adalah *overlay*: salin ke atas proyek Laravel baru (Laravel 11 atau 12).

```bash
composer create-project laravel/laravel pawvibe
# salin seluruh isi folder ini ke dalam folder pawvibe (pilih "timpa/replace" jika ditanya)
cd pawvibe
php artisan migrate --seed
php artisan serve
```

Buka http://127.0.0.1:8000 (beranda) dan http://127.0.0.1:8000/chat (Telekonsultasi).
Mikrofon dan kamera hanya berfungsi di `localhost` atau HTTPS.

## Struktur
| Berkas | Fungsi |
|---|---|
| `routes/web.php` | Rute `/` (home), `/chat`, `POST /appointments` |
| `app/Http/Controllers/PageController.php` | Menampilkan halaman |
| `app/Http/Controllers/AppointmentController.php` | Validasi & simpan permintaan jadwal ke database |
| `app/Models/*` | Model Owner, PetType, Veterinarian, ConsultationTopic, Appointment |
| `database/migrations/...create_pawvibe_tables.php` | Tabel setara `docs/database.sql` |
| `database/seeders/DatabaseSeeder.php` | Data awal jenis hewan, topik, dokter |
| `resources/views/layouts/app.blade.php` | Kerangka halaman |
| `resources/views/partials/*` | Header, footer, dialog profil (dipakai semua halaman) |
| `resources/views/home.blade.php` | Beranda |
| `resources/views/chat.blade.php` | Chat, Voice Call, Video Call |
| `public/assets/{css,js}` | CSS dan JavaScript |

## Catatan
- Tampilan sama dengan versi HTML (memakai Tailwind CDN dan token desain yang sama).
- Form jadwal konsultasi di beranda sekarang tersimpan ke database (tabel `appointments`). Jika server gagal dihubungi, data disimpan di browser seperti sebelumnya.
- Voice/Video Call memakai mikrofon dan kamera perangkat saja. Sambungan nyata ke dokter butuh WebRTC dengan server signaling.
