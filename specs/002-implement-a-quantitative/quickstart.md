# Quickstart

## Prerequisites

- Windows 11
- Laravel Herd (includes PHP 8.2+, Composer, Node.js)
- Node.js 18+ with PNPM (recommended) or NPM
- MySQL 8.0+
- Redis (optional, untuk production)
- VSCode dengan extensions:
  - PHP Intelephense
  - Vue - Official (formerly Volar)
  - ESLint
  - Prettier

## Installation Steps

```bash
# 1. Clone repository
git clone https://github.com/your-repo/quantitative-trading-signal.git
cd quantitative-trading-signal

# 2. Setup Backend (Laravel)
cd backend
composer install
cp .env.example .env
php artisan key:generate
# Configure .env file with database and API keys
php artisan migrate
php artisan serve --port=8000

# 3. Setup Frontend (Framework7 Vue) - New terminal
cd ../frontend
pnpm install  # or npm install
cp .env.example .env
# Configure .env with backend URL (http://localhost:8000)

# 4. Development servers
# Backend: http://localhost:8000
# Frontend: http://localhost:5173
pnpm dev  # or npm run dev
```
