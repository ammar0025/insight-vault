# InsightVault – Personal Finance & Expense Analytics Platform

A comprehensive personal finance tracker built with Laravel 11 that allows users to record, categorize, and visualize their expenses and income.

## Features

- **Multi-User Authentication with Budget Profiles** - Manage multiple budget profiles (Personal, Family, Business)
- **Expense Categorization Engine** - Auto-categorization using Jobs + Events
- **Analytics Dashboard** - Charts with caching and query optimization
- **Recurring Transactions** - Automated scheduling with Laravel Scheduler & Queues
- **RESTful API** - Token-based access with Laravel Sanctum
- **PDF Report Generation** - Monthly reports with email notifications
- **Event-Based Logging** - Comprehensive activity tracking

## Tech Stack

- **Backend:** Laravel 11
- **Database:** PostgreSQL (recommended) or MySQL
- **Cache/Queue:** Redis
- **Packages:**
  - `laravel/sanctum` – API authentication
  - `barryvdh/laravel-dompdf` – PDF report generation
  - `spatie/laravel-activitylog` – Action logging

## Installation

1. Clone the repository
2. Install dependencies: `composer install`
3. Copy `.env.example` to `.env` and configure
4. Generate application key: `php artisan key:generate`
5. Run migrations: `php artisan migrate`
6. Install frontend dependencies: `npm install`
7. Build assets: `npm run build`

## Setup

1. Configure your database connection in `.env`
2. Set up Redis for cache and queues
3. Configure queue worker: `php artisan queue:work`
4. Set up scheduler in cron: `* * * * * cd /path-to-project && php artisan schedule:run >> /dev/null 2>&1`

## API Documentation

API endpoints are available at `/api` with Sanctum token authentication.

## License

MIT
