#!/usr/bin/env bash
# Baca URL HTTPS dari ngrok lalu set APP_URL di .env dan php artisan config:clear.
set -euo pipefail
ROOT="$(cd "$(dirname "$0")/.." && pwd)"
cd "$ROOT"

JSON="$(curl -sS --connect-timeout 2 http://127.0.0.1:4040/api/tunnels 2>/dev/null || true)"
if [[ -z "$JSON" ]]; then
  echo "Tidak dapat menghubungi ngrok di http://127.0.0.1:4040 — jalankan: ngrok http 8000" >&2
  exit 1
fi

URL="$(printf '%s' "$JSON" | python3 -c "
import json, sys
try:
    d = json.load(sys.stdin)
except Exception:
    sys.exit(1)
for t in d.get('tunnels') or []:
    u = (t.get('public_url') or '').strip()
    if u.startswith('https://'):
        print(u.rstrip('/'))
        sys.exit(0)
sys.exit(1)
")" || true

if [[ -z "${URL:-}" ]]; then
  echo "Tidak menemukan tunnel HTTPS. Pastikan: ngrok http 8000" >&2
  exit 1
fi

export REPO_ROOT="$ROOT"
export NGROK_APP_URL="$URL"
python3 <<'PY'
import os, re
from pathlib import Path
root = Path(os.environ["REPO_ROOT"])
path = root / ".env"
url = os.environ["NGROK_APP_URL"].rstrip("/")
text = path.read_text(encoding="utf-8")
new_text, n = re.subn(r"^APP_URL=.*$", f"APP_URL={url}", text, count=1, flags=re.MULTILINE)
if n != 1:
    raise SystemExit("Baris APP_URL= tidak ditemukan di .env")
path.write_text(new_text, encoding="utf-8")
print("APP_URL ->", url)
PY

php artisan config:clear

SCRIPT_DIR="$(cd "$(dirname "$0")" && pwd)"
if [[ -x "${SCRIPT_DIR}/sync-mobile-from-laravel.sh" ]]; then
  "${SCRIPT_DIR}/sync-mobile-from-laravel.sh"
fi

echo "Selesai. Tambahkan redirect URI di Google Cloud: ${URL}/auth/google/callback"
