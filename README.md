# Inzhu Aitakhyn: personal website (SE TSIS #01)
Trilingual (Kazakh, Russian, English) website: HTML, CSS, JavaScript and PHP sign-in, no dependencies.

## Structure
- `public/` files to upload to hosting (`htdocs`)
- `docs/` requirements, content and ethics, design with Mermaid diagrams, first generated output
- `tests/` browser tests and test plan

## Private files (not in the repository)
Copy private/config.example.php to config.php and content.example.php to content.php. Photos go in private/photos/.

## Run
    php -S 127.0.0.1:8000 -t public

## Test (needs Python Playwright with Chromium)
    python3 tests/browser_test.py

## Deploy
Upload the contents of `public/`, including `.htaccess`, to `htdocs` on InfinityFree.

## AI use
Built with Claude (Anthropic) as the AI assistant. The owner is responsible for reviewing content and code.

## License
No third-party code, images or fonts. Code and content: all rights reserved by the site owner.
