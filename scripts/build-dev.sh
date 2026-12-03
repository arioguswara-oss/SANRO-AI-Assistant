#!/usr/bin/env bash
set -euo pipefail
cd "$(dirname "$0")/.."
find sanro-ai-assistant tests -name '*.php' -print0 | xargs -0 -n1 php -l
node --check sanro-ai-assistant/assets/widget.js
for test in tests/*smoke.php; do php "$test"; done
mkdir -p dist
out=dist/sanro-ai-assistant-0.5.0-dev.zip
rm -f "$out"
zip -q -r "$out" sanro-ai-assistant
unzip -t "$out"
sha256sum "$out"
