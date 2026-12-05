#!/usr/bin/env bash
# SANRO AI Assistant job adapter for the existing Hermes Local CI host.
# It reuses the established flock + detached-worktree + isolated-evidence pattern.
# The native-smoke workflow remains the source of truth for test commands.
set -Eeuo pipefail
umask 077

readonly project='SANRO_AI_ASSISTANT'
readonly repo_url='https://github.com/arioguswara-oss/SANRO-AI-Assistant.git'
target_sha="${SANRO_AI_CI_TARGET_SHA:-df0e97463a173129d202ed98bb0bd701f7fc694b}"
readonly source_repo='/home/sanro/sanro-ai-assistant-ci-source'
readonly qa_dir='/home/sanro/sanro-ai-assistant-ci-qa'
readonly evidence_dir='/home/sanro/sanro-ai-assistant-ci-evidence'
readonly lock_file='/home/sanro/.sanro-ai-assistant-ci.lock'
readonly workflow='.github/workflows/native-smoke.yml'

for executable in bash git flock timeout sed date sha256sum cut cp mkdir cat mv; do
  command -v "$executable" >/dev/null 2>&1 || { printf 'FAIL: required command unavailable: %s\n' "$executable" >&2; exit 2; }
done
if [[ ! "$target_sha" =~ ^[0-9a-f]{40}$ ]]; then
  printf 'FAIL: SANRO_AI_CI_TARGET_SHA must be a full lowercase commit SHA.\n' >&2
  exit 2
fi

exec 9>"$lock_file"
if ! flock -n 9; then
  printf 'SANRO AI ASSISTANT LOCAL CI: another AI job is active; skipping.\n'
  exit 0
fi

if [[ "$source_repo" == "$qa_dir" || "$qa_dir" == "$evidence_dir" || "$source_repo" == "$evidence_dir" ]]; then
  printf 'FAIL: source, QA and evidence paths must be distinct.\n' >&2
  exit 2
fi

if [[ ! -d "$source_repo/.git" && ! -f "$source_repo/.git" ]]; then
  if [[ -e "$source_repo" ]]; then
    printf 'FAIL: source path exists but is not the expected Git checkout.\n' >&2
    exit 2
  fi
  git clone --branch develop --single-branch "$repo_url" "$source_repo"
fi

actual_remote="$(git -C "$source_repo" remote get-url origin)"
if [[ "$actual_remote" != "$repo_url" && "$actual_remote" != 'git@github.com:arioguswara-oss/SANRO-AI-Assistant.git' ]]; then
  printf 'FAIL: source checkout origin does not match the authorized repository.\n' >&2
  exit 2
fi
if [[ -n "$(git -C "$source_repo" status --porcelain)" ]]; then
  printf 'FAIL: source checkout has local changes; refusing to overwrite.\n' >&2
  exit 2
fi

git -C "$source_repo" fetch --no-tags origin '+refs/heads/develop:refs/remotes/origin/develop'
remote_sha="$(git -C "$source_repo" rev-parse 'refs/remotes/origin/develop^{commit}')"
if ! git -C "$source_repo" cat-file -e "$target_sha^{commit}" 2>/dev/null; then
  printf 'FAIL: target commit %s is not present in the fetched develop history.\n' "$target_sha" >&2
  exit 3
fi
if ! git -C "$source_repo" merge-base --is-ancestor "$target_sha" refs/remotes/origin/develop; then
  printf 'FAIL: target commit %s is not an ancestor of fetched develop %s.\n' "$target_sha" "$remote_sha" >&2
  exit 3
fi

if [[ -e "$qa_dir" ]]; then
  actual_root="$(git -C "$qa_dir" rev-parse --show-toplevel 2>/dev/null || true)"
  if [[ "$actual_root" != "$qa_dir" ]]; then
    printf 'FAIL: QA path exists but is not the expected isolated Git worktree.\n' >&2
    exit 2
  fi
  if [[ -n "$(git -C "$qa_dir" status --porcelain)" ]]; then
    printf 'FAIL: QA worktree has local changes; refusing to overwrite.\n' >&2
    exit 2
  fi
  git -C "$qa_dir" switch --detach --quiet "$target_sha"
else
  git -C "$source_repo" worktree add --detach "$qa_dir" "$target_sha"
fi

if [[ "$(git -C "$qa_dir" rev-parse HEAD)" != "$target_sha" || ! -f "$qa_dir/$workflow" ]]; then
  printf 'FAIL: isolated worktree does not match the RC10 commit/workflow.\n' >&2
  exit 2
fi
cd -- "$qa_dir"

mkdir -p -- "$evidence_dir"
run_stamp="$(date -u +%Y%m%dT%H%M%SZ)"
log_file="$evidence_dir/rc10-${target_sha:0:12}-$run_stamp.log"
receipt_file="$evidence_dir/rc10-${target_sha:0:12}-$run_stamp.json"
latest_file="$evidence_dir/latest.json"
start_ns="$(date +%s%N)"
passed=0
failed=0
step=0
overall_rc=0
job_start_seconds=$SECONDS
readonly job_timeout_seconds=300

while IFS= read -r command; do
  [[ -n "$command" ]] || continue
  step=$((step + 1))
  remaining_seconds=$((job_timeout_seconds - (SECONDS - job_start_seconds)))
  if (( remaining_seconds <= 0 )); then
    printf 'FAIL: job timeout reached before step %02d.\n' "$step" >>"$log_file"
    failed=$((failed + 1))
    overall_rc=1
    break
  fi
  {
    printf '\n=== native-smoke step %02d ===\n%s\n' "$step" "$command"
  } >>"$log_file"
  if timeout "${remaining_seconds}s" bash -o pipefail -c "$command" >>"$log_file" 2>&1; then
    printf 'PASS: step %02d\n' "$step" >>"$log_file"
    passed=$((passed + 1))
  else
    rc=$?
    printf 'FAIL: step %02d (exit=%s)\n' "$step" "$rc" >>"$log_file"
    failed=$((failed + 1))
    overall_rc=1
  fi
done < <(sed -n 's/^      - run: //p' "$qa_dir/$workflow")

end_ns="$(date +%s%N)"
duration_ms=$(((end_ns - start_ns) / 1000000))
if (( step == 0 )); then
  printf 'FAIL: no native-smoke run steps were found.\n' >>"$log_file"
  overall_rc=2
fi
printf '\nSUMMARY: %s steps PASS, %s steps FAIL\n' "$passed" "$failed" >>"$log_file"
printf 'SOURCE_SHA=%s\nEXIT_CODE=%s\nDURATION_MS=%s\n' "$target_sha" "$overall_rc" "$duration_ms" >>"$log_file"
log_sha="$(sha256sum "$log_file" | cut -d ' ' -f1)"
workflow_sha="$(sha256sum "$qa_dir/$workflow" | cut -d ' ' -f1)"
cat >"$receipt_file" <<EOF
{
  "project": "$project",
  "job": "native-smoke",
  "source_sha": "$target_sha",
  "branch": "develop",
  "result": "$(if (( overall_rc == 0 )); then printf PASS; else printf FAIL; fi)",
  "exit_code": $overall_rc,
  "steps_passed": $passed,
  "steps_failed": $failed,
  "duration_ms": $duration_ms,
  "workflow_sha256": "$workflow_sha",
  "log": "$(basename "$log_file")",
  "log_sha256": "$log_sha",
  "actual_ai_requests": 0
}
EOF
receipt_tmp="$evidence_dir/.latest-$$.json"
cp -- "$receipt_file" "$receipt_tmp"
mv -f -- "$receipt_tmp" "$latest_file"

cat "$log_file"
if (( overall_rc == 0 )); then
  printf 'VERIFIED SANRO AI ASSISTANT LOCAL CI: PASS; SHA=%s; duration_ms=%s; log=%s\n' "$target_sha" "$duration_ms" "$log_file"
else
  printf 'FAIL: SANRO AI Assistant native-smoke local job failed; SHA=%s; exit=%s; log=%s\n' "$target_sha" "$overall_rc" "$log_file" >&2
fi
exit "$overall_rc"
