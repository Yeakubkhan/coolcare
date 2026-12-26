# CoolCare · কুল কেয়ার

Service booking management system built with **Laravel 13 + Blade + Tailwind CSS v4 + Alpine.js**.
Customers book a service, staff assign a technician, the technician does the job,
updates the status and records how much the customer paid.

## Roles & permissions

| Role | Can do |
| --- | --- |
| **Super Admin** | Everything: view/change/delete all data, user management, money reports, and **restore or permanently delete** items from Trash. |
| **Admin** | Everything Super Admin can do **except** Trash — Admin can delete, but cannot restore. Admin also cannot create/edit/delete Super Admin accounts. |
| **Staff** | Add/view/edit customers, assign technicians, update status. **Cannot see or change any money figures** (bill / paid / due) anywhere. Cannot delete customers. |
| **Technician** | Sees **only own assigned jobs**, updates own job status, records how much the customer paid. |

Each role gets its own dashboard at `/dashboard`.

Key pages: Customers, Booking (unassigned customers), Jobs, Technicians,
Account (money summary, Admin/Super Admin), History (completed/cancelled),
Users (Admin/Super Admin), Trash (Super Admin only), Settings, Profile.

Public registration is disabled — accounts are created by Admin / Super Admin
from the Users page. Login works at `/` and `/login`.

## Setup

Requirements: PHP 8.4.1+, Composer, Node.js 20+.

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
npm install
npm run build
php artisan serve
```

Then open http://localhost:8000

For frontend development with hot reload: `npm run dev` (in a second terminal).

## Live demo

**https://coolcare-demo.onrender.com** — free hosting, so the first load after
inactivity can take about a minute to wake up. Demo data resets on restart.

## Demo logins (after `migrate --seed`)

All demo accounts use the password **`password`**:

| Role | Email |
| --- | --- |
| Super Admin | `superadmin@coolcare.test` |
| Admin | `admin@coolcare.test` |
| Staff | `staff@coolcare.test` |
| Technician | `technician@coolcare.test` |

The seeder also creates roles (1 Super Admin, 2 Admin, 3 Staff, 4 Technician),
statuses (Pending, Assigned, Running, Completed, Cancelled) and a few sample
customers. It is idempotent — running `php artisan db:seed` again is safe.

> Change or remove the demo accounts before using this in production.

## Tests

```bash
php artisan test
```

Feature tests cover the role permission matrix (staff money visibility,
technician job isolation, admin vs super admin trash access, per-role
dashboards) plus the default Breeze auth/profile tests.
