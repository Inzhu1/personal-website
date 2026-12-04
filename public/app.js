'use strict';
const EMAIL = 'iaitakhyn@gmail.com';
const $ = s => document.querySelector(s);
const $$ = s => document.querySelectorAll(s);
let lang = 'en';

function readSaved() { try { return localStorage.getItem('lang'); } catch (e) { return null; } }

function setLang(code) {
  lang = Object.prototype.hasOwnProperty.call(I18N, code) ? code : 'en';
  const t = I18N[lang];
  document.documentElement.lang = lang;
  const page = document.body.dataset.page;
  document.title = page === '404' ? t.nfT : t.title;
  const meta = $('meta[name="description"]');
  if (meta) meta.content = t.desc;
  $$('[data-i18n]').forEach(el => { el.textContent = t[el.dataset.i18n]; });
  $$('[data-i18n-alt]').forEach(el => { el.alt = t[el.dataset.i18nAlt]; });
  $$('a.login').forEach(el => { el.href = 'login.php?lang=' + lang; });
  $$('[data-lang]').forEach(b => b.setAttribute('aria-pressed', String(b.dataset.lang === lang)));
}

function chooseLang(code) {
  setLang(code);
  try { localStorage.setItem('lang', lang); } catch (e) { /* storage blocked */ }
  const url = new URL(location.href);
  url.searchParams.set('lang', lang);
  history.replaceState(null, '', url);
}

$$('[data-lang]').forEach(b => b.addEventListener('click', () => chooseLang(b.dataset.lang)));
setLang(new URLSearchParams(location.search).get('lang') || readSaved() || 'en');

const menu = $('#menu'), nav = $('#nav');
if (menu) {
  const toggle = open => { nav.classList.toggle('open', open); menu.setAttribute('aria-expanded', String(open)); };
  menu.addEventListener('click', () => toggle(!nav.classList.contains('open')));
  nav.addEventListener('click', e => { if (e.target.tagName === 'A') toggle(false); });
  document.addEventListener('keydown', e => { if (e.key === 'Escape') toggle(false); });
}

const form = $('#form');
if (form) form.addEventListener('submit', e => {
  e.preventDefault();
  const name = $('#name'), msg = $('#msg');
  const checks = [[name, name.value.trim().length > 0, '#nameErr'], [msg, msg.value.trim().length >= 10, '#msgErr']];
  checks.forEach(([field, valid, err]) => { $(err).hidden = valid; field.setAttribute('aria-invalid', String(!valid)); if (valid) field.removeAttribute('aria-describedby'); else field.setAttribute('aria-describedby', err.slice(1)); });
  const bad = checks.find(c => !c[1]);
  $('#ok').hidden = Boolean(bad);
  if (bad) { bad[0].focus(); return; }
  const body = msg.value.trim() + '\n\n' + name.value.trim();
  location.href = 'mailto:' + EMAIL + '?subject=' + encodeURIComponent(I18N[lang].subject) + '&body=' + encodeURIComponent(body);
});
