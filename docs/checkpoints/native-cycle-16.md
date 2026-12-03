# Native cycle 16 — 2026-12-03

Baseline `9742e9b2eed184a639d2bf5139031a8d178eba31` (Cycle 15, `origin/develop` when work began). Runtime acceptance remains BLOCKED per prior evidence; no runtime inventory, install attempt, or old regression suite was repeated.

Cycle 16 implementation is on `develop` at commit `3846f35c1bee1187f1883f8aa6dea8a754982945`.

## Completed tasks

1. Hardened admin preview asset routing: only a `manage_options` user on `sanro-ai-settings` receives the assets. Non-string/malformed `page[]` input is safely ignored.
2. Changed approved KB page loading from one `get_post` call per configured ID to one bounded `get_posts` query, preserving allowlist order, a maximum of 60 IDs, public page/password checks, and content sanitization before source use.
3. Added smoke tests for the admin capability/page gate and KB query constraints; wired them into CI. No live WordPress runtime was required for these fixture tests.
4. Fixed admin preview offset parity: desktop preview clamps at 8–80 px, mobile at 8–150 px, and the mobile CSS variable updates with unsaved edits.

## Evidence

- PHP lint: **4/4 PASS** (`settings.php`, `knowledge.php`, and the two new PHP smoke files).
- Admin asset gate smoke: **5/5 PASS**, including malformed query handling.
- Knowledge source smoke: **6/6 PASS**, including no-query on empty allowlist, ordered/deduplicated IDs, public-only filtering, sanitized content, and 60-page limit.
- Admin preview Node smoke: **15/15 assertions PASS**, including desktop clamp and current mobile offset.
- Node syntax: **1/1 PASS** for the changed preview script.
- `git diff --check`: PASS.
- These are isolated fixtures. They do not prove actual WordPress query behavior or rendered admin/browser compatibility.

## Progress and limitations

Cycle 15 closed at 100% of its five planned cycle tasks. Cycle 16 is **100% (4/4 planned tasks accepted)**, cycle-local increase **+100 percentage points from the Cycle 16 start**. Overall V1 completion is not assigned a percentage because a weighted denominator spanning features and acceptance gates is not established.

Runtime acceptance remains **BLOCKED**. No WordPress/WooCommerce/HPOS installation test, database migration test, live browser render, provider call, external tracking request, real customer data access, release ZIP, merge, or deployment occurred. Cycle 12 regression results remain historical only. Public customer AI stays OFF pending verified provider eligibility, privacy, and cost controls.

Next: continue isolated feature completion and targeted checks; maintain pending Owner decisions for provider terms, actual shipment metadata, and license/commercial policy. Prepare a QA candidate ZIP and acceptance report only as far as current evidence supports; do not claim runtime PASS or final release readiness. **Action Owner: DIAM.** GO development; NO-GO release/production.
