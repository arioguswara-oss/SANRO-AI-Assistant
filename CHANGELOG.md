Warning: truncated output (original token count: 8273)
Total output lines: 371

# Changelog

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
-…5273 tokens truncated…show scope disclosure only when provider/privacy/no-cost gates are satisfied.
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
