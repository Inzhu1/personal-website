# Design
## Sitemap
index.php: Home, Education, Interests, Learning, Projects, Beyond code, Plans, Contact, Privacy. login.php, profile.php, 404.html.
## Wireframes
```
Desktop                                Mobile
[IA] nav links ............ [KZ RU EN]  [IA]    [KZ RU EN][Menu]
| Intro text          | Monogram |      | Intro      |
| Education timeline             |      | Monogram   |
| Course | Course | Course       |      | Education  |
| Project      | Project         |      | Course     |
| Hobbies | Achievements | Activ |      | Course     |
| Plans                          |      | ...        |
| Contact text | Form            |      | Form       |
```
## Sequence diagram
```mermaid
sequenceDiagram
  actor V as Visitor
  participant P as Page
  participant A as app.js
  participant D as i18n.js
  V->>P: select language
  P->>A: click
  A->>D: read dictionary
  A->>P: replace texts, title, lang
  A->>A: save choice (URL, localStorage)
```
## Component diagram
```mermaid
flowchart LR
  HTML[index.php] --> CSS[styles.css]
  HTML --> I18N[i18n.js: content]
  HTML --> APP[app.js: behaviour]
  APP --> I18N
  APP --> LS[(localStorage)]
  APP --> MAIL[mail app]
```
## Architecture
Public page with client-side language switching, plus PHP for sign-in (login.php, profile.php, photo.php, logout.php, auth.php). No database: password hash in private/config.php.
Private texts are rendered on the server, so they never reach anonymous visitors. Navigation uses anchors. Language switching replaces elements marked data-i18n. Only the language code is stored, in the browser. English text in the HTML is the fallback without JavaScript.
## Sign-in sequence
```mermaid
sequenceDiagram
  actor V as Visitor
  participant L as login.php
  participant C as private/config.php
  participant P as profile.php
  V->>L: username, password, CSRF token
  L->>C: read hash
  L->>L: password_verify, attempt limit
  L->>V: new session, redirect
  V->>P: request with session
  P->>V: private profile
```
## Decisions and trade-offs
1. Plain HTML/CSS/JS instead of a framework: small, easy to explain and upload; repeated markup is written by hand.
2. One dictionary file instead of three HTML copies: consistent structure; non-English versions need JavaScript and are weaker for search engines.
3. mailto form instead of server code: nothing stored, no spam backend; needs a configured mail app, so the address is also shown.
4. System fonts: no external requests; look differs slightly between devices.

Reuse: no third-party components.

5. One shared viewer account without a database: simple to review; the password must be changed if it leaks.
