// Kontrol navigasi mobile, state scroll navbar, dan penanda hash aktif.
export function initNavbar() {
  const navbar = document.querySelector('.navbar');
  const menuBtn = document.getElementById('mobileMenuBtn');
  const menu = document.getElementById('navLinks');
  if (!navbar || !menuBtn || !menu) return;

  const icon = menuBtn.querySelector('i');

  function setOpen(open) {
    menu.classList.toggle('open', open);
    menuBtn.setAttribute('aria-expanded', String(open));
    if (icon) {
      icon.className = open ? 'fa-solid fa-xmark' : 'fa-solid fa-bars';
    }
  }

  menuBtn.setAttribute('aria-expanded', 'false');

  menuBtn.addEventListener('click', (e) => {
    e.stopPropagation();
    setOpen(!menu.classList.contains('open'));
  });

  menu.addEventListener('click', (e) => {
    if (e.target.closest('a, button')) {
      setOpen(false);
    }
  });

  document.addEventListener('click', (e) => {
    if (!navbar.contains(e.target) && menu.classList.contains('open')) {
      setOpen(false);
    }
  });

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && menu.classList.contains('open')) {
      setOpen(false);
      menuBtn.focus();
    }
  });

  window.addEventListener('resize', () => {
    if (window.innerWidth >= 1080 && menu.classList.contains('open')) {
      setOpen(false);
    }
  });

  function onScroll() {
    navbar.classList.toggle('scrolled', window.scrollY > 8);
  }
  onScroll();
  window.addEventListener('scroll', onScroll, { passive: true });
}
