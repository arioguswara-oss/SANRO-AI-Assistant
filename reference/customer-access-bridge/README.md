# SANRO Customer Access Bridge — reference baseline

Checkpoint: 2026-12-03. Source lineage: Kaoscetak.id standalone plugin V0.1.4, owner-only LIVE pilot. This directory preserves a portable reference, not an integrated SANRO AI Assistant release.

## Evidence and limitations
- Owner screenshots demonstrate a successful LIVE WooCommerce status read (HTTP 200) and successful Sandra/Aksita conversation after V0.1.4. Order completed; payment recorded. Customer identifiers and actual pilot order number are intentionally omitted.
- Diagnostic V0.1.3 identified `unexpected_fields`; V0.1.4 reads only the JSON `grant_code`, ignores unrelated metadata, consumes the single-use grant and returns the scoped snapshot in one POST `/wp-json/sanro-customer/v1/exchange`. Two-action bearer exchange was superseded.
- Reference source is derived from the actual V0.1.4 ZIP: changed the hardcoded order ID to an explicit `SANRO_CAB_PILOT_ORDER_ID` wp-config.php constant (default 0 / fail closed), genericized order-specific UI, and marked the version `0.1.4-reference`. PHP syntax check passed; this portable variant has not undergone runtime acceptance. Original LIVE plugin is unchanged.
- Source retains ownership checks, administrator-only owner pilot, disabled-by-default setting, hashed single-use grants, 180-second expiration, rate limits, read-only WooCommerce/HPOS snapshot, no-store headers and bounded diagnostic events without request payloads. No actual customer data or credentials are included.
- Shipment fields and production status remain unverified/null. General-customer access is OFF. Do not deploy the reference on production without approval and acceptance testing.

## Native SANRO AI Assistant reuse
Extract the order snapshot and authorization/rate-limit logic into the native WooCommerce service; prefer deterministic server-side lookup instead of requiring external Aksita or passing raw customer identifiers to the model. Preserve the existing integration branch and widget benchmark. Avoid loading two plugins with conflicting route/class identifiers.

## Next scope — V0.2.0 (owner requested, not implemented)
- Customer enters order number plus either billing email or WhatsApp/phone used at purchase; no manually copied pilot code or mandatory login. Normalize Indonesian phone formats and compare to authoritative WooCommerce billing data. Reuse logged-in account ownership where appropriate.
- Design and test anti-enumeration, per-order and aggregate rate limits, minimal disclosure, generic failures, no sensitive diagnostic logs and escalation to stronger verification when needed. Matching known identifiers is not proof of control; retain the existing native assistant security requirements until a reviewed verification design is accepted.
- Validate AgenWebsite shipment storage/API contract before mapping tracking data. Never infer shipment status from completed order alone.
- Keep public access disabled until negative and positive acceptance tests pass and owner authorizes rollout.

No changes to native assistant runtime, main branch, Studio, checkout, cache or LIVE deployment in this repository update.
