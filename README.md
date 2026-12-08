# Inventory Desk

A small inventory dashboard built with Laravel.

## Requirements
- PHP 8.2+
- Composer
- SQLite support enabled in PHP

## Setup
```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate
php artisan serve
```

Open `http://127.0.0.1:8000`.

## Notes
This repository is a development sample. Use the commands above to run it locally.
