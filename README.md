# SPIRUTWIN — Smart Monitoring & Digital Twin Spirulina

Aplikasi monitoring pintar dan Digital Twin untuk budidaya *Spirulina* berbasis Laravel, dikembangkan oleh **Tech Crusaders · Politeknik Negeri Sambas**.

## Fitur Utama

- **Dashboard & Semua Kolam** — ringkasan status kesehatan seluruh kolam secara menyeluruh.
- **Monitoring Real-time** — pemantauan parameter sensor (pH, suhu, cahaya, kekeruhan, TDS) secara langsung.
- **Grafik & Analisis** — visualisasi tren historis parameter kualitas air.
- **Prediksi Biomassa** — estimasi pertumbuhan biomassa *Spirulina*.
- **Digital Twin** — simulasi visual kondisi kolam secara digital.
- **Riwayat Data** — log dan filter data pembacaan sensor.
- **Data Petani** — pengelolaan akun Telegram petani dan penugasan kolam yang dipantau.
- **Bot Telegram** — notifikasi peringatan otomatis per parameter & cek status kolam interaktif via tombol inline.
- **Pengaturan & Sensor Simulator** — konfigurasi sistem dan simulasi skenario sensor untuk pengujian alert.

---

## Kebutuhan Sistem

- **PHP** `^8.1`
- **Composer**
- **MySQL / MariaDB**

---

## Panduan Deploy (Server / Hosting HTTPS)

1. **Clone repositori**
   ```bash
   git clone https://github.com/riskii111/Spirutwin-App.git
   cd Spirutwin-App
   ```

2. **Install dependensi PHP**
   ```bash
   composer install --no-dev --optimize-autoloader
   ```

3. **Siapkan file `.env`**
   ```bash
   cp .env.example .env
   ```
   Sesuaikan isi `.env` pada server:
   - `APP_ENV=production`
   - `APP_DEBUG=false`
   - `APP_URL=https://domain-anda.com`
   - `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` sesuai database hosting
   - `TELEGRAM_BOT_TOKEN=<token dari @BotFather>` *(opsional: `TELEGRAM_CHAT_ID` untuk fallback admin; **jangan pernah commit `.env` ke Git**)*

4. **Generate application key**
   ```bash
   php artisan key:generate
   ```

5. **Migrasi & seed database awal**
   ```bash
   php artisan migrate --seed
   ```

6. **Daftarkan Webhook & Menu Bot Telegram** *(domain deploy wajib menggunakan **HTTPS**)*
   ```bash
   php artisan telegram:set-webhook https://domain-anda.com
   php artisan telegram:set-commands
   ```

7. **Pasang Cron Job untuk pengingat alert otomatis**
   Agar pengingat ulang tiap 5 menit (`telegram:check-alerts` yang dijadwalkan setiap menit) berjalan otomatis di server, tambahkan cron job berikut:
   ```cron
   * * * * * cd /path/ke/Spirutwin-App && php artisan schedule:run >> /dev/null 2>&1
   ```

---

## Panduan Menjalankan di Lokal (XAMPP + Ngrok)

1. Nyalakan **MySQL** dari XAMPP dan buat database (misalnya `spirutwin_new`).
2. Jalankan instalasi & setup awal di folder proyek:
   ```bat
   composer install
   copy .env.example .env
   ```
   Lalu atur `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`, dan `TELEGRAM_BOT_TOKEN` di file `.env`.
3. Generate key, migrasi, dan jalankan server lokal:
   ```bat
   php artisan key:generate
   php artisan migrate --seed
   php artisan serve
   ```
4. *(Opsional untuk tes Bot Telegram di lokal)* Buka terminal baru dan jalankan:
   ```bat
   ngrok http 8000
   ```
   Lalu daftarkan URL HTTPS dari ngrok dan jalankan scheduler lokal:
   ```bat
   php artisan telegram:set-webhook https://<url-ngrok-anda>
   php artisan schedule:work
   ```

---

## Penggunaan Bot Telegram

### Mendaftar Sebagai Penerima Notifikasi
1. Buka bot Telegram SPIRUTWIN dan kirim perintah `/start`.
2. Buka aplikasi web, masuk ke menu **Data Petani**, lalu tugaskan akun Telegram tersebut ke kolam yang ingin dipantau.
3. Uji pengiriman alert otomatis melalui menu **Sensor Simulator** dengan mengirim skenario bermasalah (misalnya *Suhu Tinggi* atau *pH Rendah*).

### Daftar Perintah Bot
- `/start` — mulai & mendaftar sebagai penerima notifikasi otomatis
- `/status` — cek kondisi kolam yang ditugaskan saat ini
- `/kolam <KODE>` — lihat detail kolam tertentu (contoh: `/kolam K01`)
- `/peringatan` — lihat daftar semua peringatan yang sedang aktif
- `/berhenti` — berhenti menerima notifikasi otomatis
- `/help` — tampilkan bantuan daftar perintah

> **Catatan Penting:** 1 token bot Telegram (`TELEGRAM_BOT_TOKEN`) hanya dapat terhubung ke **1 URL webhook aktif** pada satu waktu. Setelah webhook didaftarkan ke domain server deploy, jangan timpa ulang webhook dengan URL ngrok lokal agar balasan bot tetap mengarah ke server deploy.
