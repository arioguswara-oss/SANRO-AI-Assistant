# Native cycle 20 — 2026-12-03

Baseline: verified GitHub `develop` at `b437d8f4befe2c59c32b16117f5f33ef2295926c`, tree `87e42a141c9a485954ffc6115c9c2bff4f6be43d`, matching the local Cycle 19 worktree tree. Implementation, QA ZIP and checkpoint are on `develop` at `7716c0da8c28cf4fad4cacaf9ecfaacae2691443`; tree `35e839b2485a748ebf940cd0ed174201fe0e2f96` matches local source commit `647ee24c95c95327e1a2b0c8f2e3997c3f50da89`. Cycle plan: five related tasks.

## Completed

1. Added an unchecked-by-default handover consent control when a valid WhatsApp destination exists.
2. WhatsApp links can include a summary of only the last three unique public FAQs viewed in the current tab session, after the customer checks the separate consent. The summary uses curated FAQ index/fingerprint history, strips control characters, bounds each item and the final text, and excludes free-text chat and order details.
3. Links restore the saved base URL when consent is unchecked, so a prior consented click does not keep a summary in later unconsented clicks. WhatsApp links are identified explicitly and restricted to the HTTPS `wa.me` origin in the handler.
4. Added accessible styling and Indonesian/English consent copy; advanced plugin version to V0.9.6-dev and updated the changelog, install guide, weighted matrix and README.
5. Built and verified the current standalone QA ZIP and recorded its SHA-256.

## Evidence

- PHP lint: **2/2 PASS** (`widget.php`, plugin entry).
- Node syntax: **2/2 PASS** (`widget.js`, `widget-faq-smoke.cjs`).
- Widget FAQ smoke: **PASS**, including no summary without consent, consented FAQ summary, duplicate FAQ deduplication, base-link restoration when consent is removed, and no fetch call.
- Build script syntax and `git diff --check`: **PASS**.
- QA ZIP: [`sanro-ai-assistant-0.9.6-dev-qa.zip`](../../dist/sanro-ai-assistant-0.9.6-dev-qa.zip), 30 entries; ZIP integrity **PASS**, standalone readme present.
- SHA-256: `551661bda919f4721cd071e58484bcbc977c42f0afc394dc5cf3c520bf091e56` (recorded in [`SHA256SUMS`](../../dist/SHA256SUMS)).
- This is synthetic/local evidence only. No WhatsApp navigation, network/API, customer data, provider spend, or WordPress runtime was used; historical regression suite was not rerun.

## Progress and release limits

- Previous implementation estimate: **63.0%**. Current: **63.4%** (rounded **63%**), increase **+0.4 percentage points** from the conversation/consent row (weight 8) moving from estimated 75% to 80%. The fixed weights and row evidence are in [the V1 matrix](../feature-matrix-v1.md).
- Runtime acceptance remains **BLOCKED; 0 runtime gates verified**. Consent text, actual storefront rendering, WhatsApp deep-link behavior across devices, and privacy acceptance require later QA.
- The package remains a development QA build, not V1.0.0-RC. Provider eligibility/privacy/cost, WooCommerce/HPOS/cache, install/upgrade, customer verification, actual AgenWebsite metadata, and commercial license decisions remain open. Public customer AI stays OFF. No paid fallback, additional spend, merge or LIVE deployment occurred.

Next: continue independent V1 feature closure; keep runtime gates blocked until a permitted isolated runtime is available. Perform comprehensive security/privacy/performance/UI audit near the weighted threshold; RC requires runtime and Owner-dependent gates to close. **Action Owner: DIAM.**
