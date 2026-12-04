# Requirements baseline (3 Dec 2026)
## Audience and goals
KBTU teachers and TAs, future master's programmes, employers. Goal: learn who the owner is, what she studied and built, and contact her.
## Scope / constraints / exclusions
Scope: one trilingual (KK/RU/EN) public page, a sign-in page, a private profile and a 404 page. Constraints: free InfinityFree hosting, no paid tools, deadline 6 Dec 2026.
Excluded: database, analytics, grades, phone, address, documents.
Change 4 Dec 2026: blue redesign; sign-in, private profile and photos added; languages and interests added.
Threat model: an anonymous visitor tries to read the private profile or photos, guess the password, forge requests or reuse a session. Controls: server-side check on every private page and photo, hashed password, 5 attempts per 15 minutes, CSRF token, new session ID at sign-in, 15 minute idle timeout, deny rule on private/. Not covered: a leaked shared password or a compromised hosting account.
## Risks
R1 short deadline; R2 inaccurate Kazakh text; R3 unverified claims; R4 hosting/SSL delay; R5 email address harvested by bots.
## Functional requirements
- FR-01 Home introduction with name and major
- FR-02 Language switch KK/RU/EN, available while scrolling
- FR-03 Chosen language is kept (URL ?lang= and local storage)
- FR-04 Education: KBTU, major, high school
- FR-05 Learning portfolio with courses and skills
- FR-06 Projects with safe links
- FR-07 Interests, achievements, activities
- FR-08 Future plans
- FR-09 Contact form that validates input and opens the visitor's mail app
- FR-10 Privacy statement
- FR-11 Not-found page in three languages
- FR-12 Sign-in with username and password
- FR-13 Private profile and photos visible only after sign-in; sign-out
## Non-functional requirements
- NFR-01 Responsiveness: no horizontal scroll from 360 px to 1440 px
- NFR-02 Usability: every section reachable from the navigation
- NFR-03 Accessibility: semantic HTML, keyboard use, visible focus, labels, AA text contrast
- NFR-04 Privacy: no tracking; the only server record is hashed IP addresses of recent sign-in attempts, used for the attempt limit and pruned at the next sign-in
- NFR-05 Security: HTTPS, no secrets, no third-party scripts, Content Security Policy
- NFR-06 Performance: total page assets under 150 KB
- NFR-07 Maintainability: texts separated (i18n.js) from markup and styles
## User stories and acceptance criteria
- US-01 Visitor reads in my language. AC-01: Given the page is open, When I choose KK, RU or EN, Then all texts, title, description and html lang change.
- US-02 Returning visitor. AC-02: Given I chose a language, When I reload, Then it is still selected.
- US-03 Mobile visitor. AC-03: Given a 360 px screen, When I open the page, Then there is no horizontal scroll and the menu works.
- US-04 Teacher checks education. AC-04: Given the home page, When I select Education, Then KBTU, major and school are shown.
- US-05 Recruiter views projects. AC-05: Given Projects, When I select a code link, Then the GitHub repository opens.
- US-06 Visitor contacts the owner. AC-06: Given an empty or invalid form, When I submit, Then errors appear in the selected language. AC-07: Given valid input, When I submit, Then a mail draft is prepared.
- US-07 Visitor with a wrong URL. AC-08: Given a missing address on the host, When opened, Then the 404 page offers a way home.
- US-08 Invited visitor reads the private profile. AC-09: Given no session, When I open the profile or a photo, Then access is refused. AC-10: Given a wrong password, Then access is refused; after 5 failures further attempts are blocked. AC-11: Given the correct password, Then the profile opens, and after sign-out it is closed.
## Backlog
| Priority | Item | Iteration |
|---|---|---|
| Must | FR-01..FR-06, FR-08, FR-10, NFR-01, NFR-07 | 1 |
| Must | FR-07, FR-09, FR-11, NFR-03..NFR-06 | 1 |
| Must | Owner review of texts, fixes from testing, deployment | 2 |
| Must | FR-12, FR-13, redesign | 2 |
| Could | Custom domain | not planned |

## Teacher checkpoints
None held as of 3 Dec 2026. Add date, feedback and changes here if one takes place.
