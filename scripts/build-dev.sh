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
out=dist/sanro-ai-assistant-0.9.2-dev.zip
rm -f "$out"
zip -q -r "$out" sanro-ai-assistant
unzip -t "$out"
sha256sum "$out"
