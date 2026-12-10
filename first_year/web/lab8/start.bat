@echo off
cd /d "%~dp0"
start "PHP 8001" php -S localhost:8001
start "PHP 8000" php -S localhost:8000
timeout /t 2 >nul
start http://localhost:8000/index.html
