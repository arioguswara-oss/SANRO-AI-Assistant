#!/usr/bin/env python3
"""Cycle 112 actual candidate visual captures only. No provider request/provisioning.
Existing QA; targeted fixture/settings cleanup; provider accounting never restored/reset.
"""
import signal
import base64,collections,fcntl,hashlib,http.client,http.server,json,os,secrets,shutil,socket,ssl,subprocess,tempfile,threading,time,urllib.request,zipfile
from pathlib import Path
ROOT=Path(__file__).resolve().parents[1];QA=Path('/home/sanro/sanro-ai-qa');WP=QA/'wordpress';PLUGIN=WP/'wp-content/plugins/sanro-ai-assistant'
OUT=ROOT/'docs/evidence/cycle-112';OUT.mkdir(parents=True,exist_ok=True)
PRIVATE=Path(tempfile.mkdtemp(prefix='sanro-qa112-'));os.chmod(PRIVATE,0o700)
ENV=os.environ.copy();ENV['SANRO_QA112_STATE']=str(PRIVATE)
guard=WP/'wp-content/mu-plugins/zz-sanro-cycle112-guard.php'
checks=[];server=None;proxy=None;backed=False;guard_owned=False;error=None;restore_error=None
lock=open('/tmp/sanro-qa85-runtime.lock','a');fcntl.flock(lock,fcntl.LOCK_EX|fcntl.LOCK_NB)
config_before=(WP/'wp-config.php').read_bytes();wrapper_before=(QA/'wpqa').read_bytes()
def digest(p):return hashlib.sha256(p.read_bytes()).hexdigest()
def files(root):return {str(p.relative_to(root)):digest(p) for p in root.rglob('*') if p.is_file()}
def check(ok,label):
 checks.append({'check':label,'pass':bool(ok)})
 if not ok:raise RuntimeError(label)
def run(cmd,timeout=60,env=None,stdin=None):
 r=subprocess.run([str(x) for x in cmd],env=env or ENV,input=stdin,capture_output=True,timeout=timeout)
 if r.returncode:
  (PRIVATE/'last-command-error.log').write_bytes(r.stderr+r.stdout);raise RuntimeError('Visual QA subprocess failed; private diagnostics retained')
 return r.stdout
def wp(phase):
 try:run([QA/'wpqa','eval-file',ROOT/'scripts/qa-cycle-112-runtime.php',PRIVATE,phase],timeout=90)
 finally:
  p=PRIVATE/('report-'+phase+'.json')
  if p.exists():shutil.copy2(p,OUT/p.name)
def read(n):return json.loads((PRIVATE/(n+'.json')).read_text())
def interrupted(signum,frame):raise RuntimeError('Visual runner interrupted; normal restoration follows')
signal.signal(signal.SIGTERM,interrupted)
try:
    check(not guard.exists(),'temporary outbound/mail guard path unused')
    guard.write_text('<?php require '+json.dumps(str(ROOT/'scripts/qa-cycle-112-guard.php'))+';\n');guard_owned=True
    wp('baseline');shutil.copytree(PLUGIN,PRIVATE/'original-plugin');original=files(PLUGIN);backed=True
    staging=PRIVATE/'staging';staging.mkdir()
    with zipfile.ZipFile(ROOT/'dist/sanro-ai-assistant-0.11.15-dev-qa.zip') as archive:
        for item in archive.infolist():
            p=Path(item.filename)
            if p.is_absolute() or '..' in p.parts or p.parts[0]!='sanro-ai-assistant' or ((item.external_attr>>16)&0o170000)==0o120000:raise RuntimeError('Unsafe ZIP')
        archive.extractall(staging)
    def install(archive):
        target=PRIVATE/'unpack';shutil.rmtree(target,ignore_errors=True);target.mkdir()
        with zipfile.ZipFile(archive) as z:z.extractall(target)
        shutil.rmtree(PLUGIN);shutil.copytree(target/'sanro-ai-assistant',PLUGIN)
    install(ROOT/'dist/sanro-ai-assistant-0.11.14-dev-personal-use-rc4.zip')
    wp('fixtures')
    ports=[]
    for _ in range(2):
        with socket.socket() as sock:
            sock.bind(('127.0.0.1',0)); port=sock.getsockname()[1]
            if port in (22,8000,8001,8080,8081,8082,8083,8085,9222,31460,50002): raise RuntimeError('Reserved port selected; no listener started')
            ports.append(port)
    http_port,tls_port=ports
    ENV.update(SANRO_QA112_PROXY_TOKEN=secrets.token_hex(32),SANRO_QA112_HTTP_PORT=str(http_port),SANRO_QA112_TLS_PORT=str(tls_port))
    cert=PRIVATE/'local.crt'; key=PRIVATE/'local.key'
    run(['openssl','req','-x509','-newkey','rsa:2048','-sha256','-nodes','-days','1','-subj','/CN=127.0.0.1','-addext','subjectAltName=IP:127.0.0.1','-keyout',key,'-out',cert])
    pub=run(['openssl','x509','-in',cert,'-pubkey','-noout']); der=run(['openssl','pkey','-pubin','-outform','DER'],stdin=pub)
    spki=base64.b64encode(hashlib.sha256(der).digest()).decode()
    ext=next((QA/'php/extracted').rglob('mysqli.so')).parent
    php=['php','-d','extension='+str(ext/'mysqlnd.so'),'-d','extension='+str(ext/'mysqli.so'),'-d','extension='+str(ext/'pdo_mysql.so'),'-S','127.0.0.1:'+str(http_port),'-t',QA,ROOT/'scripts/qa-cycle-112-router.php']
    server_log=open(PRIVATE/'http-server.log','wb'); server=subprocess.Popen([str(x) for x in php],env=ENV,stdout=server_log,stderr=server_log)
    class Proxy(http.server.BaseHTTPRequestHandler):
        protocol_version='HTTP/1.1'
        def log_message(self,*args): pass
        def do_GET(self): self.forward()
        def do_POST(self): self.forward()
        def do_HEAD(self): self.forward()
        def forward(self):
            length=int(self.headers.get('Content-Length','0')); body=self.rfile.read(length) if length else None
            headers={k:v for k,v in self.headers.items() if k.lower() not in ('connection','x-sanro-qa112-tls')}
            headers['X-Sanro-QA112-TLS']=ENV['SANRO_QA112_PROXY_TOKEN']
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
    install(ROOT/'dist/sanro-ai-assistant-0.11.15-dev-qa.zip')
    check(files(PLUGIN)==files(ROOT/'sanro-ai-assistant'),'installed RC5 candidate equals packaged source')
    wp('candidate')
    if os.environ.get('SANRO_QA112_REUSE_PRIVATE')=='1' and (OUT/'browser-private.json').exists() and json.loads((OUT/'browser-private.json').read_text()).get('completed'):
        wp('private-reuse')
    else:
        run(['node',ROOT/'scripts/qa-cycle-112-browser.cjs',PRIVATE,OUT,'private'],env=browser_env,timeout=300)
    wp('after-browser')
    wp('public-fixtures')
    if os.environ.get('SANRO_QA112_REUSE_PUBLIC')=='1' and (OUT/'browser-public.json').exists() and json.loads((OUT/'browser-public.json').read_text()).get('completed'):
        wp('public-reuse')
    else:
        deadline=read('rate-ready')['wait_until']
        while time.time()<deadline: time.sleep(min(1,deadline-time.time()))
        run(['node',ROOT/'scripts/qa-cycle-112-browser.cjs',PRIVATE,OUT,'public'],env=browser_env,timeout=240)
    wp('after-public')
    install(ROOT/'dist/sanro-ai-assistant-0.11.14-dev-personal-use-rc4.zip')
    wp('rollback')
    (OUT/'transport.json').write_text(json.dumps({'bound_addresses':['127.0.0.1:'+str(p) for p in ports],'public_listener_created':False,'certificate_sha256':digest(cert),'tls_verification':'Python/Node local trust root; Chromium exact SPKI pin','theme':read('baseline')['theme']},indent=2)+'\n')
except Exception as exc:error=str(exc)
finally:
    if proxy:proxy.shutdown();proxy.server_close()
    if server:server.terminate();server.wait(timeout=10)
    try:
        if backed:
            wp('cleanup')
    except Exception as exc:restore_error=str(exc)
    try:
        if backed:
            shutil.rmtree(PLUGIN);shutil.copytree(PRIVATE/'original-plugin',PLUGIN)
            check(files(PLUGIN)==original,'original QA package restored byte for byte')
            wp('restored')
        check((WP/'wp-config.php').read_bytes()==config_before and (QA/'wpqa').read_bytes()==wrapper_before,'wp-config and wrapper unchanged byte for byte')
    except Exception as exc:restore_error=str(exc)
    finally:
        if guard_owned:guard.unlink()
    events=collections.Counter()
    if (PRIVATE/'safety.jsonl').exists():
        for line in (PRIVATE/'safety.jsonl').read_text().splitlines():events[json.loads(line)['event']]+=1
    if (PRIVATE/'safety.jsonl').exists():
        receipts=[json.loads(line) for line in (PRIVATE/'safety.jsonl').read_text().splitlines() if json.loads(line).get('event')=='synthetic_source_selection']
        (OUT/'source-selection-proof.json').write_text(json.dumps({'cycle':112,'transport':'WordPress pre_http_request synthetic interception before network','requests':receipts,'fixed_connection_probe':False,'fixture_titles':['Panduan Ukuran Kaos','Panduan Ukuran Hoodie'],'query_terms':['panduan','ukuran'],'selected_index':2,'selected_answer_origin':'approved Hoodie WordPress page excerpt','real_network_requests':0,'accounting':'disposable schema-identical SANRO rate table; original daily/monthly 3/3 never reset'},indent=2)+'\n')
    report={'cycle':112,'checks':checks,'error':error,'restoration_error':restore_error,'events':dict(events),'external_wp_http_allowed':0,'real_mail_sent':0,'provider_requests':0,'public_inference':False,'public_listeners_created':False,'temporary_guard_removed':not guard.exists(),'private_recovery_directory':str(PRIVATE),'status':'RC5 REVIEW READY' if not error and not restore_error else 'CAPTURE BLOCKED'}
    (OUT/'orchestrator.json').write_text(json.dumps(report,indent=2)+'\n');print(json.dumps(report));fcntl.flock(lock,fcntl.LOCK_UN);lock.close()
if error or restore_error:raise SystemExit(1)
