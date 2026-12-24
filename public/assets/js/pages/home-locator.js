(() => {
  'use strict';
  const section = document.querySelector('.ecw-locator-section');
  const motion = window.matchMedia('(prefers-reduced-motion: reduce)');
  if (!section || motion.matches || !('IntersectionObserver' in window)) return;
  const observer = new IntersectionObserver(entries => {
    if (!entries.some(entry => entry.isIntersecting)) return;
    section.classList.add('locator-enter');
    observer.disconnect();
  }, { threshold: 0.12 });
  observer.observe(section);
  motion.addEventListener('change', event => {
    if (event.matches) {
      observer.disconnect();
      section.classList.remove('locator-enter');
    }
  });
})();
