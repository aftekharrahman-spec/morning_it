@echo off
title Morning IT - Create Desktop Shortcuts
echo ===============================================
echo     Creating Desktop Shortcuts for Server...
echo ===============================================
echo.

powershell -ExecutionPolicy Bypass -Command "$ws = New-Object -ComObject WScript.Shell; $s = $ws.CreateShortcut([Environment]::GetFolderPath('Desktop') + '\Morning IT (Start Server).lnk'); $s.TargetPath = '%~dp0start-silent-background.vbs'; $s.WorkingDirectory = '%~dp0'; $s.IconLocation = 'shell32.dll,13'; $s.Save()"

powershell -ExecutionPolicy Bypass -Command "$ws = New-Object -ComObject WScript.Shell; $s = $ws.CreateShortcut([Environment]::GetFolderPath('Desktop') + '\Morning IT (Stop Server).lnk'); $s.TargetPath = '%~dp0stop-server.bat'; $s.WorkingDirectory = '%~dp0'; $s.IconLocation = 'shell32.dll,131'; $s.Save()"

echo.
echo [SUCCESS] Desktop Shortcuts have been created!
echo.
pause
