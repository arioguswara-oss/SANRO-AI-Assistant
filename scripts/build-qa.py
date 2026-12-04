#!/usr/bin/env python3
"""Build a reproducible standalone development ZIP; no runtime or network required."""
from pathlib import Path
from zipfile import ZipFile, ZipInfo, ZIP_DEFLATED
import hashlib, re
root=Path(__file__).resolve().parents[1]
plugin=root/'sanro-ai-assistant'
version=re.search(r"define\(\s*'SANRO_AI_VERSION'\s*,\s*'([0-9]+\.[0-9]+\.[0-9]+-dev)'\s*\);",(plugin/'sanro-ai-assistant.php').read_text()).group(1)
(root/'dist').mkdir(exist_ok=True)
out=root/f'dist/sanro-ai-assistant-{version}-qa.zip'
with ZipFile(out,'w',ZIP_DEFLATED,compresslevel=9) as archive:
    for path in sorted(plugin.rglob('*')):
        if path.is_symlink(): raise SystemExit('Refusing symlink '+str(path))
        if not path.is_file(): continue
        item=ZipInfo(path.relative_to(root).as_posix(),(1980,1,1,0,0,0))
        item.create_system=3;item.external_attr=0o100644<<16;item.compress_type=ZIP_DEFLATED
        archive.writestr(item,path.read_bytes(),compresslevel=9)
with ZipFile(out) as archive:
    assert archive.testzip() is None
    assert 'sanro-ai-assistant/sanro-ai-assistant.php' in archive.namelist()
    count=len(archive.infolist())
digest=hashlib.sha256(out.read_bytes()).hexdigest()
manifest=root/'dist/SHA256SUMS'
lines=[line for line in manifest.read_text().splitlines() if not line.endswith('  '+out.relative_to(root).as_posix())]
lines.append(digest+'  '+out.relative_to(root).as_posix())
manifest.write_text('\n'.join(lines)+'\n')
print(f'{digest}  {out.relative_to(root)} ({count} files)')
