#!/bin/bash

# Hotel Management System - Development Scripts
# ============================================

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

# Function to print colored messages
print_message() {
    echo -e "${BLUE}[Hotel Dev]${NC} $1"
}

print_success() {
    echo -e "${GREEN}[Hotel Dev]${NC} $1"
}

print_error() {
    echo -e "${RED}[Hotel Dev]${NC} $1"
}

print_warning() {
    echo -e "${YELLOW}[Hotel Dev]${NC} $1"
}

# Function to check if Docker is running
check_docker() {
    if ! docker info > /dev/null 2>&1; then
        print_error "Docker is not running. Please start Docker and try again."
        exit 1
    fi
}

# Function to check if containers are running
check_containers() {
    if [ -z "$(docker-compose -f docker-compose.dev.yml ps -q)" ]; then
        print_warning "Containers are not running. Starting them first..."
        docker_up
    fi
}

# Main menu
show_menu() {
    echo ""
    echo "========================================="
    echo "  Hotel Management System - Dev Tools"
    echo "========================================="
    echo ""
    echo "Available commands:"
    echo ""
    echo "  Docker Commands:"
    echo "    up           - Start Docker development environment"
    echo "    down         - Stop Docker development environment"
    echo "    build        - Rebuild Docker containers"
    echo "    logs         - Show Docker container logs"
    echo "    shell        - Open shell in app container"
    echo "    restart      - Restart all containers"
    echo ""
    echo "  Database Commands:"
    echo "    migrate      - Run database migrations"
    echo "    seed         - Run database seeders"
    echo "    fresh        - Fresh database migration and seeding"
    echo "    monitor      - Monitor database performance"
    echo "    optimize     - Optimize database"
    echo "    backup       - Backup database"
    echo "    restore      - Restore database from backup"
    echo ""
    echo "  Code Quality:"
    echo "    test         - Run PHPUnit tests"
    echo "    analyze      - Run code analysis (PHPStan, PHPCS)"
    echo "    format       - Format code (PHP-CS-Fixer)"
    echo "    lint         - Lint code"
    echo ""
    echo "  Application:"
    echo "    queue        - Start queue worker"
    echo "    schedule     - Run scheduler"
    echo "    clear        - Clear application cache"
    echo "    key          - Generate application key"
    echo ""
    echo "  Monitoring:"
    echo "    status       - Show container status"
    echo "    health       - Check system health"
    echo "    metrics      - Show performance metrics"
    echo ""
    echo "  Utilities:"
    echo "    help         - Show this help menu"
    echo "    version      - Show version information"
    echo ""
}

# Docker commands
docker_up() {
    check_docker
    print_message "Starting Docker development environment..."
    docker-compose -f docker-compose.dev.yml up -d
    
    print_success "Services started:"
    echo "  App: http://localhost:8000"
    echo "  PHPMyAdmin: http://localhost:8080"
    echo "  Mailhog: http://localhost:8025"
    echo "  Adminer: http://localhost:8081"
}

docker_down() {
    check_docker
    print_message "Stopping Docker development environment..."
    docker-compose -f docker-compose.dev.yml down
}

docker_build() {
    check_docker
    print_message "Rebuilding Docker containers..."
    docker-compose -f docker-compose.dev.yml build --no-cache
}

docker_logs() {
    check_docker
    print_message "Showing Docker container logs..."
    docker-compose -f docker-compose.dev.yml logs -f
}

docker_shell() {
    check_docker
    check_containers
    print_message "Opening shell in app container..."
    docker-compose -f docker-compose.dev.yml exec app bash
}

docker_restart() {
    check_docker
    print_message "Restarting all containers..."
    docker-compose -f docker-compose.dev.yml restart
}

# Database commands
run_migrations() {
    check_docker
    check_containers
    print_message "Running database migrations..."
    docker-compose -f docker-compose.dev.yml exec app php artisan migrate
}

run_seeders() {
    check_docker
    check_containers
    print_message "Running database seeders..."
    docker-compose -f docker-compose.dev.yml exec app php artisan db:seed
}

fresh_database() {
    check_docker
    check_containers
    print_message "Fresh database migration and seeding..."
    docker-compose -f docker-compose.dev.yml exec app php artisan migrate:fresh --seed
}

database_monitor() {
    check_docker
    check_containers
    print_message "Monitoring database performance..."
    docker-compose -f docker-compose.dev.yml exec app php artisan db:monitor
}

database_optimize() {
    check_docker
    check_containers
    print_message "Optimizing database..."
    docker-compose -f docker-compose.dev.yml exec app php artisan db:optimize
}

database_backup() {
    check_docker
    check_containers
    print_message "Backing up database..."
    docker-compose -f docker-compose.dev.yml exec app php artisan db:backup
}

database_restore() {
    check_docker
    check_containers
    if [ -z "$1" ]; then
        print_error "Usage: ./develop.sh restore <backup_file.sql>"
        exit 1
    fi
    print_message "Restoring database from $1..."
    docker-compose -f docker-compose.dev.yml exec app php artisan db:restore "$1"
}

# Code quality commands
run_tests() {
    check_docker
    check_containers
    print_message "Running PHPUnit tests..."
    docker-compose -f docker-compose.dev.yml exec app php artisan test
}

code_analyze() {
    check_docker
    check_containers
    print_message "Running code analysis..."
    docker-compose -f docker-compose.dev.yml exec app composer analyse
}

code_format() {
    check_docker
    check_containers
    print_message "Formatting code..."
    docker-compose -f docker-compose.dev.yml exec app composer format
}

code_lint() {
    check_docker
    check_containers
    print_message "Linting code..."
    docker-compose -f docker-compose.dev.yml exec app composer lint
}

# Application commands
queue_worker() {
    check_docker
    check_containers
    print_message "Starting queue worker..."
    docker-compose -f docker-compose.dev.yml exec app php artisan queue:work
}

schedule_run() {
    check_docker
    check_containers
    print_message "Running scheduler..."
    docker-compose -f docker-compose.dev.yml exec app php artisan schedule:run
}

clear_cache() {
    check_docker
    check_containers
    print_message "Clearing application cache..."
    docker-compose -f docker-compose.dev.yml exec app php artisan optimize:clear
}

generate_key() {
    check_docker
    check_containers
    print_message "Generating application key..."
    docker-compose -f docker-compose.dev.yml exec app php artisan key:generate
}

# Monitoring commands
show_status() {
    check_docker
    print_message "Showing container status..."
    docker-compose -f docker-compose.dev.yml ps
}

check_health() {
    check_docker
    check_containers
    print_message "Checking system health..."
    docker-compose -f docker-compose.dev.yml exec app php artisan system:health
}

show_metrics() {
    check_docker
    check_containers
    print_message "Showing performance metrics..."
    docker-compose -f docker-compose.dev.yml exec app php artisan metrics:show
}

# Utility commands
show_version() {
    print_message "Hotel Management System Development Tools"
    echo "Version: 1.0.0"
    echo "Environment: Development"
    echo "PHP Version: 8.2"
    echo "Laravel Version: 10.x"
    echo "Database: MySQL 8.0"
    echo "Cache: Redis 7"
}

# Main script logic
if [ $# -eq 0 ]; then
    show_menu
    exit 0
fi

case $1 in
    up)
        docker_up
        ;;
    down)
        docker_down
        ;;
    build)
        docker_build
        ;;
    logs)
        docker_logs
        ;;
    shell)
        docker_shell
        ;;
    restart)
        docker_restart
        ;;
    migrate)
        run_migrations
        ;;
    seed)
        run_seeders
        ;;
    fresh)
        fresh_database
        ;;
    monitor)
        database_monitor
        ;;
    optimize)
        database_optimize
        ;;
    backup)
        database_backup
        ;;
    restore)
        database_restore "$2"
        ;;
    test)
        run_tests
        ;;
    analyze)
        code_analyze
        ;;
    format)
        code_format
        ;;
    lint)
        code_lint
        ;;
    queue)
        queue_worker
        ;;
    schedule)
        schedule_run
        ;;
    clear)
        clear_cache
        ;;
    key)
        generate_key
        ;;
    status)
        show_status
        ;;
    health)
        check_health
        ;;
    metrics)
        show_metrics
        ;;
    version)
        show_version
        ;;
    help)
        show_menu
        ;;
    *)
        print_error "Unknown command: $1"
        echo ""
        show_menu
        exit 1
        ;;
esac

print_success "Command completed successfully!"