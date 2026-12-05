# Cycle 122 — RC12 Intelligence Root Cause Fix

- Repository: `arioguswara-oss/SANRO-AI-Assistant`
- Branch: `develop`
- Baseline: RC11 V0.11.21-dev, expected HEAD `6b91598a75436aab23f32d5908a75146e9cf5967`
- Target: Personal Use RC12 V0.11.22-dev
- Pilot evidence: Kaoscetak.id Owner reports RC11 answer quality failed; Groq request was received and charged 730 tokens, while final output came from native fallback.

## Root-cause evidence

The retained code path supports a reproducible architecture defect: RC11 content retrieval permitted broad incidental facet overlap, and `focused()` could select facts without query relevance. On rejection, chat fallback emitted retrieved source excerpts without a relevance/coverage floor. This permits a transaction complaint passage containing generic “rusak” vocabulary to displace garment-care consultation. RC11 diagnostics stored only `grounding_rejected`, not the original provider body or a typed validator result. Therefore the exact historical failure class (schema, evidence mismatch, claim grounding, relevance, coverage or response format) and the original Groq wording are **unknown**; neither is reconstructed or asserted.

Owner verified WordPress Post 781 is published, public and imported/approved in LIVE. The actual content excerpt obtained via the authorized WordPress connector is retained in `tests/fixtures/kaoscetak-post-781-excerpt.html` as a bounded acceptance fixture; it preserves substantive heading, list and table content. Synthetic indexing confirms a selected published Post 781 enters the shared Page/Post/Product index and relevant DTF facts rank; the negative complaint fixture is not selected. This verifies candidate code behavior with the supplied source excerpt, not the LIVE database's current index state.

## Changes

1. Retrieval relevance uses section/body evidence, explicit comparison/care intent and transactional-context exclusion; document title alone cannot promote unrelated paragraphs. Heading is preserved per chunk. Fallback enforces relevance and coverage, otherwise it asks a topic-specific clarification and offers the existing handover.
2. Provider validator has distinct fixed categories for response schema/format, source reference, exact evidence, factual grounding, relevance, coverage and length. Admin diagnostics retain runtime version and bounded source IDs/status only, not buyer/provider text. A synthetic invalid completion proves the claim-grounding diagnostic/fallback; it is not the unavailable historical Groq response.
3. Native WordPress auto discovery indexes administrator-approved published Pages, Posts and visible Products. Discovery is paginated and has no overall 30-source cap; manual IDs/import remain capped independently. Same-origin HTTPS WordPress/Rank Math sitemap parsing is a one-shot supplement after category settings change. Publish/update/delete hooks update membership/cache. No recurring crawler, polling or AI indexing.
4. Exact HTTPS host/port allowlist, short timeout, bounded sitemap response, draft/private/password/account/transaction exclusions, canonical URL/post ID de-duplication, explicit outbound approval and WooCommerce price/stock authority are preserved.
5. Admin logo uses WordPress Media Library with preview and reset to built-in icon.

## Validation and release

- Reused RC11 Owner evidence where unaffected: two sizing/context cases (RC10 UAT PASS) and historical RC11 Local CI only as baseline evidence. No repeated actual provider test.
- Targeted tests: `sales-agent-smoke.php`, `agent-intelligence-smoke.php`, `admin-assets-smoke.php`; include actual bounded Post 781 excerpt and synthetic negative source.
- Full native-smoke / Hermes Local CI, exact result and duration: to be populated after candidate commit.
- ZIP integrity, SHA-256 and candidate code commit: to be populated after build/push.
- Actual inference: not run. Actual model-answer quality: not claimed PASS. Public privacy/outbound configuration was not changed; no budget/circuit reset, LIVE deployment or production merge.

## Rollback

See [RC12 rollback](../releases/personal-use-rc12-rollback.md). No destructive schema migration is added.
