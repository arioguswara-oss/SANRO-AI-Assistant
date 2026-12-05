# Personal Use RC10 — V0.11.20-dev

**RC10 READY** for Owner evaluation after local targeted/runtime acceptance. Upgrade retains existing20B selection;120B is the primary quality-evaluation candidate and requires administrator choice plus model-relevant profile verification. Actual model quality is **NOT TESTED**.

[ZIP RC10](../../dist/sanro-ai-assistant-0.11.20-dev-personal-use-rc10.zip) · [SHA256](../../dist/SHA256SUMS) · [Checkpoint](../checkpoints/native-cycle-120.md) · [Evidence](../evidence/cycle-120/README.md) · [Model comparison](../uat/groq-model-comparison-rc10.md) · [Rollback RC9](personal-use-rc10-rollback.md).

In AI Provider, choose GPT-OSS20B or GPT-OSS120B and save Groq. The existing encrypted Groq key remains in the same vault entry. Model changes invalidate profile approval; verify no-cost access/privacy and the actual organization limits applicable to that model, then explicitly save the displayed-model quota approval. Numeric limits stay unchanged unless you explicitly change them or approve a preset with sufficient verified account limits. Neither model receives a fresh usage allowance.

The shared request/token counters, atomic receipt accounting, rate limits, privacy/no-cost gates, no-retry behavior, strict source/evidence validation and native fallback remain. A pause on either Groq model blocks the lane; switching cannot evade429. Existing connection evidence is fingerprinted by model, key and gates;20B success cannot certify120B.

All affected Groq payload paths use the selected model with the RC9 reasoning/output/TLS controls. Administrator diagnostics show current and requested models, connection status, request status/actual tokens and routing reason without customer messages, identity or keys. Historical records lacking model fields are left unknown.

RC9 routing, retrieval, agent-training behavior, widget, native WooCommerce/sizing, OTP, ownership and tracking are retained. Other provider settings/models are not changed. No actual provider call, account quota lookup, automatic model/limit/public-activation change, paid fallback, subscription, merge or LIVE deployment. Actual120B account eligibility and model-quality comparison require subsequent Owner verification/authorization.

SHA256 `e8fc11977936487f7e78d68efba2ae6241f11d4bb7c175c7c0ef0296e4866bb2`.55 plugin files; deterministic rebuild, source/ZIP equivalence and QA/RC ZIP byte identity verified.

Implementation/package/evidence commit `32c057f8b3c401a457776c30d34863a9b520c05a` was pushed to develop with expected-parent protection;70 published paths and18 baseline preimages verified. Hosted [run47530646384](https://github.com/arioguswara-oss/SANRO-AI-Assistant/actions/runs/47530646384) failed before execution: runner_id0, no steps. Service/account cause is unverified; no retry or billing/security changes. Local acceptance PASS; hosted CI PASS is not claimed. [Publication](../evidence/cycle-120/publication.json) · [CI receipt](../evidence/cycle-120/github-ci.json).
