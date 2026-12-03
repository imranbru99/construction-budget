# Orchardforge

Construction Budget is the operating desk Orchardforge uses in Buenos Aires for construction work: customers, stock, money, and the people on the site.

![Dashboard of Orchardforge](docs/screenshots/dashboard.svg)

Construction Budget is the construction desk Orchardforge runs in Buenos Aires, Argentina. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in ARS. Tax is seeded as IVA at 21%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Orchardforge
- Admin at `/admin` with a dashboard that counts every book in ARS
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `ORCH-0241`
- Three roles: owner, lead, and floor
- Sample rows that name Orchardforge and are not the rows of another app
- Chat on the public site
- Argentina profile: ARS, IVA 21%, timezone America/Argentina/Buenos_Aires, locale es_AR, address 341 Avenida Corrientes
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Orchardforge uses Construction Budget to keep the day's work in Buenos Aires: the main record, the people who pay, the money in ARS, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, IVA, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `ORCH-0241`

This copy is seeded for Argentina (ARS, IVA 21%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Orchardforge only.

## Books

### Construction Budget

Table `b0241_record`.

- **Budget name** (`budget_name`, string)
- **Period** (`period_label`, string)
- **Planned** (`planned_amt`, decimal)
- **Reference** (`reference_code`, string)
- **Amount** (`money_amount`, decimal)
- **Window end** (`window_end`, datetime)

Sample rows already loaded:

- Construction Budget record 1 · Mateo Silva Orchardforge · Orchardforge · 4619.00
- Construction Budget record 2 · Sofia Pereira Orchardforge · Orchardforge · 4643.00
- Construction Budget record 3 · Camila Silva Orchardforge · Orchardforge · 4667.00
- Construction Budget record 4 · Andre Pereira Orchardforge · Orchardforge · 4691.00

### Accounts · Construction Budget

Table `b0241_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **City** (`city_name`, string)
- **Window start** (`window_start`, datetime)
- **Window end** (`window_end`, datetime)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Construction Budget party 1 · Lucia Silva Orchardforge · Orchardforge · 4630.00
- Construction Budget party 2 · Diego Pereira Orchardforge · Orchardforge · 4654.00
- Construction Budget party 3 · Valentina Silva Orchardforge · Orchardforge · 4678.00
- Construction Budget party 4 · Noah Pereira Orchardforge · Orchardforge · 4702.00

### Money · Orchardforge

Table `b0241_cash`.

- **Payer** (`payer_name`, string)
- **Net** (`net_amount`, decimal)
- **Paid** (`paid_amount`, decimal)
- **Method** (`method_name`, select)
- **Reference** (`reference_code`, string)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Construction Budget cash 1 · Isabella Silva Orchardforge · Orchardforge · 4641.00
- Construction Budget cash 2 · Leo Pereira Orchardforge · Orchardforge · 4665.00
- Construction Budget cash 3 · Maya Silva Orchardforge · Orchardforge · 4689.00
- Construction Budget cash 4 · Owen Pereira Orchardforge · Orchardforge · 4713.00

### Crew · Buenos Aires

Table `b0241_crew`.

- **Role title** (`role_title`, string)
- **Phone** (`phone_no`, string)
- **Station** (`station_name`, string)
- **Skill** (`skill_name`, string)
- **Review** (`review_on`, date)
- **Overtime ok** (`overtime_ok`, bool)

Sample rows already loaded:

- Construction Budget crew 1 · Mateo Silva Orchardforge · Orchardforge · 4652.00
- Construction Budget crew 2 · Sofia Pereira Orchardforge · Orchardforge · 4676.00
- Construction Budget crew 3 · Camila Silva Orchardforge · Orchardforge · 4700.00
- Construction Budget crew 4 · Andre Pereira Orchardforge · Orchardforge · 4724.00

### Suppliers · Construction Budget

Table `b0241_supply`.

- **Item** (`item_name`, string)
- **Lead days** (`lead_days`, int)
- **Next delivery** (`next_delivery`, date)
- **Minimum order** (`min_order`, int)
- **Supply note** (`supply_note`, text)
- **Tax number** (`tax_number`, string)

Sample rows already loaded:

- Construction Budget supply 1 · Lucia Silva Orchardforge · Orchardforge · 4663.00
- Construction Budget supply 2 · Diego Pereira Orchardforge · Orchardforge · 4687.00
- Construction Budget supply 3 · Valentina Silva Orchardforge · Orchardforge · 4711.00
- Construction Budget supply 4 · Noah Pereira Orchardforge · Orchardforge · 4735.00

### Diary · Orchardforge

Table `b0241_diary`.

- **Witness** (`witness_name`, string)
- **Cost impact** (`cost_impact`, decimal)
- **Visible to the team** (`public_flag`, bool)
- **Extra note** (`diary_note`, text)
- **Happened** (`happened_on`, date)
- **Follow up** (`follow_up_on`, date)

Sample rows already loaded:

- Construction Budget diary 1 · Isabella Silva Orchardforge · Orchardforge · 4674.00
- Construction Budget diary 2 · Leo Pereira Orchardforge · Orchardforge · 4698.00
- Construction Budget diary 3 · Maya Silva Orchardforge · Orchardforge · 4722.00
- Construction Budget diary 4 · Owen Pereira Orchardforge · Orchardforge · 4746.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Orchardforge Owner | admin@example.com | password | Every book, settings, and users |
| Mateo Silva Orchardforge | manager@construction-budget.test | password | Money, crew, and suppliers |
| Sofia Pereira Orchardforge | staff@construction-budget.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Construction Budget**. The first sample already there is “Construction Budget record 1 · Mateo Silva Orchardforge · Orchardforge”.
3. The lead checks **Money · Orchardforge** and marks what was paid.
4. Crew changes go on **Crew · Buenos Aires**. Supplier changes go on **Suppliers · Construction Budget**.
5. The day closes with a line on **Diary · Orchardforge**.
6. Settings is where the owner changes the logo, the Argentina tax, or the ARS label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Orchardforge.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Orchardforge uses it for the desk assistant: draft a reply, summarize **Diary · Orchardforge**, or turn a construction note into a customer message in the language of Argentina.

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

Orchardforge uses it when a ARS document has to print in the script Buenos Aires actually uses. An invoice prefix `ORCH-0241`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Construction Budget stay readable in the local script. A post, a knowledge article, or a record title from **Construction Budget** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Orchardforge in Buenos Aires
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this construction desk
- Print a Unicode PDF of a record in ARS
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Argentina and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

