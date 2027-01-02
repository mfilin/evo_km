"""donor.zip -> content.json (страницы, новости, статьи) и products.csv.
Запуск: python extract.py donor.zip   (нужен beautifulsoup4)"""
import csv, io, json, re, sys, zipfile
from urllib.parse import urljoin, urlsplit
from bs4 import BeautifulSoup, Comment

z = zipfile.ZipFile(sys.argv[1] if len(sys.argv) > 1 else "donor.zip")
rows = list(csv.DictReader(io.StringIO(z.read("pages.csv").decode("utf-8-sig")), delimiter=";"))
MONTHS = "января февраля марта апреля мая июня июля августа сентября октября ноября декабря".split()

def local(base, url):
    """Внутренние ссылки донора -> корневые, без .htm"""
    full = urlsplit(urljoin(base, url.strip()))
    if full.netloc not in (urlsplit(base).netloc, "km-ini.ru", "www.km-ini.ru"):
        return url.strip()
    path = re.sub(r"\.htm$", "", full.path)
    path = "/" if path == "/index" else path
    return path + ("#" + full.fragment if full.fragment else "")

def clean(node, base):
    for c in node.find_all(string=lambda s: isinstance(s, Comment)): c.extract()
    for t in node(["script", "style", "noscript"]): t.decompose()
    for t in node.find_all(True):
        align = re.search(r"text-align:\s*(center|right|justify)", t.get("style", ""))
        for a in list(t.attrs):
            if a in ("style", "class", "id") or a.startswith("on"): del t[a]
        if align: t["style"] = "text-align: " + align.group(1)
        for a in ("href", "src"):
            if t.get(a) and not t[a].startswith(("mailto:", "tel:", "#", "javascript:", "data:")):
                t[a] = local(base, t[a])
    return node.decode_contents().strip()

def text(node): return node.get_text(" ", strip=True) if node else ""

items, products, skipped, seen = [], [], [], set()
for row in rows:
    if not row["file"]: continue
    url = row["url"]; path = urlsplit(url).path
    if urlsplit(url).query or path in ("/", "/index.htm"): continue
    soup = BeautifulSoup(z.read("html/" + row["file"]).decode("utf-8-sig", "replace"), "html.parser")
    box = soup.select_one("section.content-section")
    if not box: skipped.append(url); continue
    clean_path = re.sub(r"\.htm$", "", path).strip("/")
    crumbs = [text(li) for li in soup.select("ul.breadcrumb li")]
    title = crumbs[-1] if crumbs else row["title"].split(" | ")[0]

    if clean_path.startswith("catalog/show/"):
        img = box.select_one(".image img"); descr = box.select_one("p.descr"); label = descr and descr.find("strong")
        if label: label.decompose()
        products.append({"code": clean_path.split("/")[-1], "name": text(box.select_one("p.title")),
            "category": text(box.select_one("p.subcat")),
            "price": re.sub(r"[^\d,.]", "", text(box.select_one("p.price")).replace("руб.", "")),
            "image": local(url, img["src"]) if img else "",
            # у html.parser вложенные <p> остаются внутри p.descr вместе с ценой и кнопкой
            "description": " ".join(s.strip() for s in descr.find_all(string=True)
                if s.strip() and not s.find_parent(class_=["price", "btnbuy"])) if descr else ""})
        continue
    if re.match(r"(catalog|albums|articles|posts)(/|$)|\w*price(-\d+)?$|(news|scs)-\d+$|news$", clean_path):
        skipped.append(url); continue   # списки и каталоги: их строит CMS

    kind, node, date = "page", box, ""
    if clean_path.startswith(("news/", "post/")):
        kind = clean_path.split("/")[0]
        wrap = box.select_one("div.post, div.posts")
        node = None
        if wrap:
            if kind == "news":
                rows_ = wrap.find_all("div", class_="row", recursive=False)
                node = rows_[1] if len(rows_) > 1 else wrap
            else:
                meta = wrap.select_one(".posts-list-block-meta")
                node = meta.parent if meta else None   # без комментариев посетителей
                if node:
                    m = re.search(r"(\d{1,2}) (\w+) (\d{4})", text(meta))
                    if m and m[2] in MONTHS: date = f"{m[3]}-{MONTHS.index(m[2])+1:02d}-{int(m[1]):02d}"
                    for x in node.select(".posts-list-block-meta, h4, .clearfix, .posts-list-block-tags"): x.decompose()
        if node is None: skipped.append(url); continue
    else:
        for x in box.find_all("h3", recursive=False)[:1]: x.decompose()
    for x in node.select("[id^=comment], .comments, form"): x.decompose()
    html = clean(node, url)
    if clean_path in seen: continue
    seen.add(clean_path)
    desc = soup.find("meta", attrs={"name": "description"})
    items.append({"path": clean_path, "kind": kind, "title": title, "date": date,
        "longtitle": row["title"].split(" | ")[0], "description": desc.get("content", "") if desc else "",
        "content": html, "warn_modx_tags": bool(re.search(r"\[\[|\[\*|\[\+|\{\{|\[!", html))})

json.dump(items, open("content.json", "w", encoding="utf-8"), ensure_ascii=False, indent=1)
with open("products.csv", "w", newline="", encoding="utf-8-sig") as f:
    w = csv.DictWriter(f, ["code", "name", "category", "price", "image", "description"], delimiter=";")
    w.writeheader(); w.writerows(products)
from collections import Counter
print("ресурсы:", dict(Counter(i["kind"] for i in items)), "| товары:", len(products), "| пропущено:", len(skipped))
print("пустые:", [i["path"] for i in items if len(BeautifulSoup(i["content"], "html.parser").get_text(strip=True)) < 40 and "<img" not in i["content"]])
print("с тегами MODX:", [i["path"] for i in items if i["warn_modx_tags"]])
