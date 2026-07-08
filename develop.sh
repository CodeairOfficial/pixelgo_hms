#!/usr/bin/env bash
# =============================================================================
#  PixelGo HMS — one-click development launcher (Linux / macOS)
# =============================================================================
#  No arguments  -> "install + run" path (the one-click default):
#                     1. verify Docker is installed and running
#                     2. ensure core/.env exists
#                     3. build + start the stack
#                     4. open the browser to http://localhost:8000
#  With an argument  -> dispatch to that subcommand (up/down/build/logs/etc.)
# =============================================================================

set -euo pipefail

COMPOSE_FILE="docker-compose.dev.yml"
APP_URL="http://localhost:8000"

# Colors
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m'

info()  { printf "${BLUE}[info]${NC}  %s\n" "$*"; }
ok()    { printf "${GREEN}[ok]${NC}    %s\n" "$*"; }
warn()  { printf "${YELLOW}[warn]${NC}  %s\n" "$*"; }
err()   { printf "${RED}[error]${NC} %s\n" "$*" 1>&2; }

# Pick `docker compose` (v2) or fall back to `docker-compose` (v1).
DC=""
if docker compose version >/dev/null 2>&1; then
    DC="docker compose"
elif command -v docker-compose >/dev/null 2>&1; then
    DC="docker-compose"
else
    err "Neither 'docker compose' nor 'docker-compose' is available."
    err "Install Docker from https://docs.docker.com/engine/install/ and re-run."
    exit 1
fi

# Open URL with the platform-appropriate command.
open_url() {
    local url="$1"
    if   command -v xdg-open  >/dev/null 2>&1; then xdg-open  "$url" >/dev/null 2>&1 &
    elif command -v open      >/dev/null 2>&1; then open      "$url" >/dev/null 2>&1 &
    elif command -v wslview   >/dev/null 2>&1; then wslview   "$url" >/dev/null 2>&1 &
    elif command -v cmd.exe   >/dev/null 2>&1; then cmd.exe /c start "" "$url" >/dev/null 2>&1 &
    else warn "Could not detect a 'open' command; visit $url manually."
    fi
}

# =============================================================================
# One-click default action
# =============================================================================
one_click() {
    echo
    echo "============================================================"
    echo "  PixelGo HMS - Development Stack"
    echo "============================================================"
    echo

    # Step 1: Docker installed?
    if ! command -v docker >/dev/null 2>&1; then
        err "Docker is not installed or not on PATH."
        err "Install Docker from https://docs.docker.com/engine/install/ and re-run."
        exit 1
    fi

    # Step 2: Docker daemon running?
    if ! docker info >/dev/null 2>&1; then
        err "Docker is installed but the daemon is not running."
        err "Start Docker (or 'sudo systemctl start docker') and re-run."
        exit 1
    fi
    ok "Docker detected and running."

    # Step 3: core/.env
    if [ ! -f "core/.env" ]; then
        if [ -f "core/.env.example" ]; then
            cp "core/.env.example" "core/.env"
            ok "Created core/.env from .env.example"
        else
            warn "core/.env.example missing - the container will copy a minimal one at boot."
        fi
    else
        ok "core/.env already exists."
    fi

    # Step 4: seed dump
    if [ ! -f "u707957660_hms_merged.sql" ]; then
        warn "u707957660_hms_merged.sql not found at the repo root."
        warn "First-run database seed will be skipped; Laravel migrations will create an empty schema instead."
    fi

    # Step 5: build + start
    echo
    info "Building images and starting containers (first run takes 5-10 min)..."
    $DC -f "$COMPOSE_FILE" up -d --build

    # Step 6: wait for the app
    echo
    info "Waiting for the app to come up at $APP_URL ..."
    local tries=0
    while ! curl -fsS --max-time 2 "$APP_URL" >/dev/null 2>&1; do
        tries=$((tries+1))
        if [ "$tries" -ge 90 ]; then
            warn "Timed out after ~3 min waiting for $APP_URL ."
            warn "Check logs with:  ./develop.sh logs"
            break
        fi
        sleep 2
    done
    [ "$tries" -lt 90 ] && ok "App is responding."

    echo
    echo "============================================================"
    echo "  Stack is up. Service URLs:"
    echo "============================================================"
    echo "  App         $APP_URL"
    echo "  PhpMyAdmin  http://localhost:8080      (server: mysql, user: hotel_user, pass: hotel_password)"
    echo "  Adminer     http://localhost:8081"
    echo "  Mailhog     http://localhost:8025"
    echo
    echo "  ./develop.sh logs     - tail container logs"
    echo "  ./develop.sh down     - stop everything"
    echo "  ./develop.sh help     - all commands"
    echo "============================================================"
    echo

    open_url "$APP_URL"
}

# =============================================================================
# Subcommands
# =============================================================================
show_help() {
    cat <<EOF

PixelGo HMS - Development helper

USAGE:
  ./develop.sh                   - one-click install/start (default)
  ./develop.sh <command>         - run a specific command

CONTAINER COMMANDS:
  up         start stack (no rebuild)
  down       stop stack
  build      build images
  rebuild    rebuild images with --no-cache
  restart    restart all containers
  logs       tail container logs
  shell      open bash in the app container
  status     show container status
  reset      stop stack + delete MySQL/Redis volumes (destructive)

APP COMMANDS (run via artisan in the app container):
  migrate    php artisan migrate
  seed       php artisan db:seed
  fresh      php artisan migrate:fresh --seed
  test       php artisan test
  queue      php artisan queue:work
  schedule   php artisan schedule:run
  clear      php artisan optimize:clear
  key        php artisan key:generate

EOF
}

case "${1:-}" in
    "")        one_click ;;
    up)        $DC -f "$COMPOSE_FILE" up -d ;;
    down)      $DC -f "$COMPOSE_FILE" down ;;
    build)     $DC -f "$COMPOSE_FILE" build ;;
    rebuild)   $DC -f "$COMPOSE_FILE" build --no-cache ;;
    logs)      $DC -f "$COMPOSE_FILE" logs -f ;;
    shell)     $DC -f "$COMPOSE_FILE" exec app bash ;;
    restart)   $DC -f "$COMPOSE_FILE" restart ;;
    status)    $DC -f "$COMPOSE_FILE" ps ;;
    migrate)   $DC -f "$COMPOSE_FILE" exec app php artisan migrate ;;
    seed)      $DC -f "$COMPOSE_FILE" exec app php artisan db:seed ;;
    fresh)     $DC -f "$COMPOSE_FILE" exec app php artisan migrate:fresh --seed ;;
    test)      $DC -f "$COMPOSE_FILE" exec app php artisan test ;;
    queue)     $DC -f "$COMPOSE_FILE" exec app php artisan queue:work ;;
    schedule)  $DC -f "$COMPOSE_FILE" exec app php artisan schedule:run ;;
    clear)     $DC -f "$COMPOSE_FILE" exec app php artisan optimize:clear ;;
    key)       $DC -f "$COMPOSE_FILE" exec app php artisan key:generate ;;
    reset)
        warn "This will delete the MySQL data volume (all DB data lost)."
        read -r -p "Continue? [y/N] " ans
        case "$ans" in
            [yY]|[yY][eE][sS])
                $DC -f "$COMPOSE_FILE" down -v
                ok "Volumes removed. Run './develop.sh' to start fresh."
                ;;
            *)  info "Aborted." ;;
        esac
        ;;
    help|-h|--help) show_help ;;
    *)
        err "Unknown command: $1"
        show_help
        exit 1
        ;;
esac
