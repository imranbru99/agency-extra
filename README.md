# Riverpoint

Riverpoint's Agency Extra is the local business record: a customer, a job, a price, and the person who did the work.

![Dashboard of Riverpoint](docs/screenshots/dashboard.svg)

Agency Extra is the local business desk Riverpoint runs in Shanghai, China. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in CNY. Tax is seeded as VAT at 13%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Riverpoint
- Admin at `/admin` with a dashboard that counts every book in CNY
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `RIVE-0911`
- Three roles: owner, lead, and floor
- Sample rows that name Riverpoint and are not the rows of another app
- Chat on the public site
- China profile: CNY, VAT 13%, timezone Asia/Shanghai, locale zh_CN, address 1011 Nanjing Road
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Riverpoint uses Agency Extra to keep the day's work in Shanghai: the main record, the people who pay, the money in CNY, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `RIVE-0911`

This copy is seeded for China (CNY, VAT 13%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Riverpoint only.

## Books

### Agency Extra

Table `b0911_record`.

- **Job title** (`job_title`, string)
- **Booked for** (`booked_for`, datetime)
- **Charge** (`charge_amt`, decimal)
- **Priority** (`priority_band`, select)
- **Window end** (`window_end`, datetime)
- **Tax** (`tax_amount`, decimal)

Sample rows already loaded:

- Agency Extra record 1 · Hana Sato Riverpoint · Riverpoint · 2949.00
- Agency Extra record 2 · Kenji Suzuki Riverpoint · Riverpoint · 2973.00
- Agency Extra record 3 · Mei Sato Riverpoint · Riverpoint · 2997.00
- Agency Extra record 4 · Sora Suzuki Riverpoint · Riverpoint · 3021.00

### Accounts · Agency Extra

Table `b0911_party`.

- **Account** (`account_name`, string)
- **Phone** (`phone_no`, string)
- **City** (`city_name`, string)
- **Credit ok** (`credit_ok`, bool)
- **Window start** (`window_start`, datetime)
- **Balance** (`balance_due`, decimal)

Sample rows already loaded:

- Agency Extra party 1 · Minh Sato Riverpoint · Riverpoint · 2960.00
- Agency Extra party 2 · Aya Suzuki Riverpoint · Riverpoint · 2984.00
- Agency Extra party 3 · Wei Sato Riverpoint · Riverpoint · 3008.00
- Agency Extra party 4 · Haruto Suzuki Riverpoint · Riverpoint · 3032.00

### Money · Riverpoint

Table `b0911_cash`.

- **Reference** (`reference_code`, string)
- **Currency** (`currency_code`, string)
- **Late fee** (`late_fee`, decimal)
- **Money note** (`money_note`, text)
- **Tax** (`tax_amount`, decimal)
- **Method** (`method_name`, select)

Sample rows already loaded:

- Agency Extra cash 1 · Linh Sato Riverpoint · Riverpoint · 2971.00
- Agency Extra cash 2 · Jiwoo Suzuki Riverpoint · Riverpoint · 2995.00
- Agency Extra cash 3 · An Sato Riverpoint · Riverpoint · 3019.00
- Agency Extra cash 4 · Riku Suzuki Riverpoint · Riverpoint · 3043.00

### Crew · Shanghai

Table `b0911_crew`.

- **Badge** (`badge_code`, string)
- **Language** (`language_name`, string)
- **Hours this week** (`hours_week`, int)
- **Active** (`active_crew`, bool)
- **Review** (`review_on`, date)
- **Overtime ok** (`overtime_ok`, bool)

Sample rows already loaded:

- Agency Extra crew 1 · Hana Sato Riverpoint · Riverpoint · 2982.00
- Agency Extra crew 2 · Kenji Suzuki Riverpoint · Riverpoint · 3006.00
- Agency Extra crew 3 · Mei Sato Riverpoint · Riverpoint · 3030.00
- Agency Extra crew 4 · Sora Suzuki Riverpoint · Riverpoint · 3054.00

### Suppliers · Agency Extra

Table `b0911_supply`.

- **Supplier contact** (`contact_name`, string)
- **Minimum order** (`min_order`, int)
- **Contract until** (`contract_until`, date)
- **Ships from** (`warehouse_name`, string)
- **Supply note** (`supply_note`, text)
- **Tax number** (`tax_number`, string)

Sample rows already loaded:

- Agency Extra supply 1 · Minh Sato Riverpoint · Riverpoint · 2993.00
- Agency Extra supply 2 · Aya Suzuki Riverpoint · Riverpoint · 3017.00
- Agency Extra supply 3 · Wei Sato Riverpoint · Riverpoint · 3041.00
- Agency Extra supply 4 · Haruto Suzuki Riverpoint · Riverpoint · 3065.00

### Diary · Riverpoint

Table `b0911_diary`.

- **Entry** (`entry_title`, string)
- **Happened** (`happened_on`, date)
- **Time** (`happened_at`, datetime)
- **Location** (`location_name`, string)
- **File reference** (`attachment_ref`, string)
- **Next step** (`next_step`, string)

Sample rows already loaded:

- Agency Extra diary 1 · Linh Sato Riverpoint · Riverpoint · 3004.00
- Agency Extra diary 2 · Jiwoo Suzuki Riverpoint · Riverpoint · 3028.00
- Agency Extra diary 3 · An Sato Riverpoint · Riverpoint · 3052.00
- Agency Extra diary 4 · Riku Suzuki Riverpoint · Riverpoint · 3076.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Riverpoint Owner | admin@example.com | password | Every book, settings, and users |
| Hana Sato Riverpoint | manager@agency-extra.test | password | Money, crew, and suppliers |
| Kenji Suzuki Riverpoint | staff@agency-extra.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Agency Extra**. The first sample already there is “Agency Extra record 1 · Hana Sato Riverpoint · Riverpoint”.
3. The lead checks **Money · Riverpoint** and marks what was paid.
4. Crew changes go on **Crew · Shanghai**. Supplier changes go on **Suppliers · Agency Extra**.
5. The day closes with a line on **Diary · Riverpoint**.
6. Settings is where the owner changes the logo, the China tax, or the CNY label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Riverpoint.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Riverpoint uses it for the desk assistant: draft a reply, summarize **Diary · Riverpoint**, or turn a local business note into a customer message in the language of China.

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

Riverpoint uses it when a CNY document has to print in the script Shanghai actually uses. An invoice prefix `RIVE-0911`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Agency Extra stay readable in the local script. A post, a knowledge article, or a record title from **Agency Extra** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Riverpoint in Shanghai
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this local business desk
- Print a Unicode PDF of a record in CNY
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for China and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

