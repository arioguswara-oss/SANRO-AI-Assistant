# Personal Use RC1 — Cycle 103

**RC READY**, 2026-12-04. Repository `arioguswara-oss/SANRO-AI-Assistant`, target `develop`, exact source baseline `91c8cb911a1d632824f3c79c1b65818f97dae207` (Cycle 102). Personal-use packaging and acceptance only; no product source changes, merge or LIVE deployment.

## Package

- ZIP: `dist/sanro-ai-assistant-0.11.11-dev-personal-use-rc1.zip`
- SHA-256: `a7094e193370e9084126270459264db15356a03b67ab9b0abf6382ac309da1e1`
- 41 files; exact packaged bytes match tested source and the reproducible `0.11.11-dev-qa.zip`. Internal WordPress version remains **0.11.11-dev** intentionally: RC1 identifies the distribution/acceptance channel without changing the tested code.
- No license activation/enforcement required for this personal pilot. Commercial licensing deferred; WPCS cosmetic backlog informational. Visual Sandra Baseline V1 LOCKED.

## Acceptance

12 targeted lint/fixture commands PASS, 92 assertions; Python runner syntax checked. Actual existing isolated WordPress/WooCommerce: **41 phase checks + 5 orchestrator checks PASS**, including 26 candidate fixture checks. See [validation](../evidence/cycle-103/release-validation.json), [tracking/customer runtime](../evidence/cycle-102/report-fixtures.json), [restoration](../evidence/cycle-102/report-restored.json) and [fixture output](../evidence/cycle-103/targeted-tests.json).

Native metadata acceptance uses actual WooCommerce CRUD with two synthetic orders and one synthetic customer. AgenWebsite **9.3.0 version is simulated**, not installed or activated in QA. The metadata contract is backed by the Owner-supplied matching vendor source recorded in Cycles 100–101. Supported cases: owner JNE link, guest JNT resi/stored state with no guessed URL, missing resi, conflicting resi withholding stale status, foreign/logged-out denial, guest OTP consume/replay denial, deterministic FAQ and admin opt-out. No actual vendor courier entitlement or refresh behavior is certified.

Groq readiness reuses Cycle 90 successful official WordPress TLS wire acceptance and Cycles 93–94 synthetic strict KB grounding, consent/privacy, bounded token/rate/budget/circuit evidence. The source selector returns an approved native source; it does not generate arbitrary customer answers. Public inference remains OFF. Runtime confirms counters **day 3/month 3**, circuit unchanged, no outbound attempt or key-file access. No new provider request, quota probe, circuit reset or budget refund. A ready package does not imply public inference is enabled or a daily slot is available. Paid fallback and other provider lanes remain OFF.

Cycles 84–86 valid HPOS ON/OFF, TLS/cookies/nonce/logout, simultaneous OTP/locks/budgets, retention, upgrade and matched database/package rollback evidence reused. Cycles 91–92 visual acceptance reused without redesign. No unrelated provisioning, WPCS or regression rerun.

## Personal-use boundaries

Native shipment reads still require `SANRO_AI_SHIPMENT_QA=true` and admin `shipment_verified`; automatic selection requires `AW_SHIPPING_VERSION==='9.3.0'` and both AWB/courier mapping fields blank. These are prerequisites for an authorized future pilot, not configuration changes made by this cycle. Courier identity follows the stored AgenWebsite order metadata. Completed WooCommerce status alone is not delivery proof. Stored tracking status is a snapshot, not a real-time guarantee. Guest direct links are limited to verified metadata or source-derived JNE/POS URLs; other carriers can return resi/status without a link. No new API, polling, webhook or forced refresh.

Customer verification gates remain default OFF; TLS and synthetic-only OTP were tested. Real email deliverability, vendor runtime/entitlement, physical devices, production theme and SANRO Studio behavior are outside this RC acceptance. No Studio, AgenWebsite, Aksita or production configuration changes. GitHub returned no push workflow runs for the Cycle 102 HEAD and no steps for the previously failed job; remote CI success is not claimed. Local targeted verification is recorded independently. Historical commercial scope remains 89.15%; it is not the personal RC acceptance percentage.

RC READY means the default-off personal-use candidate is packaged, tested within these limits and reviewable. Activation/deployment and public inference remain separate Owner-authorized actions. There is no material proven plugin blocker in the executed scope.

## Rollback

See [rollback procedure](personal-use-rc1-rollback.md). Existing QA package/settings/cron/HPOS/schema were restored, synthetic rows removed and temporary deny guard removed. No persistent safety-gate or outbound exception remains. Existing provider budget/circuit retained exactly.
