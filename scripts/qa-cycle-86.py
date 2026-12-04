#!/usr/bin/env python3
"""Targeted follow-up to the actual concurrent rate under-admission found in Cycle 85.
Reuses prior HTTP/theme/privacy/cache evidence; runs the changed limiter and its
OTP/tracking consumers with separate connections against the corrected package.
"""
import fcntl, hashlib, json, os
from pathlib import Path
import shutil, subprocess, tempfile, time, zipfile

ROOT=Path(__file__).resolve().parents[1]; QA=Path('/home/sanro/sanro-ai-qa')
PLUGIN=QA/'wordpress/wp-content/plugins/sanro-ai-assistant'
OUT=ROOT/'docs/evidence/cycle-86'; OUT.mkdir(parents=True,exist_ok=True)
PRIVATE=Path(tempfile.mkdtemp(prefix='sanro-qa85-cycle86-')); os.chmod(PRIVATE,0o700)
ENV=os.environ.copy(); ENV['SANRO_QA85_STATE']=str(PRIVATE)
guard=QA/'wordpress/wp-content/mu-plugins/zz-sanro-cycle85-guard.php'
lock=open('/tmp/sanro-qa85-runtime.lock','a'); fcntl.flock(lock,fcntl.LOCK_EX|fcntl.LOCK_NB)
checks=[]; children=[]; backed=False; error=None; restore_error=None
def check(ok,label):
    checks.append({'check':label,'pass':bool(ok)})
    if not ok: raise RuntimeError(label)
def run(cmd,stdin=None,stdout=None):
    r=subprocess.run([str(x) for x in cmd],env=ENV,input=stdin,stdout=stdout or subprocess.PIPE,stderr=subprocess.PIPE,timeout=90)
    if r.returncode:
        (PRIVATE/'command-error.log').write_bytes(r.stderr+(r.stdout or b'')); raise RuntimeError('QA command failed; private log retained')
    return r.stdout
def read(name): return json.loads((PRIVATE/(name+'.json')).read_text())
def wp(name):
    run([QA/'wpqa','eval-file',ROOT/'scripts/qa-cycle-85-runtime.php',PRIVATE,name])
    p=PRIVATE/('report-'+name+'.json'); shutil.copy2(p,OUT/p.name)
def sha(path): return hashlib.sha256(path.read_bytes()).hexdigest()
def files(directory): return {str(p.relative_to(directory)):sha(p) for p in directory.rglob('*') if p.is_file()}
def dump(name):
    p=PRIVATE/(name+'.sql')
    with p.open('wb') as stream: run(['mariadb-dump','--defaults-extra-file='+str(PRIVATE/'client.cnf'),'--single-transaction','--skip-comments','--skip-dump-date','--hex-blob','--order-by-primary','sanro_ai_qa'],stdout=stream)
    return p
def race(name,count=8):
    processes=[]
    for i in range(count):
        log=open(PRIVATE/(name+'-'+str(i)+'.log'),'wb')
        p=subprocess.Popen([str(QA/'wpqa'),'eval-file',str(ROOT/'scripts/qa-cycle-85-runtime.php'),str(PRIVATE),'worker',name,str(i)],env=ENV,stdout=log,stderr=log); processes.append((p,log)); children.append(p)
    deadline=time.monotonic()+50
    while not all((PRIVATE/('ready-'+name+'-'+str(i))).exists() for i in range(count)):
        if time.monotonic()>deadline or any(p.poll() is not None for p,_ in processes): raise RuntimeError('Worker readiness failed '+name)
        time.sleep(.02)
    (PRIVATE/('start-'+name)).write_text('start'); results=[]
    for i,(p,log) in enumerate(processes):
        if p.wait(timeout=45)!=0: raise RuntimeError('Worker failed '+name)
        log.close(); results.append(read('worker-'+name+'-'+str(i)))
    check(len({r['connection'] for r in results})==count,name+': eight distinct DB connections')
    return {'workers':count,'unique_connections':len({r['connection'] for r in results}),'allowed':sum(r['allowed'] for r in results)}
try:
    check(not guard.exists(),'previous Cycle 85 temporary guard removed')
    guard.write_text('<?php require '+json.dumps(str(ROOT/'scripts/qa-cycle-85-guard.php'))+';\n')
    wp('config'); db=read('db')
    check(db['name']=='sanro_ai_qa' and db['host']=='localhost:/home/sanro/sanro-ai-qa/run/mariadb.sock','only existing isolated QA database used')
    def quote(v): return '"'+v.replace('\\','\\\\').replace('"','\\"').replace('\n','\\n')+'"'
    (PRIVATE/'client.cnf').write_text('[client]\nuser='+quote(db['user'])+'\npassword='+quote(db['password'])+'\nsocket='+quote(db['host'].split(':',1)[1])+'\n'); os.chmod(PRIVATE/'client.cnf',0o600)
    shutil.copytree(PLUGIN,PRIVATE/'original-plugin'); original=files(PLUGIN); snapshot=dump('baseline'); backed=True
    wp('candidate-baseline')
    run([QA/'wpqa','plugin','deactivate','sanro-ai-assistant','--user='+str(read('baseline')['admin'])])
    archive=ROOT/'dist/sanro-ai-assistant-0.11.1-dev-qa.zip'; staging=PRIVATE/'staging'; staging.mkdir()
    with zipfile.ZipFile(archive) as z:
        for item in z.infolist():
            path=Path(item.filename)
            if path.is_absolute() or '..' in path.parts or path.parts[0]!='sanro-ai-assistant' or ((item.external_attr>>16)&0o170000)==0o120000: raise RuntimeError('Invalid package path')
        z.extractall(staging)
    shutil.rmtree(PLUGIN); shutil.copytree(staging/'sanro-ai-assistant',PLUGIN)
    run([QA/'wpqa','plugin','activate','sanro-ai-assistant','--user='+str(read('baseline')['admin'])]); wp('candidate')
    check(files(PLUGIN)==files(ROOT/'sanro-ai-assistant'),'installed corrected candidate matches all checkout source bytes')
    wp('fixtures'); wp('prepare-races'); results={}
    for name,expected in [('rate',3),('month-rate',2),('otp',1),('tracking',1)]:
        results[name]=race(name); check(results[name]['allowed']==expected,name+': concurrent admission count exactly '+str(expected))
    (OUT/'concurrency.json').write_text(json.dumps(results,indent=2)+'\n')
    (OUT/'candidate-package.json').write_text(json.dumps({'version':'0.11.1-dev','archive_sha256':sha(archive),'installed_files':len(files(PLUGIN)),'installed_matches_source':True,'previous_valid_results_reused':['Cycle 84 48 runtime/29 browser/13 restoration','Cycle 85 real HTTP/HTTPS/theme/cookie/logout/privacy/DB-package rollback']},indent=2)+'\n')
except Exception as exc: error=str(exc)
finally:
    for p in children:
        if p.poll() is None: p.terminate()
    try:
        if backed:
            shutil.rmtree(PLUGIN); shutil.copytree(PRIVATE/'original-plugin',PLUGIN)
            run(['mariadb','--defaults-extra-file='+str(PRIVATE/'client.cnf'),'sanro_ai_qa'],stdin=snapshot.read_bytes())
            check(sha(dump('restored'))==sha(snapshot),'original complete database restored exactly after candidate upgrade')
            check(files(PLUGIN)==original,'original V0.11.0 package restored byte for byte')
            wp('restore-check')
        if guard.exists(): guard.unlink()
    except Exception as exc: restore_error=str(exc)
    safety=[]
    if (PRIVATE/'safety.jsonl').exists(): safety=[json.loads(line)['event'] for line in (PRIVATE/'safety.jsonl').read_text().splitlines()]
    report={'cycle':86,'checks':checks,'passed':sum(c['pass'] for c in checks),'error':error,'restoration_error':restore_error,'real_mail_sent':0,'external_http_allowed':0,'blocked_http_attempts':safety.count('http_blocked'),'temporary_guard_removed':not guard.exists(),'private_recovery_directory':str(PRIVATE)}
    (OUT/'orchestrator.json').write_text(json.dumps(report,indent=2)+'\n'); print(json.dumps({k:v for k,v in report.items() if k!='checks'}))
    fcntl.flock(lock,fcntl.LOCK_UN); lock.close()
if error or restore_error: raise SystemExit(1)
