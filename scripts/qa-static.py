#!/usr/bin/env python3
"""Offline source/synthetic checks. This never starts WP or invokes a real provider."""
from pathlib import Path
import json, subprocess, sys
root=Path(__file__).resolve().parents[1]
checks=[]
commands=[['php','-l',str(p.relative_to(root))] for base in ['sanro-ai-assistant','tests'] for p in sorted((root/base).rglob('*.php'))]
commands += [['node','--check',str(p.relative_to(root))] for base in ['sanro-ai-assistant/assets','tests'] for p in sorted((root/base).iterdir()) if p.suffix in ('.js','.cjs')]
commands += [['php',str(p.relative_to(root))] for p in sorted((root/'tests').glob('*smoke.php'))]
commands += [['node',str(p.relative_to(root))] for p in sorted((root/'tests').glob('*smoke.cjs'))]
commands += [['git','diff','--check']]
for command in commands:
    try:
        result=subprocess.run(command,cwd=root,capture_output=True,text=True,timeout=60)
        checks.append({'command':command,'exit_code':result.returncode,'output':result.stdout+result.stderr})
    except subprocess.TimeoutExpired:
        checks.append({'command':command,'exit_code':124,'output':'timeout'})
report={'scope':'Offline static and synthetic only; runtime acceptance is recorded separately','passed':sum(c['exit_code']==0 for c in checks),'failed':sum(c['exit_code']!=0 for c in checks),'assertions_passed':sum(c['output'].count('PASS ') for c in checks if c['exit_code']==0),'checks':checks}
path=root/(sys.argv[1] if len(sys.argv)>1 else 'docs/evidence/latest-static.json')
path.parent.mkdir(parents=True,exist_ok=True)
path.write_text(json.dumps(report,indent=2)+'\n')
print(json.dumps({k:v for k,v in report.items() if k!='checks'}))
for check in checks:
    if check['exit_code']: print('FAIL',check['command'],check['output'][-3000:])
sys.exit(bool(report['failed']))
