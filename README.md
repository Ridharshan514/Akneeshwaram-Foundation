# Akneeswaram Foundation — Web Platform & Custom CMS

A full-stack web platform and custom Content Management System (CMS) built for a Sri Lankan community development and educational nonprofit. The application pairs a React + TypeScript single-page application (SPA) with a lightweight, dependency-free PHP 8.x REST API, an authenticated browser-based Admin Portal, and a static JSON caching layer designed to run reliably on standard cPanel shared hosting.

> **Portfolio Note:** This repository is a sanitized public portfolio version prepared from a production nonprofit website. Production credentials, private admin routes, domain verification tokens, live database dumps, and restricted media assets have been removed or replaced with environment-variable placeholders.

---

## 1. Purpose & Problem Solved

Nonprofit organizations running on affordable shared hosting (cPanel + PHP/MySQL) often face a tradeoff: either maintain a static website that requires a developer for every text or photo update, or adopt a heavy CMS platform with high maintenance and security overhead.

This project solves that problem by providing:
- A fast, SEO-structured public website for programs, bilingual (Tamil/English) event reports, photo galleries, and community contact forms.
- A self-contained browser-based Admin Panel where non-technical staff can manage blog posts, multi-photo event galleries, programs, impact statistics, team profiles, transparency documents, form submissions, newsletter subscribers, and site settings without touching source code or cPanel File Manager.
- Zero-database-overhead public reads via an atomically rebuilt static JSON cache (`api/cache/content.json`).

---

## 2. Key Features

- **Public Website (React SPA):**
  - Bilingual (English & Tamil) content support across pages and blog reports.
  - Interactive event photo galleries with full-screen keyboard-accessible lightbox (`BlogDetail.tsx`, `Gallery.tsx`).
  - Dynamic client-side SEO metadata, Open Graph/Twitter tags, canonical URLs, and Schema.org JSON-LD structured data (`SEOHead.tsx`).
  - Contact/volunteer inquiry form (`Contact.tsx`) and newsletter subscription (`NewsletterSignup.tsx`) connected to the PHP backend.
  - Built-in resilient content loader with static cache, live API fallback, and offline default data (`contentApi.ts`).
- **Custom Admin Portal (`public/admin/index.php`):**
  - WYSIWYG blog editor (Quill.js) with direct server image upload inside article content.
  - Multi-image event gallery uploader with automatic WebP conversion, thumbnail generation, and visual preview/deletion.
  - Full CRUD management for blog posts, programs, impact statistics, team members, gallery items, transparency PDFs, and sitewide settings.
  - Inbox for contact/volunteer submissions, newsletter subscriber lists, donation slip records, activity audit logs, and CSV exports.
  - Role-based user management (`admin`, `editor`, `contributor`), optional TOTP Two-Factor Authentication (2FA), and one-click full ZIP backup & restore.

---

## 3. Technology Stack

| Layer | Technologies |
| :--- | :--- |
| **Public Frontend** | React 18, TypeScript 5.8, Vite 5 (SWC), React Router v6, Tailwind CSS 3, shadcn/ui (Radix UI), Framer Motion, Lucide React, TanStack React Query |
| **Admin Frontend** | Server-rendered PHP 8.x, Vanilla ES6+ JavaScript, Tailwind CSS CDN, Quill.js 1.3.7, Lucide Icons CDN |
| **Backend API** | Vanilla PHP 8.x (zero Composer dependencies), PHP PDO, PHP GD (WebP/JPEG resizing & EXIF orientation), `fileinfo`, `ZipArchive`, native PHP `mail()` |
| **Database** | MySQL / MariaDB (primary via PDO) with automatic SQLite 3 (WAL mode) fallback for local development |
| **Web Server / Routing** | Apache (`mod_rewrite`, `mod_headers`) via `.htaccess` |
| **Tooling & Testing** | ESLint 9, Vitest 3, jsdom, React Testing Library, PostCSS / Autoprefixer |

---

## 4. System Architecture

```mermaid
flowchart TD
    subgraph Client["Browser"]
        SPA["Public React SPA<br/>(src/App.tsx)"]
        Admin["Admin Portal<br/>(public/admin/index.php)"]
    end

    subgraph WebServer["Apache + PHP 8.x Server"]
        HT[".htaccess<br/>SPA Fallback, Admin Routing & Hardening"]
        Cache["Static JSON Cache<br/>(api/cache/content.json)"]
        API["PHP REST Router<br/>(api/index.php)"]
        AuthMod["Auth & 2FA<br/>(api/auth.php)"]
        UploadMod["Media Processor<br/>(api/upload.php)"]
        CacheMgr["Cache & Sitemap Builder<br/>(api/cache.php)"]
    end

    subgraph Persistence["Storage & Database"]
        DB["MySQL / MariaDB<br/>(or SQLite Fallback)"]
        Uploads["Local Filesystem<br/>(uploads/images, thumbs, documents, videos)"]
    end

    HT --> SPA
    HT --> Admin
    SPA -->|"1. Fast Read (Primary)"| Cache
    SPA -.->|"2. Fallback Read & Form POSTs"| API
    Admin -->|"Authenticated CRUD & Uploads"| API
    API --> AuthMod
    API --> UploadMod
    API --> DB
    UploadMod --> Uploads
    API -->|"Rebuild on Mutation"| CacheMgr
    CacheMgr --> Cache
```

### Data Flow
1. **Public Reads:** `ContentContext.tsx` calls `fetchSiteContent()` in `src/services/contentApi.ts`, which fetches `/api/cache/content.json` first. If unavailable, it falls back to `/api/?action=get_content`, and finally to bundled TypeScript defaults.
2. **Admin Writes:** Authenticated requests from `public/admin/index.php` send CSRF-protected `POST` payloads to `public/api/index.php`. After updating the database via PDO prepared statements, `CacheManager::rebuild()` atomically regenerates `content.json` and `sitemap.xml`.

---

## 5. Project Directory Structure

```text
.
├── index.html                  # SPA HTML shell, base SEO tags, Google Fonts
├── package.json                # Dependencies and npm scripts
├── vite.config.ts              # Vite + React SWC configuration
├── vitest.config.ts            # Vitest + jsdom test configuration
├── tailwind.config.ts          # Tailwind theme tokens & animations
├── components.json             # shadcn/ui configuration
├── .env.example                # Environment variable template (placeholders only)
├── public/
│   ├── .htaccess               # Apache routing, SPA fallback & security rules
│   ├── robots.txt              # Crawler directives & sitemap pointer
│   ├── sitemap.xml             # XML sitemap (auto-updated by CacheManager)
│   ├── admin/
│   │   └── index.php           # Authenticated CMS Admin Portal
│   ├── api/
│   │   ├── index.php           # Central REST API router (42 actions)
│   │   ├── config.php          # Environment-driven configuration & paths
│   │   ├── db.php              # Dual-driver PDO connection & schema installer
│   │   ├── auth.php            # Sessions, CSRF, RBAC, lockout & RFC 6238 TOTP
│   │   ├── cache.php           # Static JSON cache & sitemap generator
│   │   ├── upload.php          # Image (WebP/GD), PDF & MP4 upload handler
│   │   ├── backup.php          # Full SQL + uploads ZIP backup/restore
│   │   ├── seed.php            # Initial database seeder
│   │   └── cache/              # Runtime JSON cache output directory
│   ├── data/                   # Protected SQLite directory (.htaccess denied)
│   ├── backups/                # Protected backups directory (.htaccess denied)
│   └── uploads/                # Uploaded media (PHP/CGI execution disabled)
└── src/
    ├── App.tsx                 # Root providers & React Router routes
    ├── context/
    │   └── ContentContext.tsx  # Global CMS content state provider
    ├── services/
    │   └── contentApi.ts       # Cache-first API client & typed defaults
    ├── components/             # Layout, SEOHead, NewsletterSignup, cards & ui/
    ├── pages/                  # Index, About, Projects, Blog, BlogDetail, Gallery, Contact
    ├── data/                   # Fallback blog dataset
    ├── hooks/                  # Custom React hooks
    └── test/                   # Vitest test setup & specs
```

---

## 6. Frontend Architecture

- **Routing:** Defined in `src/App.tsx` using `react-router-dom` (`BrowserRouter`). All unknown client routes render `NotFound.tsx`, while Apache `.htaccess` rewrites non-file requests to `/index.html`.
- **State Management:** `ContentProvider` (`src/context/ContentContext.tsx`) loads the unified site payload once on mount and exposes `settings`, `stats`, `blogPosts`, `programs`, `team`, `gallery`, and `documents` via `useContent()`.
- **UI & Styling:** Tailwind CSS utility classes paired with CSS custom properties in `src/index.css` and accessible Radix UI primitives in `src/components/ui/`.
- **SEO Management:** `src/components/SEOHead.tsx` updates document titles, meta descriptions, canonical links, Open Graph tags, and JSON-LD scripts per route, with defensive error handling for localized date strings.

---

## 7. Backend Architecture

The backend is implemented in vanilla PHP 8.x (`public/api/`) with no external Composer packages so it deploys cleanly on shared cPanel hosting:

- **Routing (`public/api/index.php`):** Dispatches 42 `?action=...` endpoints across public reads, public form submissions, authentication, CMS CRUD, CSV exports, user/2FA management, and backup/restore.
- **Media Processing (`public/api/upload.php`):** Verifies MIME types via `finfo_file`, checks `%PDF-` magic bytes for documents, enforces a 60 MB cap on MP4 uploads, auto-orients JPEGs via EXIF, resizes oversized images, and encodes outputs + thumbnails as WebP (or JPEG fallback) using GD.
- **Static Caching (`public/api/cache.php`):** Serializes published records into `api/cache/content.json.tmp` with `LOCK_EX` and atomically renames it to `api/cache/content.json`.
- **Backups (`public/api/backup.php`):** Streams a ZIP containing a generated `database.sql` dump and the `uploads/` directory, and supports full restoration.

---

## 8. Database Architecture

`Database::getConnection()` in `public/api/db.php` connects via **PHP PDO** to MySQL/MariaDB when credentials are configured, or falls back automatically to **SQLite 3** (`PRAGMA journal_mode = WAL`) at `public/data/akneeswaram.db` for zero-config local development.

`Database::ensureSchema()` automatically initializes 13 tables:

| Table | Purpose |
| :--- | :--- |
| `users` | Admin/editor/contributor accounts, bcrypt hashes, 2FA secrets, lockout state |
| `settings` | Key-value store for site texts, contact details, SEO defaults, and layout toggles |
| `blog_posts` | Articles, HTML body, featured image, JSON event gallery, status, SEO fields |
| `programs` | Initiatives with category tags, media, status, dates, locations, archive flag |
| `impact_stats` | Bilingual (EN/TA) numerical impact counters with prefix/suffix |
| `team_members` | Leadership/volunteer profiles, bilingual roles/bios, visibility & order |
| `gallery_albums` | Media album groupings and cover images |
| `gallery_items` | Individual photos/videos linked to albums with thumbnails and alt text |
| `documents` | Downloadable transparency PDFs with file size, year, and download counter |
| `form_submissions` | Contact and volunteer inquiries with read/unread status and IP |
| `newsletter_subscribers` | Unique subscriber emails and subscription timestamps |
| `donations` | Bank transfer donation records, slip image references, and verification status |
| `activity_logs` | Audit trail of logins and CMS modifications |

---

## 9. Authentication & Role-Based Access Control

Implemented in `public/api/auth.php`:
- **Sessions:** `HttpOnly`, `SameSite=Strict`, HTTPS-aware `Secure` cookies, 1-hour lifetime, and `session_regenerate_id(true)` after login.
- **Passwords:** Bcrypt hashing (`PASSWORD_BCRYPT`).
- **Brute-Force Lockout:** Locks an account for 15 minutes after 5 consecutive failed login attempts.
- **CSRF Verification:** Every state-changing request validates a session-bound random token using `hash_equals()`.
- **Two-Factor Authentication (2FA):** Pure-PHP RFC 6238 TOTP generator/verifier (`SHA-1`, Base32, 30-second window with ±1 step tolerance) compatible with standard authenticator apps.
- **Roles:**
  - `admin`: Full access including user management, 2FA/security settings, and backup/restore.
  - `editor`: Full content management (publish/edit/delete posts, programs, media, submissions).
  - `contributor`: Can upload media and save blog posts as `draft` only (cannot publish directly).

---

## 10. API Integrations & External Services

- **Internal API:** `/api/?action=...` and `/api/cache/content.json`.
- **Google Fonts:** Loads `Inter` and `Playfair Display`.
- **Admin Portal CDNs:** Tailwind CSS Play CDN, Quill.js 1.3.7, and Lucide Icons (`unpkg.com`).
- **Google Maps:** Outbound link on the Contact page (no API key required).
- **Email Delivery:** Native PHP `mail()` for admin notifications on contact form submissions.
- **Donations:** Uses manual bank-transfer slip submission rather than an external payment gateway.

---

## 11. Environment Variables & Configuration

See [`.env.example`](.env.example) for all supported variables:

| Variable | Description |
| :--- | :--- |
| `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS` | MySQL/MariaDB credentials (leave `DB_PASS` empty to use SQLite locally) |
| `DEFAULT_ADMIN_SLUG` | Non-guessable URL path for the Admin Portal (sync with `public/.htaccess`) |
| `AUTH_SALT` | Random 64-character secret salt |
| `DEFAULT_ADMIN_EMAIL`, `DEFAULT_ADMIN_PASSWORD` | Bootstrap admin credentials used only when `users` is empty |
| `ADMIN_NOTIFICATION_EMAIL` | Destination email for contact/volunteer form alerts |

---

## 12. Local Installation

Prerequisites: **Node.js 18+**, **npm**, and **PHP 8.x** (optional, required only if running the PHP backend/admin locally).

```bash
git clone <your-repository-url>
cd Akneeshwaram-Foundation
npm install
cp .env.example .env
```

---

## 13. Local Development

### Frontend Only (uses bundled fallback data if PHP is not running)
```bash
npm run dev
```
The Vite dev server runs at `http://localhost:8080`.

### Full-Stack Local Testing (with PHP 8.x & SQLite)
Build the frontend so `dist/` contains both the SPA and PHP files, then serve `dist/` with PHP's built-in server:
```bash
npm run build
php -S localhost:8000 -t dist
```
- Public site: `http://localhost:8000/`
- Admin panel: `http://localhost:8000/admin/index.php`

---

## 14. Build & Testing

```bash
# Run unit tests (Vitest + jsdom)
npm test

# Run ESLint across TypeScript/React source
npm run lint

# Build production bundle into dist/
npm run build
```

---

## 15. Database Setup

- **Local Development (SQLite):** No manual setup required. On the first API request with an empty `DB_PASS`, `public/api/db.php` automatically creates `public/data/akneeswaram.db`, runs `ensureSchema()`, and seeds the initial admin user.
- **Production (MySQL / MariaDB):** Create an empty database and user in cPanel, set `DB_HOST`, `DB_NAME`, `DB_USER`, and `DB_PASS` in your server environment (or local `config.php` outside version control), and visit `/api/?action=get_content` once to trigger automatic table creation.

---

## 16. Security Considerations

- Always configure a unique `DEFAULT_ADMIN_SLUG`, strong `AUTH_SALT`, and strong admin password before deploying.
- Enable 2FA from the Admin Portal's Security tab for all administrator accounts.
- Verify that Apache honors `.htaccess` rules (`AllowOverride All`) so `data/`, `backups/`, and script execution in `uploads/` remain blocked.
- Review `SECURITY.md` for vulnerability reporting guidelines.

---

## 17. Live Website

- **Production Website:** [https://akneeswaram.org](https://akneeswaram.org)
- **Key Public Routes:**
  - Home: [https://akneeswaram.org/](https://akneeswaram.org/)
  - About & Leadership: [https://akneeswaram.org/about](https://akneeswaram.org/about)
  - Programs & Initiatives: [https://akneeswaram.org/projects](https://akneeswaram.org/projects)
  - Bilingual Blog & Event Reports: [https://akneeswaram.org/blog](https://akneeswaram.org/blog)
  - Photo Gallery: [https://akneeswaram.org/gallery](https://akneeswaram.org/gallery)
  - Contact & Inquiries: [https://akneeswaram.org/contact](https://akneeswaram.org/contact)

*(Admin Portal screenshots are intentionally omitted from the public repository to avoid exposing live operational data.)*

---

## 18. License

This portfolio repository is licensed under the [MIT License](LICENSE).

---

## 19. Future Improvements

- Replace Admin Portal CDN dependencies (Tailwind CDN, Quill CDN) with locally bundled assets for offline resilience and strict Content-Security-Policy (CSP) compliance.
- Add automated PHP integration tests (PHPUnit) covering API actions, CSRF rejection, RBAC boundaries, and upload validation.
- Integrate SMTP authentication (e.g., PHPMailer) instead of raw PHP `mail()` for higher email deliverability.
- Remove unused UI scaffolding packages from `package.json` to reduce dependency footprint.
