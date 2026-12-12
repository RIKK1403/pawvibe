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

Di Laragon: letakkan proyek di `C:\laragon\www\pawvibe`, klik **Start All**, lalu buka `https://pawvibe.test`. SSL sudah dikonfigurasi lewat vhost sendiri, jadi tidak perlu mengaktifkan menu **Apache > SSL** lagi (biarkan seperti sekarang agar tidak ada vhost 443 ganda). `public/.htaccess` otomatis mengalihkan HTTP ke HTTPS, kecuali `localhost`/`127.0.0.1` (agar `php artisan serve` tetap bisa dipakai).

Sertifikat SSL lokal yang dipakai: `C:\laragon\etc\ssl\pawvibe.test.crt` dan `.key` (self-signed). Browser akan menampilkan peringatan sertifikat sekali; pilih **Advanced > Proceed to pawvibe.test**. Vhost HTTPS-nya ada di `C:\laragon\etc\apache2\sites-enabled\pawvibe-ssl.conf`, dan `APP_URL` di `.env` sudah diarahkan ke `https://pawvibe.test`.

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

## Keamanan data
- **Enkripsi at-rest**: kolom `messages.body`, `conversations.soap_notes`, `conversations.prescription`, dan `call_signals.payload` memakai cast `encrypted`/`encrypted:array` Laravel (AES-256-CBC dengan `APP_KEY`).
- **Foto chat**: dikompres lalu dienkripsi, disimpan di `storage/app/private/chat` (bukan `public/`). Hanya peserta percakapan yang bisa mengambilnya lewat route `GET /chat/{conversation}/messages/{message}/image`.
- **Session**: `SESSION_ENCRYPT=true`, jadi isi session di database juga terenkripsi. Saat pertama kali diaktifkan, semua sesi lama tidak valid dan pengguna perlu login ulang.
- **Password**: hash bcrypt (`BCRYPT_ROUNDS=12`), bukan enkripsi dua arah.
- **Transport**: gunakan HTTPS. `.htaccess` mengalihkan `pawvibe.test` ke HTTPS; `php artisan serve` di `localhost` tetap HTTP tetapi tetap dianggap secure context oleh browser.
- **Penting**: jangan mengganti `APP_KEY` setelah ada data. Data terenkripsi tidak bisa dibaca tanpa kunci lama. Backup `APP_KEY` dan database secara terpisah.
- Untuk produksi: set `APP_ENV=production`, `APP_DEBUG=false`, gunakan sertifikat TLS tepercaya, dan simpan `APP_KEY` di secret manager.

## Berkas utama
`routes/web.php`, `app/Http/Controllers/{Auth,Chat,Call,Admin,Appointment,Page}Controller.php`, `app/Http/Middleware/EnsureRole.php`, `app/Models/*`, `app/Support/{ImageCompressor,ChatImageStore}.php`, `database/migrations/*`, `database/seeders/DatabaseSeeder.php`, `resources/views/{chat,admin,home}.blade.php`, `resources/views/auth/*`, `public/assets/js/chat.js`.
Foto chat sekarang disimpan terenkripsi di `storage/app/private/chat`; foto lama di `public/uploads/chat` masih bisa dibaca lewat route yang sama untuk kompatibilitas.
