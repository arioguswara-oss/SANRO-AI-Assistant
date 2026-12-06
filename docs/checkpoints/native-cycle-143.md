# Cycle 143 — Beginner admin navigation candidate

Baseline code: `5a15a2d8ed2cae4a5d68d80a90219f1fe63e3817` (RC14 core `0.11.25-dev`). Current develop before this evidence update: `c55b7d5a006746c2119c43eafcebdd702cf4adf4`. No LIVE changes.

- Five primary navigation groups: Dashboard, Asisten Saya, Pengetahuan Toko, Percakapan, Pengaturan.
- Six secondary pages registered as hidden submenus with `manage_options`; native URLs retained.
- Setup guide collapsed by default; direct links from primary groups; two-column narrow-screen navigation.
- Existing sections, assets, capability checks, nonce, save, locks, provider and quota methods remain unchanged in the Cycle 143 code diff.
- Targeted lint: PHP syntax PASS for `includes/admin-ui.php` and `tests/admin-navigation-rc14-smoke.php`.
- Targeted regression: `tests/admin-navigation-rc14-smoke.php` PASS; verifies primary navigation, hidden routes, capability registration, setup progressive disclosure, and static mobile safeguards.
- Bridge RC8 contract files are unchanged by code commit `5a15a2d` (no matching Bridge file diff).
- Existing Hermes Local CI adapter, one run against source `c55b7d5a006746c2119c43eafcebdd702cf4adf4`: **52/52 steps PASS**, 0 failures, exit 0, 14,365 ms; actual AI requests 0. Workflow SHA-256 `8ca7c229a90f8c3fd690eece76e6267722d085917e3dbcbd3be98baee0d45667`; raw log SHA-256 `a4ebffaa0e65249cb45d962014da7343ad88838339d4a4cd2bf755e586adc8f1`. Receipt/log: [Cycle 143 evidence](../evidence/cycle-143/README.md).
- Evidence log is compressed and archived at `docs/evidence/cycle-143/native-smoke.log.gz`; its SHA-256 is recorded in the receipt. No GitHub Actions run was requested or used for validation.
- Status: code lint and static/native smoke acceptance PASS. Browser/admin runtime UAT, mobile screenshots, wizard refinement, non-admin Bridge runtime UAT and end-to-end WordPress validation remain unverified. Therefore this is **not runtime-acceptance complete** and no release ZIP or deployment is approved.
- No AI provider call, LIVE deployment, production merge, or API request was performed.

## Verification receipt
- Targeted regression and lint outcomes: PASS.
- Hermes Local CI: PASS, 52/52, exit 0, 14,365 ms.
- Bridge RC8 code contract diff: none.
- Candidate readiness: targeted code/CI checks PASS; runtime and browser UAT PENDING.
