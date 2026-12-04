# Agent code review, 5 Dec 2026
| # | Finding | Decision | Evidence |
|---|---|---|---|
| 1 | Attempt limit bypassed by parallel requests (25 of 40 checked) | Accepted: attempt reserved under one lock | retest 5 checked, 35 blocked |
| 2 | HTTPS redirect disabled | Deferred until the hosted site is checked | .htaccess |
| 3 | Error text announced before any error | Accepted: aria-describedby only when invalid | index.php, app.js |
| 4 | Learning section missing from navigation | Accepted | index.php; 34/34 tests |
| 5 | "2024-2026" looks finished | Rejected: owner chose this wording; "3rd year" is shown | owner decision |
| 6 | Attempt records and privacy wording disagree | Corrected: requirement wording fixed, hashing unchanged | requirements.md |
