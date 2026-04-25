# Donate Hub

Donate Hub is a Laravel-based donation and financial management application for handling donor subscriptions, special transactions, loans, zakat, income, expenses, reports, files, and role-based administration from a responsive dashboard.

## Features

### Dashboard

- Admin dashboard with approved donor totals, balance summaries, income and expense charts, loan summaries, and payment-method balances.
- Donor dashboard with personal subscription, due payment, deposit, advance balance, loan, and zakat information.
- Responsive sidebar navigation with grouped Loan Info and Zakat menus.
- Mobile-friendly dashboard, lists, cards, charts, and forms.

### User And Role Management

- Admin, Sub Admin, and Donor role support.
- Role, privilege, and menu permission management through the dashboard.
- Sub Admin can use admin-level features but cannot view, edit, or assign Admin user information.
- Profile management with optional profile photo upload.
- Invitation link support from Tyro Dashboard.

### Donor Management

- Donor basic information management.
- Donor list with profile and payment details.
- Due donor list for tracking outstanding monthly subscriptions.
- Advance balance donor list for tracking users with advance deposits.
- Donor-specific visibility for personal payment history and due summaries.

### Donations And Transactions

- Monthly donor transaction submission.
- Admin approval and rejection workflow for transactions.
- Payment method selection and payment metadata.
- Non-user donation support.
- Special transaction module with configurable transaction heads.
- Automatic/current-year dashboard totals based on approved records.

### Due Payments

- Due payment summary for admins and donors.
- Donor due month selection and due payment submission.
- Admin view for donor-wise outstanding amounts.
- Monthly subscription and due amount calculations.

### Income And Expense

- Income / Receipt List module with configurable income heads.
- Expense / Payment module with configurable expense heads.
- Export support for income and expense records.
- Donor and non-user selection for financial entries.
- Optional user permissions for viewing income/expense charts, balance summaries, and payment-method balances.

### Loan Management

- Loan Dashboard.
- Give Loan.
- Loan List.
- Due Loan List.
- Loan Payments.
- User Loan History.
- Loan payment approval and rejection workflow.
- Donor loan history and payment tracking.

### Zakat Management

- Zakat Dashboard.
- Zakat Head Management.
- Give Zakat.
- Zakat Approval.
- Zakat History.
- Zakat Report.
- Donor and admin/sub-admin zakat workflows.

### Reports

- Dedicated Reports menu at `/dashboard/reports`.
- Access is controlled through Role Menu Permissions.
- The Reports menu is visible only to roles that are assigned the `Reports` menu.
- The Reports page shows report shortcuts only for modules the signed-in user can already access.
- Report shortcuts include transactions, special transactions, due payments, donor dues, advance balances, income, expenses, loans, loan payments, loan history, and zakat reports when permitted.

### Administration

- App information and branding settings.
- Email setup.
- Payment method management.
- Memorendum management.
- Necessary file upload, preview, download, and external link support.
- Menu ordering and role-based menu visibility.

## Development Framework And Stack

- Backend: Laravel 12
- Language: PHP 8.2+
- Dashboard package: `hasinhayder/tyro-dashboard`
- Authentication and dashboard roles: Tyro Dashboard / Tyro Login configuration
- Frontend build tool: Vite 7
- CSS tooling: Tailwind CSS 4 and custom Blade CSS
- JavaScript: ES modules through Vite
- Database: MySQL or another Laravel-supported database
- Testing: PHPUnit 11
- Package managers: Composer and npm

## Hardware Requirements

Minimum local development requirements:

- CPU: 2-core processor
- RAM: 4 GB
- Storage: 1 GB free disk space
- OS: Windows 10/11, macOS, or Linux

Recommended local development requirements:

- CPU: 4-core processor or better
- RAM: 8 GB or more
- Storage: 2 GB free disk space
- MySQL 8+ or MariaDB 10.6+
- PHP extensions commonly required by Laravel, including BCMath, Ctype, cURL, DOM, Fileinfo, JSON, Mbstring, OpenSSL, PDO, Tokenizer, XML, and ZIP

## Software Requirements

- PHP 8.2 or later
- Composer 2
- Node.js 20 or later
- npm
- MySQL/MariaDB or another configured Laravel database
- Git, optional but recommended

## Installation

1. Clone or copy the project.

```bash
git clone <repository-url>
cd "Money Donation Organiger"
```

2. Install PHP dependencies.

```bash
composer install
```

3. Install frontend dependencies.

```bash
npm install
```

4. Create the environment file.

```bash
cp .env.example .env
```

On Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

5. Generate the Laravel application key.

```bash
php artisan key:generate
```

6. Configure database settings in `.env`.

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=donate_hub
DB_USERNAME=root
DB_PASSWORD=
```

7. Run migrations and seeders.

```bash
php artisan migrate --seed
```

8. Create the storage link.

```bash
php artisan storage:link
```

9. Build frontend assets.

```bash
npm run build
```

10. Start the application.

```bash
php artisan serve
```

Open the app at:

```text
http://127.0.0.1:8000/dashboard
```

## Development Commands

Run the Laravel development server:

```bash
php artisan serve
```

Run Vite during frontend development:

```bash
npm run dev
```

Build production assets:

```bash
npm run build
```

Run tests:

```bash
php artisan test
```

Clear common caches:

```bash
php artisan optimize:clear
```

## Default Login Credentials

Admin:

```text
Email: admin@example.com
Password: 12345678
```

Donor:

```text
Email: donor@example.com
Password: 12345678
```

Sub Admin, if seeded:

```text
Email: subadmin@example.com
Password: 12345678
```

Change these credentials before using the application in production.

## Main URL Structure

- `/dashboard` - dashboard home
- `/dashboard/donations` - transactions
- `/dashboard/special-transactions` - special transactions
- `/dashboard/due-payments` - due payments
- `/dashboard/donor-lists` - donor list
- `/dashboard/due-donor-lists` - due donor list
- `/dashboard/income-receipt-list` - income / receipt list
- `/dashboard/expense-payment` - expense / payment
- `/dashboard/loans/dashboard` - loan dashboard
- `/dashboard/zakat/dashboard` - zakat dashboard
- `/dashboard/reports` - permission-controlled reports menu

Most administrative routes require an Admin or Sub Admin account. The Reports route requires the signed-in user's role to be assigned the Reports menu through Role Menu Permissions.

## Security Notes

- Do not commit production `.env` files.
- Change seeded passwords after installation.
- Use HTTPS in production.
- Keep Composer and npm dependencies updated.
- Configure mail settings before enabling email-based workflows.
- Review role and menu permissions before giving access to real users.

## Production Deployment Checklist

- Set `APP_ENV=production`.
- Set `APP_DEBUG=false`.
- Configure production database credentials.
- Configure mail, queue, cache, and session drivers.
- Run `php artisan migrate --force`.
- Run `npm run build`.
- Run `php artisan config:cache`, `php artisan route:cache`, and `php artisan view:cache`.
- Set proper file permissions for `storage` and `bootstrap/cache`.
- Point the web server document root to the `public` directory.

## License

This project is built on Laravel and uses open-source packages according to their respective licenses.
