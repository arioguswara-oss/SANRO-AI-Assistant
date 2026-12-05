# Development and acceptance ledger

## Cycle119 — Personal Use RC9

Baseline: RC8 `4d1ad7d4f5eafa9e38f881299b4fa62d90cdf906`; target V0.11.19-dev. Historical percentage estimates are not increased by synthetic model fixtures.

| Workstream | Implemented | Evidence / remaining acceptance |
| --- | --- | --- |
| Native-first intelligent routing | Consultation and compound intents; general payment vs private transaction; native fallback | Targeted synthetic and existing WordPress runtime; actual model UAT pending |
| Native knowledge retrieval | Approved body chunks, headings, weighted relevance, intent coverage, minimal multisource facts, no topic-keyword prerequisite | Public-source revision/approval checks; LIVE policy coverage not inspected |
| Contextual sales/size service | Natural size language, local fit context, compound size/order and WC/material answers | Reviewed calculator fixtures and buyer browser; no new sizing formula |
| Agent instructions | Full separately reviewed behavior message below immutable security policy; bounded grounded paraphrase | Synthetic payload/security validation; actual language quality pending |
| Private diagnostics/quota | Source/reason/actual tokens; specific save errors; explicit verified profile; bounded atomic request/token reservation | Real-SQL guards/concurrency and scoped merge/rollback; no actual quota increase/reset |

Release readiness requires final local tests/runtime/browser/package checks. Hosted CI and actual Groq quality must be reported separately. See [checkpoint](checkpoints/native-cycle-119.md) and [evidence](evidence/cycle-119/README.md).

Final local acceptance: **RC9 READY for Owner UAT**, seven targeted programs,56 syntax, 149 runtime phase checks,45 browser,73 configuration,32 SQL and22 exact-ZIP checks PASS. No actual model quality claim. ZIP SHA256 `ba6d51f60ae2c959845e68feb4cf43f120c580f46fe3a277b155bc1bb8ebb42e`.

Implementation commit `fc81b687afa80a27d3dcee4d68579918337e7fbe`, develop,62 paths verified. Hosted run47517884952 failed before runner/test execution; local checks PASS, actual-model UAT pending. [Publication](evidence/cycle-119/publication.json) · [CI](evidence/cycle-119/github-ci.json).

## Cycle120 — Personal Use RC10

Baseline `794a04318c27cb14b1578fe1985a7e2ec4482227`; target V0.11.20-dev. Five workstreams: model selector, documented payload compatibility, model-bound/shared quota safety, private model diagnostics, targeted acceptance/package. RC9 unaffected evidence is reused with source hashes. Actual120B eligibility and model quality remain unverified; no automatic selection/limit increase, provider request or LIVE deployment. [Checkpoint](checkpoints/native-cycle-120.md) · [Comparison](uat/groq-model-comparison-rc10.md).

Final local acceptance: **RC10 READY for Owner evaluation**.12 primary targeted programs +3 affected Settings dependency programs/741 PASS markers (shared fixtures counted per program),50 syntax checks, 139 runtime phase checks plus9 orchestration,17 browser checks/four screenshots and19 exact-ZIP/restoration checks PASS. SHA256 `e8fc11977936487f7e78d68efba2ae6241f11d4bb7c175c7c0ef0296e4866bb2`. No actual provider request, LIVE deployment or actual model-quality PASS.

Implementation commit `32c057f8b3c401a457776c30d34863a9b520c05a`, develop,70 paths verified. Hosted run47530646384 failed before runner/test execution; local checks PASS, actual-model comparison pending. [Publication](evidence/cycle-120/publication.json) · [CI](evidence/cycle-120/github-ci.json).

Existing Hermes Local CI integration is now available through `scripts/sanro-ai-assistant-local-ci.sh`, installed at `/home/sanro/.local/bin/sanro-ai-assistant-local-ci.sh`. RC10 native-smoke on pinned `df0e97463a173129d202ed98bb0bd701f7fc694b`: **51/51 steps PASS**, exit0,14,854ms; actual AI requests0. It uses its own source clone, detached QA worktree, lock and evidence directory; SANRO Studio units/timer are unchanged. [Receipt, complete log, and adapter diagnostic](evidence/cycle-120/local-ci/README.md).

## Cycle121 — Personal Use RC11

Baseline V0.11.20-dev, develop `dcc7c2a0813b0314cae6f54b943406f3b6406648`; target V0.11.21-dev. Five focused changes address whole-query omission, topical retrieval, natural instruction acceptance and administrator setup clarity while preserving both Groq models, shared limits/circuits, native WooCommerce/sizing, ownership verification and widget presentation. The sanitized outbound-query contract is explicitly OFF by default; no real inference request was authorized or sent. Synthetic tests do not establish model answer quality. See [checkpoint](checkpoints/native-cycle-121.md), [release](releases/personal-use-rc11.md), [rollback](releases/personal-use-rc11-rollback.md) and [evidence](evidence/cycle-121/README.md).
