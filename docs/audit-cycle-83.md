# Cycle 83 comprehensive audit — V0.11.0-dev

Date: 2026-12-03. Scope: the standalone plugin, PHP REST/admin handlers, source-selection adapters/router/response engine, Woo CRUD access, OTP/session handling, schema, retention, tracking cache/engine, local license protocol, JavaScript/CSS, packaging and existing regression fixtures. This is a source review and offline synthetic audit. It is not a WordPress, MySQL, WooCommerce or browser acceptance report.

The Owner instruction permits auditing when no further independent productive milestone remains. The matrix is 89.15%, below 90%; blocked integrations were not awarded completion merely to reach the target.

## Findings and disposition

| ID | Priority | Finding | Correction / evidence | Disposition |
|---|---|---|---|---|
| SEC-83-01 | High | Provider admin test transports did not uniformly require explicit privacy verification; OpenRouter relied on UI/admin flow for verification intent. | OpenRouter adapter now denies before transport without privacy/no-cost verification and admin capability. OpenAI-compatible and Gemini require their own explicit privacy flags. `provider-default-gates-smoke.php` makes transport unreachable with verification absent. | Fixed in source; real provider review blocked |
| SEC-83-02 | High | Tracking lease validation and cache writes could interleave with expired lease replacement; cached option reads were unsuitable for writer fencing. | Acquire/store serialize on the same connection-level advisory lock; store reads the lease directly from SQL. Denial prevents carrier work. Expired/foreign lease tests and synthetic engine integration cover denial; real competing connections/object-cache behavior still require acceptance. | Source guard implemented; concurrency acceptance blocked |
| SEC-83-03 | Medium | Login REST gate omitted explicit schema readiness. | Deny before rate/ownership lookup when schema is unready; existing guest, nonce, foreign-order and ownership evidence reused. | Fixed |
| DATA-83-01 | Medium | A delivered event older than the ten displayed history events could be discarded before terminal status promotion. | Detect terminal delivery across the bounded validated input history before retaining ten events. Delivered markers survive ordinary cache expiry and cannot be replaced by a conflicting subsequent store. | Fixed, synthetic carrier flow |
| OPS-83-01 | Medium | A ready marker could survive missing tables; parallel installer attempts were not leased; newer schema markers could be rewritten. | Verify existing ready markers, invalidate before repair, use an expiring installer lease, check primary/expiry indexes and reject downgrade. No schema data is dropped. | Fixed, synthetic migration evidence |
| PERF-83-01 | Medium | Native Woo query limits did not bound iteration after a query filter enlarged results. | Slice catalog and current-customer order results before iteration. Variation, page, response and history caps remain in place. | Fixed |
| QA-83-01 | Medium | Admin asset fixture predated the KB picker and omitted its localization/nonce helpers. | Updated fixture reflects all gated scripts and nonce localization. Initial regression failure retained in this finding; final suite passes. | Fixed |
| PKG-83-01 | High | Fourteen historical GitHub ZIP blobs (0.10.27–0.10.40) differed from locally validated archives and the existing SHA manifest; current plugin source matched. | Restore the validated archive blobs in the new non-force develop commit; verify uploaded Git blob IDs. Historical commits and the separately mapped Cycle 28 checkpoint are retained. See baseline-integrity evidence. | Fixed by artifact restoration in this milestone |
| STD-83-01 | Medium | Automated WordPress Coding Standards tooling is unavailable; legacy compact formatting and internationalization have not been certified. | Manual inspection of capability/nonce, escaping and SQL boundaries completed. PHP lint is not WPCS. No dependency installation attempted. | Open; release evidence required |

No known uncorrected critical/high source finding was identified in this review. This statement does not certify runtime safety; blocked tests can reveal additional findings.

## Coverage and limits

| Audit area | Evidence | Result / limit |
|---|---|---|
| Security and API abuse | Capability/nonce handlers, schema denial, strict inputs, fixed endpoints, HTTPS/no redirects, bounded responses, OTP HMAC/expiry/attempt/atomic consume, own-order checks, budget/circuit guards | Source reviewed; synthetic regression passes; runtime abuse/concurrency blocked |
| Privacy | Per-turn consent, title/vocabulary-only provider payloads, grounded excerpts, no order/billing payload, aggregate metrics, bounded retention/deletion, no raw text in browser FAQ history or diagnostics | Source/fixtures pass; real DB cleanup, provider terms and privacy eligibility blocked |
| Performance | Bounded page/product/variation/order loops, indexed expiry checks, bounded event history, capped fallback, local cache | Source reviewed; no latency/load/SQL execution plan claim |
| WordPress coding standards | Manual escaping/capability/nonce/SQL review; PHP syntax | Partial; automated PHPCS/WPCS not run |
| WooCommerce and HPOS | CRUD-only order reads, ownership recheck, bounded discovery, native price/stock/variation display, existing feature declaration | Source/fixtures pass; real Woo/HPOS/cache/Studio compatibility blocked |
| Router/response integration | Actual KB lookup → response engine → router → OpenRouter synthetic transport; injected OpenAI-compatible source-selection adapter through same engine | Synthetic end-to-end passes; no real inference and no generated business facts |
| Tracking integration | Synthetic verified order → adapter engine → reservations/cache/lease → snapshot; nested refresh, adapter exception, unmapped state, lock denial and terminal delivery | Synthetic end-to-end passes; no actual carrier transport/mapping or MySQL concurrency acceptance |
| Desktop/mobile UX | Existing Node DOM fixtures, labels, focus/consent/reset, visual viewport and preview behavior; CSS source review | Synthetic only; rendering, keyboard, WC cache/session flows and Aksita benchmark acceptance blocked |
| Install/upgrade/license | Migration/idempotency/future-version/repair/lease fixtures; trusted local adapter site/expiry/outage validation | Synthetic only; no license server, issuance, token signature authority or new commercial enforcement |
| Packaging | Reproducible builder, fixed ZIP metadata, symlink rejection, standalone root, SHA-256 and archive integrity | QA package verified; no RC/LIVE authorization |

## Actual offline regression

Final report: [cycle-83-static.json](evidence/cycle-83-static.json).

- 66 PHP lint checks.
- 6 Node syntax checks.
- 36 PHP synthetic suites and 3 Node suites.
- `git diff --check`.
- Total: **112/112 command checks PASS, 424 synthetic assertions PASS**.

The fixture suite duplicates some foundational assertions when the tracking integration reuses the established cache fixture; 424 is an assertion execution count, not a feature count or number of runtime tests. The synthetic WordPress transport functions perform no network calls. PHP fixture exceptions are controlled locally and no production customer data or key is used.
