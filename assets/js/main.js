/**
 * PrimeTech Solutions — Main JS
 * Handles: hero slider, nav scroll/toggle, modals, Rwanda location cascade,
 *          eye-toggle, toast, misc UI.
 */

'use strict';

/* ── Helpers ─────────────────────────────────────────────────────────────── */
const qs  = (sel, ctx = document) => ctx.querySelector(sel);
const qsa = (sel, ctx = document) => [...ctx.querySelectorAll(sel)];

/* ── Hero Slider ─────────────────────────────────────────────────────────── */
(function initHeroSlider() {
  const slides  = qsa('.hslider__slide');
  const bgs     = qsa('.hslider__bg');
  const dots    = qsa('.hslider__dot');
  const prevBtn = qs('.hslider__arrow--prev');
  const nextBtn = qs('.hslider__arrow--next');

  if (!slides.length) return;

  let current   = 0;
  let timer     = null;
  const INTERVAL = 6000;   // 6 s auto-advance

  function goTo(idx) {
    // Bounds wrap
    idx = ((idx % slides.length) + slides.length) % slides.length;

    // Deactivate current
    slides[current].classList.remove('active');
    bgs[current]  && bgs[current].classList.remove('active');
    dots[current] && dots[current].classList.remove('active');
    dots[current] && dots[current].setAttribute('aria-selected', 'false');

    // Activate target
    current = idx;
    slides[current].classList.add('active');
    bgs[current]  && bgs[current].classList.add('active');
    dots[current] && dots[current].classList.add('active');
    dots[current] && dots[current].setAttribute('aria-selected', 'true');
  }

  function startAuto() {
    clearInterval(timer);
    timer = setInterval(() => goTo(current + 1), INTERVAL);
  }

  function resetAuto() { startAuto(); }

  // Wire arrows
  if (prevBtn) prevBtn.addEventListener('click', () => { goTo(current - 1); resetAuto(); });
  if (nextBtn) nextBtn.addEventListener('click', () => { goTo(current + 1); resetAuto(); });

  // Wire dots
  dots.forEach((dot, i) => {
    dot.addEventListener('click', () => { goTo(i); resetAuto(); });
  });

  // Keyboard support
  document.addEventListener('keydown', e => {
    if (e.key === 'ArrowLeft')  { goTo(current - 1); resetAuto(); }
    if (e.key === 'ArrowRight') { goTo(current + 1); resetAuto(); }
  });

  // Touch / swipe support
  let touchStartX = 0;
  const sliderEl = qs('.hero-slider');
  if (sliderEl) {
    sliderEl.addEventListener('touchstart', e => { touchStartX = e.touches[0].clientX; }, { passive: true });
    sliderEl.addEventListener('touchend',   e => {
      const diff = touchStartX - e.changedTouches[0].clientX;
      if (Math.abs(diff) > 50) { goTo(diff > 0 ? current + 1 : current - 1); resetAuto(); }
    });
  }

  // Start auto-play
  startAuto();
})();

function openModal(overlay) {
  if (!overlay) return;
  overlay.classList.add('open');
  document.body.style.overflow = 'hidden';
}
function closeModal(overlay) {
  if (!overlay) return;
  overlay.classList.remove('open');
  document.body.style.overflow = '';
}

/* ── Navigation scroll effect & active links ─────────────────────────────── */
(function initNav() {
  const nav    = qs('.nav');
  const toggle = qs('.nav__toggle');
  const links  = qs('.nav__links');

  if (nav) {
    const onScroll = () => nav.classList.toggle('scrolled', window.scrollY > 30);
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
  }

  if (toggle && links) {
    toggle.addEventListener('click', () => {
      const isOpen = links.classList.toggle('open');
      toggle.classList.toggle('open', isOpen);
      toggle.setAttribute('aria-expanded', isOpen);
    });
    // Close on link click (mobile)
    qsa('a', links).forEach(a => a.addEventListener('click', () => {
      links.classList.remove('open');
      toggle.classList.remove('open');
    }));
  }

  // Highlight active section in nav
  const sections = qsa('section[id]');
  const navLinks  = qsa('.nav__link[href^="#"]');
  if (sections.length && navLinks.length) {
    const io = new IntersectionObserver(entries => {
      entries.forEach(e => {
        if (e.isIntersecting) {
          navLinks.forEach(l => l.classList.toggle('active', l.getAttribute('href') === '#' + e.target.id));
        }
      });
    }, { rootMargin: '-40% 0px -55% 0px' });
    sections.forEach(s => io.observe(s));
  }
})();

/* ── Generic modal close ─────────────────────────────────────────────────── */
document.addEventListener('click', e => {
  // Click backdrop to close
  if (e.target.classList.contains('modal-overlay')) closeModal(e.target);
  // Close button
  if (e.target.closest('.modal__close')) closeModal(e.target.closest('.modal-overlay'));
});
document.addEventListener('keydown', e => {
  if (e.key === 'Escape') qsa('.modal-overlay.open').forEach(closeModal);
});

/* ── Eye (password) toggle ───────────────────────────────────────────────── */
document.addEventListener('click', e => {
  const btn = e.target.closest('.eye-toggle');
  if (!btn) return;
  const input = btn.closest('.input-wrapper')?.querySelector('input');
  if (!input) return;
  const show = input.type === 'password';
  input.type = show ? 'text' : 'password';
  btn.querySelector('i').className = show ? 'fas fa-eye-slash' : 'fas fa-eye';
});

/* ── Rwanda location cascade ─────────────────────────────────────────────── */
let _locationData = null;

async function getLocationData() {
  if (_locationData) return _locationData;
  try {
    // Use APP_BASE injected by PHP, fallback to auto-detect
    const base = window.APP_BASE || (location.pathname.split('/').slice(0, 2).join('/'));
    const res  = await fetch(base + '/api/rwanda_locations.json');
    _locationData = await res.json();
    return _locationData;
  } catch {
    return {};
  }
}

(function initLocationSelectors() {
  // Elements
  const provinceBtn  = qs('#province-btn');
  const districtBtn  = qs('#district-btn');
  const sectorBtn    = qs('#sector-btn');
  const provinceInput  = qs('#province-input');
  const districtInput  = qs('#district-input');
  const sectorInput    = qs('#sector-input');

  if (!provinceBtn) return;

  const overlayP = qs('#province-modal');
  const overlayD = qs('#district-modal');
  const overlayS = qs('#sector-modal');

  provinceBtn.addEventListener('click', async () => {
    const data = await getLocationData();
    renderList(overlayP, Object.keys(data), (val) => {
      provinceInput.value = val;
      provinceBtn.querySelector('.sel-value').textContent = val;
      // Reset downstream
      districtInput.value = '';
      sectorInput.value   = '';
      districtBtn.querySelector('.sel-value').textContent  = 'Select District';
      sectorBtn.querySelector('.sel-value').textContent    = 'Select Sector';
      closeModal(overlayP);
    });
    openModal(overlayP);
  });

  districtBtn.addEventListener('click', async () => {
    const prov = provinceInput.value;
    if (!prov) { showToast('Please select a Province first.', 'error'); return; }
    const data = await getLocationData();
    const districts = Object.keys(data[prov] || {});
    renderList(overlayD, districts, (val) => {
      districtInput.value = val;
      districtBtn.querySelector('.sel-value').textContent = val;
      sectorInput.value = '';
      sectorBtn.querySelector('.sel-value').textContent = 'Select Sector';
      closeModal(overlayD);
    });
    openModal(overlayD);
  });

  sectorBtn.addEventListener('click', async () => {
    const prov = provinceInput.value;
    const dist = districtInput.value;
    if (!prov || !dist) { showToast('Please select Province and District first.', 'error'); return; }
    const data = await getLocationData();
    const sectors = data[prov]?.[dist] || [];
    renderList(overlayS, sectors, (val) => {
      sectorInput.value = val;
      sectorBtn.querySelector('.sel-value').textContent = val;
      closeModal(overlayS);
    });
    openModal(overlayS);
  });

  function renderList(overlay, items, onSelect) {
    if (!overlay) return;
    const list = overlay.querySelector('.modal-list');
    if (!list) return;
    list.innerHTML = items.map(item =>
      `<div class="modal-list-item" role="button" tabindex="0">${escHtml(item)}</div>`
    ).join('');
    list.querySelectorAll('.modal-list-item').forEach(el => {
      el.addEventListener('click', () => onSelect(el.textContent));
      el.addEventListener('keydown', e => { if (e.key === 'Enter' || e.key === ' ') onSelect(el.textContent); });
    });
  }
})();

/* ── Google Map modal ────────────────────────────────────────────────────── */
document.addEventListener('click', e => {
  const trigger = e.target.closest('[data-map-trigger]');
  if (!trigger) return;
  const overlay = qs('#map-modal');
  if (overlay) openModal(overlay);
});

/* ── Toast notification ──────────────────────────────────────────────────── */
function showToast(message, type = 'success', duration = 3500) {
  let toast = qs('#global-toast');
  if (!toast) {
    toast = document.createElement('div');
    toast.id = 'global-toast';
    toast.className = 'toast';
    toast.innerHTML = '<i class="toast__icon fas"></i><span class="toast__msg"></span>';
    document.body.appendChild(toast);
  }
  const icon = toast.querySelector('.toast__icon');
  const msg  = toast.querySelector('.toast__msg');
  toast.className = `toast toast--${type}`;
  icon.className  = `toast__icon fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'}`;
  msg.textContent = message;
  // force reflow
  void toast.offsetWidth;
  toast.classList.add('show');
  clearTimeout(toast._timer);
  toast._timer = setTimeout(() => toast.classList.remove('show'), duration);
}
window.showToast = showToast;

/* ── Contact form submission feedback ───────────────────────────────────── */
(function initContactForm() {
  const form = qs('#contact-form');
  if (!form) return;
  form.addEventListener('submit', async e => {
    e.preventDefault();
    const btn  = form.querySelector('[type=submit]');
    const orig = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-circle-notch fa-spin"></i> Sending…';
    try {
      const res  = await fetch(form.action, { method: 'POST', body: new FormData(form) });
      const data = await res.json();
      if (data.success) {
        form.reset();
        // Reset location buttons
        qsa('[data-location-btn]', form).forEach(b => {
          const ph = b.getAttribute('data-placeholder') || 'Select';
          b.querySelector('.sel-value').textContent = ph;
        });
        const fbk = qs('#contact-feedback');
        if (fbk) {
          fbk.className = 'alert alert--success';
          fbk.textContent = data.message || 'Message sent successfully!';
          fbk.style.display = 'flex';
          setTimeout(() => { fbk.style.display = 'none'; }, 5000);
        } else {
          showToast(data.message || 'Message sent!', 'success');
        }
      } else {
        showToast(data.message || 'Something went wrong.', 'error');
      }
    } catch {
      showToast('Network error. Please try again.', 'error');
    } finally {
      btn.disabled = false;
      btn.innerHTML = orig;
    }
  });
})();

/* ── Animated counter (hero stats) ──────────────────────────────────────── */
(function initCounters() {
  const els = qsa('[data-count]');
  if (!els.length) return;
  const io = new IntersectionObserver(entries => {
    entries.forEach(e => {
      if (!e.isIntersecting) return;
      const el  = e.target;
      const end = parseInt(el.getAttribute('data-count'), 10);
      const dur = 1800;
      const step = end / (dur / 16);
      let cur = 0;
      const timer = setInterval(() => {
        cur = Math.min(cur + step, end);
        el.textContent = Math.floor(cur) + (el.getAttribute('data-suffix') || '');
        if (cur >= end) clearInterval(timer);
      }, 16);
      io.unobserve(el);
    });
  }, { threshold: 0.5 });
  els.forEach(el => io.observe(el));
})();

/* ── Utility: HTML escape ────────────────────────────────────────────────── */
function escHtml(str) {
  return String(str).replace(/[&<>"']/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m]));
}

/* ── Admin: image preview on file input change ───────────────────────────── */
document.addEventListener('change', e => {
  const input = e.target;
  if (!input.matches('input[type=file][data-preview]')) return;
  const previewEl = qs('#' + input.getAttribute('data-preview'));
  if (!previewEl) return;
  const file = input.files[0];
  if (!file) return;
  const reader = new FileReader();
  reader.onload = ev => { previewEl.src = ev.target.result; previewEl.style.display = 'block'; };
  reader.readAsDataURL(file);
});

/* ── Admin: confirm dangerous actions ───────────────────────────────────── */
document.addEventListener('click', e => {
  const btn = e.target.closest('[data-confirm]');
  if (!btn) return;
  const msg = btn.getAttribute('data-confirm') || 'Are you sure?';
  if (!window.confirm(msg)) e.preventDefault();
});

/* ── Fade-in on scroll (intersection observer) ───────────────────────────── */
(function initFadeIn() {
  const style = document.createElement('style');
  style.textContent = `
    .fade-in { opacity: 0; transform: translateY(24px); transition: opacity .55s ease, transform .55s ease; }
    .fade-in.visible { opacity: 1; transform: none; }
  `;
  document.head.appendChild(style);

  const els = qsa('.card, .about__block, .contact__item, .contact__form-card');
  if (!els.length) return;
  els.forEach((el, i) => {
    el.classList.add('fade-in');
    el.style.transitionDelay = (i % 4) * 70 + 'ms';
  });
  const io = new IntersectionObserver(entries => {
    entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add('visible'); io.unobserve(e.target); } });
  }, { threshold: 0.1 });
  els.forEach(el => io.observe(el));
})();
