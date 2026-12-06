# Cycle 144 targeted evidence

Baseline `eea1dae1a61196e932b3409ca671d159461f7e6f`; code version `0.11.25-dev`.
Tested source/package commit: `086859e`.

| Check | Result | Scope |
|---|---|---|
| PHP lint | PASS | Changed chat, intelligence, and RAG PHP files |
| Agent intelligence smoke | PASS, 85 assertions | Synthetic WordPress and provider transport |
| Sales agent smoke | PASS, 181 assertions (includes agent suite) | Owner scenario variants, RAG, schema, fallback, sizing |
| Diff whitespace check | PASS | `git diff --check` |
| ZIP integrity | PASS | 56 plugin files |
| Actual AI requests | 0 | No provider call made |
| LIVE / Bridge runtime | Not run | No deployment or runtime mutation |

Logs are sanitized synthetic-only test output. They contain no credentials or customer data. Provider mock data is not evidence of actual Groq answer quality.

Artifact SHA-256:

`e2cc61963b8b9e851c126030f680d77583f8b410d00021dec2e16bf1a146ae82` — `dist/sanro-ai-assistant-0.11.25-dev-cycle144-uat.zip`.
