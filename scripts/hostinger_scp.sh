#!/usr/bin/env bash
set -e

HOST="147.93.100.120"
PORT="65002"
USER="u707957660"
PASSWORD="${HOSTINGER_SSH_PASS:-DummyPW@123}"

SCP_OPTS=(
  -P "$PORT"
  -o StrictHostKeyChecking=no
  -o UserKnownHostsFile=/dev/null
  -o LogLevel=ERROR
)

if [ $# -lt 2 ]; then
  echo "Usage: $0 <source> <destination>"
  echo "Examples:"
  echo "  Upload:   $0 ./localfile.zip u707957660@147.93.100.120:domains/example.com/public_html/"
  echo "  Download: $0 u707957660@147.93.100.120:domains/example.com/public_html/file.zip ./localfile.zip"
  exit 1
fi

SSHPASS="$PASSWORD" sshpass -e scp "${SCP_OPTS[@]}" "$@"
