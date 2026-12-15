+# Healthy Oceans
+
+**Healthy Oceans** is a Laravel web platform that helps people discover ocean-focused campaigns, join environmental actions, donate to causes, and take part in a community working toward healthier oceans.
+
+## Features
+
+- Browse, view, and create ocean conservation campaigns
+- Join campaign actions and view participation details
+- Submit donations and receive a thank-you confirmation
+- Register and sign in to manage profile information
+- Assign user roles and campaign-related badges
+- Store campaign media and track campaign-related activity
+
+## Built with
+
+- PHP 8.3+
+- Laravel 13
+- Blade templates
+- Alpine.js
+- Tailwind CSS
+- Vite
+- Eloquent ORM
+- Composer and npm
+
+## Getting started
+
+### Requirements
+
+- PHP 8.3 or newer
+- Composer
+- Node.js and npm
+- A database supported by Laravel
+
+### Local setup
+
+```bash
+git clone https://github.com/supsiep/HealthyOceans.git
+cd HealthyOceans
+
+composer install
+npm install
+
+cp .env.example .env
+php artisan key:generate
+php artisan migrate
+npm run build
+php artisan serve
+```
+
+Open `http://127.0.0.1:8000` in your browser.
+
+For development with live asset rebuilding, run Vite in a separate terminal:
+
+```bash
+npm run dev
+```
+
+Configure the database and other application settings in `.env` before running migrations.
+
+### Database seeders
+
+The project includes seeders for roles and badges:
+
+```bash
+php artisan db:seed
+```
+
+## Running tests
+
+```bash
+composer test
+```
+
+Pest is available for PHP feature and unit testing.
+
+## Project structure
+
+- `app/Http/Controllers` - application request handlers
+- `app/Models` - Campaign, Donation, Role, Badge, and User models
+- `database/migrations` - database schema
+- `database/seeders` - initial roles and badges
+- `resources/views` - Blade pages and reusable components
+- `routes/web.php` - application routes
+- `tests` - automated tests
+
+## Contributing
+
+Contributions are welcome.
+
+1. Create a branch from `develop` or `main`.
+2. Make a focused change.
+3. Run the relevant tests and asset build.
+4. Open a pull request describing what changed and why.
+
+## License
+
+No license has been added to this repository. A license should be chosen before the project is reused or redistributed.
