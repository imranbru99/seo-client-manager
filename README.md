# Cedarfield

Open Cedarfield when the office in Sao Paulo needs SEO Client Manager handled beside payroll, vendors, and the week's cash.

![Dashboard of Cedarfield](docs/screenshots/dashboard.svg)

SEO Client Manager is the professional services desk Cedarfield runs in Sao Paulo, Brazil. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in BRL. Tax is seeded as ICMS at 18%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Cedarfield
- Admin at `/admin` with a dashboard that counts every book in BRL
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `CEDA-0653`
- Three roles: owner, lead, and floor
- Sample rows that name Cedarfield and are not the rows of another app
- Chat on the public site
- Brazil profile: BRL, ICMS 18%, timezone America/Sao_Paulo, locale pt_BR, address 753 Avenida Paulista
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Cedarfield uses SEO Client Manager to keep the day's work in Sao Paulo: the main record, the people who pay, the money in BRL, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, ICMS, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `CEDA-0653`

This copy is seeded for Brazil (BRL, ICMS 18%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Cedarfield only.

## Books

### SEO Client Manager

Table `b0653_record`.

- **Matter** (`matter_code`, string)
- **Opened** (`opened_on`, date)
- **Hours** (`hours_logged`, decimal)
- **Billable** (`billable`, bool)
- **Priority** (`priority_band`, select)
- **Tax** (`tax_amount`, decimal)

Sample rows already loaded:

- SEO Client Manager record 1 · Mateo Ibarra Cedarfield · Cedarfield · 2847.00
- SEO Client Manager record 2 · Sofia Fernandes Cedarfield · Cedarfield · 2871.00
- SEO Client Manager record 3 · Camila Ibarra Cedarfield · Cedarfield · 2895.00
- SEO Client Manager record 4 · Andre Fernandes Cedarfield · Cedarfield · 2919.00

### Accounts · SEO Client Manager

Table `b0653_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Owner** (`owner_name`, string)
- **Due** (`due_on`, date)
- **Priority** (`priority_band`, select)
- **Window start** (`window_start`, datetime)

Sample rows already loaded:

- SEO Client Manager party 1 · Lucia Ibarra Cedarfield · Cedarfield · 2858.00
- SEO Client Manager party 2 · Diego Fernandes Cedarfield · Cedarfield · 2882.00
- SEO Client Manager party 3 · Valentina Ibarra Cedarfield · Cedarfield · 2906.00
- SEO Client Manager party 4 · Noah Fernandes Cedarfield · Cedarfield · 2930.00

### Money · Cedarfield

Table `b0653_cash`.

- **Payer** (`payer_name`, string)
- **Issued** (`issued_on`, date)
- **Net** (`net_amount`, decimal)
- **Money state** (`money_state`, select)
- **Chase on** (`chase_on`, date)
- **Receipt sent** (`receipt_sent`, bool)

Sample rows already loaded:

- SEO Client Manager cash 1 · Isabella Ibarra Cedarfield · Cedarfield · 2869.00
- SEO Client Manager cash 2 · Leo Fernandes Cedarfield · Cedarfield · 2893.00
- SEO Client Manager cash 3 · Maya Ibarra Cedarfield · Cedarfield · 2917.00
- SEO Client Manager cash 4 · Owen Fernandes Cedarfield · Cedarfield · 2941.00

### Crew · Sao Paulo

Table `b0653_crew`.

- **Role title** (`role_title`, string)
- **Shift** (`shift_name`, select)
- **Hired** (`hired_on`, date)
- **Station** (`station_name`, string)
- **Badge** (`badge_code`, string)
- **Language** (`language_name`, string)

Sample rows already loaded:

- SEO Client Manager crew 1 · Mateo Ibarra Cedarfield · Cedarfield · 2880.00
- SEO Client Manager crew 2 · Sofia Fernandes Cedarfield · Cedarfield · 2904.00
- SEO Client Manager crew 3 · Camila Ibarra Cedarfield · Cedarfield · 2928.00
- SEO Client Manager crew 4 · Andre Fernandes Cedarfield · Cedarfield · 2952.00

### Suppliers · SEO Client Manager

Table `b0653_supply`.

- **Item** (`item_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Preferred** (`preferred`, bool)
- **Supplier contact** (`contact_name`, string)
- **Contract until** (`contract_until`, date)
- **Supply note** (`supply_note`, text)

Sample rows already loaded:

- SEO Client Manager supply 1 · Lucia Ibarra Cedarfield · Cedarfield · 2891.00
- SEO Client Manager supply 2 · Diego Fernandes Cedarfield · Cedarfield · 2915.00
- SEO Client Manager supply 3 · Valentina Ibarra Cedarfield · Cedarfield · 2939.00
- SEO Client Manager supply 4 · Noah Fernandes Cedarfield · Cedarfield · 2963.00

### Diary · Cedarfield

Table `b0653_diary`.

- **Owner** (`owner_name`, string)
- **Location** (`location_name`, string)
- **Follow up** (`follow_up_on`, date)
- **What happened** (`entry_body`, text)
- **Cost impact** (`cost_impact`, decimal)
- **Happened** (`happened_on`, date)

Sample rows already loaded:

- SEO Client Manager diary 1 · Isabella Ibarra Cedarfield · Cedarfield · 2902.00
- SEO Client Manager diary 2 · Leo Fernandes Cedarfield · Cedarfield · 2926.00
- SEO Client Manager diary 3 · Maya Ibarra Cedarfield · Cedarfield · 2950.00
- SEO Client Manager diary 4 · Owen Fernandes Cedarfield · Cedarfield · 2974.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Cedarfield Owner | admin@example.com | password | Every book, settings, and users |
| Mateo Ibarra Cedarfield | manager@seo-client-manager.test | password | Money, crew, and suppliers |
| Sofia Fernandes Cedarfield | staff@seo-client-manager.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **SEO Client Manager**. The first sample already there is “SEO Client Manager record 1 · Mateo Ibarra Cedarfield · Cedarfield”.
3. The lead checks **Money · Cedarfield** and marks what was paid.
4. Crew changes go on **Crew · Sao Paulo**. Supplier changes go on **Suppliers · SEO Client Manager**.
5. The day closes with a line on **Diary · Cedarfield**.
6. Settings is where the owner changes the logo, the Brazil tax, or the BRL label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Cedarfield.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Cedarfield uses it for the desk assistant: draft a reply, summarize **Diary · Cedarfield**, or turn a professional services note into a customer message in the language of Brazil.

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

Cedarfield uses it when a BRL document has to print in the script Sao Paulo actually uses. An invoice prefix `CEDA-0653`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for SEO Client Manager stay readable in the local script. A post, a knowledge article, or a record title from **SEO Client Manager** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Cedarfield in Sao Paulo
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this professional services desk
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

