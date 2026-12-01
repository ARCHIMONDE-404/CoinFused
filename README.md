# Coinfused

**"Your money, minus the mystery."**

Coinfused is a web-based personal expense tracking and management system built by **Group 2** (Al-hussein Capinpin, Prinziela Tiblani, Nur-haleeza Jayari, Steven Tinay).

## Tech Stack
- **Frontend:** HTML (Laravel Blade), Tailwind CSS, JavaScript
- **Backend:** PHP, Laravel
- **Database:** MySQL

## Features
- User registration, login, and profile management (per-user isolated data)
- Monthly Money allocation per month
- Expense tracking (add, view, edit, delete)
- Income tracking (add, view, edit, delete)
- Savings tracking (deposits and withdrawals)
- Dashboard summary (**Your Money**, **Where Your Money Went**, **Remaining Money**, **Recent Transactions**, and printable summary view)
- Responsive desktop sidebar and mobile slide-out drawer

## Groupmate Local Setup (Windows + XAMPP)
1. Start **Apache** and **MySQL** in XAMPP.
2. Create an empty MySQL database named `coinfused` (for example via phpMyAdmin at `http://localhost/phpmyadmin`).
3. Clone this repository and open the project folder in a terminal:
   ```bash
   composer install
   npm install
   copy .env.example .env
   php artisan key:generate
   php artisan migrate
   npm run build
   ```
4. Start the app:
   - Terminal 1: `npm run dev` (or use the built assets from `npm run build`)
   - Terminal 2: `php artisan serve`
5. Open `http://127.0.0.1:8000` in your browser.
