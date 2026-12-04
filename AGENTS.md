# Instructions for AI agents
## Scope
Trilingual personal website with PHP sign-in. Requirements: docs/requirements.md. No database, analytics or third-party scripts. Never commit private/config.php, private/content.php or photos.
## Commands
- Serve: `php -S 127.0.0.1:8000 -t public`
- Test: `python3 tests/browser_test.py`
## Conventions
- Every visible text has a `data-i18n` key present in `en`, `ru` and `kk` in public/i18n.js
- Insert text with textContent, never innerHTML
- No inline scripts or styles (Content Security Policy)
- Never add phone, address, grades, IDs or credentials
- Never add claims the owner has not approved
## Acceptance criteria
AC-01 to AC-11 in docs/requirements.md hold and all tests pass.
