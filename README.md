# 🍅 Aux 4 Saisons — Site web pour primeur

[![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.4-777BB4?logo=php&logoColor=white)](https://www.php.net)
[![Filament](https://img.shields.io/badge/Filament-v4-F59E0B?logoColor=white)](https://filamentphp.com)
[![MariaDB](https://img.shields.io/badge/MariaDB-11-003545?logo=mariadb&logoColor=white)](https://mariadb.org)
[![Tests](https://img.shields.io/badge/PHPUnit-29%20passing-success?logo=php&logoColor=white)](#-tests)
[![License](https://img.shields.io/badge/license-MIT-blue.svg)](LICENSE)

> Plateforme web complète pour **Aux 4 Saisons**, un commerce de primeur situé à Sedan (Ardennes). Le site offre un catalogue de produits, un système de réservation Click & Collect avec confirmation par email, et un back-office complet pour la gérante.

**[🇬🇧 English version](README.en.md)**

---

## 📸 Aperçu

### Site public

| Page d'accueil | Panier du jour |
|:---:|:---:|
| ![Accueil](docs/screenshots/01-accueil.png) | ![Panier du jour](docs/screenshots/02-panier-du-jour.png) |

### Back-office administrateur

| Tableau de bord | Gestion des réservations |
|:---:|:---:|
| ![Dashboard admin](docs/screenshots/03-dashboard-admin.png) | ![Table réservations](docs/screenshots/04-table-reservations.png) |

### Fonctionnalités avancées

| Email de confirmation | Tests automatisés |
|:---:|:---:|
| ![Email Mailtrap](docs/screenshots/05-email-confirmation.png) | ![Tests passing](docs/screenshots/06-tests-passing.png) |

---

## ✨ Fonctionnalités

### Côté public

- 🛍️ **Catalogue produits** filtrable par catégorie
- 🥗 **Panier du jour** avec réservation Click & Collect
- 📧 **Confirmation par email** via lien magique (token cryptographique)
- ⏱️ **Auto-annulation** des réservations non confirmées au bout de 3 heures
- 🔥 **Promotions** activables depuis le back-office
- 📨 **Formulaire de contact** relié à la base de données
- 👤 **Espace client** (inscription, profil, historique)

### Côté administrateur (back-office Filament)

- 📊 **Tableau de bord** personnalisé avec widget de bienvenue
- 📦 **Gestion CRUD** des produits, paniers, réservations, promotions, catégories et messages
- 🏷️ **Statuts colorés** des réservations avec filtres rapides
- ✅ **Suivi des confirmations email** (colonne dédiée + filtres)
- 📷 **Upload d'images** avec disque public configuré
- 🔐 **Accès strictement réservé aux administrateurs** (rôle `admin`)

---

## 🛠️ Stack technique

| Catégorie | Technologie |
|---|---|
| **Backend** | Laravel 13, PHP 8.4 |
| **Back-office** | Filament v4 |
| **Frontend** | Blade, Vite, Tailwind, CSS sur-mesure |
| **Authentification** | Laravel Breeze + rôles personnalisés |
| **Base de données** | MariaDB 11 |
| **Emails** | SMTP (Mailtrap en dev, Resend prévu en prod) |
| **Tests** | PHPUnit avec SQLite en mémoire |
| **Versioning** | Git |

---

## 🔒 Sécurité

Une **défense en profondeur** à plusieurs niveaux :

**Côté serveur**
- Validation systématique côté serveur avec règles personnalisées
- Protection CSRF sur tous les formulaires
- Requêtes préparées via Eloquent (anti-injection SQL)
- Hachage des mots de passe (bcrypt)
- Vérification d'email obligatoire à l'inscription (`MustVerifyEmail`)
- Contrôle d'accès par rôle (`canAccessPanel()` sur Filament)
- Anti-spam métier (3 réservations max / email / 24h)

**Rate limiting**
- 5 tentatives/min pour les routes d'authentification (anti-bruteforce)
- 3 envois/min pour les formulaires (anti-spam)
- Page d'erreur 429 personnalisée

**Côté client (en-têtes HTTP)**
- `X-Frame-Options: DENY` (anti-clickjacking)
- `X-Content-Type-Options: nosniff` (anti-MIME sniffing)
- `Referrer-Policy: strict-origin-when-cross-origin`
- `Permissions-Policy` (caméra, micro, géoloc désactivés)
- `Strict-Transport-Security` (HTTPS forcé en production)

**Production**
- URL du back-office configurable via env (`FILAMENT_PATH`)
- Seeder admin reproductible
- Variables sensibles isolées dans `.env`

---

## 🧪 Tests

Le projet compte **29 tests automatisés** couvrant l'authentification, la sécurité par rôle, l'anti-spam et le workflow d'emails transactionnels.

```bash
php artisan test
```

Tests couverts :
- Authentification (login, register, mot de passe oublié, vérification email)
- Gestion du profil utilisateur
- Réservations valides enregistrées en base
- Envoi d'email de confirmation (avec `Mail::fake()`)
- Anti-spam : refus à la 4ᵉ réservation du même email/24h
- Sécurité : un client normal ne peut pas accéder à `/admin` (403)

---

## 🚀 Installation locale

### Prérequis

- PHP 8.4+
- Composer 2.x
- Node.js 18+ et npm
- MariaDB 11 (ou MySQL 8)

### Étapes

```bash
# 1. Cloner le dépôt
git clone https://github.com/Mikwooo/aux4saisons.git
cd aux4saisons

# 2. Installer les dépendances
composer install
npm install

# 3. Préparer l'environnement
cp .env.example .env
php artisan key:generate

# 4. Configurer la base de données dans .env, puis :
php artisan migrate

# 5. Créer un compte admin
php artisan db:seed --class=AdminUserSeeder

# 6. Lien symbolique pour les images uploadées
php artisan storage:link

# 7. Compiler les assets
npm run build

# 8. Lancer le serveur
php artisan serve
```

Le site est accessible sur `http://127.0.0.1:8000` et le back-office sur `http://127.0.0.1:8000/admin`.

---

## 📦 Déploiement

Un fichier [`.env.production.example`](.env.production.example) est fourni avec la **checklist complète** de déploiement. Les étapes principales :

1. Cloner le repo sur le serveur
2. Copier `.env.production.example` vers `.env` et renseigner les vraies valeurs (DB, SMTP, etc.)
3. `composer install --no-dev --optimize-autoloader` puis `npm run build`
4. `php artisan migrate --force && php artisan db:seed --class=AdminUserSeeder`
5. Configurer le cron du scheduler : `* * * * * cd /chemin && php artisan schedule:run`
6. Mettre en cache : `config:cache`, `route:cache`, `view:cache`, `event:cache`

---

## 📂 Architecture

```
app/
├── Console/Commands/      # Auto-annulation des réservations (scheduler)
├── Filament/Resources/    # Back-office (6 entités)
├── Filament/Widgets/      # Widget Bonjour personnalisé
├── Http/Controllers/      # Controllers métier
├── Http/Middleware/       # SecurityHeaders + rate limiters
├── Mail/                  # ReservationConfirmation, ReservationCancelled
├── Models/                # User, Reservation, DailyBasket, etc.
└── Providers/             # AppServiceProvider + AdminPanelProvider

database/
├── factories/             # Pour les tests (DailyBasket, Reservation)
├── migrations/            # Schéma SQL versionné
└── seeders/               # AdminUserSeeder

resources/views/
├── emails/                # Templates HTML des emails
├── filament/widgets/      # Vues des widgets back-office
└── partials/              # Nav, footer, composants

tests/Feature/             # Tests d'intégration PHPUnit
```

---

## 🎓 Contexte

Projet développé dans le cadre d'un **stage de Licence 2 Informatique** à l'**URCA** (Université de Reims Champagne-Ardenne), pour un commerce de proximité réel. Le projet a été pensé dès le départ comme un produit destiné à la mise en ligne, et non comme un simple exercice scolaire.

---

## 👤 Auteur

**Mikail Cildir**
Étudiant en Licence 2 Informatique — URCA
📧 [mikail.cildir@aux4saisons.fr](mailto:mikail.cildir@aux4saisons.fr)

---

## 📄 Licence

Ce projet est sous licence MIT. Voir le fichier [LICENSE](LICENSE) pour plus de détails.
