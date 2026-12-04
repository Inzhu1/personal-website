# Traceability and test results
Automated run: 4 Dec 2026, local PHP server, headless Chromium, 34/34 checks passed (set SITE_PASSWORD to include sign-in checks).
| Criterion / requirement | Test | Result |
|---|---|---|
| AC-01 language switch | T01, T02 | Pass |
| AC-02 language kept | T03 | Pass |
| AC-03 mobile layout and menu | T04, T05 | Pass |
| AC-04 education reachable | T05 (menu link), T06 | Partial; content check M1 |
| AC-05 project links open | M2 | Not run |
| AC-06 invalid form | T07, T08 (language of errors: T02) | Pass |
| AC-07 mail draft | T09, M3 | Form accepted; mail app not run |
| AC-08 404 page | T11, M4 | Translation pass; host check not run |
| FR-03 fallback | T10 | Pass |
| NFR-05 CSP, no errors | T12 | Pass |
| AC-09 private access refused | T13, T14 | Pass |
| AC-10 wrong password, limit | T15, T19 | Pass |
| AC-11 sign-in and sign-out | T16, T17, T18 | Pass |

## Manual and deployed checks (fill in after running)
| ID | Check | Date | Result | Evidence |
|---|---|---|---|---|
| M1 | Education shows KBTU, major, school | | | |
| M2 | Both GitHub links open | | | |
| M3 | Form opens mail draft | | | |
| M4 | Wrong address shows 404 page | | | |
| M5 | HTTPS opens without warning | | | |
| M6 | Kazakh letters correct on the live site | | | |
| M7 | Keyboard only: Tab, Enter, Escape | | | |
| M8 | Second browser (Safari or Firefox) | | | |
| M9 | Real phone, three languages | | | |
| M10 | On host: private/photos/ file address is refused (403) | | | |
| M11 | On host: sign-in, photos, sign-out | | | |

## User test with another person
Tester (role only): ____  Date: ____  Device: ____
Tasks: switch language; find the school; open a project; send a message.
| Observation | Defect | Correction | Retest |
|---|---|---|---|
| | | | |

## Run of 5 Dec 2026 (after agent review)
34/34 automated checks passed. Extra check: 40 parallel wrong passwords, 5 were verified and 35 blocked.
