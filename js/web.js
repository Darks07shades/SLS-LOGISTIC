/* ============================================================
   web.js — Hero Splide slider + Client logo slider
   All code is guarded so it only runs when its element exists.
   ============================================================ */

document.addEventListener('DOMContentLoaded', function () {

  /* ---- Navbar hamburger toggle ---- */
  var navToggle = document.getElementById('navToggle');
  var mainNav = document.getElementById('main-nav');

  if (navToggle && mainNav) {
    navToggle.addEventListener('click', function () {
      var isOpen = mainNav.classList.toggle('nav-open');
      navToggle.classList.toggle('is-open', isOpen);
      navToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    });

    /* Close menu when any nav link is clicked (mobile UX) */
    mainNav.querySelectorAll('a').forEach(function (link) {
      link.addEventListener('click', function () {
        mainNav.classList.remove('nav-open');
        navToggle.classList.remove('is-open');
        navToggle.setAttribute('aria-expanded', 'false');
      });
    });

    /* Close menu on outside click */
    document.addEventListener('click', function (e) {
      if (!navToggle.contains(e.target) && !mainNav.contains(e.target)) {
        mainNav.classList.remove('nav-open');
        navToggle.classList.remove('is-open');
        navToggle.setAttribute('aria-expanded', 'false');
      }
    });
  }

  /* ---- Hero Splide (index.php only) ---- */
  if (document.getElementById('slider')) {

    var splide = new Splide('#slider', {
      type: 'loop',
      direction: 'ttb',
      height: '600px',
      autoplay: true,
      interval: 3000,
      speed: 1000,
      arrows: false,
      pagination: true,
    }).mount();

    /* Restart typing animation on every slide change */
    splide.on('move', function () {
      document.querySelectorAll('.overlay-content h1').forEach(function (h1) {
        h1.style.animation = 'none';
        void h1.offsetHeight; /* force reflow */
        h1.style.animation = '';
      });
    });
  }

  /* ---- Client Logo Marquee — pure CSS animation, no JS needed ---- */
  /* The .slider-track scrolls via @keyframes marquee-scroll in style.css.   */
  /* Hover-pause is handled by CSS: .slider-container:hover .slider-track.   */

});
