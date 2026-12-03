# Native cycle 10 — 2026-12-03
Baseline 41030bbedc52ba2663c7da738c01db7d575d6b1d, V0.7.0-dev -> V0.8.0-dev.
- Eight configurable shortcuts (native question submission or same-origin link; no external URL, query, fragment or arbitrary actions). FAQ buttons can be hidden. Visibility all safe pages or singular IDs; existing cart/checkout/account/editor exclusions unchanged.
- Language id/en applies to core button labels, placeholder and default refusal, not all strings or KB content; no automatic language detection. Tone presets apply to fallback only. Strict Business Context remains fixed ON, customizable refusal; no general-topic response.
- Manual review optional retention 1–90 days; default 0/manual until final policy approved. Expiry cleanup occurs only when review list is opened or saved, not cron. Full consented server transcripts and timed deletion pending.
- Verified input ZIP SHA256 from Cycle 09. Local lint 27/27 (20 plugin PHP + 7 tests), Node syntax PASS, seven isolated smoke suites 91/91 PASS (77 prior + 14 new). All seven modified/new source/test blobs matched local git hash-object. Other files retained from parent verified baseline. Local plugin-only ZIP 22 files, 36038 bytes, SHA256 0ab52de38fd48fa710023ef76c2c422c3fce0e4562c89965900bedc13d2b7528; unzip -t and extracted content equality PASS. No real WordPress, browser, HPOS, provider, metadata or OTP runtime test. CI not certified. No LIVE deployment, merge or additional paid usage. 
- Next: prioritize real runtime acceptance and remaining functional gaps (consented conversations, scheduled retention, login ownership path, cross-provider routing policy, tracking, license decisions). Do not assert release readiness.
## Source and test manifest
```
39db91d358e681672508fd44d0898f94fe5f4472 sanro-ai-assistant/assets/widget.css
46d99a614d5893e6502339e322c63a5baad6adc1 sanro-ai-assistant/assets/widget.js
8f505984997500422b08d4310fca5604ecb1cfde sanro-ai-assistant/includes/actions.php
e03ea767215a2569fa0336aad5e851fc171f73bc sanro-ai-assistant/includes/catalog.php
c9b9338f3dab534b9bc45d28cc3a3abcf2db279d sanro-ai-assistant/includes/customer.php
13d9459aa1662c254eb23cc32a3d2f1d04fa628a sanro-ai-assistant/includes/dashboard.php
28e31d3b9b079b59266cd93f294154cff1025559 sanro-ai-assistant/includes/experience.php
b9994db9c07820d870bdb99b7d321534c93863c5 sanro-ai-assistant/includes/feature-qa.php
7553a20eff15a9bbcf5ff075845ba2e74f6984b2 sanro-ai-assistant/includes/gemini.php
ad877b82035f77dfcbcb01d1899361dace03e97a sanro-ai-assistant/includes/grounding.php
049e4444fcaafbeaeb8b6bd3e576a7537546320e sanro-ai-assistant/includes/knowledge-url.php
b0b0c9ab4baa802ed87034e24b9bda73dde2a91a sanro-ai-assistant/includes/knowledge.php
027b66911eeade43ad2e199dfb8db4ebf8ede32b sanro-ai-assistant/includes/license.php
4e59e2f1330cfed35f6160546996d24ead06c125 sanro-ai-assistant/includes/metrics.php
33fce137ddb2a1d94bf61361e24c35ac853dede7 sanro-ai-assistant/includes/providers.php
ef34aded4e54412e983fa7ae51c2e08b9b195b53 sanro-ai-assistant/includes/response.php
a95ad54a82b4752940e8a7e6759ea5a168d9a4f7 sanro-ai-assistant/includes/retrieval.php
49a786ebbc514c8a895c3dd8e218391f5a027270 sanro-ai-assistant/includes/review.php
d24bc5a6749bc7249155149b6ed0b3c24d5e2b25 sanro-ai-assistant/includes/settings.php
0b34a04c2029fa33931da22251b09c1b7446182d sanro-ai-assistant/includes/usage.php
0a02754a9fb309f61152ac35f6fd0e82d07c7202 sanro-ai-assistant/includes/widget.php
b26c2ef06e1ab2ad785c277a686a681312e0a035 sanro-ai-assistant/sanro-ai-assistant.php
bcb2db931c91d48d725f85d6fce565c30be5d7cc tests/catalog-smoke.php
f1f45089043ea04f0708f3b04d7fa558867400d0 tests/experience-smoke.php
0a42756884da966ffee6e3630519535434bb7673 tests/feature-qa-smoke.php
4362a589ec17cd98411efff0106844d38babeece tests/knowledge-grounding-smoke.php
6a9221ed2a049b6505bb21ea0711a57aa63fd685 tests/retrieval-response-smoke.php
e2ddc0f8d825c6df633ee69eafd5882cb3346af8 tests/smoke.php
dbba45a2f87090a684c37ef20d2aa22649cf385d tests/usage-smoke.php
```
