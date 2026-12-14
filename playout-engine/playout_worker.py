#!/usr/bin/env python3
"""
NUSA TV Indonesia – Media Digital Detik Ambon
24/7 Auto Playout Worker (Ubuntu 24.04 + FFmpeg SRT Listener -> vMix Windows Caller)

Cara kerja:
1. Mengambil status & rundown 24 jam WIT dari Dashboard Laravel (tv.detikambon.com/api/playout/*).
2. Memutar file video berurutan secara otomatis sesuai rundown/playlist (Auto Play & Auto Next).
3. Mengirim stream MPEG-TS melalui SRT Listener terenkripsi (UDP 10000) ke komputer vMix Windows.
4. Mengirim heartbeat dan log pergantian acara kembali ke Dashboard Control Room.
"""

import os
import subprocess
import time
import urllib.parse
import requests
from datetime import datetime, timezone, timedelta

WIT = timezone(timedelta(hours=9))

API_BASE_URL = os.getenv("NUSA_TV_API_URL", "https://tv.detikambon.com/api/playout").rstrip("/")
API_TOKEN = os.getenv("PLAYOUT_API_TOKEN", "nusatv-ambon-playout-2026")
MEDIA_DIR = os.getenv("PLAYOUT_MEDIA_DIR", "/opt/detik-ambon-playout/media")
FALLBACK_VIDEO = os.getenv("PLAYOUT_FALLBACK_VIDEO", f"{MEDIA_DIR}/filler.mp4")

HEADERS = {"X-Playout-Token": API_TOKEN, "Accept": "application/json"}


def log_local(msg: str) -> None:
    now = datetime.now(WIT).strftime("%Y-%m-%d %H:%M:%S WIT")
    print(f"[{now}] {msg}", flush=True)


def api_get(path: str):
    try:
        resp = requests.get(f"{API_BASE_URL}/{path.lstrip('/')}", headers=HEADERS, timeout=10)
        resp.raise_for_status()
        return resp.json()
    except Exception as exc:
        log_local(f"Gagal GET /{path}: {exc}")
        return None


def api_post(path: str, payload: dict):
    try:
        resp = requests.post(f"{API_BASE_URL}/{path.lstrip('/')}", headers=HEADERS, json=payload, timeout=10)
        resp.raise_for_status()
        return resp.json()
    except Exception as exc:
        log_local(f"Gagal POST /{path}: {exc}")
        return None


def build_srt_url(srt_cfg: dict) -> str:
    host = srt_cfg.get("host", "0.0.0.0")
    port = srt_cfg.get("port", 10000)
    latency_us = int(srt_cfg.get("latency_ms", 250)) * 1000
    passphrase = srt_cfg.get("passphrase", "")

    params = {
        "mode": "listener",
        "latency": str(latency_us),
        "transtype": "live",
    }
    if passphrase:
        params["passphrase"] = passphrase
        params["pbkeylen"] = "16"

    return f"srt://{host}:{port}?{urllib.parse.urlencode(params)}"


def stream_video_to_srt(video_path: str, srt_url: str, bitrate_kbps: int = 4000) -> int:
    if not os.path.isfile(video_path):
        log_local(f"File tidak ditemukan: {video_path} — menggunakan fallback {FALLBACK_VIDEO}")
        video_path = FALLBACK_VIDEO

    if not os.path.isfile(video_path):
        log_local("File fallback tidak tersedia. Menunggu 15 detik...")
        time.sleep(15)
        return 1

    cmd = [
        "ffmpeg",
        "-re",
        "-i", video_path,
        "-c:v", "libx264",
        "-preset", "veryfast",
        "-tune", "zerolatency",
        "-b:v", f"{bitrate_kbps}k",
        "-maxrate", f"{bitrate_kbps}k",
        "-bufsize", f"{bitrate_kbps * 2}k",
        "-pix_fmt", "yuv420p",
        "-g", "50",
        "-c:a", "aac",
        "-b:a", "128k",
        "-ar", "48000",
        "-f", "mpegts",
        srt_url,
    ]
    log_local(f"Mulai menyiarkan: {os.path.basename(video_path)} ({bitrate_kbps} kbps)")
    proc = subprocess.run(cmd)
    return proc.returncode


def main():
    log_local("NUSA TV Indonesia – Auto Playout Worker dimulai.")
    while True:
        status = api_get("status")
        if not status or not status.get("ok"):
            log_local("Dashboard tidak terjangkau. Mencoba lagi dalam 10 detik...")
            time.sleep(10)
            continue

        if status.get("playout_status") != "PLAY":
            log_local(f"Status Playout: {status.get('playout_status')}. Standby 10 detik...")
            api_post("heartbeat", {"metrics_summary": "VPS Playout Worker standby (PAUSED dari Control Room)"})
            time.sleep(10)
            continue

        if status.get("emergency_live"):
            log_local("EMERGENCY LIVE STUDIO aktif — Auto Playout menahan antrean 10 detik...")
            api_post("heartbeat", {"metrics_summary": "Emergency Live Studio aktif di vMix"})
            time.sleep(10)
            continue

        rundown = api_get("rundown")
        items = (rundown or {}).get("items", [])
        srt_url = build_srt_url(status.get("srt", {}))

        if not items:
            log_local("Playlist kosong — menjalankan video fallback.")
            stream_video_to_srt(FALLBACK_VIDEO, srt_url)
            continue

        for item in items:
            # Cek ulang status sebelum memulai item berikutnya
            check = api_get("status")
            if check and (check.get("playout_status") != "PLAY" or check.get("emergency_live")):
                break

            title = item.get("title", "Program NUSA TV")
            vps_path = item.get("vps_path") or FALLBACK_VIDEO
            bitrate = int(item.get("bitrate_kbps") or 4000)

            api_post("heartbeat", {
                "current_item_id": item.get("id"),
                "program_name": title,
                "metrics_summary": f"Menyiarkan {title} melalui SRT Listener ({bitrate} kbps)",
            })
            api_post("log", {
                "event_type": "auto_next",
                "program_name": title,
                "mode": status.get("playout_mode", "AUTO"),
                "status": "PLAYING",
                "operator_name": "VPS WORKER UBUNTU",
                "message": f"Auto Playout mulai memutar {title} ({os.path.basename(vps_path)}).",
            })

            stream_video_to_srt(vps_path, srt_url, bitrate)

        if not status.get("playout_loop", True):
            log_local("Playlist selesai dan Loop OFF. Menunggu 15 detik...")
            time.sleep(15)


if __name__ == "__main__":
    main()
