#!/usr/bin/env bash
# Salin APP_URL dari .env Laravel ke AlKutub/gradle.properties (satu domain untuk web + Android).
set -euo pipefail

ROOT="$(cd "$(dirname "$0")/.." && pwd)"
ANDROID_GRADLE="${ROOT}/../AlKutub/gradle.properties"
ENV_FILE="${ROOT}/.env"

if [[ ! -f "$ENV_FILE" ]]; then
  echo "File .env tidak ditemukan: $ENV_FILE" >&2
  exit 1
fi

if [[ ! -f "$ANDROID_GRADLE" ]]; then
  echo "gradle.properties Android tidak ditemukan: $ANDROID_GRADLE" >&2
  exit 1
fi

APP_URL="$(grep -E '^APP_URL=' "$ENV_FILE" | head -1 | cut -d= -f2- | tr -d '\r' | sed 's/[[:space:]]*$//')"
if [[ -z "$APP_URL" ]]; then
  echo "APP_URL kosong di .env" >&2
  exit 1
fi

APP_URL="${APP_URL%/}"

# Emulator Android tidak bisa memakai localhost — arahkan ke 10.0.2.2
MOBILE_URL="$APP_URL"
if [[ "$APP_URL" =~ ^https?://localhost([:/]|$) ]]; then
  MOBILE_URL="${APP_URL//localhost/10.0.2.2}"
  echo "APP_URL localhost -> Android memakai: $MOBILE_URL"
fi

export ANDROID_GRADLE MOBILE_URL
python3 <<'PY'
import os, re
from pathlib import Path

path = Path(os.environ["ANDROID_GRADLE"])
url = os.environ["MOBILE_URL"]
text = path.read_text(encoding="utf-8")

def set_prop(name: str, value: str, content: str) -> str:
    line = f"{name}={value}"
    pattern = rf"^{re.escape(name)}=.*$"
    if re.search(pattern, content, flags=re.MULTILINE):
        return re.sub(pattern, line, content, count=1, flags=re.MULTILINE)
    return content.rstrip() + "\n" + line + "\n"

new_text = set_prop("alkutub.laravel.app.url", url, text)
path.write_text(new_text, encoding="utf-8")
print("alkutub.laravel.app.url ->", url)
PY

echo ""
echo "Rebuild Android (debug/release memakai URL yang sama dengan Laravel APP_URL)."
echo "Emulator lokal tanpa sync: kosongkan alkutub.laravel.app.url untuk memakai 10.0.2.2:8000."
