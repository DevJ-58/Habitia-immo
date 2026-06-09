/* ============================================================
   site_officiel/assets/js/main.js
   ============================================================ */

document.addEventListener('DOMContentLoaded', () => {

  /* ── Navbar scroll ──────────────────────────────────────── */
  const navbar = document.getElementById('navbar');
  window.addEventListener('scroll', () => {
    navbar.classList.toggle('scrolled', window.scrollY > 40);
    document.getElementById('scroll-top').classList.toggle('visible', window.scrollY > 400);
  });

  /* ── Menu hamburger ─────────────────────────────────────── */
  const hamburger    = document.getElementById('hamburger');
  const navMobile    = document.getElementById('nav-mobile');
  const navMobileClose = document.getElementById('nav-mobile-close');

  hamburger?.addEventListener('click', () => navMobile.classList.add('open'));
  navMobileClose?.addEventListener('click', () => navMobile.classList.remove('open'));

  navMobile?.querySelectorAll('a').forEach(link =>
    link.addEventListener('click', () => navMobile.classList.remove('open'))
  );

  /* ── Scroll to top ──────────────────────────────────────── */
  document.getElementById('scroll-top')?.addEventListener('click', () =>
    window.scrollTo({ top: 0, behavior: 'smooth' })
  );

  /* ── Reveal au scroll ───────────────────────────────────── */
  const reveals = document.querySelectorAll('.reveal');
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(e => {
      if (e.isIntersecting) {
        e.target.classList.add('visible');
        observer.unobserve(e.target);
      }
    });
  }, { threshold: 0.12 });
  reveals.forEach(el => observer.observe(el));

  /* ── Compteur chiffres clés ─────────────────────────────── */
  const counters = document.querySelectorAll('[data-count]');
  const counterObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (!entry.isIntersecting) return;
      const el     = entry.target;
      const target = +el.dataset.count;
      const suffix = el.dataset.suffix || '';
      const duration = 1600;
      const step   = target / (duration / 16);
      let current  = 0;

      const update = () => {
        current = Math.min(current + step, target);
        el.textContent = Math.floor(current) + suffix;
        if (current < target) requestAnimationFrame(update);
      };
      requestAnimationFrame(update);
      counterObserver.unobserve(el);
    });
  }, { threshold: 0.5 });
  counters.forEach(el => counterObserver.observe(el));

  /* ── Formulaire de contact (AJAX) ───────────────────────── */
  const form     = document.getElementById('form-contact');
  const feedback = document.getElementById('form-feedback');
  const submitBtn = document.getElementById('btn-submit');

  form?.addEventListener('submit', async (e) => {
    e.preventDefault();
    feedback.className = '';
    feedback.style.display = 'none';
    submitBtn.disabled = true;
    submitBtn.textContent = 'Envoi en cours…';

    try {
      const res  = await fetch('includes/traitement_contact.php', {
        method : 'POST',
        body   : new FormData(form),
      });
      const data = await res.json();

      feedback.className = data.success ? 'success' : 'error';
      feedback.textContent = data.message;

      if (data.success) form.reset();
    } catch {
      feedback.className   = 'error';
      feedback.textContent = 'Une erreur est survenue. Réessayez plus tard.';
    } finally {
      submitBtn.disabled    = false;
      submitBtn.textContent = 'Envoyer le message';
    }
  });

  // Hero Carousel
  (function () {
    const slides  = document.querySelectorAll('.hero-carousel-slide');
    const dots    = document.querySelectorAll('.carousel-dot');
    const current = document.getElementById('carouselCurrent');
    const prevBtn = document.getElementById('carouselPrev');
    const nextBtn = document.getElementById('carouselNext');
    if (!slides.length) return;

    let idx = 0;
    let timer;

    function goTo(n) {
      slides[idx].classList.remove('active');
      dots[idx].classList.remove('active');
      idx = (n + slides.length) % slides.length;
      slides[idx].classList.add('active');
      dots[idx].classList.add('active');
      if (current) current.textContent = idx + 1;
    }

    function autoPlay() {
      timer = setInterval(() => goTo(idx + 1), 4000);
    }

    function resetTimer() {
      clearInterval(timer);
      autoPlay();
    }

    if (prevBtn) prevBtn.addEventListener('click', () => { goTo(idx - 1); resetTimer(); });
    if (nextBtn) nextBtn.addEventListener('click', () => { goTo(idx + 1); resetTimer(); });

    dots.forEach(dot => {
      dot.addEventListener('click', () => {
        goTo(parseInt(dot.dataset.index));
        resetTimer();
      });
    });

    // Swipe support mobile
    let startX = 0;
    const track = document.getElementById('heroCarousel');
    if (track) {
      track.addEventListener('touchstart', e => { startX = e.touches[0].clientX; }, { passive: true });
      track.addEventListener('touchend', e => {
        const diff = startX - e.changedTouches[0].clientX;
        if (Math.abs(diff) > 40) { goTo(diff > 0 ? idx + 1 : idx - 1); resetTimer(); }
      }, { passive: true });
    }

    autoPlay();
  })();
});

/* ── Services : accordion fluid ────────────────────── */
(function () {
  var strips = document.querySelectorAll('.sf-strip');
  if (!strips.length) return;

  /* Hover : ouvre la strip survolée, ferme les autres */
  strips.forEach(function (strip) {
    strip.addEventListener('mouseenter', function () {
      strips.forEach(function (s) { s.classList.remove('sf-open'); });
      strip.classList.add('sf-open');
    });
    strip.addEventListener('mouseleave', function () {
      /* Ne ferme pas immédiatement : laisse l'observer gérer */
    });
  });

  /* Scroll : ouvre la strip visible au centre du viewport */
  var obs = new IntersectionObserver(function (entries) {
    entries.forEach(function (entry) {
      if (entry.isIntersecting) {
        entry.target.classList.add('sf-open');
      } else {
        /* Ferme seulement si aucune souris dessus */
        if (!entry.target.matches(':hover')) {
          entry.target.classList.remove('sf-open');
        }
      }
    });
  }, { threshold: 0.35 });

  strips.forEach(function (strip) { obs.observe(strip); });
})();
