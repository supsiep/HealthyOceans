<div align="center">

<img src="https://raw.githubusercontent.com/supsiep/HealthyOceans/main/public/Images/healthy-oceans-logo-blauw.png" alt="Healthy Oceans logo" width="220">

# Healthy Oceans

**A community platform for ocean conservation, campaign participation, and donations.**

[Overview](#overview) • [Features](#features) • [Roles](#roles-and-permissions) • [Tech stack](#tech-stack) • [Getting started](#getting-started) • [Deployment](#deployment) • [Database (ERD)](#database-erd) • [Edge cases](#edge-cases-and-design-decisions) • [Testing](#testing) • [Known limitations](#known-limitations)

</div>

## Overview

Healthy Oceans brings ocean-focused campaigns ("actions") and community action together in one Laravel application. Visitors can discover actions, join environmental actions, support causes through (mock) donations, and create an account to participate or start their own action. Every new or changed action is reviewed by an administrator before it becomes public.

> **This is a demo environment.** No real payments are processed, no external systems are connected and only mock data may be used. Do not enter real personal data.

## Features

- **Campaign discovery**: browse all published ocean conservation actions.
- **Campaign details**: title, description, goal amount, date, location, time and media (images and videos).
- **Campaign management**: logged-in users create and edit their own actions. Actions are published only after admin approval.
- **Community participation**: join an action (with a fixed "why do you join" answer) or leave it again.
- **Donations**: one-time or monthly mock donation, optionally anonymous, followed by a thank-you page.
- **Accounts and profiles**: register, sign in, edit profile data, view your own actions and contributions.
- **Roles and badges**: three roles and automatically awarded badges.
- **FAQ and contact**: searchable FAQ with categories (content in `config/faq.php`).

## Roles and permissions

| Role | Description | What it can do |
| --- | --- | --- |
| `user` | Supporter (default for every new account) | Browse actions, donate, join actions, create/edit own actions, manage own profile |
| `support` | Support employee | Role exists in the database. **No extra permissions have been implemented yet** (see [Known limitations](#known-limitations)) |
| `admin` | Administrator | Everything a user can do, plus the **Admin panel**: approve or reject pending action versions |

Permissions are enforced with the gate `review-campaigns` (`app/Providers/AppServiceProvider.php`) and `app/Policies/CampaignPolicy.php`.

## Tech stack

| Area | Technology |
| --- | --- |
| Backend | PHP 8.3+, Laravel 13 |
| Frontend | Blade, Alpine.js, Tailwind CSS |
| Asset tooling | Vite |
| Database | SQLite by default (any Laravel-supported SQL database works) |
| Authentication | Laravel Breeze |
| Testing | Pest and Laravel TestCase |
| Dependency management | Composer and npm |

## Getting started

### Requirements

- PHP 8.3 or newer (extensions: `pdo_sqlite` or the driver of your database, `mbstring`, `openssl`, `fileinfo`, `ctype`, `xml`)
- Composer
- Node.js 20+ and npm
- A database supported by Laravel

### Installation

```bash
git clone https://github.com/supsiep/HealthyOceans.git
cd HealthyOceans

composer install
npm install

cp .env.example .env
php artisan key:generate

# Create the SQLite database file (skip when you use MySQL/PostgreSQL)
touch database/database.sqlite

php artisan migrate
php artisan db:seed          # REQUIRED: creates roles, badges and a test user
php artisan storage:link     # REQUIRED: makes uploaded images/videos visible

npm run build                # or `npm run dev` while developing
php artisan serve
```

The application is now available at <http://localhost:8000>.

> **Why `db:seed` is required:** a new account automatically gets the role `user`. If the `roles` table is empty, registration fails with *"The default role "user" does not exist. Run the RoleSeeder first."*
>
> **Why `storage:link` is required:** uploaded media is stored on the `public` disk (`storage/app/public`). Without the symbolic link, uploaded images do not load.

### Configuration (`.env`)

| Variable | Default | Notes |
| --- | --- | --- |
| `APP_URL` | `http://localhost:8000` | Set to the real URL on a server. Wrong value = broken media/links |
| `DB_CONNECTION` | `sqlite` | For MySQL also set `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` |
| `SESSION_DRIVER`, `CACHE_STORE`, `QUEUE_CONNECTION` | `database` | Needs the default migrations (included) |
| `MAIL_MAILER` | `log` | Emails are written to `storage/logs/laravel.log`, nothing is sent |
| `FILESYSTEM_DISK` | `local` | Campaign media always uses the `public` disk, independent of this value |

### Test accounts

`php artisan db:seed` creates one account:

| Email | Password | Role |
| --- | --- | --- |
| `test@example.com` | `password` | `user` |

**There is no seeded admin or support account.** Promote the test user (or any registered user) to admin:

```bash
php artisan tinker --execute="App\Models\User::where('email','test@example.com')->update(['role_id' => App\Models\Role::where('name','admin')->value('id')]);"
```

To make a user a support employee use the role name `support` instead of `admin`. Log out and in again; the **Admin panel** now appears in the profile menu.

**Change or remove the seeded test account on any public server.**

## Deployment

These steps apply to any Linux server with PHP 8.3+ and a web server (Apache or Nginx).

1. **Get the code and install dependencies**
   ```bash
   git clone https://github.com/supsiep/HealthyOceans.git
   cd HealthyOceans
   composer install --no-dev --optimize-autoloader
   npm ci && npm run build
   ```
   (`npm run build` can also be run locally; then upload the generated `public/build` directory.)
2. **Configure the environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Set at least `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://your-domain`, and the database settings. Never commit `.env`.
3. **Prepare the database and storage**
   ```bash
   touch database/database.sqlite        # SQLite only
   php artisan migrate --force
   php artisan db:seed --force
   php artisan storage:link
   ```
4. **Set file permissions.** The web-server user must be able to write to `storage/`, `bootstrap/cache/` and (for SQLite) `database/` including `database.sqlite`.
   ```bash
   chown -R www-data:www-data storage bootstrap/cache database
   chmod -R ug+rwX storage bootstrap/cache database
   ```
5. **Point the web server to the `public/` directory** (not the project root). Requests must be rewritten to `public/index.php` (a `.htaccess` is included for Apache; Nginx needs `try_files $uri $uri/ /index.php?$query_string;`).
6. **Allow large uploads.** The application accepts files up to 50 MB, so PHP must allow it, otherwise uploads fail before Laravel validates them:
   ```ini
   upload_max_filesize = 50M
   post_max_size      = 260M   ; up to 5 files of 50 MB
   ```
   For Nginx also set `client_max_body_size 260M;`.
7. **Cache for production**
   ```bash
   php artisan optimize
   ```
   Run `php artisan optimize:clear` after changing `.env`.
8. **Create an admin account** with the command from [Test accounts](#test-accounts) and change the seeded `test@example.com` password.

**Updating an existing installation:** `git pull`, `composer install --no-dev`, `npm ci && npm run build`, `php artisan migrate --force`, `php artisan optimize`.

## Database (ERD)

The entity relationship diagram is generated from the migrations in `database/migrations`.

```mermaid
erDiagram
    ROLES ||--o{ USERS : "role_id"
    USERS ||--o{ CAMPAIGNS : "creates (user_id)"
    USERS ||--o{ DONATIONS : "makes (user_id, nullable)"
    USERS ||--o{ CAMPAIGN_USER : "joins"
    CAMPAIGNS ||--o{ CAMPAIGN_USER : "participants"
    USERS ||--o{ USER_BADGES : "earns"
    BADGES ||--o{ USER_BADGES : "awarded as"
    CAMPAIGNS ||--o{ CAMPAIGN_VERSIONS : "has versions"
    CAMPAIGNS ||--o| CAMPAIGN_VERSIONS : "current_version_id"
    CAMPAIGNS ||--o{ CAMPAIGN_MEDIA : "has media"
    CAMPAIGN_VERSIONS ||--o{ CAMPAIGN_MEDIA : "campaign_version_id"
    CAMPAIGNS ||--o{ DONATIONS : "receives (nullable)"
    USERS ||--o{ CAMPAIGN_VERSIONS : "approves / rejects"

    ROLES {
        int id PK
        string name "user, admin, support"
        string description
    }
    USERS {
        int id PK
        string name
        string email
        datetime email_verified_at
        string password
        int role_id FK
        string city
        datetime profile_completed_at
        datetime deleted_at "soft delete"
    }
    CAMPAIGNS {
        int id PK
        int user_id FK "owner"
        int approved_by_user_id FK
        int current_version_id FK "published version"
        string title
        text description
        decimal goal_amount
        string status
        boolean allows_donations
        boolean allows_participation
        date starts_at
        string location
        time start_time
        datetime approved_at
        datetime deleted_at "soft delete"
    }
    CAMPAIGN_VERSIONS {
        int id PK
        int campaign_id FK
        int version_number
        string title
        text description
        decimal goal_amount
        boolean allows_donations
        boolean allows_participation
        date starts_at
        string location
        time start_time
        string status "pending_review, approved, rejected, superseded"
        int approved_by_user_id FK
        datetime approved_at
        int rejected_by_user_id FK
        datetime rejected_at
    }
    CAMPAIGN_MEDIA {
        int id PK
        int campaign_id FK
        int campaign_version_id FK
        string media_type
        string file_path
        string mime_type
        int sort_order
        datetime deleted_at "soft delete"
    }
    CAMPAIGN_USER {
        int campaign_id PK, FK
        int user_id PK, FK
        string join_reason "nature, meet_people, environment"
    }
    DONATIONS {
        int id PK
        int user_id FK "nullable"
        int campaign_id FK "nullable"
        decimal amount
        string currency "EUR"
        string purpose "habitats, pollution, wildlife"
        string status "pending (mock)"
        string frequency "one-time, monthly"
        boolean is_anonymous
        string donor_first_name
        string donor_last_name
        string donor_email
        text message
    }
    BADGES {
        int id PK
        string code
        string name
        text description
        string icon_path
        boolean is_active
    }
    USER_BADGES {
        int user_id PK, FK
        int badge_id PK, FK
        int awarded_by_user_id FK "null = automatic"
        datetime awarded_at
    }
```

(The `sessions`, `cache`, `jobs` and password-reset tables are standard Laravel/Breeze tables and left out for readability.)

### Why the schema looks like this

- **`roles` + `users.role_id`**: one role per user keeps authorisation simple. The three roles come from the project brief.
- **`campaigns` + `campaign_versions`**: every edit creates a new version. The campaign always shows the *approved* version (`current_version_id`), while a changed version waits for review. This means a published action never disappears or shows unreviewed text while an edit is pending.
- **`campaign_user`**: pivot table for participants. `join_reason` stores one of three fixed answers (enum `JoinReason`), so moderation needs no free text.
- **`donations.user_id` and `campaign_id` are nullable**: visitors without an account can donate, and a donation does not have to belong to an action.
- **`user_badges.awarded_by_user_id`**: `null` means the system awarded the badge automatically.
- **Soft deletes** on `users`, `campaigns` and `campaign_media` keep history and prevent broken references.

## Edge cases and design decisions

**Action lifecycle and review**
- Statuses: `draft`, `pending_review`, `approved`, `rejected`, `superseded` (`app/Enums/CampaignStatus.php`).
- Editing a published action creates a new pending version. The old version stays public until an admin approves the new one; then the old one becomes `superseded` and is kept as history.
- Rejecting a version of an already-published action leaves the published version visible. The action itself is only marked `rejected` if it was never published.
- Approving and rejecting run in a database transaction with row locks. If two admins review the same version, the second one gets HTTP **409** ("This version is no longer waiting for review").
- Unpublished actions are only visible to their owner; everyone else gets a **404** (not 403), so the existence of a draft is not revealed.
- Only the owner can edit or delete an action (`CampaignPolicy`).

**Action form validation** (`app/Http/Requests/CampaignRequest.php`)
- At least one option is required: donations and/or physical participation.
- Goal amount is only required (and only stored) when donations are enabled. Location and start time are only required (and only stored) when participation is enabled.
- The start date cannot be in the past, **except** when an edit keeps the date that was already saved.
- Media: maximum 5 files, 50 MB each, only JPG, PNG, WEBP, MP4, MOV or WEBM. If saving fails halfway, files already stored are removed again.

**Joining actions**
- Only published actions that allow participation can be joined (otherwise 404/403).
- The owner cannot join their own action.
- Joining twice keeps the original answer instead of creating a duplicate or overwriting it.
- A participant can leave themselves; the owner can remove any participant. Only the link row is removed, never the account.

**Donations**
- Donations are never paid: status stays `pending` and a notice on the thank-you page states that no payment was made.
- Name and email are required unless the donor chooses "Donate anonymously". In that case these fields are **not stored**. If the donor is logged in, the donation is still linked to their account through `user_id`.
- Amount must be between 1 and 99,999,999.99; frequency and area are limited to a fixed list.

**Accounts and roles**
- New users get the role `user` automatically. If the roles table is empty the registration throws an error (run `php artisan db:seed`).
- Badges are awarded idempotently (`insertOrIgnore`), so awarding the same badge twice does nothing.
- Email verification is configured but emails are only written to the log (`MAIL_MAILER=log`). Pages that require a verified email (`/dashboard`) therefore need a verified user; the seeded test user is already verified.

## Testing

Tests use Pest (`tests/Feature`, `tests/Unit`) and cover authentication, profile, donations and the FAQ.

```bash
php artisan test
# or
./vendor/bin/pest
```

## Known limitations

- The **contact form** is display only: there is no route that submits it, so no message is sent.
- The **`support` role** exists but has no extra permissions yet. Only admins can approve actions, and there is no activity log for support staff.
- **Payments are mocked.** Donations are stored with status `pending`; connecting a payment provider and the invoicing system is out of scope.
- The site is not fully **responsive** on small phones yet.

## Recommendations for further development

1. Implement the support role: an activity log of supporter actions and shared approval rights.
2. Connect a payment provider and set donation statuses to `paid`/`failed` via webhooks.
3. Make the contact form work (route, validation, mail) and use a real mail driver.
4. Make all pages fully responsive.
5. Automate a first review of new actions (e.g. with an LLM) to reduce the workload of support staff.

## Contributing

Create a feature branch from `develop`, keep changes small, run `php artisan test` before opening a pull request and describe what changed and why.
