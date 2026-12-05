# Cycle120 RC10 — Hermes Local CI

The project job reuses the established SANRO Local CI host pattern: an independent `flock`, a clean detached Git worktree pinned to the requested develop SHA, and a private project-specific evidence directory. `scripts/sanro-ai-assistant-local-ci.sh` reads the `run:` commands directly from `.github/workflows/native-smoke.yml`; the workflow remains the command source of truth. It is not a new general-purpose runner. The job uses a 300-second overall check window and refuses to overwrite a dirty source checkout or QA worktree.

Host locations:

- Entry point: `/home/sanro/.local/bin/sanro-ai-assistant-local-ci.sh`
- Source clone: `/home/sanro/sanro-ai-assistant-ci-source`
- Isolated QA worktree: `/home/sanro/sanro-ai-assistant-ci-qa`
- Evidence: `/home/sanro/sanro-ai-assistant-ci-evidence`
- Separate lock: `/home/sanro/.sanro-ai-assistant-ci.lock`

No SANRO Studio service, timer, lock, checkout, evidence, Android project or Hermes worker was modified. No systemd schedule was added; this job is started explicitly. No GitHub Actions run was retried.

## Final run

| Field | Value |
| --- | --- |
| Project / job | SANRO AI Assistant / native-smoke |
| Branch / source SHA | `develop` / `df0e97463a173129d202ed98bb0bd701f7fc694b` |
| Result | **PASS**, exit code `0` |
| Workflow run steps | 51 PASS, 0 FAIL |
| Duration | 14,854 ms |
| Actual AI requests | 0 |
| Workflow SHA256 | `c5f01e73fc3450760bb2ec8b000f4a7fc51b9de6e91b91c321739e952fcd27ee` |
| Installed adapter SHA256 | `6a5a34d9baa26c7c031abd4007a385c4d3bd9275d90549ce1b47649f4a8dd393` |
| Full log SHA256 | `b6408992ac5cdc6db74470231c5f4c05d75c03d46700e4d83c83fdec1253358a` |
| Receipt SHA256 | `737f2393a9a0d8f5276ce9f6bd5d86eec6785d62919ae90fd6326b2a1289b83c` |

The [machine-readable receipt](receipt.json) and complete [native-smoke log](native-smoke.log) match the private host copies. The clean QA worktree remained at the source SHA after testing.

## Non-final adapter diagnostic

The first logged attempt called relative workflow commands from the Codex session directory instead of the isolated QA worktree, producing missing-file failures for later tests. It is retained in [attempt-1 receipt](attempt-1-adapter-error.json) and [attempt-1 log](attempt-1-adapter-error.log), excluded from acceptance. The adapter was corrected to `cd` into its pinned worktree, then rerun; the final run above passed. The earlier failed run made no actual AI requests and did not alter plugin or production data.
