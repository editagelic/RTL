(function () {
  const btn = document.querySelector('.hamburger');
  const menu = document.getElementById('mobileMenu');
  if (!btn || !menu) return;

  btn.addEventListener('click', () => {
    const isOpen = btn.getAttribute('aria-expanded') === 'true';
    btn.setAttribute('aria-expanded', String(!isOpen));
    // toggle hidden attribute
    if (menu.hasAttribute('hidden')) {
      menu.removeAttribute('hidden');
      document.body.classList.add('is-menu-open');
    } else {
      menu.setAttribute('hidden', '');
      document.body.classList.remove('is-menu-open');
    }
  });
})();
