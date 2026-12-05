# SANRO AI Assistant

Cycle116 Personal Use RC7 (0.11.17-dev): two-way buyer bubbles, typing state and official-source native sizing with bounded follow-ups. **RC7 READY for Owner buyer review after separately authorized upgrade**; LIVE remains RC6. [Actual preview/evidence](docs/evidence/cycle-116/README.md),[release](docs/releases/personal-use-rc7.md),[checkpoint](docs/checkpoints/native-cycle-116.md),[sizing configuration](docs/configuration-sizing.md),[rollback](docs/releases/personal-use-rc7-rollback.md). No actual provider request or LIVE deployment.

Standalone WordPress & WooCommerce customer service plugin. Slug: `sanro-ai-assistant`. Target V1.0.0; initial development V0.1.0-dev. First deployment candidate: KaosCetak.id (staging first).

## Historical milestone — Personal Use RC2 / Cycle106

**RC READY** — V0.11.12-dev personal-use candidate. Standalone provider and credential controls, default-off free-only fallback gates, secure credential vault and HTTPS administrator-only Private Pilot are included. Visual Sandra V1 remains locked; commercial licensing is deferred. Public inference, widget, provider test, guest/order and shipment gates remain OFF by default.

40 PHP workflow tests/693 assertions, 19 settings-section assertions and 59 isolated WordPress/WooCommerce candidate/restoration checks PASS. The synthetic runtime preserved a Sandra-shaped config, ownership/OTP/order metadata, and credential masking/encryption; original QA package/configuration was restored, with usage 3/3 and circuit unchanged. No real provider, email or courier request. QA used synthetic settings (14 KB IDs, 7 FAQ, 4 actions, WhatsApp); LIVE settings were not read or modified. AgenWebsite 9.3.0 was simulated because its plugin is absent in QA. [RC2 package and limits](docs/releases/personal-use-rc2.md), [Cycle106 checkpoint](docs/checkpoints/native-cycle-106.md), [rollback](docs/releases/personal-use-rc2-rollback.md), [evidence](docs/acceptance-cycle-106.md). ZIP: `dist/sanro-ai-assistant-0.11.12-dev-personal-use-rc2.zip`; SHA-256: `c040c662b0259b57340fe42facdb9923fd20a764efcc24091e58a7e5af181479`. Historical commercial-scope estimate89.15% remains separate from personal-use RC acceptance.
## Scope V1
- Floating responsive chat, minimized icon bottom right, expand/minimize without losing session, no automatic popup by default; configurable page visibility, name, avatar, colors, greeting, tone, language and optional language detection.
- Configurable quick actions (FAQ, AI question, direct action/link), WhatsApp human handover via wa.me, configurable number and message; optional sanitized conversation summary with consent.
- Knowledge Base from approved WordPress content and manual FAQs; WooCommerce products, prices, variations and stock as authoritative live data. Unanswered questions reviewed by admin before adding answers. Conversation dashboard, retention configurable (proposed 30 days).
- WooCommerce native CRUD/HPOS read-only integration. Pending/on-hold/processing/completed/cancelled/failed/refunded mapping; processing indicates processing, completed with shipment evidence indicates sent. No separate production workflow. Read shipment metadata, carrier, tracking link and history if available; configurable mapping. Never invent tracking data.
- Guest order lookup without account registration; verify ownership before disclosing order-specific data, using signed order link or email OTP; logged-in users only their own orders. Order number alone is not authentication. No transaction writes, refunds, discounts or cancellations by AI.
- Optional external tracking module, default OFF, BYOK. No mandatory carrier API/webhook. Only verified store shipments; cache per carrier/resi (proposed 12h), no polling, no customer forced refresh, atomic deduplication, stop refreshing delivered parcels, daily request and monthly budget caps (proposed 100/day and Rp50,000/month, configurable). Fall back to WooCommerce data/link.
- AI router: OpenRouter, Gemini, OpenAI-compatible adapter initially proposed; configurable provider/model/key, fallback, connection test. FAQ and deterministic WooCommerce actions first, AI only when necessary. Strict business context default ON; configurable refusal, no unrelated answers or invented data. Rate limits, message size limits, anti-spam, usage metrics, request/token caps, bounded fallback; protect credentials server-side and minimize personal data sent to providers. FAQ/order/WhatsApp remain available when AI unavailable.
- One plugin ZIP, modular architecture, one license per WordPress site, BYOK separate from license, no Hermes dependency. License server, migration and outage policy to be specified; staging test license proposed.

## Development policy
Development First; one integration branch `develop` after initialization; max five related tasks per cycle. Targeted lint/security/runtime tests during development; comprehensive audit near 90%. Staging only; merge and production require explicit owner approval. No Codex/Hermes execution without owner authorization. Keep secrets and customer data out of public repository.

## Initial checkpoint — 2026-11-27
Implementation baseline: 0%. Documentation only; no plugin code, tests, deployment or release yet. Pending: verify shipment metadata, provider APIs/pricing, license infrastructure and guest verification UX. Proposed defaults above are subject to owner confirmation.

## First development cycle
1. Initialize plugin skeleton and integration branch.
2. Establish checkpoint and progress ledger.
3. Admin settings and identity/language.
4. Responsive floating widget, shortcuts and WhatsApp handover.
5. Knowledge Base and basic WooCommerce read-only integration.

## Current checkpoint — 2026-12-02
- Historical snapshot from this date; later cycle entries below supersede its implementation percentage and runtime status.
- Pre-development UI/UX PoC: **OWNER ACCEPTED / LOCKED** — Aksita AI + Click to Chat, temporary integration reference V1.3 (benchmark revision 3).
- [Locked UX and integration benchmark](docs/benchmarks/aksita-widget-v1.md): One Widget, Two Services, Own AI Resources. Apply during existing admin settings and responsive widget tasks; neither reference application is a SANRO runtime dependency.
- Native plugin implementation: **0%**, pending. Next: first development cycle above, starting with native skeleton and checkpoint ledger. The `develop` integration branch already exists.
- Owner evidence and limitations are documented in the benchmark; native staging acceptance and final release remain pending. Documentation only; no merge or deployment.

## Current checkpoint — 2026-12-03
Native development cycle 01 candidate: [checkpoint](docs/checkpoints/native-cycle-01.md). Development plugin source is in `sanro-ai-assistant/`. Widget, native catalog, public FAQ, and admin-only synthetic OpenRouter adapter foundation added. Historical 0% entries above are prior baselines, not current implementation status. Targeted CI added; runtime acceptance remains pending. No production deployment or release.

## Current checkpoint — native cycle 02
Development candidate V0.2.0-dev: gated customer OTP flow and approved WordPress page lookup, with widget integration. See [checkpoint](docs/checkpoints/native-cycle-02.md). Guest QA requires explicit server constant and HTTPS; do not enable before schema installation and QA. No release or production authorization.

## Current checkpoint — native cycle 03
V0.3.0-dev adds Studio-aware catalog prices, bounded regular variation output and native tariff estimate endpoint. See [cycle 03](docs/checkpoints/native-cycle-03.md). No production release.

## Current checkpoint — native cycle 04
V0.4.0-dev: corrected settings parse defect, widget Studio estimate and regular variations, tab-local approved FAQ persistence, admin-only free-model priority/circuit/usage caps. [Cycle 04](docs/checkpoints/native-cycle-04.md). No production or public AI inference.

## Current checkpoint — native cycle 05
V0.5.0-dev: modular admin, native same-site URL approval, synthetic grounding test, opt-in aggregate analytics, gated ZIP build script. [Cycle 05](docs/checkpoints/native-cycle-05.md). No public AI, release or deployment.

## Current checkpoint — native cycle 06
V0.6.0-dev adds conservative lexical retrieval, source-selection response interface, gated Gemini synthetic QA adapter, admin-curated review and site license foundation. [Cycle 06](docs/checkpoints/native-cycle-06.md). Public inference and license activation remain OFF.

## Current checkpoint — native cycle 09
V0.7.0-dev: default-OFF grounded public AI QA, verified-order shipment mapping QA and widget history clearing. [Cycle 09](docs/checkpoints/native-cycle-09.md). 77/77 isolated tests PASS; no production readiness.

## Current checkpoint — native cycle 10
V0.8.0-dev: configurable widget experience, strict scope and optional review retention. [Cycle 10](docs/checkpoints/native-cycle-10.md). 91/91 isolated assertions PASS; production NO-GO.

## Current checkpoint — native cycle 11
V0.9.0-dev: consented KB review capture, scheduled cleanup, logged-in owned-order QA and synthetic cross-provider plan. [Cycle 11](docs/checkpoints/native-cycle-11.md). 113/113 isolated assertions PASS; production NO-GO.

## Current checkpoint — native cycle 12
V0.9.1-dev: schema migration, tracking link and OTP lifecycle tests. [Cycle 12](docs/checkpoints/native-cycle-12.md). 142/142 isolated assertions PASS; production NO-GO.

## Current checkpoint — native cycle 13
Cycle 13 Task 1 runtime inventory is complete; runtime readiness for integration tasks is blocked in the available isolated environment. MariaDB, Node, Chromium and Playwright are present, but PHP MySQL extensions and a project-local WordPress/WooCommerce runtime are unavailable; Docker access is denied and package download cannot resolve Ubuntu mirrors. No plugin source/runtime tests were changed or run. See [Cycle 13 checkpoint](docs/checkpoints/native-cycle-13.md). Development remains authorized; release and production remain NO-GO.

## Current checkpoint — native cycle 14
Development candidate **V0.9.2-dev** adds privacy-constrained OpenRouter synthetic QA requests, approved-page excerpt keyword retrieval, and a local desktop/mobile widget settings preview. Targeted PHP, Node, and synthetic smoke checks pass. Browser rendering and WordPress/WooCommerce runtime acceptance remain BLOCKED; see [Cycle 14 checkpoint](docs/checkpoints/native-cycle-14.md). This is not a release candidate or production approval.

## Current checkpoint — native cycle 15
Widget FAQ answers remain available when consent/review storage fails, and browser session history stores short fingerprints instead of FAQ text. Added synthetic AI router budget/fallback and tracking metadata smoke tests. Targeted tests pass; no provider, customer or WooCommerce runtime request was made. Runtime acceptance remains BLOCKED; see [Cycle 15 checkpoint](docs/checkpoints/native-cycle-15.md).

## Current checkpoint — native cycle 16
Admin preview assets are capability/page gated, KB approved-page reads use one bounded ordered query, and desktop/mobile offsets preview the same sanitized ranges as saved settings. Targeted PHP and Node smoke checks pass; WordPress runtime acceptance remains BLOCKED. See [Cycle 16 checkpoint](docs/checkpoints/native-cycle-16.md).

## Current checkpoint — native cycle 17
Development candidate **V0.9.3-dev** adds an admin setup-readiness summary for WhatsApp, manual FAQs, and approved KB pages, plus fixture coverage for variable-product filtering and the 20-child scan limit. New targeted PHP/Node checks pass. Runtime acceptance remains **BLOCKED**; no release or production readiness is claimed. See [Cycle 17 checkpoint](docs/checkpoints/native-cycle-17.md).

## Current checkpoint — native cycle 18
Development QA build **V0.9.4-dev** adds local FAQ quick actions. A transparent weighted matrix estimates implementation completion at 62.4% (62% rounded); runtime acceptance remains BLOCKED with zero runtime gates verified. The [QA install guide](docs/install-qa.md), [feature matrix](docs/feature-matrix-v1.md), package SHA-256 and limitations are recorded in [Cycle 18 checkpoint](docs/checkpoints/native-cycle-18.md). This is not a release candidate or production approval.

## Current checkpoint — native cycle 19
Development QA build **V0.9.5-dev** corrects admin preview parity between mobile vertical offset and horizontal placement. Weighted implementation completion is **63.0%**; runtime acceptance remains **BLOCKED**. See [Cycle 19 checkpoint](docs/checkpoints/native-cycle-19.md) for updated QA ZIP, SHA-256, evidence and blockers.

## Current checkpoint — native cycle 20
Development QA build **V0.9.6-dev** supports an unchecked-by-default, FAQ-only summary for WhatsApp handover after separate consent. Free-text chat and order details are excluded. Weighted implementation completion is **63.4%**; runtime acceptance remains **BLOCKED**. See [Cycle 20 checkpoint](docs/checkpoints/native-cycle-20.md) for evidence, package SHA-256 and remaining blockers.

## Current checkpoint — native cycle 21
Development QA build **V0.9.7-dev** now clears WhatsApp summary consent and restores the original URL when local FAQ history is erased. Weighted implementation completion is **63.8%** (64% rounded); runtime acceptance remains **BLOCKED**. See [Cycle 21 checkpoint](docs/checkpoints/native-cycle-21.md).

## Current checkpoint — native cycle 22
Development QA build **V0.9.8-dev** adds optional client-side browser-language detection for Indonesian/English interface labels. It does not send locale data to a service. Weighted implementation completion is **64.4%** (64% rounded); runtime acceptance remains **BLOCKED**. See [Cycle 22 checkpoint](docs/checkpoints/native-cycle-22.md).

## Current checkpoint — native cycle 23
Development QA build **V0.9.9-dev** revalidates the WhatsApp phone and message every time it builds a handover URL. Weighted implementation completion is **64.7%** (65% rounded); runtime acceptance remains **BLOCKED**. See [Cycle 23 checkpoint](docs/checkpoints/native-cycle-23.md).

## Current checkpoint — native cycle 24
Development QA build **V0.10.0-dev** bounds WooCommerce variation child reads to at most 20 published IDs before loading products. Weighted implementation completion was **65.5%** (66% rounded); runtime acceptance remains **BLOCKED**. See [Cycle 24 checkpoint](docs/checkpoints/native-cycle-24.md).

## Current checkpoint — native cycle 25
Development QA build **V0.10.1-dev** localizes widget support and close-button accessibility names to the selected Indonesian/English interface language. Weighted implementation completion is **65.8%** (66% rounded); runtime acceptance remains **BLOCKED**. See [Cycle 25 checkpoint](docs/checkpoints/native-cycle-25.md) for updated package, SHA-256, evidence and blockers.

## Current checkpoint — native cycle 26
Development QA build **V0.10.2-dev** purges stored conversation and manual review records when retention is set to zero and cleanup runs. Weighted implementation completion is **66.2%** (66% rounded); runtime acceptance remains **BLOCKED**. See [Cycle 26 checkpoint](docs/checkpoints/native-cycle-26.md) for package, SHA-256, evidence and blockers.

## Current checkpoint — native cycle 27
The [V1 feature matrix](docs/feature-matrix-v1.md) now distinguishes implemented source slices, partial work, missing scope and runtime-blocked acceptance. Implementation estimate remains **66.2%**; runtime acceptance remains **BLOCKED**. The latest plugin artifact is still the V0.10.2-dev QA ZIP from Cycle 26; Cycle 27 changes matrix clarity only.

## Current checkpoint — native cycle 28
Development QA build **V0.10.3-dev** adds an OpenAI-compatible adapter for synthetic grounded source-selection tests. It has a fixed endpoint, requires injected transport and is not registered for public inference. Weighted implementation completion is **66.5%** (67% rounded); runtime acceptance remains **BLOCKED**. See [Cycle 28 checkpoint](docs/checkpoints/native-cycle-28.md).

## Current checkpoint — native cycle 29
Development QA build **V0.10.4-dev** adds a default-deny local tracking cache/refresh guard with atomic dedupe, bounded history, rate and budget checks, and 90-day delivered-state protection. The order snapshot can display cached normalized status/history; no carrier API or unverified metadata mapping is enabled. Weighted implementation completion is **68.4%** (68% rounded); runtime acceptance remains **BLOCKED**. See [Cycle 29 checkpoint](docs/checkpoints/native-cycle-29.md).

## Current checkpoint — native cycle 30
Development QA build **V0.10.5-dev** includes WooCommerce products configured to appear in search and bounds/sanitizes catalog display data. The Studio estimate limits are localized to Indonesian/English. Weighted implementation completion is **68.9%** (69% rounded); runtime acceptance remains **BLOCKED**. See [Cycle 30 checkpoint](docs/checkpoints/native-cycle-30.md).

## Current checkpoint — native cycle 31
Development QA build **V0.10.6-dev** distinguishes configured Knowledge Base IDs from pages currently available to public source lookup. Weighted implementation completion is **69.15%** (69% rounded); runtime acceptance remains **BLOCKED**. See [Cycle 31 checkpoint](docs/checkpoints/native-cycle-31.md).

## Current checkpoint — native cycle 32
Development QA build **V0.10.7-dev** adds the OpenAI-compatible adapter to an optional admin-only synthetic QA fallback plan, behind an explicit model, injected transport, provider-test, capability, and no-cost verification gate. Public inference remains unwired. Weighted implementation completion is **69.45%** (69% rounded); runtime acceptance remains **BLOCKED**. See [Cycle 32 checkpoint](docs/checkpoints/native-cycle-32.md).

## Current checkpoint — native cycle 33
Development QA build **V0.10.8-dev** ranks approved Knowledge Base matches by title relevance and abstains when the top match is weak or ambiguous. Weighted implementation completion is **69.70%** (70% rounded); runtime acceptance remains **BLOCKED**. See [Cycle 33 checkpoint](docs/checkpoints/native-cycle-33.md).

## Current checkpoint — native cycle 34
Development QA build **V0.10.9-dev** limits product permalinks to the storefront origin and normalizes order statuses to the WooCommerce core allowlist. Weighted implementation completion is **70.25%** (70% rounded); runtime acceptance remains **BLOCKED**. See [Cycle 34 checkpoint](docs/checkpoints/native-cycle-34.md).

## Current checkpoint — native cycle 35
Development QA build **V0.10.10-dev** shows admin readiness for the gated OpenAI-compatible synthetic QA configuration without sending a request and records successful tests in diagnostics. Weighted implementation completion is **70.45%** (70% rounded); runtime acceptance remains **BLOCKED**. See [Cycle 35 checkpoint](docs/checkpoints/native-cycle-35.md).

## Current checkpoint — native cycle 36
Development QA build **V0.10.11-dev** keeps public Knowledge Base AI ranking locked until explicit provider privacy and zero-cost verification gates are present. Weighted implementation completion remains **70.45%**; runtime acceptance remains **BLOCKED**. See [Cycle 36 checkpoint](docs/checkpoints/native-cycle-36.md).

## Current checkpoint — native cycle 37
Development QA build **V0.10.12-dev** selects a contrasting foreground for accent-colored widget controls and mirrors it in the local admin preview. Weighted implementation completion is **70.95%**; runtime acceptance remains **BLOCKED**. See [Cycle 37 checkpoint](docs/checkpoints/native-cycle-37.md).

## Current checkpoint — native cycle 38
Development QA build **V0.10.13-dev** adds an explicit no-cost verification gate to Gemini testing and fallback, with denial-before-transport evidence. Implementation remains **70.95%**; runtime acceptance remains **BLOCKED**. See [Cycle 38 checkpoint](docs/checkpoints/native-cycle-38.md).

## Current checkpoint — native cycle 39
Development QA build **V0.10.14-dev** reports positive WooCommerce refunds as a partial-refund state without disclosing amounts. Weighted implementation completion is **71.25%**; runtime acceptance remains **BLOCKED**. See [Cycle 39 checkpoint](docs/checkpoints/native-cycle-39.md).

## Current checkpoint — native cycle 40
Development QA build **V0.10.15-dev** shows Gemini synthetic-QA readiness in admin without a request and shares gate logic with the Router. Weighted implementation completion is **71.45%**; runtime acceptance remains **BLOCKED**. See [Cycle 40 checkpoint](docs/checkpoints/native-cycle-40.md).

## Current checkpoint — native cycle 41
Development QA build **V0.10.16-dev** synchronizes the standalone plugin readme and current QA/provider gates inside the installable ZIP. Weighted implementation completion is **71.65%**; runtime acceptance remains **BLOCKED**. See [Cycle 41 checkpoint](docs/checkpoints/native-cycle-41.md).

## Current checkpoint — native cycle 42
Development QA build **V0.10.17-dev** requires per-question consent before the gated AI ranker processes matched keywords and public page titles. Weighted implementation completion was **71.85%** (72% rounded); runtime acceptance remains **BLOCKED**. See [Cycle 42 checkpoint](docs/checkpoints/native-cycle-42.md).

## Current checkpoint — native cycle 43
Development QA build **V0.10.18-dev** offers signed-in customers a bounded list of their five latest orders, with WooCommerce customer ownership checked server-side and manual order lookup preserved. Weighted implementation completion was **72.45%** (72% rounded); runtime acceptance remains **BLOCKED**. See [Cycle 43 checkpoint](docs/checkpoints/native-cycle-43.md).

## Current checkpoint — native cycle 44
Development QA build **V0.10.19-dev** searches bounded approved-page context beyond the first excerpt and returns a relevant source passage without exposing its internal search text. Weighted implementation completion was **73.20%** (73% rounded); runtime acceptance remains **BLOCKED**. See [Cycle 44 checkpoint](docs/checkpoints/native-cycle-44.md).

## Current checkpoint — native cycle 45
Development QA build **V0.10.20-dev** adds an escaped local preview of active Knowledge Base sources and rechecks that filtered permalinks remain on the storefront origin. Weighted implementation completion was **73.80%** (74% rounded); runtime acceptance remains **BLOCKED**. See [Cycle 45 checkpoint](docs/checkpoints/native-cycle-45.md).

## Current checkpoint — native cycle 46
Development QA build **V0.10.21-dev** triggers retention cleanup when zero-retention settings are saved, without waiting for cron or the review page. Weighted implementation completion was **74.15%** (74% rounded); runtime acceptance remains **BLOCKED**. See [Cycle 46 checkpoint](docs/checkpoints/native-cycle-46.md).

## Current checkpoint — native cycle 47
Development QA build **V0.10.22-dev** keeps usage and analytics screens database-safe while schema readiness is blocked. Weighted implementation completion was **74.40%** (74% rounded); runtime acceptance remains **BLOCKED**. See [Cycle 47 checkpoint](docs/checkpoints/native-cycle-47.md).

## Current checkpoint — native cycle 48
Development QA build **V0.10.23-dev** disables Conversation Review storage when retention is zero in both the admin UI and POST handler. Weighted implementation completion was **74.60%** (75% rounded); runtime acceptance remains **BLOCKED**. See [Cycle 48 checkpoint](docs/checkpoints/native-cycle-48.md).

## Current checkpoint — native cycle 49
Development QA build **V0.10.24-dev** deduplicates and sorts normalized cached tracking history, retaining its ten newest validated events. Weighted implementation completion was **75.00%** (75% rounded); runtime acceptance remains **BLOCKED**. See [Cycle 49 checkpoint](docs/checkpoints/native-cycle-49.md).

## Current checkpoint — native cycle 50
Development QA build **V0.10.25-dev** localizes known statuses in recent-order suggestions and hides unknown/custom values behind a generic label. Weighted implementation completion was **75.30%** (75% rounded); runtime acceptance remains **BLOCKED**. See [Cycle 50 checkpoint](docs/checkpoints/native-cycle-50.md).

## Current checkpoint — native cycle 51
Development QA build **V0.10.26-dev** counts only published Knowledge Base pages with a same-origin permalink as source-ready. Weighted implementation completion was **75.65%** (76% rounded); runtime acceptance remains **BLOCKED**. See [Cycle 51 checkpoint](docs/checkpoints/native-cycle-51.md).

## Current checkpoint — native cycle 52
Development QA build **V0.10.27-dev** bounds catalog product and variation display text without emitting partial UTF-8 characters. Weighted implementation completion was **75.90%** (76% rounded); runtime acceptance remains **BLOCKED**. See [Cycle 52 checkpoint](docs/checkpoints/native-cycle-52.md).

## Current checkpoint — native cycle 53
Development QA build **V0.10.28-dev** abstains on Knowledge Base matches that fall outside the bounded relevant excerpt scan while retaining exact-title and local no-query previews. Weighted implementation completion is **76.15%** (76% rounded); runtime acceptance remains **BLOCKED**. See [Cycle 53 checkpoint](docs/checkpoints/native-cycle-53.md).


## Current checkpoint — native cycle 54
Development QA build **V0.10.29-dev** rejects ambiguous, refused, truncated, non-assistant, and oversized OpenAI-compatible QA responses before grounded selection. Weighted implementation completion is **76.45%** (76% rounded); runtime acceptance remains **BLOCKED** and public inference remains disabled. See [Cycle 54 checkpoint](docs/checkpoints/native-cycle-54.md).


## Current checkpoint — native cycle 55
Development QA build **V0.10.30-dev** rejects cache and delivered-state writes from expired tracking refresh leases. Weighted implementation completion is **76.65%** (77% rounded); runtime acceptance remains **BLOCKED**. See [Cycle 55 checkpoint](docs/checkpoints/native-cycle-55.md).


## Current checkpoint — native cycle 56
Development QA build **V0.10.31-dev** applies strict response validation to the gated Knowledge Base ranker. Weighted implementation completion is **76.95%** (77% rounded); runtime acceptance remains **BLOCKED** and public inference remains disabled pending verification. See [Cycle 56 checkpoint](docs/checkpoints/native-cycle-56.md).


## Current checkpoint — native cycle 57
Development QA build **V0.10.32-dev** groups admin configuration into feature sections while retaining provider default-deny/readiness guidance. Weighted implementation completion is **77.15%** (77% rounded); runtime acceptance remains **BLOCKED**. See [Cycle 57 checkpoint](docs/checkpoints/native-cycle-57.md).


## Current checkpoint — native cycle 58
Development QA build **V0.10.33-dev** applies positive retention reductions immediately during settings save. Weighted implementation completion is **77.35%** (77% rounded); runtime acceptance remains **BLOCKED**. See [Cycle 58 checkpoint](docs/checkpoints/native-cycle-58.md).


## Current checkpoint — native cycle 59
Development QA build **V0.10.34-dev** rejects empty-after-sanitization and overlong catalog searches before WooCommerce queries. Weighted implementation completion is **77.60%** (78% rounded); runtime acceptance remains **BLOCKED**. See [Cycle 59 checkpoint](docs/checkpoints/native-cycle-59.md).


## Current checkpoint — native cycle 60
Development QA build **V0.10.35-dev** validates Gemini synthetic responses as one completed model candidate and one bounded non-thought part. Weighted implementation completion is **77.90%** (78% rounded); runtime acceptance remains **BLOCKED** and public inference remains gated off. See [Cycle 60 checkpoint](docs/checkpoints/native-cycle-60.md).


## Current checkpoint — native cycle 61
Development QA build **V0.10.36-dev** applies tracking monthly budgets by UTC calendar month with atomic reservations. Weighted implementation completion is **78.10%** (78% rounded); runtime acceptance remains **BLOCKED**. See [Cycle 61 checkpoint](docs/checkpoints/native-cycle-61.md).


## Current checkpoint — native cycle 62
Development QA build **V0.10.37-dev** normalizes local one-site identity without enabling activation or setting commercial terms. Weighted implementation completion is **78.30%** (78% rounded); runtime acceptance remains **BLOCKED**. See [Cycle 62 checkpoint](docs/checkpoints/native-cycle-62.md).


## Current checkpoint — native cycle 63
Development QA build **V0.10.38-dev** formats cached tracking event times in the selected widget language and browser locale. Weighted implementation completion is **78.60%** (79% rounded); runtime acceptance remains **BLOCKED**. See [Cycle 63 checkpoint](docs/checkpoints/native-cycle-63.md).


## Current checkpoint — native cycle 64
Development QA build **V0.10.39-dev** shows read-only tracking budget readiness and effective caps beside admin shipment controls. Weighted implementation completion is **78.80%** (79% rounded); runtime acceptance remains **BLOCKED**. See [Cycle 64 checkpoint](docs/checkpoints/native-cycle-64.md).


## Current checkpoint — native cycle 65
Development QA build **V0.10.40-dev** rejects multiple, refused, truncated, or ungrounded OpenRouter adapter responses. Weighted implementation completion is **79.10%** (79% rounded); runtime acceptance remains **BLOCKED** and public inference remains gated off. See [Cycle 65 checkpoint](docs/checkpoints/native-cycle-65.md).


## Current checkpoint — native cycle 66
Development QA build **V0.10.41-dev** places the Conversation Review retention control beside privacy and reporting settings. Weighted implementation completion remains **79.10%** (79% rounded); runtime acceptance remains **BLOCKED**. See [Cycle 66 checkpoint](docs/checkpoints/native-cycle-66.md).


## Current checkpoint — native cycle 67
Development QA build **V0.10.42-dev** presents bounded WooCommerce variation labels and public term names in catalog responses. Weighted implementation completion is **79.35%** (79% rounded); runtime acceptance remains **BLOCKED**. See [Cycle 67 checkpoint](docs/checkpoints/native-cycle-67.md).


## Current checkpoint — native cycle 68
Development QA build **V0.10.43-dev** shares fail-closed Chat Completions response validation across OpenRouter and OpenAI-compatible adapters. Weighted implementation completion is **79.65%** (80% rounded); runtime acceptance remains **BLOCKED**, and public inference remains gated OFF. See [Cycle 68 checkpoint](docs/checkpoints/native-cycle-68.md).


## Current checkpoint — native cycle 69
Development QA build **V0.10.44-dev** keeps shipment history and aggregate tracking state consistent after a delivered event. Weighted implementation completion is **79.85%** (80% rounded); runtime acceptance remains **BLOCKED**. See [Cycle 69 checkpoint](docs/checkpoints/native-cycle-69.md).


## Current checkpoint — native cycle 70
Development QA build **V0.10.45-dev** uses the same strict Chat Completions parser for provider adapters and the gated Knowledge Base title ranker. Weighted implementation completion is **80.15%** (80% rounded); public inference remains gated OFF and runtime acceptance remains **BLOCKED**. See [Cycle 70 checkpoint](docs/checkpoints/native-cycle-70.md).


## Current checkpoint — native cycle 71
Development QA build **V0.10.46-dev** preserves Unicode query terms in Knowledge Base retrieval, including accented text. Weighted implementation completion is **80.40%** (80% rounded); runtime acceptance remains **BLOCKED**. See [Cycle 71 checkpoint](docs/checkpoints/native-cycle-71.md).


## Current checkpoint — native cycle 72
Development QA build **V0.10.47-dev** adds a bounded admin page-title picker for approved Knowledge Base sources. Weighted implementation completion is **80.65%** (81% rounded); runtime acceptance remains **BLOCKED**. See [Cycle 72 checkpoint](docs/checkpoints/native-cycle-72.md).


## Current checkpoint — native cycle 73
Development QA build **V0.10.48-dev** keeps the mobile widget panel within the observed visual viewport during keyboard resizing and scrolling. Weighted implementation completion is **80.95%** (81% rounded); runtime acceptance remains **BLOCKED**. See [Cycle 73 checkpoint](docs/checkpoints/native-cycle-73.md).


## Current checkpoint — native cycle 74
Development QA build **V0.10.49-dev** explains the guest OTP expiry window and gives visitors a way to restart verification. Weighted implementation completion is **81.25%** (81% rounded); runtime acceptance remains **BLOCKED**. See [Cycle 74 checkpoint](docs/checkpoints/native-cycle-74.md).


## Current checkpoint — native cycle 75
Development QA build **V0.10.50-dev** adds independent mobile side spacing and keeps admin preview values in sync. Weighted implementation completion is **81.55%** (82% rounded); runtime acceptance remains **BLOCKED**. See [Cycle 75 checkpoint](docs/checkpoints/native-cycle-75.md).


## Current checkpoint — native cycle 76
Development QA build **V0.10.51-dev** declares WooCommerce HPOS compatibility after a source review of order CRUD access. Weighted implementation completion is **81.70%** (82% rounded); HPOS runtime acceptance remains **BLOCKED**. See [Cycle 76 checkpoint](docs/checkpoints/native-cycle-76.md).


## Current checkpoint — native cycle 77
Development QA build **V0.10.52-dev** aligns KB/product backend limits with the widget's 160-character UTF-8 input bound. Weighted implementation completion is **82.20%** (82% rounded); runtime acceptance remains **BLOCKED**. See [Cycle 77 checkpoint](docs/checkpoints/native-cycle-77.md).


## Current checkpoint — native cycle 78
Development QA build **V0.10.53-dev** lets admins search published KB titles beyond the initial picker list through a bounded local endpoint. Weighted implementation completion is **82.45%** (82% rounded); runtime acceptance remains **BLOCKED**. See [Cycle 78 checkpoint](docs/checkpoints/native-cycle-78.md).


## Current checkpoint — native cycle 79
Development QA build **V0.10.54-dev** routes consent-gated KB source selection through the shared strict OpenRouter adapter. Weighted implementation completion is **82.75%** (83% rounded); public inference remains OFF and runtime acceptance remains **BLOCKED**. See [Cycle 79 checkpoint](docs/checkpoints/native-cycle-79.md).


## Current checkpoint — native cycle 80
Development QA build **V0.10.55-dev** makes ambiguous duplicate KB titles abstain before consuming provider budget. Weighted implementation completion is **82.90%** (83% rounded); public inference remains OFF and runtime acceptance remains **BLOCKED**. See [Cycle 80 checkpoint](docs/checkpoints/native-cycle-80.md).


## Current checkpoint — native cycle 81
Development QA build **V0.10.56-dev** also treats case and repeated whitespace variants as duplicate KB titles. Weighted implementation completion is **83.00%** (83% rounded); public inference remains OFF and runtime acceptance remains **BLOCKED**. See [Cycle 81 checkpoint](docs/checkpoints/native-cycle-81.md).


## Current checkpoint — native cycle 82
Development QA build **V0.10.57-dev** previews the provider QA route and readiness without sending requests or reserving budget. Weighted implementation completion is **83.30%** (83% rounded); public inference remains OFF and runtime acceptance remains **BLOCKED**. See [Cycle 82 checkpoint](docs/checkpoints/native-cycle-82.md).

## Cycle 87 — Writer Free First candidate integration
Groq and Cloudflare synthetic admin QA source added; public inference and real provider transport remain OFF. [Checkpoint](docs/checkpoints/native-cycle-87.md). Last packaged artifact remains Cycle 86 V0.11.1-dev until full integration verification/build.

## Current checkpoint — Cycle119 RC9

V0.11.19-dev Personal Use RC9: consultation/multi-intent routing, focused approved-source retrieval, contextual native sizing, reviewed behavior instructions and private routing/quota diagnostics. [Release](docs/releases/personal-use-rc9.md) · [Checkpoint](docs/checkpoints/native-cycle-119.md) · [Ledger](docs/progress-ledger.md). Synthetic acceptance does not establish actual model quality; Owner buyer-widget UAT is pending. No LIVE installation or actual provider request.

## Current checkpoint — Cycle121 RC11

V0.11.21-dev improves buyer-intent retrieval and grounded synthesis, with a privacy gateway that emits only a structured sanitized intent frame after an explicit administrator approval. That approval defaults OFF. WooCommerce, sizing, authentication, rate/quota/circuit behavior and public widget presentation remain unchanged. Actual provider answer quality remains pending Owner UAT; all development provider transports are synthetic. See [Cycle121 checkpoint](docs/checkpoints/native-cycle-121.md) and [RC11 release notes](docs/releases/personal-use-rc11.md).
