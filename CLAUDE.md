# TaskPilot AI — Project Context for Claude

## What This Project Is
A multi-tenant SaaS project management platform being built as a structured learning project by Muhammad Basharat Awan. The project teaches Laravel from scratch to advanced level across 12 phases. The working directory is `kitforge` but the product name is **TaskPilot AI**.

## Developer Profile
- **Name:** Muhammad Basharat Awan
- **Experience:** 3+ years Laravel, Livewire, Filament, REST APIs
- **Background:** CEH v12 certified, AI automation (OpenAI, Vapi), Mobile (NativePHP)
- **Current job stack:** Laravel, Livewire, Filament, MySQL, Tailwind CSS
- **Learning goals:** Deepen Laravel internals, AI engineering (RAG, embeddings, agents), multi-tenancy patterns
- **Learning style:** Prefers explanations of WHY, not just WHAT. Wants to understand the concept, not just copy code.

## Tech Stack
- **Laravel:** 13.x
- **PHP:** 8.3
- **Auth:** Laravel Breeze (blade stack)
- **Frontend:** Blade, Livewire 3, Volt, Tailwind CSS (via Vite)
- **Admin UI:** Tabler (Bootstrap-based) CSS framework — loaded via `resources/css/admin.css` and `resources/js/admin.js`
- **API Auth:** Laravel Sanctum (already installed)
- **Database:** MySQL (via XAMPP locally)
- **Queue driver:** database (for local dev)
- **Testing:** PHPUnit (Pest to be added in Phase 11)

## Phase Completion Status
| Phase | Topic | Status |
|-------|-------|--------|
| 1 | Foundation: Auth, Admin Panel, User Management | ✅ Complete |
| 2 | Organizations, Multi-Tenancy, Roles | 🔴 Not started |
| 3 | Projects, Tasks, Kanban, Activity Log | 🔴 Not started |
| 4 | Queues, Jobs, Events, Notifications | 🔴 Not started |
| 5 | Real-Time with Laravel Reverb | 🔴 Not started |
| 6 | REST API with Sanctum | 🔴 Not started |
| 7 | AI Engineering (OpenAI/Groq) | 🔴 Not started |
| 8 | Filament Super Admin Panel | 🔴 Not started |
| 9 | Billing with Stripe/Cashier | 🔴 Not started |
| 10 | Security Layer (CEH Applied) | 🔴 Not started |
| 11 | Testing with Pest | 🔴 Not started |
| 12 | Deployment & DevOps | 🔴 Not started |

## What Is Already Built (Phase 1 Complete)

### Database
- `users` table with these columns:
  - `id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`
  - `role` enum: `'user'` (default) | `'super_admin'`
  - `avatar` varchar nullable
  - `timezone` varchar default `'UTC'`
  - `two_factor_secret` text nullable (for Phase 10)
  - `two_factor_enabled` boolean default false (for Phase 10)
  - `last_login_at` timestamp nullable
  - `last_login_ip` varchar(45) nullable
- `sessions`, `cache`, `jobs` tables (Laravel defaults)
- `password_reset_tokens` table (Breeze default)

### Models
- `App\Models\User` — fillable array, casts, `isAdmin()`, `roleName()` methods

### Auth Routes & Controllers
- Breeze-generated: login, register, email verification, password reset, profile
- Routes in `routes/auth.php` and `routes/web.php`

### Admin Panel (`/admin`)
- Protected by `auth` + `App\Http\Middleware\AdminMiddleware` (checks `role === 'super_admin'`)
- **Routes** (all prefixed `admin.`):
  - `GET /admin` → `Admin\DashboardController@index`
  - `GET/POST /admin/users` → `Admin\UserController` (full resource)
- **Controllers:** `app/Http/Controllers/Admin/DashboardController.php`, `UserController.php`
- **Views:** `resources/views/admin/` using Tabler layout at `admin/layouts/app.blade.php`
- Dashboard shows: total users, new this month, verified, unverified, super admins — with ApexCharts area chart of registrations last 7 days
- Users list: searchable by name/email, filterable by role, paginated (15/page)
- Full CRUD: create, show, edit, delete users with role assignment

### Seeders
- `AdminUserSeeder` — creates `admin@taskpilot.test` / `password` with `super_admin` role + 10 demo users
- Run with: `php artisan db:seed` or `php artisan db:seed --class=AdminUserSeeder`

## Important Conventions & Decisions

### Admin vs Super Admin naming
- The URL path is `/admin` and the middleware is `AdminMiddleware`
- The database role value is `'super_admin'` (not `'admin'`) — this leaves room to add an org-level `'admin'` role in Phase 2 without confusion

### Password hashing
- The `User` model uses `'password' => 'hashed'` cast — **never use `Hash::make()` manually** when assigning to `$user->password` or passing to `User::create()`/`update()`. The model handles it automatically.

### Admin UI framework
- The admin panel uses **Tabler** (tabler.io) CSS — it's Bootstrap-based
- CSS classes like `card`, `btn`, `badge`, `form-select` are Bootstrap/Tabler
- Badge color classes: `bg-success-lt`, `bg-warning-lt`, `bg-danger-lt`, `bg-purple-lt`, `bg-blue-lt`
- Admin assets compiled separately: `resources/css/admin.css`, `resources/js/admin.js`

### withQueryString() on paginators
- Always call `->withQueryString()` on paginate() results in admin controllers so search/filter params survive pagination clicks

## File Structure (Key Files)
```
app/
  Http/
    Controllers/
      Admin/
        DashboardController.php   — admin dashboard with stats + chart
        UserController.php        — full CRUD for users
    Middleware/
      AdminMiddleware.php         — blocks non-super_admin from /admin
  Models/
    User.php                      — isAdmin(), roleName() helpers

database/
  migrations/
    0001_01_01_000000_create_users_table.php
    2026_06_30_000001_add_fields_to_users_table.php  ← Phase 1 migration
  seeders/
    AdminUserSeeder.php
    DatabaseSeeder.php

resources/views/
  admin/
    layouts/app.blade.php         — Tabler admin layout
    dashboard.blade.php           — stats cards + ApexCharts chart
    users/
      index.blade.php             — list with search + role filter
      create.blade.php            — create form with role dropdown
      edit.blade.php              — edit form with role dropdown
      show.blade.php              — profile view with last login info
  layouts/
    app.blade.php                 — Breeze user layout
    guest.blade.php               — Breeze guest layout

routes/
  web.php                         — admin routes + dashboard + profile
  auth.php                        — Breeze auth routes
```

## How to Run Locally
```bash
# Start XAMPP (Apache + MySQL)
# Then in terminal:
cd /Applications/XAMPP/xamppfiles/htdocs/kitforge
composer run dev      # starts Laravel server + queue worker + Vite + Pail logs

# First time setup:
php artisan migrate
php artisan db:seed
# Login at: http://localhost:8000/admin
# Credentials: admin@taskpilot.test / password
```

## Next Phase (Phase 2) — What to Build Next
- `organizations` table + `Organization` model
- `organization_user` pivot table (with `role` column: owner/admin/member/guest)
- `invitations` table
- Add `current_organization_id` FK to `users` table
- `SetCurrentOrganization` middleware
- `InvitationService` (creates token, sends email, handles acceptance)
- Organization switcher in navbar
- Spatie Laravel-Permission: `composer require spatie/laravel-permission`

## Reference Document
Full 12-phase project documentation (database schemas, UI mockups, code samples for all phases) is in `taskpilot-docs.html` at the project root. Open in browser and print as PDF.
