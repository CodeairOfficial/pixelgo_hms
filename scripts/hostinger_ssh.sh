#!/usr/bin/env bash
set -e

HOST="147.93.100.120"
PORT="65002"
USER="u707957660"
PASSWORD="${HOSTINGER_SSH_PASS:-DummyPW@123}"

SSH_OPTS=(
  -p "$PORT"
  -o StrictHostKeyChecking=no
  -o UserKnownHostsFile=/dev/null
  -o LogLevel=ERROR
  -o ConnectTimeout=15
)

if [ $# -eq 0 ]; then
  # Default action: run whoami, pwd, and uname if no command is passed
  echo "Connecting to $USER@$HOST:$PORT..."
  SSHPASS="$PASSWORD" sshpass -e ssh "${SSH_OPTS[@]}" "$USER@$HOST"
else
  SSHPASS="$PASSWORD" sshpass -e ssh "${SSH_OPTS[@]}" "$USER@$HOST" "$@"
fi
