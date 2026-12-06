# Changelog

## Cycle 146 — Targeted AI Fix / 0.11.26-dev

- Rank approved source passages against explicit query intent and penalize intent-mismatched passages plus generic internal-link boilerplate. No benchmark-specific answer or source ID is hardcoded.
- Distinguish low-risk technical advice from critical commercial facts in claim review. Supported advice can be answered without optional verifier; prices/currency, official sizes, orders, payments, stock and policies remain review/native gated.
- Reviewed Cycle 145 quota reservation, exact payload envelope, atomic buckets, reconciliation and existing denial tests. No accounting defect was reproduced; no quota, counter or circuit was modified. Receipt 1164 lacks bucket-level counters, so the historical budget denial cannot be attributed to a specific bucket.
- Targeted synthetic regression only; actual Groq calls 0. Cycle 145 unaffected evidence reused; no Local CI, Bridge, UI, provider, configuration or LIVE change.

## Personal Use RC14 — Cycle 124 / 0.11.25-dev

- Retrieval now selects the smallest approved context that covers distinct buyer needs before adding anything else, retaining source headings and whole passages. Encoded envelopes are fitted without cutting a passage; missing coverage stops before provider reservation.
- Natural consultation uses one bounded generation call by default. The optional claim verifier remains OFF unless explicitly authorized; transactional and critical facts remain with native tools. Qualification/negation preservation and source references remain enforced.
- Admin navigation is grouped into Dashboard, Tampilan, Hubungkan AI, Pengetahuan & Pelatihan, Integrasi Toko, and Pengaturan Lanjutan. Historical page URLs and per-section persistence remain available. Technical quota/diagnostics and claim verification use progressive disclosure.
- Source-sharing fingerprint changes when newly eligible excerpts enter review; existing approval is not carried forward. The admin copy separates local indexing, outbound excerpts, and customer privacy consent.
- Synthetic/local acceptance only. No provider request, LIVE access, deployment, quota reset, paid fallback, or external embedding service.
- Hermes Local CI passed 51/51. Actual model answer quality and WordPress browser screenshots remain pending the authorized inference and available isolated WordPress QA runtime.

## Personal Use RC13.1 Hotfix — 0.11.24-dev

- Preserve the administrator's `ai_claim_verifier` and `ai_claim_verifier_contract_approved` values through settings sanitization and save/reload.
- Keep both controls OFF by default. Verifier authorization still requires both saved controls and the existing explicit outbound query-sharing approval.
- No changes to RAG, model, prompt, quota, provider, or verifier behavior beyond restoring the intended saved authorization state.
- Targeted settings persistence and authorization regression tests pass. No actual AI request was made.

## Personal Use RC12 — Cycle122 / 0.11.22-dev

- Correct topic retrieval and fallback relevance: source titles no longer make unrelated paragraphs appear relevant; transactional complaint content is excluded from product-care answers. Rejected AI output records a bounded reason code and uses only query-relevant source evidence or a specific clarification.
- Preserve source section headings with facts; distinguish schema, reference, evidence, claim-grounding, relevance, coverage and length rejection classes. Diagnostics record runtime/source IDs and fixed codes only, never raw buyer/provider text.
- Automatically discover administrator-approved published Pages, Posts and visible Products; paginate without a total Knowledge Base cap, de-duplicate by post ID/canonical URL, and update membership on publish/edit/delete. WordPress and Rank Math sitemap indexes provide a same-origin, bounded, one-shot supplement; no polling or AI indexing.
- Keep outbound-context approval explicit and default OFF. Exclude private, draft, password-protected, transactional and account-flow content; WooCommerce remains authoritative for live product price and stock. Manual URL import remains available.
- Add a native WordPress Media Library logo selector with preview/reset and retain existing media ID until an explicit save. No change to locked customer widget design.
- Regression uses the bounded, owner-verified public Post 781 excerpt and synthetic negative complaint source. No AI API request, budget/circuit reset, live install or claim of actual answer-quality PASS.

## Personal Use RC11 — Cycle121 / 0.11.21-dev

- Route substantive, multi-part questions through intent-relevant public evidence after FAQ, WooCommerce and native sizing. The generator receives a structured topic/intent/business-term frame, not a quoted buyer sentence or session transcript.
- Add a default-OFF administrator approval for the new sanitized-question contract. PII, numeric identifiers, OTP, order/payment details and unsafe inputs fail closed to native answers/WhatsApp. Existing counters, quotas, circuits and model selection are preserved.
- Improve RAG ranking for informative content and common Indonesian paraphrases; validate source relevance and coverage independently of answer word overlap. This remains a conservative local check, not a semantic-proof claim.
- Permit safe business behavior instructions mentioning price, stock or payment while continuing to block secret/PII and security-override instructions.
- Keep Groq 20B/120B, WooCommerce-first routing, private/public permissions and native sizing. Test Connection no longer requires switching public inference off.
- No provider request, privacy-contract activation, quota reset/increase, paid fallback or LIVE deployment during development. Actual model-answer quality awaits Owner UAT.

## Personal Use RC10 — Cycle120 / source0.11.20-dev
- Add explicit Groq20B/120B selector, retaining existing selection and shared encrypted key.
- Use selected model across generator/source-selector/connection and legacy Groq admin payloads, with documented existing API controls.
- Bind profile approval and quota validation to the chosen model; preserve all usage identities and limits, share Groq circuit protection, bind receipts to request model.
- Show active/request/test model and trusted usage/status in private diagnostics; retain raw-query/customer/key exclusions.
- Prepare synthetic two-model acceptance and actual Owner comparison fixtures. No actual inference, automatic120B switch, paid fallback or LIVE deployment.

## Personal Use RC9 — Cycle119 / source0.11.19-dev
- Route consultation, interpretation and compound business questions to authorized grounded Groq without a multi-topic/title-keyword prerequisite; retain deterministic FAQ/WooCommerce/sizing and ownership gates.
- Add intent-diverse body retrieval, inherited headings, focused evidence, general payment-policy support and native size language/follow-ups.
- Send explicitly reviewed administrator behavior separately below immutable security; validate exact evidence and bounded paraphrases, with no raw customer query/history/measurements outbound.
- Add private source/routing/token diagnostics, specific quota validation, explicit verified-preset explanation and payload-bounded atomic token reservations; never reset usage/circuit or automatically raise quotas.
- Package RC9 for Owner actual-model UAT. Development acceptance is synthetic only; RC8 Owner LIVE quality failed5/5. No provider request, deployment or commercial license work.

## Personal Use RC8 — Cycle118 / source0.11.18-dev
- Add local approved-content RAG with paragraph/table facts, public article/product-description eligibility, content fingerprints and immediate current-source validation.
- Add separately gated Groq grounded composition from reviewed public spans and server intent only; preserve native facts/ownership and fail closed on unsupported claims.
- Add scoped Instruksi & Perilaku AI controls, safe instruction compiler, ephemeral topic follow-ups across typed/button/quick-action FAQ, unknown/clarification policy.
- Centralize atomic request/token admission and explicit verified Groq operational preset; preserve existing accounting and grants, conservative usage reconciliation, anti-spam and 429/reset-header pauses, no retry or paid fallback.
- Validate synthetic provider/runtime/concurrency/mobile/forms/rollback; ship deterministic RC8 without real inference, quota reset or LIVE install.

## Personal Use RC7 — Cycle116 / source0.11.17-dev
- Show escaped buyer/Sandra bubbles, request typing state, guarded duplicate submits and cancellation of stale responses; retain locked widget geometry and standard WhatsApp URL.
- Add source-configured, validated local garment tables/adult-regular calculator with provenance, units/ranges/fit, category separation and scoped admin controls; no site hardcode or page-JS execution.
- Add bounded in-memory size/catalog follow-ups, native price/stock re-read and polite FAQ handling. Preserve ownership/privacy/numeric/provider/rate/quota/circuit gates; no raw query/history/measurements to provider.
- Validate actual existing WP/WC buyer runtime, desktop/mobile, synthetic selector, scoped settings preservation and RC6 rollback; package reproducible RC7 without actual inference or LIVE deployment.

## Personal Use RC6 — Cycle114 / source 0.11.16-dev
- Finalize Owner-patched buyer WhatsApp simplification: remove optional FAQ-summary checkbox and click-time URL rewriting; use only the administrator-configured standard message.
- Preserve local FAQ answers/history/clear, quick actions, separate review consent and privacy notice. AI, customer verification/security, settings/vault, locked CSS/icons unchanged from RC5.
- Verify exact HEAD source, targeted lint/FAQ/visibility, actual desktop/mobile WhatsApp invariance, RC5 upgrade/rollback and QA restoration; package deterministic RC6. No actual provider request, budget reset or LIVE install.

## Personal Use RC5 — Cycle112 / source 0.11.15-dev
- Move operational AI permission to administrator-owned independent private/public switches, default OFF; separate Test Connection authorization and customer-data consent policy. Preserve existing configuration, vault, budget and circuit.
- Remove per-question operational consent from buyer and Private Pilot. Share automatic greeting/FAQ/WooCommerce/KB/source-selection/WhatsApp routing, with diagnostics confined to administration and locked widget styling retained.
- Keep official excerpts authoritative, provider payload minimized to approved matched vocabulary/titles, ownership verification unchanged, selected verified free provider only, no automatic fallback/retry or paid lane.
- Validate actual existing WordPress/WooCommerce HTTPS private/public synthetic chat, 320/360/390/1440 Chromium, last-slot/exhausted-budget fallback, scoped settings preservation, RC4 rollback and full QA restoration. No real AI request, public deployment or quota reset.

## Personal Use RC4 — Cycle110 / source 0.11.14-dev
- Replace the JSON-only Private Pilot with conversational Sandra bubbles, greeting, FAQ/quick actions, native product prices/stock, send/clear and WhatsApp handover. Mount the unchanged locked widget CSS privately; public widget source stays untouched.
- Establish private execution only through authenticated manage_options + HTTPS + same-origin AJAX + nonce. Reuse production retrieval, response, router and provider selection without requiring or modifying public enable flags.
- Keep local greeting/FAQ/catalog first. Use explicit per-turn consent for ambiguous source selection, verified provider/model/key/privacy/no-cost, shared atomic rate/budget/circuit and bounded minimized source-index requests. No private fallback or retry; no generative claim, raw chat/PII/order sharing or order ownership bypass.
- Prove two actual WordPress source-selection invocations using synthetic HTTP transport and isolated disposable SQL accounting; preserve original budget3/3 and circuits. Record actual desktop/320/360/390 Chromium conversation and security acceptance, upgrade/rollback and restoration.
- Build RC4 for review only. No actual provider request, LIVE deployment, additional cost, public activation or changes to other admin pages/plugins/hosting.

## Personal Use RC3 — Cycle 108 / source 0.11.13-dev
- Replace everyday administration with nine focused Indonesian pages, responsive navigation and actual-readiness five-stage setup guidance; keep commercial licensing hidden and deferred.
- Give Groq and OpenRouter separate saved-key / connection status, provider-bound configuration and save, delete and Test Connection controls; provide actionable sanitized gate denials. Retain legacy provider credentials and advanced URLs without guessing key identity.
- Merge allowlisted section fields into current settings under a short database lock; scope absent checkboxes, preserve unknown legacy values and retain unrelated settings, ciphertext, counters and circuits.
- Add friendly FAQ / Quick Action row editors and titled Knowledge Base checkboxes as progressive enhancements over existing storage. Keep customer Sandra Visual Baseline V1 unchanged.
- Package RC3 for Owner visual review only. No actual provider request, budget reset, merge or LIVE deployment.

## Personal Use RC2 — Cycle 106 / source 0.11.12-dev
- Add standalone provider/model/key/fallback controls with Groq Free First, separately gated OpenRouter :free fallback, explicit privacy/no-cost checks and budget-bounded synthetic Test Connection; public inference remains OFF.
- Store credentials as provider-bound AES-256-GCM in a separate non-autoload option; add masked status, replace/delete, tombstone compatibility for legacy server constants, capability and nonce checks.
- Add HTTPS, administrator-only, nonce-protected, no-store Private Pilot for deterministic FAQ/KB, native catalog and WhatsApp status. Keep order/guest/tracking journeys on verified ownership routes and synthetic QA fixtures.
- Move guest/order/shipment gates and mapping into plugin settings; auto-select source-verified AgenWebsite 9.3.0 metadata only after explicit verification. No additional courier service or polling.
- Pass 40 workflow PHP programs/693 assertions, 19 admin-settings assertions and 59 actual isolated QA/restoration checks; no provider/email/courier request. Preserve Sandra Visual Baseline V1 and commercial-license deferral.


## Personal Use RC1 — Cycle103 / source 0.11.11-dev
- Package the exact Cycle102 source for personal use; commercial licensing deferred and cosmetic WPCS remediation stopped. No product source changes in this release cycle.
- Accept the source-verified AgenWebsite9.3.0 native metadata selector on real isolated WooCommerce synthetic orders, ownership and intercepted guest OTP/replay; no carrier API/polling/webhook. Vendor version simulated, actual vendor runtime not certified.
- Record 12 targeted commands/92 assertions and 41 runtime + 5 orchestrator checks PASS, exact package/restoration and immutable checksum/rollback. Reuse prior Groq/visual/HPOS/concurrency evidence; no new API request or budget/circuit reset. Public inference and paid fallback remain OFF.

## 0.11.11-dev — Cycle101–102 native personal-use candidate
- Auto-select verified AgenWebsite9.3.0 contract only with empty mapping fields and existing shipment/verification gates; preserve explicit/custom mappings and configured courier metadata.
- Prepare isolated synthetic runtime acceptance runner with outbound/mail deny and cleanup/restoration.

## 0.11.10-dev — Cycle100 native tracking metadata
- Read verified vendor AWB/courier and allowlisted stored shipment state via WooCommerce CRUD after ownership verification; suppress stale state for conflicting/manual AWB.
- Use source-derived JNE/POS links, verified metadata or authenticated native order page; never invent guest URLs or expose an order key. No vendor source bundled.

## 0.11.9-dev — Cycle98 guarded structural standards remediation
- Add conventional braces/array syntax and explicitly public access on197 previously implicit-public methods, in small batches with normalized AST identity and impacted regression.
- Add process-local audit AST guard and positive/negative checks; preserve SQL/gates/markup/access/call order and reject unexpected changes. No runtime AST dependency.
- Reduce full WPCS to556errors/79warnings without exclusions or false-positive suppression; retain119 dispositions and classify residual conventions/documentation/protocol advice.
- Verify exact final package on existing QA and restore original state/budget/circuit. Preserve public/paid OFF, locked design and Studio; no actual API/mail/key/customer data.

## 0.11.8-dev — Cycle97 automatic controlled standards formatting
- Complete eleven3-file whitespace/spacing batches across33 PHP files with exact executable/literal token identity and scoped regression after each batch.
- Preserve approved visual design: CSS/JS untouched; renderer/settings/icons PHP formatting only with identical control-flow and markup literals; no Studio change.
- Make ZIP version parsing tolerate standard define whitespace. Verify exact package load/native smoke/restoration; retain public/paid OFF and real budget/circuit.
- Reduce WPCS to2,003errors/97warnings without suppression; retain security dispositions and explicit standards/compatibility gaps.

## 0.11.7-dev — Cycle96 automatic SQL/locking standards remediation
- Apply two controlled3-file whitespace batches with executable-token/literal identity proof; keep atomic SQL/lease/rate/OTP/schema algorithms unchanged.
- Run only affected SQL/lock regression and minimal exact-package runtime smoke/restoration, reusing valid prior provider/auth/browser/concurrency evidence.
- Reduce WPCS to9,575errors/407warnings without suppression; preserve119 dispositions, public/paid OFF, real budget/circuit and locked visual/Studio baseline.

## 0.11.6-dev — Cycle95 security/DB audit and remediation
- Review all119 security/database findings with source-flow evidence, retaining intentional SQL and false positives in the scanner report without blanket exclusions.
- Harden opaque credentials with strict type/printable ASCII/size checks before reservation/transport; normalize bounded server-peer IP identities and reject malformed Origin before nonce responses.
- Apply three controlled whitespace batches with executable-token identity proofs and affected regression; preserve locked visual/Studio source.
- Verify exact candidate on existing QA with synthetic OTP/ownership/REST/provider-denial fixtures and restoration, preserving budget/circuit/public-off gates. Record WPCS reduction and remaining failure; package/checkpoint updated.

## 0.11.5-dev — Cycle94 final integration closure
- Wire the existing public knowledge callback and consent readiness to separately gated Groq; all runtime/public defaults stay OFF. Keep native resolution first and strict source-only context, request/token/rate/budget/circuit guards; no alternate provider fallback.
- Add offline signed site-bound license candidate verification using an explicit pinned public key, strict canonical bounded payload, expiry and schema validation. No issuer, activation, remote call, persistence or enforcement.
- Add synthetic public callback/transport regression and license signature fixtures; reuse prior runtime/visual evidence.
- Execute full WPCS and compatibility scans with isolated locked tooling; record standards failure, security/DB triage and compatibility gaps without source suppression or mass formatting. Document authoritative AgenWebsite review and unresolved metadata contract.

## 0.11.4-dev — Cycle93 controlled Groq customer KB intelligence
- Resolve native FAQ/exact title/unique KB relevance before any provider gate/reservation; reuse grounded response engine for controlled Groq title selection.
- Require dedicated admin/TLS/privacy/no-cost/test/consent gates and explicit injected transport; no default/public customer HTTP route. Send bounded matched vocabulary and approved public titles only, never raw question/excerpt/order/PII.
- Fix approved-page boundary by excluding unexpected query results outside allowlisted IDs. Reject blank, instruction-like, ungrounded and private input; hand over to configured WhatsApp without inventing a target.
- Fixed free model, low reasoning/no reasoning output,1536-byte input/128-token completion ceiling, conservative rates, existing daily/monthly caps and shared circuit; no retry or paid fallback.
- Customer fixtures and native WordPress denial checks without actual API/key/quota/provisioning; Visual Baseline V1 unchanged, public inference OFF.

## 0.11.3-dev — Cycle 92 locked visual polish
- Preserve Owner-approved Sandra Visual Baseline V1: colors, position, launcher50×50/radius14/offset15 and existing functions.
- Replace missing-font launcher glyph with local WordPress chat vector, retain configured avatar support, and use an accessible36×36 header WhatsApp icon; no new Sandra logo.
- Stack mobile order fields; constrain outer panel sizing to visible viewport/safe insets and keep header/input reachable while secondary content scrolls; reveal the focused order field after viewport changes.
- Apply85px mobile clearance only on documented editor=1 context, preserve purchase/admin/page restrictions, leave Studio source untouched.
- Targeted local/browser checks, before/after screenshots and immutable ZIP; no Groq retest, public inference OFF, actual Studio/physical-device compatibility still requires acceptance.

## 0.11.2-dev — Cycle 88 Groq WordPress integration
- Consolidate Cycle 87's gated Writer Free First candidates; add official WordPress safe HTTP as the default transport only for verified Groq admin QA.
- Set Groq reasoning_effort low and include_reasoning false; retain fixed model, synthetic titles/vocabulary, strict parser, 128 completion-token ceiling, two-step plan, existing budgets and five-minute circuits.
- Add offline official-helper/gate/grounding/failure tests. One authorized actual WordPress attempt failed with WP_Error/no HTTP status; no retry or unverified fallback. Keep real budget reservation and public inference OFF.
- Cloudflare remains injected-only and all other providers unverified/OFF in runtime. No key copying, quota/curl reprobe or LIVE deployment.

## 0.11.1-dev — Cycle 86 runtime correction
- Fix a shared fixed-window/calendar-month rate race: reserve admitted slots with a conditional atomic SQL increment instead of reading a counter another connection can advance.
- Eight simultaneous connections now receive exactly three fixed-window and two monthly slots; OTP still discloses once and tracking grants one lease.
- Reuse Cycle 84 and Cycle 85 theme/TLS/cookie/privacy/upgrade/rollback evidence. Validate the corrected package and restore the original complete QA database/package.
- Keep provider/courier/commercial-license gates closed; release remains NO-GO. WPCS and persistent object cache are unavailable in this runtime.

## 0.11.0-dev — Cycle 83 functional closure milestone
- Integrate the grounded response engine with a shared default-off router, injected synthetic provider evidence, bounded fallback, circuits and budget reservations.
- Add an internal carrier adapter engine with finally-based lease release, serialized DB lock acquisition/store, delivered history protection and cached order snapshots.
- Deny login order access before schema readiness, cap filtered Woo results, repair stale schema markers under an expiring installer lease and reject database downgrades.
- Add default-off trusted license adapter inspection with website binding and bounded results; activation, issuance and commercial lifecycle remain pending Owner.
- Audit and harden provider privacy/cost gates; consolidate offline regression evidence and reproducible standalone QA packaging.


## 0.10.57-dev — Cycle 82
- Add a read-only admin preview of the selected provider QA route, missing keys and open circuits without requests or budget reservations.

## 0.10.56-dev — Cycle 81
- Normalize case and whitespace when comparing candidate Knowledge Base titles so visually equivalent labels abstain before provider reservation.

## 0.10.55-dev — Cycle 80
- Abstain locally when candidate Knowledge Base titles are duplicated, before reserving provider budget; the shared adapter revalidates the input.

## 0.10.54-dev — Cycle 79
- Route consent-gated Knowledge Base title selection through the shared OpenRouter adapter, retaining bounded input, strict response parsing, privacy/zero-price request options, rate reservations, and circuit handling.
- Public inference remains OFF until independent provider privacy and no-cost gates are verified.

## 0.10.53-dev — Cycle 78
- Search beyond the initial Knowledge Base title list through a bounded, admin-only, nonce-protected page search.

## 0.10.52-dev — Cycle 77
- Enforce the shared 160-character UTF-8 input limit for Knowledge Base and product search while rejecting invalid UTF-8 and oversized byte strings.

## 0.10.51-dev — Cycle 76
- Declare WooCommerce HPOS compatibility through FeaturesUtil; order access uses WooCommerce CRUD APIs and runtime HPOS acceptance remains pending.

## 0.10.50-dev — Cycle 75
- Add a safe, separately configurable mobile side offset and reflect it in the widget and admin preview.

## 0.10.49-dev — Cycle 74
- Show the five-minute guest OTP expiry and provide a reset path to enter another order after an incorrect or expired attempt.

## 0.10.48-dev — Cycle 73
- Keep the mobile widget aligned to the visual viewport when the on-screen keyboard changes its height or offset.

## 0.10.47-dev — Cycle 72
- Add an admin Knowledge Base page picker with published page titles, a bounded list and a 30-page selection cap.

## 0.10.46-dev — Cycle 71
- Preserve Unicode letters and numbers in Knowledge Base query and source tokenization, with a safe ASCII fallback for invalid UTF-8.

## 0.10.45-dev — Cycle 70
- Reuse strict shared Chat Completions parsing for the gated Knowledge Base title ranker, including tool-call rejection.

## 0.10.44-dev — Cycle 69
- Promote tracking snapshots to terminal delivered when normalized history contains a delivered event, preserving delivered-state protection.

## 0.10.43-dev — Cycle 68
- Share strict OpenAI Chat Completions-compatible response parsing; reject tool calls and unknown response fields.

## 0.10.42-dev — Cycle 67
- Return bounded WooCommerce variation labels and public taxonomy term names instead of internal attribute keys and term slugs.

## 0.10.41-dev — Cycle 66
- Move the Conversation Review retention control into the Privacy admin section; its storage/cleanup behavior is unchanged.

## 0.10.40-dev — Cycle 65
- Require one completed assistant choice, no refusal, and a bounded grounded selection from the OpenRouter QA adapter.

## 0.10.39-dev — Cycle 64
- Show effective tracking QA budget configuration and UTC caps beside shipment settings without order access or external requests.

## 0.10.38-dev — Cycle 63
- Localize displayed cached tracking event timestamps to the selected widget language and visitor locale.

## 0.10.37-dev — Cycle 62
- Normalize the local license-foundation site identity and reject credential/query-bearing home URLs; issuance and commercial terms remain pending.

## 0.10.36-dev — Cycle 61
- Enforce tracking monthly budgets on UTC calendar-month boundaries with atomic rate reservations.

## 0.10.35-dev — Cycle 60
- Require one normally completed Gemini model candidate and one bounded non-thought part for grounded synthetic QA.

## 0.10.34-dev — Cycle 59
- Reject sanitized-empty and overlong native catalog queries before running WooCommerce product search.

## 0.10.33-dev — Cycle 58
- Apply shortened positive conversation-review retention immediately when settings are saved.

## 0.10.32-dev — Cycle 57
- Group admin settings by feature and keep AI/provider/tracking safety states adjacent to their controls.

## 0.10.31-dev — Cycle 56
- Require one normally completed assistant response with no refusal before the gated Knowledge Base ranker accepts a grounded index.

## 0.10.30-dev — Cycle 55
- Reject cache and delivered-state writes from a tracking refresh lease after its expiry.

## 0.10.29-dev — Cycle 54
- Require one normally completed assistant response with no refusal and a bounded grounded selection in OpenAI-compatible synthetic QA.

## 0.10.28-dev — Cycle 53
- Abstain when a query matches content outside the bounded Knowledge Base excerpt scan instead of returning an unrelated opening passage; retain exact-title and no-query previews.

## 0.10.27-dev — Cycle 52
- Bound product and variation display text without emitting a partial UTF-8 character at the byte limit.

## 0.10.26-dev — Cycle 51
- Align Knowledge Base readiness with source serving by requiring a usable same-origin permalink in addition to public/unprotected page status.
- Add synthetic positive/negative readiness cases for permalink filters.

## 0.10.25-dev — Cycle 50
- Localize recognized statuses in the logged-in customer's recent-order suggestions.
- Render unsupported/custom status values as a generic Unknown label, matching the normalized order snapshot behavior.

## 0.10.24-dev — Cycle 49
- Validate and deduplicate normalized cached tracking events, sort by occurrence time, and retain the ten newest within a bounded input scan.
- Preserve existing delivered-state persistence, cache TTL, lease and budget guards; no carrier integration or mapping is added.

## 0.10.23-dev — Cycle 48
- Hide the manual Conversation Review intake form when retention is zero and reject direct POST attempts under the same condition.
- Preserve existing delete/read cleanup and require positive retention before a review record can be stored.

## 0.10.22-dev — Cycle 47
- Guard AI usage counts and aggregate analytics reads/writes while the plugin schema is unready; admin screens now show zero without querying missing tables.
- Add a synthetic schema-readiness fixture and CI smoke step.

## 0.10.21-dev — Cycle 46
- Run privacy cleanup when the settings option is saved with zero conversation retention, instead of waiting for WP-Cron or the review screen to be opened.
- Preserve the shared cleanup path for conversation, manual review, expired OTP and expired rate-limit rows.

## 0.10.20-dev — Cycle 45
- Show escaped title, storefront link and local excerpt for currently usable approved Knowledge Base pages in the admin source screen, without provider/network calls.
- Recheck filtered page permalinks at source use and omit any source URL that resolves outside the storefront origin.

## 0.10.19-dev — Cycle 44
- Search up to 12,000 characters from each approved page so relevant content beyond the opening excerpt can match.
- Return a bounded, query-relevant sentence as the grounded excerpt; strip internal search context from the REST result and provider ranking payload.

## 0.10.18-dev — Cycle 43
- Add a same-origin, nonce-protected list of up to five recent logged-in customer orders through WooCommerce CRUD queries, with customer ownership rechecked and only order ID/status fields returned.
- Add accessible datalist suggestions while preserving manual order-number lookup when the list is empty or unavailable.

## 0.10.17-dev — Cycle 42
- Require per-question public-AI consent before the gated Knowledge Base title ranker can run; show scope disclosure only when provider/privacy/no-cost gates are satisfied.
- Reset consent after the request and verify unconsented ambiguity does not call the ranker.

## 0.10.16-dev — Cycle 41
- Synchronize standalone plugin readme stable tag, QA status and recent changelog with source and package gates.

## 0.10.15-dev — Cycle 40
- Added a no-request Gemini readiness status to admin settings, using the same provider-test, model/key, admin and explicit no-cost gates as the Router.
- Reused the readiness helper in the admin test handler and cross-provider Router plan to prevent gate drift.

## 0.10.14-dev — Cycle 39
- Order snapshots now distinguish a positive WooCommerce refund total as `partially_refunded` without exposing the amount; fully refunded and unknown states keep their existing handling.
- Localized the partial-refund status in the customer widget and added a synthetic order snapshot case.

## 0.10.13-dev — Cycle 38
- Require the explicit `SANRO_AI_GEMINI_NO_COST_VERIFIED` gate in Gemini adapter, admin test and cross-provider router because Gemini requests do not support a hard zero-price cap.
- Added synthetic tests proving denial before transport without verification and bounded fixture behavior when explicitly verified.

## 0.10.12-dev — Cycle 37
- Select a black or white foreground for the configured widget accent based on WCAG relative luminance, improving contrast on the launcher, panel header, and action buttons.
- Match the local admin preview foreground to the storefront widget and cover dark, light, midtone and invalid-color cases.

## 0.10.11-dev — Cycle 36
- Public Knowledge Base AI ranking now requires separate explicit provider privacy and zero-cost verification constants in addition to the existing public-QA opt-in.
- Admin settings show public-inference gate readiness without making a provider request; public inference remains OFF until all gates are independently verified.

## 0.10.10-dev — Cycle 35
- Show whether the OpenAI-compatible admin synthetic QA gate is ready without making a provider request.
- Record the OpenAI-compatible successful test event in bounded admin diagnostics; readiness and logging are covered by synthetic tests.

## 0.10.9-dev — Cycle 34
- Restrict native catalog product links to the storefront origin; filtered external permalinks are omitted.
- Normalize WooCommerce order status output to the supported core status set and hide unknown/custom status strings as unavailable.

## 0.10.8-dev — Cycle 33
- Rank matching approved Knowledge Base pages by title relevance before limiting the candidate set.
- Deterministically return only a clear title-relevance winner; equal/weak matches continue to abstain or use the existing bounded grounded ranker.

## 0.10.7-dev — Cycle 32
- Registered the OpenAI-compatible adapter as an optional, bounded admin synthetic-QA fallback with explicit model, injected transport, capability, provider-test, and no-cost verification gates.
- Kept customer inference unwired and disabled by default; added admin configuration and router-plan fixtures.

## 0.10.6-dev — Cycle 31
- Dashboard readiness now distinguishes configured Knowledge Base IDs from published, unprotected pages available to source lookup.
- Added a bounded ID-only public-page readiness query.

## 0.10.5-dev — Cycle 30
- WooCommerce product search now includes `search` visibility and excludes only `exclude-from-search` products.
- Bounds and strips markup from product/variation display text, validates stock state, and localizes the Studio estimate limits message.

## 0.10.4-dev — Cycle 29
- Added a local normalized tracking cache with bounded history/TTL, atomic expiring refresh lease, per-order rate limit, daily/monthly budget gates and 90-day delivered-state protection.
- Serves a cached normalized tracking snapshot alongside verified order metadata; no carrier API or metadata mapping is enabled.

## 0.10.3-dev — Cycle 28
- Added a fixed-endpoint OpenAI-compatible adapter for synthetic source-selection tests; it requires injected transport and is not registered for public inference.

## 0.10.2-dev — Cycle 26
- Setting review retention to zero now purges saved conversation and manual review records on cleanup.

## 0.10.1-dev — Cycle 25
- Localizes widget support and close-button accessibility labels with the selected Indonesian/English interface language.

## 0.10.0-dev — Cycle 24
- Reads at most 20 published child variations from WordPress instead of loading the entire child ID list first.

## 0.9.9-dev — Cycle 23
- Revalidates/canonicalizes saved WhatsApp phone and message settings whenever a handover URL is built.

## 0.9.8-dev — Cycle 22
- Added optional local browser language detection for Indonesian/English widget interface labels.

## 0.9.7-dev — Cycle 21
- Clearing local FAQ history also withdraws WhatsApp summary consent and restores the original handover URL.

## 0.9.6-dev — Cycle 20
- Added opt-in WhatsApp handover summary containing only the public FAQs viewed in the current tab session.
- Summary requires a separate unchecked-by-default consent; free-text chat and order details are never included.

## 0.9.5-dev — Cycle 19
- Corrected admin preview parity: the mobile vertical offset no longer changes the horizontal placement preview.

## 0.9.4-dev — Cycle 18
- Added configured FAQ quick actions that answer locally without a KB or AI request.
- Added weighted V1 implementation/runtime acceptance matrix and isolated QA installation guide.
- Fixed development ZIP naming to derive the package version from the plugin source.

## 0.9.3-dev — Cycle 17
- Added dashboard setup-readiness summary for WhatsApp, manual FAQs, and approved Knowledge Base pages.
- Added a WooCommerce variation scan/filtering fixture.

## 0.9.2-dev — Cycles 14–16
- Added conservative approved-page excerpt retrieval, privacy-constrained synthetic provider QA, admin preview, KB query bounds, and related local fixtures.

## Personal Use RC13 — Cycle123 / 0.11.23-dev

- Index complete semantic WordPress blocks with heading context, intact lists and table headers; use bounded local BM25, intent/completeness ranking, RRF and per-source diversity. This is not embedding-based retrieval.
- Preserve query clause ordering and comparison/condition/sequence as a minimized, sanitized frame. Raw buyer query, transcript, PII, OTP and transaction data remain local; the existing outbound approval is unchanged.
- Generate claim-to-source structured answers supporting multiple evidence references; remove exact-word echo as the acceptance rule. Critical/qualified claims need separate explicitly approved verifier or are withheld.
- Separate quality rejection from provider circuit; only provider transport, HTTP429 and server failures affect the shared transport circuit. No retry loop.
- Require fresh, policy-versioned administrator approval for automatic KB categories. Legacy source selection does not silently expand consent.
- Add isolated, one-fixture actual-provider evaluation harness with explicit opt-in; it was not run. Synthetic acceptance is not model-quality acceptance.
