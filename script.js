// Université TOYK — interactions de la version autonome.
'use strict';
const menu = document.getElementById('menu');
const toggle = document.querySelector('.menu-toggle');
function setMenu(open) {
  if (!menu || !toggle) return;
  menu.classList.toggle('menu-ouvert', open);
  toggle.setAttribute('aria-expanded', String(open));
  toggle.setAttribute('aria-label', open ? 'Fermer le menu' : 'Ouvrir le menu');
}
if (menu && toggle) {
  toggle.addEventListener('click', () => setMenu(toggle.getAttribute('aria-expanded') !== 'true'));
  menu.querySelectorAll('a').forEach(link => link.addEventListener('click', () => setMenu(false)));
  document.addEventListener('keydown', event => { if (event.key === 'Escape') setMenu(false); });
}
document.querySelectorAll('a[href^="#details-"]').forEach(link => {
  link.addEventListener('click', () => {
    const details = document.querySelector(link.getAttribute('href'));
    if (details instanceof HTMLDetailsElement) details.open = true;
  });
});
const form = document.getElementById('form-contact');
if (form) form.addEventListener('submit', event => {
  event.preventDefault();
  const data = new FormData(form);
  const body = `${data.get('message') || ''}\n\n${data.get('nom') || ''}\n${data.get('email') || ''}`;
  window.location.href = `mailto:contact@toyk.edu?subject=${encodeURIComponent(data.get('sujet') || '')}&body=${encodeURIComponent(body)}`;
});
