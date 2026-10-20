@echo off
title Morning IT - Local Server
echo ==========================================
echo       Starting Morning IT Local Server...
echo ==========================================
echo.
echo URL: http://127.0.0.1:8000
echo.
start http://127.0.0.1:8000
php -S 127.0.0.1:8000 server.php
pause
