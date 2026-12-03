# Native cycle 19 — 2026-12-03

Baseline: GitHub `develop` at `9c66fc4626cc5b8076b5871f490f58ce8b45cfdc`, tree `2429c4ff30f9b7cecdfef7e6af6b2e63f1578701`, matching the local Cycle 18 tree. Implementation, QA ZIP and checkpoint are on `develop` at `11f266005b480d8e32da2ca3f84ce5fca273bdd4`; tree `a29f0fe2ca42fcf0cf02760bdd604f480eff3d47` matches local source commit `c74adfb155520fd5affba20bdfbc756673d324dc`. Cycle plan: 3 related tasks.

## Completed

1. Corrected admin preview parity: desktop `offset` continues to represent horizontal placement, while `mobile_offset` affects the vertical bottom position only, matching the storefront widget.
2. Updated the admin preview targeted fixture to assert independent axes, mobile updates, and desktop clamp; added a focused CSS declaration check.
3. Advanced the development build to V0.9.5-dev, updated matrix/install/readme/changelog references, rebuilt the standalone QA ZIP, verified it, and recorded its checksum.

## Evidence

- PHP lint: **1/1 PASS** (`sanro-ai-assistant.php`; no PHP implementation changed this cycle).
- Node syntax: **2/2 PASS** (`admin-preview.js`, `admin-preview-smoke.cjs`).
- Admin preview smoke: **PASS**, including viewport switching, independent vertical/horizontal offsets, desktop clamp, safe text, color fallback and panel toggle.
- CSS preview offset assertion: **PASS**; `git diff --check`: **PASS**.
- QA ZIP: [`sanro-ai-assistant-0.9.5-dev-qa.zip`](../../dist/sanro-ai-assistant-0.9.5-dev-qa.zip), 30 entries; ZIP integrity **PASS**, plugin header and standalone readme present.
- SHA-256: `ce2eeb8f0cd2d2ad23a1cdc5ea8f5e776f2bdd5abd2893a2fc5ddafef7fa2592` (recorded in [`SHA256SUMS`](../../dist/SHA256SUMS)).
- No WordPress/WooCommerce runtime, browser rendering, provider, courier request, customer data or paid service was used. Historical regression suite was not rerun.

## Progress and release limits

- Previous implementation completion: **62.4%**. Current: **63.0%** (rounded **63%**), change **+0.6 percentage points** from the 12-weight widget/UX row moving from estimated 70% to 75%. Row estimate and evidence are in [the weighted matrix](../feature-matrix-v1.md).
- Runtime acceptance remains **BLOCKED; 0 runtime gates verified**. The CSS fixture and admin preview DOM smoke do not establish rendered browser acceptance.
- The ZIP is a development QA build, not V1.0.0-RC. Provider eligibility/privacy/cost, actual AgenWebsite shipment mapping, WooCommerce/HPOS/cache, install/upgrade, customer verification and commercial license decisions remain open. Public customer AI stays OFF. No extra spend, merge or LIVE deployment occurred.

Next: continue independent V1 feature closure; keep all runtime gates blocked until a permitted isolated runtime is available. Perform the comprehensive audit near the weighted threshold and prepare RC only after runtime and Owner-dependent gates close. **Action Owner: DIAM.**
