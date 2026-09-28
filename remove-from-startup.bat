@echo off
title Morning IT - Remove Auto-Start
set "STARTUP_FOLDER=%APPDATA%\Microsoft\Windows\Start Menu\Programs\Startup"
set "SHORTCUT_PATH=%STARTUP_FOLDER%\MorningIT_Server.vbs"

if exist "%SHORTCUT_PATH%" (
    del /f /q "%SHORTCUT_PATH%" >nul
    echo [SUCCESS] Removed Morning IT Local Server from Windows Startup!
) else (
    echo [INFO] Startup shortcut not found.
)
echo.
pause
