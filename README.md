# Pangisha 🏠

**Simple property management for Tanzanian landlords, plus free house-hunting for renters.**

Pangisha ("to let / to rent out" in Swahili) is a Laravel 13 PWA. It opens in Swahili by default and has an English switch.

## For landlords

- **Sign up with a phone number.** Email is optional.
- **Properties in every region of Tanzania.**
  - All 31 regions with their districts are built in ([config/tanzania.php](config/tanzania.php)).
  - Ward, street and a nearby landmark are typed in, and other landlords' entries are offered as suggestions.
- **Units:** rooms, self-contained rooms, apartments, whole houses, shops and offices. Each has its rent, the months paid up front, features (water, LUKU, parking, fence and so on) and photos.
- **Tenants and rent:**
  - **Paid until**, **next rent due**, and **how much is owed**, all worked out from the payments you record.
  - Overdue and due-soon lists on the dashboard.
  - Payment methods: M-Pesa, Mixx by Yas (Tigo Pesa), Airtel Money, HaloPesa, bank or cash.
  - Printable receipts that can also be sent on WhatsApp.
  - One-tap WhatsApp and SMS rent reminders.
- **Expenses and repairs:** water bills, security, taxes, dalali fees and so on, plus repair jobs with their status and cost.
- **Reports:** income, spending and **profit**, month by month and for each property.

## For renters (no account needed)

- Browse every empty unit that a landlord advertises, filtered by region, district, type, price and place.
- See photos, features and the move-in cost.
- **Call, WhatsApp or SMS the owner directly.**
- A unit leaves the listings as soon as a tenant moves in, and comes back when the tenant moves out.

## Demo

`php artisan db:seed` creates two demo landlords:

| Phone | Password |
| --- | --- |
| 0700000001 | demo1234 |
| 0700000002 | demo1234 |

These passwords are public, because this repository is public. Re-seeding replaces the demo accounts only.

## Run locally

```bash
composer install
cp .env.example .env
php artisan key:generate
# create a MySQL database called pangisha, then:
php artisan migrate --seed
php artisan serve
```

Tests use SQLite in memory: `php artisan test`.

There is no front-end build step. The styles and scripts are plain files in `public/` (`app.css`, `app.js`, `sw.js`).

## Deploy on cPanel (subdomain)

1. In cPanel, create the subdomain `pangisha.example.com` with its document root at `~/pangisha.example.com`.
2. Set up the files and the database:

```bash
cd ~/pangisha.example.com
git clone https://github.com/lexxyrulez/PANGISHA.git .
php ~/composer.phar install --no-dev --optimize-autoloader
cp .env.example .env
php artisan key:generate
# set APP_ENV=production, APP_DEBUG=false, APP_URL and the DB_* values in .env
php artisan migrate --seed --force
php artisan optimize
printf '<IfModule mod_rewrite.c>\nRewriteEngine On\nRewriteRule ^(.*)$ public/$1 [L]\n</IfModule>\n' > .htaccess
```

3. Turn on AutoSSL for the subdomain. A PWA needs HTTPS.

To update later:

```bash
git pull && php ~/composer.phar install --no-dev -o && php artisan migrate --force && php artisan optimize
```

Photos are stored privately in `storage/app/private/photos`. They are served only while the property has an advertised empty unit, or to the property's owner.
