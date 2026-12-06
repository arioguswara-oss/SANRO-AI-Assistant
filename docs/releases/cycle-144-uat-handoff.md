# Cycle 144 UAT handoff

Install the candidate ZIP only in the approved UAT environment:

`dist/sanro-ai-assistant-0.11.25-dev-cycle144-uat.zip`

SHA-256: `e2cc61963b8b9e851c126030f680d77583f8b410d00021dec2e16bf1a146ae82`.

The ZIP is an UAT candidate for Core `0.11.25-dev`; it does not change Bridge RC9 and has not been runtime-tested or deployed. Verify the plugin runtime version after installation. Run the five Owner Human UAT scenarios and record response quality separately from the synthetic tests. Do not treat synthetic acceptance as actual provider or LIVE acceptance.

The targeted tests were run using only mocked provider transport. No quota was consumed. For rollback, use `docs/releases/cycle-144-uat-rollback.md`.
