# Deploy PawVibe ke Render + Neon (gratis)

Hasil akhirnya web online di `https://<nama>.onrender.com`. Setiap `git push` ke branch `main` akan ter-deploy otomatis.

| Bagian | Layanan | Keterangan |
|---|---|---|
| Web (Laravel) | **Render** (Free) | Dijalankan dari `Dockerfile` di repo ini |
| Database | **Neon** (Free) | PostgreSQL, datanya permanen |
| Foto chat / upload | Disk Render | **Tidak permanen**: hilang saat server restart atau deploy ulang (cukup untuk tes dan demo) |

---

## 1. Buat database di Neon

1. Buka <https://neon.tech> lalu daftar dengan akun GitHub.
2. Klik **Create project**:
   - Name: `pawvibe`
   - Postgres version: biarkan default
   - Region: **AWS Asia Pacific (Singapore)**, supaya dekat dengan server Render
3. Setelah project jadi, klik **Connect** dan matikan pilihan **Connection pooling** (pakai koneksi langsung).
4. Salin connection string-nya. Bentuknya seperti ini:
   ```
   postgresql://neondb_owner:xxxxxxxx@ep-xxxx-xxxx.ap-southeast-1.aws.neon.tech/neondb?sslmode=require
   ```
   Ini nilai untuk **`DB_URL`**. Jangan dibagikan ke orang lain.

## 2. Siapkan APP_KEY

Di terminal Laragon, dari folder proyek, jalankan:
```
php artisan key:generate --show
```
Salin hasilnya (diawali `base64:`). Ini nilai untuk **`APP_KEY`**.

> Simpan APP_KEY ini di tempat aman. Data chat dienkripsi dengan kunci ini. Kalau kuncinya diganti, chat yang sudah ada tidak bisa dibaca lagi.

## 3. Push perubahan ke GitHub

Pastikan file `Dockerfile`, `docker/start.sh`, `.dockerignore`, dan `render.yaml` sudah ter-push ke branch `main`.

## 4. Buat web service di Render

1. Buka <https://render.com> lalu daftar dengan akun GitHub.
2. Klik **New +**, pilih **Blueprint**, lalu pilih repo **pawvibe**. Izinkan akses repo kalau diminta.
3. Render membaca `render.yaml` dan meminta tiga nilai:
   - `APP_KEY`: dari langkah 2
   - `DB_URL`: dari langkah 1
   - `APP_URL`: isi `https://pawvibe.onrender.com`. Kalau nama itu sudah dipakai orang lain, Render memberi nama lain. Ganti nilainya nanti di tab **Environment** sesuai URL yang tertera di dashboard.
4. Klik **Apply** dan tunggu build pertama selesai (sekitar 5–10 menit). Progresnya bisa dilihat di tab **Logs**.
5. Kalau status sudah **Live**, buka URL-nya.

Saat pertama kali menyala, server otomatis membuat tabel (`migrate`) dan mengisi data awal (`db:seed`).

## 5. Akun demo

Semua kata sandinya `password`:

| Role | Email |
|---|---|
| Admin | admin@pawvibe.test |
| Dokter | sarah@pawvibe.test, kevin@pawvibe.test, nurul@pawvibe.test |
| User | user@pawvibe.test |

Akun ini bisa dipakai siapa saja yang tahu kata sandinya. Untuk demo kuliah tidak masalah. Kalau tidak ingin akun demo dibuat, ubah `SEED_DEMO` menjadi `false` di tab **Environment**.

---

## Hal yang perlu diketahui (paket gratis)

- **Server tidur** setelah sekitar 15 menit tidak ada pengunjung. Saat dibuka lagi, halaman butuh sekitar 30–60 detik untuk bangun. **Buka link beberapa menit sebelum presentasi.**
- **Foto hilang** setiap kali server restart atau deploy ulang. Teks chat, akun, dan janji temu tetap aman di Neon.
- **Video/voice call** butuh HTTPS (sudah otomatis di Render). Panggilan antar jaringan seluler kadang gagal tersambung karena belum ada TURN server. Kalau dua perangkat memakai Wi-Fi yang sama, biasanya lancar.
- **Neon gratis** punya batas penyimpanan dan jam komputasi bulanan. Untuk project kuliah jauh dari cukup. Database Neon juga ikut "tidur" saat tidak dipakai dan bangun otomatis.

## Kalau ada masalah

| Gejala | Penyebab dan solusi |
|---|---|
| Halaman 500 / error | Lihat tab **Logs** di Render. Untuk sementara bisa set `APP_DEBUG=true`, tapi kembalikan ke `false` setelah selesai. |
| `could not connect` / `SQLSTATE[08006]` | `DB_URL` salah, atau belum ada `?sslmode=require` di akhirnya. Salin ulang dari Neon. |
| `No application encryption key` | `APP_KEY` kosong atau tidak diawali `base64:`. |
| CSS hilang / form gagal kirim | Pastikan `APP_URL` memakai `https://` dan sama persis dengan URL Render. |
| Halaman lama sekali terbuka | Server sedang bangun dari tidur. Tunggu sekitar 1 menit. |

Setelah mengubah environment variable, Render otomatis deploy ulang.
