# RC13.1 rollback

If the hotfix is rejected, reinstall `dist/sanro-ai-assistant-0.11.23-dev-personal-use-rc13.zip` through the normal WordPress plugin updater after the site's standard backup procedure. This is a package-only rollback. Do not restore quota counters, actual-token accounting, circuit state, credentials, outbound consent, source approvals, or customer data from an older database snapshot. RC13.1 introduces no schema migration. No LIVE rollback was performed.
