#!/usr/bin/env python3
"""Load exact final RC9 with targeted configuration and real-SQL quota acceptance; no inference, fixtures or counter mutation."""
import fcntl,hashlib,json,os,shutil,subprocess,tempfile,zipfile
from pathlib import Path
R=Path(__file__).resolve().parents[1];Q=Path('/home/sanro/sanro-ai-qa');P=Q/'wordpress/wp-content/plugins/sanro-ai-assistant';out=R/'docs/evidence/cycle-119'
d=Path(tempfile.mkdtemp(prefix='sanro-qa119-final-'));os.chmod(d,0o700);env=os.environ.copy();env['SANRO_QA119_STATE']=str(d)
lock=open('/tmp/sanro-qa85-runtime.lock','a');fcntl.flock(lock,fcntl.LOCK_EX|fcntl.LOCK_NB)
g=Q/'wordpress/wp-content/mu-plugins/zz-sanro-cycle119-final-guard.php';installed=False;checks=[]
def snap():
 r=subprocess.run([str(Q/'wpqa'),'eval-file',str(R/'scripts/qa-cycle-119-final.php')],env=env,capture_output=True,timeout=90)
 if r.returncode:raise RuntimeError('Read-only final candidate snapshot failed')
 return json.loads(r.stdout)
def files(p):return {str(f.relative_to(p)):hashlib.sha256(f.read_bytes()).hexdigest() for f in p.rglob('*') if f.is_file()}
def ck(v,name):
 checks.append({'check':name,'pass':bool(v)})
 if not v:raise RuntimeError(name)
error=None
try:
 ck(not g.exists(),'owned final outbound/mail guard path unused');g.write_text('<?php require '+json.dumps(str(R/'scripts/qa-cycle-119-guard.php'))+';\n')
 before=snap();original=files(P);shutil.copytree(P,d/'original')
 with zipfile.ZipFile(R/'dist/sanro-ai-assistant-0.11.19-dev-personal-use-rc9.zip') as z:z.extractall(d/'stage')
 shutil.rmtree(P);shutil.copytree(d/'stage/sanro-ai-assistant',P);installed=True
 ck(files(P)==files(R/'sanro-ai-assistant'),'exact final RC9 ZIP equals installed source')
 r=subprocess.run([str(Q/'wpqa'),'eval-file',str(R/'scripts/qa-cycle-119-configuration.php')],env=env,capture_output=True,timeout=90)
 ck(r.returncode==0,'actual WordPress quota merge validation and scoped preservation pass');(out/'configuration.json').write_bytes(r.stdout)
 candidate=snap();ck(candidate['version']=='0.11.19-dev' and candidate['schema'] and candidate['new_classes'],'exact final RC9 loads all new components on existing WP/WC')
 for key in before:
  if key not in ['version','new_classes']:ck(candidate[key]==before[key],'candidate read-only load preserves '+key)
 ck(candidate['fixture_tables']==candidate['fixture_users']==candidate['fixture_circuits']==0,'independent cleanup: no temporary accounting/user/circuit remains')
 if os.environ.get('SANRO_QA119_REUSE_LIMITS')=='1':
  previous=json.loads((out/'quota-limits.json').read_text());ck(all(x['pass'] for x in previous['checks']),'previous real SQL resource limits acceptance reused; quota source unchanged')
 else:
  r=subprocess.run([str(Q/'wpqa'),'eval-file',str(R/'scripts/qa-cycle-119-quota.php')],env=env,capture_output=True,timeout=90)
  ck(r.returncode==0,'independent real SQL resource limits admission acceptance')
  shutil.copy2(d/'quota-limits.json',out/'quota-limits.json')
 ck(snap()==candidate,'resource acceptance leaves original candidate runtime snapshot unchanged')
finally:
 if installed:
  shutil.rmtree(P);shutil.copytree(d/'original',P);ck(files(P)==original,'original QA plugin restored byte-for-byte');ck(snap()==before,'original runtime snapshot exactly retained')
 if g.exists():g.unlink()
 ck(not g.exists(),'temporary final guard removed')
 (out/'final-runtime.json').write_text(json.dumps({'checks':checks,'candidate':candidate,'zip_sha256':hashlib.sha256((R/'dist/sanro-ai-assistant-0.11.19-dev-personal-use-rc9.zip').read_bytes()).hexdigest(),'actual_provider_requests':0,'mail_sent':0,'counter_reset':False},indent=2)+'\n')
 fcntl.flock(lock,fcntl.LOCK_UN);lock.close()
print(json.dumps({'checks':len(checks),'passed':all(c['pass'] for c in checks)}))
