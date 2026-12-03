# Native cycle 18 — 2026-12-03

Baseline: verified GitHub `develop` at `97bca164114527abcc5e19697d10376668043760`, tree `ae32ecac766277334abd22a681719bdf1504bdd5`, matching the local Cycle 17 worktree tree. Implementation, QA ZIP and checkpoint are on `develop` at `d1041856cc8e55973b4ab0efd14e2892d824ce57`; tree `b9d52b791d21d810a9a5f71831205fde04a81bd0` matches local source commit `443aa4dcf36ccd62ce30cf15c4b26c822794806e`. Cycle plan: five related tasks.

## Completed

1. Implemented the missing configured FAQ quick action. Admin configuration now accepts `Label | faq | exact FAQ question`; only a configured FAQ is rendered, and a click answers locally from the FAQ index without a KB/AI request.
2. Created the transparent [V1 feature matrix](../feature-matrix-v1.md), with 12 weighted rows totaling 100 points and separate implementation/runtime states.
3. Added isolated QA install instructions, standalone plugin readme, and repository changelog. Documented unsupported/runtime-blocked behavior and Owner-dependent decisions without inventing policy or integration metadata.
4. Fixed the development build script's stale package version, added a Python stdlib ZIP fallback when the `zip` executable is absent, and built the V0.9.4-dev QA package.
5. Recorded package integrity, acceptance evidence, progress and remaining blockers in this checkpoint and README.

## Evidence

- PHP lint: **4/4 PASS** for changed PHP source and targeted fixture.
- Experience smoke: **14/14 PASS**, including exact FAQ action allowlisting and rejection of an unknown FAQ.
- Widget FAQ smoke: **PASS**, including local quick-action answer with no fetch call.
- Node syntax: **2/2 PASS** (`widget.js`, `widget-faq-smoke.cjs`).
- Build script shell syntax: **PASS**; source tree whitespace check: **PASS**.
- QA ZIP: [`sanro-ai-assistant-0.9.4-dev-qa.zip`](../../dist/sanro-ai-assistant-0.9.4-dev-qa.zip), 30 entries; ZIP integrity **PASS**, plugin header and standalone readme present.
- SHA-256: `63af02697a1a7c5b9bab6c6c4c9063e5d2fdc95f7c0bcc47a065cdfc1c1f41de` (also recorded in [`SHA256SUMS`](../../dist/SHA256SUMS)).
- ZIP command-line utility is absent, so the archive was produced and validated with Python's standard-library `zipfile`; no dependency was installed. Full historical smoke suite was not rerun.
- Tests are isolated local fixtures. No WP/Woo runtime, browser rendering, API provider, courier request, customer data or paid service was used.

## Progress and release limits

- Previous estimate reconstructed on this same matrix: **59.8%**. Cycle 18 current implementation completion: **62.4%** (rounded **62%**), increase **+2.6 percentage points**. Increase comes from configured FAQ quick action coverage (weight 8, estimated 75%→85%, +0.8 points) and package/install documentation evidence (weight 4, estimated 30%→75%, +1.8 points). Row-level estimates and evidence are in the matrix; this is not a version-based measure.
- Runtime acceptance: **BLOCKED; 0 runtime gates verified**. No install/upgrade, database schema, HPOS, cache, real OTP/email, ownership, real provider eligibility/privacy/cost, or rendered desktop/mobile acceptance is claimed.
- The ZIP is a **development QA package, not V1.0.0-RC**. Public customer AI remains OFF. Actual AgenWebsite shipment keys/host, provider terms and cost feasibility, and commercial license decisions remain pending. No paid fallback, additional spend, merge or LIVE deployment occurred.

Next: continue closing independent V1 partials; keep runtime acceptance BLOCKED until an authorized isolated WP/Woo/PHP MySQL-driver/browser environment is available. Perform comprehensive security/privacy/performance/UI audit near the weighted completion threshold, then prepare an RC only after runtime and Owner-dependent acceptance gates close. **Action Owner: DIAM.**
