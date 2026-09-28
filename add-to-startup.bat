@echo off
title Morning IT - Add Auto-Start on Windows Boot
echo ========================================================
echo   Adding Morning IT Local Server to Windows Startup...
echo ========================================================
echo.

set "SCRIPT_PATH=%~dp0start-silent-background.vbs"
set "STARTUP_FOLDER=%APPDATA%\Microsoft\Windows\Start Menu\Programs\Startup"
set "SHORTCUT_PATH=%STARTUP_FOLDER%\MorningIT_Server.vbs"

copy /y "%SCRIPT_PATH%" "%SHORTCUT_PATH%" >nul

if exist "%SHORTCUT_PATH%" (
    echo [SUCCESS] Morning IT Local Server added to Windows Startup!
    echo Computer restart holeo Local Server automatic background-e run thakbe.
) else (
    echo [ERROR] Failed to add to startup folder.
)

echo.
pause
