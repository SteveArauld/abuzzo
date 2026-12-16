# Product scraper

Scrapes up to **10 products per category** and **5 images per product**, writes Laravel-ready JSON, and **resumes** if interrupted.

## Setup

```bash
cd scripts/product_scraper
python3 -m pip install -r requirements.txt
```

## Run

```bash
# all sources
python3 -u scrape_products.py

# subset
python3 -u scrape_products.py --only hahn-holzspalter dpx-stromerzeuger

# custom output folder
python3 -u scrape_products.py --out ./output
```

Re-run the same command after a stop: completed products (in `state.json` / `products.json`) and existing image files are skipped.

## Sources

| id | Site | Category slug | Mode |
|----|------|---------------|------|
| `profi-holzspalter` | profi-bau-shop.de | `holzspalter` | 10 products |
| `hahn-holzspalter` | hahn-profis.de | `holzspalter` | 10 products |
| `baywa-holzhacksler` | baywa.de | `holzhacksler` | 1 product |
| `dpx-stromerzeuger` | dpx.nl/voorraad | `diesel-stromerzeuger` | up to 10 |

Edit the `SOURCES` list at the top of `scrape_products.py` to add URLs.

## Output

```
output/
  products.json   # import payload
  state.json      # resume checkpoint
  images/<category_slug>/<product-slug>/01.jpg …
```

Each product object matches the Laravel `products` / `product_images` fields (`category_slug`, `price_gross_cents`, `availability`, `sale_mode`, `images[].path`, etc.).
