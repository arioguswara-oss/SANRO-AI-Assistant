# Cycle98 — guarded structural standards remediation

2026-12-04. Baseline develop `024a886e7e0a9ee638aa7ea0a49b6f7211b6e1c5`, V0.11.8-dev. Candidate **V0.11.9-dev**. Automatic continuation of Cycle95; five task groups: semantic safeguards/scope, controlled structural batches, impacted regression/full scan, minimal exact-package runtime/restoration, consolidated evidence/package/checkpoint.

## Controlled changes and semantic limits

Eleven3-file structural batches add braces and conventional array syntax/trailing commas, followed by eleven3-file passes making **197 previously implicit-public methods explicitly public** and cleaning newly exposed whitespace. Private/protected methods stay private/protected. No signatures, parameter names, model IDs, SQL/arguments, admission limits, locks, expiry, prompt context or markup literals change. Root version metadata is bumped separately.

Every batch has matching normalized ext-ast120 fingerprints before/after. The guard ignores source line/doc metadata, normalizes equivalent array spelling and PHP's default-public spelling, and permits symmetric equality ordering only when at least one operand is a pure scalar/constant literal or constant array. It never normalizes arbitrary constants/autoloads, function-call order, private/protected changes, SQL/string changes or pre/post-increment differences. **10 positive/negative guard self-tests PASS**, including rejected gate, SQL, hidden markup, access and call-order mutations. All22 batches pass without fallback/reversion. This is a bounded semantic safeguard plus regression, not a formal proof for arbitrary PHP transformations. [Guard](../scripts/php-ast-fingerprint.php), [self-test](evidence/cycle-98/ast-guard-self-test.json), [batch1](evidence/cycle-98/ast-batch-1.json), [final batch1](evidence/cycle-98/ast-final-batch-1.json).

Audit ext-ast1.1.3 was downloaded with Ubuntu repository verification and extracted/loaded only in `/tmp`; system PHP, wrapper and QA PHP extensions are unchanged. Existing WPCS/PHPCS/XML tooling reused. Full scanner rules stay unchanged; formatter rule selection is not a scanner exclusion. No blanket/per-location suppression added.

## Regression and WPCS comparison

**37 unique affected programs /687 assertions PASS**, with all per-batch results retained and repeated assertions deduplicated in [the final summary](evidence/cycle-98/targeted.json). Prior API wire, OTP/cookie/TLS, SQL concurrency, HPOS, retention, rollback and browser/device evidence reused; no new real-provider request or broad repeat of unaffected browser tests.

| Scope | Cycle97 | Cycle98 final | Cycle94 original |
|---|---:|---:|---:|
| WPCS errors |2,003|556|16,596|
| WPCS warnings |97|79|703|
| Security/DB messages |111|111|119|

**WPCS remains FAIL**, not a clean standards or production-security certificate. All119 original findings have Cycle95 dispositions;111 current scanner messages remain counted. The peer helper consolidation removed8 net messages without suppressing any rule. Remaining categories are explicitly classified in [remaining standards](evidence/cycle-98/remaining-standards.json):205 missing function comments,145 comparison-order conventions, file/class/property/parameter documentation,32 class filename and7 multi-object file conventions, reviewed intentional SQL/validation/static-SVG/read-only nonce advice, and small interface/fallback/protocol/style advisories. Reviewed false positives do not become scanner PASS. [Comparison](evidence/cycle-98/wpcs-comparison.json), [complete final findings](evidence/cycle-98/final/wpcs-full.json.gz).

Residual expression warnings are traced: Origin/body assignments are strictly checked before use; short ternaries implement intentional validated fallback; the empty router catch intentionally prevents key/body/exception leakage; offline-license bounded base64 and native canonical JSON are data/signature operations, not executable obfuscation, and OpenSSL failures are explicitly checked/sanitized. No additional unresolved material security/runtime defect was established by this residual source review. Documentation/naming/style work remains tracked; architectural module renaming/splitting was not mixed into security remediation. PHPCompatibility zero findings retain the older9.3.5 engine/modern-version acceptance limitation.

## Runtime, visual and safety preservation

Final40-file ZIP loaded temporarily on existing isolated WordPress: **14 minimal smoke checks PASS** for classes/schema, synthetic native FAQ via in-process REST and usage/circuit preservation. Original V0.11.0-dev package restored byte-for-byte, settings/cron/HPOS/schema restored, MU guard removed. Usage remains **day3/month3**, circuit value/timeout unchanged. No reset/refund; provider/public inference and paid fallback OFF. No real API/mail/key-file/customer-data access, new listener, provisioning, sudo, extra spend, merge or LIVE. [Runtime](evidence/cycle-98/report-fixtures.json), [restore](evidence/cycle-98/report-restored.json), [orchestrator](evidence/cycle-98/orchestrator.json).

Visual Baseline V1 design remains LOCKED. CSS/JS are byte-identical; widget/settings/icons markup/control flow are preserved by matching normalized AST and literal data. No logo, color, size, position, feature or Studio change. Existing visual acceptance remains valid for the unchanged design; no new physical-device/buyer-theme acceptance is claimed. [Renderer structural proof](evidence/cycle-98/ast-final-batch-11.json).

ZIP `dist/sanro-ai-assistant-0.11.9-dev-qa.zip`, SHA-256 **2741bd13b03b25d259029266f1575082dc9d1a323ee57e1993cd8b911f3620dc**. Every source byte matches the package; historical published ZIPs/evidence preserved. [Integrity](evidence/cycle-98/package-integrity.json), [checkpoint](checkpoints/native-cycle-98.md), [matrix](feature-matrix-v1.md).

Implementation remains89.15%; no scope/acceptance credit invented for formatting. Release **NO-GO**: standards backlog remains visible, and verified AgenWebsite metadata/host, license issuer/policies, supported-version/cache/device/Studio and Owner release acceptance remain open. Material safety/runtime remediation identified in this scoped review is complete; automatic Cycles95–98 did not introduce new features or continue cosmetic architecture churn.
