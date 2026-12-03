# Native cycle 12 — 2026-12-03
Baseline 05c87d9493d360da9debc578444ad721d11a6357. V0.9.0-dev -> V0.9.1-dev.
- Versioned database schema gate verifies required tables, columns and primary keys at migration before setting marker; existing marker is trusted thereafter. Runtime DDL and HPOS acceptance still pending. Blocks rate/OTP/AI reservation when marker absent.
- Optional tracking link reads verified mapped order metadata; HTTPS exact configured host only, no automatic fetch, no courier status inference. Actual AgenWebsite keys and approved host pending. External API tracking, budget/cache and delivered-state refresh not implemented.
- Added synthetic OTP lifecycle tests (ownership match, HMAC storage, replay, expiry, five failed attempts, changed billing, mail failure, rate limits). No real SQL concurrency or actual email test. Added schema and URL safety tests.
- Reused preserved Cycle 12 local source, reran ten smoke suites: 142/142 PASS, PHP lint 35/35, JS syntax PASS. 37/37 Git blob manifest matched local candidate. ZIP 27 files, 41792 bytes, SHA256 1bd87d97414744739a459332405db772fbf42c33201535304b091c3dcaa94dc2, exact contents and unzip -t PASS. QA package attached in conversation.
- Owner explicitly approved Codex CLI acceleration via Hermes, maximum five tasks per cycle, no new cost, no merge or LIVE deployment. Current ChatGPT environment lacks SSH, Codex, Hermes execution connector; actual VPS access/auth/quota NOT verified. No Codex calls. Prior independent synthetic transport evidence does not certify Codex readiness. Do not launch paid fallback or bypass controls.
- Runtime acceptance, real provider eligibility, metadata, license decisions remain pending. GO development, NO-GO production.
## Source and test manifest
```
7d070249741e852b3dfb34cf41758da4769d7d7f sanro-ai-assistant/assets/widget.css
fcc456e35cf4c2bf5fd23529ceb873d80ca38053 sanro-ai-assistant/assets/widget.js
48093caba1da7ac3b003a285794635890f05b972 sanro-ai-assistant/includes/actions.php
e03ea767215a2569fa0336aad5e851fc171f73bc sanro-ai-assistant/includes/catalog.php
711129aa5b372f7ebd823cd9aaf6b4742178a10e sanro-ai-assistant/includes/conversation.php
2bfd99571288cde4eadfd720f3b8eb61df858740 sanro-ai-assistant/includes/customer-session.php
637a5acbf65b8d16189e38cfb9d5b62b698e0345 sanro-ai-assistant/includes/customer.php
8b13368d44962cf43288fd0478d39ba6f90bc193 sanro-ai-assistant/includes/dashboard.php
28e31d3b9b079b59266cd93f294154cff1025559 sanro-ai-assistant/includes/experience.php
43e5e9c107b2cbe05d3d1c7727fd3ce2b72bf6be sanro-ai-assistant/includes/feature-qa.php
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
4a0da839b65f3ef3e600740f0b1c920e98d15152 sanro-ai-assistant/includes/schema.php
727c69741fcd195b0e3508460735a77187f0a8c9 sanro-ai-assistant/includes/settings.php
d17c6b3da4f1b127863cba9a71769eede0f391d9 sanro-ai-assistant/includes/tracking-link.php
91854f57fe7003a45a9ec2dd997a4c2d9d609755 sanro-ai-assistant/includes/usage.php
ed6261154f2e53b8763d8f0e9a6f35e293fadde0 sanro-ai-assistant/includes/widget.php
5b9170e2d808953d5692ededde0e161d1db60e21 sanro-ai-assistant/sanro-ai-assistant.php
bcb2db931c91d48d725f85d6fce565c30be5d7cc tests/catalog-smoke.php
e2ad5f2ecda56a2e1e235a92ff76565696bd54e1 tests/conversation-session-router-smoke.php
f1f45089043ea04f0708f3b04d7fa558867400d0 tests/experience-smoke.php
0a42756884da966ffee6e3630519535434bb7673 tests/feature-qa-smoke.php
4362a589ec17cd98411efff0106844d38babeece tests/knowledge-grounding-smoke.php
101e3f1cc6c7f44cb5485fdbad4711e1516bfac9 tests/otp-flow-smoke.php
6a9221ed2a049b6505bb21ea0711a57aa63fd685 tests/retrieval-response-smoke.php
246330a3469ffc7a90de9c4a529dd09ab23b27a5 tests/schema-tracking-smoke.php
e2ddc0f8d825c6df633ee69eafd5882cb3346af8 tests/smoke.php
dbba45a2f87090a684c37ef20d2aa22649cf385d tests/usage-smoke.php
```
