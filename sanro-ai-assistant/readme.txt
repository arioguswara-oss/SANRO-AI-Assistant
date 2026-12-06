=== SANRO AI Assistant ===
Contributors: sanro
Requires PHP: 8.0
Stable tag: 0.11.26-dev
License: GPLv2 or later

Standalone SANRO storefront assistant for WordPress and WooCommerce.

== Installation ==
1. Upload the ZIP via Plugins > Add New Plugin > Upload Plugin.
2. Install and activate on an isolated QA site with a disposable database.
3. Review the dashboard readiness summary and settings before enabling the widget.

See the repository file docs/install-qa.md for the complete QA procedure and known limitations.

== Important ==
This is a development QA build, not a production release. Local runtime acceptance has bounded evidence; release acceptance remains NO-GO. Public Knowledge Base AI ranking remains locked until the public-QA, provider-privacy and no-cost verification gates are independently verified; free-form customer answers are not implemented. Gemini requires both its QA and no-cost verification gates because the API has no hard zero-price cap. Keep unverified gates unset. Do not use production customer data or shipment metadata.

== Changelog ==

= 0.11.26-dev =
* Improve intent-specific RAG ranking for definitions, comparisons and durability; downrank generic internal-link boilerplate.
* Keep supported low-risk technical advice out of the commercial-critical claim review gate while preserving price, size, order, payment and policy gates.
* Preserve existing request/token caps and atomic quota accounting; no entitlement or counter changes.

= 0.11.23-dev =
* Improve context-aware RAG retrieval, grounded fallback and non-sensitive rejection diagnostics.
* Add administrator-approved automatic published Page/Post/Product discovery with incremental hooks and WordPress/Rank Math sitemap assistance.
* Keep outbound consent explicit and OFF by default; no AI request is used to index sources.

= 0.11.2-dev =
* Gated Groq synthetic admin QA via official WordPress safe HTTP, low reasoning effort and reasoning excluded.
* Fixed source-index selection, existing budget/circuit limits and public inference OFF; Cloudflare stays gated/injected-only.

= 0.11.1-dev =
* Reserve fixed-window and calendar-month rate slots with atomic conditional increments, avoiding concurrent under-admission.
* Preserve default-off provider, guest, tracking and commercial license gates.

= 0.11.0-dev =
* Shared gated source-selection router and grounded response engine with synthetic end-to-end coverage.
* Internal carrier adapter orchestration, database write serialization and terminal delivery protection.
* Schema repair leases, future-version protection, logged-in schema gate and bounded Woo reads.
* Default-off local license adapter inspection; issuance and commercial lifecycle remain pending.
* Development QA only. WordPress/WooCommerce/MySQL/browser acceptance remains blocked.


= 0.10.42-dev =
* Present bounded WooCommerce variation labels and public taxonomy term names in catalog responses.

= 0.10.43-dev =
* Share strict response validation across OpenAI Chat Completions-compatible provider adapters; reject tool calls and unknown response fields.

= 0.10.44-dev =
* Keep normalized tracking status terminal at delivered when shipment history records a delivered event.

= 0.10.45-dev =
* Reuse shared strict Chat Completions parsing for the consented Knowledge Base title ranker.

= 0.10.46-dev =
* Preserve Unicode letters and numbers in Knowledge Base lexical retrieval, including accented text.

= 0.10.47-dev =
* Let admins select published Knowledge Base pages by title from a bounded picker while retaining capped legacy ID input support.

= 0.10.48-dev =
* Keep the mobile widget anchored to the visual viewport as the on-screen keyboard resizes or shifts it.

= 0.10.49-dev =
* Show the guest OTP expiry window and let a visitor restart verification with another order.

= 0.10.50-dev =
* Configure mobile widget side spacing separately from desktop and mobile bottom spacing.

= 0.10.51-dev =
* Declare HPOS compatibility through WooCommerce FeaturesUtil after reviewing order reads for CRUD API use; runtime acceptance remains pending.

= 0.10.52-dev =
* Apply the widget's 160-character limit to UTF-8 Knowledge Base and product queries while retaining a bounded byte ceiling.

= 0.10.57-dev =
* Shows the bounded provider QA route and gate state without making requests or reserving budget.

= 0.10.56-dev =
* Duplicate title guard folds case and repeated whitespace before local abstention.

= 0.10.55-dev =
* Duplicate approved page titles now abstain before provider budget reservation.

= 0.10.54-dev =
* Routes consent-gated Knowledge Base title selection through the shared strict OpenRouter adapter.

= 0.10.53-dev =
* Search additional published Knowledge Base pages from the admin picker through a nonce- and capability-gated local endpoint.

= 0.10.41-dev =
* Places the Conversation Review retention control in the Privacy settings section, without changing its behavior.


= 0.10.40-dev =
* Requires one normally completed OpenRouter assistant response with a bounded grounded selection in synthetic QA.


= 0.10.39-dev =
* Shows tracking QA budget readiness and effective UTC daily/calendar-month caps in admin without reading orders or calling carriers.


= 0.10.38-dev =
* Formats cached tracking event timestamps using the selected widget language and browser locale.


= 0.10.37-dev =
* Normalizes the local website identity across host casing, trailing slashes, and default HTTP(S) ports without adding activation behavior.


= 0.10.36-dev =
* Enforces tracking monthly budgets on UTC calendar-month boundaries with atomic reservations.


= 0.10.35-dev =
* Requires one normally completed Gemini model candidate with a single bounded non-thought part for synthetic QA.


= 0.10.34-dev =
* Rejects empty-after-sanitization and overlong WooCommerce catalog search terms before querying products.


= 0.10.33-dev =
* Applies reduced positive review retention immediately on settings save rather than waiting for WP-Cron.


= 0.10.32-dev =
* Groups admin settings into widget, KB/handover, AI Router, privacy, and shipment QA sections.


= 0.10.31-dev =
* Applies strict single-choice assistant response validation to the gated public KB source ranker.


= 0.10.30-dev =
* Rejects cache writes from expired tracking refresh leases, including delayed delivered-state updates.


= 0.10.29-dev =
* Requires one normally completed assistant response with a grounded selection for OpenAI-compatible synthetic QA.


= 0.10.28-dev =
* Abstains when no relevant Knowledge Base passage exists within the bounded excerpt scan while retaining exact-title and no-query previews.

= 0.10.27-dev =
* Preserves valid UTF-8 when bounding catalog product and variation display text by bytes.

= 0.10.26-dev =
* Counts a Knowledge Base page as ready only when its filtered permalink remains on the storefront origin.

= 0.10.25-dev =
* Localizes known order statuses in recent-order suggestions and hides unknown/custom status strings behind a generic label.

= 0.10.24-dev =
* Normalizes cached tracking history by deduplicating, sorting chronologically and retaining the ten newest validated events.

= 0.10.23-dev =
* Disables manual Conversation Review intake while retention is zero, with the same rule enforced server-side.

= 0.10.22-dev =
* Usage and analytics admin screens return zero safely without querying unavailable tables until the schema is ready.

= 0.10.21-dev =
* Purges retained conversation and review rows when settings are saved with zero retention.

= 0.10.20-dev =
* Adds a local Knowledge Base source preview and rejects approved page permalinks that resolve outside the storefront origin.

= 0.10.19-dev =
* Searches a bounded portion of approved page content and selects a relevant sentence for the source excerpt without exposing internal search context.

= 0.10.18-dev =
* Offers a bounded list of the signed-in customer's five latest orders; server-side customer ownership checks remain authoritative.

= 0.10.17-dev =
* Requires separate per-question consent before sending matched keywords and public page titles to the gated AI source ranker.

= 0.10.16-dev =
* Synchronizes the standalone plugin readme metadata and current QA gates with the current package.

= 0.10.15-dev =
* Shows Gemini synthetic-QA readiness without a provider request and shares eligibility gates with the router.

= 0.10.14-dev =
* Reports positive WooCommerce refund totals as a partial-refund state without exposing amounts.

= 0.10.13-dev =
* Requires explicit Gemini no-cost verification before the admin synthetic test or cross-provider fallback.

= 0.10.12-dev =
* Uses a contrast-aware foreground for widget accent controls and the local admin preview.

= 0.10.11-dev =
* Adds independent provider privacy and no-cost verification gates to public Knowledge Base ranking.

= 0.10.10-dev =
* Shows OpenAI-compatible synthetic-QA gate readiness and records successful test diagnostics.

= 0.10.9-dev =
* Restricts product links to the storefront origin and normalizes unknown WooCommerce order statuses.

= 0.10.8-dev =
* Ranks approved Knowledge Base candidates by title relevance and abstains on ambiguous results.

= 0.10.7-dev =
* Adds the gated OpenAI-compatible adapter to the admin-only synthetic QA fallback plan.

= 0.10.6-dev =
* Separates configured Knowledge Base page IDs from currently published, unprotected pages in dashboard readiness.

= 0.10.5-dev =
* Includes WooCommerce search-visible products, bounds/sanitizes catalog display data, and clarifies the Studio estimate in Indonesian/English.

= 0.10.4-dev =
* Adds a local normalized tracking cache, atomic refresh lock, default-deny budgets, and persistent delivered-state guard.

= 0.10.3-dev =
* Adds a fixed-endpoint OpenAI-compatible synthetic adapter with injected transport and no default network transport.

= 0.10.2-dev =
* Setting retention to zero purges stored conversation and manual review records during cleanup.

= 0.10.1-dev =
* Widget support, launcher, conversation, and close button accessibility labels follow the selected Indonesian/English interface language.

= 0.10.0-dev =
* Variable product lookup bounds public child variation query to 20 IDs.

= 0.9.9-dev =
* WhatsApp handover URL settings are revalidated on each URL build.

= 0.9.8-dev =
* Optional client-side language detection for Indonesian or English interface labels.

= 0.9.7-dev =
* Clearing local history resets WhatsApp summary consent and link state.

= 0.9.6-dev =
* Opt-in WhatsApp handover can include only public FAQs viewed in this tab session.

= 0.9.5-dev =
* Admin mobile preview separates vertical mobile offset from horizontal placement.

= 0.9.4-dev =
* Configured FAQ quick actions answer locally.
* QA matrix, installation documentation, and version-derived ZIP naming.
