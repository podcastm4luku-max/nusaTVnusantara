#!/usr/bin/env bash
# ==============================================================================
# NUSA TV Indonesia – Media Digital Detik Ambon
# Installer VPS Auto Playout Engine (Ubuntu Server 24.04 LTS)
# Arsitektur: VPS SRT Listener (:10000) -> vMix Windows (SRT Caller) -> Nginx RTMP
# ==============================================================================
set -euo pipefail

echo "=== [1/6] Update paket Ubuntu 24.04 ==="
sudo apt update && sudo apt upgrade -y

echo "=== [2/6] Instalasi FFmpeg, Python3, Chrony, dan utilitas ==="
sudo apt install -y \
  ffmpeg \
  python3 \
  python3-requests \
  curl \
  wget \
  git \
  unzip \
  htop \
  ufw \
  chrony

echo "=== [3/6] Atur Zona Waktu Indonesia Timur (WIT / Asia/Jayapura) ==="
sudo timedatectl set-timezone Asia/Jayapura
timedatectl

echo "=== [4/6] Konfigurasi Firewall UFW (OpenSSH + UDP 10000 SRT) ==="
sudo ufw allow OpenSSH
sudo ufw allow 10000/udp
sudo ufw --force enable
sudo ufw status

echo "=== [5/6] Buat Direktori Auto Playout ==="
sudo mkdir -p /opt/detik-ambon-playout/media
sudo mkdir -p /opt/detik-ambon-playout/logs
sudo mkdir -p /opt/detik-ambon-playout/playlist
sudo chown -R "$USER":"$USER" /opt/detik-ambon-playout

echo "=== [6/6] Verifikasi FFmpeg & Dukungan Protokol SRT ==="
ffmpeg -version | head -n 3
if ffmpeg -protocols 2>/dev/null | grep -q srt; then
  echo "[OK] Dukungan SRT pada FFmpeg aktif!"
else
  echo "[PERINGATAN] Protokol SRT tidak ditemukan pada FFmpeg. Pastikan libsrt terinstal."
  exit 1
fi

echo ""
echo "Instalasi dasar VPS selesai!"
echo "Langkah berikutnya:"
echo "1. Salin playout_worker.py ke /opt/detik-ambon-playout/"
echo "2. Unggah video siaran ke /opt/detik-ambon-playout/media/"
echo "3. Salin nusa-tv-playout.service ke /etc/systemd/system/ dan aktifkan dengan:"
echo "   sudo systemctl daemon-reload && sudo systemctl enable --now nusa-tv-playout"
