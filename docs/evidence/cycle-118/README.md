# Cycle118 — RC8 READY / actual preview & evidence

V0.11.18-dev · baseline `c0aa4950f13aef11e319d01ef009c5fe014c3e2a` · **synthetic provider acceptance; no actual Groq request or LIVE install**.

[ZIP RC8](../../../dist/sanro-ai-assistant-0.11.18-dev-personal-use-rc8.zip) · [Checksum](../../../dist/SHA256SUMS) · [Release](../../releases/personal-use-rc8.md) · [Configuration/data contract](../../configuration-agent-intelligence.md) · [Checkpoint](../../checkpoints/native-cycle-118.md).

## Final buyer screenshots

Actual existing WordPress/WooCommerce HTTPS loopback with Chromium. The FAQ→ordering-method conversation uses approved synthetic source body text and zero inference. Desktop typed FAQ, mobile320 FAQ button, mobile360 typed FAQ, mobile390 quick action each retain the same non-sensitive topic for the follow-up. UI geometry/colors/styles remain locked. Screenshots are actual browser captures, not generated mockups.

| Desktop1280 | Mobile320 | Mobile360 | Mobile390 |
| --- | --- | --- | --- |
| [Open](buyer-context-1280.png) | [Open](buyer-context-320.png) | [Open](buyer-context-360.png) | [Open](buyer-context-390.png) |

![Final actual buyer390](buyer-context-390.png)

## Administrator controls

[Behavior desktop1280](admin-behavior-1280.png) · [Behavior mobile390](admin-behavior-390.png) · [Operational quota mobile390](admin-quota-390.png). These main accepted captures are reused because administrator markup/styles are unchanged in the final topic fix. The visible Action Scheduler notice belongs to the existing QA environment; no WooCommerce/other plugin changes were made.

![Actual behavior controls390](admin-behavior-390.png)

## Acceptance receipts

| Evidence | Result / scope |
| --- | --- |
| [Baseline sync](sync.json) | All51 baseline plugin blobs match GitHub; local prior work preserved |
| [Targeted programs](targeted-tests.json) | 35 programs, 809 PASS markers (including shared fixture assertions); all exit0 |
| [Syntax](lint.json) | 59 PHP/Node/Python syntax checks PASS |
| [Runtime candidate](report-candidate.json), [all phase reports](orchestrator.json) | 136 recorded actual WP phase checks +9 orchestration checks; all PASS |
| [Concurrency](report-concurrency-result.json) | Four independent WordPress processes, exactly one remaining slot admitted; all attempted debits for denied admissions rolled back |
| [Resource limits](quota-limits.json) | 32 real SQL assertions: token minute/day, request minute/day/month, peer/global anti-spam, unknown-envelope retention; deliberately larger synthetic test ceilings isolate guards without settings/provider changes |
| [429/failure](report-failure.json) | Retained request/token debit, 900s pause, no retry; native FAQ and WhatsApp available |
| [Main browser](browser.json) | 72 existing WP/Chromium buyer/admin/form/security checks PASS |
| [Final context browser](browser-context.json) | 45 affected buyer checks PASS at1280/320/360/390, typed/button/action FAQ follow-up, clear/reload, no overflow/error |
| [Reuse provenance](browser-reuse-provenance.json) | Exact file/hash deltas; final actual package runtime plus focused context checks; no invented claim that the earlier full visual matrix used final bytes |
| [Upgrade/rollback](report-rollback.json), [restored](report-restored.json) | Raw settings/vault/new fields/counter preservation; RC7 package rollback; original QA restored |
| [Final exact ZIP runtime/independent cleanup](final-runtime.json) | Exact final RC8 installed/read-only verified/restored; no fixture table/user/circuit residue; actual day0/month3 and original circuit unchanged |
| [Package](release-validation.json) | Deterministic54-file ZIP, SHA256/source equality, safe paths, locked styles and unchanged ownership/vault/tracking/sizing sources |

Two intercepted synthetic production-generator invocations per final runtime: one valid grounded composition and one HTTP429. They are **not actual Groq/model-quality tests**. No real email, external HTTP/browser provider/courier request, cost, public listener, sudo, account-quota inspection, budget/circuit reset, merge or LIVE change. Public inference is enabled only in guarded synthetic fixtures and restored; upgrade does not auto-enable any grant.

Existing valid schema/OTP/ownership/AgenWebsite metadata/credential crypto/visual baseline evidence is reused; no unrelated cosmetic audit. InnoDB is required for multi-counter accounting. Persistent external object cache absent in QA; physical-device/LIVE-theme/vendor-runtime/model-quality UAT remain explicit boundaries. General free paraphrase/custom raw prompt execution is not claimed: only reviewed source spans and compiled style/peran controls are supported. Owner next validates the buyer widget after a separately authorized install/activation.

Publication commit `34ce0594dbc301753430bb58085f46fb6f34c93d` dipush dan79 tree paths cocok. [Publication receipt](publication.json) · [Hosted CI](github-ci.json): run47475389745 gagal sebelum eksekusi (runner_id0, steps kosong); penyebab belum terverifikasi, tanpa retry/biaya tambahan. Local acceptance PASS; hosted CI PASS tidak diklaim.
