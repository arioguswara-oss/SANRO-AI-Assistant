# RC12 rollback

If RC12 is rejected, install the retained RC11 Personal Use ZIP (`dist/sanro-ai-assistant-0.11.21-dev-personal-use-rc11.zip`) through the WordPress plugin updater after taking the site's normal database backup. This is a package rollback only; do not restore quota, AI budget, circuit, consent, or source-approval values from an older database snapshot. RC12 adds no destructive schema migration. Administrator-selected source categories and approved sources should be reviewed after rollback. No LIVE rollback was performed as part of this cycle.
