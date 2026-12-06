# Cycle 143 evidence

- Source under test: `c55b7d5a006746c2119c43eafcebdd702cf4adf4` (contains code commit `5a15a2d8ed2cae4a5d68d80a90219f1fe63e3817)).
- Targeted PHP lint: `includes/admin-ui.php`, `tests/admin-navigation-rc14-smoke.php` — PASS.
- Targeted test: `php tests/admin-navigation-rc14-smoke.php` — PASS, including five primary groups, manage_options on primary and legacy routes, active group routing, secondary route access, setup progressive disclosure, mobile static CSS checks.
- Full existing Hermes Local CI adapter/native smoke suite: **52/52 steps PASS**, 0 failed, exit 0, 14,365 ms. Actual AI provider requests: 0.
- Workflow SHA-256: `8ca7c229a90f8c3fd690eece76e6267722d085917e3dbcbd3be98baee0d45667`.
- Adapter SHA-256: `6a5a34d9baa26c7c031abd4007a385c4d3bd9275d90549ce1b47649f4a8dd393`.
- Raw CI log SHA-256: `a4ebffaa0e65249cb45d962014da7343ad88838339d4a4cd2bf755e586adc8f1`; compressed archived log SHA-256 is in `receipt.json`.
- This is static/synthetic acceptance. The targeted test itself says it is not a browser or WordPress runtime test. Admin runtime/mobile screenshots and Bridge non-admin runtime remain pending.

- UAT package prepared after CI: `dist/sanro-ai-assistant-0.11.25-dev-cycle143-uat.zip`, SHA-256 `025989a68429eed2e370166ddbf946f164f0feba737cbcaa8cb5d8c83675905c` (148,658 bytes; 56 plugin files; ZIP test and UI source match PASS).
- The older RC14 artifact was stale for this UI change and was not reused. Cycle 143 UAT ZIP and rollback instructions: `docs/releases/cycle-143-uat-handoff.md`, `docs/releases/cycle-143-uat-rollback.md`.
- Human UAT/runtime acceptance remains pending; no installation/deployment occurred.
