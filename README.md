# Crowngate

Open Crowngate when the office in Lagos needs Professional Form Builder handled beside payroll, vendors, and the week's cash.

![Dashboard of Crowngate](docs/screenshots/dashboard.svg)

Professional Form Builder is the professional services desk Crowngate runs in Lagos, Nigeria. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in NGN. Tax is seeded as VAT at 7.5%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Crowngate
- Admin at `/admin` with a dashboard that counts every book in NGN
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `CROW-0629`
- Three roles: owner, lead, and floor
- Sample rows that name Crowngate and are not the rows of another app
- Chat on the public site
- Nigeria profile: NGN, VAT 7.5%, timezone Africa/Lagos, locale en_NG, address 729 Adeola Odeku
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Crowngate uses Professional Form Builder to keep the day's work in Lagos: the main record, the people who pay, the money in NGN, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `CROW-0629`

This copy is seeded for Nigeria (NGN, VAT 7.5%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Crowngate only.

## Books

### Professional Form Builder

Table `b0629_record`.

- **Matter** (`matter_code`, string)
- **Opened** (`opened_on`, date)
- **Hours** (`hours_logged`, decimal)
- **Fee** (`fee_amount`, decimal)
- **Matter note** (`matter_note`, text)
- **Balance** (`balance_due`, decimal)

Sample rows already loaded:

- Professional Form Builder record 1 · Amara Adebayo Crowngate · Crowngate · 2391.00
- Professional Form Builder record 2 · Chika Abebe Crowngate · Crowngate · 2415.00
- Professional Form Builder record 3 · Kwame Adebayo Crowngate · Crowngate · 2439.00
- Professional Form Builder record 4 · Amina Abebe Crowngate · Crowngate · 2463.00

### Accounts · Professional Form Builder

Table `b0629_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Reference** (`reference_code`, string)
- **Quantity** (`quantity_count`, int)
- **Handler** (`handler_name`, string)
- **Source** (`source_name`, string)

Sample rows already loaded:

- Professional Form Builder party 1 · Jelani Adebayo Crowngate · Crowngate · 2402.00
- Professional Form Builder party 2 · Zuri Abebe Crowngate · Crowngate · 2426.00
- Professional Form Builder party 3 · Kofi Adebayo Crowngate · Crowngate · 2450.00
- Professional Form Builder party 4 · Ayo Abebe Crowngate · Crowngate · 2474.00

### Money · Crowngate

Table `b0629_cash`.

- **Money record** (`money_title`, string)
- **Method** (`method_name`, select)
- **Reference** (`reference_code`, string)
- **Currency** (`currency_code`, string)
- **Approved** (`approved_flag`, bool)
- **Money note** (`money_note`, text)

Sample rows already loaded:

- Professional Form Builder cash 1 · Imani Adebayo Crowngate · Crowngate · 2413.00
- Professional Form Builder cash 2 · Thabo Abebe Crowngate · Crowngate · 2437.00
- Professional Form Builder cash 3 · Nia Adebayo Crowngate · Crowngate · 2461.00
- Professional Form Builder cash 4 · Sefu Abebe Crowngate · Crowngate · 2485.00

### Crew · Lagos

Table `b0629_crew`.

- **Role title** (`role_title`, string)
- **Shift** (`shift_name`, select)
- **Hourly rate** (`hourly_rate`, decimal)
- **Hired** (`hired_on`, date)
- **Hours this week** (`hours_week`, int)
- **Review** (`review_on`, date)

Sample rows already loaded:

- Professional Form Builder crew 1 · Amara Adebayo Crowngate · Crowngate · 2424.00
- Professional Form Builder crew 2 · Chika Abebe Crowngate · Crowngate · 2448.00
- Professional Form Builder crew 3 · Kwame Adebayo Crowngate · Crowngate · 2472.00
- Professional Form Builder crew 4 · Amina Abebe Crowngate · Crowngate · 2496.00

### Suppliers · Professional Form Builder

Table `b0629_supply`.

- **Item** (`item_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Pack quantity** (`pack_qty`, int)
- **Minimum order** (`min_order`, int)
- **Contract until** (`contract_until`, date)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Professional Form Builder supply 1 · Jelani Adebayo Crowngate · Crowngate · 2435.00
- Professional Form Builder supply 2 · Zuri Abebe Crowngate · Crowngate · 2459.00
- Professional Form Builder supply 3 · Kofi Adebayo Crowngate · Crowngate · 2483.00
- Professional Form Builder supply 4 · Ayo Abebe Crowngate · Crowngate · 2507.00

### Diary · Crowngate

Table `b0629_diary`.

- **Location** (`location_name`, string)
- **What happened** (`entry_body`, text)
- **Minutes** (`minutes_spent`, int)
- **Visible to the team** (`public_flag`, bool)
- **Happened** (`happened_on`, date)
- **Time** (`happened_at`, datetime)

Sample rows already loaded:

- Professional Form Builder diary 1 · Imani Adebayo Crowngate · Crowngate · 2446.00
- Professional Form Builder diary 2 · Thabo Abebe Crowngate · Crowngate · 2470.00
- Professional Form Builder diary 3 · Nia Adebayo Crowngate · Crowngate · 2494.00
- Professional Form Builder diary 4 · Sefu Abebe Crowngate · Crowngate · 2518.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Crowngate Owner | admin@example.com | password | Every book, settings, and users |
| Amara Adebayo Crowngate | manager@professional-form-builder.test | password | Money, crew, and suppliers |
| Chika Abebe Crowngate | staff@professional-form-builder.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Professional Form Builder**. The first sample already there is “Professional Form Builder record 1 · Amara Adebayo Crowngate · Crowngate”.
3. The lead checks **Money · Crowngate** and marks what was paid.
4. Crew changes go on **Crew · Lagos**. Supplier changes go on **Suppliers · Professional Form Builder**.
5. The day closes with a line on **Diary · Crowngate**.
6. Settings is where the owner changes the logo, the Nigeria tax, or the NGN label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Crowngate.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Crowngate uses it for the desk assistant: draft a reply, summarize **Diary · Crowngate**, or turn a professional services note into a customer message in the language of Nigeria.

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

Crowngate uses it when a NGN document has to print in the script Lagos actually uses. An invoice prefix `CROW-0629`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Professional Form Builder stay readable in the local script. A post, a knowledge article, or a record title from **Professional Form Builder** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Crowngate in Lagos
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this professional services desk
- Print a Unicode PDF of a record in NGN
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Nigeria and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

