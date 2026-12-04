#!/usr/bin/env python3
"""Index all 119 immutable Cycle94 security/DB findings with source-flow dispositions."""
from pathlib import Path
import collections, hashlib, json, re, zipfile
root=Path(__file__).resolve().parents[1];out=root/'docs/evidence/cycle-95';out.mkdir(exist_ok=True)
archive=root/'dist/sanro-ai-assistant-0.11.5-dev-qa.zip'
assert hashlib.sha256(archive.read_bytes()).hexdigest()=='e33f9825cbbd283974e9b74d73a20c8743fb36584e9bec588a3ed1b10aab7540'
baseline=json.loads((root/'docs/evidence/cycle-94/wpcs.json').read_text());entries=[]
with zipfile.ZipFile(archive) as package:
 for i,m in enumerate(baseline['security_db_locations'],1):
  path='sanro-ai-assistant/'+m['file'].split('/sanro-ai-assistant/',1)[1];lines=package.read(path).decode().splitlines();line=lines[m['line']-1];funcs=list(re.finditer(r'function\s+(\w+)\s*\(', '\n'.join(lines[:m['line']])));method=funcs[-1].group(1) if funcs else 'top-level';code=m['source'];name=Path(path).name
  if '.DB.DirectDatabaseQuery.' in code:
   status='intentional SQL, not an injection finding';reason='DB freshness and atomic conditional writes/lease fencing must not be replaced by cached state; native wpdb calls keep placeholders and fixed internal table names.';evidence=['docs/acceptance-cycle-85.md','docs/checkpoints/native-cycle-86.md']
   if name=='conversation.php':reason='Privacy cleanup and the bounded administrator-only conversation view need fresh DB results. Values use typed wpdb operations/placeholders; table name comes only from the internal prefix helper. No untrusted SQL identifier or public query.';evidence+=['tests/conversation-session-router-smoke.php']
   elif name=='schema.php':reason='Schema introspection and compare-and-delete schema lease require current database state; introspection names are regex validated, the options table is wpdb-owned and lock values use placeholders.';evidence+=['tests/admin-schema-readiness-smoke.php']
  elif 'PreparedSQL' in code:
   status='false positive for injection; identifier flow verified';reason='Identifier is a plugin table helper using the WordPress-validated prefix or wpdb-owned options table; callers cannot supply table names. Variable values use placeholders. Schema introspection also regex validates names. Statement/lock semantics retained.';evidence=['sanro-ai-assistant/includes/'+name,'docs/acceptance-cycle-85.md','docs/checkpoints/native-cycle-86.md']
  elif 'SlowDBQuery' in code:
   status='performance advisory retained';reason='Native catalog tax_query enforces search visibility with fixed maximum five results. Removal would weaken hidden-product exclusion. Broader catalog/load topology remains outside this scoped audit.';evidence=['tests/catalog-action-smoke.php','docs/acceptance-cycle-85.md']
  elif 'EscapeOutput' in code:
   status='false positive; static SVG return contract verified';reason='Only hardcoded chat/WhatsApp names reach Icons::svg; markup/path strings are local constants selected by an exact allowlist. No user SVG interpolation. Escaping that HTML would break the approved icon; locked renderer unchanged.';evidence=['sanro-ai-assistant/includes/icons.php','tests/widget-visibility-smoke.php','docs/acceptance-cycle-92.md']
  elif 'NonceVerification' in code:
   status='false positive for mutation/CSRF; read-only input';reason='Read-only exact editor marker/admin asset-page selection or escaped numeric import result notice. Does not authorize a write. Import/delete/settings handlers independently enforce capability and nonce. Invalid editor marker hides the widget.';evidence=['sanro-ai-assistant/includes/'+name,'tests/widget-visibility-smoke.php' if name=='widget.php' else 'tests/admin-assets-smoke.php']
  elif 'REMOTE_ADDR' in line:
   status='hardened, scanner flow consolidated';reason='Old bytes only entered an HMAC rate identity, never SQL/output. Shared bounded scalar/IP validator now normalizes IPv6, rejects malformed peer data and ignores forwarded headers. New helper flow checked separately; no budget/rate reset.';evidence=['sanro-ai-assistant/includes/input.php','tests/input-text-smoke.php']
  elif name=='customer-session.php':
   status='hardened Origin boundary' if 'HTTP_ORIGIN' in line else 'false positive; strict method validation';reason='Origin now scalar/size bounded and unslashed before parsing; userinfo/query/fragment/path and foreign origins fail closed. Method already uses exact POST equality and rejects arrays/missing/non-POST; no unslash can authorize a different method. TLS/authentication precede nonce generation.';evidence=['tests/session-origin-smoke.php','tests/conversation-session-router-smoke.php','docs/acceptance-cycle-85.md']
  else:
   status='false positive; downstream strict validation traced'
   reason={'review.php':'Capability and nonce precede POST reads. Delete token must be exactly32 lowercase hex characters; question must be scalar/bounded then wp_unslash/sanitize_text_field before PII refusal/persistence.','conversation.php':'Capability and nonce precede ID read; exact positive numeric regex/length then int cast precede typed wpdb delete. Slashed/malformed input is rejected rather than coerced.','dashboard.php':'Administrator/import nonce precede bounded scalar URL read, wp_unslash and same-origin published-page allowlist resolution; no outbound fetch.','settings.php':'Admin assets use manage_options then string check, wp_unslash and sanitize_key. Page search enforces capability/AJAX nonce, wp_unslash and bounded UTF-8 Input::text; only public page IDs/titles returned.','widget.php':'Editor marker is only compared to exact string1, never output directly. Arrays/other values fail the comparison; class fragment is a literal. Setting-driven class/style values are separately escaped.'}[name]
   evidence=['sanro-ai-assistant/includes/'+name,'tests/widget-visibility-smoke.php' if name=='widget.php' else 'tests/review-retention-gate-smoke.php' if name in ['review.php','conversation.php'] else 'tests/settings-kb-search-smoke.php' if name=='settings.php' else 'tests/knowledge-source-smoke.php']
  entries.append({'id':f'C95-SDB{i:03d}','baseline_file':path,'baseline_line':m['line'],'baseline_column':m['column'],'source':code,'method':method,'baseline_line_sha256':hashlib.sha256(line.encode()).hexdigest(),'baseline_code':line[:500],'disposition':status,'reason':reason,'evidence':evidence,'suppressed':False})
assert len(entries)==119
report={'baseline':'9c8f0f3667c9f9b0e416b5d1e3db161fb3f36ffd','reviewed':119,'counts':dict(collections.Counter(x['disposition'] for x in entries)),'note':'Every baseline finding has a recorded source-flow disposition. Intentional SQL/performance advice is not standards PASS; no scanner exclusion or suppression applied. New helper findings are separately assessed in acceptance.','findings':entries}
(out/'security-db-triage.json').write_text(json.dumps(report,indent=2)+'\n');print(report['counts'])
