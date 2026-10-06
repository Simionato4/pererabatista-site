/*
 * PereraBatista Advocacia — main.js
 * Rolagem suave nas âncoras já é nativa via CSS (scroll-behavior: smooth).
 */
(function () {
  'use strict';

  var menuButton = document.querySelector('.menu-button');
  var nav = document.querySelector('.main-nav');
  if (!menuButton || !nav) return;

  function setOpen(open) {
    nav.classList.toggle('open', open);
    menuButton.classList.toggle('is-open', open);
    menuButton.setAttribute('aria-label', open ? 'Fechar menu' : 'Abrir menu');
  }

  menuButton.addEventListener('click', function () {
    setOpen(!nav.classList.contains('open'));
  });

  Array.prototype.forEach.call(nav.querySelectorAll('a'), function (link) {
    link.addEventListener('click', function () {
      setOpen(false);
    });
  });
})();

(function () {
  'use strict';

  var header = document.querySelector('.site-header--overlay');
  if (!header) return;

  function updateHeader() {
    header.classList.toggle('is-scrolled', window.scrollY > 40);
  }

  updateHeader();
  window.addEventListener('scroll', updateHeader, { passive: true });
})();

(function () {
  'use strict';

  var items = document.querySelectorAll('.reveal');
  if (!items.length) return;

  var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (reduceMotion || !('IntersectionObserver' in window)) {
    Array.prototype.forEach.call(items, function (el) { el.classList.add('is-visible'); });
    return;
  }

  var observer = new IntersectionObserver(function (entries) {
    entries.forEach(function (entry) {
      if (entry.isIntersecting) {
        entry.target.classList.add('is-visible');
        observer.unobserve(entry.target);
      }
    });
  }, { threshold: 0.15, rootMargin: '0px 0px -40px 0px' });

  Array.prototype.forEach.call(items, function (el) { observer.observe(el); });
})();
