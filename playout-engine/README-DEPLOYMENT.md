# Panduan Deployment & Auto Playout 24 Jam — NUSA TV Indonesia (Media Digital Detik Ambon)

## Arsitektur Sistem

```
[Dashboard Laravel + Filament (tv.detikambon.com @ Rumahweb Cloud)]
      │  API JSON (/api/playout/status, /rundown, /heartbeat, /log)
      ▼
[VPS Auto Playout Ubuntu 24.04 (FFmpeg SRT Listener UDP :10000)]
      │  SRT Terenkripsi (Caller -> Listener, tanpa buka port router studio)
      ▼
[Komputer vMix Windows di Studio Ambon (SRT Caller Input)]
      │  Output Streaming Existing (tidak perlu diubah)
      ▼
[Nginx RTMP Server Existing -> https://live.detikambon.com/]
```

## 1. Menjalankan Aplikasi Website & Dashboard Secara Lokal

1. Pastikan `.env` aktif (`APP_TIMEZONE=Asia/Jayapura`).
2. Jalankan migrasi & seeder:
   ```bash
   php artisan migrate --seed
   ```
3. Build aset frontend:
   ```bash
   npm run build
   ```
4. Jalankan server lokal:
   ```bash
   php artisan serve
   ```
5. Akses:
   - Portal TV Publik: `http://127.0.0.1:8000`
   - Dashboard Admin & Control Room: `http://127.0.0.1:8000/admin`
   - Akun Admin Default:
     - Email: `admin@detikambon.com` | Password: `nusatv2026`
     - Operator MCR: `playout@detikambon.com` | Password: `playout2026`

## 2. Deployment Dashboard ke Rumahweb Cloud (`tv.detikambon.com`)

1. Unggah proyek Laravel ke hosting Rumahweb Cloud dan arahkan document root subdomain `tv.detikambon.com` ke folder `public/`.
2. Ubah konfigurasi `.env` untuk database MySQL Rumahweb:
   ```env
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://tv.detikambon.com
   APP_TIMEZONE=Asia/Jayapura
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_DATABASE=nama_db_tv
   DB_USERNAME=user_db_tv
   DB_PASSWORD=password_db_tv
   PLAYOUT_API_TOKEN=ganti-dengan-token-rahasia-kuat
   ```
3. Jalankan `php artisan migrate --force --seed`, `php artisan storage:link`, dan `php artisan optimize`.

## 3. Instalasi VPS Auto Playout (Ubuntu Server 24.04 LTS — 4 vCPU, 8 GB RAM, 100 GB NVMe)

```bash
ssh root@IP_VPS_ANDA
bash install-vps.sh
cp playout_worker.py /opt/detik-ambon-playout/
cp nusa-tv-playout.service /etc/systemd/system/
# Edit PLAYOUT_API_TOKEN dan NUSA_TV_API_URL pada file service
sudo systemctl daemon-reload
sudo systemctl enable --now nusa-tv-playout
sudo journalctl -u nusa-tv-playout -f
```

## 4. Pengaturan vMix Windows Studio (SRT Caller)

1. Buka vMix -> **Add Input** -> **Stream / SRT**.
2. Pilih tipe **SRT (Caller)**.
3. **Hostname**: isi IP Publik VPS Auto Playout.
4. **Port**: `10000`.
5. **Latency**: `250` ms (rentang awal 200–500 ms).
6. **Passphrase**: samakan dengan pengaturan di menu **Admin → Pengaturan Stasiun & Live** (`NusaTVAmbonSRT2026` atau ganti dengan passphrase khusus Anda).
7. **Jangan mengubah Output Streaming vMix yang sudah terhubung ke Nginx RTMP.** Cukup arahkan input SRT tersebut ke Program Output saat Auto Playout berjalan, dan beralih ke kamera studio saat **Emergency Live**.
