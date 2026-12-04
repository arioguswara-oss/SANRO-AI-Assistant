#!/usr/bin/env python3
"""Existing isolated QA acceptance. No download, provisioning or public listener.

Private DB/package backups, credentials and OTP stay under a mode-0700 /tmp run.
Only sanitized checks and screenshots are copied into repository evidence.
"""
import base64
import collections
import concurrent.futures
import fcntl
import hashlib
import http.client
import http.server
import json
import os
from pathlib import Path
import secrets
import shutil
import socket
import ssl
import subprocess
import tempfile
import threading
import time
import urllib.request
import zipfile

ROOT=Path(__file__).resolve().parents[1]
QA=Path('/home/sanro/sanro-ai-qa')
WP=QA/'wordpress'
PLUGIN=WP/'wp-content/plugins/sanro-ai-assistant'
OUT=ROOT/'docs/evidence/cycle-85'
OUT.mkdir(parents=True,exist_ok=True)
PRIVATE=Path(tempfile.mkdtemp(prefix='sanro-qa85-')); os.chmod(PRIVATE,0o700)
ENV=os.environ.copy(); ENV['SANRO_QA85_STATE']=str(PRIVATE)
guard=WP/'wp-content/mu-plugins/zz-sanro-cycle85-guard.php'
checks=[]; workers=[]; server=None; proxy=None; original_saved=False; db_ready=False
phase='preflight'; error=None; restoration_error=None
lock=open('/tmp/sanro-qa85-runtime.lock','a')
fcntl.flock(lock,fcntl.LOCK_EX|fcntl.LOCK_NB)

def check(ok,label):
    checks.append({'check':label,'pass':bool(ok)})
    if not ok: raise RuntimeError(label)

def run(cmd,timeout=60,env=None,stdin=None,stdout=None):
    result=subprocess.run([str(x) for x in cmd],env=env or ENV,input=stdin,stdout=stdout or subprocess.PIPE,stderr=subprocess.PIPE,timeout=timeout)
    if result.returncode:
        # Never copy subprocess output (which may contain private state) to evidence.
        (PRIVATE/'last-command-error.log').write_bytes(result.stderr+(result.stdout or b''))
        raise RuntimeError('command failed in '+phase)
    return result.stdout or b''

def wp(name,*extra):
    run([QA/'wpqa','eval-file',ROOT/'scripts/qa-cycle-85-runtime.php',PRIVATE,name,*extra],timeout=90)
    p=PRIVATE/('report-'+name+'.json')
    if p.exists(): shutil.copy2(p,OUT/p.name)

def read(name): return json.loads((PRIVATE/(name+'.json')).read_text())
def digest(path): return hashlib.sha256(path.read_bytes()).hexdigest()
def package_hashes(directory): return {str(p.relative_to(directory)):digest(p) for p in sorted(directory.rglob('*')) if p.is_file()}

def dump(name):
    p=PRIVATE/(name+'.sql')
    with p.open('wb') as out:
        run(['mariadb-dump','--defaults-extra-file='+str(PRIVATE/'client.cnf'),'--single-transaction','--skip-comments','--skip-dump-date','--hex-blob','--order-by-primary','sanro_ai_qa'],stdout=out,timeout=90)
    os.chmod(p,0o600); return p

def restore(name):
    run(['mariadb','--defaults-extra-file='+str(PRIVATE/'client.cnf'),'sanro_ai_qa'],stdin=(PRIVATE/(name+'.sql')).read_bytes(),timeout=90)

def install_package(zip_path):
    staging=PRIVATE/('extract-'+secrets.token_hex(4)); staging.mkdir()
    with zipfile.ZipFile(zip_path) as z:
        for item in z.infolist():
            path=Path(item.filename)
            if path.is_absolute() or '..' in path.parts or not path.parts or path.parts[0]!='sanro-ai-assistant' or ((item.external_attr>>16)&0o170000)==0o120000: raise RuntimeError('Unsafe ZIP')
        z.extractall(staging)
    replacement=staging/'sanro-ai-assistant'
    if not (replacement/'sanro-ai-assistant.php').is_file(): raise RuntimeError('Invalid package')
    if PLUGIN.exists(): shutil.rmtree(PLUGIN)
    shutil.copytree(replacement,PLUGIN)

def race(name,count=8,release=True):
    processes=[]
    for i in range(count):
        log=open(PRIVATE/('worker-'+name+'-'+str(i)+'.log'),'wb')
        p=subprocess.Popen([str(QA/'wpqa'),'eval-file',str(ROOT/'scripts/qa-cycle-85-runtime.php'),str(PRIVATE),'worker',name,str(i)],env=ENV,stdout=log,stderr=log)
        processes.append((p,log)); workers.append(p)
    deadline=time.monotonic()+50
    while not all((PRIVATE/('ready-'+name+'-'+str(i))).exists() for i in range(count)):
        if time.monotonic()>deadline or any(p.poll() is not None for p,_ in processes): raise RuntimeError('Worker readiness failed '+name)
        time.sleep(.02)
    if not release: return processes
    (PRIVATE/('start-'+name)).write_text('start')
    results=[]
    for i,(p,log) in enumerate(processes):
        if p.wait(timeout=45)!=0: raise RuntimeError('Worker failed '+name)
        log.close(); results.append(read('worker-'+name+'-'+str(i)))
    unique=len({r['connection'] for r in results})
    check(unique==count,name+': all workers have distinct real DB connections')
    return {'workers':count,'unique_connections':unique,'allowed':sum(r['allowed'] for r in results)}

try:
    check(WP.resolve()==Path('/home/sanro/sanro-ai-qa/wordpress') and PLUGIN.is_dir(),'existing QA installation reused')
    check(not guard.exists(),'temporary safety guard path unused')
    guard.write_text("<?php require "+json.dumps(str(ROOT/'scripts/qa-cycle-85-guard.php'))+";\n")
    wp('config')
    db=read('db'); check(db['name']=='sanro_ai_qa' and db['host']=='localhost:/home/sanro/sanro-ai-qa/run/mariadb.sock','only authorized existing QA database selected')
    def quote(v): return '"'+v.replace('\\','\\\\').replace('"','\\"').replace('\n','\\n')+'"'
    (PRIVATE/'client.cnf').write_text('[client]\nuser='+quote(db['user'])+'\npassword='+quote(db['password'])+'\nsocket='+quote(db['host'].split(':',1)[1])+'\n')
    os.chmod(PRIVATE/'client.cnf',0o600)
    shutil.copytree(PLUGIN,PRIVATE/'original-plugin'); original_hashes=package_hashes(PLUGIN)
    baseline_dump=dump('baseline'); db_ready=True; original_saved=True
    with zipfile.ZipFile(ROOT/'dist/sanro-ai-assistant-0.11.0-dev-qa.zip') as archive:
        baseline_package={str(Path(item.filename).relative_to('sanro-ai-assistant')):hashlib.sha256(archive.read(item)).hexdigest() for item in archive.infolist() if not item.is_dir()}
    check(original_hashes==baseline_package,'installed Cycle 84 package matches immutable V0.11.0 baseline ZIP')
    wp('fixtures')
    # Do not stop or reuse unrelated services. Bind only loopback, and fail if occupied.
    phase='http-tls'
    ports=[]
    for _ in range(2):
        with socket.socket() as sock:
            sock.bind(('127.0.0.1',0)); ports.append(sock.getsockname()[1])
    http_port,tls_port=ports
    ENV.update(SANRO_QA85_PROXY_TOKEN=secrets.token_hex(32),SANRO_QA85_HTTP_PORT=str(http_port),SANRO_QA85_TLS_PORT=str(tls_port))
    cert=PRIVATE/'local.crt'; key=PRIVATE/'local.key'
    run(['openssl','req','-x509','-newkey','rsa:2048','-sha256','-nodes','-days','1','-subj','/CN=127.0.0.1','-addext','subjectAltName=IP:127.0.0.1','-keyout',key,'-out',cert])
    pub=run(['openssl','x509','-in',cert,'-pubkey','-noout']); der=run(['openssl','pkey','-pubin','-outform','DER'],stdin=pub)
    spki=base64.b64encode(hashlib.sha256(der).digest()).decode()
    ext=next((QA/'php/extracted').rglob('mysqli.so')).parent
    php=['php','-d','extension='+str(ext/'mysqlnd.so'),'-d','extension='+str(ext/'mysqli.so'),'-d','extension='+str(ext/'pdo_mysql.so'),'-S','127.0.0.1:'+str(http_port),'-t',QA,ROOT/'scripts/qa-cycle-85-router.php']
    server_log=open(PRIVATE/'http-server.log','wb'); server=subprocess.Popen([str(x) for x in php],env=ENV,stdout=server_log,stderr=server_log)
    class Proxy(http.server.BaseHTTPRequestHandler):
        protocol_version='HTTP/1.1'
        def log_message(self,*args): pass
        def do_GET(self): self.forward()
        def do_POST(self): self.forward()
        def do_HEAD(self): self.forward()
        def forward(self):
            length=int(self.headers.get('Content-Length','0')); body=self.rfile.read(length) if length else None
            headers={k:v for k,v in self.headers.items() if k.lower() not in ('connection','x-sanro-qa85-tls')}
            headers['X-Sanro-QA85-TLS']=ENV['SANRO_QA85_PROXY_TOKEN']
            conn=http.client.HTTPConnection('127.0.0.1',http_port,timeout=30)
            try:
                conn.request(self.command,self.path,body,headers); response=conn.getresponse(); data=response.read()
                self.send_response(response.status)
                for k,v in response.getheaders():
                    if k.lower() not in ('connection','transfer-encoding','content-length'): self.send_header(k,v)
                self.send_header('Content-Length',str(len(data))); self.end_headers()
                if self.command!='HEAD': self.wfile.write(data)
            finally: conn.close()
    # Avoid a startup-race request before the PHP loopback socket is listening.
    ready_deadline=time.monotonic()+10
    while True:
        try:
            with socket.create_connection(('127.0.0.1',http_port),timeout=.2): break
        except OSError:
            if time.monotonic()>ready_deadline: raise RuntimeError('PHP loopback listener failed')
            time.sleep(.05)
    proxy=http.server.ThreadingHTTPServer(('127.0.0.1',tls_port),Proxy)
    tls=ssl.SSLContext(ssl.PROTOCOL_TLS_SERVER); tls.minimum_version=ssl.TLSVersion.TLSv1_2; tls.load_cert_chain(cert,key)
    proxy.socket=tls.wrap_socket(proxy.socket,server_side=True)
    thread=threading.Thread(target=proxy.serve_forever,daemon=True); thread.start()
    https_origin='https://127.0.0.1:'+str(tls_port); http_origin='http://127.0.0.1:'+str(http_port)
    (PRIVATE/'browser-config.json').write_text(json.dumps({'https':https_origin,'http':http_origin,'spki':spki}))
    context=ssl.create_default_context(cafile=str(cert)); deadline=time.monotonic()+20
    while True:
        try:
            with urllib.request.urlopen(https_origin+'/wordpress/',context=context,timeout=10) as response:
                check(response.status==200,'loopback HTTPS handshake verifies local certificate and WordPress returns 200'); break
        except Exception:
            if time.monotonic()>deadline: raise
            time.sleep(.2)
    browser_env=ENV.copy(); browser_env.update(NODE_PATH='/home/sanro/sanro-browser-qa/node_modules',SANRO_TEST_CHROMIUM='/home/sanro/.cache/ms-playwright/chromium-1255/chrome-linux64/chrome',NODE_EXTRA_CA_CERTS=str(cert))
    run(['node',ROOT/'scripts/qa-cycle-85-browser.cjs',PRIVATE,OUT],env=browser_env,timeout=180)
    (OUT/'transport.json').write_text(json.dumps({'bound_addresses':['127.0.0.1:'+str(p) for p in ports],'public_listener_created':False,'certificate_sha256':digest(cert),'tls_verification':'Python/Node local trust root; Chromium exact SPKI pin','theme':read('baseline')['theme']},indent=2)+'\n')
    proxy.shutdown(); proxy.server_close(); proxy=None; server.terminate(); server.wait(timeout=10); server=None; server_log.close()
    phase='concurrency'
    wp('prepare-races'); results={}
    results['otp']=race('otp'); check(results['otp']['allowed']==1,'eight simultaneous OTP consumers disclose exactly once')
    holder=race('hold',1,False)
    results['advisory_lock_denial']=race('denied'); check(results['advisory_lock_denial']['allowed']==0,'separate-connection advisory lock prevents every competing acquire')
    (PRIVATE/'start-hold').write_text('release')
    for p,log in holder:
        check(p.wait(timeout=15)==0,'advisory lock holder released cleanly'); log.close()
    results['tracking']=race('tracking'); check(results['tracking']['allowed']==1,'eight simultaneous tracking acquires grant exactly one lease')
    results['rate']=race('rate'); check(results['rate']['allowed']<=3,'concurrent request-rate decisions never exceed cap three (conservative under-admission allowed)')
    results['budget']=race('budget'); check(results['budget']['allowed']==3,'atomic daily budget grants exactly three of eight')
    results['monthly']=race('monthly'); check(results['monthly']['allowed']==2,'atomic monthly budget grants exactly two of eight')
    wp('fencing')
    (OUT/'concurrency.json').write_text(json.dumps(results,indent=2)+'\n')
    phase='retention-cache'; wp('retention'); wp('cache-write'); wp('cache-read'); shutil.copy2(PRIVATE/'cache.json',OUT/'cache-availability.json')
    phase='upgrade-rollback'
    # Remove test state before the previous-package scenario, while preserving the original private snapshot.
    restore('baseline')
    run([QA/'wpqa','plugin','deactivate','sanro-ai-assistant','--user='+str(read('baseline')['admin'])])
    install_package(ROOT/'dist/sanro-ai-assistant-0.10.57-dev-qa.zip')
    run([QA/'wpqa','plugin','activate','sanro-ai-assistant','--user='+str(read('baseline')['admin'])]); wp('upgrade-seed')
    previous_dump=dump('previous'); previous_hashes=package_hashes(PLUGIN); shutil.copytree(PLUGIN,PRIVATE/'previous-plugin')
    run([QA/'wpqa','plugin','deactivate','sanro-ai-assistant','--user='+str(read('baseline')['admin'])])
    install_package(ROOT/'dist/sanro-ai-assistant-0.11.0-dev-qa.zip')
    run([QA/'wpqa','plugin','activate','sanro-ai-assistant','--user='+str(read('baseline')['admin'])]); wp('upgrade-check')
    check(package_hashes(PLUGIN)==original_hashes,'upgraded package bytes match original current candidate')
    # Actual matched DB/package rollback, not a marker edit or source-only simulation.
    shutil.rmtree(PLUGIN); shutil.copytree(PRIVATE/'previous-plugin',PLUGIN); restore('previous')
    check(package_hashes(PLUGIN)==previous_hashes,'previous package restored byte for byte')
    check(digest(dump('previous-restored'))==digest(previous_dump),'full previous database dump matches after restore before any WP request')
    wp('rollback-check')
    (OUT/'upgrade-rollback.json').write_text(json.dumps({'previous_version':'0.10.57-dev','candidate':'0.11.0-dev','previous_zip_sha256':digest(ROOT/'dist/sanro-ai-assistant-0.10.57-dev-qa.zip'),'candidate_zip_sha256':digest(ROOT/'dist/sanro-ai-assistant-0.11.0-dev-qa.zip'),'previous_database_snapshot_sha256':digest(previous_dump),'matched_package_restore':True,'matched_database_restore':True,'backup_location':'private mode-0700 /tmp run; database and credentials excluded from evidence'},indent=2)+'\n')
except Exception as exc:
    error=phase+': '+str(exc)
finally:
    for p in workers:
        if p.poll() is None: p.terminate()
    if proxy:
        proxy.shutdown(); proxy.server_close()
    if server:
        server.terminate(); server.wait(timeout=10)
    try:
        phase='final-restoration'
        if original_saved:
            if PLUGIN.exists(): shutil.rmtree(PLUGIN)
            shutil.copytree(PRIVATE/'original-plugin',PLUGIN)
        if db_ready:
            restore('baseline')
            check(digest(dump('baseline-restored'))==digest(PRIVATE/'baseline.sql'),'full original DB restored byte-for-byte in deterministic dump before WP verification')
            check(package_hashes(PLUGIN)==original_hashes,'original installed plugin files restored byte for byte')
            wp('restore-check')
        if guard.exists(): guard.unlink()
        safety=collections.Counter()
        if (PRIVATE/'safety.jsonl').exists():
            for line in (PRIVATE/'safety.jsonl').read_text().splitlines(): safety[json.loads(line)['event']]+=1
        (OUT/'safety.json').write_text(json.dumps({'events':dict(safety),'real_mail_sent':0,'external_wp_http_requests_allowed':0,'temporary_mu_guard_removed':not guard.exists(),'public_listeners_created':False,'private_backup_retained_for_recovery':str(PRIVATE),'persistent_wp_config_changed':False},indent=2)+'\n')
    except Exception as exc:
        restoration_error=str(exc)
    report={'cycle':85,'checks':checks,'passed':sum(c['pass'] for c in checks),'error':error,'restoration_error':restoration_error,'private_recovery_directory':str(PRIVATE),'cycle84_checks_reused':{'runtime':48,'browser':29,'restoration':13}}
    (OUT/'orchestrator.json').write_text(json.dumps(report,indent=2)+'\n')
    print(json.dumps({k:v for k,v in report.items() if k!='checks'}))
    fcntl.flock(lock,fcntl.LOCK_UN); lock.close()
if error or restoration_error: raise SystemExit(1)
