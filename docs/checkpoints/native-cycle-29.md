# Native cycle 29 — 2026-12-03

Baseline: verified local tree `3398c346c971b282bde46c1c26d4d3b55a5a9463`, matching GitHub `develop` HEAD `7d3628c63aa42e7cc1106da08b05359ae0fde155` after Cycle 28. Cycle 29 source, CI smoke, admin guidance, matrix and QA ZIP are committed to GitHub `develop` at `aa972a41c365feb64cbf717bb22bee8fbfea1f13`, tree `3701c201b43cd576a8f40158cea99eebe4565fdf`; local source commit `b821c60efcab90bb8fecd15bc6df50ed0df6a25c` has the same tree.

## Completed

1. Added an order/shipment-keyed normalized tracking cache with five-minute TTL and history capped at ten events.
2. Added an atomic database-backed refresh lease using unique WP option insertion and compare-and-delete stale-lock recovery; release is bound to the exact lease token.
3. Added default-deny QA, schema-readiness and admin-capability gates; fixed-window global daily/monthly budgets and a three-per-order/hour rate limit must all permit reservation before a future adapter can call externally.
4. Persisted a delivered state/history marker for 90 days; a cached delivered state blocks refresh after the five-minute result cache expires. Only predefined normalized internal status values are accepted; no carrier labels or raw tracking numbers enter cached history.
5. Added cached status/history to the owned order snapshot and localized status/history rendering in the widget. Added targeted smoke coverage and CI wiring; dashboard/install docs explain the gates and lack of courier integration.

## Evidence

- PHP lint: **5/5 PASS** (`tracking-cache.php`, `feature-qa.php`, `dashboard.php`, plugin entry, tracking-cache smoke).
- Tracking cache smoke: **17/17 PASS**, including atomic dedupe, foreign-lease denial, stale-lock reclamation, event/TTL bounds, delivered-state persistence, order snapshot integration, invalid-state rejection and daily-budget denial.
- Existing tracking metadata smoke: **5/5 PASS**; existing feature QA smoke: **PASS** (source QA defaults, metadata validation, provider abstention/fallback/budget checks).
- Node syntax (`assets/widget.js`): **PASS**.
- `git diff --check`: **PASS**.
- ZIP integrity and standalone readme: **PASS**, 31 entries.
- QA ZIP: [`sanro-ai-assistant-0.10.4-dev-qa.zip`](../../dist/sanro-ai-assistant-0.10.4-dev-qa.zip).
- SHA-256: `5bd3cf1c28198afab2bd1549bda11280e73ffdc5d6389041296091504cde0b38` (recorded in [`SHA256SUMS`](../../dist/SHA256SUMS)).
- Synthetic database/options/transient fixtures only. No courier API, network provider, customer data or paid service was used.

## Progress and release limits

- Previous implementation estimate: **66.5%**. Current: **68.4%** (rounded **68%**), change **+1.9 percentage points**: tracking (weight 8) from 40% to 60% (+1.6) and security/performance (weight 6) from 75% to 80% (+0.3). The [weighted matrix](../feature-matrix-v1.md) contains the fixed weights and row evidence.
- Runtime acceptance remains **BLOCKED; 0 runtime gates verified**. Synthetic database fixtures do not establish WP object-cache, cron, HPOS, schema or actual storefront behavior.
- No tracking connector is wired; gates are inactive unless an operator explicitly defines QA constants and positive bounded budgets. Do not invent AgenWebsite keys, carrier status mapping or policy. Public customer AI remains OFF. No extra spend, merge or LIVE deployment occurred.

Next: improve Knowledge Base/native read-only WooCommerce behavior and admin configuration that can be verified source-only; keep actual runtime and external integrations blocked. **Action Owner: DIAM.**
