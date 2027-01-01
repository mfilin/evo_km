"""Снимок публичных страниц донора: HTML + pages.csv -> donor.zip.
Только GET, без внешних библиотек. Запуск: python crawl_donor.py [URL]"""
import csv, re, sys, time, shutil
from html.parser import HTMLParser
from pathlib import Path
from urllib.parse import urljoin, urlsplit, urlunsplit, parse_qsl, urlencode, quote
from urllib.request import Request, urlopen

START = sys.argv[1] if len(sys.argv) > 1 else "https://demo2.km-ini.ru/"
HOST = urlsplit(START).netloc
LIMIT = 500
PAGING = {"Post_page", "News_page", "Good_page", "ImageToGallery_page"}
SKIP = re.compile(r"/(login|logout|registration|recovery|order|admin|post/write)\b|delete|basket|cart", re.I)
FILES = re.compile(r"\.(jpe?g|png|gif|svg|webp|ico|css|js|pdf|docx?|xlsx?|zip|rar|exe)$", re.I)

class Page(HTMLParser):
    def __init__(self):
        super().__init__()
        self.links, self.assets, self.title, self._t = [], set(), "", False
    def handle_starttag(self, tag, attrs):
        a = dict(attrs)
        if tag == "title": self._t = True
        if tag == "a" and a.get("href"): self.links.append(a["href"])
        if tag in ("img", "script") and a.get("src"): self.assets.add(a["src"])
        if tag == "link" and a.get("href"): self.assets.add(a["href"])
    def handle_endtag(self, tag):
        if tag == "title": self._t = False
    def handle_data(self, data):
        if self._t: self.title += data.strip()

def normalize(url):
    p = urlsplit(url)
    query = urlencode([(k, v) for k, v in parse_qsl(p.query) if k in PAGING])
    return urlunsplit((p.scheme, p.netloc, p.path or "/", query, ""))

out = Path("donor"); (out / "html").mkdir(parents=True, exist_ok=True)
queue, seen, rows, assets = [normalize(START)], {normalize(START)}, [], set()
i = 0
while i < len(queue) and i < LIMIT:
    url = queue[i]; i += 1
    try:
        req = Request(quote(url, safe=":/?&=%#+,;@"), headers={"User-Agent": "km-migration"})
        with urlopen(req, timeout=20) as r:
            status, final = r.status, r.geturl()
            if "text/html" not in r.headers.get("Content-Type", ""): continue
            body = r.read()
            charset = r.headers.get_content_charset() or "utf-8"
    except Exception as e:
        rows.append([url, getattr(e, "code", "ERR"), "", "", str(e)]); continue
    if urlsplit(final).netloc != HOST:
        rows.append([url, status, "", "", "redirect: " + final]); continue
    page = Page(); page.feed(body.decode(charset, "replace"))
    name = f"{i:04d}.html"; (out / "html" / name).write_bytes(body)
    rows.append([url, status, page.title, name, "" if final == url else "redirect: " + final])
    assets |= {urljoin(final, a) for a in page.assets}
    for href in page.links:
        u = normalize(urljoin(final, href))
        if urlsplit(u).netloc != HOST or SKIP.search(urlsplit(u).path): continue
        if FILES.search(urlsplit(u).path): assets.add(u); continue
        if u not in seen: seen.add(u); queue.append(u)
    print(i, status, url); time.sleep(0.3)

with open(out / "pages.csv", "w", newline="", encoding="utf-8-sig") as f:
    w = csv.writer(f, delimiter=";"); w.writerow(["url", "status", "title", "file", "note"]); w.writerows(rows)
(out / "assets.txt").write_text("\n".join(sorted(assets)), encoding="utf-8")
shutil.make_archive("donor", "zip", out)
print(f"Готово: {len(rows)} адресов, в очереди осталось {len(queue) - i}. Архив donor.zip")
