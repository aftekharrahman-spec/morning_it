@echo off
title Morning IT - Stop Local Server
echo ==========================================
echo       Stopping Morning IT Local Server...
echo ==========================================
echo.
for /f "tokens=5" %%a in ('netstat -aon ^| findstr :8000 ^| findstr LISTENING') do (
    echo Stopping process PID: %%a...
    taskkill /F /PID %%a >nul 2>&1
)
echo.
echo [OK] Local Server stopped successfully!
echo.
pause
