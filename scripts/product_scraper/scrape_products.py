#!/usr/bin/env python3
"""
Scrape product catalogs (max 10 per category, max 5 images per product).

Resumable: re-running skips products already saved in products.json / state.json
and does not re-download existing image files.

Output (default ./output):
  products.json   – Laravel-ready product payloads
  state.json      – resume checkpoint
  images/         – downloaded images (category/slug/01.jpg …)
"""

from __future__ import annotations

import argparse
import hashlib
import json
import re
import time
from dataclasses import dataclass, field
from pathlib import Path
from typing import Any
from urllib.parse import urljoin, urlparse, urlunparse

import requests
from bs4 import BeautifulSoup

# ---------------------------------------------------------------------------
# Sources (edit here to add more category / product URLs)
# ---------------------------------------------------------------------------

SOURCES: list[dict[str, Any]] = [
    {
        "id": "profi-holzspalter",
        "site": "profi-bau-shop.de",
        "type": "category",
        "url": "https://www.profi-bau-shop.de/profi-bau-shop/shop/holzbearbeitung/holzspalter",
        "category_slug": "holzspalter",
        "adapter": "profi",
        "limit": 10,
    },
    {
        "id": "hahn-holzspalter",
        "site": "hahn-profis.de",
        "type": "category",
        "url": "https://www.hahn-profis.de/holzspalter/",
        "category_slug": "holzspalter",
        "adapter": "hahn",
        "limit": 10,
    },
    {
        "id": "baywa-holzhacksler",
        "site": "baywa.de",
        "type": "product",
        "url": (
            "https://www.baywa.de/p/ts-industrie-haecksler-ws-20-dt-bis-max-200-mm-"
            "diesel-motor-42-kw-56-ps-/p_27093611/12255542"
        ),
        "category_slug": "holzhacksler",
        "adapter": "baywa",
        "limit": 1,
    },
    {
        "id": "dpx-stromerzeuger",
        "site": "dpx.nl",
        "type": "category",
        "url": "https://www.dpx.nl/de/voorraad/",
        "category_slug": "diesel-stromerzeuger",
        "adapter": "dpx",
        "limit": 10,
        # fallback if listing is thin / JS-heavy
        "seed_urls": [
            "https://www.dpx.nl/de/voorraad/kubota-d722-mps103de-10-kva-1-ph-genset-dpx-25119/",
        ],
    },
]

USER_AGENT = (
    "Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 "
    "(KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36"
)
MAX_IMAGES = 5
REQUEST_TIMEOUT = 40
REQUEST_DELAY = 1.0  # polite pause between requests


# ---------------------------------------------------------------------------
# Helpers
# ---------------------------------------------------------------------------


def slugify(text: str) -> str:
    text = text.lower().strip()
    text = text.replace("ä", "ae").replace("ö", "oe").replace("ü", "ue").replace("ß", "ss")
    text = re.sub(r"[^a-z0-9]+", "-", text)
    return re.sub(r"-+", "-", text).strip("-")[:120] or "product"


def parse_price_to_cents(value: Any) -> int | None:
    if value is None:
        return None
    if isinstance(value, (int, float)):
        return int(round(float(value) * 100)) if float(value) < 1_000_000 else int(value)

    text = str(value)
    text = text.replace("\xa0", " ").replace("&nbsp;", " ")
    text = re.sub(r"[^\d,.\-]", "", text)
    if not text:
        return None

    # German: 1.234,56 / English: 1234.56
    if "," in text and "." in text:
        if text.rfind(",") > text.rfind("."):
            text = text.replace(".", "").replace(",", ".")
        else:
            text = text.replace(",", "")
    elif "," in text:
        text = text.replace(".", "").replace(",", ".")

    try:
        amount = float(text)
    except ValueError:
        return None
    if amount <= 0:
        return None
    return int(round(amount * 100))


def normalize_availability(raw: str | None) -> str:
    if not raw:
        return "on_request"
    low = raw.lower()
    if "outofstock" in low or "out_of_stock" in low or "nicht verfügbar" in low:
        return "out_of_stock"
    if "instock" in low or "in_stock" in low or "auf lager" in low or "sofort" in low:
        return "in_stock"
    return "on_request"


def absolute_url(base: str, href: str | None) -> str | None:
    if not href or href.startswith("data:"):
        return None
    return urljoin(base, href)


def strip_query(url: str) -> str:
    parts = urlparse(url)
    return urlunparse((parts.scheme, parts.netloc, parts.path, "", "", ""))


def unique_keep_order(items: list[str]) -> list[str]:
    seen: set[str] = set()
    out: list[str] = []
    for item in items:
        if item and item not in seen:
            seen.add(item)
            out.append(item)
    return out


def product_key(source_url: str) -> str:
    return hashlib.sha1(source_url.encode("utf-8")).hexdigest()[:16]


def load_json(path: Path, default: Any) -> Any:
    if not path.exists():
        return default
    return json.loads(path.read_text(encoding="utf-8"))


def save_json(path: Path, data: Any) -> None:
    path.parent.mkdir(parents=True, exist_ok=True)
    tmp = path.with_suffix(path.suffix + ".tmp")
    tmp.write_text(json.dumps(data, ensure_ascii=False, indent=2) + "\n", encoding="utf-8")
    tmp.replace(path)


def extract_json_ld_products(soup: BeautifulSoup) -> list[dict[str, Any]]:
    products: list[dict[str, Any]] = []
    for tag in soup.find_all("script", type="application/ld+json"):
        raw = tag.string or tag.get_text() or ""
        if not raw.strip():
            continue
        try:
            data = json.loads(raw)
        except json.JSONDecodeError:
            continue
        stack = data if isinstance(data, list) else [data]
        for node in stack:
            if not isinstance(node, dict):
                continue
            types = node.get("@type")
            type_list = types if isinstance(types, list) else [types]
            if any(t and "Product" in str(t) for t in type_list):
                products.append(node)
            if "@graph" in node and isinstance(node["@graph"], list):
                for g in node["@graph"]:
                    if isinstance(g, dict):
                        gt = g.get("@type")
                        gt_list = gt if isinstance(gt, list) else [gt]
                        if any(t and "Product" in str(t) for t in gt_list):
                            products.append(g)
    return products


def extract_meta(soup: BeautifulSoup, *keys: str) -> str | None:
    for key in keys:
        tag = soup.find("meta", property=key) or soup.find("meta", attrs={"name": key})
        if tag and tag.get("content"):
            return tag["content"].strip()
    return None


def guess_ext(url: str, content_type: str | None) -> str:
    path = urlparse(url).path.lower()
    for ext in (".jpg", ".jpeg", ".png", ".webp", ".gif"):
        if path.endswith(ext):
            return ".jpg" if ext == ".jpeg" else ext
    if content_type:
        if "png" in content_type:
            return ".png"
        if "webp" in content_type:
            return ".webp"
        if "gif" in content_type:
            return ".gif"
    return ".jpg"


# ---------------------------------------------------------------------------
# HTTP + state
# ---------------------------------------------------------------------------


@dataclass
class Scraper:
    out_dir: Path
    session: requests.Session = field(default_factory=requests.Session)
    products: list[dict[str, Any]] = field(default_factory=list)
    done_keys: set[str] = field(default_factory=set)
    by_key: dict[str, dict[str, Any]] = field(default_factory=dict)

    def __post_init__(self) -> None:
        self.session.headers.update(
            {
                "User-Agent": USER_AGENT,
                "Accept": "text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8",
                "Accept-Language": "de-DE,de;q=0.9,en;q=0.8,fr;q=0.7",
            }
        )
        self.products_path = self.out_dir / "products.json"
        self.state_path = self.out_dir / "state.json"
        self.images_root = self.out_dir / "images"

        existing = load_json(self.products_path, [])
        if isinstance(existing, list):
            self.products = existing
            for p in self.products:
                key = p.get("_key") or product_key(p.get("source_url", ""))
                self.by_key[key] = p
                self.done_keys.add(key)

        state = load_json(self.state_path, {"completed": []})
        for key in state.get("completed", []):
            self.done_keys.add(key)

    def get(self, url: str) -> requests.Response:
        time.sleep(REQUEST_DELAY)
        resp = self.session.get(url, timeout=REQUEST_TIMEOUT)
        resp.raise_for_status()
        # Prefer declared charset; fall back to UTF-8 for German/Dutch pages.
        if not resp.encoding or resp.encoding.lower() in {"iso-8859-1", "latin-1"}:
            resp.encoding = resp.apparent_encoding or "utf-8"
        return resp

    def soup(self, url: str) -> BeautifulSoup:
        resp = self.get(url)
        return BeautifulSoup(resp.text, "html.parser")

    def persist(self) -> None:
        save_json(self.products_path, self.products)
        save_json(self.state_path, {"completed": sorted(self.done_keys)})

    def upsert_product(self, product: dict[str, Any]) -> None:
        key = product["_key"]
        if key in self.by_key:
            # replace existing entry
            for i, p in enumerate(self.products):
                if (p.get("_key") or product_key(p.get("source_url", ""))) == key:
                    self.products[i] = product
                    break
        else:
            self.products.append(product)
        self.by_key[key] = product
        self.done_keys.add(key)
        self.persist()

    def download_images(
        self,
        image_urls: list[str],
        category_slug: str,
        slug: str,
        referer: str,
    ) -> list[dict[str, Any]]:
        dest_dir = self.images_root / category_slug / slug
        dest_dir.mkdir(parents=True, exist_ok=True)
        saved: list[dict[str, Any]] = []

        for idx, url in enumerate(unique_keep_order(image_urls)[:MAX_IMAGES], start=1):
            # Prefer existing local files (resume)
            existing = None
            for ext in (".jpg", ".jpeg", ".png", ".webp"):
                candidate = dest_dir / f"{idx:02d}{ext}"
                if candidate.exists() and candidate.stat().st_size > 0:
                    existing = candidate
                    break
            if existing:
                rel = str(existing.relative_to(self.out_dir)).replace("\\", "/")
                saved.append(
                    {
                        "path": rel,
                        "alt": slug,
                        "sort_order": idx - 1,
                        "source_url": url,
                    }
                )
                continue

            try:
                time.sleep(0.3)
                resp = self.session.get(
                    url,
                    timeout=REQUEST_TIMEOUT,
                    headers={"Referer": referer, "User-Agent": USER_AGENT},
                )
                resp.raise_for_status()
                if len(resp.content) < 4_000:
                    print(f"    skip tiny image ({len(resp.content)} B): {url[:80]}")
                    continue
                ext = guess_ext(url, resp.headers.get("Content-Type"))
                path = dest_dir / f"{idx:02d}{ext}"
                path.write_bytes(resp.content)
                rel = str(path.relative_to(self.out_dir)).replace("\\", "/")
                saved.append(
                    {
                        "path": rel,
                        "alt": slug,
                        "sort_order": idx - 1,
                        "source_url": url,
                    }
                )
                print(f"    image {idx}: {rel}")
            except Exception as exc:  # noqa: BLE001
                print(f"    ! image failed ({url[:80]}…): {exc}")

        return saved

    def build_product(
        self,
        *,
        source: dict[str, Any],
        source_url: str,
        name: str,
        description: str | None = None,
        brand: str | None = None,
        sku: str | None = None,
        price_gross_cents: int | None = None,
        price_net_cents: int | None = None,
        currency: str = "EUR",
        tax_rate: float | None = 19.0,
        availability: str = "on_request",
        weight: str | None = None,
        technical_notes: str | None = None,
        seo_description: str | None = None,
        image_urls: list[str] | None = None,
        extra: dict[str, Any] | None = None,
    ) -> dict[str, Any]:
        key = product_key(source_url)
        slug = slugify(name)
        image_urls = image_urls or []

        images = self.download_images(
            image_urls,
            source["category_slug"],
            slug,
            referer=source_url,
        )

        sale_mode = "buy" if price_gross_cents else "quote"
        product = {
            "_key": key,
            "category_slug": source["category_slug"],
            "name": name.strip(),
            "slug": slug,
            "sku": sku,
            "brand": brand,
            "price_gross_cents": price_gross_cents,
            "price_net_cents": price_net_cents,
            "tax_rate": tax_rate,
            "currency": currency or "EUR",
            "description": description,
            "technical_notes": technical_notes,
            "power": None,
            "dimensions": None,
            "weight": weight,
            "work_capacity": None,
            "motorization": None,
            "power_supply": None,
            "availability": availability,
            "sale_mode": sale_mode,
            "warranty": None,
            "delivery_note": None,
            "documentation_path": None,
            "seo_title": name.strip()[:120],
            "seo_description": (seo_description or description or "")[:300] or None,
            "is_published": False,
            "source_url": source_url,
            "source_site": source["site"],
            "source_id": source["id"],
            "images": images,
        }
        if extra:
            product["extra"] = extra
        return product


# ---------------------------------------------------------------------------
# Site adapters
# ---------------------------------------------------------------------------


def profi_upgrade_image(url: str) -> str:
    """Turn VirtueMart resized thumbs into full-size product images when possible."""
    url = url.replace("/resized/", "/")
    url = re.sub(r"_\d+x\d+(?=\.(?:jpg|jpeg|png|webp))", "", url, flags=re.I)
    return url


def list_profi_products(scraper: Scraper, source: dict[str, Any]) -> list[dict[str, Any]]:
    soup = scraper.soup(source["url"])
    base = "https://www.profi-bau-shop.de"
    items: list[dict[str, Any]] = []

    for card in soup.select(".product-container"):
        link = None
        for a in card.select("a[href]"):
            href = a["href"]
            if "-detail" in href or "/holzspalter/" in href:
                # skip category accessory hubs
                if href.rstrip("/").endswith("zubehoer-holzspalter"):
                    continue
                link = absolute_url(base, href.split("?")[0])
                if link and "/shop/" in link:
                    break
        if not link:
            continue

        name_el = card.select_one(".product-name, .product-title, h2, h3")
        name = (name_el.get_text(" ", strip=True) if name_el else "") or ""
        if not name:
            # fall back: first meaningful text chunk
            text = card.get_text(" ", strip=True)
            name = re.split(r"\s{2,}|\d[\d\.\s]*,\d{2}", text)[0].strip()[:160]
        if not name or name.lower().startswith("zubehör"):
            continue

        prices = re.findall(r"([\d\.]+,\d{2})\s*€", card.get_text(" ", strip=True))
        # Prefer discounted net-looking last prices; keep as gross estimate (site shows netto)
        price_net = parse_price_to_cents(prices[-1]) if prices else None
        price_gross = int(round(price_net * 1.19)) if price_net else None

        imgs: list[str] = []
        for img in card.select("img"):
            src = img.get("data-src") or img.get("src")
            abs_u = absolute_url(base, src)
            if abs_u and "virtuemart/product" in abs_u:
                imgs.append(profi_upgrade_image(abs_u))

        items.append(
            {
                "url": link,
                "name": name,
                "price_gross_cents": price_gross,
                "price_net_cents": price_net,
                "image_urls": unique_keep_order(imgs),
            }
        )

    # unique by URL
    seen: set[str] = set()
    unique: list[dict[str, Any]] = []
    for item in items:
        if item["url"] in seen:
            continue
        seen.add(item["url"])
        unique.append(item)
    return unique[: int(source.get("limit", 10))]


def scrape_profi_product(
    scraper: Scraper,
    source: dict[str, Any],
    item: dict[str, Any],
) -> dict[str, Any]:
    url = item["url"]
    name = item["name"]
    description = None
    brand = None
    image_urls = list(item.get("image_urls") or [])
    price_gross = item.get("price_gross_cents")
    price_net = item.get("price_net_cents")
    availability = "on_request"

    try:
        soup = scraper.soup(url)
        meta_title = extract_meta(soup, "title", "og:title")
        meta_desc = extract_meta(soup, "description", "og:description")
        if meta_title and len(meta_title) > 3:
            name = meta_title
        description = meta_desc

        for img in soup.select("img[data-src], img[src], a[href]"):
            cand = img.get("data-src") or img.get("src") or img.get("href")
            abs_u = absolute_url("https://www.profi-bau-shop.de", cand)
            if abs_u and "virtuemart/product" in abs_u and not abs_u.startswith("data:"):
                image_urls.append(profi_upgrade_image(abs_u))

        text = soup.get_text(" ", strip=True).lower()
        if "auf lager" in text or "sofort" in text:
            availability = "in_stock"
        elif "vorbestell" in text:
            availability = "on_request"

        for candidate in ("LUMAG", "Wematik", "ENDRESS", "STORCH", "Scheppach"):
            if candidate.lower() in name.lower():
                brand = candidate
                break
    except Exception as exc:  # noqa: BLE001
        print(f"    ! detail page limited ({exc})")

    return scraper.build_product(
        source=source,
        source_url=url,
        name=name,
        description=description,
        brand=brand,
        price_gross_cents=price_gross,
        price_net_cents=price_net,
        tax_rate=19.0,
        availability=availability,
        seo_description=description,
        image_urls=image_urls,
    )


def list_hahn_products(scraper: Scraper, source: dict[str, Any]) -> list[dict[str, Any]]:
    soup = scraper.soup(source["url"])
    base = "https://www.hahn-profis.de"
    items: list[dict[str, Any]] = []
    seen: set[str] = set()

    for card in soup.select(".product"):
        a = card.select_one("a[href]")
        if not a:
            continue
        href = absolute_url(base, a["href"].split("?")[0])
        if not href or href.rstrip("/") == "https://www.hahn-profis.de/holzspalter":
            continue
        # product pages are /slug/ not category filters
        path = urlparse(href).path.strip("/")
        if not path or "/" in path:
            # allow nested but skip category-like
            if path.count("/") > 0 and not path.startswith("marke"):
                pass
        if path in {"holzspalter", "holzspalter-und-holzschredder"} or path.startswith("marke/"):
            continue
        if href in seen:
            continue
        seen.add(href)

        name_el = card.select_one(".name, .product-name, h2, h3, a")
        name = name_el.get_text(" ", strip=True) if name_el else a.get_text(" ", strip=True)
        name = re.sub(r"\s+", " ", name)
        # trim price noise from card title
        name = re.split(r"\s(?:Auf Lager|Zurzeit|–\d+\s*%|\d[\d\s]*,\d{2})", name)[0].strip()
        if len(name) < 4:
            continue
        items.append({"url": href, "name": name})

    return items[: int(source.get("limit", 10))]


def scrape_hahn_product(
    scraper: Scraper,
    source: dict[str, Any],
    item: dict[str, Any],
) -> dict[str, Any]:
    url = item["url"]
    soup = scraper.soup(url)
    html = str(soup)

    name = item.get("name") or ""
    h1 = soup.find("h1")
    if h1:
        name = h1.get_text(" ", strip=True)

    brand = None
    sku = None
    price_gross = None
    weight = None
    description = extract_meta(soup, "og:description", "description")
    availability = normalize_availability(extract_meta(soup, "product:availability") or "")

    # Shoptet dataLayer
    m = re.search(r'"product"\s*:\s*\{(.*?)\}\s*,\s*"stocks"', html, re.S)
    if m:
        block = "{" + m.group(1) + "}"
        # tolerate trailing issues by extracting fields with regex
        name_m = re.search(r'"name"\s*:\s*"((?:\\.|[^"\\])*)"', block)
        if name_m:
            name = json.loads(f'"{name_m.group(1)}"')
        manuf = re.search(r'"manufacturer"\s*:\s*"((?:\\.|[^"\\])*)"', block)
        if manuf:
            brand = json.loads(f'"{manuf.group(1)}"')
        code = re.search(r'"code"\s*:\s*"((?:\\.|[^"\\])*)"', block)
        if code:
            sku = json.loads(f'"{code.group(1)}"')
        price_m = re.search(r'"priceWithVat"\s*:\s*([0-9.]+)', block)
        if price_m:
            price_gross = parse_price_to_cents(price_m.group(1))
        weight_m = re.search(r'"weight"\s*:\s*([0-9.]+)', block)
        if weight_m:
            weight = f"{weight_m.group(1)} kg"

    meta_price = extract_meta(soup, "product:price:amount")
    if price_gross is None and meta_price:
        price_gross = parse_price_to_cents(meta_price)

    text_low = soup.get_text(" ", strip=True).lower()
    if "auf lager" in text_low:
        availability = "in_stock"
    elif "nicht verfügbar" in text_low or "auf anfrage" in text_low:
        availability = "on_request"

    image_urls: list[str] = []
    og = extract_meta(soup, "og:image")
    if og:
        image_urls.append(og.split("?")[0] if "myshoptet.com" in og else og)

    for tag in soup.select("a[href*='/user/shop/'], img[src*='/user/shop/'], img[data-src*='/user/shop/']"):
        cand = tag.get("href") or tag.get("src") or tag.get("data-src")
        if not cand:
            continue
        # prefer big/
        if "/user/shop/" in cand:
            # strip resize query for cleaner file
            clean = cand.replace("&amp;", "&")
            image_urls.append(clean)

    # Prefer large variants
    normalized: list[str] = []
    for u in image_urls:
        if "cdn.myshoptet.com" in u and "/user/shop/" in u:
            # force big path if related
            u2 = re.sub(r"/user/shop/(?:thumb|related)/", "/user/shop/big/", u)
            normalized.append(u2)
        else:
            normalized.append(u)

    # description from detail blocks
    for sel in (
        ".basic-description",
        "#description",
        ".p-short-description",
        ".p-detail-inner__short-description",
        ".description",
    ):
        el = soup.select_one(sel)
        if el:
            txt = el.get_text("\n", strip=True)
            if len(txt) > 40:
                description = txt
                break

    return scraper.build_product(
        source=source,
        source_url=url,
        name=name,
        description=description,
        brand=brand,
        sku=sku,
        price_gross_cents=price_gross,
        availability=availability,
        weight=weight,
        seo_description=extract_meta(soup, "description"),
        image_urls=normalized,
    )


def scrape_baywa_product(scraper: Scraper, source: dict[str, Any], url: str) -> dict[str, Any]:
    soup = scraper.soup(url)
    html = str(soup)
    products = extract_json_ld_products(soup)
    node = products[0] if products else {}

    name = node.get("name") or (soup.find("h1").get_text(strip=True) if soup.find("h1") else "BayWa product")
    sku = node.get("sku")
    brand = None
    if isinstance(node.get("brand"), dict):
        brand = node["brand"].get("name")
    elif isinstance(node.get("brand"), str):
        brand = node["brand"]

    offers = node.get("offers") or {}
    if isinstance(offers, list) and offers:
        offers = offers[0]
    price_gross = parse_price_to_cents(offers.get("price")) if isinstance(offers, dict) else None
    availability = normalize_availability(str(offers.get("availability", "")) if isinstance(offers, dict) else "")

    description = extract_meta(soup, "og:description", "description")
    for sel in (
        "[data-testid*='description']",
        ".product-description",
        "#description",
        ".pdp-description",
    ):
        el = soup.select_one(sel)
        if el:
            txt = el.get_text("\n", strip=True)
            if len(txt) > 60:
                description = txt
                break

    # Cloudinary article images (A########.jpg)
    codes = unique_keep_order(re.findall(r"(A\d+\.jpg)", html, flags=re.I))
    image_urls = [
        f"https://res.cloudinary.com/baywa-ag-p/image/upload/f_auto/q_auto:good/c_limit,w_1440,h_2200/{code}"
        for code in codes
    ]
    if not image_urls and node.get("image"):
        img = node["image"]
        image_urls = img if isinstance(img, list) else [img]

    return scraper.build_product(
        source=source,
        source_url=strip_query(url),
        name=name,
        description=description,
        brand=brand,
        sku=str(sku) if sku else None,
        price_gross_cents=price_gross,
        availability=availability,
        image_urls=image_urls,
    )


def list_dpx_products(scraper: Scraper, source: dict[str, Any]) -> list[dict[str, Any]]:
    base = "https://www.dpx.nl"
    urls: list[str] = []

    for seed in source.get("seed_urls") or []:
        urls.append(strip_query(seed))

    try:
        soup = scraper.soup(source["url"])
        for a in soup.find_all("a", href=True):
            href = absolute_url(base, a["href"].split("?")[0])
            if not href:
                continue
            if re.search(r"/voorraad/.+-dpx-\d+/?$", href):
                # prefer German locale when available
                if "/de/" not in href and "/voorraad/" in href:
                    href = href.replace("https://www.dpx.nl/voorraad/", "https://www.dpx.nl/de/voorraad/")
                    href = href.replace("https://www.dpx.nl/en/voorraad/", "https://www.dpx.nl/de/voorraad/")
                urls.append(strip_query(href))
    except Exception as exc:  # noqa: BLE001
        print(f"  ! dpx listing issue: {exc}")

    unique = unique_keep_order(urls)[: int(source.get("limit", 10))]
    return [{"url": u} for u in unique]


def scrape_dpx_product(
    scraper: Scraper,
    source: dict[str, Any],
    item: dict[str, Any],
) -> dict[str, Any]:
    url = item["url"]
    soup = scraper.soup(url)
    products = extract_json_ld_products(soup)
    node = products[0] if products else {}

    name = node.get("name") or (soup.find("h1").get_text(strip=True) if soup.find("h1") else "DPX product")
    sku = node.get("sku")
    brand = None
    if isinstance(node.get("brand"), dict):
        brand = node["brand"].get("name")

    offers = node.get("offers") or {}
    if isinstance(offers, list) and offers:
        offers = offers[0]
    price_gross = parse_price_to_cents(offers.get("price")) if isinstance(offers, dict) else None
    availability = normalize_availability(str(offers.get("availability", "")) if isinstance(offers, dict) else "")

    description = node.get("description") or extract_meta(soup, "og:description", "description")
    # longer description from page body if present
    for sel in (".entry-content", ".product-content", "article", ".woocommerce-product-details__short-description"):
        el = soup.select_one(sel)
        if el:
            txt = el.get_text("\n", strip=True)
            if len(txt) > len(description or ""):
                description = txt
                break

    technical_notes = None
    extras = node.get("additionalProperty")
    if isinstance(extras, list):
        parts = []
        for prop in extras:
            if isinstance(prop, dict) and prop.get("name"):
                parts.append(f"{prop.get('name')}: {prop.get('value')}")
        if parts:
            technical_notes = "; ".join(parts)

    image_urls: list[str] = []
    img = node.get("image")
    if isinstance(img, list):
        image_urls.extend(img)
    elif isinstance(img, str):
        image_urls.append(img)

    for tag in soup.select("img[src*='wp-content/uploads'], a[href*='wp-content/uploads']"):
        cand = tag.get("src") or tag.get("href")
        abs_u = absolute_url("https://www.dpx.nl", cand)
        if abs_u and "wp-content/uploads" in abs_u and "logo" not in abs_u.lower():
            image_urls.append(abs_u)

    return scraper.build_product(
        source=source,
        source_url=url,
        name=name,
        description=description,
        brand=brand,
        sku=str(sku) if sku else None,
        price_gross_cents=price_gross,
        availability=availability,
        technical_notes=technical_notes,
        image_urls=image_urls,
    )


# ---------------------------------------------------------------------------
# Orchestration
# ---------------------------------------------------------------------------


def process_source(scraper: Scraper, source: dict[str, Any]) -> None:
    print(f"\n== {source['id']} ({source['adapter']}) ==")
    adapter = source["adapter"]
    limit = int(source.get("limit", 10))

    if source["type"] == "product":
        items = [{"url": source["url"]}]
    elif adapter == "profi":
        items = list_profi_products(scraper, source)
    elif adapter == "hahn":
        items = list_hahn_products(scraper, source)
    elif adapter == "dpx":
        items = list_dpx_products(scraper, source)
    else:
        raise ValueError(f"Unknown adapter: {adapter}")

    print(f"  found {len(items)} product URL(s) (limit {limit})")

    for i, item in enumerate(items[:limit], start=1):
        url = item["url"]
        key = product_key(strip_query(url))
        if key in scraper.done_keys and key in scraper.by_key:
            print(f"  [{i}/{limit}] skip (already done): {url}")
            continue

        print(f"  [{i}/{limit}] scrape: {url}")
        try:
            if adapter == "profi":
                product = scrape_profi_product(scraper, source, item)
            elif adapter == "hahn":
                product = scrape_hahn_product(scraper, source, item)
            elif adapter == "baywa":
                product = scrape_baywa_product(scraper, source, url)
            elif adapter == "dpx":
                product = scrape_dpx_product(scraper, source, item)
            else:
                raise ValueError(adapter)

            scraper.upsert_product(product)
            print(
                f"    ✓ {product['name'][:70]} | "
                f"{product.get('price_gross_cents')} cents | "
                f"{len(product.get('images') or [])} images"
            )
        except Exception as exc:  # noqa: BLE001
            print(f"    ✗ failed: {exc}")
            # do not mark as done → will retry next run


def main() -> None:
    # Line-buffered logs when piped / backgrounded
    try:
        import sys

        sys.stdout.reconfigure(line_buffering=True)  # type: ignore[attr-defined]
    except Exception:  # noqa: BLE001
        pass

    parser = argparse.ArgumentParser(description="Resumable product scraper for Laravel import")
    parser.add_argument(
        "--out",
        default=str(Path(__file__).resolve().parent / "output"),
        help="Output directory (products.json, state.json, images/)",
    )
    parser.add_argument(
        "--only",
        nargs="*",
        help="Optional source ids to run (e.g. hahn-holzspalter dpx-stromerzeuger)",
    )
    args = parser.parse_args()

    out_dir = Path(args.out).resolve()
    out_dir.mkdir(parents=True, exist_ok=True)

    scraper = Scraper(out_dir=out_dir)
    print(f"Output: {out_dir}")
    print(f"Already completed: {len(scraper.done_keys)} product(s)")

    sources = SOURCES
    if args.only:
        wanted = set(args.only)
        sources = [s for s in SOURCES if s["id"] in wanted]
        missing = wanted - {s["id"] for s in sources}
        if missing:
            raise SystemExit(f"Unknown source id(s): {', '.join(sorted(missing))}")

    for source in sources:
        process_source(scraper, source)

    print(f"\nDone. {len(scraper.products)} product(s) in {scraper.products_path}")


if __name__ == "__main__":
    main()
