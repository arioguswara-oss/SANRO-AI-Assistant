# RC13 rollback

If RC13 is rejected in an isolated QA/pilot, reinstall the retained `dist/sanro-ai-assistant-0.11.22-dev-personal-use-rc12.zip` package through the WordPress plugin updater after the site's normal backup procedure. This is a plugin package rollback only. Do not restore quota counters, actual-token accounting, circuits, credentials, outbound consent, source-scope approval or conversation-retention state from an older database snapshot. RC13 adds no destructive schema migration. No LIVE rollback or install was performed.
