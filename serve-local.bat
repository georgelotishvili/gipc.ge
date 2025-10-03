@echo off
setlocal

rem Root and public directories
set ROOT=%~dp0
set PUBLIC_DIR=%ROOT%public

rem Optional: pass port as first argument (default 8003)
set PORT=%1
if "%PORT%"=="" set PORT=8003

rem Minimal environment for local run (works without .env)
set APP_ENV=local
set APP_DEBUG=1
set DB_CONNECTION=sqlite
set DB_DATABASE=%ROOT%database\database.sqlite
set SESSION_DRIVER=file
set CACHE_STORE=file

rem Ensure sqlite database file exists
if not exist "%DB_DATABASE%" (
  type nul > "%DB_DATABASE%"
)

rem Run pending migrations quietly (idempotent)
php "%ROOT%artisan" migrate --graceful --ansi --force >nul 2>&1

rem Open the site in default browser
start "" http://127.0.0.1:%PORT%

rem Start PHP built-in server
php -S 127.0.0.1:%PORT% -t "%PUBLIC_DIR%"

endlocal

