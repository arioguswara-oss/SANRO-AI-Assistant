# Native cycle 09 — 2026-12-03
Baseline 8f0f3f7816e3f404b28c6158814b04c3e41152f6, V0.6.0-dev → V0.7.0-dev.
- Grounded OpenRouter source selection wired only after native FAQ / unique KB response fails. Default OFF, requires SANRO_AI_PUBLIC_AI_QA=true, admin setting, HTTPS, free model, server key. Sends only matched public title terms and approved titles; no raw customer text, order data or answer generation. Model may abstain; related source labeled as AI selection, not a verified answer. Existing shared reservation and circuit limits, at most two free models; privacy requests data_collection deny, zdr and require_parameters, max_price zero. Official OpenRouter model routing and pricing pages checked; free-plan availability and actual enforcement NOT verified; no real inference or activation. Gemini remains separate synthetic QA, not cross-provider fallback.
- Configurable explicit AWB/carrier meta keys with sensitive-key rejection, scalar value validation, administrator mapping confirmation and SANRO_AI_SHIPMENT_QA=true. Default OFF. Verified order snapshot only; no courier API, no inferred shipment status, no production mutation. Actual AgenWebsite mapping, tracking link, cache/budget and delivered-state rules remain pending. Key naming restrictions may reject legitimate vendor metadata, to be reviewed after evidence.
- Widget clear action clears display and current-site FAQ session storage, site-specific key; no raw transcript persistence. In-flight requests can still append results; full consented conversation recording, retention and review not implemented. Existing manual review remains.
- Local exact baseline ZIP SHA256 verified. 25/25 PHP lint (19 plugin PHP and 6 test files), JS syntax PASS, six isolated smoke suites 77/77 PASS (63 baseline + 14 new). New feature fixture mocks HTTP and order metadata; no provider calls, database or WP runtime. All 27 source/test git hashes compared against candidate tree PASS. Local compressed QA package: 21 files, 31782 bytes, SHA256 837741ea1777bbddf46674776e029ba3d6ed635bf72607828a10070119c5ba1f, unzip -t and extracted contents PASS. Package in conversation, not release.
- CI, actual WP/WC/HPOS/mobile/OTP runtime, metadata, real provider policy and license commercial decisions remain pending. No LIVE, merge, Hermes, Codex, external request or paid usage. GO development; NO-GO production.
## Exact source / tests
```
39db91d358e681672508fd44d0898f94fe5f4472 sanro-ai-assistant/assets/widget.css
326b9a6b388c60dfbdc7335612c24b12f5da4b9f sanro-ai-assistant/assets/widget.js
8f505984997500422b08d4310fca5604ecb1cfde sanro-ai-assistant/includes/actions.php
e03ea767215a2569fa0336aad5e851fc171f73bc sanro-ai-assistant/includes/catalog.php
c9b9338f3dab534b9bc45d28cc3a3abcf2db279d sanro-ai-assistant/includes/customer.php
13d9459aa1662c254eb23cc32a3d2f1d04fa628a sanro-ai-assistant/includes/dashboard.php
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
df252052f15c000edb39e4cca543cc54c7aae5e9 sanro-ai-assistant/includes/review.php
ad2cbecf0c29e22f838c6f02340437a853bd000a sanro-ai-assistant/includes/settings.php
0b34a04c2029fa33931da22251b09c1b7446182d sanro-ai-assistant/includes/usage.php
c56466f4a6bed25f1a9ffeb7f4fc85405e7d49b0 sanro-ai-assistant/includes/widget.php
b04a2b2d53c91d488dd375ee7c5f1d75a518f502 sanro-ai-assistant/sanro-ai-assistant.php
bcb2db931c91d48d725f85d6fce565c30be5d7cc tests/catalog-smoke.php
0a42756884da966ffee6e3630519535434bb7673 tests/feature-qa-smoke.php
4362a589ec17cd98411efff0106844d38babeece tests/knowledge-grounding-smoke.php
6a9221ed2a049b6505bb21ea0711a57aa63fd685 tests/retrieval-response-smoke.php
e2ddc0f8d825c6df633ee69eafd5882cb3346af8 tests/smoke.php
dbba45a2f87090a684c37ef20d2aa22649cf385d tests/usage-smoke.php
```
