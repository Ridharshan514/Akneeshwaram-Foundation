## Summary

<!-- Briefly describe what this Pull Request changes and why. -->

## Linked Issue

<!-- Link the related GitHub Issue (e.g., Closes #1). -->
Closes #

## Type of Change

- [ ] Bug fix (non-breaking change that fixes an issue)
- [ ] Feature / Enhancement (non-breaking change that adds functionality)
- [ ] Security hardening
- [ ] Performance optimization
- [ ] Testing / Documentation / Chore

## Changes Made

- 
- 

## Verification & Testing

- [ ] `npm run lint` passes with 0 errors
- [ ] `npm test` passes
- [ ] `npm run build` succeeds without regressions
- [ ] Manually tested affected pages/endpoints locally

## Code Review Checklist

### Code Quality & Maintainability
- [ ] TypeScript types are explicit (no unnecessary `any` casts)
- [ ] Code is modular, readable, and follows existing project conventions
- [ ] No leftover debug logs, dead code, or unrelated changes

### Security
- [ ] No secrets, credentials, API keys, or private URLs introduced
- [ ] All SQL queries use PDO prepared statements
- [ ] State-changing PHP endpoints enforce `Auth::requireAuth()` and `Auth::verifyCsrf()`
- [ ] User inputs are validated and sanitized

### Performance & UX
- [ ] No unnecessary re-renders or blocking operations introduced
- [ ] Responsive layout and accessibility preserved
- [ ] CMS mutations rebuild the static JSON cache (`CacheManager::rebuild()`)
