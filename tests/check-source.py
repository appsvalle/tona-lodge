#!/usr/bin/env python3
"""Source-only guard. Reports paths, never matched secret values."""
import pathlib,re,sys
root=pathlib.Path(__file__).resolve().parents[1]
blocked_ext={'.apk','.aab','.jks','.keystore','.sql','.sqlite','.db','.pem','.key','.idsig'}
patterns=[rb'-----BEGIN (?:RSA |EC |OPENSSH )?PRIVATE KEY-----',rb'gh[pousr]_[A-Za-z0-9]{20,}',rb'github_pat_[A-Za-z0-9_]{20,}',rb'AIza[0-9A-Za-z_-]{30,}',rb'/home/appsirey/',rb'/Users/appsvalle/',rb'cpsess[0-9]{6,}',rb'ANTIDIUS',rb'ajm\.muchoki@gmail\.com']
issues=[];count=0
for p in root.rglob('*'):
 if not p.is_file() or any(x in {'.git','build','dist','__pycache__'} for x in p.relative_to(root).parts):continue
 count+=1
 if p.suffix.lower() in blocked_ext or p.name in {'wp-config.php','signing.json'}:issues.append(str(p.relative_to(root))+': forbidden private/build file')
 if p.name=='check-source.py':continue
 data=p.read_bytes()
 if any(re.search(pattern,data,re.I) for pattern in patterns):issues.append(str(p.relative_to(root))+': potential sensitive material')
if issues:print('\n'.join(issues));sys.exit(1)
print(f'{count} source/demo/documentation files checked; no forbidden files or secret patterns found.')
