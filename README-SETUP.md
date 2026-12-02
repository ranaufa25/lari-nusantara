# Semarang City Run 2027 — Aplikasi Pendaftaran Lari (Laravel + MySQL + Docker)

Aplikasi pendaftaran event lari 10K Fun Run & 21K Half Marathon milik PT Lari Nusantara (studi kasus fiktif)
untuk tugas Cloud Computing.

## Fitur

**Peserta (publik)**
- Halaman event: countdown race day, kategori 5K/10K, sisa kuota langsung dari database
- Form pendaftaran (data diri, ukuran jersey, kontak darurat) dengan validasi
- Kode pendaftaran unik (misal `SCR-7KQ2MX`) dan halaman cek status
- Halaman pembayaran setelah daftar: QRIS (gambar di `public/images/qris.png`) atau transfer bank,
  dengan kode unik 3 digit di nominal supaya mudah dicocokkan dengan mutasi
- Upload bukti pembayaran, lalu nomor BIB tampil otomatis setelah diverifikasi
- Peta rute gelap 10K dan 21K (Leaflet + CARTO dark), dengan label tiap kilometer dan titik bergerak penunjuk arah. Titik rute disimpan di kolom `categories.route`
- Login dengan Google (opsional): formulir terisi otomatis + halaman "Pendaftaranku".
  Tanpa login tetap bisa daftar. Tombol login hanya muncul kalau `GOOGLE_CLIENT_ID` diisi
- Riwayat hasil (event 2026) per kategori dan gender, lengkap dengan pace. Event 2027 diisi panitia setelah race day

**Panitia (admin)**
- Dashboard: total pendaftar, peserta lunas, pendapatan, grafik harian, kuota, rekap jersey
- Data peserta: cari, filter, detail, export CSV (bisa dibuka di Excel)
- Verifikasi pembayaran: setujui (BIB terbit berurutan: 10K mulai 10001, 21K mulai 21001) atau tolak dengan alasan
- Semua angka di panel admin hanya untuk event yang sedang berjalan (2027)
- Lepas slot: pendaftar yang tidak membayar lebih dari 48 jam bisa dibatalkan sekaligus, supaya kuota kembali terbuka
- Input waktu finish massal

## Struktur database (MySQL)

| Tabel | Isi |
|---|---|
| `users` | akun panitia |
| `participants` | akun peserta yang login dengan Google (opsional) |
| `events` | data event per tahun (2026 sudah lewat, 2027 sedang dibuka) |
| `categories` | 10K Fun Run / 21K Half Marathon: harga, kuota, nomor BIB awal, jam flag-off, titik rute (JSON) |
| `registrations` | data peserta, kode unik nominal, status, nomor BIB |
| `payments` | metode (QRIS/transfer), bukti pembayaran (file disimpan di database), hasil verifikasi |
| `results` | waktu finish (detik) |

Relasi: events 1–N categories 1–N registrations 1–N payments, registrations 1–1 results, users 1–N payments (verifikator).

---

## Menjalankan di laptop (Windows + Docker Desktop)

Buka **PowerShell** di folder kerja kamu, misalnya `D:\kuliah\cloud`.

### 1. Buat project Laravel lewat Docker

```powershell
docker run --rm -v "${PWD}:/app" -w /app composer:2 create-project laravel/laravel:^12.0 lari-nusantara --no-install --no-scripts
cd lari-nusantara
copy .env.example .env
docker run --rm -v "${PWD}:/app" -w /app composer:2 sh -c "composer config platform.php 8.4.0 && composer install --ignore-platform-req=ext-*"
```

Perintah ketiga mengunci versi PHP ke 8.4, sama dengan Docker lokal dan Vercel, supaya tidak ada error versi saat deploy.
`APP_KEY` dibuat otomatis waktu container pertama kali jalan.

### 2. Timpa dengan file aplikasi ini

Taruh `lari-nusantara-app.zip` di folder kerja (satu tingkat di atas `lari-nusantara`), lalu:

```powershell
Expand-Archive -Path ..\lari-nusantara-app.zip -DestinationPath . -Force
```

### 3. Ubah file `.env`

Buka `.env`, lalu ganti/isi baris berikut (baris `DB_...` yang diawali `#` dihapus tanda `#`-nya):

```env
APP_NAME="Semarang City Run"
APP_URL=http://localhost:8000
APP_LOCALE=id

DB_CONNECTION=mysql
DB_HOST=db
DB_PORT=3306
DB_DATABASE=lari_db
DB_USERNAME=lari
DB_PASSWORD=secret
```

### 4. Nyalakan container

```powershell
docker compose up -d --build
docker compose logs -f app
```

Tunggu sampai muncul `Server running on [http://0.0.0.0:8000]`, lalu tekan `Ctrl + C` (container tetap jalan).

### 5. Isi database dengan data contoh

```powershell
docker compose exec app php artisan migrate:fresh --seed
```

### 6. Buka aplikasinya

- Situs peserta: http://localhost:8000
- Panel panitia: http://localhost:8000/admin, login `admin@lari.test` / `password`

### Command lain yang sering dipakai

```powershell
docker compose ps                                       # cek container jalan
docker compose stop                                     # matikan (data tetap aman)
docker compose start                                    # nyalakan lagi
docker compose exec app php artisan migrate:fresh --seed  # reset database ke data contoh
docker compose exec app php artisan route:list          # lihat semua URL
docker compose down -v                                  # hapus container + database (hati-hati)
```

---

## Login dengan Google (opsional)

### 1. Pasang Laravel Socialite

```powershell
docker compose exec -e COMPOSER_IPRESOLVE=4 app composer require laravel/socialite
```

### 2. Buat OAuth Client di Google Cloud

1. Buka https://console.cloud.google.com, lalu buat project baru (misalnya `semarang-city-run`).
2. Masuk ke menu **APIs & Services**, lalu **OAuth consent screen** (Google Auth Platform):
   - User type / Audience: **External**
   - Isi nama aplikasi dan email support
   - Di bagian Audience, klik **Publish app** supaya semua akun Google bisa login
     (atau tetap di mode Testing dan tambahkan email teman sebagai *test users*)
3. Masuk ke **Credentials** (atau **Clients**), klik **Create credentials**, pilih **OAuth client ID**:
   - Application type: **Web application**
   - Authorized redirect URIs, tambahkan dua-duanya:
     - `http://localhost:8000/auth/google/callback`
     - `https://<nama-project>.vercel.app/auth/google/callback` (tambahkan setelah deploy)
4. Salin **Client ID** dan **Client secret**.

### 3. Isi `.env`

```env
GOOGLE_CLIENT_ID=xxxxxxxx.apps.googleusercontent.com
GOOGLE_CLIENT_SECRET=GOCSPX-xxxxxxxx
```

Lalu jalankan `docker compose exec app php artisan migrate:fresh --seed` (tabel `participants` baru).
Tombol **Masuk** akan muncul di navbar dan di formulir pendaftaran.

---

## Melihat database di DBeaver

1. New Database Connection, pilih **MySQL**
2. Isi:
   - Host: `localhost`
   - Port: `3307` (bukan 3306, supaya tidak bentrok dengan MySQL/XAMPP di laptop)
   - Database: `lari_db`
   - Username: `lari`
   - Password: `secret`
3. Tab **Driver properties**: set `allowPublicKeyRetrieval = true` dan `useSSL = false`
4. Test Connection, lalu Finish

Tips: klik kanan database `lari_db`, pilih **View Diagram** untuk melihat ERD otomatis. Cocok untuk ditempel di slide proposal.

---

## Deploy ke cloud: GitHub + Vercel + TiDB Cloud

Pembagian perannya:
- **GitHub**: tempat menyimpan kode (GitHub sendiri tidak bisa menjalankan PHP)
- **Vercel**: menjalankan aplikasi Laravel (lewat runtime komunitas `vercel-php`), otomatis deploy setiap kamu push ke GitHub
- **TiDB Cloud Starter**: database MySQL-compatible gratis di cloud

Bukti transfer disimpan di database (bukan di folder), karena Vercel tidak menyimpan file upload.

### A. Buat database di TiDB Cloud

1. Daftar di https://tidbcloud.com, lalu buat cluster **Starter** (pilih region AWS Singapore).
2. Klik **Connect**, klik **Generate Password**, lalu catat Host, Port (4000), User (bentuknya `xxxx.root`), dan Password.
3. Buka **SQL Editor** dan jalankan: `CREATE DATABASE lari_db;`

### B. Isi tabel dan data contoh dari laptop

Container lokal harus sedang jalan (`docker compose up -d`). Ganti nilai `<...>` dengan data dari TiDB:

```powershell
docker compose exec `
  -e DB_HOST=<host-tidb> -e DB_PORT=4000 -e DB_DATABASE=lari_db `
  -e DB_USERNAME=<user-tidb> -e DB_PASSWORD=<password-tidb> `
  -e MYSQL_ATTR_SSL_CA=/etc/ssl/certs/ca-certificates.crt `
  app php artisan migrate:fresh --seed --force
```

Database lokal di laptop tidak tersentuh, karena variabel `-e` hanya berlaku untuk perintah ini.
Database TiDB juga bisa dibuka di DBeaver: host dan port dari TiDB, lalu di tab SSL centang "Use SSL".

### C. Push kode ke GitHub

Buat repo kosong di github.com (misalnya `semarang-city-run`), lalu di folder project:

```powershell
git init
git add .
git commit -m "Aplikasi pendaftaran Semarang City Run"
git branch -M main
git remote add origin https://github.com/<username>/semarang-city-run.git
git push -u origin main
```

`.env` dan `vendor` otomatis tidak ikut (sudah ada di `.gitignore`).

### D. Deploy di Vercel

1. Login https://vercel.com dengan akun GitHub, klik **Add New**, pilih **Project**, lalu pilih repo tadi.
2. Framework Preset: **Other**. Biarkan Build/Output command kosong.
3. Buka **Environment Variables** dan isi:
   ```
   APP_NAME=Semarang City Run
   APP_ENV=production
   APP_DEBUG=false
   APP_KEY=<salin dari .env laptop, diawali base64:>
   APP_LOCALE=id
   APP_URL=https://<nama-project>.vercel.app
   DB_CONNECTION=mysql
   DB_HOST=<host-tidb>
   DB_PORT=4000
   DB_DATABASE=lari_db
   DB_USERNAME=<user-tidb>
   DB_PASSWORD=<password-tidb>
   MYSQL_ATTR_SSL_CA=/etc/pki/tls/certs/ca-bundle.crt
   GOOGLE_CLIENT_ID=<sama dengan .env lokal>
   GOOGLE_CLIENT_SECRET=<sama dengan .env lokal>
   ```
   Jangan lupa tambahkan `https://<nama-project>.vercel.app/auth/google/callback` di Authorized redirect URIs Google.
4. Klik **Deploy**. Setelah selesai, buka `https://<nama-project>.vercel.app` dan `/admin`.

Setiap kali kamu `git push`, Vercel otomatis deploy ulang.

Kalau halaman error, buka Vercel, pilih project, tab **Logs**, lalu salin pesan errornya.
Untuk sementara, `APP_DEBUG=true` bisa dipakai supaya detail error tampil di halaman (kembalikan ke `false` setelahnya).

---

## File yang ditambahkan / diubah

```
Dockerfile, docker-compose.yml, docker/start.sh, .dockerignore, .gitattributes   (Docker lokal)
vercel.json, api/index.php, .vercelignore                                   (deploy Vercel)
bootstrap/app.php                 (trust proxy untuk HTTPS di cloud)
config/race.php                   (rekening & kontak panitia)
lang/id/validation.php            (pesan error Bahasa Indonesia)
app/Providers/AppServiceProvider.php  (zona waktu WIB, data peserta login di layout)
config/services.php               (konfigurasi Google OAuth)
routes/web.php
app/Models/                       RaceEvent, Category, Registration, Payment, Result
app/Http/Controllers/             Home, Registration, Result
app/Http/Controllers/Admin/       Auth, Dashboard, Registration, Result
database/migrations/2026_12_02_*  events, categories, registrations, payments, results
database/seeders/                 DatabaseSeeder, RaceSeeder (event 2026 + hasil, event 2027 + 72 peserta, rute)
public/images/qris.png            (gambar QRIS pembayaran)
resources/views/                  layouts, partials, public/*, admin/*
```
