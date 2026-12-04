# SANRO AI Assistant — isolated QA installation

This procedure is for an isolated test WordPress site with synthetic content. It is not production deployment guidance.

## Package and environment

- Use `dist/sanro-ai-assistant-0.11.9-dev-qa.zip` and verify its SHA-256 against the Cycle98 checkpoint before upload. Historical packages remain immutable.
- The plugin header requires PHP 8.0 or later. WordPress/WooCommerce minimum supported versions have not yet been established by runtime testing.
- A working PHP MySQL driver (`mysqli` or `pdo_mysql`) and a disposable MariaDB/MySQL database are required for plugin activation/schema setup. Do not use customer or production data.
- Scoped runtime acceptance now exists on the reused isolated WP 7.1.5/Woo 11.3.1 installation. See [Cycle 85](acceptance-cycle-85.md) and [Cycle 86](checkpoints/native-cycle-86.md). Do not repeat provisioning or already-valid checks. Release acceptance remains NO-GO.
- WooCommerce HPOS compatibility is declared through the official feature API after order access was reviewed for CRUD usage; this declaration is not runtime acceptance. Verify order flows with HPOS both enabled and disabled on isolated QA before release.
- OpenAI-compatible provider QA remains disabled unless provider terms/privacy and zero-cost eligibility have been verified and all explicit admin gates are set. It requires a callable transport supplied in server configuration. Connection tests send a fixed synthetic grounding fixture; explicit internal admin source-selection QA may send only matched terms and approved public titles. The public factory never selects this adapter. Do not configure a transport that can make paid requests; public inference is not implemented.
- Public Knowledge Base AI title-ranking is locked unless `SANRO_AI_PUBLIC_AI_QA`, `SANRO_AI_OPENROUTER_PRIVACY_VERIFIED`, and `SANRO_AI_OPENROUTER_NO_COST_VERIFIED` are explicitly true, plus the admin setting, valid free model/key, widget enablement and HTTPS. Keep all verification constants unset until independent evidence is available.
- Approved page retrieval searches up to 12,000 characters per page internally. The answer remains a bounded grounded excerpt; the internal search context is never returned by the REST response or sent as ranker input.
- The Knowledge Base admin screen previews currently usable approved page titles, same-origin links and excerpts locally. It does not fetch remote content or call a provider.
- Admins can choose published Knowledge Base pages from a bounded title picker; selection is capped at 30 pages. Private/password-protected pages are never used as public sources.
- The Knowledge Base picker can search additional public page titles through a same-origin, admin-only nonce-protected AJAX endpoint; results are capped at 20 per query and only title/ID fields are returned.
- Dashboard source readiness also verifies the effective filtered permalink against the storefront origin; a public page with an external filtered link is excluded from the ready count.
- Saving conversation retention as `0` invokes cleanup immediately; actual DB deletion, shorter-retention purge and cron cleanup passed in Cycle 85.
- Until schema verification succeeds, Usage and Analytics show zeros and avoid reading/writing rate-table-backed data.
- With review retention set to `0`, the manual Conversation Review form is hidden and direct storage POSTs are rejected. Set a positive retention period before adding any manually reviewed question.
- Gemini API has no request-level zero-price cap. Both `SANRO_AI_GEMINI_FREE_QA=true` and `SANRO_AI_GEMINI_NO_COST_VERIFIED=true` are required for synthetic admin test/fallback, along with the key/model/admin gates. Keep both unset until no-cost eligibility is independently verified.
- When public AI gates are ready, the widget shows separate per-question consent before the external source ranker can run. Only matched keywords and approved public page titles are sent; raw question and order details are not part of that provider request. Unconsented ambiguous matches abstain.

## Install

Groq admin QA is isolated from public inference. Its default transport is `wp_safe_remote_post` to the fixed Groq Chat Completions endpoint only after explicit cross-provider/Groq QA, privacy/no-cost verification, server-only key, admin capability, selected `writer_free` plan, provider-test switch and existing budget/circuit gates. The model is fixed to `openai/gpt-oss-20b`, with `reasoning_effort=low`, `include_reasoning=false`, at most 128 completion tokens, eight-second timeout, TLS verification and no redirects. Normal plugin operation does not read the Owner's QA key file; the one-shot private test harness does. Cloudflare still has no default transport and must remain OFF until independently verified. Public Groq routing is not installed.

Cycle 88 consumed its one authorized WordPress attempt and got WP_Error/no HTTP status. A persistent marker prevents accidental retry; do not remove it or run another live inference without new Owner authorization. Daily/monthly reservation remains 1/1 after package restoration. Local URL/DNS validation passes, PHP cURL is absent and SSL streams are available; the exact transport failure cause was not retained. Do not weaken TLS/URL checks or reuse the failed urllib method. See [Cycle 88 report](acceptance-cycle-88.md).

1. Back up the disposable QA site and database.
2. In WordPress Admin, open **Plugins → Add New Plugin → Upload Plugin**, select the verified ZIP, install it, then activate **SANRO AI Assistant**.
3. Confirm activation completes and the SANRO AI menu appears. The activation hook and admin initialization prepare/check plugin tables; if a schema notice appears, stop QA and record the exact error.
4. Open **SANRO AI → Settings**. Defaults keep the widget, provider tests, guest order verification, public AI answers, shipment QA, conversation capture, and analytics disabled unless the relevant setting/QA constant is explicitly enabled.
5. Add only synthetic manual FAQs and public test pages to the approved Knowledge Base. Configure a test WhatsApp number only if the isolated environment is permitted to hand over to that test account.
6. Verify the dashboard readiness summary and local widget preview. The preview makes no network request.
7. Deactivate the plugin after testing. Keep the synthetic database backup and test logs separate from production systems.

## QA limits and known blockers

- Do not enable a provider test until billing, model terms, privacy, and hard spending limits are independently verified. Public customer AI remains disabled.
- Do not configure shipment metadata by guessing. Actual AgenWebsite keys/host, courier API terms, cache policy and budget are pending evidence/Owner decisions.
- Cycle 29 tracking cache is local infrastructure only. It remains default-deny unless `SANRO_AI_TRACKING_QA`, positive bounded daily/monthly budget constants, verified shipment metadata, admin capability and schema readiness are all present. It makes no courier request. Cache TTL is five minutes; delivered marker/history is capped to 90 days and refreshes are capped per order/hour.
- Cached tracking events are validated, deduplicated and sorted chronologically; only the ten newest validated events are retained in a snapshot. This does not provide external tracking refresh or carrier metadata mapping.
- Do not enable guest OTP or logged-in order access until HTTPS, email delivery, schema, ownership, expiry, replay and rate-limit flows pass on synthetic orders.
- Logged-in order discovery uses a capped WooCommerce query for the current customer and returns only recent order IDs and normalized states. HPOS ON/OFF and real cookie/nonce ownership passed locally; broader multi-order/payment lifecycle compatibility remains open.
- Recent-order suggestion labels localize recognized Woo statuses and show a generic Unknown label for any unrecognized value.
- HPOS ON/OFF, native Woo CRUD, real theme rendering, previous-package upgrade and full matched DB/package rollback have scoped local PASS evidence. Persistent object cache is absent; it is not certified. Physical-device keyboard, Studio/Aksita and broader compatibility remain open.
- License activation is not implemented; commercial terms remain pending Owner approval.
- See [V1 feature matrix](feature-matrix-v1.md), [Cycle 86 checkpoint](checkpoints/native-cycle-86.md), and repository `README.md` for current status.

- Product and variation labels are byte-bounded while retaining valid UTF-8; targeted synthetic smoke evidence covers a multibyte boundary.

- Knowledge Base retrieval abstains when no relevant passage is found within the bounded sentence excerpt scan; exact-title requests and no-query local previews retain their page summary.

- OpenAI-compatible synthetic QA accepts only one normally completed assistant response with no refusal and a bounded grounded choice; tests use injected transport and do not send provider requests.

- Tracking cache writes revalidate the refresh lease expiry. Cycle 85 separate-connection advisory locks, foreign/replaced writer fencing and terminal DB-backed transient persistence pass; persistent object-cache topology remains unverified.

- The gated KB ranker accepts exactly one completed assistant response with no refusal and a bounded exact index; ambiguous, malformed, truncated and oversized output fails closed. Public gates remain unset.

- Admin settings are organized into widget, WhatsApp/FAQ/Knowledge Base, AI Router, privacy/reporting, tracking QA, and business-context/quick-action sections; the QA smoke renders these sections and confirms key settings remain present.

- Changing a positive Conversation Review retention period triggers immediate cleanup using the new limit; reducing it does not wait for the next daily WP-Cron run. Zero retention continues to purge all stored rows.

- Native WooCommerce catalog search rejects blank-after-sanitization and overlong inputs before constructing a product query; local smoke fixtures verify no query executes for those cases.

- Gemini synthetic adapter accepts only one completed `model` candidate with `STOP`, one non-thought text part and a bounded grounded index; multiple, blocked, truncated, or multi-part responses are rejected. No provider request was made by the synthetic fixture.

- Tracking budget daily caps use UTC day windows; monthly caps roll at UTC calendar-month boundaries, enforced by atomic database reservations. QA remains default-deny and does not call courier services.

- License foundation displays a locally normalized host/path identity only. It does not activate a key, contact a license server, enforce a new restriction, or determine commercial terms.

- Widget displays cached tracking event timestamps with the selected Indonesian/English interface language and browser locale; if locale formatting is unavailable, it falls back to ISO UTC. Synthetic widget smoke verifies localized formatting.

- Shipment settings show whether tracking budget guards are configured and display daily/monthly caps read-only. This status check never reads order metadata or calls a carrier.

- OpenRouter synthetic QA now requires one completed assistant choice, no refusal, bounded response text, and exact grounded source selection. Provider fixtures are local and do not send requests.

- Conversation Review retention is configured in the Privacy and Reporting admin section; storage behavior remains unchanged and is covered by retention gate tests.

## Cycle 83 engine/configuration limits

- `SANRO_AI_Router` accepts at most two explicitly supplied source selectors. Enabled/privacy/no-cost/consent gates require boolean `true`; no raw question, order data or model-generated business text is accepted as an answer. Public FAQ and native retrieval work without a provider.
- Keep all provider privacy/no-cost verification flags unset. This includes `SANRO_AI_OPENAI_PRIVACY_VERIFIED`, `SANRO_AI_OPENAI_NO_COST_VERIFIED`, `SANRO_AI_GEMINI_PRIVACY_VERIFIED` and `SANRO_AI_GEMINI_NO_COST_VERIFIED`. OpenRouter synthetic admin tests now also require the existing OpenRouter privacy/no-cost verification flags and an administrator.
- `SANRO_AI_Tracking_Engine::refresh_order` is an internal admin QA method, not a public REST refresh. It requires the QA flags, verified metadata, schema, budgets and an explicitly supplied `SANRO_AI_Carrier_Adapter`. No carrier implementation or HTTP transport is registered by default.
- Tracking acquire/store use MySQL/MariaDB advisory locks on the current DB connection and fail closed if lock acquisition is unavailable. Multi-connection behavior, proxy/cluster routing and persistent object-cache behavior must be tested on isolated runtime before use. Cache five-minute and terminal 90-day constants remain QA limits, not approved vendor polling or pricing policy.
- Schema migration verifies ready markers, primary/expiry indexes and repairs under an expiring installer lease. It does not downgrade a future schema marker. Synthetic tests are not proof that real dbDelta install/upgrade succeeds.
- `SANRO_AI_LICENSE_QA` defaults unset. With explicit admin QA, `SANRO_AI_License::inspect` can inspect a trusted injected adapter result bound to the local website. It does not validate an untrusted license token, establish a signing authority, activate, persist, enforce, issue or migrate a license. Commercial decisions remain pending Owner.
- Run `python3 scripts/qa-static.py` for offline regression and `python3 scripts/build-qa.py` for the reproducible development package. `scripts/build-dev.sh` combines them. These checks do not start WordPress or make real provider/carrier requests.

## Cycle 89 local outbound-policy blocker

Reuse Cycle 88 package/regression evidence. Owner-provisioned PHP cURL 8.18.0 supports WordPress TLS; no additional cURL/quota probe is needed. The single Cycle 89 adapter attempt returned `http_request_not_executed` before cURL because QA sets `WP_HTTP_BLOCK_EXTERNAL=true` with no accessible-host list. No request reached the transport and no provider usage was reported. Both Cycle 88/89 one-shot markers remain consumed; application reservations remain 2/2 and must not be reset or refunded.

Do not rerun `scripts/qa-cycle-89.py`, remove markers, disable the external-request block, or relax TLS. Future QA must evaluate `WP_Http::block_request` locally before reserving budget or attempting HTTP. A separately authorized narrowly scoped outbound policy and a fresh one-request authorization are required for another wire test; retain default-deny for all other hosts, exact payload guard, admin/privacy/no-cost gates and existing 3/day, 30/month ceilings. This cycle does not authorize that configuration change or another request. `scripts/qa-cycle-89-diagnostics.php` performs read-only local policy checks without HTTP. See [Cycle 89](acceptance-cycle-89.md).

## Cycle 90 accepted synthetic outbound path

The Cycle 89 blocker above is historical. With new Owner authorization, Cycle 90 defined `WP_ACCESSIBLE_HOSTS` as exactly `api.groq.com` only inside the request's WP-CLI process, after retaining `WP_HTTP_BLOCK_EXTERNAL=true`. A strict MU one-shot guard allowed only POST to the exact HTTPS chat-completions endpoint with the unchanged fixed synthetic payload, verified admin/privacy/no-cost gates and TLS/budget limits. No wp-config/wrapper edits or wildcard allowance. Local policy/cURL/TLS/circuit/budget checks preceded the reservation; no quota/cURL HTTP probe.

One adapter request PASS: HTTP 200 / strict source 2 / stop / 187 tokens. The process exception expired; original package and outbound deny restored. Budget 3/day, 3/month is retained against existing 3/day, 30/month ceilings. Do not rerun `scripts/qa-cycle-90.py`, remove consumed markers, reset budget/circuit or enable public inference. No new provider request is authorized by this success. Reuse prior regression/package evidence; version and ZIP unchanged. [Acceptance](acceptance-cycle-90.md), [prepared buyer UAT](uat/cycle-90/buyer-uat.md). Visual UAT uses no provider requests and remains pending execution/sign-off.

## Cycle92 visual polish candidate

Version0.11.3-dev uses local WordPress SVG UI icons, readable mobile guest-order fields and a visible-viewport/inset-aware border-box panel. Owner-approved Sandra Visual Baseline V1 remains locked. A configured approved avatar still takes precedence; no new Sandra logo is bundled. Header WhatsApp has an accessible36px target. Normal preset offsets remain15; exact `sanro_studio_editor=1` context uses minimum85px on mobile, without altering Studio source. Other marker values remain excluded; purchase/account/admin and selected-page rules remain enforced.

Use [before/after review](uat/cycle-92/owner-preview.md). Browser keyboard/inset and70px Studio toolbar are simulations, not physical-device/actual-Studio certification. Latest39-file ZIP SHA-256 `4a1b4667379db4179cf1ac3090dd4c92a012c0e7f77ff8950712bcebe5f319af`. QA was restored after capture; public inference stays OFF. Reuse Cycle90 Groq PASS; no provider call or budget/circuit reset is needed for visual checks. New visibility regression is part of existing CI. [Checkpoint](checkpoints/native-cycle-92.md).

## Cycle93 Groq/native KB customer fixtures

`SANRO_AI_Groq_Knowledge` is an internal controlled QA service, not a registered public REST route or default provider factory. Native answers complete before AI. Constructor requires an explicit callable transport; omitted transport cannot send. The service additionally needs exact boolean `SANRO_AI_GROQ_KB_QA`, existing Groq QA/privacy/no-cost flags, administrator, HTTPS, enabled test configuration and valid key shape; keep them unset in normal runtime. Per-question consent must be boolean true. Existing3/day30/month ceilings cannot be increased for this path. No paid fallback/retry.

Use `php tests/groq-knowledge-smoke.php` for synthetic offline end-to-end customer fixtures; no credential/network. Real outbound/credential use requires new Owner authorization and a separately approved transport. Do not copy the existing Groq key to tests, options, ZIP, logs or environment. Fixed model,1536-byte body and128 completion tokens constrain size; byte count is not an exact input-token measurement. API response can only choose a source; it cannot author business facts. WhatsApp fallback uses the native configured target, unavailable when absent. Context is conservative lexical approved-source matching, not an unrestricted chatbot/classifier.

[Cycle93 acceptance](acceptance-cycle-93.md), [runtime cases](evidence/cycle-93/customer-cases.json), [checkpoint](checkpoints/native-cycle-93.md). Latest ZIP40files SHA-256 `4c1437c7eb6cd80e3f154407be5d3660c70131b8c1a9ed409b82351632444283`. QA was restored; provider counters remain3/3 and public inference OFF. Visual Baseline V1/source Studio unchanged. Do not reset counters/circuits or repeat earlier provisioning/quota/cURL/Groq wire checks.


## Cycle94 public Groq wiring — keep OFF

The existing KB endpoint and existing consent readiness recognize Groq only behind `SANRO_AI_PUBLIC_GROQ_QA` and `SANRO_AI_PUBLIC_AI_QA`, both exact true, plus strict Groq privacy/no-cost/TLS/key/settings/context/consent/rate/circuit/budget gates. No flags or credentials are enabled by this package. The public factory uses official WordPress safe HTTP; a selected failing Groq lane never falls through to another provider. Native resolution remains first. The shared QA budget stays3/day,30/month maximum; existing observed usage3/day3/month is not reset. Actual public/provider acceptance still needs fresh authorization. Do not copy fixture credentials or activate these flags for installation.

Offline license candidate validation requires a trusted explicit public key and signed bounded canonical envelope; no production key, issuer, activation or enforcement is configured. Owner policy/authority decisions remain pending. Metadata placeholders in AgenWebsite email docs are not verified WooCommerce keys: leave shipment mapping OFF until a matching authoritative source contract is supplied.

[Cycle94 acceptance](acceptance-cycle-94.md), [audit gaps](audit-cycle-94.md), [checkpoint](checkpoints/native-cycle-94.md). WPCS now executes and FAILS; zero findings from the older PHPCompatibility engine do not certify all PHP versions. Latest40-file ZIP SHA-256 `e33f9825cbbd283974e9b74d73a20c8743fb36584e9bec588a3ed1b10aab7540`. No QA installation, actual provider request, visual/Studio change, cost or LIVE deployment occurred this cycle.


## Cycle95 audited QA candidate

Use the V0.11.6-dev package/checksum in [Cycle95 checkpoint](checkpoints/native-cycle-95.md). Credentials are strict bounded printable ASCII; invalid types/control/whitespace/non-ASCII are refused without trimming or reservation. Peer limits use server REMOTE_ADDR only; trusted proxy deployment must configure the server correctly, never inject a forwarded-header bypass. Origin parsing rejects malformed/scalar/size/control/foreign forms; public AI gates still OFF. No real key is required for the audit harness.

`python3 scripts/qa-cycle-95.py` is only for the existing isolated DB/path with exclusive QA lock, outbound/mail guard, run-owned synthetic resources, exact ZIP/source-byte check and finally-based restoration. It does not reset provider usage/circuit or operational fixture admission counters. Successful real-provider selection is not attempted at exhausted3/day usage. [Restoration](evidence/cycle-95/report-restored.json) and [audit](security-audit-cycle-95.md). Historical evidence and ZIPs remain immutable. WPCS remains FAIL after controlled improvement; no RC/public activation implied.


## Cycle96 minimal SQL-formatting runtime check

[Cycle96 checkpoint](checkpoints/native-cycle-96.md) identifies the latest V0.11.7-dev ZIP/hash. `scripts/qa-cycle-96.py` temporarily loads that exact candidate on existing isolated QA with HTTP/mail blocked, one synthetic FAQ/native REST smoke and finally-based package/settings restoration. It does not reset provider/circuit/rate counters or recreate prior OTP/orders; SQL executable-token identity and existing functional/concurrency evidence justify that reuse. WPCS remains FAIL; all public/provider gates remain OFF.


## Cycle97 standards-format candidate

[Cycle97 checkpoint](checkpoints/native-cycle-97.md) identifies V0.11.8-dev. The builder now accepts standard spacing in the version define; package source bytes are verified. `scripts/qa-cycle-97.py` uses the established existing-QA lock, temporary HTTP/mail deny guard, native synthetic smoke and finally-based restoration. No budget/circuit reset or new provider test. All PHP formatting batches preserve executable tokens/literals; CSS/JS/design unchanged. WPCS remains FAIL; reviewed111 security/DB messages are still counted. No public activation or RC claim.


## Cycle98 guarded structural candidate

[Cycle98 checkpoint](checkpoints/native-cycle-98.md) identifies V0.11.9-dev. Audit-only `scripts/php-ast-fingerprint.php` requires a process-local ext-ast; it is not shipped or required by the plugin/runtime. Equivalent array/default-public spelling is normalized for before/after comparison, with negative tests for unsafe changes. No dynamic operand/call/access/SQL/string mutation is allowed by that guard.

`scripts/qa-cycle-98.py` performs only the existing isolated candidate load/native smoke with HTTP/mail blocked and exact restoration; no budget/circuit reset or new provider test. WPCS remains FAIL556errors/79warnings, with reviewed111 security/DB messages retained and residual conventions/docs classified. Public inference/paid fallback OFF, design/Studio unchanged, no RC/LIVE activation implied.
