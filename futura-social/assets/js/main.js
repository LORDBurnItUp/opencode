(() => {
  const header = document.querySelector('.fs-header');
  const toggle = document.querySelector('.fs-nav-toggle');
  if (toggle && header) {
    toggle.addEventListener('click', () => {
      const isOpen = header.classList.toggle('is-open');
      toggle.setAttribute('aria-expanded', String(isOpen));
    });
  }
})();

