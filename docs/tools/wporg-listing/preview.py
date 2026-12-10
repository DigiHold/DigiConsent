# Builds a local preview of the WordPress.org listing: the readme as HTML and the screenshots with their captions.
import html, re, sys, os

src, out_dir = sys.argv[1], sys.argv[2]
text = open(src, encoding='utf-8').read()
lines = text.split('\n')
title = re.match(r'^===\s*(.+?)\s*===$', lines[0]).group(1)

# Header block ends at the first empty line, the short description is the next paragraph.
i = 1
while lines[i].strip():
    i += 1
while not lines[i].strip():
    i += 1
short = lines[i]
rest = lines[i + 1:]

def inline(s):
    s = html.escape(s, quote=False).replace('&amp;amp;', '&amp;')
    s = re.sub(r'`([^`]+)`', r'<code>\1</code>', s)
    s = re.sub(r'\*\*([^*]+)\*\*', r'<strong>\1</strong>', s)
    s = re.sub(r'\[([^\]]+)\]\((https?://[^)\s]+)\)', r'<a href="\2">\1</a>', s)
    s = re.sub(r'(?<!["=>])(https?://[^\s<)]+)', r'<a href="\1">\1</a>', s)
    return s

sections, name, buf = [], None, []
for l in rest:
    m = re.match(r'^==\s*(.+?)\s*==$', l)
    if m:
        if name:
            sections.append((name, buf))
        name, buf = m.group(1), []
    elif name:
        buf.append(l)
sections.append((name, buf))

def render(body):
    out, para, items, kind = [], [], [], None
    def flush():
        nonlocal para, items, kind
        if para:
            out.append('<p>' + inline(' '.join(para)) + '</p>')
            para = []
        if items:
            out.append(f'<{kind}>' + ''.join(f'<li>{inline(x)}</li>' for x in items) + f'</{kind}>')
            items, kind = [], None
    for l in body:
        h = re.match(r'^=\s*(.+?)\s*=$', l)
        b = re.match(r'^\*\s+(.*)$', l)
        n = re.match(r'^\d+\.\s+(.*)$', l)
        if h:
            flush(); out.append('<h3>' + inline(h.group(1)) + '</h3>')
        elif b or n:
            if para:
                flush()
            want = 'ul' if b else 'ol'
            if kind and kind != want:
                flush()
            kind = want
            items.append((b or n).group(1))
        elif not l.strip():
            flush()
        else:
            if items:
                flush()
            para.append(l.strip())
    flush()
    return '\n'.join(out)

shots = dict(sections).get('Screenshots', [])
captions = [re.sub(r'^\d+\.\s+', '', l) for l in shots if re.match(r'^\d+\.', l)]
gallery = []
for idx, cap in enumerate(captions, 1):
    file = next((f for f in (f'screenshot-{idx}.jpg', f'screenshot-{idx}.png') if os.path.exists(os.path.join(out_dir, f))), None)
    gallery.append(f'<figure><a href="{file}"><img src="{file}" alt="{html.escape(cap)}"></a><figcaption>{idx}. {inline(cap)}</figcaption></figure>')

parts = []
for name, body in sections:
    if name == 'Screenshots':
        parts.append('<h2>Screenshots</h2>\n<div class="shots">' + '\n'.join(gallery) + '</div>')
    elif name == 'Changelog':
        parts.append('<h2>Changelog</h2>\n<details><summary>Unchanged, open to read it</summary>' + render(body) + '</details>')
    else:
        parts.append(f'<h2>{html.escape(name)}</h2>\n' + render(body))

css = ''':root{--ink:#1d2327;--muted:#646970;--line:#dcdcde;--bg:#fff;--soft:#f6f7f7;--link:#2271b1}
@media (prefers-color-scheme: dark){:root:not([data-theme="light"]){--ink:#f0f0f1;--muted:#a7aaad;--line:#3c434a;--bg:#1d2327;--soft:#2c3338;--link:#72aee6}}
*{box-sizing:border-box}body{margin:0;background:var(--bg);color:var(--ink);font:16px/1.6 -apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,sans-serif}
main{max-width:960px;margin:0 auto;padding:32px 16px 80px}h1{font-size:30px;line-height:1.25;margin:0 0 8px}
.short{color:var(--muted);font-size:18px;margin:0 0 8px}.note{background:var(--soft);border:1px solid var(--line);border-radius:8px;padding:12px 16px;font-size:14px;color:var(--muted);margin:16px 0 0}
h2{margin-top:48px;border-top:1px solid var(--line);padding-top:28px;font-size:24px}h3{margin-top:32px;font-size:18px}
a{color:var(--link)}code{background:var(--soft);border-radius:4px;padding:1px 5px;font-size:.9em;overflow-wrap:anywhere}p,li{overflow-wrap:anywhere}
.shots{display:grid;gap:28px}figure{margin:0}figure img{display:block;width:100%;height:auto;border:1px solid var(--line);border-radius:8px}
figcaption{color:var(--muted);font-size:14px;margin-top:8px}details{border:1px solid var(--line);border-radius:8px;padding:12px 16px}summary{cursor:pointer;color:var(--muted)}'''
page = f'''<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>DigiConsent WordPress.org preview</title>
<style>{css}</style></head>
<body><main><h1>{html.escape(title)}</h1><p class="short">{inline(short)}</p>
<p class="note">Local preview of the WordPress.org listing. Nothing is published. Click a screenshot to open it at full size (1920 x 1200).</p>
{chr(10).join(parts)}
</main></body></html>'''
open(os.path.join(out_dir, 'preview.html'), 'w', encoding='utf-8').write(page)
print('written', os.path.join(out_dir, 'preview.html'), len(page), 'bytes,', len(captions), 'captions')
