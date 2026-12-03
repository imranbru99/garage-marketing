# Boldbarn

Nairobi is where Boldbarn put Garage Marketing. The desk covers the sale, the work, the stock, and the staff rota.

![Dashboard of Boldbarn](docs/screenshots/dashboard.svg)

Garage Marketing is the automotive desk Boldbarn runs in Nairobi, Kenya. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in KES. Tax is seeded as VAT at 16%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Boldbarn
- Admin at `/admin` with a dashboard that counts every book in KES
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `BOLD-0766`
- Three roles: owner, lead, and floor
- Sample rows that name Boldbarn and are not the rows of another app
- Chat on the public site
- Kenya profile: KES, VAT 16%, timezone Africa/Nairobi, locale en_KE, address 866 Kenyatta Avenue
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Boldbarn uses Garage Marketing to keep the day's work in Nairobi: the main record, the people who pay, the money in KES, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `BOLD-0766`

This copy is seeded for Kenya (KES, VAT 16%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Boldbarn only.

## Books

### Garage Marketing

Table `b0766_record`.

- **Job card** (`job_card`, string)
- **Plate** (`plate_no`, string)
- **Due** (`due_on`, date)
- **Handler** (`handler_name`, string)
- **Condition** (`condition_note`, text)
- **Source** (`source_name`, string)

Sample rows already loaded:

- Garage Marketing record 1 · Amara Mwangi Boldbarn · Boldbarn · 194.00
- Garage Marketing record 2 · Chika Okeke Boldbarn · Boldbarn · 218.00
- Garage Marketing record 3 · Kwame Mwangi Boldbarn · Boldbarn · 242.00
- Garage Marketing record 4 · Amina Okeke Boldbarn · Boldbarn · 266.00

### Accounts · Garage Marketing

Table `b0766_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Priority** (`priority_band`, select)
- **Channel** (`channel_name`, string)
- **Location** (`location_name`, string)
- **Balance** (`balance_due`, decimal)

Sample rows already loaded:

- Garage Marketing party 1 · Jelani Mwangi Boldbarn · Boldbarn · 205.00
- Garage Marketing party 2 · Zuri Okeke Boldbarn · Boldbarn · 229.00
- Garage Marketing party 3 · Kofi Mwangi Boldbarn · Boldbarn · 253.00
- Garage Marketing party 4 · Ayo Okeke Boldbarn · Boldbarn · 277.00

### Money · Boldbarn

Table `b0766_cash`.

- **Reference** (`reference_code`, string)
- **Chase on** (`chase_on`, date)
- **Money note** (`money_note`, text)
- **Issued** (`issued_on`, date)
- **Due** (`due_on`, date)
- **Tax** (`tax_amount`, decimal)

Sample rows already loaded:

- Garage Marketing cash 1 · Imani Mwangi Boldbarn · Boldbarn · 216.00
- Garage Marketing cash 2 · Thabo Okeke Boldbarn · Boldbarn · 240.00
- Garage Marketing cash 3 · Nia Mwangi Boldbarn · Boldbarn · 264.00
- Garage Marketing cash 4 · Sefu Okeke Boldbarn · Boldbarn · 288.00

### Crew · Nairobi

Table `b0766_crew`.

- **Station** (`station_name`, string)
- **Badge** (`badge_code`, string)
- **Emergency contact** (`emergency_name`, string)
- **Shift** (`shift_name`, select)
- **Hourly rate** (`hourly_rate`, decimal)
- **Active** (`active_crew`, bool)

Sample rows already loaded:

- Garage Marketing crew 1 · Amara Mwangi Boldbarn · Boldbarn · 227.00
- Garage Marketing crew 2 · Chika Okeke Boldbarn · Boldbarn · 251.00
- Garage Marketing crew 3 · Kwame Mwangi Boldbarn · Boldbarn · 275.00
- Garage Marketing crew 4 · Amina Okeke Boldbarn · Boldbarn · 299.00

### Suppliers · Garage Marketing

Table `b0766_supply`.

- **Supplier SKU** (`sku_code`, string)
- **Last cost** (`last_cost`, decimal)
- **Lead days** (`lead_days`, int)
- **Next delivery** (`next_delivery`, date)
- **Contract until** (`contract_until`, date)
- **Quality ok** (`quality_ok`, bool)

Sample rows already loaded:

- Garage Marketing supply 1 · Jelani Mwangi Boldbarn · Boldbarn · 238.00
- Garage Marketing supply 2 · Zuri Okeke Boldbarn · Boldbarn · 262.00
- Garage Marketing supply 3 · Kofi Mwangi Boldbarn · Boldbarn · 286.00
- Garage Marketing supply 4 · Ayo Okeke Boldbarn · Boldbarn · 310.00

### Diary · Boldbarn

Table `b0766_diary`.

- **Location** (`location_name`, string)
- **Closed** (`closed_flag`, bool)
- **Severity** (`severity`, select)
- **Witness** (`witness_name`, string)
- **Next step** (`next_step`, string)
- **Time** (`happened_at`, datetime)

Sample rows already loaded:

- Garage Marketing diary 1 · Imani Mwangi Boldbarn · Boldbarn · 249.00
- Garage Marketing diary 2 · Thabo Okeke Boldbarn · Boldbarn · 273.00
- Garage Marketing diary 3 · Nia Mwangi Boldbarn · Boldbarn · 297.00
- Garage Marketing diary 4 · Sefu Okeke Boldbarn · Boldbarn · 321.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Boldbarn Owner | admin@example.com | password | Every book, settings, and users |
| Amara Mwangi Boldbarn | manager@garage-marketing.test | password | Money, crew, and suppliers |
| Chika Okeke Boldbarn | staff@garage-marketing.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Garage Marketing**. The first sample already there is “Garage Marketing record 1 · Amara Mwangi Boldbarn · Boldbarn”.
3. The lead checks **Money · Boldbarn** and marks what was paid.
4. Crew changes go on **Crew · Nairobi**. Supplier changes go on **Suppliers · Garage Marketing**.
5. The day closes with a line on **Diary · Boldbarn**.
6. Settings is where the owner changes the logo, the Kenya tax, or the KES label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Boldbarn.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Boldbarn uses it for the desk assistant: draft a reply, summarize **Diary · Boldbarn**, or turn a automotive note into a customer message in the language of Kenya.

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

Boldbarn uses it when a KES document has to print in the script Nairobi actually uses. An invoice prefix `BOLD-0766`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Garage Marketing stay readable in the local script. A post, a knowledge article, or a record title from **Garage Marketing** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Boldbarn in Nairobi
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this automotive desk
- Print a Unicode PDF of a record in KES
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Kenya and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

