#!/usr/bin/env python3
"""Build a deterministic WordPress-installable plugin ZIP."""
import argparse, pathlib, re, zipfile
root = pathlib.Path(__file__).resolve().parents[1]
plugin = root / 'poc/yt-buttons'
parser = argparse.ArgumentParser()
parser.add_argument('--output', type=pathlib.Path, required=True)
args = parser.parse_args()
version = re.search(r'^ \* Version: (.+)$', (plugin/'yt-buttons.php').read_text(), re.M).group(1).strip()
assert args.output.name == f'YT_Buttons_{version}.zip'
files = sorted(p for p in plugin.rglob('*') if p.is_file())
assert all(not p.is_symlink() for p in files)
assert (plugin/'LICENSE') in files
assert len(list((plugin/'languages').glob('*.mo'))) == 5
args.output.parent.mkdir(parents=True, exist_ok=True)
with zipfile.ZipFile(args.output, 'w', compression=zipfile.ZIP_DEFLATED, compresslevel=9) as z:
    for p in files:
        name = 'yt-buttons/' + p.relative_to(plugin).as_posix()
        info = zipfile.ZipInfo(name, (2026,1,1,0,0,0))
        info.compress_type = zipfile.ZIP_DEFLATED
        info.external_attr = 0o100644 << 16
        z.writestr(info, p.read_bytes(), compresslevel=9)
with zipfile.ZipFile(args.output) as z:
    assert z.testzip() is None
    assert {i.filename:z.read(i) for i in z.infolist()} == {'yt-buttons/'+p.relative_to(plugin).as_posix():p.read_bytes() for p in files}
print(f'{args.output.name}: {len(files)} verified files, {args.output.stat().st_size} bytes')
