# SANRO AI Assistant — isolated QA installation

This procedure is for an isolated test WordPress site with synthetic content. It is not production deployment guidance.

## Package and environment

- Use `dist/sanro-ai-assistant-0.10.53-dev-qa.zip` and verify its SHA-256 against the Cycle 78 checkpoint before upload.
- The plugin header requires PHP 8.0 or later. WordPress/WooCommerce minimum supported versions have not yet been established by runtime testing.
- A working PHP MySQL driver (`mysqli` or `pdo_mysql`) and a disposable MariaDB/MySQL database are required for plugin activation/schema setup. Do not use customer or production data.
- Runtime acceptance is currently BLOCKED. Upload/activation instructions below are for a future isolated QA host when that environment is available.
- WooCommerce HPOS compatibility is declared through the official feature API after order access was reviewed for CRUD usage; this declaration is not runtime acceptance. Verify order flows with HPOS both enabled and disabled on isolated QA before release.
- OpenAI-compatible provider QA remains disabled unless provider terms/privacy and zero-cost eligibility have been verified and all explicit admin gates are set. It requires a callable transport supplied in server configuration and sends only the fixed synthetic grounding fixture. Do not configure a transport that can make paid requests; public inference is not implemented.
- Public Knowledge Base AI title-ranking is locked unless `SANRO_AI_PUBLIC_AI_QA`, `SANRO_AI_OPENROUTER_PRIVACY_VERIFIED`, and `SANRO_AI_OPENROUTER_NO_COST_VERIFIED` are explicitly true, plus the admin setting, valid free model/key, widget enablement and HTTPS. Keep all verification constants unset until independent evidence is available.
- Approved page retrieval searches up to 12,000 characters per page internally. The answer remains a bounded grounded excerpt; the internal search context is never returned by the REST response or sent as ranker input.
- The Knowledge Base admin screen previews currently usable approved page titles, same-origin links and excerpts locally. It does not fetch remote content or call a provider.
- Admins can choose published Knowledge Base pages from a bounded title picker; selection is capped at 30 pages. Private/password-protected pages are never used as public sources.
- The Knowledge Base picker can search additional public page titles through a same-origin, admin-only nonce-protected AJAX endpoint; results are capped at 20 per query and only title/ID fields are returned.
- Dashboard source readiness also verifies the effective filtered permalink against the storefront origin; a public page with an external filtered link is excluded from the ready count.
- Saving conversation retention as `0` invokes the cleanup routine immediately; DB deletion still needs isolated WordPress runtime acceptance.
- Until schema verification succeeds, Usage and Analytics show zeros and avoid reading/writing rate-table-backed data.
- With review retention set to `0`, the manual Conversation Review form is hidden and direct storage POSTs are rejected. Set a positive retention period before adding any manually reviewed question.
- Gemini API has no request-level zero-price cap. Both `SANRO_AI_GEMINI_FREE_QA=true` and `SANRO_AI_GEMINI_NO_COST_VERIFIED=true` are required for synthetic admin test/fallback, along with the key/model/admin gates. Keep both unset until no-cost eligibility is independently verified.
- When public AI gates are ready, the widget shows separate per-question consent before the external source ranker can run. Only matched keywords and approved public page titles are sent; raw question and order details are not part of that provider request. Unconsented ambiguous matches abstain.

## Install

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
- Logged-in order discovery uses a capped WooCommerce query for the current customer and returns only recent order IDs and normalized states; runtime ordering/HPOS behavior remains unverified. Manual order-number lookup still checks ownership server-side.
- Recent-order suggestion labels localize recognized Woo statuses and show a generic Unknown label for any unrecognized value.
- HPOS, install/upgrade, cache compatibility, browser rendering and WooCommerce CRUD behavior are not runtime-accepted yet.
- License activation is not implemented; commercial terms remain pending Owner approval.
- See [V1 feature matrix](feature-matrix-v1.md), [Cycle 31 checkpoint](checkpoints/native-cycle-31.md), and repository `README.md` for current status.

- Product and variation labels are byte-bounded while retaining valid UTF-8; targeted synthetic smoke evidence covers a multibyte boundary.

- Knowledge Base retrieval abstains when no relevant passage is found within the bounded sentence excerpt scan; exact-title requests and no-query local previews retain their page summary.

- OpenAI-compatible synthetic QA accepts only one normally completed assistant response with no refusal and a bounded grounded choice; tests use injected transport and do not send provider requests.

- Tracking cache writes revalidate the refresh lease expiry; delayed workers cannot write stale snapshots or extend delivered-state retention after lease expiry. This remains source/synthetic evidence until runtime acceptance.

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
