# JobGuard — Smart Job Scam Detection System

This repository now includes:

1. **A polished landing website clone-style implementation** in `public/` (Bootstrap + custom CSS/JS + local SVG assets).
2. **Step 1 backend architecture setup** (folders + DB schema + config baseline for PHP/MySQL).

## Run locally (XAMPP)

1. Place project under `htdocs/JobGuard`.
2. Start Apache + MySQL.
3. Open:
   - `http://localhost/JobGuard/public/` for the landing page.

## Backend setup (step 1)

1. Import `database/schema.sql` using phpMyAdmin.
2. Copy `config/config.example.php` to `config/config.php`.
3. Update DB credentials based on local environment.

## Project structure

```txt
JobGuard/
├── admin/
├── api/
├── auth/
├── config/
├── dashboard/
├── database/
├── docs/
├── includes/
├── public/
│   ├── index.php
│   └── assets/
│       ├── css/style.css
│       ├── js/main.js
│       └── images/*.svg
└── uploads/
```

## Notes

- The landing UI is fully responsive and uses local image assets in SVG format.
- The codebase is organized so you can continue with auth + detection engine modules next.
