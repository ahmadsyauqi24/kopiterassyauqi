# ☕ KopiTeras

KopiTeras is a web-based Point-of-Sale and self-order system for a coffee
shop, built on the [CodeIgniter 4](https://codeigniter.com) PHP framework.
Customers browse the menu and pay online (Midtrans), while staff manage
orders, inventory, and reports from role-based dashboards.

**Portfolio preview:** [Customer menu](https://ahmadsyauqi24.github.io/kopiterassyauqi/menu.html) · [Owner dashboard](https://ahmadsyauqi24.github.io/kopiterassyauqi/owner.html).
These static previews use sample data and do not create orders or process payments.

## Features

- **Customer-facing ordering** — digital menu, cart, and Midtrans Snap
  checkout (`/`, `/menu`, `/checkout`)
- **Admin (cashier) dashboard** — live incoming orders (via Pusher
  realtime notifications), menu management, inventory tracking, and
  receipt printing (`/admin`)
- **Owner dashboard** — sales reports, profit & loss, stock reports,
  activity log, admin-account management, and shop settings
  (`/owner/dashboard`)
- Role-based access control (`admin`, `owner`) enforced by an auth filter

## Tech stack

| Layer      | Technology                                   |
|------------|-----------------------------------------------|
| Backend    | PHP 8.2+, CodeIgniter 4                        |
| Database   | MySQL / MariaDB                                |
| Payments   | [Midtrans](https://midtrans.com) Snap API      |
| Realtime   | [Pusher](https://pusher.com) Channels          |
| Frontend   | Vanilla HTML/CSS/JS (no build step required)   |

## Getting started

### 1. Requirements

- PHP 8.2 or newer, with the `intl` and `mbstring` extensions
- Composer
- MySQL/MariaDB
- A [Midtrans](https://dashboard.midtrans.com) sandbox account
- A [Pusher](https://dashboard.pusher.com) app (free tier is fine)

### 2. Install dependencies

```bash
composer install
```

### 3. Configure the environment

Copy the example env file and fill in your own credentials:

```bash
cp .env.example .env
```

Edit `.env` and set:

- `database.default.*` — your local database connection
- `midtrans.serverKey` / `midtrans.clientKey` / `midtrans.isProduction` — from your Midtrans dashboard
- `pusher.appId` / `pusher.appKey` / `pusher.appSecret` / `pusher.cluster` — from your Pusher dashboard

`.env` is git-ignored and never committed — `.env.example` is the
template that ships with the repo.

### 4. Set up the database

Create the database named in `database.default.database` and import your
schema (tables such as `users`, `m_menu`, `m_bahan_baku`, `m_resep`,
`t_order`, `t_order_detail`, `t_inventori_log`, `log_activity`,
`pengaturan`). Then seed the default staff accounts:

```bash
php spark db:seed UserSeeder
```

This creates two accounts:

| Role  | Username | Password   |
|-------|----------|------------|
| Admin | `admin`  | `admin123` |
| Owner | `owner`  | `owner123` |

> ⚠️ These are demo credentials. **Change or remove them before deploying
> anywhere public.**

### 5. Run the app

```bash
php spark serve
```

Visit `http://localhost:8080`.

## Project structure

```
app/Controllers/     Route handlers (Home, Checkout, Auth, Admin, Owner)
app/Models/           Database models (UserModel, MenuModel, PengaturanModel, ...)
app/Views/            Page templates (customer pages, admin/ and owner/ dashboards)
app/Config/           Framework & app configuration
app/Database/Seeds/   Database seeders (default accounts)
public/               Web root — entry point, CSS, JS, uploaded images
writable/             Runtime cache, logs, and sessions (git-ignored contents)
```

## Notes on this cleanup pass

This codebase was tidied up for clarity and safety:

- Fixed `owner.php` → `Owner.php` and `PesananModel.PHP` → `PesananModel.php`
  so class autoloading works reliably on case-sensitive (Linux) servers.
- Moved hardcoded Midtrans and Pusher credentials out of the controllers
  and into `.env` (see `.env.example`).
- Replaced hardcoded demo login credentials in `Auth.php` with real
  database-backed authentication (`UserModel` + `password_verify`),
  backed by a `UserSeeder` for the default accounts.
- Removed a dead, duplicate checkout implementation in `Home.php` that
  had its own (different) hardcoded Midtrans key — `Checkout.php` is now
  the single source of truth for payments.
- Deduplicated the "save order + deduct stock + notify admin" logic in
  `Checkout.php`, which previously existed twice (webhook vs. return
  page) and could drift out of sync.
- Removed a `die()` call on payment errors in favor of logging plus a
  friendly redirect.
- Removed stray debug/test files (`debug_checkout.txt`, `error_db*.txt`,
  `test_input.html`) and cleared cached/log/session runtime files.
- Normalized line endings and added `.gitignore` / `.env.example` for a
  clean, shareable repo.

## License

This project builds on the CodeIgniter 4 framework (MIT licensed) — see
`LICENSE`.
