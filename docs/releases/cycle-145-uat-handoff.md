# Cycle 145 UAT handoff

Install only in the approved UAT environment:

`dist/sanro-ai-assistant-0.11.25-dev-cycle145-uat.zip`

SHA-256: `d631b295667c0b85e673c82f02df4a5621f80b0b962b31fa428971ff192e7d16`.

This Core candidate is version `0.11.25-dev`. ZIP integrity and source-byte comparison passed. Verify the installed Core version, preserve Bridge RC10 configuration, and run Buyer Benchmark Batch 01. Synthetic tests passed; actual Groq response quality and LIVE runtime acceptance have not been tested in this cycle. This handoff does not authorize LIVE deployment.

For rollback, reinstall `dist/sanro-ai-assistant-0.11.25-dev-cycle144-uat.zip` and verify Core `0.11.25-dev` plus existing configuration. No Bridge action is required.
