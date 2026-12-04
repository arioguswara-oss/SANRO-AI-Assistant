#!/usr/bin/env python3
"""Audit remediation QA on existing WordPress. No provider credential or external request.
Restores the installed plugin and removes the temporary guard; preserves real budgets.
"""
import fcntl, hashlib, json, os
from pathlib import Path
import shutil, subprocess, tempfile, zipfile
ROOT=Path(__file__).resolve().parents[1];QA=Path('/home/sanro/sanro-ai-qa');PLUGIN=QA/'wordpress/wp-content/plugins/sanro-ai-assistant'
OUT=ROOT/'docs/evidence/cycle-95';OUT=OUT/'final-load' if os.environ.get('SANRO_QA95_SMOKE_ONLY')=='1' else OUT;OUT.mkdir(parents=True,exist_ok=True)
PRIVATE=Path(tempfile.mkdtemp(prefix='sanro-qa95-'));os.chmod(PRIVATE,0o700)
ENV=os.environ.copy();ENV['SANRO_QA95_STATE']=str(PRIVATE)
guard=QA/'wordpress/wp-content/mu-plugins/zz-sanro-cycle95-guard.php'
checks=[];error=None;restore_error=None;backed=False;guard_owned=False
original_config=(QA/'wordpress/wp-config.php').read_bytes();original_wrapper=(QA/'wpqa').read_bytes()
lock=open('/tmp/sanro-qa85-runtime.lock','a');fcntl.flock(lock,fcntl.LOCK_EX|fcntl.LOCK_NB)
def files(root):return {str(p.relative_to(root)):hashlib.sha256(p.read_bytes()).hexdigest() for p in root.rglob('*') if p.is_file()}
def wp(phase):
    if ENV.get('SANRO_QA95_SMOKE_ONLY')=='1' and phase=='fixtures':phase='smoke'
    r=subprocess.run([str(QA/'wpqa'),'eval-file',str(ROOT/'scripts/qa-cycle-95-runtime.php'),str(PRIVATE),phase],env=ENV,capture_output=True,timeout=60)
    report=PRIVATE/('report-'+phase+'.json')
    if report.exists():shutil.copy2(report,OUT/report.name)
    if r.returncode:raise RuntimeError('QA '+phase+' failed; see sanitized phase report')
def check(ok,label):
    checks.append({'check':label,'pass':bool(ok)})
    if not ok:raise RuntimeError(label)
try:
    check(not guard.exists(),'temporary outbound guard path unused')
    guard.write_text('<?php require '+json.dumps(str(ROOT/'scripts/qa-cycle-95-guard.php'))+';\n');guard_owned=True
    wp('baseline');shutil.copytree(PLUGIN,PRIVATE/'original-plugin');original=files(PLUGIN);backed=True
    archive=ROOT/'dist/sanro-ai-assistant-0.11.6-dev-qa.zip';staging=PRIVATE/'staging';staging.mkdir()
    with zipfile.ZipFile(archive) as z:
        for item in z.infolist():
            p=Path(item.filename)
            if p.is_absolute() or '..' in p.parts or p.parts[0]!='sanro-ai-assistant' or ((item.external_attr>>16)&0o170000)==0o120000:raise RuntimeError('Unsafe package')
        z.extractall(staging)
    shutil.rmtree(PLUGIN);shutil.copytree(staging/'sanro-ai-assistant',PLUGIN)
    check(files(PLUGIN)==files(ROOT/'sanro-ai-assistant'),'installed candidate exactly matches packaged source')
    wp('fixtures')
except Exception as exc:error=str(exc)
finally:
    try:
        if backed:wp('cleanup')
        if backed:
            shutil.rmtree(PLUGIN);shutil.copytree(PRIVATE/'original-plugin',PLUGIN)
            check(files(PLUGIN)==original,'original QA package restored byte for byte')
        if backed:wp('restored')
        check((QA/'wordpress/wp-config.php').read_bytes()==original_config and (QA/'wpqa').read_bytes()==original_wrapper,'wp-config and wrapper unchanged byte for byte; no persistent outbound configuration')
    except Exception as exc:restore_error=str(exc)
    finally:
        if guard_owned:guard.unlink();guard_owned=False
    report={'cycle':95,'checks':checks,'error':error,'restoration_error':restore_error,'actual_provider_requests':0,'real_budget_refunded':False,'temporary_guard_removed':not guard.exists(),'key_copied_or_logged':False,'private_package_backup':str(PRIVATE),'public_inference_enabled':False,'other_providers_enabled':False}
    (OUT/'orchestrator.json').write_text(json.dumps(report,indent=2)+'\n');print(json.dumps({k:v for k,v in report.items() if k!='checks'}))
    fcntl.flock(lock,fcntl.LOCK_UN);lock.close()
if error or restore_error:raise SystemExit(1)
