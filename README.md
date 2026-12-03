# Cedarpost

Cedarpost's Livestock Manager is the agriculture record: a customer, a job, a price, and the person who did the work.

![Dashboard of Cedarpost](docs/screenshots/dashboard.svg)

Livestock Manager is the agriculture desk Cedarpost runs in Hanoi, Vietnam. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in VND. Tax is seeded as VAT at 10%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Cedarpost
- Admin at `/admin` with a dashboard that counts every book in VND
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `CEDA-0503`
- Three roles: owner, lead, and floor
- Sample rows that name Cedarpost and are not the rows of another app
- Chat on the public site
- Vietnam profile: VND, VAT 10%, timezone Asia/Ho_Chi_Minh, locale vi_VN, address 603 Pho Hue
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Cedarpost uses Livestock Manager to keep the day's work in Hanoi: the main record, the people who pay, the money in VND, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `CEDA-0503`

This copy is seeded for Vietnam (VND, VAT 10%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Cedarpost only.

## Books

### Livestock Manager

Table `b0503_record`.

- **Tag** (`tag_no`, string)
- **Herd** (`herd_name`, string)
- **Weight** (`weight_kg`, decimal)
- **Owner** (`owner_name`, string)
- **Channel** (`channel_name`, string)
- **Location** (`location_name`, string)

Sample rows already loaded:

- Livestock Manager record 1 · Hana Park Cedarpost · Cedarpost · 4797.00
- Livestock Manager record 2 · Kenji Kim Cedarpost · Cedarpost · 4821.00
- Livestock Manager record 3 · Mei Park Cedarpost · Cedarpost · 45.00
- Livestock Manager record 4 · Sora Kim Cedarpost · Cedarpost · 69.00

### Accounts · Livestock Manager

Table `b0503_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Credit ok** (`credit_ok`, bool)
- **Location** (`location_name`, string)
- **Approved** (`approved_flag`, bool)
- **Condition** (`condition_note`, text)

Sample rows already loaded:

- Livestock Manager party 1 · Minh Park Cedarpost · Cedarpost · 4808.00
- Livestock Manager party 2 · Aya Kim Cedarpost · Cedarpost · 4832.00
- Livestock Manager party 3 · Wei Park Cedarpost · Cedarpost · 56.00
- Livestock Manager party 4 · Haruto Kim Cedarpost · Cedarpost · 80.00

### Money · Cedarpost

Table `b0503_cash`.

- **Money record** (`money_title`, string)
- **Payer** (`payer_name`, string)
- **Tax** (`tax_amount`, decimal)
- **Currency** (`currency_code`, string)
- **Late fee** (`late_fee`, decimal)
- **Money note** (`money_note`, text)

Sample rows already loaded:

- Livestock Manager cash 1 · Linh Park Cedarpost · Cedarpost · 4819.00
- Livestock Manager cash 2 · Jiwoo Kim Cedarpost · Cedarpost · 43.00
- Livestock Manager cash 3 · An Park Cedarpost · Cedarpost · 67.00
- Livestock Manager cash 4 · Riku Kim Cedarpost · Cedarpost · 91.00

### Crew · Hanoi

Table `b0503_crew`.

- **Person** (`crew_name`, string)
- **Role title** (`role_title`, string)
- **Active** (`active_crew`, bool)
- **Review** (`review_on`, date)
- **Crew note** (`crew_note`, text)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Livestock Manager crew 1 · Hana Park Cedarpost · Cedarpost · 4830.00
- Livestock Manager crew 2 · Kenji Kim Cedarpost · Cedarpost · 54.00
- Livestock Manager crew 3 · Mei Park Cedarpost · Cedarpost · 78.00
- Livestock Manager crew 4 · Sora Kim Cedarpost · Cedarpost · 102.00

### Suppliers · Livestock Manager

Table `b0503_supply`.

- **Supplier** (`supplier_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Pack quantity** (`pack_qty`, int)
- **Last cost** (`last_cost`, decimal)
- **Ships from** (`warehouse_name`, string)
- **Supply note** (`supply_note`, text)

Sample rows already loaded:

- Livestock Manager supply 1 · Minh Park Cedarpost · Cedarpost · 41.00
- Livestock Manager supply 2 · Aya Kim Cedarpost · Cedarpost · 65.00
- Livestock Manager supply 3 · Wei Park Cedarpost · Cedarpost · 89.00
- Livestock Manager supply 4 · Haruto Kim Cedarpost · Cedarpost · 113.00

### Diary · Cedarpost

Table `b0503_diary`.

- **Entry** (`entry_title`, string)
- **Time** (`happened_at`, datetime)
- **Owner** (`owner_name`, string)
- **Severity** (`severity`, select)
- **Cost impact** (`cost_impact`, decimal)
- **Next step** (`next_step`, string)

Sample rows already loaded:

- Livestock Manager diary 1 · Linh Park Cedarpost · Cedarpost · 52.00
- Livestock Manager diary 2 · Jiwoo Kim Cedarpost · Cedarpost · 76.00
- Livestock Manager diary 3 · An Park Cedarpost · Cedarpost · 100.00
- Livestock Manager diary 4 · Riku Kim Cedarpost · Cedarpost · 124.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Cedarpost Owner | admin@example.com | password | Every book, settings, and users |
| Hana Park Cedarpost | manager@livestock-manager.test | password | Money, crew, and suppliers |
| Kenji Kim Cedarpost | staff@livestock-manager.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Livestock Manager**. The first sample already there is “Livestock Manager record 1 · Hana Park Cedarpost · Cedarpost”.
3. The lead checks **Money · Cedarpost** and marks what was paid.
4. Crew changes go on **Crew · Hanoi**. Supplier changes go on **Suppliers · Livestock Manager**.
5. The day closes with a line on **Diary · Cedarpost**.
6. Settings is where the owner changes the logo, the Vietnam tax, or the VND label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Cedarpost.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Cedarpost uses it for the desk assistant: draft a reply, summarize **Diary · Cedarpost**, or turn a agriculture note into a customer message in the language of Vietnam.

- One hub for OpenAI, Gemini, Claude, Grok, DeepSeek, Mistral, Groq, Ollama, OpenRouter, Azure OpenAI, Together, Fireworks, and Perplexity
- Studio at `/ai-hub`: playground, model choice, light and dark mode, saved keys, budgets, and templates
- Failover across providers, retries on rate limits, JSON repair, and cost tracking in USD
- Spend caps per month, per provider, and per job
- Filament sidebar link and an optional dashboard widget
- Keys can be typed in Studio and stored encrypted, or set in `.env` as `AI_HUB_PROVIDER`, `GEMINI_API_KEY`, `OPENAI_API_KEY`, `ANTHROPIC_API_KEY`, `GROK_API_KEY`, and the other provider keys

Publish and migrate after install:

```bash
php artisan vendor:publish --tag=ai-hub-config
php artisan migrate
```

### Laravel Unicode PDF

[imrandevbd/laravel-unicode-pdf](https://packagist.org/packages/imrandevbd/laravel-unicode-pdf) `dev-main`

Cedarpost uses it when a VND document has to print in the script Hanoi actually uses. An invoice prefix `CEDA-0503`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Livestock Manager stay readable in the local script. A post, a knowledge article, or a record title from **Livestock Manager** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Cedarpost in Hanoi
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this agriculture desk
- Print a Unicode PDF of a record in VND
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Vietnam and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan vendor:publish --tag=ai-hub-config
php artisan migrate
php artisan serve
```

The three packages are already named in `composer.json`:

```bash
composer require imrandevbd/laravel-ai-hub:1.7.3 imrandevbd/laravel-unicode-pdf:dev-main imrandevbd/laravel-universal-slug:dev-main
```

`storage:link` makes an uploaded logo visible. The seeded logo is `public/brand/logo.svg`. Open `/admin` as `admin@example.com` / `password`, and `/ai-hub` after a provider key is saved. This copy is on disk for later publication. It is not on GitHub yet.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

