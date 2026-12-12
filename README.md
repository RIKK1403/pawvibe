# PawVibe — Web Telehealth Hewan

Aplikasi web konsultasi dokter hewan berbasis **Laravel 13** (PHP 8.3+): login 3 peran, chat dengan foto, panggilan suara dan video (WebRTC), catatan SOAP, resep digital, dan janji temu.
Fokus tugas besar Sistem Multimedia (Kelompok 1): **kompresi dan enkripsi** media konsultasi (foto, chat, suara, video).

## Fitur utama
- Login 3 peran: pemilik hewan, dokter hewan, admin.
- Chat internal dengan kirim foto (foto dikompresi dan dienkripsi).
- Voice call dan video call langsung antar browser (WebRTC).
- Catatan SOAP dan resep digital oleh dokter.
- Panel **Statistik Panggilan** (latency/RTT, jitter, packet loss, throughput, fps) selama panggilan, bisa disalin untuk bahan uji.

## Kebutuhan
- PHP 8.3 atau lebih baru dengan ekstensi `gd`, `exif`, `pdo_sqlite`, `mbstring`, `openssl`, `fileinfo`
- Composer
- Browser modern (Chrome atau Edge). Mikrofon dan kamera hanya berfungsi di `localhost` atau HTTPS.

## Cara menjalankan
Repositori ini adalah proyek Laravel lengkap (bukan overlay).

```bash
git clone https://github.com/RIKK1403/pawvibe.git
cd pawvibe
composer install
cp .env.example .env            # Windows: copy .env.example .env
php artisan key:generate
php artisan migrate --seed      # buat tabel + akun contoh
PHP_CLI_SERVER_WORKERS=4 php artisan serve
```
Lalu buka `http://localhost:8000`.

`PHP_CLI_SERVER_WORKERS=4` membuat server bawaan PHP melayani beberapa permintaan sekaligus (chat memakai polling tiap ~1,5 detik). Di Windows PowerShell: `$env:PHP_CLI_SERVER_WORKERS=4; php artisan serve`.

### Dengan Laragon (HTTPS lokal)
Letakkan proyek di `C:\laragon\www\pawvibe`, klik **Start All**, lalu buka `https://pawvibe.test`. SSL dikonfigurasi lewat vhost sendiri, jadi tidak perlu mengaktifkan menu **Apache > SSL** lagi (agar tidak ada vhost 443 ganda). `public/.htaccess` mengalihkan HTTP ke HTTPS, kecuali `localhost`/`127.0.0.1` (agar `php artisan serve` tetap bisa dipakai).

Sertifikat lokal bersifat self-signed (`C:\laragon\etc\ssl\pawvibe.test.crt` dan `.key`). Browser akan menampilkan peringatan sekali; pilih **Advanced > Proceed to pawvibe.test**. Pastikan `APP_URL=https://pawvibe.test` di `.env`.

## Akun contoh (kata sandi: `password`) — ganti sebelum dipakai sungguhan
| Peran | Email |
|---|---|
| Admin | admin@pawvibe.test |
| Dokter Hewan | sarah@pawvibe.test, kevin@pawvibe.test, nurul@pawvibe.test |
| Pemilik Hewan | user@pawvibe.test |

Untuk mencoba panggilan, login sebagai dokter di satu browser dan sebagai pemilik hewan di browser lain (atau jendela incognito), lalu buka percakapan yang sama.

## Peran
- **Pemilik Hewan (`user`)**: daftar sendiri di `/register`, memilih dokter, chat, voice/video call, melihat resep.
- **Dokter Hewan (`dokter`)**: dibuat admin; menerima pasien, chat, voice/video call, catatan SOAP, mengirim resep.
- **Admin (`admin`)**: `/admin` — tambah akun, ubah peran, ubah status janji temu.

## Cara kerja chat dan panggilan
- Pesan dan status panggilan disimpan di database dan diambil browser lewat polling (tanpa server WebSocket).
- Voice/video memakai WebRTC: audio dan video mengalir langsung antar browser (peer-to-peer). Server hanya meneruskan sinyal (offer/answer/ICE) lewat tabel `call_signals`.
- Memakai server STUN publik Google. Belum ada server TURN, sehingga pada jaringan yang ketat (NAT simetris, jaringan kantor/kampus) sebagian panggilan bisa gagal tersambung. Solusinya menambah server TURN di `ice` pada `ChatController::render()`.
- Kompresi dan enkripsi suara/video adalah bawaan WebRTC (codec dan DTLS-SRTP), bukan implementasi sendiri.

## Statistik panggilan
Saat panggilan tersambung, panel **Statistik Panggilan** muncul di pojok kiri bawah dan diperbarui tiap detik dari `RTCPeerConnection.getStats()`. Setelah panggilan berakhir, ringkasan tetap tampil; klik **Salin** untuk mengambil teksnya.

## Kompresi foto
Foto dikompresi dua lapis sebelum disimpan:
1. **Browser** (`public/assets/js/chat.js`): Canvas, sisi terpanjang maks. 1600 px, JPEG kualitas 0,8; foto ≤ 300 KB dilewati; input maks. 30 MB. EXIF (termasuk lokasi GPS) ikut terbuang.
2. **Server**
