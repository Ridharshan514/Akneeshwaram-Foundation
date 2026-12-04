# Contributing

This repository is maintained as a public engineering portfolio showcasing the architecture and implementation of the Akneeswaram Foundation web platform and custom CMS.

## Guidelines

- Keep pull requests focused on bug fixes, documentation accuracy, accessibility, or code quality improvements.
- Never commit real credentials, `.env` files, database files (`.db`, `.sqlite`, `.sql`), or private media assets.
- Run linting and tests before submitting changes:

```bash
npm run lint
npm test
npm run build
```

## Code Style

- Frontend code uses TypeScript, React functional components, and Tailwind CSS utility classes.
- Backend code uses strict-typed vanilla PHP 8.x with PDO prepared statements and zero Composer dependencies to maintain compatibility with standard shared hosting environments.
