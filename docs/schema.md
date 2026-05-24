# Codentra — Database Schema Reference

> **Source of truth for the live DB shape.** When you add a migration, append both the migration entry and the resulting table here. The SQL files in `sql/` are canonical; this doc exists so Claude (and you) don't have to re-read 5 SQL files to remember a column.
>
> Engine: **InnoDB** · Charset: **utf8mb4** · Collation: **utf8mb4_unicode_ci**
>
> Last verified against schema: **2026-05-24**

---

## Migration History

| #   | File                                  | What it adds                       | Status   |
|-----|---------------------------------------|------------------------------------|----------|
| —   | `sql/schema.sql`                      | Base schema (7 tables)             | live     |
| —   | `sql/seed.sql`                        | Default admin user, categories     | live     |
| 001 | `sql/migrations/001_remember_tokens.sql` | `remember_tokens` table          | live     |
| 002 | `sql/migrations/002_lead_history.sql`    | `lead_history` table + backfill  | live     |
| 003 | `sql/migrations/003_settings_extended.sql` | Adds 19 new `settings` keys    | live     |

When adding a new migration:
1. Create `sql/migrations/00X_descriptive_name.sql`
2. Apply it manually via hPanel → phpMyAdmin on production
3. Add the row above, plus the table block below if it's a new table

---

## Tables

### `users`
Admin / editor accounts. Argon2id password hash.

| Column          | Type                            | Notes                              |
|-----------------|---------------------------------|------------------------------------|
| `id`            | INT UNSIGNED PK AI              |                                    |
| `name`          | VARCHAR(120) NOT NULL           |                                    |
| `email`         | VARCHAR(160) NOT NULL UNIQUE    | login identifier                   |
| `password_hash` | VARCHAR(255) NOT NULL           | Argon2id                           |
| `role`          | ENUM('admin','editor')          | default `editor`                   |
| `last_login_at` | DATETIME NULL                   |                                    |
| `created_at`    | DATETIME NOT NULL               |                                    |
| `updated_at`    | DATETIME NOT NULL               |                                    |
| `deleted_at`    | DATETIME NULL                   | soft delete                        |

**Indexes:** `uniq_users_email`, `idx_users_role`, `idx_users_deleted_at`

---

### `categories`
Blog post categories.

| Column        | Type                       | Notes |
|---------------|----------------------------|-------|
| `id`          | INT UNSIGNED PK AI         |       |
| `slug`        | VARCHAR(120) NOT NULL UNIQUE |     |
| `name`        | VARCHAR(120) NOT NULL      |       |
| `description` | VARCHAR(500) NULL          |       |
| `created_at`  | DATETIME NOT NULL          |       |
| `updated_at`  | DATETIME NOT NULL          |       |

**Indexes:** `uniq_categories_slug`

---

### `posts`
Blog posts (CRUD'd in Phase 9 admin).

| Column           | Type                              | Notes                               |
|------------------|-----------------------------------|-------------------------------------|
| `id`             | INT UNSIGNED PK AI                |                                     |
| `slug`           | VARCHAR(180) NOT NULL UNIQUE      |                                     |
| `title`          | VARCHAR(220) NOT NULL             |                                     |
| `excerpt`        | VARCHAR(500) NULL                 |                                     |
| `content`        | LONGTEXT NOT NULL                 | Markdown (EasyMDE)                  |
| `featured_image` | VARCHAR(255) NULL                 | path under `/uploads/posts/`        |
| `image_alt`      | VARCHAR(255) NULL                 |                                     |
| `category_id`    | INT UNSIGNED NULL FK→categories   | ON DELETE SET NULL                  |
| `author_id`      | INT UNSIGNED NULL FK→users        | ON DELETE SET NULL                  |
| `status`         | ENUM('draft','published')         | default `draft`                     |
| `views`          | INT UNSIGNED NOT NULL DEFAULT 0   |                                     |
| `published_at`   | DATETIME NULL                     |                                     |
| `created_at`     | DATETIME NOT NULL                 |                                     |
| `updated_at`     | DATETIME NOT NULL                 |                                     |
| `deleted_at`     | DATETIME NULL                     | soft delete                         |

**Indexes:** `uniq_posts_slug`, `idx_posts_status`, `idx_posts_published_at`, `idx_posts_category_id`, `idx_posts_author_id`, `idx_posts_deleted_at`

---

### `leads`
Contact form submissions. **Contract locked — see CLAUDE.md "Lead Capture Contract".**

| Column        | Type                                                                            | Notes                              |
|---------------|---------------------------------------------------------------------------------|------------------------------------|
| `id`          | INT UNSIGNED PK AI                                                              |                                    |
| `name`        | VARCHAR(120) NOT NULL                                                           |                                    |
| `email`       | VARCHAR(160) NOT NULL                                                           |                                    |
| `phone`       | VARCHAR(40) NULL                                                                |                                    |
| `company`     | VARCHAR(160) NULL                                                               |                                    |
| `service`     | ENUM('web-dev','shopify','ecommerce-mgmt','automation','other')                 | default `other`                    |
| `budget`      | VARCHAR(60) NULL                                                                |                                    |
| `message`     | TEXT NOT NULL                                                                   |                                    |
| `source`      | VARCHAR(60) NOT NULL DEFAULT 'website'                                          | e.g. `contact-page`, `home-mini`   |
| `status`      | ENUM('new','contacted','qualified','converted','lost')                          | default `new`                      |
| `notes`       | TEXT NULL                                                                       | internal                           |
| `ip_address`  | VARCHAR(45) NULL                                                                | from `Core\Request::clientIp()`    |
| `user_agent`  | VARCHAR(500) NULL                                                               |                                    |
| `created_at`  | DATETIME NOT NULL                                                               |                                    |
| `updated_at`  | DATETIME NOT NULL                                                               |                                    |
| `deleted_at`  | DATETIME NULL                                                                   | soft delete                        |

**Indexes:** `idx_leads_email`, `idx_leads_status`, `idx_leads_created_at`, `idx_leads_service`, `idx_leads_deleted_at`

---

### `lead_history` (migration 002)
Append-only audit log for the admin lead-detail timeline.

| Column       | Type                                                                  | Notes                           |
|--------------|-----------------------------------------------------------------------|---------------------------------|
| `id`         | BIGINT UNSIGNED PK AI                                                 |                                 |
| `lead_id`    | INT UNSIGNED NOT NULL FK→leads                                        | ON DELETE CASCADE               |
| `user_id`    | INT UNSIGNED NULL FK→users                                            | ON DELETE SET NULL              |
| `event_type` | ENUM('created','status_changed','notes_updated','archived')           |                                 |
| `event_data` | JSON NULL                                                             | per-event payload (old→new etc) |
| `created_at` | DATETIME NOT NULL                                                     |                                 |

**Indexes:** `idx_lead_history_lead (lead_id, created_at DESC)`, `idx_lead_history_user`, `idx_lead_history_event_type`

---

### `settings`
Key-value site configuration. 24 keys across 5 sections (general, contact, social, seo, business). See `SettingsController::CATALOG` for the full catalogue and validation rules.

| Column       | Type                          | Notes                          |
|--------------|-------------------------------|--------------------------------|
| `id`         | INT UNSIGNED PK AI            |                                |
| `key_name`   | VARCHAR(120) NOT NULL UNIQUE  |                                |
| `value`      | TEXT NULL                     |                                |
| `updated_at` | DATETIME NOT NULL             |                                |

**Indexes:** `uniq_settings_key_name`

**Reads:** cached in-process via `Models\Setting::$cache`, flushed on every write.
**Page cache:** flushed via `PageCache::flush()` after any settings save.

---

### `sessions`
DB-backed PHP sessions.

| Column          | Type                          | Notes                          |
|-----------------|-------------------------------|--------------------------------|
| `id`            | VARCHAR(128) PK               | PHP session ID                 |
| `user_id`       | INT UNSIGNED NULL FK→users    | NULL for anon                  |
| `payload`       | TEXT NOT NULL                 | serialized session data        |
| `last_activity` | INT UNSIGNED NOT NULL         | unix timestamp                 |

**Indexes:** `idx_sessions_user_id`, `idx_sessions_last_activity`

---

### `rate_limits`
Form abuse / brute force prevention.

| Column       | Type                          | Notes                                |
|--------------|-------------------------------|--------------------------------------|
| `id`         | INT UNSIGNED PK AI            |                                      |
| `key_hash`   | VARCHAR(64) NOT NULL          | sha256(ip:action)                    |
| `attempts`   | INT UNSIGNED NOT NULL         |                                      |
| `expires_at` | DATETIME NOT NULL             | sliding-window expiry                |

**Indexes:** `idx_rate_limits_key_hash`, `idx_rate_limits_expires_at`

**Limits applied:**
- `/contact` — 5/hour per IP
- `/admin/login` — 5 / 15 min per IP

---

### `remember_tokens` (migration 001)
Selector / hashed-validator pairs for "Remember me" persistent login.

| Column             | Type                          | Notes                              |
|--------------------|-------------------------------|------------------------------------|
| `id`               | INT UNSIGNED PK AI            |                                    |
| `user_id`          | INT UNSIGNED NOT NULL FK→users | ON DELETE CASCADE                 |
| `selector`         | VARCHAR(32) NOT NULL UNIQUE   | 16-byte random, hex                |
| `hashed_validator` | VARCHAR(255) NOT NULL         | sha256(validator), hex             |
| `expires_at`       | DATETIME NOT NULL             |                                    |
| `created_at`       | DATETIME NOT NULL             |                                    |

**Indexes:** `uniq_remember_tokens_selector`, `idx_remember_tokens_user_id`, `idx_remember_tokens_expires_at`

---

## Redesign Impact

**No schema changes required for R0–R6.** The redesign is view + asset only. If a future redesign-phase needs new data (e.g. case studies as DB rows), append a `migration 004_case_studies.sql` and add the table here.

Likely future tables (not yet planned):
- `case_studies` — for the placeholder case-study section once real content exists
- `testimonials` — currently hardcoded in views; could be DB-driven later
- `tags` + `post_tags` pivot — deferred Phase 9.6
- `media` — deferred Phase 9.8
- `comments` — deferred Phase 9.9

