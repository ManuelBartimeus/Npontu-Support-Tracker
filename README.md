# 📋 Daily Applications Support Activity Tracking System

**A production-quality Laravel 12 web application for tracking daily support team activities.**

Built by: Npontu Technologies
Stack: Laravel 12 · PHP 8.3+ · MySQL · Blade · Tailwind CSS · Alpine.js · Chart.js

---

## 🚀 Quick Start

### Prerequisites

- PHP 8.2+
- Composer
- MySQL (XAMPP or Laragon recommended)
- XAMPP/Laragon running with MySQL service started

### Installation

```bash
# 1. Install dependencies
composer install

# 2. Copy environment file
cp .env.example .env

# 3. Generate application key
php artisan key:generate

# 4. Create the database (in MySQL/phpMyAdmin)
#    Create a database named: support_tracker

# 5. Run migrations and seed sample data
php artisan migrate --seed

# 6. Start the development server
php artisan serve
```

Open http://localhost:8000 in your browser.

---

## 🔐 Demo Credentials

| Role | Email | Password |
|------|-------|----------|
| Administrator | admin@example.com | password |
| Support Personnel | support1@example.com | password |
| Support Personnel | support2@example.com | password |
| Support Personnel | support3@example.com | password |

---

## 🗄️ Database Configuration

Edit `.env` to match your MySQL setup:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=support_tracker
DB_USERNAME=root
DB_PASSWORD=          # Leave empty for XAMPP default
```

---

## ✨ Features

### 🏠 Dashboard
- Today's completion rate (percentage + progress bar)
- Stats cards: Total Activities, Done, Pending, No Update
- 7-day completion trend line chart (Chart.js)
- Category distribution doughnut chart
- Activities not yet updated today (reminder panel)
- Recent updates feed
- Top contributors leaderboard (last 30 days)
- Dark mode toggle (persisted in localStorage)

### ✏️ Daily Updates
- All active activities grouped by category
- Color-coded status indicators (green = done, amber = pending, gray = not updated)
- One-click update modal with animated radio status selection
- Edit existing updates (prevents duplicate submissions)
- Auto-captures: personnel name, email, department, date, time
- Character count for remark field

### 🔄 Handover Dashboard
- Date filters: Today, Yesterday, Custom Date
- Summary cards with completion statistics
- Activity status list with colored left-border indicators
- **Timeline View**: chronological update feed with persona avatars
- Print-to-PDF button for handover sheet

### 📊 Reports
- Filter by: date range, personnel, activity, status
- Summary cards: total, done, pending, completion %
- Personnel breakdown with progress bars
- Paginated detail table
- **Export to PDF** (DomPDF — styled landscape report)
- **Export to Excel** (Maatwebsite — styled workbook)

### 🗂️ Activities
- Full CRUD (admin only for create/edit/delete)
- Category filter
- Priority badges (Critical, High, Medium, Low)
- Active/Inactive toggle
- Soft-enable: inactive activities hidden from daily updates

### 👥 User Management (Admin only)
- Create/Edit/Delete users
- Role assignment (Admin / Support)
- Avatar initials display
- Total updates count per user
- Password change (optional on edit)

### 🔍 Global Search
- Search across: activities, updates (by remark/personnel), users
- Results grouped by type with counts
- Minimum 2-character threshold

### 📜 Audit Logs (Admin only)
- Every create/update/delete is recorded
- Before/after JSON diff (expandable)
- IP address and user agent tracking
- Paginated log with timestamps

---

## 🏗️ Architecture

```
app/
├── Http/
│   ├── Controllers/           # 7 feature controllers + 4 auth controllers
│   ├── Middleware/
│   │   └── EnsureUserRole.php # role:admin middleware
│   └── Requests/              # 4 form requests + LoginRequest
├── Models/                    # User, Activity, DailyUpdate, AuditLog
├── Policies/                  # ActivityPolicy, UserPolicy
├── Services/                  # AuditService, DashboardService, ReportService
├── Exports/
│   └── ReportExport.php       # Excel export with styled headers
└── Providers/
    └── AuthServiceProvider.php
database/
├── migrations/                # 7 migrations
├── seeders/                   # DatabaseSeeder, UserSeeder, ActivitySeeder
└── factories/                 # UserFactory, ActivityFactory, DailyUpdateFactory
resources/views/
├── layouts/                   # app.blade.php, guest.blade.php
├── auth/                      # login, register, forgot/reset password
├── dashboard/                 # index with Chart.js
├── activities/                # index, create, edit
├── daily-updates/             # index with Alpine.js modal
├── handover/                  # index with timeline
├── reports/                   # index + pdf template
├── users/                     # index, create, edit
├── search/                    # index
└── audit-logs/                # index
routes/
├── web.php                    # All application routes
└── auth.php                   # Breeze auth routes
```

---

## 🛡️ Security

| Feature | Implementation |
|---|---|
| Authentication | Laravel session-based auth (Breeze) |
| Authorization | Laravel Policies + Gate (admin super-gate) |
| Role Middleware | `EnsureUserRole` → `role:admin` |
| CSRF Protection | @csrf on all forms |
| Mass Assignment | `$fillable` on all models |
| Input Validation | Form Requests with custom messages |
| Output Escaping | Blade `{{ }}` auto-escaping |
| Password Hashing | `Hash::make()` bcrypt (12 rounds) |
| Rate Limiting | Login throttle (5 attempts / lockout) |
| SQL Injection | Eloquent ORM parameterized queries |

---

## 📦 Packages

| Package | Purpose |
|---|---|
| `laravel/breeze` | Authentication scaffolding |
| `barryvdh/laravel-dompdf` | PDF report generation |
| `maatwebsite/excel` | Excel export with styled headers |

---

## 🎨 Design System

- **Primary Color**: Indigo/Violet (`#6366f1` / `#7c3aed`)
- **Success**: Emerald (`#10b981`)
- **Warning**: Amber (`#f59e0b`)
- **Font**: Inter (Google Fonts)
- **Style**: Linear/Notion-inspired dark sidebar + card-based content
- **Dark Mode**: `class` strategy, toggled via Alpine.js, persisted in localStorage

---

## 📁 Seeded Data

- **4 users**: 1 admin + 3 support personnel
- **15 activities**: Real-world support tasks (SMS, Backup, Server Health, API Validation, etc.)
- **7 days of updates**: ~80% done / 20% pending (realistic distribution)

---

## 🔧 Artisan Commands

```bash
# Re-seed fresh data
php artisan migrate:fresh --seed

# Clear all caches
php artisan optimize:clear

# Run in queue mode (if needed)
php artisan queue:work
```

