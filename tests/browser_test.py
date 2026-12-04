"""Browser checks. Run from the repository root: python3 tests/browser_test.py"""
import os, pathlib, socket, subprocess, time
from playwright.sync_api import sync_playwright

with socket.socket() as sk:
    sk.bind(("127.0.0.1", 0)); port = sk.getsockname()[1]
srv = subprocess.Popen(["php", "-S", f"127.0.0.1:{port}", "-t", "public"], stdout=subprocess.DEVNULL, stderr=subprocess.DEVNULL)
time.sleep(1)
base = f"http://127.0.0.1:{port}/"
results = []
def check(tid, name, ok): results.append(ok); print(f"{tid} {'PASS' if ok else 'FAIL'} {name}")

with sync_playwright() as p:
    b = p.chromium.launch(); pg = b.new_page(); errors = []
    pg.on("pageerror", lambda e: errors.append(str(e)))
    pg.on("console", lambda m: m.type == "error" and errors.append(m.text))
    pg.goto(base)
    check("T01", "all i18n keys exist in 3 languages", pg.evaluate("['kk','ru'].every(l=>Object.keys(I18N.en).join()===Object.keys(I18N[l]).join())"))
    for code in ("kk", "ru", "en"):
        pg.click(f"[data-lang={code}]")
        check("T02", f"switch to {code}", pg.evaluate(f"document.documentElement.lang==='{code}' && document.title===I18N.{code}.title && [...document.querySelectorAll('[data-i18n]')].every(e=>e.textContent===I18N.{code}[e.dataset.i18n])"))
    pg.click("[data-lang=ru]"); pg.goto(base)
    check("T03", "language kept after reload", pg.evaluate("document.documentElement.lang") == "ru")
    for w in (360, 390, 768, 1440):
        pg.set_viewport_size({"width": w, "height": 800})
        for code in ("kk", "ru", "en"):
            pg.click(f"[data-lang={code}]")
            check("T04", f"no horizontal scroll {w}px {code}", pg.evaluate("document.documentElement.scrollWidth<=innerWidth"))
    pg.set_viewport_size({"width": 360, "height": 740})
    pg.click("#menu"); opened = pg.is_visible("#nav"); pg.click("#nav a[href='#education']")
    check("T05", "mobile menu opens, navigates, closes", opened and not pg.is_visible("#nav") and pg.url.endswith("#education"))
    check("T06", "anchors have targets", pg.evaluate("[...document.querySelectorAll('a[href^=\"#\"]')].every(a=>document.querySelector(a.getAttribute('href')))"))
    pg.click("#form button")
    check("T07", "empty form shows errors", pg.is_visible("#nameErr") and pg.is_visible("#msgErr"))
    pg.fill("#name", "Test"); pg.fill("#msg", "short"); pg.click("#form button")
    check("T08", "short message rejected", pg.is_visible("#msgErr") and not pg.is_visible("#nameErr"))
    pg.fill("#msg", "A long enough test message"); pg.click("#form button")
    check("T09", "valid input accepted (mail app itself not tested)", pg.is_visible("#ok") and not pg.is_visible("#msgErr"))
    pg.goto(base + "?lang=zz")
    check("T10", "unknown language falls back to en", pg.evaluate("document.documentElement.lang") == "en")
    pg.goto(base + "404.html?lang=kk")
    check("T11", "404 page translated", pg.inner_text("h1") == "Бет табылмады")
    check("T12", "no console or CSP errors", not errors)
    if errors: print(errors)
    errors_before = list(errors)
    att = pathlib.Path("public/private/attempts.json"); att.unlink(missing_ok=True)
    pg.goto(base + "profile.php?lang=ru")
    check("T13", "private page redirects anonymous visitor", "login.php" in pg.url)
    check("T14", "private photo refused without login", pg.request.get(base + "photo.php?f=x.jpg").status == 403)
    def sign(pw):
        pg.fill("#user", "teacher"); pg.fill("#password", pw); pg.click("form button")
    sign("wrong-password")
    check("T15", "wrong password rejected", "login.php" in pg.url and pg.is_visible(".error"))
    pw = os.environ.get("SITE_PASSWORD")
    if pw:
        sign(pw)
        check("T16", "correct password opens profile", "profile.php" in pg.url)
        for code in ("kk", "ru", "en"):
            pg.click(f".langs a[lang={code}]")
            check("T17", f"profile in {code}", pg.evaluate("document.documentElement.lang") == code and pg.evaluate("document.documentElement.scrollWidth<=innerWidth"))
        pg.click("form button")
        pg.goto(base + "profile.php")
        check("T18", "sign out closes access", "login.php" in pg.url)
    for _ in range(6): sign("wrong-password")
    r = pg.inner_text(".error")
    check("T19", "blocked after 5 failures", "Too many" in r)
    att.unlink(missing_ok=True)
    b.close()
srv.terminate()
print(f"{sum(results)}/{len(results)} passed")
