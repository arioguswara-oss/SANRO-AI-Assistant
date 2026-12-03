# Native cycle 21 — 2026-12-03

Baseline: verified GitHub `develop` at `8d2e39480d866a6826e10fc31aef94ac88fe32f8`, tree `7ab6b14e0f07068cf52a2261234e4044c3f60c04`, matching the local Cycle 20 tree. Implementation, QA ZIP and checkpoint are on `develop` at `e561707e1582718e84494ee60a84ee5cd6b25a5d`; tree `4700b3e5875709881101dbc69a25a5be6dffab55` matches local source commit `4aaa77b661980efa57e97ee281c53d069ebd739f`. Cycle plan: 3 related tasks.

## Completed

1. Clearing FAQ history now also unchecks WhatsApp summary consent and restores each WhatsApp link to its original URL, removing the previously composed summary from the current page state.
2. Extended the targeted widget fixture for consent withdrawal, base-link restoration and storage clearing; updated version to V0.9.7-dev and aligned current matrix/README/changelog metadata.
3. Rebuilt the standalone V0.9.7-dev QA package, verified it, and recorded the SHA-256.

## Evidence

- PHP lint: **2/2 PASS** (`sanro-ai-assistant.php`, `includes/widget.php`).
- Node syntax: **2/2 PASS** (`widget.js`, `widget-faq-smoke.cjs`).
- Widget FAQ smoke: **PASS**, including consented summary, consent reset, original URL restoration and local storage clearing.
- Build script syntax and `git diff --check`: **PASS**.
- QA ZIP: [`sanro-ai-assistant-0.9.7-dev-qa.zip`](../../dist/sanro-ai-assistant-0.9.7-dev-qa.zip), 30 entries; ZIP integrity **PASS**, standalone readme present.
- SHA-256: `6e2d8ca9a90f480e022c4b3698a430c93329518a89b4f5074b57b662d5611fb6` (recorded in [`SHA256SUMS`](../../dist/SHA256SUMS)).
- Isolated local fixture evidence only. No WhatsApp navigation, WP runtime, external provider, customer data or paid service was used; historical regression suite was not rerun.

## Progress and release limits

- Previous implementation estimate: **63.4%**. Current: **63.8%** (rounded **64%**), change **+0.4 percentage points** from the consent/review row (weight 8) moving from estimated 80% to 85%. See [the V1 weighted matrix](../feature-matrix-v1.md).
- Runtime acceptance remains **BLOCKED; 0 runtime gates verified**. Cross-device WhatsApp behavior, real browser rendering, privacy review, and WordPress/WooCommerce behavior remain unverified.
- This remains a development QA build, not V1.0.0-RC. Public customer AI stays OFF. Provider eligibility/cost/privacy, real shipment mapping, WooCommerce/HPOS/cache, install/upgrade, customer verification and commercial license decisions remain open. No paid fallback, extra spend, merge or LIVE deployment occurred.

Next: continue independent V1 feature closure; comprehensive audit and RC preparation remain contingent on implementation evidence, runtime access and Owner-dependent gates. **Action Owner: DIAM.**
