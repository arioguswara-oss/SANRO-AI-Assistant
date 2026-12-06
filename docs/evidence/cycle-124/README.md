# Cycle 124 evidence

- Baseline: `496166772a4144decb81f83ad928f6e5bd048afa`.
- Candidate: RC14 `0.11.25-dev`.
- Targeted synthetic tests: `agent-intelligence-smoke.php`, `sales-agent-smoke.php`, `knowledge-source-smoke.php`, `admin-settings-sections-smoke.php`, `groq-public-smoke.php`, `knowledge-ai-consent-smoke.php`, `provider-default-gates-smoke.php`, plus `admin-navigation-rc14-smoke.php`. Local native-smoke equivalent: 52/52 PASS including admin navigation; 51 commands from `native-smoke.yml` plus one targeted RC14 navigation check, exit 0. Compressed log: `local-native-smoke.log.gz`; SHA-256 file beside it. This ran in the task workspace and is not the Hermes host CI receipt.
- Sales fixture coverage uses Post 781 approved excerpt plus existing synthetic WordPress body; it checks DTF/care intents, wrong complaint source exclusion, single synthetic call, source envelope, native size path and unrelated intents. Fixtures are deterministic; they are not actual Groq response quality.
- Responsive admin evidence: static check only. CSS confirms wrapping navigation, 44 px controls and anywhere text wrapping. No browser screenshot is available because the isolated QA WordPress database is unavailable.
- Hermes Local CI: pending one run on the existing isolated host integration after the candidate commit is on develop. The repo adapter requires host checkout `/home/sanro/sanro-ai-assistant-ci-source`; no alternate runner or duplicate job is used.
- Actual provider requests: 0. Actual model-quality verdict: BLOCKED / not evaluated.
- ZIP SHA-256 and commit are updated at release handoff.
