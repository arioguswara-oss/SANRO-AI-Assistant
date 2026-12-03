# Native cycle 08 — 2026-12-03
Baseline 6930ce7e27a5f47398f2454f810c684b35a4f8cb; V0.6.0-dev unchanged, no feature modifications.
## Evidence
- Direct GitHub raw download fails DNS; container download not available. Reconstructed all 20 plugin files + 5 repository tests from pinned GitHub content and prior local copies. Python SHA-1 Git blob comparison 25/25 PASS against manifest; no source substitutions.
- Local PHP 8.4.24 CLI: 18 plugin PHP + 5 test PHP syntax checks PASS (23/23). Node v22.16.0 `node --check` exact widget.js PASS.
- Executed exact original repository smoke suites: catalog-smoke.php 9/9; knowledge-grounding-smoke.php 20/20; retrieval-response-smoke.php 8/8; smoke.php 16/16; usage-smoke.php 10/10. Total 63/63 PASS, exit code 0 each; isolated fixtures/stubs, not WP runtime.
- Standard locally rebuilt plugin-only ZIP: sanro-ai-assistant-0.6.0-dev-QA.zip, 29555 bytes, SHA-256 9c8a8cad7aa278c199aa06da846bf14129ac09709fbce623e7f34b20f3cd53b1. Python zipfile CRC and extracted bytes match 20/20 source files, standard unzip -t PASS. This is a separate compressed package from Cycle 07 stored ZIP; equivalent file contents, different archive bytes. Downloadable via current conversation file, not uploaded to GitHub. Existing repository QA archive remains available.
- PHP bootstrap fixture with WP hook stubs successfully loaded all classes, registered five REST routes and rendered widget HTML. No activation-hook execution or real WordPress.
## Blockers
- WordPress/WooCommerce, WP-CLI, MySQL/MariaDB, PHP mysqli/pdo_mysql absent in local container; network download unavailable. Real install, activation, OTP mail/database, HPOS and product data acceptance BLOCKED.
- Playwright Chromium launch available, but both localhost fixture and fully intercepted synthetic origin navigation returned ERR_BLOCKED_BY_ADMINISTRATOR before test assertions. No browser PASS, no bypass attempted. Mobile UI acceptance remains BLOCKED.
- Prior CI failure remains unresolved; do not claim CI green. AgenWebsite exact metadata still unverified. Public AI OFF; license activation undecided. No LIVE deployment, provider request, Codex or Hermes.
## Exact verified file manifest
```
39db91d358e681672508fd44d0898f94fe5f4472  sanro-ai-assistant/assets/widget.css
f3a67308c9d29feb3d976fe457a562864fa85137  sanro-ai-assistant/assets/widget.js
62a0b67412632b331fa03d93c084622d0d4ffa48  sanro-ai-assistant/includes/actions.php
e03ea767215a2569fa0336aad5e851fc171f73bc  sanro-ai-assistant/includes/catalog.php
c9b9338f3dab534b9bc45d28cc3a3abcf2db279d  sanro-ai-assistant/includes/customer.php
24d8f18608d09640cdd56ec4da384cac573d9225  sanro-ai-assistant/includes/dashboard.php
7553a20eff15a9bbcf5ff075845ba2e74f6984b2  sanro-ai-assistant/includes/gemini.php
ad877b82035f77dfcbcb01d1899361dace03e97a  sanro-ai-assistant/includes/grounding.php
049e4444fcaafbeaeb8b6bd3e576a7537546320e  sanro-ai-assistant/includes/knowledge-url.php
a36e258e3dc3e43936fd830d4aa2e29991a7fd7e  sanro-ai-assistant/includes/knowledge.php
027b66911eeade43ad2e199dfb8db4ebf8ede32b  sanro-ai-assistant/includes/license.php
4e59e2f1330cfed35f6160546996d24ead06c125  sanro-ai-assistant/includes/metrics.php
33fce137ddb2a1d94bf61361e24c35ac853dede7  sanro-ai-assistant/includes/providers.php
ef34aded4e54412e983fa7ae51c2e08b9b195b53  sanro-ai-assistant/includes/response.php
a95ad54a82b4752940e8a7e6759ea5a168d9a4f7  sanro-ai-assistant/includes/retrieval.php
df252052f15c000edb39e4cca543cc54c7aae5e9  sanro-ai-assistant/includes/review.php
e689602c6d0cdb3737f770b452a7c64c995f9a08  sanro-ai-assistant/includes/settings.php
0b34a04c2029fa33931da22251b09c1b7446182d  sanro-ai-assistant/includes/usage.php
d05995ba35b175c916cd9439e0c909caeef7dde3  sanro-ai-assistant/includes/widget.php
46432ffaa84378fd46d20f575c67367d6a4372b6  sanro-ai-assistant/sanro-ai-assistant.php
bcb2db931c91d48d725f85d6fce565c30be5d7cc  tests/catalog-smoke.php
4362a589ec17cd98411efff0106844d38babeece  tests/knowledge-grounding-smoke.php
6a9221ed2a049b6505bb21ea0711a57aa63fd685  tests/retrieval-response-smoke.php
e2ddc0f8d825c6df633ee69eafd5882cb3346af8  tests/smoke.php
dbba45a2f87090a684c37ef20d2aa22649cf385d  tests/usage-smoke.php
```
## Next
Use authorized isolated WP/WC environment for install/activation, HPOS, mobile and OTP tests; resolve remaining feature gaps (real provider routing, conversations, tracking and license). Local static/smoke gate PASS; GO development, NO-GO production.
