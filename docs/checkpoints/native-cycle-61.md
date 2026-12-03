# Cycle 61 checkpoint — calendar-month tracking budget

- Previous implementation estimate: **77.90%** (Cycle 60). Current: **78.10%** (**78% rounded**, +0.20 percentage points). Shipment tracking row (weight 8) advances from 67.5% to 70%, adding 0.20 weighted points; all other rows are unchanged.
- Runtime acceptance: **BLOCKED**. Rate reservation uses a synthetic database fixture; concurrent writes and real schema behavior remain unverified.
- Feature work: tracking's configured monthly cap now uses a UTC calendar-month key and expires at the following month boundary (plus cleanup grace), with an atomic database upsert/counter. The previous fixed 30-day epoch window did not align to a calendar month. Daily cap and per-order/hour guard remain unchanged; no courier request is implemented or sent.
- Source changes: `includes/actions.php`, `includes/tracking-cache.php`, `tests/actions-calendar-rate-smoke.php`, tracking-cache fixture; version/changelog, feature matrix, install guide and standalone QA package updated.
- Branch: `develop`; local source commit **ae9021eb11c1c2c4983fc2e0b7c763ae8c00418d**; GitHub source commit **675f64e2f3bf5b4685b35980838317693bb71132**. This checkpoint commit follows the source update.
- QA evidence: PHP lint passed for Actions, cache and new test; calendar rate fixture passed UTC month key/expiry, cap and invalid cap cases; tracking cache fixture passed lease/dedupe/delivered/rate cases; `git diff --check` passed. ZIP `testzip`, version/stable tag checks passed.
- QA ZIP: `dist/sanro-ai-assistant-0.10.36-dev-qa.zip`; SHA-256: `b7f57190b1a22de9bdbcf38b8b03eb9d084d3c7536493dfbca6fea1fff794df4`.
- Material blockers: isolated WP/Woo runtime/browser remains unavailable; provider privacy/no-cost verification remains unset; actual carrier mapping/API is not approved; license issuance/commercial terms remain pending Owner. No provider/courier API request or additional cost occurred.
- Next: continue source-level feature closure toward 90%; runtime acceptance remains separately blocked. Owner action: **DIAM**.
