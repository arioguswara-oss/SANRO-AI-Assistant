# Cycle95 — comprehensive security/DB audit and controlled remediation

2026-12-04. Baseline develop `9c8f0f3667c9f9b0e416b5d1e3db161fb3f36ffd`, V0.11.5-dev. Candidate **V0.11.6-dev**. Visual Baseline V1 LOCKED; widget/settings/icons/CSS/JS and Studio unchanged.

## Five tasks and result

1. Reviewed **all119 baseline security/database WPCS findings** with immutable package line hashes, method/location, disposition and evidence in [the ledger](evidence/cycle-95/security-db-triage.json). Reproducible index: `scripts/qa-triage-95.py`. No blanket rule exclusion or suppression.
2. Fixed defensive validation gaps, then ran **three controlled whitespace batches of three server modules**, with identical executable-token/literal fingerprints before/after each formatting operation and impacted regression after every batch. Functional hardening is separately identified; formatting fingerprints do not imply those functional changes are equivalent to baseline.
3. Audited auth/OTP/REST/SQL/credentials/prompt boundaries/privacy/rates/budgets by source flows plus valid prior runtime/concurrency evidence. See [security review](security-audit-cycle-95.md).
4. Installed the candidate ZIP temporarily on existing isolated WordPress QA: **34 candidate fixture checks PASS**, **11 restoration checks PASS** plus baseline/cleanup/orchestrator checks. Used synthetic pages/customer/orders, in-memory intercepted OTP and injected synthetic provider callback. No new HTTP listener or real provider transport.
5. Saved before/after WPCS, targeted regression, reproducible ZIP/checksum, checkpoint and matrix. Public inference remains OFF; implementation89.15%, release NO-GO.

## Hardening and 119-finding disposition

- Credentials now require1–512 printable ASCII bytes with no whitespace/control/non-ASCII byte; invalid constant types cannot become the string `Array`. Legacy OpenRouter/OpenAI-compatible/Gemini/usage/plan checks now match the stronger Groq boundary. Invalid credentials are refused before budget reservation and before HTTP. No key is trimmed, read from a file, persisted or logged. Provider privacy/no-cost/admin/free-model gates remain independent and default OFF.
- Rate identities use bounded scalar server REMOTE_ADDR, native IP validation and canonical IPv6. Malformed values share a conservative unknown bucket; forwarded headers never create a new identity. Existing valid IPv4 identity and SQL admission limits remain unchanged. No rate/budget reset was performed.
- The nonce handler now rejects non-string/oversized/control/backslash Origin before parsing, and denies userinfo/query/fragment/path or foreign origin. Existing TLS/login/POST, cookie ownership and REST nonce gates remain. Tests include malformed arrays and denied guest/non-TLS calls.

Ledger totals:59 intentional direct-SQL/cache advisories;20 trusted-identifier injection false positives;8 read-only nonce recommendations;13 downstream-validation false positives;4 static SVG false positives;2 strict-method comparisons;10 prior peer warnings consolidated into a validated helper;2 Origin boundaries hardened;1 catalog performance advisory retained. These sum119, not119 newly fixed vulnerabilities. No exploitable SQL/CSRF/XSS path is inferred from a scanner message alone.

WordPress7.1.5 `wpdb::set_prefix` was checked in existing core: non-alphanumeric/underscore prefix is rejected. Plugin table helpers accept no request-controlled identifiers; values remain placeholders/typed wpdb operations. Atomic operations/fencing must retain uncached SQL. Static SVG return contract uses only local allowlisted constant paths. Read-only GET markers/notices cannot authorize mutation; mutating admin handlers keep capability and nonce checks. New helper's two scanner warnings remain counted: the scalar/45-byte/IP/inet validation is downstream of the raw read and tested in fixtures/runtime. No global custom sanitizer whitelist or scanner suppression was added.

## WPCS and regression

| Scope | Before Cycle94 | Final Cycle95 | Change |
|---|---:|---:|---:|
| WPCS errors |16,596|12,679|−3,917|
| WPCS warnings |703|531|−172|
| Fixable findings |16,447|12,375|−4,072|
| Security/DB messages |119|111|−8|

**WPCS remains FAIL.** All remaining messages are retained, including reviewed false positives and intentional SQL advisories. This is no blanket security clearance or standards PASS. Locked toolchain reused from Cycle94; no new install/provisioning/network requirement. PHPCompatibilityWP2.1.8/engine9.3.5 still reports zero findings for configured8.0–8.5, with the prior modern-PHP coverage limitation explicitly retained.

Final impacted regression: **18 programs/456 assertions PASS**. Batch1 broader fixture set21/495; batches2/3 respectively8/257 and5/123. Do not sum repeated assertions as unique coverage. Prior browser, TLS/cookies, separate-connection SQL/OTP/locks/budgets, HPOS, upgrade/rollback, retention and visual acceptance evidence reused. SQL statement/locking algorithms were not changed. [Final targeted](evidence/cycle-95/targeted.json), [comparison](evidence/cycle-95/wpcs-comparison.json), [complete final scan](evidence/cycle-95/final/wpcs-full.json.gz), [batch token evidence](evidence/cycle-95/format-batch-1.json).

## Runtime and preservation

After9 trailing spaces left by the formatter were removed, executable token/literal hashes stayed identical. The final ZIP was separately installed, loaded and restored; the full unaffected OTP scenario was not repeated. [Package correspondence](evidence/cycle-95/runtime-functional-package.json), [final exact load](evidence/cycle-95/final-load/orchestrator.json).

Existing QA candidate (same executable code as the final whitespace-clean ZIP) verifies input/credential boundaries, canonical IPv6, native REST responses and public-off ambiguity, POST-only knowledge route, valid/invalid nonce, own/foreign synthetic order, logged-out denial, synthetic OTP consumption/replay and exhausted-cap/provider denial. Provider callback is synthetic and not invoked because real usage is exhausted; successful Groq selection remains an offline transport fixture. Denial is observed through the full safety chain; no per-gate SQL tracing claim is made. Prior actual fixed synthetic Groq evidence reused without another request.

Counters remain **day3/month3**, circuit option/timeout unchanged. Original V0.11.0-dev package restored byte-for-byte; settings/cron/HPOS/schema restored; own2pages/2orders/1customer removed, consumed own OTP challenge cleaned, process gates and MU guard removed. OTP was intercepted in memory; no PHPMailer/provider send. Operational OTP/rate admission slots consumed by the fixtures were not reset. No actual customer data/key file, public port, sudo, extra cost, merge or LIVE deployment.

[Runtime fixture report](evidence/cycle-95/report-fixtures.json), [restored](evidence/cycle-95/report-restored.json), [orchestrator](evidence/cycle-95/orchestrator.json).

ZIP40files `dist/sanro-ai-assistant-0.11.6-dev-qa.zip`; SHA-256 **5bac58fda81905da1ef9a455cb1efcc17ea87dbd1b74f70d83de95ebbe61168b**. [Integrity](evidence/cycle-95/package-integrity.json), [checkpoint](checkpoints/native-cycle-95.md), [matrix](feature-matrix-v1.md). Historical packages/evidence immutable. Material remaining closure: bounded further standards remediation; authoritative AgenWebsite metadata/host; license issuer/policies; supported-version/device/Studio and Owner release acceptance. No percentage inflation or public activation.
