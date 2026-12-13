@echo off
REM Beendet die lokale Website-Vorschau
docker stop pj-vorschau >nul 2>&1 && echo Vorschau beendet. || echo Es lief keine Vorschau.
ping -n 3 127.0.0.1 >nul
