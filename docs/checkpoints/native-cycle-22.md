# Native cycle 22 — 2026-12-03

Baseline: verified GitHub `develop` at `20671b166159ed9060847f4b0dc1f8582b168c03`, tree `20dbe507a09368b3993b2031b4a2c7d4038af714`, matching the local Cycle 21 tree. Implementation, QA ZIP and checkpoint are on `develop` at `5ff42d196fc1437bdef78185c710d1efb79e8d83`; tree `d5e8ebc4bc215d6189c329c5e06c02b5d139d084` matches local source commit `788f9e493378c688f8710fcc72bf44b221c28a35`. Cycle plan: five related tasks.

## Completed

1. Added an optional `auto` language setting; Indonesian and English remain explicit options and Indonesian remains the default.
2. The browser selects Indonesian or English locally from `navigator.language`; no locale is sent to WordPress, providers, or other services.
3. Localized core widget controls, accessibility labels, order/OTP feedback, catalog/estimate UI and fallback text. Admin-authored greeting, FAQ and source content remain unchanged.
4. Added targeted coverage for the `auto` setting and detected English controls; updated matrix, installation guide, changelog, plugin readme and README. Advanced version to V0.9.8-dev.
5. Built and verified the standalone QA ZIP and recorded SHA-256.

## Evidence

- PHP lint: **3/3 PASS** (`experience.php`, `widget.php`, plugin entry).
- Experience smoke: **PASS**, including valid `auto` setting and invalid locale fallback.
- Node syntax: **2/2 PASS** (`widget.js`, `widget-faq-smoke.cjs`).
- Widget FAQ smoke: **PASS**, including `en-US` detection, English UI labels, unchanged Indonesian FAQ content, and no provider/network call.
- Build script syntax and `git diff --check`: **PASS**.
- QA ZIP: [`sanro-ai-assistant-0.9.8-dev-qa.zip`](../../dist/sanro-ai-assistant-0.9.8-dev-qa.zip), 30 entries; ZIP integrity **PASS**, standalone readme present.
- SHA-256: `f3889b920d0a82b8429fbd23357c340097fa068bad8625937bfc978b19d7b09d` (recorded in [`SHA256SUMS`](../../dist/SHA256SUMS)).
- Source fixtures only; no WordPress runtime, real browser rendering, provider, customer data or paid service was used. Historical regression suite was not rerun.

## Progress and release limits

- Previous implementation estimate: **63.8%**. Current: **64.4%** (rounded **64%**), change **+0.6 percentage points** from the 12-weight widget/UX row moving from estimated 75% to 80%. The [weighted matrix](../feature-matrix-v1.md) contains the row estimates and evidence.
- Runtime acceptance remains **BLOCKED; 0 runtime gates verified**. Browser rendering and bilingual usability/accessibility still need real desktop/mobile acceptance.
- This remains a development QA build, not V1.0.0-RC. Provider eligibility/privacy/cost, WooCommerce/HPOS/cache, install/upgrade, customer verification, actual shipment metadata, commercial license decisions and comprehensive audit remain open. Public customer AI stays OFF. No extra spend, merge or LIVE deployment occurred.

Next: continue independent V1 feature closure; comprehensive audit near the weighted threshold and RC acceptance remain contingent on runtime and Owner-dependent gates. **Action Owner: DIAM.**
