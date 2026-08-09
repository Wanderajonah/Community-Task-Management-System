# Community Task Management System

Production-ready PHP 8 MVC application for the Community-Based Task Management System described in the Group C report for Banda, Nakawa Division.

## What It Implements

- Public marketplace website with CMS-driven FAQs, testimonials, partners, categories, popular workers, latest jobs and contact/newsletter forms.
- Role-based authentication for Admin, Client and Worker.
- Worker and client dashboards.
- Task CRUD, search, filters, applications, hiring, rejection, status tracking and ratings.
- Worker profile, availability, experience, portfolio and verification workflow.
- Admin dashboard with users, workers, tasks, categories, CMS, announcements, events, testimonials, partners, reports, analytics and audit logs.
- Database notifications, chat, read status, community notice board and fraud alerts.
- CSV, Excel and PDF exports. Excel/PDF use PhpSpreadsheet and Dompdf when Composer dependencies are installed.
- PDO prepared statements, password hashing, CSRF protection, XSS escaping, session regeneration, role middleware, rate limiting, audit logs and error logs.
- Leaflet/OpenStreetMap mapping for Banda and task locations.

## Requirements

- PHP 8.0+
- MySQL 8.0+ or MariaDB 10.4+
- Apache with `mod_rewrite`
- Composer for PDF, Excel and email vendor packages
- XAMPP/LAMP compatible environment

## Installation

1. Put this project inside your Apache web root, for example `htdocs/groupc`.
2. Create the database and tables:

```sql
SOURCE database/sql/schema.sql;
```

The `seed.sql` file seeds realistic Banda demo data (8 organisations, job announcements, paid and volunteer job adverts, applications with CV/letter references) and is idempotent. It is safe to run more than once:

```sql
SOURCE database/sql/seed.sql;
```

Register additional accounts through the app's public registration form.

3. Configure environment variables in Apache, system environment, or update `app/config/database.php`.
4. Install optional production libraries:

```bash
composer install --no-dev --optimize-autoloader
```

5. Ensure these folders are writable by Apache:

```text
storage/logs
storage/uploads
```

6. Open:

```text
http://localhost/groupc/public
```

## Registration

Demo users are seeded with unknown passwords; reset them in the admin panel or create new accounts through the app's registration form.

### Sign in with Google

The app supports Sign in with Google (OAuth 2.0). To enable it:

1. Create an OAuth 2.0 Client ID at https://console.cloud.google.com/apis/credentials (type *Web application*).
2. Add `https://your-domain/auth/google/callback` (and `http://localhost:8080/auth/google/callback` for local testing) to the **Authorised redirect URIs**.
3. Set these environment variables for the web server:

```bash
GOOGLE_CLIENT_ID=xxxxx.apps.googleusercontent.com
GOOGLE_CLIENT_SECRET=GOCSPX-xxxxx
```

4. Run the migration to add the `google_id` and `avatar` columns:

```sql
SOURCE database/sql/migration_v3.sql;
```

First-time Google users are asked to pick an account type (worker/client) and phone number before the account is created. Existing accounts with the same email are linked automatically.

## Folder Structure

- `app/config`: application and database configuration.
- `app/core`: router, controller, model, database, security, mail and export services.
- `app/controllers`: request handlers for public pages, auth, dashboards, tasks, admin, chat and community.
- `app/models`: PDO-backed domain repositories.
- `app/views`: layouts and module views.
- `app/middleware`: authentication and authorization middleware.
- `app/routes`: route definitions.
- `public`: front controller and browser assets.
- `database/sql`: schema, migration and seed files. `schema.sql` is the canonical schema, `migration_v2.sql` adds the CTMS report fields (organisations, job advert fields, applications documents), and `seed.sql` is idempotent Banda demo data.
- `storage/logs`: application error logs.
- `storage/uploads`: secure uploaded files.

## Deployment Notes

- Point the Apache virtual host document root to `public`.
- Keep database credentials outside Git using environment variables.
- Run HTTPS in production so session cookies use secure transport.
- Configure real SMTP for PHPMailer before enabling external email delivery.
- Register the first real accounts through the app and assign roles via the admin dashboard.

## API Notes

The app is page-first MVC. AJAX-capable forms use the same routes with CSRF protection. JSON endpoints can be added through `Request::wantsJson()` without changing the routing layer.
