#!/usr/bin/env bash
set -euo pipefail
CONTAINER=${1:-appweb}
docker rm -f "$CONTAINER" 2>/dev/null || true
echo "Cleaned $CONTAINER"
