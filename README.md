# Bolddesk

Temperature Log at Bolddesk is how a Istanbul kitchen opens the day: who is booked, what is owed, and what is running low.

![Dashboard of Bolddesk](docs/screenshots/dashboard.svg)

Temperature Log is the restaurant desk Bolddesk runs in Istanbul, Turkey. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in TRY. Tax is seeded as KDV at 20%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Bolddesk
- Admin at `/admin` with a dashboard that counts every book in TRY
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `BOLD-0116`
- Three roles: owner, lead, and floor
- Sample rows that name Bolddesk and are not the rows of another app
- Chat on the public site
- Turkey profile: TRY, KDV 20%, timezone Europe/Istanbul, locale tr_TR, address 216 Istiklal Caddesi
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Bolddesk uses Temperature Log to keep the day's work in Istanbul: the main record, the people who pay, the money in TRY, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, KDV, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `BOLD-0116`

This copy is seeded for Turkey (TRY, KDV 20%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Bolddesk only.

## Books

### Temperature Log

Table `b0116_record`.

- **Ticket** (`ticket_no`, string)
- **Table** (`table_code`, string)
- **Covers** (`cover_count`, int)
- **Location** (`location_name`, string)
- **Amount** (`money_amount`, decimal)
- **Condition** (`condition_note`, text)

Sample rows already loaded:

- Temperature Log record 1 · Omar Qureshi Bolddesk · Bolddesk · 2244.00
- Temperature Log record 2 · Layla Haddad Bolddesk · Bolddesk · 2268.00
- Temperature Log record 3 · Hassan Qureshi Bolddesk · Bolddesk · 2292.00
- Temperature Log record 4 · Yara Haddad Bolddesk · Bolddesk · 2316.00

### Accounts · Temperature Log

Table `b0116_party`.

- **Guest** (`guest_name`, string)
- **Favourite dish** (`favourite_dish`, string)
- **Usual covers** (`cover_count`, int)
- **Guest note** (`guest_note`, text)
- **Channel** (`channel_name`, string)
- **Renewal** (`renewal_on`, date)

Sample rows already loaded:

- Temperature Log party 1 · Karim Qureshi Bolddesk · Bolddesk · 2255.00
- Temperature Log party 2 · Hiba Haddad Bolddesk · Bolddesk · 2279.00
- Temperature Log party 3 · Samir Qureshi Bolddesk · Bolddesk · 2303.00
- Temperature Log party 4 · Dina Haddad Bolddesk · Bolddesk · 2327.00

### Money · Bolddesk

Table `b0116_cash`.

- **Money record** (`money_title`, string)
- **Net** (`net_amount`, decimal)
- **Tax** (`tax_amount`, decimal)
- **Paid** (`paid_amount`, decimal)
- **Method** (`method_name`, select)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Temperature Log cash 1 · Rashid Qureshi Bolddesk · Bolddesk · 2266.00
- Temperature Log cash 2 · Salma Haddad Bolddesk · Bolddesk · 2290.00
- Temperature Log cash 3 · Farid Qureshi Bolddesk · Bolddesk · 2314.00
- Temperature Log cash 4 · Amira Haddad Bolddesk · Bolddesk · 2338.00

### Crew · Istanbul

Table `b0116_crew`.

- **Person** (`crew_name`, string)
- **Phone** (`phone_no`, string)
- **Hours this week** (`hours_week`, int)
- **Active** (`active_crew`, bool)
- **Review** (`review_on`, date)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Temperature Log crew 1 · Omar Qureshi Bolddesk · Bolddesk · 2277.00
- Temperature Log crew 2 · Layla Haddad Bolddesk · Bolddesk · 2301.00
- Temperature Log crew 3 · Hassan Qureshi Bolddesk · Bolddesk · 2325.00
- Temperature Log crew 4 · Yara Haddad Bolddesk · Bolddesk · 2349.00

### Suppliers · Temperature Log

Table `b0116_supply`.

- **Supplier** (`supplier_name`, string)
- **Last cost** (`last_cost`, decimal)
- **Supplier contact** (`contact_name`, string)
- **Minimum order** (`min_order`, int)
- **Quality ok** (`quality_ok`, bool)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Temperature Log supply 1 · Karim Qureshi Bolddesk · Bolddesk · 2288.00
- Temperature Log supply 2 · Hiba Haddad Bolddesk · Bolddesk · 2312.00
- Temperature Log supply 3 · Samir Qureshi Bolddesk · Bolddesk · 2336.00
- Temperature Log supply 4 · Dina Haddad Bolddesk · Bolddesk · 2360.00

### Diary · Bolddesk

Table `b0116_diary`.

- **Entry** (`entry_title`, string)
- **Follow up** (`follow_up_on`, date)
- **Closed** (`closed_flag`, bool)
- **File reference** (`attachment_ref`, string)
- **Cost impact** (`cost_impact`, decimal)
- **Next step** (`next_step`, string)

Sample rows already loaded:

- Temperature Log diary 1 · Rashid Qureshi Bolddesk · Bolddesk · 2299.00
- Temperature Log diary 2 · Salma Haddad Bolddesk · Bolddesk · 2323.00
- Temperature Log diary 3 · Farid Qureshi Bolddesk · Bolddesk · 2347.00
- Temperature Log diary 4 · Amira Haddad Bolddesk · Bolddesk · 2371.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Bolddesk Owner | admin@example.com | password | Every book, settings, and users |
| Omar Qureshi Bolddesk | manager@temperature-log.test | password | Money, crew, and suppliers |
| Layla Haddad Bolddesk | staff@temperature-log.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Temperature Log**. The first sample already there is “Temperature Log record 1 · Omar Qureshi Bolddesk · Bolddesk”.
3. The lead checks **Money · Bolddesk** and marks what was paid.
4. Crew changes go on **Crew · Istanbul**. Supplier changes go on **Suppliers · Temperature Log**.
5. The day closes with a line on **Diary · Bolddesk**.
6. Settings is where the owner changes the logo, the Turkey tax, or the TRY label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Bolddesk.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Bolddesk uses it for the desk assistant: draft a reply, summarize **Diary · Bolddesk**, or turn a restaurant note into a customer message in the language of Turkey.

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

Bolddesk uses it when a TRY document has to print in the script Istanbul actually uses. An invoice prefix `BOLD-0116`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Temperature Log stay readable in the local script. A post, a knowledge article, or a record title from **Temperature Log** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Bolddesk in Istanbul
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this restaurant desk
- Print a Unicode PDF of a record in TRY
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Turkey and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

