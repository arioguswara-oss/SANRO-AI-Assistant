# Native cycle 14 — 2026-12-03

Baseline `12d751b4b080f1c6e73d267a26dba52c7af7805a` (`origin/develop`), Cycle 13 Task 1 evidence retained. Plugin development version advances from V0.9.1-dev to **V0.9.2-dev** to refresh asset/build identity; version is not used as a progress estimate.

## Completed tasks

1. Hardened the OpenRouter synthetic QA request with explicit `data_collection=deny`, `zdr=true`, and `require_parameters=true`, retaining fixed endpoint, TLS verification, 12-second timeout, response-size limit, `:free` model validation, zero-price request guard, and provider fallback disabled. The adapter still accepts only a grounded source index.
2. Extended conservative Knowledge Base retrieval to match query terms across an approved page's title and stored excerpt. All significant terms must be present in one approved source; out-of-source terms and ambiguous source sets still abstain. No raw customer question is sent to the provider ranking adapter by this change.
3. Added a local desktop/mobile live preview to the admin settings page. It reflects unsaved identity, greeting, color, size, radius, side, and offset settings; preview text uses `textContent`; no API or shop request is made. An avatar ID changed in the form previews after save because the attachment URL is not resolved in the browser.
4. Added targeted provider and admin-preview smoke coverage, and wired their smoke/syntax checks into the development build and CI workflow. Bumped the development version/build archive name to V0.9.2-dev for cache identity.
5. Recorded this evidence checkpoint.

## Evidence

- PHP lint: **7/7 PASS** for the changed PHP source and smoke files.
- OpenRouter provider smoke: **10/10 PASS**. Stubs captured the synthetic request; no credential or network request was used.
- KB retrieval smoke: **11/11 PASS** including excerpt hit, unmatched terms, ambiguity and grounded-source checks.
- Experience smoke: **14/14 PASS**.
- Admin preview Node smoke: **12/12 assertions PASS** for desktop/mobile state, setting updates, safe text, invalid color fallback and panel toggle.
- Node syntax: **3/3 PASS** for widget JS, admin preview JS and its smoke harness.
- `git diff --check`: PASS.
- A Playwright render attempt could not launch Chromium: the process exited before page creation with `crashpad ... Operation not permitted`. This is a blocked browser check, not a UI runtime PASS. Replaced its test path with the passing local DOM stub; actual desktop/mobile rendering remains pending.
- No full prior regression suite rerun. Cycle 12's 142/142 smoke, 35/35 lint and 37/37 source manifest remain historical only.

## Progress and limitations

Cycle 13 checkpoint: 20% of its five task slots accepted (runtime inventory complete). Cycle 14: **100% (5/5 cycle tasks accepted)**, cycle-local increase **+80 percentage points**. Overall V1 completion is not assigned a percentage because there is no validated weighted denominator across implementation and acceptance gates. This work completes three implementation gaps; it does not complete the V1 feature set.

Runtime acceptance remains **BLOCKED** pending an authorized isolated WordPress + WooCommerce + PHP MySQL-driver + MariaDB runtime. Browser-rendered UI acceptance also remains pending. Public customer AI remains OFF until provider eligibility, privacy and cost controls are verified. No OpenAI-compatible provider was added or enabled; paid fallback remains prohibited. Actual AgenWebsite shipment metadata, commercial license policy and external tracking terms remain pending and were not invented. No provider request, paid usage, customer data, release ZIP, merge or deployment occurred.

Next: continue remaining standalone implementation gaps, preserve the provider and privacy gates, then build a QA candidate ZIP and acceptance report. Do not mark runtime PASS or V1.0.0-RC ready until required runtime gates pass. **Action Owner: DIAM.** GO development; NO-GO release/production.
