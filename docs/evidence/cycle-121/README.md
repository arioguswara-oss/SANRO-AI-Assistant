# Cycle121 RC11 evidence

## Candidate

- Version: V0.11.21-dev Personal Use RC11.
- Baseline develop: `dcc7c2a0813b0314cae6f54b943406f3b6406648`.
- Source commit SHA tested by Hermes Local CI: deff1d810cc174d54ac82cb0eb97346c4af5f161 (documentation follow-up may advance develop without changing candidate code).
- Package: `dist/sanro-ai-assistant-0.11.21-dev-personal-use-rc11.zip`.
- Package SHA-256: `8c877be4bcffe78b0bd6ccda8a4b6fed5de4933456b2575be74eaf753ec59b13`.
- ZIP integrity: `unzip -t` PASS; 55 plugin files; deterministic timestamp build.

## Validation performed

- Local native-smoke reproduction: **51/51 steps PASS**, exit code 0, duration 8,517ms; [compressed log](native-smoke.log.gz).
- Existing Hermes Local CI run pinned to source SHA deff1d810cc174d54ac82cb0eb97346c4af5f161: **51/51 PASS**, exit code 0, duration 10,514ms, actual AI requests 0. Workflow SHA256 c5f01e73fc3450760bb2ec8b000f4a7fc51b9de6e91b91c321739e952fcd27ee; adapter SHA256 6a5a34d9baa26c7c031abd4007a385c4d3bd9275d90549ce1b47649f4a8dd393; raw log SHA256 e46f58a65f88ab792a49137233cab346f0ca5a657d9431c11bc21b7346256651; receipt SHA256 ddbda79dd281f440c9d046b4d8a7da3d26795e3544f85481245d8c6c0d4dc77b. Files: [Hermes receipt](hermes-local-ci-receipt.json), [compressed Hermes log](hermes-local-ci.log.gz), [machine-readable summary](hermes-local-ci-summary.json). The runner log retains an RC10 prefix; the full source SHA confirms the tested RC11 candidate.
- Offline static/synthetic suite: **175 checks, 0 failures, 1,639 assertions PASS** in [static-summary.json](static-summary.json); the full local report hash is retained there.
- Owner UAT regression fixtures include three previously failing categories—DTF/care, design consultation/single item, and order/payment QRIS—with paraphrase variants. They assert retrieval intent coverage, source evidence, no raw buyer sentence in payload, no numeric or transaction data outbound, and unchanged envelope bounds (maximum six facts, 2,400 source bytes, 5,500-byte request envelope).
- Native sizing regression reuses height/weight and loose-fit cases; measurements remain local and provider call count stays zero.
- Synthetic local provider tests verify both Groq models, single call, quotas and routing. No actual provider requests were made by this cycle.
- Local configuration simulation is explicit and makes zero HTTP calls, quota reservations or rate-counter changes. Actual Test Connection remains separately labeled and guarded, and no longer requires disabling public inference.

## Interpretation

These checks establish code routing, sanitization, grounding contract and fallback only. The synthetic completion returns fixture-backed source facts; it does not represent actual model output. **Actual inference and actual answer quality are pending Owner approval and UAT.** `ai_query_sharing_approved` defaults OFF and remains OFF for this release. No cost, API key, production configuration or existing usage/circuit state was touched.

The full `native-smoke.yml` and static report source are retained as compressed/local artifacts. The committed summary records hashes so the evidence can be checked without storing expanded verbose logs.
