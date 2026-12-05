# Groq compatibility evidence — checked2026-12-05

Read-only official documentation review; no authenticated console/account/credential access and no inference or model-list API request.

| Contract | Official evidence | RC10 behavior |
| --- | --- | --- |
| Model IDs | Groq lists20B and120B production models | Exact two-ID allowlist;20B remains default/existing value |
| Reasoning | GPT-OSS20B/120B accept low, medium and high effort; include_reasoning=false excludes reasoning; reasoning_format is mutually exclusive | Keep low + false; omit reasoning_format |
| Completion/output | Chat API accepts max_completion_tokens and JSON-object format; both model pages list JSON object capability | Keep128 selector /768 generator caps, bounded JSON/evidence validation |
| Temperature | API range0–2 includes0 and0.2 | Keep selector0 and existing generation setting0.2; do not retune agent training |
| Limits and cost | Organization limits govern admission; public rate tables are not proof of this account's eligibility, free access or remaining usage | Model-bound administrator approval; shared request/token counters and circuit; no paid fallback |

Primary sources:

- [Groq supported models](https://console.groq.com/docs/models)
- [Groq GPT-OSS20B](https://console.groq.com/docs/model/openai/gpt-oss-20b)
- [Groq GPT-OSS120B](https://console.groq.com/docs/model/openai/gpt-oss-120b)
- [Groq reasoning controls](https://console.groq.com/docs/reasoning)
- [Groq Chat API reference](https://console.groq.com/docs/api-reference)
- [Groq organization rate limits](https://console.groq.com/docs/rate-limits)

This review verifies documented parameter compatibility, not actual account access, operational latency, model fidelity, API availability or costs on the Owner's organization. No new parameter, larger output cap, tool, paid tier or API probe was introduced. Actual-model UAT requires new authorization.
