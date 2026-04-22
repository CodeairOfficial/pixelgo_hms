@echo off
echo Hotel Management System - Development Scripts
echo ============================================

if "%1"=="" goto menu

if "%1"=="up" goto docker_up
if "%1"=="down" goto docker_down
if "%1"=="build" goto docker_build
if "%1"=="logs" goto docker_logs
if "%1"=="shell" goto docker_shell
if "%1"=="test" goto run_tests
if "%1"=="migrate" goto run_migrations
if "%1"=="seed" goto run_seeders
if "%1"=="fresh" goto fresh_database
if "%1"=="analyze" goto code_analysis
if "%1"=="format" goto code_format
if "%1"=="queue" goto queue_worker
if "%1"=="schedule" goto schedule_run
if "%1"=="monitor" goto database_monitor
if "%1"=="optimize" goto optimize_database
if "%1"=="backup" goto database_backup
if "%1"=="restore" goto database_restore
if "%1"=="help" goto show_help

echo Unknown command: %1
goto menu

:menu
echo.
echo Available commands:
echo   up           - Start Docker development environment
echo   down         - Stop Docker development environment
echo   build        - Rebuild Docker containers
echo   logs         - Show Docker container logs
echo   shell        - Open shell in app container
echo   test         - Run PHPUnit tests
echo   migrate      - Run database migrations
echo   seed         - Run database seeders
echo   fresh        - Fresh database migration and seeding
echo   analyze      - Run code analysis (PHPStan, PHPCS)
echo   format       - Format code (PHP-CS-Fixer)
echo   queue        - Start queue worker
echo   schedule     - Run scheduler
echo   monitor      - Monitor database performance
echo   optimize     - Optimize database
echo   backup       - Backup database
echo   restore      - Restore database from backup
echo   help         - Show this help menu
goto end

:docker_up
echo Starting Docker development environment...
docker-compose -f docker-compose.dev.yml up -d
echo.
echo Services started:
echo   App: http://localhost:8000
echo   PHPMyAdmin: http://localhost:8080
echo   Mailhog: http://localhost:8025
echo   Adminer: http://localhost:8081
goto end

:docker_down
echo Stopping Docker development environment...
docker-compose -f docker-compose.dev.yml down
goto end

:docker_build
echo Rebuilding Docker containers...
docker-compose -f docker-compose.dev.yml build --no-cache
goto end

:docker_logs
echo Showing Docker container logs...
docker-compose -f docker-compose.dev.yml logs -f
goto end

:docker_shell
echo Opening shell in app container...
docker-compose -f docker-compose.dev.yml exec app bash
goto end

:run_tests
echo Running PHPUnit tests...
docker-compose -f docker-compose.dev.yml exec app php artisan test
goto end

:run_migrations
echo Running database migrations...
docker-compose -f docker-compose.dev.yml exec app php artisan migrate
goto end

:run_seeders
echo Running database seeders...
docker-compose -f docker-compose.dev.yml exec app php artisan db:seed
goto end

:fresh_database
echo Fresh database migration and seeding...
docker-compose -f docker-compose.dev.yml exec app php artisan migrate:fresh --seed
goto end

:code_analysis
echo Running code analysis...
docker-compose -f docker-compose.dev.yml exec app composer analyse
goto end

:code_format
echo Formatting code...
docker-compose -f docker-compose.dev.yml exec app composer format
goto end

:queue_worker
echo Starting queue worker...
docker-compose -f docker-compose.dev.yml exec app php artisan queue:work
goto end

:schedule_run
echo Running scheduler...
docker-compose -f docker-compose.dev.yml exec app php artisan schedule:run
goto end

:database_monitor
echo Monitoring database performance...
docker-compose -f docker-compose.dev.yml exec app php artisan db:monitor
goto end

:optimize_database
echo Optimizing database...
docker-compose -f docker-compose.dev.yml exec app php artisan db:optimize
goto end

:database_backup
echo Backing up database...
docker-compose -f docker-compose.dev.yml exec app php artisan db:backup
goto end

:database_restore
if "%2"=="" (
    echo Usage: develop restore backup_file.sql
    goto end
)
echo Restoring database from %2...
docker-compose -f docker-compose.dev.yml exec app php artisan db:restore %2
goto end

:show_help
call :menu
goto end

:end
echo.
echo Done.