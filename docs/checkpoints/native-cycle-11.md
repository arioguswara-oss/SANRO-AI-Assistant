# Native cycle 11 — 2026-12-03
Baseline 8c78d6678a4b1ad8e6f58953f9dc05e6ae9cf58e; V0.8.0-dev -> V0.9.0-dev. Interrupted prior turn before ref update; resumed from preserved local source, verified branch remained unchanged.
- Conversation capture QA: explicit per-query opt-in, SANRO_AI_CONVERSATION_QA constant + settings + HTTPS + schema + positive retention. Stores bounded general KB question and source answer or unresolved state, no session identity fields; rejects digits, email punctuation, transaction/credential vocabulary. Conservative filter is not full PII detection (names may remain); opt-in QA only. Admin review/delete with nonce and capability, rate limits 100/day global and 5/hour/IP. No automatic full transcript.
- Daily WP-Cron cleanup for review, conversation, OTP and rate records; existing expiry enforced on capture; shorter retention prunes old records. Cron timing depends on WP runtime/traffic; actual database migration, scheduling and deletion not runtime tested. Deactivation clears scheduled hook; data retained per policy.
- Logged-in order read-only QA requires SANRO_AI_LOGIN_QA, widget enabled, HTTPS, WP login, REST nonce acquired by authenticated POST admin-ajax, own order via WC CRUD; no user nonce in cached HTML. Foreign and malformed order denied. Guest OTP remains separate. Real cookie/nonce/HPOS tests pending.
- Synthetic provider plan supports OpenRouter then Gemini at most two calls with separate explicit Gemini/cross-provider constants and administrator authorization; no public Gemini or paid fallback. Billing/terms remain unverified; no real provider call.
- Baseline ZIP checksum verified against cycle 10. Executed PHP 8.4.24 lint 31/31 (23 plugin PHP + 8 tests), Node v22.16.0 syntax PASS, eight isolated smoke suites 113/113 PASS (91 prior + 22 new). All 33 plugin/test files exact Git SHA-1 match candidate tree. Stub tests validate consent, filters, expiry fields, ownership/nonce checks and provider planning; no real WP cron/database/HTTP/provider acceptance.
- Compressed QA ZIP 25 files, 39600 bytes, SHA256 f9c96e863f800a0c187f64c81a3e742e0f80103b0c962f369f49620b022081d7. Python zip CRC, exact extracted file comparison and standard unzip -t PASS. Conversation attachment, not release.
- CI unresolved; no runtime WordPress/WooCommerce/HPOS/mobile/OTP, actual AgenWebsite mapping or license policy decision. No LIVE deployment, merge, Codex/Hermes or paid usage. GO development; NO-GO production.
## Next
Close remaining scope gaps and establish authorized isolated runtime acceptance. Do not call V0.9.0-dev 90% completion without weighted evidence. Prioritize installation/upgrade, customer/guest security and widget mobile, actual provider readiness and metadata, license/outage owner decisions. 
## Source and test manifest
```
7d070249741e852b3dfb34cf41758da4769d7d7f sanro-ai-assistant/assets/widget.css
f1b23f883e6bbc41865756ce3f37b6ed6d83210e sanro-ai-assistant/assets/widget.js
8f505984997500422b08d4310fca5604ecb1cfde sanro-ai-assistant/includes/actions.php
e03ea767215a2569fa0336aad5e851fc171f73bc sanro-ai-assistant/includes/catalog.php
38d3c6010808e34c2f83f3eee5be24639a8f19ce sanro-ai-assistant/includes/conversation.php
2bfd99571288cde4eadfd720f3b8eb61df858740 sanro-ai-assistant/includes/customer-session.php
c9b9338f3dab534b9bc45d28cc3a3abcf2db279d sanro-ai-assistant/includes/customer.php
8b13368d44962cf43288fd0478d39ba6f90bc193 sanro-ai-assistant/includes/dashboard.php
28e31d3b9b079b59266cd93f294154cff1025559 sanro-ai-assistant/includes/experience.php
b9994db9c07820d870bdb99b7d321534c93863c5 sanro-ai-assistant/includes/feature-qa.php
7553a20eff15a9bbcf5ff075845ba2e74f6984b2 sanro-ai-assistant/includes/gemini.php
ad877b82035f77dfcbcb01d1899361dace03e97a sanro-ai-assistant/includes/grounding.php
049e4444fcaafbeaeb8b6bd3e576a7537546320e sanro-ai-assistant/includes/knowledge-url.php
1af957de734023535204531959501923dd372a54 sanro-ai-assistant/includes/knowledge.php
027b66911eeade43ad2e199dfb8db4ebf8ede32b sanro-ai-assistant/includes/license.php
4e59e2f1330cfed35f6160546996d24ead06c125 sanro-ai-assistant/includes/metrics.php
7c91accafcf21ed9e65794ab7a90f1179ef95249 sanro-ai-assistant/includes/provider-plan.php
f2d6e9834b3c5d4b52956902f742e3f110b92b17 sanro-ai-assistant/includes/providers.php
ef34aded4e54412e983fa7ae51c2e08b9b195b53 sanro-ai-assistant/includes/response.php
a95ad54a82b4752940e8a7e6759ea5a168d9a4f7 sanro-ai-assistant/includes/retrieval.php
6dcaea90a6dabf86837081a5bf7d1be949e3040e sanro-ai-assistant/includes/review.php
05b4f9bc5a2cc4ece403fc45535f87e12e986723 sanro-ai-assistant/includes/settings.php
0b34a04c2029fa33931da22251b09c1b7446182d sanro-ai-assistant/includes/usage.php
ed6261154f2e53b8763d8f0e9a6f35e293fadde0 sanro-ai-assistant/includes/widget.php
9e3f75a04bbce31a548b2889607f6f3b8d9f503f sanro-ai-assistant/sanro-ai-assistant.php
bcb2db931c91d48d725f85d6fce565c30be5d7cc tests/catalog-smoke.php
e2ad5f2ecda56a2e1e235a92ff76565696bd54e1 tests/conversation-session-router-smoke.php
f1f45089043ea04f0708f3b04d7fa558867400d0 tests/experience-smoke.php
0a42756884da966ffee6e3630519535434bb7673 tests/feature-qa-smoke.php
4362a589ec17cd98411efff0106844d38babeece tests/knowledge-grounding-smoke.php
6a9221ed2a049b6505bb21ea0711a57aa63fd685 tests/retrieval-response-smoke.php
e2ddc0f8d825c6df633ee69eafd5882cb3346af8 tests/smoke.php
dbba45a2f87090a684c37ef20d2aa22649cf385d tests/usage-smoke.php
```
