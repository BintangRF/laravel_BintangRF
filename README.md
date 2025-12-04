# Laravel Project

## System Requirements

Make sure your computer has:

-   Composer
-   MySQL

---

## Install Dependencies

```bash
composer install
npm install
```

---

## Environment Configuration

1. Copy the `.env.example` file to `.env`:

```bash
cp .env.example .env
```

2. Configure the database connection in `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=teramedik
DB_USERNAME=root
DB_PASSWORD=
```

3. Generate the application key:

```bash
php artisan key:generate
```

---

## Database Migration

```bash
php artisan migrate
```

---

## Seed Database

If there are seeders for initial data:

```bash
php artisan db:seed
```

Or run migration and seed together:

```bash
php artisan migrate --seed
```

---

## Run Development Server

```bash
php artisan serve
```

Access the application at:

```
http://127.0.0.1:8000
```
