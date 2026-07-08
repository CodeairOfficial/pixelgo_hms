@echo off
setlocal EnableDelayedExpansion

REM ============================================================================
REM  PixelGo HMS — one-click development launcher (Windows)
REM ============================================================================
REM  No arguments  -> "install + run" path (the one-click default):
REM                     1. verify Docker Desktop is installed and running
REM                     2. ensure core/.env exists
REM                     3. build + start the stack
REM                     4. open the browser to http://localhost:8000
REM  With an argument  -> dispatch to that subcommand (up/down/build/logs/etc.)
REM ============================================================================

set "COMPOSE_FILE=docker-compose.dev.yml"
set "APP_URL=http://localhost:8000"

REM Decide whether to use `docker compose` (v2 plugin) or `docker-compose` (v1).
set "DC=docker compose"
docker compose version >nul 2>&1
if errorlevel 1 (
    set "DC=docker-compose"
    docker-compose version >nul 2>&1
    if errorlevel 1 (
        echo [ERROR] Neither "docker compose" nor "docker-compose" is available.
        echo         Install Docker Desktop from https://www.docker.com/products/docker-desktop/
        echo         and re-run this script.
        pause
        exit /b 1
    )
)

if "%~1"=="" goto one_click
if /I "%~1"=="up"       goto cmd_up
if /I "%~1"=="down"     goto cmd_down
if /I "%~1"=="build"    goto cmd_build
if /I "%~1"=="rebuild"  goto cmd_rebuild
if /I "%~1"=="logs"     goto cmd_logs
if /I "%~1"=="shell"    goto cmd_shell
if /I "%~1"=="restart"  goto cmd_restart
if /I "%~1"=="status"   goto cmd_status
if /I "%~1"=="migrate"  goto cmd_migrate
if /I "%~1"=="seed"     goto cmd_seed
if /I "%~1"=="fresh"    goto cmd_fresh
if /I "%~1"=="test"     goto cmd_test
if /I "%~1"=="queue"    goto cmd_queue
if /I "%~1"=="schedule" goto cmd_schedule
if /I "%~1"=="clear"    goto cmd_clear
if /I "%~1"=="key"      goto cmd_key
if /I "%~1"=="reset"    goto cmd_reset
if /I "%~1"=="help"     goto show_help
if /I "%~1"=="/?"       goto show_help
if /I "%~1"=="-h"       goto show_help
if /I "%~1"=="--help"   goto show_help

echo [ERROR] Unknown command: %~1
echo.
goto show_help

REM ============================================================================
:one_click
echo.
echo ============================================================
echo   PixelGo HMS - Development Stack
echo ============================================================
echo.

REM -- Step 1: Docker installed? ------------------------------------------------
where docker >nul 2>&1
if errorlevel 1 (
    echo [ERROR] Docker is not installed or not on PATH.
    echo         Install Docker Desktop from:
    echo         https://www.docker.com/products/docker-desktop/
    echo.
    pause
    exit /b 1
)

REM -- Step 2: Docker daemon running? ------------------------------------------
docker info >nul 2>&1
if errorlevel 1 (
    echo [ERROR] Docker Desktop is installed but not running.
    echo         Start Docker Desktop and re-run this script.
    echo.
    pause
    exit /b 1
)
echo [OK] Docker detected and running.

REM -- Step 3: Ensure core\.env exists -----------------------------------------
if not exist "core\.env" (
    if exist "core\.env.example" (
        copy /Y "core\.env.example" "core\.env" >nul
        echo [OK] Created core\.env from .env.example
    ) else (
        echo [WARN] core\.env.example missing - the container will copy a minimal one at boot.
    )
) else (
    echo [OK] core\.env already exists.
)

REM -- Step 4: Sanity-check the seed dump exists -------------------------------
if not exist "u707957660_hms_merged.sql" (
    echo [WARN] u707957660_hms_merged.sql not found at the repo root.
    echo        First-run database seed will be skipped; Laravel migrations
    echo        will create an empty schema instead.
)

REM -- Step 5: Build and start the stack ---------------------------------------
echo.
echo [.] Building images and starting containers (first run takes 5-10 min)...
%DC% -f %COMPOSE_FILE% up -d --build
if errorlevel 1 (
    echo.
    echo [ERROR] Docker Compose failed. See output above.
    pause
    exit /b 1
)

REM -- Step 6: Wait for the app port to answer ---------------------------------
echo.
echo [.] Waiting for the app to come up at %APP_URL% ...
set /a tries=0
:wait_loop
set /a tries+=1
powershell -NoProfile -Command "try { $r = Invoke-WebRequest -Uri '%APP_URL%' -UseBasicParsing -TimeoutSec 2; exit 0 } catch { exit 1 }" >nul 2>&1
if not errorlevel 1 goto wait_done
if %tries% GEQ 90 (
    echo [WARN] Timed out after ~3 min waiting for %APP_URL% .
    echo        Check logs with:  develop.bat logs
    goto print_urls
)
timeout /t 2 /nobreak >nul
goto wait_loop

:wait_done
echo [OK] App is responding.

:print_urls
echo.
echo ============================================================
echo   Stack is up. Service URLs:
echo ============================================================
echo   App         %APP_URL%
echo   PhpMyAdmin  http://localhost:8080      (server: mysql, user: hotel_user, pass: hotel_password)
echo   Adminer     http://localhost:8081
echo   Mailhog     http://localhost:8025
echo.
echo   develop.bat logs     - tail container logs
echo   develop.bat down     - stop everything
echo   develop.bat help     - all commands
echo ============================================================
echo.

REM -- Step 7: Open the browser ------------------------------------------------
start "" "%APP_URL%"
goto end

REM ============================================================================
:cmd_up
%DC% -f %COMPOSE_FILE% up -d
goto end

:cmd_down
%DC% -f %COMPOSE_FILE% down
goto end

:cmd_build
%DC% -f %COMPOSE_FILE% build
goto end

:cmd_rebuild
%DC% -f %COMPOSE_FILE% build --no-cache
goto end

:cmd_logs
%DC% -f %COMPOSE_FILE% logs -f
goto end

:cmd_shell
%DC% -f %COMPOSE_FILE% exec app bash
goto end

:cmd_restart
%DC% -f %COMPOSE_FILE% restart
goto end

:cmd_status
%DC% -f %COMPOSE_FILE% ps
goto end

:cmd_migrate
%DC% -f %COMPOSE_FILE% exec app php artisan migrate
goto end

:cmd_seed
%DC% -f %COMPOSE_FILE% exec app php artisan db:seed
goto end

:cmd_fresh
%DC% -f %COMPOSE_FILE% exec app php artisan migrate:fresh --seed
goto end

:cmd_test
%DC% -f %COMPOSE_FILE% exec app php artisan test
goto end

:cmd_queue
%DC% -f %COMPOSE_FILE% exec app php artisan queue:work
goto end

:cmd_schedule
%DC% -f %COMPOSE_FILE% exec app php artisan schedule:run
goto end

:cmd_clear
%DC% -f %COMPOSE_FILE% exec app php artisan optimize:clear
goto end

:cmd_key
%DC% -f %COMPOSE_FILE% exec app php artisan key:generate
goto end

:cmd_reset
echo [WARN] This will delete the MySQL data volume (all DB data lost).
choice /C YN /M "Continue"
if errorlevel 2 goto end
%DC% -f %COMPOSE_FILE% down -v
echo [OK] Volumes removed. Run "develop.bat" to start fresh.
goto end

:show_help
echo.
echo PixelGo HMS - Development helper
echo.
echo USAGE:
echo   develop.bat                   - one-click install/start (default)
echo   develop.bat ^<command^>          - run a specific command
echo.
echo CONTAINER COMMANDS:
echo   up         start stack (no rebuild)
echo   down       stop stack
echo   build      build images
echo   rebuild    rebuild images with --no-cache
echo   restart    restart all containers
echo   logs       tail container logs
echo   shell      open bash in the app container
echo   status     show container status
echo   reset      stop stack + delete MySQL/Redis volumes (destructive)
echo.
echo APP COMMANDS (run via artisan in the app container):
echo   migrate    php artisan migrate
echo   seed       php artisan db:seed
echo   fresh      php artisan migrate:fresh --seed
echo   test       php artisan test
echo   queue      php artisan queue:work
echo   schedule   php artisan schedule:run
echo   clear      php artisan optimize:clear
echo   key        php artisan key:generate
echo.
goto end

:end
endlocal
