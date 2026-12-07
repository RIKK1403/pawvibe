# PawVibe Laravel — login 3 peran, chat, voice call, video call

Folder ini adalah *overlay*: salin ke atas proyek Laravel 11/12 (timpa berkas yang sama).

```bash
# sekali saja, bila proyek belum ada
composer create-project laravel/laravel pawvibe

# salin isi folder ini ke dalam pawvibe (replace)
cd pawvibe
php artisan migrate --seed          # buat tabel baru + akun contoh
PHP_CLI_SERVER_WORKERS=4 php artisan serve
```
`PHP_CLI_SERVER_WORKERS=4` membuat server bawaan PHP melayani beberapa permintaan sekaligus (chat memakai polling tiap ~1,5 detik). Di Windows PowerShell: `$env:PHP_CLI_SERVER_WORKERS=4; php artisan serve`.

## Akun contoh (kata sandi: `password`) — ganti sebelum dipakai sungguhan
| Peran | Email |
|---|---|
| Admin | admin@pawvibe.test |
| Dokter Hewan | sarah@pawvibe.test, kevin@pawvibe.test, nurul@pawvibe.test |
| Pemilik Hewan | user@pawvibe.test |

Untuk mencoba panggilan, login sebagai dokter di satu browser dan sebagai pemilik hewan di browser lain (atau jendela incognito).

## Peran
- **Pemilik Hewan (`user`)**: daftar sendiri di `/register`, memilih dokter, chat, voice/video call, melihat resep.
- **Dokter Hewan (`dokter`)**: dibuat admin; menerima pasien, chat, voice/video call, catatan SOAP, mengirim resep.
- **Admin (`admin`)**: `/admin` — tambah akun, ubah peran, ubah status janji temu.

## Cara kerja chat & panggilan
- Pesan dan status panggilan disimpan di database dan diambil browser lewat polling (tanpa server WebSocket).
- Voice/video memakai WebRTC: audio dan video mengalir langsung antar browser. Server hanya meneruskan sinyal (offer/answer/ICE) lewat tabel `call_signals`.
- Memakai server STUN publik Google. Pada jaringan yang ketat (NAT simetris, jaringan kantor/kampus) sebagian panggilan bisa gagal tersambung; solusinya menambah server TURN di `ice` pada `ChatController::render()`.
- Mikrofon/kamera hanya berfungsi di `localhost` atau HTTPS.

## Berkas utama
`routes/web.php`, `app/Http/Controllers/{Auth,Chat,Call,Admin,Appointment,Page}Controller.php`, `app/Http/Middleware/EnsureRole.php`, `app/Models/*`, `database/migrations/2024_02_01_*`, `database/seeders/DatabaseSeeder.php`, `resources/views/{chat,admin,home}.blade.php`, `resources/views/auth/*`, `public/assets/js/chat.js`.
Foto yang dikirim lewat chat disimpan di `public/uploads/chat`.
