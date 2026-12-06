# Cycle 144 UAT rollback

If the UAT candidate causes a regression, deactivate and remove the candidate in that UAT environment, then reinstall the previously accepted Core ZIP:

`dist/sanro-ai-assistant-0.11.25-dev-cycle143-uat.zip`

Expected prior Core version: `0.11.25-dev`. Verify the restored runtime version and existing configuration after rollback. This document authorizes no LIVE changes; do not use it as a production deployment instruction.
