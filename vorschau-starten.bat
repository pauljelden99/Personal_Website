@echo off
REM Startet die lokale Website-Vorschau unter http://localhost:8081
REM Voraussetzung: Docker Desktop laeuft.
cd /d "%~dp0"

docker info >nul 2>&1
if errorlevel 1 (
  echo Docker laeuft nicht. Bitte zuerst Docker Desktop starten und dann erneut versuchen.
  pause
  exit /b 1
)

REM Eine evtl. noch laufende alte Vorschau beenden
docker stop pj-vorschau >nul 2>&1

docker run -d --rm --name pj-vorschau -p 8081:8081 -v "%~dp0wp-local:/app" -v "%~dp0theme\pj-laufcoaching:/app/wp-content/themes/pj-laufcoaching" -w /app php:8.2-cli php -S 0.0.0.0:8081 router.php
if errorlevel 1 (
  echo Start fehlgeschlagen - siehe Meldung oben.
  pause
  exit /b 1
)

echo.
echo Vorschau laeuft: http://localhost:8081
echo Zum Beenden: vorschau-beenden.bat doppelklicken.
ping -n 4 127.0.0.1 >nul
start http://localhost:8081
