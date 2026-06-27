// ============================================================
//  karamantas Gym — script.js
//  Enhancements:
//  1. Dark / Light Mode Toggle
//  2. Side Menu
//  3. Slideshow (index.html)
//  4. Form Validation + Password Strength Indicator
//  5. [Own] Animated Membership Plan Highlight on Hover (pricing)
//  6. [Own] Live Character Counter on the Message textarea (contact)
// ============================================================

/* ── Helpers ─────────────────────────────────────────────── */
const $ = (sel, ctx = document) => ctx.querySelector(sel);
const $$ = (sel, ctx = document) => [...ctx.querySelectorAll(sel)];

/* ══════════════════════════════════════════════════════════
   1. DARK / LIGHT MODE TOGGLE
   Persists the user's choice in localStorage.
   ══════════════════════════════════════════════════════════ */
function initDarkLightMode() {
  const btn = $('#themeToggle');
  if (!btn) return;

  const saved = localStorage.getItem('theme') || 'dark';
  document.body.dataset.theme = saved;
  btn.textContent = saved === 'dark' ? '☀️ Light Mode' : '🌙 Dark Mode';

  btn.addEventListener('click', () => {
    const isDark = document.body.dataset.theme === 'dark';
    const next = isDark ? 'light' : 'dark';
    document.body.dataset.theme = next;
    localStorage.setItem('theme', next);
    btn.textContent = next === 'dark' ? '☀️ Light Mode' : '🌙 Dark Mode';
  });
}

/* ══════════════════════════════════════════════════════════
   2. SIDE MENU
   ══════════════════════════════════════════════════════════ */
function initSideMenu() {
  const openBtn  = $('#menuOpenBtn');
  const closeBtn = $('#menuCloseBtn');
  const menu     = $('#sideMenu');
  if (!openBtn || !menu) return;

  openBtn.addEventListener('click', () => {
    menu.style.width = '260px';
    openBtn.setAttribute('aria-expanded', 'true');
  });

  closeBtn && closeBtn.addEventListener('click', closeMenu);

  // Close when clicking outside
  document.addEventListener('click', (e) => {
    if (menu.style.width === '260px' &&
        !menu.contains(e.target) &&
        e.target !== openBtn) {
      closeMenu();
    }
  });

  function closeMenu() {
    menu.style.width = '0';
    openBtn.setAttribute('aria-expanded', 'false');
  }
}

/* ══════════════════════════════════════════════════════════
   3. SLIDESHOW  (used on index.html)
   Auto-advances every 4 s; has prev / next arrows.
   ══════════════════════════════════════════════════════════ */
function initSlideshow() {
  const slides   = $$('.slide');
  const prevBtn  = $('#slidePrev');
  const nextBtn  = $('#slideNext');
  const dotsWrap = $('#slideDots');
  if (!slides.length) return;

  let current = 0;
  let timer;

  // Build dots
  slides.forEach((_, i) => {
    const dot = document.createElement('span');
    dot.className = 'dot' + (i === 0 ? ' active' : '');
    dot.addEventListener('click', () => goTo(i));
    dotsWrap && dotsWrap.appendChild(dot);
  });

  function goTo(n) {
    slides[current].classList.remove('active');
    $$('.dot')[current] && $$('.dot')[current].classList.remove('active');
    current = (n + slides.length) % slides.length;
    slides[current].classList.add('active');
    $$('.dot')[current] && $$('.dot')[current].classList.add('active');
    resetTimer();
  }

  function resetTimer() {
    clearInterval(timer);
    timer = setInterval(() => goTo(current + 1), 4000);
  }

  prevBtn && prevBtn.addEventListener('click', () => goTo(current - 1));
  nextBtn && nextBtn.addEventListener('click', () => goTo(current + 1));

  slides[0].classList.add('active');
  resetTimer();
}

/* ══════════════════════════════════════════════════════════
   4a. FORM VALIDATION  (contact.html)
   ══════════════════════════════════════════════════════════ */
function initFormValidation() {
  const form = $('#joinForm');
  if (!form) return;

  form.addEventListener('submit', (e) => {
    e.preventDefault();
    clearErrors();

    const name     = $('#fieldName');
    const email    = $('#fieldEmail');
    const phone    = $('#fieldPhone');
    const password = $('#fieldPassword');
    const gender   = $('input[name="gender"]:checked');
    let valid = true;

    // Name
    if (!name.value.trim()) {
      showError(name, 'Name is required.');
      valid = false;
    } else if (name.value.trim().length < 2) {
      showError(name, 'Name must be at least 2 characters.');
      valid = false;
    }

    // Email
    if (!email.value.trim()) {
      showError(email, 'Email is required.');
      valid = false;
    } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value.trim())) {
      showError(email, 'Enter a valid email address.');
      valid = false;
    }

    // Phone (optional but must be digits if given)
    if (phone.value.trim() && !/^\+?[\d\s\-()]{7,15}$/.test(phone.value.trim())) {
      showError(phone, 'Enter a valid phone number.');
      valid = false;
    }

    // Password
    if (!password.value) {
      showError(password, 'Password is required.');
      valid = false;
    } else if (password.value.length < 6) {
      showError(password, 'Password must be at least 6 characters.');
      valid = false;
    }

    // Gender
    if (!gender) {
      const genderGroup = $('#genderGroup');
      if (genderGroup) showGroupError(genderGroup, 'Please select a gender.');
      valid = false;
    }

    if (valid) {
      showSuccess();
      form.reset();
      updatePasswordStrength('');
    }
  });

  function showError(input, msg) {
    input.classList.add('input-error');
    const err = document.createElement('span');
    err.className = 'error-msg';
    err.textContent = msg;
    input.insertAdjacentElement('afterend', err);
  }

  function showGroupError(group, msg) {
    const err = document.createElement('span');
    err.className = 'error-msg';
    err.textContent = msg;
    group.appendChild(err);
  }

  function clearErrors() {
    $$('.error-msg').forEach(el => el.remove());
    $$('.input-error').forEach(el => el.classList.remove('input-error'));
  }

  function showSuccess() {
    const banner = $('#successBanner');
    if (!banner) return;
    banner.textContent = '✅ You have successfully joined karamantas Gym! Welcome aboard!';
    banner.style.display = 'block';
    setTimeout(() => { banner.style.display = 'none'; }, 5000);
  }
}

/* ══════════════════════════════════════════════════════════
   4b. PASSWORD STRENGTH INDICATOR
   ══════════════════════════════════════════════════════════ */
function initPasswordStrength() {
  const pwd = $('#fieldPassword');
  if (!pwd) return;
  pwd.addEventListener('input', () => updatePasswordStrength(pwd.value));
}

function updatePasswordStrength(value) {
  const bar   = $('#strengthBar');
  const label = $('#strengthLabel');
  if (!bar || !label) return;

  let score = 0;
  if (value.length >= 6)                        score++;
  if (value.length >= 10)                       score++;
  if (/[A-Z]/.test(value))                      score++;
  if (/[0-9]/.test(value))                      score++;
  if (/[^A-Za-z0-9]/.test(value))              score++;

  const levels = [
    { label: '',         color: '#333',   width: '0%'   },
    { label: 'Weak',     color: '#e74c3c', width: '20%' },
    { label: 'Weak',     color: '#e74c3c', width: '40%' },
    { label: 'Fair',     color: '#f39c12', width: '60%' },
    { label: 'Strong',   color: '#2ecc71', width: '80%' },
    { label: 'Very Strong', color: '#27ae60', width: '100%' },
  ];

  const lvl = levels[score] || levels[0];
  bar.style.width           = lvl.width;
  bar.style.backgroundColor = lvl.color;
  label.textContent         = lvl.label;
  label.style.color         = lvl.color;
}

/* ══════════════════════════════════════════════════════════
   5. OWN ENHANCEMENT — ANIMATED PLAN HIGHLIGHT (pricing.html)
   Clicking a plan card "selects" it with a glowing red border
   and shows a "Get This Plan →" CTA that links to contact.html.
   ══════════════════════════════════════════════════════════ */
function initPlanHighlight() {
  const cards = $$('.pricing-card');
  if (!cards.length) return;

  cards.forEach(card => {
    card.addEventListener('click', () => {
      cards.forEach(c => c.classList.remove('selected-plan'));
      card.classList.add('selected-plan');

      const plan = card.querySelector('h3') ? card.querySelector('h3').textContent : '';
      const cta  = $('#planCTA');
      if (cta) {
        cta.innerHTML = `You selected <strong>${plan}</strong> — <a href="contact.html">Join Now →</a>`;
        cta.style.display = 'block';
      }
    });
  });
}

/* ══════════════════════════════════════════════════════════
   6. OWN ENHANCEMENT — LIVE CHARACTER COUNTER (contact.html)
   Shows how many characters are typed in the message textarea
   with a warning colour when approaching the limit (500 chars).
   ══════════════════════════════════════════════════════════ */
function initCharCounter() {
  const ta      = $('#fieldMessage');
  const counter = $('#charCount');
  if (!ta || !counter) return;

  const MAX = 500;
  ta.setAttribute('maxlength', MAX);

  ta.addEventListener('input', () => {
    const remaining = MAX - ta.value.length;
    counter.textContent = `${ta.value.length} / ${MAX}`;
    counter.style.color = remaining < 50 ? '#e74c3c' : '#aaa';
  });
}

/* ══════════════════════════════════════════════════════════
   BOOT — run all initialisers when DOM is ready
   ══════════════════════════════════════════════════════════ */
document.addEventListener('DOMContentLoaded', () => {
  initDarkLightMode();
  initSideMenu();
  initSlideshow();
  initFormValidation();
  initPasswordStrength();
  initPlanHighlight();
  initCharCounter();
});
