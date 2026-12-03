=== SANRO AI Assistant ===
Contributors: sanro
Requires PHP: 8.0
Stable tag: 0.10.6-dev
License: GPLv2 or later

Standalone SANRO storefront assistant for WordPress and WooCommerce.

== Installation ==
1. Upload the ZIP via Plugins > Add New Plugin > Upload Plugin.
2. Install and activate on an isolated QA site with a disposable database.
3. Review the dashboard readiness summary and settings before enabling the widget.

See the repository file docs/install-qa.md for the complete QA procedure and known limitations.

== Important ==
This is a development QA build, not a production release. Public customer AI remains disabled. Do not configure real provider credentials, customer data, or shipment metadata without the required acceptance evidence and approvals.

== Changelog ==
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
