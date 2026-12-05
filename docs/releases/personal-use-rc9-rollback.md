# RC9 rollback — Personal Use

No LIVE install or rollback was performed by Cycle119. Existing QA executes package upgrade RC8→RC9→RC8 and restores its original package/settings afterward. No schema migration is required.

For an independently authorized installation, first retain the RC8 ZIP and a protected database/files backup. Record settings, vault ciphertext, active version, usage counters and circuits without exposing credentials. Upgrade only SANRO AI Assistant; retain all other plugins/theme/hosting and the locked customer widget design.

If a material regression occurs, replace only SANRO plugin files with [RC8](../../dist/sanro-ai-assistant-0.11.18-dev-personal-use-rc8.zip), SHA256 `cb69d380d59c0ce694dfdb31d3a58f8bfcd0886a49adc15f626b1c884acb28e9`. Preserve the **current** database, vault, counters and circuits. RC9 adds backward-compatible options/cache data; RC8 ignores unknown fields. Do not uninstall or reset settings. RAG fingerprints version automatically refresh on access.

Do not restore an old whole database over orders, credentials, usage or customer activity created after the backup. A database recovery must be separately authorized and reconcile all intervening business data and consumed AI usage; it must never refund/reset budget or circuit. Cycle119 has no destructive schema migration requiring database rollback.

Check native FAQ/catalog/prices, size source and ownership verification using synthetic data, independent private/public flags, preserved WhatsApp and quotas. Do not make a provider request as a rollback health check without new authorization. RC8 quality was reported FAILED5/5; package rollback restores that baseline, not proven conversation quality.
