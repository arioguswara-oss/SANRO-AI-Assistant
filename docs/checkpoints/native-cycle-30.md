# Native cycle 30 — 2026-12-03

Baseline: verified GitHub `develop` at `c66f99b5f04d77eaaa13529034e5dee2ed0c2d58`, containing Cycle 29 source, QA ZIP and checkpoint. Cycle 30 implementation, focused fixture, CI wiring, matrix and QA package are committed to GitHub `develop` at `123e1ce9907f27a120d37d1e6f9bef1b1fca9762`, tree `28d5658d6d61ece86e23badaa54288df145d7986`; local source commit `66cfc49e0b5e54bddcee7019b298e90981fd490f` has the same tree.

## Completed

1. Corrected the read-only WooCommerce search visibility filter: only `exclude-from-search` is excluded, and both `visible` and `search` products are eligible; `catalog`-only products remain excluded.
2. Sanitized and bounded WooCommerce product names, rendered prices, variation attributes, Studio size labels and stock status values before returning them to the widget.
3. Localized the Studio estimate caveat and backorder label in the Indonesian/English widget interface; the UI no longer trusts server-provided notice text for that caveat.
4. Added a synthetic native-action fixture and CI wiring for the visibility/query/payload behavior; updated matrix, docs, changelog and plugin metadata.
5. Built and verified the standalone QA ZIP.

## Evidence

- PHP lint: **5/5 PASS** (`catalog.php`, `actions.php`, plugin entry, new action smoke, variation smoke).
- Catalog action smoke: **6/6 PASS**, visible + search-only inclusion, catalog-only exclusion, bounded ID-only query, correct taxonomy filter, text-only payload and stock normalization.
- Existing catalog/Studio smoke: **PASS**; existing bounded variation smoke: **4/4 PASS**.
- Node syntax (`assets/widget.js`): **PASS**.
- `git diff --check`: **PASS**.
- ZIP integrity and standalone readme: **PASS**, 31 entries.
- QA ZIP: [`sanro-ai-assistant-0.10.5-dev-qa.zip`](../../dist/sanro-ai-assistant-0.10.5-dev-qa.zip).
- SHA-256: `c221f186a73cdefcd902f2d4ff9dbe49d8d0f797b6ff8d8f71aae92b5e9ee7d7` (recorded in [`SHA256SUMS`](../../dist/SHA256SUMS)).
- Product and visibility data were synthetic; no production catalog or customer data was used.

## Progress and release limits

- Previous implementation estimate: **68.4%**. Current: **68.9%** (rounded **69%**), change **+0.5 percentage points** from the catalog/native actions row (weight 10) moving from 80% to 85%. Fixed weights and evidence are in the [weighted matrix](../feature-matrix-v1.md).
- Runtime acceptance remains **BLOCKED; 0 runtime gates verified**. Synthetic query fixtures do not establish WooCommerce version behavior, HPOS, cache, real catalog display or Studio runtime compatibility.
- Public AI remains OFF. Carrier API, AgenWebsite mapping and license-server/commercial decisions remain blocked. No external service, extra spend, merge or LIVE deployment occurred.

Next: continue material Knowledge Base improvements and admin configuration that can be validated without WordPress runtime; do not inflate coverage from smoke-test volume. **Action Owner: DIAM.**
