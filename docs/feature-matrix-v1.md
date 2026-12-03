# SANRO AI Assistant V1 feature matrix

Status as of Cycle 26 (2026-12-03). This is an evidence-based implementation estimate, not release acceptance.

## Weighting method

Weights express the relative V1 implementation scope and sum to 100. Each row has an implementation coverage estimate based on source and targeted evidence; its weighted points are `weight × coverage`. A feature receives partial credit when its source exists but meaningful V1 behavior, documented decisions, or evidence is incomplete. Runtime acceptance is tracked separately and is **BLOCKED** for every runtime-dependent row until isolated WordPress/WooCommerce/PHP database-driver/browser evidence exists.

| V1 scope | Weight | Implementation coverage | Weighted points | State | Runtime acceptance | Evidence / remaining closure |
|---|---:|---:|---:|---|---|---|
| Responsive floating widget, launcher, settings and UX | 12 | 82.5% | 9.9 | Partial | Blocked | `widget.php`, `assets/widget.js`, admin preview, optional local browser-language detection for Indonesian/English labels, localized root/launcher/panel/close accessibility names; targeted DOM fixture only. Desktop/mobile browser rendering and Aksita benchmark acceptance are pending. |
| Admin settings, FAQ/quick actions, WhatsApp handover | 8 | 85% | 6.8 | Partial | Blocked | Sanitized settings, verified phone formatting, same-origin links, local FAQ quick action, setup readiness. WordPress admin/form UX is unverified. |
| Knowledge Base, FAQs, approved page sources and review queue | 10 | 70% | 7.0 | Partial | Blocked | Bounded approved-page query, lexical source matching, grounded abstention and consented review. Real WP content/query behavior remains untested. |
| Strict business context, AI Router, BYOK, fallback and cost gates | 12 | 40% | 4.8 | Partial | Blocked | OpenRouter/Gemini synthetic QA adapters, caps/circuits and gated plans exist. Public inference is not wired; OpenAI-compatible adapter and provider eligibility/terms remain unresolved. |
| WooCommerce catalog, variations, stock, price and Studio estimate | 10 | 80% | 8.0 | Partial | Blocked | Native read-only product lookup; variation reads now use a bounded public child query capped at 20, followed by Woo visibility/parent checks. Live catalog, Woo versions, cache behavior and Studio integration acceptance are pending. |
| Guest OTP, logged-in ownership, payment/order status | 12 | 65% | 7.8 | Partial | Blocked | Gated OTP and own-order snapshot code plus synthetic lifecycle fixtures. Real email delivery, sessions, ownership and HPOS behavior require runtime acceptance. |
| Shipment metadata, tracking link/history and external tracking | 8 | 40% | 3.2 | Partial | Blocked | Configurable metadata QA and exact-host HTTPS link validation exist. Actual AgenWebsite keys/host are unknown; courier API/cache/budgets are not implemented and must not be invented. |
| Conversation consent, retention, review and analytics | 8 | 90% | 7.2 | Partial | Blocked | Per-turn consent, bounded retention, cleanup, immediate purge when retention is set to zero, review UI, aggregate metrics, no-raw-text metrics, opt-in FAQ-only WhatsApp summary, and withdrawal/reset on history clear are implemented in source. DB/runtime deletion and privacy acceptance are pending. |
| One-site license foundation | 4 | 25% | 1.0 | Partial | Blocked | Local site identity and admin status only. License server, issuance, migration, outage and commercial policy require Owner decisions. |
| Install, schema upgrade and HPOS compatibility | 6 | 50% | 3.0 | Partial | Blocked | Activation/admin schema setup and schema readiness gates exist. Install/upgrade, DB driver, HPOS on/off and rollback behavior have no runtime evidence. |
| Security, privacy, performance and API abuse controls | 6 | 75% | 4.5 | Partial | Blocked | Capability/nonce gates, bounded input/queries, rate and budget caps, source grounding, no-store responses, exact-host tracking links, WhatsApp URL/message validation, and capped variation queries. Comprehensive security/performance audit remains due. |
| Standalone ZIP, installation docs, changelog and release evidence | 4 | 75% | 3.0 | Partial | Blocked | QA ZIP and SHA-256 are built for Cycle 19; install guide and limitations are documented. Final RC package, full audit, runtime acceptance report and rollback evidence remain outstanding. |
| **Total** | **100** |  | **66.2 / 100** | **Partial** | **Blocked** | Weighted implementation estimate: **66%** rounded (66.2 exact). |

## Acceptance status

- **Implementation completion: 66.2% (66% rounded).** This value comes only from the fixed weights and row estimates above; it is not based on version number or cycle completion.
- **Runtime acceptance: BLOCKED, 0 runtime gates verified in this environment.** This does not mean every source feature is absent; the runtime-dependent acceptance evidence is unavailable.
- Public customer AI remains OFF until provider eligibility, privacy and spending protections are verified. No paid fallback, real provider request, external courier request, real customer data, merge or LIVE deployment is authorized.
- The matrix must be recalculated when implementation evidence changes. Do not mark a row runtime accepted from source-only or stub evidence.
