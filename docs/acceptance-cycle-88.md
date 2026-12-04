# Cycle 88 — Groq provider integration and bounded runtime attempt

Date: 2026-12-04. Baseline GitHub develop **83d7a39b3e9aac4ffd56677d37af349036d9974b** (Cycle 87). Existing local history retained; nine changed/added Cycle 87 files fetched through the GitHub connector, verified by Git blob SHA, and committed locally as `09ea03f` before edits. No local changes existed or were overwritten. [Sync evidence](evidence/cycle-88/baseline-sync.json).

**Source/default-transport integration and offline regression PASS. Groq WordPress wire acceptance BLOCKED:** one authorized attempt returned **WP_Error, no HTTP status or accepted selection**. No second request was made. This is not a successful Groq inference or a claim that Groq rejected the request. Release/RC/LIVE remain **NO-GO**. Implementation estimate remains **89.15%**; prior runtime evidence is reused only for unchanged code.

## Five tasks

1. **Sync Cycle 87:** exact requested remote baseline integrated without resetting local history, merging or modifying the Writer reference repository. Existing provider candidate architecture, diagnostics/plan/settings and CI preserved.
2. **Groq adapter:** verified Groq defaults to official `wp_safe_remote_post` when no transport override is defined. An explicitly defined invalid override still denies. Cloudflare remains callable-injected only. Fixed model `openai/gpt-oss-20b`, `reasoning_effort=low`, `include_reasoning=false`, existing 128 completion tokens/eight seconds/64 KiB response bound, TLS verification, zero redirects and fixed official endpoint. The strict shared response parser is unchanged. [Groq reasoning documentation](https://console.groq.com/docs/reasoning), [API reference](https://console.groq.com/docs/api-reference) support the parameter pairing; `reasoning_format` is not sent.
3. **Existing QA integration:** actual V0.11.2-dev ZIP loaded on the existing isolated WP/Woo runtime and all 37 installed files matched source. Per-process verified flags and admin capability enabled only the synthetic writer plan. One-shot guard allowed one exact Groq request through the official helper; the WordPress result was WP_Error, status 0 in evidence (meaning no HTTP response), so the strict acceptance check failed. No retry, fallback to an unverified provider or urllib/curl reprobe. Original V0.11.0-dev package restored byte for byte.
4. **Grounding/fallback/circuit/cost:** offline tests cover fixed synthetic terms/titles, correct index, wrong/out-of-range/prose/refusal/tool/reasoning/truncated/malformed responses, HTTP/WP errors, missing flags/key/capability, read-only preview, no-budget denial, bounded injected fallback, explicit abstention, and five-minute circuit suppression. Actual failure opened the Groq circuit, confirmed read-only afterward. Daily/monthly request reservations moved **0/0 → 1/1** and were retained after package restoration; no budget reset/refund. Existing QA ceilings remain **3/day, 30/month**, separate from Owner organization quotas. Public inference is never enabled; Cloudflare and other providers remain OFF.
5. **Regression/package/evidence:** **117/117 command checks, 483 synthetic assertion executions PASS**. New official-helper fixture runs in CI. Consolidated immutable **V0.11.2-dev QA ZIP**, checksum, reproducibility/source-byte validation, this report and checkpoint saved to develop. Wire acceptance failure is preserved rather than relabeled as PASS.

## Owner evidence reused

Owner verified Groq **Free Tier $0**, inference APIs **ZDR Enabled**, the exact model and organization ceilings **30 RPM, 1,000 RPD, 8,000 TPM, 200,000 TPD**. Owner's prior cURL HTTP 200/correct result/102 tokens is a separate accepted baseline, not this run's result. The failed prior urllib HTTP 403/1010 method was not used. No account, quota or prior cURL test was repeated. [Owner evidence record](evidence/cycle-88/owner-evidence.json).

These flags authorize only this fixed synthetic admin test. They do not certify customer inference, general commercial/end-user terms, other providers or arbitrary prompts. The adapter sends only `synthetic/size` vocabulary and `Synthetic Shipping/Synthetic Size Guide` titles; no customer question, order, billing, business answer or personal data. Provider output can only select the expected source index; it cannot invent or publish a business answer.

## Actual attempt and limits

[Runtime report](evidence/cycle-88/report-request.json): 28 preflight/safety/budget checks passed, then the HTTP-200/strict-selection acceptance check failed. Baseline 3/3 checks and restoration 10/10 checks passed; the orchestrator's four package/one-shot safety checks passed. These are assertions, not a feature-completion score. No provider usage/token result is available for this attempt.

The observer intentionally recorded only generic `http_error`, not the original WP_Error code/message. Therefore the exact cause cannot be recovered from this evidence. Post-attempt **non-HTTP** inspection found URL safety validation and public DNS resolution passing, no PHP cURL module, SSL stream support and bundled WordPress CAs available, no configured WordPress proxy and no HTTPS_PROXY environment value. These observations do not prove a specific TLS/network root cause. [Local diagnostics](evidence/cycle-88/local-http-diagnostics.json). No certificate, URL-validation, network or security bypass was introduced.

The marker is consumed before transport, even for an error. Accordingly, evidence counts **one authorized WordPress transport attempt**, not proof that Groq received an inference. No retry is permitted by this cycle. Next wire acceptance requires a working WordPress HTTP transport/configuration and a newly authorized synthetic request; the 1/1 accounting remains conservative.

## Credential safety and restoration

- Key read only by PHP from the Owner-provided mode-0600 private QA file, into process-only `SANRO_AI_GROQ_KEY`. No key in arguments, environment variables, repository, ZIP, wp-config, options, report or HTTP debug log. Only the sanitized HTTP observer was registered and WP_DEBUG_LOG was OFF.
- Temporary MU guard denied mail and all outbound HTTP except the exact one-shot Groq fixture. No real email, Cloudflare/other provider, courier or license request. No public listener, sudo, account setup, dependency installation, paid fallback, merge, force push or LIVE deployment.
- Original settings, cron timestamp and HPOS retained; schema remains ready. Temporary guard removed. Per-process Groq/cross-provider flags did not persist, and public AI remains unavailable. Original package is V0.11.0-dev; the new ZIP is an artifact, not a persistent deployment.
- Consumed real day/month reservations and failure circuit were not erased or restored from a DB snapshot. Circuits expire normally after five minutes. Key was not copied into the private package backup either.

## Artifact

`dist/sanro-ai-assistant-0.11.2-dev-qa.zip` — SHA-256 **bac46a1ecaae7252e3e9114c82ee155d72add43abe7873bb7d8ee4cce5ce9447**. Contains 37 standalone plugin files. Historical ZIPs and their checksums unchanged. Source/build success does not resolve the WordPress wire blocker.
