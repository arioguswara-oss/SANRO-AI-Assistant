#!/usr/bin/env python3
"""Read-only WPCS/compatibility audit. Supply trusted, isolated PHPCS tooling.
No standards exclusions, fixes, runtime mutation or network calls.
Exit nonzero for standards findings or scanner failure; reports retain that result.
"""
import argparse, collections, gzip, hashlib, json, subprocess, tempfile
from pathlib import Path
parser=argparse.ArgumentParser()
parser.add_argument('--php',default='php')
parser.add_argument('--phpcs',required=True)
parser.add_argument('--out',default='docs/evidence/cycle-94')
args=parser.parse_args()
root=Path(__file__).resolve().parents[1];out=root/args.out;out.mkdir(parents=True,exist_ok=True)
results=[]
with tempfile.TemporaryDirectory(prefix='sanro-standards-') as private:
    for name,standard,extra in [('wpcs','WordPress',[]),('compatibility','PHPCompatibilityWP',['--runtime-set','testVersion','8.0-8.5'])]:
        report=Path(private)/(name+'.json')
        command=[args.php,args.phpcs,'--standard='+standard,'--extensions=php','--report=json','--report-file='+str(report),'-q',*extra,'sanro-ai-assistant']
        run=subprocess.run(command,cwd=root,capture_output=True,text=True,timeout=60)
        if not report.exists():
            results.append({'name':name,'exit_code':run.returncode,'scanner_failed':True,'output':run.stdout+run.stderr});continue
        raw=report.read_text().replace(str(root)+'/', '')
        data=json.loads(raw);data['files']={path.removeprefix(str(root)+'/'):value for path,value in data['files'].items()};sources=collections.Counter();locations=[]
        for path,file in data['files'].items():
            for message in file['messages']:
                sources[message['source']]+=1
                if any(term in message['source'] for term in ['Security.','DB.']):locations.append({'file':path,**message})
        packed=gzip.compress((json.dumps(data,sort_keys=True)+'\n').encode(),mtime=0)
        (out/(name+'-full.json.gz')).write_bytes(packed)
        summary={'name':name,'standard':standard,'test_version':'8.0-8.5' if name=='compatibility' else None,'exit_code':run.returncode,'totals':data['totals'],'files_scanned':len(data['files']),'by_source':dict(sources.most_common()),'security_db_locations':locations,'full_report_sha256':hashlib.sha256(packed).hexdigest(),'console':run.stdout+run.stderr}
        (out/(name+'.json')).write_text(json.dumps(summary,indent=2)+'\n');results.append({k:summary[k] for k in ['name','exit_code','totals','files_scanned']})
(out/'standards.json').write_text(json.dumps({'scans':results,'fixes_applied':False,'exclusions':[],'runtime_changed':False},indent=2)+'\n')
print(json.dumps(results))
raise SystemExit(any(r['exit_code'] or r.get('scanner_failed') for r in results))
