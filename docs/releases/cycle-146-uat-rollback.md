# Cycle 146 UAT Rollback

If UAT rejects the candidate, deactivate and replace only the SANRO AI Assistant package with the retained Cycle 145 candidate `dist/sanro-ai-assistant-0.11.25-dev-cycle145-uat.zip` (SHA-256 `d631b295667c0b85e673c82f02df4a5621f80b0b962b31fa428971ff192e7d16`).

Do not restore an old database snapshot over newer settings or business data. This Cycle 146 patch has no schema migration. Preserve current credentials, source consent/review, usage counters and provider circuit; never reset/refund quota. Confirm active plugin version and settings after package rollback. No LIVE rollback has been performed.
