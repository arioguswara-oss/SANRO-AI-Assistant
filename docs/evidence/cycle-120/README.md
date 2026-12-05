# Cycle120 — RC10 Groq multi-model evidence

**RC10 READY for Owner evaluation. Actual model-quality comparison: NOT EXECUTED.** Both model paths use synthetic WordPress HTTP transport only; zero actual provider requests, real mail or LIVE changes.

| Acceptance | Result |
| --- | --- |
| Targeted programs |12 primary programs +3 affected Settings dependency programs PASS;741 PASS markers including repeated shared fixtures |
| PHP/Node syntax |50 PASS |
| Existing WordPress/WooCommerce phases |139 checks across10 phases PASS;9 orchestration checks PASS |
| Focused administrator Chromium |17 checks PASS, desktop1280 and mobile390;4 actual screenshots |
| Exact release ZIP load / restoration |19 checks PASS;55 plugin files match source and installed archive |
| Shared quota |20B generator +20B connection fixture +120B generator consume the same3/day and3/month;600 trusted synthetic actual tokens |
| Concurrency |Four independent WP processes across two models contend for one shared remaining fixture slot: exactly one admitted, no partial charge from rejected workers |
| Circuit |120B synthetic429 retains request/token charge and Retry-After pause;20B cannot evade it by switching |
| Preservation |Original package/settings/vault ciphertext/counters/circuits/connection and routing records/cron/HPOS/theme restored; wp-config/wrapper byte-identical |

[Regression and unchanged-file hashes](targeted-regression.json) · [Compatibility documentation](compatibility.md) · [Candidate](report-candidate.json) · [Concurrency](report-concurrency-result.json) · [Browser](browser.json) · [After-browser state](report-after-browser.json) · [HTTP429](report-failure.json) · [Rollback](report-rollback.json) · [Cleanup](report-cleanup.json) · [Restored](report-restored.json) · [Orchestration](orchestrator.json) · [Final ZIP runtime](final-runtime.json) · [Package verification](release-validation.json).

Actual candidate captures:

- [20B retained on upgrade — desktop](admin-model-20b-1280.png)
- [120B selected, profile pending — mobile390](admin-model-120b-pending-390.png)
- [120B explicitly verified, desktop](admin-model-120b-verified-1280.png)
- [120B explicitly verified, mobile390](admin-model-120b-verified-390.png)

The connection result shown is a synthetic adapter fixture, not actual Groq account connectivity. A20B fingerprint does not certify120B. Historical records without model metadata are not backfilled. The existing Action Scheduler notice in QA is outside this plugin and was not changed.

Two initial attempts are retained under attempt-1/attempt-2 as **non-final**: an HTTP fixture approval was checked in HTTPS context and the source-review fingerprint correctly denied generation. Sanitized metadata identifies source_review while provider readiness/key-fixture matching were valid. Aligning the fixture's approved origin to HTTPS resolved the test setup; no source-review/security gate was weakened. Both attempts restored QA and sent zero provider requests. Only current root-level reports establish final acceptance.

RC9 immutable agent/native/widget/ownership/tracking/vault assets and their valid evidence are reused. The five Owner scenarios and paraphrases are synthetic transport checks; the [actual comparison procedure](../../uat/groq-model-comparison-rc10.md) remains pending new authorization. Actual120B account access/free eligibility, model quality, latency and production-device/cache compatibility are unverified. No new completion percentage is inferred, and hosted CI is recorded separately after publication.

Published implementation: `32c057f8b3c401a457776c30d34863a9b520c05a`;70 paths verified. [Publication](publication.json) · [Hosted CI](github-ci.json). Hosted CI failed before execution (runner_id0, empty steps); cause unverified. No hosted PASS claim or retry.

## Hermes Local CI integration

The existing SANRO Local CI pattern ran all51 `run:` commands from the pinned `native-smoke.yml` in a dedicated detached worktree. Final result: PASS, exit0,12,806ms, actual AI requests0. See the [receipt and full log](local-ci/README.md). One earlier adapter attempt used the wrong working directory and is retained as invalid/non-acceptance evidence; it was corrected before the final pass.
