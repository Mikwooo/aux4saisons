# 🍅 Aux 4 Saisons — Website for a French greengrocer

[![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.4-777BB4?logo=php&logoColor=white)](https://www.php.net)
[![Filament](https://img.shields.io/badge/Filament-v4-F59E0B?logoColor=white)](https://filamentphp.com)
[![MariaDB](https://img.shields.io/badge/MariaDB-11-003545?logo=mariadb&logoColor=white)](https://mariadb.org)
[![Tests](https://img.shields.io/badge/PHPUnit-29%20passing-success?logo=php&logoColor=white)](#-tests)
[![License](https://img.shields.io/badge/license-MIT-blue.svg)](LICENSE)

> Full-stack web platform for **Aux 4 Saisons**, a local greengrocer in Sedan (Ardennes, France). The site features a product catalogue, a Click & Collect reservation system with email confirmation, and a complete admin back-office for the shop owner.

**[🇫🇷 Version française](README.md)**

---

## 📸 Preview

### Public website

| Homepage | Daily basket |
|:---:|:---:|
| ![Homepage](docs/screenshots/01-accueil.png) | ![Daily basket](docs/screenshots/02-panier-du-jour.png) |

### Admin back-office

| Dashboard | Reservations management |
|:---:|:---:|
| ![Dashboard](docs/screenshots/03-dashboard-admin.png) | ![Reservations](docs/screenshots/04-table-reservations.png) |

### Advanced features

| Confirmation email | Automated tests |
|:---:|:---:|
| ![Email](docs/screenshots/05-email-confirmation.png) | ![Tests passing](docs/screenshots/06-tests-passing.png) |

---

## ✨ Features

### Public side

- 🛍️ **Product catalogue** filterable by category
- 🥗 **Daily basket** with Click & Collect reservation
- 📧 **Email confirmation** via magic link (cryptographic token)
- ⏱️ **Auto-cancellation** of unconfirmed reservations after 3 hours
- 🔥 **Promotions** togglable from the back-office
- 📨 **Contact form** linked to the database
- 👤 **Customer account** (registration, profile, history)

### Admin side (Filament back-office)

- 📊 **Custom dashboard** with welcome widget
- 📦 **Full CRUD** for products, baskets, reservations, promotions, categories, messages
- 🏷️ **Coloured status badges** with quick filters
- ✅ **Email confirmation tracking** (dedicated column + filters)
- 📷 **Image upload** with public disk configured
- 🔐 **Admin-only access** (`admin` role required)

---

## 🛠️ Tech stack

| Layer | Technology |
|---|---|
| **Backend** | Laravel 13, PHP 8.4 |
| **Admin panel** | Filament v4 |
| **Frontend** | Blade, Vite, Tailwind, custom CSS |
| **Auth** | Laravel Breeze + custom role system |
| **Database** | MariaDB 11 |
| **Emails** | SMTP (Mailtrap for dev, Resend for prod) |
| **Tests** | PHPUnit with in-memory SQLite |
| **VCS** | Git |

---

## 🔒 Security

A **defence in depth** approach with multiple layers:

**Server side**
- Server-side validation with custom rules
- CSRF protection on all forms
- Prepared statements via Eloquent (SQL injection-proof)
- Password hashing (bcrypt)
- Mandatory email verification at signup (`MustVerifyEmail`)
- Role-based access control (`canAccessPanel()` on Filament)
- Business-level anti-spam (max 3 reservations per email per 24h)

**Rate limiting**
- 5 attempts/min on auth routes (anti-bruteforce)
- 3 submissions/min on forms (anti-spam)
- Custom 429 error page

**Client side (HTTP headers)**
- `X-Frame-Options: DENY` (anti-clickjacking)
- `X-Content-Type-Options: nosniff` (anti-MIME sniffing)
- `Referrer-Policy: strict-origin-when-cross-origin`
- `Permissions-Policy` (camera, mic, geolocation disabled)
- `Strict-Transport-Security` (HTTPS-enforced in production)

**Production hardening**
- Admin back-office URL configurable via env (`FILAMENT_PATH`)
- Reproducible admin seeder
- Sensitive variables isolated in `.env`

---

## 🧪 Tests

The project ships with **29 automated tests** covering authentication, role-based security, anti-spam mechanisms, and transactional email workflows.

```bash
php artisan test
```

Coverage includes:
- Authentication (login, register, forgot password, email verification)
- User profile management
- Valid reservations are stored in DB
- Confirmation email is sent (using `Mail::fake()`)
- Anti-spam: 4th reservation from same email/24h is rejected
- Security: regular customer cannot access `/admin` (403 Forbidden)

---

## 🚀 Local installation

### Requirements

- PHP 8.4+
- Composer 2.x
- Node.js 18+ and npm
- MariaDB 11 (or MySQL 8)

### Steps

```bash
# 1. Clone the repo
git clone https://github.com/Mikwooo/aux4saisons.git
cd aux4saisons

# 2. Install dependencies
composer install
npm install

# 3. Set up the environment
cp .env.example .env
php artisan key:generate

# 4. Configure the database in .env, then:
php artisan migrate

# 5. Create an admin account
php artisan db:seed --class=AdminUserSeeder

# 6. Symlink for uploaded images
php artisan storage:link

# 7. Build assets
npm run build

# 8. Start the server
php artisan serve
```

The site runs on `http://127.0.0.1:8000` and the back-office on `http://127.0.0.1:8000/admin`.

---

## 📦 Deployment

A [`.env.production.example`](.env.production.example) file is provided with the **full deployment checklist**. Main steps:

1. Clone the repo on the server
2. Copy `.env.production.example` to `.env` and fill in real values (DB, SMTP, etc.)
3. `composer install --no-dev --optimize-autoloader` then `npm run build`
4. `php artisan migrate --force && php artisan db:seed --class=AdminUserSeeder`
5. Configure the scheduler cron: `* * * * * cd /path && php artisan schedule:run`
6. Cache for performance: `config:cache`, `route:cache`, `view:cache`, `event:cache`

---

## 📂 Architecture

```
app/
├── Console/Commands/      # Reservation auto-cancellation (scheduler)
├── Filament/Resources/    # Back-office (6 entities)
├── Filament/Widgets/      # Custom welcome widget
├── Http/Controllers/      # Business controllers
├── Http/Middleware/       # SecurityHeaders + rate limiters
├── Mail/                  # ReservationConfirmation, ReservationCancelled
├── Models/                # User, Reservation, DailyBasket, etc.
└── Providers/             # AppServiceProvider + AdminPanelProvider

database/
├── factories/             # For tests (DailyBasket, Reservation)
├── migrations/            # Versioned SQL schema
└── seeders/               # AdminUserSeeder

resources/views/
├── emails/                # HTML email templates
├── filament/widgets/      # Back-office widget views
└── partials/              # Nav, footer, components

tests/Feature/             # PHPUnit integration tests
```

---

## 🎓 Context

Built as part of a **2nd-year Computer Science internship** at **URCA** (University of Reims Champagne-Ardenne), for a real local business. Designed from the start as a deployable product rather than a school exercise.

---

## 👤 Author

**Mikail Cildir**
Computer Science student — URCA
📧 [mikail.cildir@aux4saisons.fr](mailto:mikail.cildir@aux4saisons.fr)

---

## 📄 License

This project is licensed under the MIT License. See the [LICENSE](LICENSE) file for details.
