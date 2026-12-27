#!/usr/bin/env python3
"""Build original gettext PO/MO catalogues; deterministic, stdlib-only."""
import csv, gettext, io, json, pathlib, re, struct
root = pathlib.Path(__file__).resolve().parents[1]
src = root / 'i18n/yt-buttons.tsv'
out = root / 'poc/yt-buttons/languages'
out.mkdir(parents=True, exist_ok=True)
version = re.search(r'^ \* Version: (.+)$', (root/'poc/yt-buttons/yt-buttons.php').read_text(), re.M).group(1).strip()
with src.open(encoding='utf-8', newline='') as f:
    rows = list(csv.DictReader(f, delimiter='|'))
langs = ['nl_NL', 'de_DE', 'fr_FR', 'es_ES', 'pt_PT']
assert len(rows) == len({row['English'] for row in rows})
assert all(all(row.get(k) for k in ['English'] + langs) and None not in row for row in rows)
def q(s):
    return json.dumps(s, ensure_ascii=False)
def mo(messages):
    items = sorted((k.encode(), v.encode()) for k, v in messages.items())
    n = len(items); off_orig = 28; off_trans = 28 + n*8; off_str = 28+n*16
    orig = bytearray(); trans = bytearray(); oi = []; ti = []
    orig_len = sum(len(k)+1 for k,v in items)
    for k,v in items:
        oi.extend((len(k), off_str+len(orig))); orig.extend(k+b'\0')
        ti.extend((len(v), off_str+orig_len+len(trans))); trans.extend(v+b'\0')
    return struct.pack('<7I',0x950412de,0,n,off_orig,off_trans,0,0)+struct.pack('<%dI'%(n*2),*oi)+struct.pack('<%dI'%(n*2),*ti)+orig+trans
for lang in langs:
    messages = {'':f'Project-Id-Version: YT Buttons {version}\nLanguage: {lang}\nMIME-Version: 1.0\nContent-Type: text/plain; charset=UTF-8\nContent-Transfer-Encoding: 8bit\n'}
    messages.update({row['English']:row[lang] for row in rows})
    po = '# SPDX-License-Identifier: GPL-3.0-only\n# YT Buttons translations.\n\n'+'\n\n'.join('msgid '+q(k)+'\nmsgstr '+q(v) for k,v in messages.items())+'\n'
    (out/f'yt-buttons-{lang}.po').write_text(po,encoding='utf-8')
    data=mo(messages)
    catalog = gettext.GNUTranslations(io.BytesIO(data))
    assert all(catalog.gettext(k)==v for k,v in messages.items() if k)
    (out/f'yt-buttons-{lang}.mo').write_bytes(data)
print(f'{len(rows)} messages × {len(langs)} translated catalogues verified.')
