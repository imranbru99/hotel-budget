# Rivermill

Hotel Budget is the operating desk Rivermill uses in Sao Paulo for hospitality work: customers, stock, money, and the people on the hotel.

![Dashboard of Rivermill](docs/screenshots/dashboard.svg)

Hotel Budget is the hospitality desk Rivermill runs in Sao Paulo, Brazil. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in BRL. Tax is seeded as ICMS at 18%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Rivermill
- Admin at `/admin` with a dashboard that counts every book in BRL
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `RIVE-0561`
- Three roles: owner, lead, and floor
- Sample rows that name Rivermill and are not the rows of another app
- Chat on the public site
- Brazil profile: BRL, ICMS 18%, timezone America/Sao_Paulo, locale pt_BR, address 661 Avenida Paulista
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Rivermill uses Hotel Budget to keep the day's work in Sao Paulo: the main record, the people who pay, the money in BRL, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, ICMS, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `RIVE-0561`

This copy is seeded for Brazil (BRL, ICMS 18%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Rivermill only.

## Books

### Hotel Budget

Table `b0561_record`.

- **Folio** (`folio_no`, string)
- **Room** (`room_code`, string)
- **Arrive** (`arrive_on`, date)
- **Reference** (`reference_code`, string)
- **Location** (`location_name`, string)
- **Source** (`source_name`, string)

Sample rows already loaded:

- Hotel Budget record 1 · Mateo Silva Rivermill · Rivermill · 1099.00
- Hotel Budget record 2 · Sofia Pereira Rivermill · Rivermill · 1123.00
- Hotel Budget record 3 · Camila Silva Rivermill · Rivermill · 1147.00
- Hotel Budget record 4 · Andre Pereira Rivermill · Rivermill · 1171.00

### Accounts · Hotel Budget

Table `b0561_party`.

- **Guest** (`guest_name`, string)
- **Folio** (`folio_no`, string)
- **Nights** (`nights`, int)
- **Opened** (`opened_on`, date)
- **Location** (`location_name`, string)
- **Balance** (`balance_due`, decimal)

Sample rows already loaded:

- Hotel Budget party 1 · Lucia Silva Rivermill · Rivermill · 1110.00
- Hotel Budget party 2 · Diego Pereira Rivermill · Rivermill · 1134.00
- Hotel Budget party 3 · Valentina Silva Rivermill · Rivermill · 1158.00
- Hotel Budget party 4 · Noah Pereira Rivermill · Rivermill · 1182.00

### Money · Rivermill

Table `b0561_cash`.

- **Money record** (`money_title`, string)
- **Due** (`due_on`, date)
- **Net** (`net_amount`, decimal)
- **Paid** (`paid_amount`, decimal)
- **Money state** (`money_state`, select)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Hotel Budget cash 1 · Isabella Silva Rivermill · Rivermill · 1121.00
- Hotel Budget cash 2 · Leo Pereira Rivermill · Rivermill · 1145.00
- Hotel Budget cash 3 · Maya Silva Rivermill · Rivermill · 1169.00
- Hotel Budget cash 4 · Owen Pereira Rivermill · Rivermill · 1193.00

### Crew · Sao Paulo

Table `b0561_crew`.

- **Person** (`crew_name`, string)
- **Hourly rate** (`hourly_rate`, decimal)
- **Hired** (`hired_on`, date)
- **Hours this week** (`hours_week`, int)
- **Review** (`review_on`, date)
- **Emergency contact** (`emergency_name`, string)

Sample rows already loaded:

- Hotel Budget crew 1 · Mateo Silva Rivermill · Rivermill · 1132.00
- Hotel Budget crew 2 · Sofia Pereira Rivermill · Rivermill · 1156.00
- Hotel Budget crew 3 · Camila Silva Rivermill · Rivermill · 1180.00
- Hotel Budget crew 4 · Andre Pereira Rivermill · Rivermill · 1204.00

### Suppliers · Hotel Budget

Table `b0561_supply`.

- **Supplier** (`supplier_name`, string)
- **Pack quantity** (`pack_qty`, int)
- **Next delivery** (`next_delivery`, date)
- **Supplier contact** (`contact_name`, string)
- **Contract until** (`contract_until`, date)
- **Ships from** (`warehouse_name`, string)

Sample rows already loaded:

- Hotel Budget supply 1 · Lucia Silva Rivermill · Rivermill · 1143.00
- Hotel Budget supply 2 · Diego Pereira Rivermill · Rivermill · 1167.00
- Hotel Budget supply 3 · Valentina Silva Rivermill · Rivermill · 1191.00
- Hotel Budget supply 4 · Noah Pereira Rivermill · Rivermill · 1215.00

### Diary · Rivermill

Table `b0561_diary`.

- **Entry** (`entry_title`, string)
- **Owner** (`owner_name`, string)
- **Severity** (`severity`, select)
- **Minutes** (`minutes_spent`, int)
- **Cost impact** (`cost_impact`, decimal)
- **Next step** (`next_step`, string)

Sample rows already loaded:

- Hotel Budget diary 1 · Isabella Silva Rivermill · Rivermill · 1154.00
- Hotel Budget diary 2 · Leo Pereira Rivermill · Rivermill · 1178.00
- Hotel Budget diary 3 · Maya Silva Rivermill · Rivermill · 1202.00
- Hotel Budget diary 4 · Owen Pereira Rivermill · Rivermill · 1226.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Rivermill Owner | admin@example.com | password | Every book, settings, and users |
| Mateo Silva Rivermill | manager@hotel-budget.test | password | Money, crew, and suppliers |
| Sofia Pereira Rivermill | staff@hotel-budget.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Hotel Budget**. The first sample already there is “Hotel Budget record 1 · Mateo Silva Rivermill · Rivermill”.
3. The lead checks **Money · Rivermill** and marks what was paid.
4. Crew changes go on **Crew · Sao Paulo**. Supplier changes go on **Suppliers · Hotel Budget**.
5. The day closes with a line on **Diary · Rivermill**.
6. Settings is where the owner changes the logo, the Brazil tax, or the BRL label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Rivermill.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Rivermill uses it for the desk assistant: draft a reply, summarize **Diary · Rivermill**, or turn a hospitality note into a customer message in the language of Brazil.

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

Rivermill uses it when a BRL document has to print in the script Sao Paulo actually uses. An invoice prefix `RIVE-0561`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Hotel Budget stay readable in the local script. A post, a knowledge article, or a record title from **Hotel Budget** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Rivermill in Sao Paulo
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this hospitality desk
- Print a Unicode PDF of a record in BRL
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Brazil and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

