# Smart Job Scam Detection System (JobGuard)

Step 1 implementation for a production-oriented PHP + MySQL application.

## 1) Project Setup (XAMPP)

1. Put this project inside your XAMPP web root:
   - Windows: `C:\xampp\htdocs\JobGuard`
   - Linux/macOS: `/opt/lampp/htdocs/JobGuard` (or your configured doc root)
2. Start **Apache** and **MySQL** from XAMPP Control Panel.
3. Create database schema:
   - Open phpMyAdmin (`http://localhost/phpmyadmin`)
   - Import `database/schema.sql`
4. Copy config:
   - `config/config.example.php` → `config/config.php`
   - Update DB credentials if needed.

---

## 2) Folder Structure

```txt
JobGuard/
├── admin/              # Admin-only screens (keyword management, reports, analytics)
├── api/                # Future REST endpoints (AI integration, external clients)
├── auth/               # Register/login/logout handlers and auth views
├── config/             # Environment config files
├── dashboard/          # User dashboard and job scan workflows
├── database/           # SQL schema, seed data, future migrations
├── docs/               # Design docs, architecture notes
├── includes/           # Shared classes/helpers (DB, auth guard, validators)
├── public/             # Web entry point (index.php, static assets)
└── uploads/            # User uploaded files (TXT/PDF), secured and validated
```

### Why this structure?

- Keeps business modules separated (auth vs dashboard vs admin).
- Keeps reusable code in `includes/`.
- Supports a future API without breaking web modules.
- Works with plain PHP now, but can evolve into MVC later.

---

## 3) Database Schema (Normalized)

Implemented in `database/schema.sql`:

- `users` → all users + role-based access (`user`, `admin`)
- `scam_keywords` → dynamic, weighted rules for scam detection
- `job_reports` → each scan result, risk score, reasons, and matching metadata
- `report_feedback` → user-confirmed scam/safe feedback queue
- `api_keys` → optional future API integration and secure key lifecycle

### Core relationships

- `users (1) -> (many) job_reports`
- `users (1) -> (many) scam_keywords` (created-by admin)
- `job_reports (1) -> (many) report_feedback`
- `users (1) -> (many) report_feedback`
- `users (1) -> (many) api_keys`

### Indexing highlights

- Fast auth lookup: unique index on `users.email`
- Fast dashboard filtering: indexes on `job_reports.risk_level`, `created_at`
- Fast admin moderation: indexes on `report_feedback.created_at`
- Fast active rule fetch: index on `scam_keywords.is_active`

---

## 4) Security baseline (implemented in setup)

- Password storage uses bcrypt (`password_hash` field + algorithm config)
- PDO with prepared statements (`includes/Database.php`)
- UTF8MB4 enabled for safe text handling
- Upload extension + size limits predefined in config

---

## 5) Step 2 (next)

Next step will build:
1. Registration/Login/Logout module
2. Session hardening + CSRF token helper
3. Route guards for user/admin areas

