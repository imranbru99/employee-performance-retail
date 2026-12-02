# Ridgelane

Employee Performance Retail at Ridgelane is how a Manila shop opens the day: who is booked, what is owed, and what is running low.

![Dashboard of Ridgelane](docs/screenshots/dashboard.svg)

Employee Performance Retail is the retail desk Ridgelane runs in Manila, Philippines. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in PHP. Tax is seeded as VAT at 12%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Ridgelane
- Admin at `/admin` with a dashboard that counts every book in PHP
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `RIDG-0044`
- Three roles: owner, lead, and floor
- Sample rows that name Ridgelane and are not the rows of another app
- Chat on the public site
- Philippines profile: PHP, VAT 12%, timezone Asia/Manila, locale en_PH, address 144 Ayala Avenue
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Ridgelane uses Employee Performance Retail to keep the day's work in Manila: the main record, the people who pay, the money in PHP, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `RIDG-0044`

This copy is seeded for Philippines (PHP, VAT 12%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Ridgelane only.

## Books

### Employee Performance Retail

Table `b0044_record`.

- **Counter** (`counter_name`, string)
- **SKU** (`sku_code`, string)
- **Aisle** (`aisle_code`, string)
- **Sold on** (`sold_on`, date)
- **Window end** (`window_end`, datetime)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Employee Performance Retail record 1 · Hana Chen · Ridgelane · 876.00
- Employee Performance Retail record 2 · Kenji Wong · Ridgelane · 900.00
- Employee Performance Retail record 3 · Mei Chen · Ridgelane · 924.00
- Employee Performance Retail record 4 · Sora Wong · Ridgelane · 948.00

### Accounts · Employee Performance Retail

Table `b0044_party`.

- **Shopper** (`shopper_name`, string)
- **Loyalty code** (`loyalty_code`, string)
- **Visits** (`visit_count`, int)
- **Preferred aisle** (`preferred_aisle`, string)
- **Channel** (`channel_name`, string)
- **Tax** (`tax_amount`, decimal)

Sample rows already loaded:

- Employee Performance Retail party 1 · Minh Chen · Ridgelane · 887.00
- Employee Performance Retail party 2 · Aya Wong · Ridgelane · 911.00
- Employee Performance Retail party 3 · Wei Chen · Ridgelane · 935.00
- Employee Performance Retail party 4 · Haruto Wong · Ridgelane · 959.00

### Money · Ridgelane

Table `b0044_cash`.

- **Money record** (`money_title`, string)
- **Payer** (`payer_name`, string)
- **Chase on** (`chase_on`, date)
- **Currency** (`currency_code`, string)
- **Late fee** (`late_fee`, decimal)
- **Money note** (`money_note`, text)

Sample rows already loaded:

- Employee Performance Retail cash 1 · Linh Chen · Ridgelane · 898.00
- Employee Performance Retail cash 2 · Jiwoo Wong · Ridgelane · 922.00
- Employee Performance Retail cash 3 · An Chen · Ridgelane · 946.00
- Employee Performance Retail cash 4 · Riku Wong · Ridgelane · 970.00

### Crew · Manila

Table `b0044_crew`.

- **Person** (`crew_name`, string)
- **Shift** (`shift_name`, select)
- **Hourly rate** (`hourly_rate`, decimal)
- **Hours this week** (`hours_week`, int)
- **Review** (`review_on`, date)
- **Crew note** (`crew_note`, text)

Sample rows already loaded:

- Employee Performance Retail crew 1 · Hana Chen Ridgelane · Ridgelane · 909.00
- Employee Performance Retail crew 2 · Kenji Wong Ridgelane · Ridgelane · 933.00
- Employee Performance Retail crew 3 · Mei Chen Ridgelane · Ridgelane · 957.00
- Employee Performance Retail crew 4 · Sora Wong Ridgelane · Ridgelane · 981.00

### Suppliers · Employee Performance Retail

Table `b0044_supply`.

- **Supplier** (`supplier_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Last cost** (`last_cost`, decimal)
- **Lead days** (`lead_days`, int)
- **Contract until** (`contract_until`, date)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Employee Performance Retail supply 1 · Minh Chen Ridgelane · Ridgelane · 920.00
- Employee Performance Retail supply 2 · Aya Wong Ridgelane · Ridgelane · 944.00
- Employee Performance Retail supply 3 · Wei Chen Ridgelane · Ridgelane · 968.00
- Employee Performance Retail supply 4 · Haruto Wong Ridgelane · Ridgelane · 992.00

### Diary · Ridgelane

Table `b0044_diary`.

- **Entry** (`entry_title`, string)
- **Time** (`happened_at`, datetime)
- **Follow up** (`follow_up_on`, date)
- **Closed** (`closed_flag`, bool)
- **What happened** (`entry_body`, text)
- **Severity** (`severity`, select)

Sample rows already loaded:

- Employee Performance Retail diary 1 · Linh Chen Ridgelane · Ridgelane · 931.00
- Employee Performance Retail diary 2 · Jiwoo Wong Ridgelane · Ridgelane · 955.00
- Employee Performance Retail diary 3 · An Chen Ridgelane · Ridgelane · 979.00
- Employee Performance Retail diary 4 · Riku Wong Ridgelane · Ridgelane · 1003.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Ridgelane Owner | admin@example.com | password | Every book, settings, and users |
| Hana Chen Ridgelane | manager@employee-performance-retail.test | password | Money, crew, and suppliers |
| Kenji Wong Ridgelane | staff@employee-performance-retail.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Employee Performance Retail**. The first sample already there is “Employee Performance Retail record 1 · Hana Chen · Ridgelane”.
3. The lead checks **Money · Ridgelane** and marks what was paid.
4. Crew changes go on **Crew · Manila**. Supplier changes go on **Suppliers · Employee Performance Retail**.
5. The day closes with a line on **Diary · Ridgelane**.
6. Settings is where the owner changes the logo, the Philippines tax, or the PHP label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Ridgelane.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Ridgelane uses it for the desk assistant: draft a reply, summarize **Diary · Ridgelane**, or turn a retail note into a customer message in the language of Philippines.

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

Ridgelane uses it when a PHP document has to print in the script Manila actually uses. An invoice prefix `RIDG-0044`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Employee Performance Retail stay readable in the local script. A post, a knowledge article, or a record title from **Employee Performance Retail** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Ridgelane in Manila
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this retail desk
- Print a Unicode PDF of a record in PHP
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Philippines and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

