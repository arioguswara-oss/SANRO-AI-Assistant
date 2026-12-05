# SANRO AI Assistant Personal Use RC12

- Version: V0.11.22-dev
- Cycle: 122
- Baseline: V0.11.21-dev RC11, develop `6b91598a75436aab23f32d5908a75146e9cf5967`
- Scope: intelligent retrieval/grounding, safe fallbacks, diagnostics, native logo picker and automatic approved Knowledge Base discovery.

## Behavior

Approved published Pages, Posts and visible WooCommerce Products are discovered through native WordPress queries. Discovery is paginated and de-duplicates post IDs and canonical URLs without applying a global 30-URL Knowledge Base ceiling. Save/publish hooks update the source membership; edits change the content fingerprint/index; deletion removes it. Sitemap Index discovery supplements WordPress-native discovery after an administrator changes approved source categories. It recognizes WordPress and Rank Math sitemap naming, stays on the exact HTTPS origin, uses bounded response sizes/timeouts, performs no recurring polling and sends no AI requests. URL import remains available.

Only administrator-selected source types are eligible. Draft, private, password-protected, account/checkout/transaction paths and likely order/customer identifiers are excluded. Product price and stock remain live WooCommerce reads, not indexed facts. Explicit outbound context consent remains a separate default-OFF administrator gate.

Retrieval now judges content section/body rather than allowing a document title to promote every unrelated paragraph. Transaction complaints cannot satisfy garment-care relevance. Provider rejection categories and source IDs are recorded without raw prompts or responses; fallback must meet relevance and requested-topic coverage or ask a targeted clarification.

## Acceptance status

- Targeted synthetic WordPress and provider tests: PASS; includes the bounded actual public-source excerpt provided by Owner for Post 781 and a negative transactional complaint source.
- Existing release regression and Hermes Local CI: record exact receipt and result in [Cycle 122 checkpoint](../checkpoints/native-cycle-122.md).
- Actual inference and live answer quality: NOT TESTED. The historical LIVE response body was not retained, so its specific rejection cause cannot be reconstructed. RC12 diagnoses future attempts by category; it does not claim that the historical provider answer was right or wrong.
- No real API request, budget/circuit reset, LIVE configuration change, merge or deployment.

## Package

ZIP and SHA-256 are listed in the Cycle 122 checkpoint and `dist/SHA256SUMS`.
