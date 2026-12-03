#!/usr/bin/env bash
set -euo pipefail
cd "$(dirname "$0")/.."
find sanro-ai-assistant tests -name '*.php' -print0 | xargs -0 -n1 php -l
node --check sanro-ai-assistant/assets/widget.js
node --check sanro-ai-assistant/assets/admin-preview.js
node --check tests/admin-preview-smoke.cjs
node tests/admin-preview-smoke.cjs
node --check tests/widget-faq-smoke.cjs
node tests/widget-faq-smoke.cjs
for test in tests/*smoke.php; do php "$test"; done
mkdir -p dist
version=$(sed -n "s/^define('SANRO_AI_VERSION', '\([^']*\)');/\1/p" sanro-ai-assistant/sanro-ai-assistant.php)
[[ "$version" =~ ^[0-9]+\.[0-9]+\.[0-9]+-dev$ ]]
out="dist/sanro-ai-assistant-${version}-qa.zip"
rm -f "$out"
if command -v zip >/dev/null 2>&1; then
  zip -q -r "$out" sanro-ai-assistant
elif command -v python3 >/dev/null 2>&1; then
  python3 - "$out" <<'PY'
from pathlib import Path
from zipfile import ZIP_DEFLATED, ZipFile
import sys

root = Path("sanro-ai-assistant")
with ZipFile(sys.argv[1], "w", ZIP_DEFLATED, compresslevel=9) as archive:
    for path in sorted(root.rglob("*")):
        if path.is_file():
            archive.write(path, path.as_posix())
PY
else
  echo "Neither zip nor python3 is available to build the plugin archive." >&2
  exit 1
fi
python3 - "$out" <<'PY'
from zipfile import ZipFile
import sys

with ZipFile(sys.argv[1]) as archive:
    bad = archive.testzip()
    if bad:
        raise SystemExit(f"ZIP integrity failed at {bad}")
PY
sha256sum "$out"
