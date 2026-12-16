@echo off
title NUSA TV Indonesia — YouTube Live RTMP Auto Playout Encoder
cd /d "%~dp0"

echo ====================================================================
echo   NUSA TV INDONESIA - YOUTUBE LIVE RTMP AUTO PLAYOUT ENCODER
echo   Terhubung ke: https://nusatv.detikambon.com/api/playout
echo ====================================================================
echo.

set PLAYOUT_API_URL=https://nusatv.detikambon.com/api/playout
set PLAYOUT_API_TOKEN=nusatv-ambon-playout-2026

php playout-engine\youtube_playout.php

echo.
pause
