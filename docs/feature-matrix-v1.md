# SANRO AI Assistant V1 feature matrix

Status as of Cycle 35 (2026-12-03). This is an evidence-based implementation estimate, not release acceptance.

## Weighting method

Weights express the relative V1 implementation scope and sum to 100. Each row has an implementation coverage estimate based on source and targeted evidence; its weighted points are `weight × coverage`. A feature receives partial credit when its source exists but meaningful V1 behavior, documented decisions, or evidence is incomplete. Runtime acceptance is tracked separately and is **BLOCKED** for every runtime-dependent row until isolated WordPress/WooCommerce/PHP database-driver/browser evidence exists.

| V1 scope | Weight | Implementation coverage | Weighted points | State | Runtime acceptance | Evidence / remaining closure |
|---|---:|---:|---:|---|---|---|
| Responsive floating widget, launcher, settings and UX | 12 | 82.5% | 9.9 | Partial | Blocked | `widget.php`, `assets/widget.js`, admin preview, optional local browser-language detection for Indonesian/English labels, localized root/launcher/panel/close accessibility names; targeted DOM fixture only. Desktop/mobile browser rendering and Aksita benchmark acceptance are pending. |
| Admin settings, FAQ/quick actions, WhatsApp handover | 8 | 87.5% | 7.0 | Partial | Blocked | Sanitized settings, verified phone formatting, same-origin links, local FAQ quick action, setup readiness, and explicit OpenAI-compatible gate readiness display with no request. WordPress admin/form UX is unverified. |
| Knowledge Base, FAQs, approved page sources and review queue | 10 | 75% | 7.5 | Partial | Blocked | Bounded approved-page query, lexical matching, title-relevance ranking before top-three limiting, deterministic clear-winner selection and conservative abstention; consented review. Dashboard separates configured IDs from currently published/unprotected page IDs. Real WP content/query behavior remains untested. |
| Strict business context, AI Router, BYOK, fallback and cost gates | 12 | 45% | 5.4 | Partial | Blocked | OpenRouter/Gemini adapters, bounded fallback/caps/circuits and gated plan exist. OpenAI-compatible adapter is now an optional admin-only synthetic-QA fallback behind explicit provider/model/key/injected-transport/capability/provider-test/no-cost gates. No default transport or customer inference route; provider eligibility and privacy remain unverified. |
| WooCommerce catalog, variations, stock, price and Studio estimate | 10 | 87.5% | 8.75 | Partial | Blocked | Native search includes visible/search-only products and excludes only exclude-from-search; bounded product/variation queries, plain-text bounded labels/attributes, normalized stock codes, and storefront-origin-only product permalinks. Studio estimate remains read-only. Live catalog, Woo versions, cache behavior and integration acceptance are pending. |
| Guest OTP, logged-in ownership, payment/order status | 12 | 67.5% | 8.1 | Partial | Blocked | Gated OTP and own-order snapshot code plus synthetic lifecycle fixtures; order status is now restricted to Woo core values with unknown/custom values hidden. Real email delivery, sessions, ownership and HPOS behavior require runtime acceptance. |
| Shipment metadata, tracking link/history and external tracking | 8 | 60% | 4.8 | Partial | Blocked | Configurable metadata QA and exact-host HTTPS links; added local normalized status/history cache, expiring atomic refresh lease, 90-day delivered-state persistence, and default-deny QA rate/budget guards. No AgenWebsite mapping or courier/API connector is enabled. |
| Conversation consent, retention, review and analytics | 8 | 90% | 7.2 | Partial | Blocked | Per-turn consent, bounded retention, cleanup, immediate purge when retention is set to zero, review UI, aggregate metrics, no-raw-text metrics, opt-in FAQ-only WhatsApp summary, and withdrawal/reset on history clear are implemented in source. DB/runtime deletion and privacy acceptance are pending. |
| One-site license foundation | 4 | 25% | 1.0 | Partial | Blocked | Local site identity and admin status only. License server, issuance, migration, outage and commercial policy require Owner decisions. |
| Install, schema upgrade and HPOS compatibility | 6 | 50% | 3.0 | Partial | Blocked | Activation/admin schema setup and schema readiness gates exist. Install/upgrade, DB driver, HPOS on/off and rollback behavior have no runtime evidence. |
| Security, privacy, performance and API abuse controls | 6 | 80% | 4.8 | Partial | Blocked | Capability/nonce gates, bounded input/queries, rate and budget caps, atomic tracking deduplication, source grounding, no-store responses, exact-host tracking links, WhatsApp URL/message validation, and capped variation queries. Comprehensive security/performance audit remains due. |
| Standalone ZIP, installation docs, changelog and release evidence | 4 | 75% | 3.0 | Partial | Blocked | QA ZIP and SHA-256 are built for Cycle 19; install guide and limitations are documented. Final RC package, full audit, runtime acceptance report and rollback evidence remain outstanding. |
| **Total** | **100** |  | **70.45 / 100** | **Partial** | **Blocked** | Weighted implementation estimate: **70%** rounded (70.45 exact). |

## Deliverable status inventory

The weighted rows above are intentionally marked partial when any material part of that broad feature group remains incomplete. This inventory separates completed source slices from incomplete scope and runtime-only acceptance gaps. “Implemented” means the listed behavior exists in source and has targeted non-runtime evidence; it does not imply runtime acceptance.

| Deliverable | Scope status | Runtime acceptance | Evidence or blocker |
|---|---|---|---|
| Exact configured FAQ answers and configured FAQ quick actions | Implemented | Blocked | Local answer path and widget fixture; WordPress rendering and REST behavior still need isolated runtime acceptance. |
| WhatsApp handover URL, verified destination, bounded FAQ-only opt-in summary and consent reset on history clear | Implemented | Blocked | URL safety and widget fixtures; actual client handoff/browser behavior remains unverified. |
| Admin settings validation, setup readiness summary and local widget preview | Implemented | Blocked | Source and preview fixture; WordPress admin forms, capability/nonce behavior and visual parity need runtime verification. |
| Read-only public WooCommerce product lookup and SANRO Studio estimate adapter | Implemented | Blocked | Source fixtures, storefront-origin permalink guard and Studio public function checks; Woo versions, actual products/prices, HPOS/cache and Studio runtime remain unverified. |
| Guest OTP, expiry, replay prevention, rate limits and logged-in order ownership checks | Partial | Blocked | Synthetic lifecycle and ownership fixtures exist; delivery, database, session, order and runtime abuse acceptance are outstanding. |
| Approved WordPress page Knowledge Base and FAQ retrieval | Partial | Blocked | Bounded approved-page lookup, title-relevance candidate ranking, conservative deterministic winner selection/abstention, and configured-versus-published source readiness are implemented; admin source workflow, real content and runtime behavior need acceptance. |
| AI Router, BYOK, fallback and spend protection | Partial | Blocked | OpenRouter/Gemini synthetic adapters plus OpenAI-compatible fixed-endpoint adapter in an optional admin-only synthetic QA plan behind explicit default-deny gates. Public inference remains unwired; provider privacy/eligibility and no-cost guarantees are unverified. |
| Payment status and minimal order snapshot | Partial | Blocked | Read-only status mapping and ownership gate exist; HPOS and payment lifecycle behavior require runtime acceptance. |
| Shipment status, history and tracking | Partial | Blocked | Local cache, lock, normalized-state validation, budgets and cached snapshot display exist. Actual carrier/AgenWebsite mapping, live refresh and approved external integration are missing; do not guess metadata or make external calls. |
| One-site license issuance and migration | Missing | Blocked | Only local site identity/status foundation exists; server, issuance, outage/migration rules and commercial terms are pending Owner decision. |
| Public AI inference endpoint/provider answer integration | Missing | Blocked | No customer-facing provider request path. Keep OFF until eligibility, privacy and spending protections are verified. |
| WordPress/WooCommerce isolated runtime, database driver and browser acceptance | Runtime blocked | Blocked | No validated QA runtime evidence available for install/upgrade, schema, HPOS, cache, desktop/mobile or end-to-end flows. |
| V1.0.0-RC acceptance report and rollback evidence | Missing | Blocked | A development QA ZIP exists; comprehensive audit, runtime report, limitations sign-off and rollback evidence are not complete. |

## Acceptance status

- **Implementation completion: 70.45% (70% rounded).** This value comes only from the fixed weights and row estimates above; it is not based on version number or cycle completion.
- **Runtime acceptance: BLOCKED, 0 runtime gates verified in this environment.** This does not mean every source feature is absent; the runtime-dependent acceptance evidence is unavailable.
- Public customer AI remains OFF until provider eligibility, privacy and spending protections are verified. No paid fallback, real provider request, external courier request, real customer data, merge or LIVE deployment is authorized.
- The matrix must be recalculated when implementation evidence changes. Do not mark a row runtime accepted from source-only or stub evidence.
