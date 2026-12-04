# Security Policy

## Scope

This repository is a sanitized public portfolio version of the Akneeswaram Foundation web platform and custom CMS. Production credentials, database dumps, private admin URLs, and personal records are excluded from this repository.

## Reporting a Vulnerability

If you discover a security issue in this codebase, please report it responsibly rather than opening a public GitHub issue:

1. Contact the repository maintainer privately via GitHub profile contact information.
2. Include a clear description of the vulnerability, affected file(s), and reproduction steps.
3. Allow reasonable time for review and remediation before any public disclosure.

## Security Practices Implemented

- **Password Storage:** Bcrypt hashing via PHP `password_hash(..., PASSWORD_BCRYPT)`.
- **Session Hardening:** `HttpOnly`, `SameSite=Strict`, HTTPS-aware `Secure` cookies, and session ID regeneration on login.
- **CSRF Protection:** Per-session cryptographically random tokens verified with timing-safe `hash_equals()`.
- **Brute-Force Defense:** Per-account failed login tracking with temporary lockout after repeated failures.
- **Two-Factor Authentication:** Pure-PHP RFC 6238 TOTP support compatible with standard authenticator apps.
- **Upload Validation:** Server-side MIME inspection (`fileinfo`), PDF magic-byte checks (`%PDF-`), image re-encoding via PHP GD, and script execution disabled in `public/uploads/.htaccess`.
- **Database Access:** Parameterized PDO prepared statements across all database queries.
- **Directory Protection:** Apache `.htaccess` rules deny direct HTTP access to `data/`, `backups/`, and sensitive file extensions (`.db`, `.sqlite`, `.sql`, `.env`, `.log`).
