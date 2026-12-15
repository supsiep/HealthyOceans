<div align="center">

<img src="https://raw.githubusercontent.com/supsiep/HealthyOceans/main/public/Images/healthy-oceans-logo-blauw.png" alt="Healthy Oceans logo" width="220">

# Healthy Oceans

**A community platform for ocean conservation, campaign participation, and donations.**

[Overview](#overview) • [Features](#features) • [Tech stack](#tech-stack) • [Getting started](#getting-started) • [Contributing](#contributing)

</div>

## Overview

Healthy Oceans brings ocean-focused campaigns and community action together in one Laravel application. Visitors can discover campaigns, join environmental actions, support causes through donations, and create an account to participate.

## Features

- **Campaign discovery** — Browse all available ocean conservation campaigns
- **Campaign details** — View campaign information, progress, and media
- **Campaign management** — Authenticated users can create and publish campaigns
- **Community participation** — Join campaigns and record participation
- **Donations** — Submit a donation and receive a thank-you confirmation
- **Accounts and profiles** — Register, sign in, and manage profile information
- **Roles and badges** — Support for roles and campaign-related user recognition

## Tech stack

| Area | Technology |
| --- | --- |
| Backend | PHP 8.3+, Laravel 13 |
| Frontend | Blade, Alpine.js, Tailwind CSS |
| Asset tooling | Vite |
| Database | Laravel-supported SQL database |
| Authentication | Laravel Breeze |
| Testing | Pest and Laravel TestCase |
| Dependency management | Composer and npm |

## Getting started

### Requirements

- PHP 8.3 or newer
- Composer
- Node.js and npm
- A database supported by Laravel

### Installation

```bash
git clone https://github.com/supsiep/HealthyOceans.git
cd HealthyOceans

composer install
npm install

cp .env.example .env
php artisan key:generate
php artisan migrate
npm run build
php artisan serve
