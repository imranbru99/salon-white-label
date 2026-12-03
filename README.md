# Quietloft

Quietloft keeps Salon White Label on one screen so a salon and wellness team in Dubai can see jobs, stock, and cash together.

![Dashboard of Quietloft](docs/screenshots/dashboard.svg)

Salon White Label is the salon and wellness desk Quietloft runs in Dubai, United Arab Emirates. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in AED. Tax is seeded as VAT at 5%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Quietloft
- Admin at `/admin` with a dashboard that counts every book in AED
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `QUIE-0715`
- Three roles: owner, lead, and floor
- Sample rows that name Quietloft and are not the rows of another app
- Chat on the public site
- United Arab Emirates profile: AED, VAT 5%, timezone Asia/Dubai, locale en_AE, address 815 Sheikh Zayed Road
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Quietloft uses Salon White Label to keep the day's work in Dubai: the main record, the people who pay, the money in AED, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `QUIE-0715`

This copy is seeded for United Arab Emirates (AED, VAT 5%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Quietloft only.

## Books

### Salon White Label

Table `b0715_record`.

- **Service** (`service_name`, string)
- **Stylist** (`stylist_name`, string)
- **Retail added** (`retail_added`, bool)
- **Due** (`due_on`, date)
- **External reference** (`external_ref`, string)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Salon White Label record 1 · Omar Mansour Quietloft · Quietloft · 4025.00
- Salon White Label record 2 · Layla Saleh Quietloft · Quietloft · 4049.00
- Salon White Label record 3 · Hassan Mansour Quietloft · Quietloft · 4073.00
- Salon White Label record 4 · Yara Saleh Quietloft · Quietloft · 4097.00

### Accounts · Salon White Label

Table `b0715_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Opened** (`opened_on`, date)
- **Location** (`location_name`, string)
- **Approved** (`approved_flag`, bool)
- **External reference** (`external_ref`, string)

Sample rows already loaded:

- Salon White Label party 1 · Karim Mansour Quietloft · Quietloft · 4036.00
- Salon White Label party 2 · Hiba Saleh Quietloft · Quietloft · 4060.00
- Salon White Label party 3 · Samir Mansour Quietloft · Quietloft · 4084.00
- Salon White Label party 4 · Dina Saleh Quietloft · Quietloft · 4108.00

### Money · Quietloft

Table `b0715_cash`.

- **Payer** (`payer_name`, string)
- **Net** (`net_amount`, decimal)
- **Paid** (`paid_amount`, decimal)
- **Reference** (`reference_code`, string)
- **Currency** (`currency_code`, string)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Salon White Label cash 1 · Rashid Mansour Quietloft · Quietloft · 4047.00
- Salon White Label cash 2 · Salma Saleh Quietloft · Quietloft · 4071.00
- Salon White Label cash 3 · Farid Mansour Quietloft · Quietloft · 4095.00
- Salon White Label cash 4 · Amira Saleh Quietloft · Quietloft · 4119.00

### Crew · Dubai

Table `b0715_crew`.

- **Role title** (`role_title`, string)
- **Phone** (`phone_no`, string)
- **Skill** (`skill_name`, string)
- **Overtime ok** (`overtime_ok`, bool)
- **Emergency contact** (`emergency_name`, string)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Salon White Label crew 1 · Omar Mansour Quietloft · Quietloft · 4058.00
- Salon White Label crew 2 · Layla Saleh Quietloft · Quietloft · 4082.00
- Salon White Label crew 3 · Hassan Mansour Quietloft · Quietloft · 4106.00
- Salon White Label crew 4 · Yara Saleh Quietloft · Quietloft · 4130.00

### Suppliers · Salon White Label

Table `b0715_supply`.

- **Item** (`item_name`, string)
- **Lead days** (`lead_days`, int)
- **Preferred** (`preferred`, bool)
- **Minimum order** (`min_order`, int)
- **Quality ok** (`quality_ok`, bool)
- **Supply note** (`supply_note`, text)

Sample rows already loaded:

- Salon White Label supply 1 · Karim Mansour Quietloft · Quietloft · 4069.00
- Salon White Label supply 2 · Hiba Saleh Quietloft · Quietloft · 4093.00
- Salon White Label supply 3 · Samir Mansour Quietloft · Quietloft · 4117.00
- Salon White Label supply 4 · Dina Saleh Quietloft · Quietloft · 4141.00

### Diary · Quietloft

Table `b0715_diary`.

- **Witness** (`witness_name`, string)
- **Cost impact** (`cost_impact`, decimal)
- **Extra note** (`diary_note`, text)
- **Happened** (`happened_on`, date)
- **Closed** (`closed_flag`, bool)
- **What happened** (`entry_body`, text)

Sample rows already loaded:

- Salon White Label diary 1 · Rashid Mansour Quietloft · Quietloft · 4080.00
- Salon White Label diary 2 · Salma Saleh Quietloft · Quietloft · 4104.00
- Salon White Label diary 3 · Farid Mansour Quietloft · Quietloft · 4128.00
- Salon White Label diary 4 · Amira Saleh Quietloft · Quietloft · 4152.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Quietloft Owner | admin@example.com | password | Every book, settings, and users |
| Omar Mansour Quietloft | manager@salon-white-label.test | password | Money, crew, and suppliers |
| Layla Saleh Quietloft | staff@salon-white-label.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Salon White Label**. The first sample already there is “Salon White Label record 1 · Omar Mansour Quietloft · Quietloft”.
3. The lead checks **Money · Quietloft** and marks what was paid.
4. Crew changes go on **Crew · Dubai**. Supplier changes go on **Suppliers · Salon White Label**.
5. The day closes with a line on **Diary · Quietloft**.
6. Settings is where the owner changes the logo, the United Arab Emirates tax, or the AED label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Quietloft.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Quietloft uses it for the desk assistant: draft a reply, summarize **Diary · Quietloft**, or turn a salon and wellness note into a customer message in the language of United Arab Emirates.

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

Quietloft uses it when a AED document has to print in the script Dubai actually uses. An invoice prefix `QUIE-0715`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Salon White Label stay readable in the local script. A post, a knowledge article, or a record title from **Salon White Label** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Quietloft in Dubai
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this salon and wellness desk
- Print a Unicode PDF of a record in AED
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for United Arab Emirates and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

