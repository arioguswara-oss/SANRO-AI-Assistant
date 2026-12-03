# Native cycle 25 — 2026-12-03

Baseline: verified GitHub `develop` at `b995f57dcae83020237ec2b33909ca07a9a37772`, containing Cycle 24 checkpoint and QA package. Cycle 25 source, package, matrix and documentation were committed to `develop` at `9ca09fffb2ce11ade10776890f2febe0d5035ec3`, tree `bb28b20bc44d48af68c9acbddf8de3b489ce33b6`; this corresponds to local source commit `938f527564994e3f2930f0ec1214c0102db31555`.

## Completed

1. Localized the widget root support name and close-button accessible name for Indonesian and English.
2. Kept the localized launcher and conversation accessible names consistent with the same selected interface language.
3. Extended the targeted widget fixture to assert all four accessible names while retaining the existing FAQ and consent behavior checks.
4. Updated the evidence-weighted V1 matrix, install guide, plugin readme, README and changelog for V0.10.1-dev.
5. Built and verified the standalone QA ZIP.

## Evidence

- Node syntax (`assets/widget.js`, `tests/widget-faq-smoke.cjs`): **PASS**.
- Targeted widget FAQ smoke: **PASS**; local FAQ remains available if review storage fails or returns no answer. Assertions include Indonesian/English root, launcher, panel and close names.
- PHP lint (plugin entry): **PASS**.
- `git diff --check`: **PASS**.
- ZIP integrity and standalone readme: **PASS**, 30 entries.
- QA ZIP: [`sanro-ai-assistant-0.10.1-dev-qa.zip`](../../dist/sanro-ai-assistant-0.10.1-dev-qa.zip).
- SHA-256: `f6e05d46ed720f357e5727b24690c3736327bdda079fda0440888b3474c810c7` (recorded in [`SHA256SUMS`](../../dist/SHA256SUMS)).
- Browser fixture only; no WordPress runtime/browser engine, production/customer data, provider request or paid service was used.

## Progress and release limits

- Previous implementation estimate: **65.5%**. Current: **65.8%** (rounded **66%**), change **+0.3 percentage points** from the responsive widget row (weight 12) moving from 80% to 82.5%. The fixed weights and row-level evidence are in the [V1 feature matrix](../feature-matrix-v1.md).
- Runtime acceptance remains **BLOCKED; 0 runtime gates verified**. A Node DOM fixture does not establish desktop/mobile rendering, screen reader behavior or WordPress runtime compatibility.
- This remains a development QA build, not V1.0.0-RC. Provider eligibility/privacy/cost, WooCommerce/HPOS/cache, install/upgrade, customer verification, actual shipment metadata, commercial license decisions and comprehensive audit remain open. Public customer AI stays OFF. No extra spend, merge or LIVE deployment occurred.

Next: inspect the remaining independently closable AI Router/security and Knowledge Base gaps without making provider requests or inventing business policy. **Action Owner: DIAM.**
