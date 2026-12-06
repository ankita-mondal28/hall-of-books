// Small touches that make the interface feel alive. Every piece quietly does nothing
// if the element it needs isn't on the page.

const body = document.body;
const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

// ---------- Sidebar on small screens ----------

document.querySelector('[data-sidebar-toggle]')?.addEventListener('click', () => {
  body.classList.toggle('sidebar-open');
});

document.querySelector('.sidebar-backdrop')?.addEventListener('click', () => {
  body.classList.remove('sidebar-open');
});

// ---------- Keyboard: "/" jumps to search, Esc closes the sidebar ----------

document.addEventListener('keydown', (event) => {
  const typing = /^(INPUT|TEXTAREA|SELECT)$/.test(document.activeElement?.tagName ?? '');

  if (event.key === '/' && !typing) {
    const search = document.querySelector('.search input');
    if (search) {
      event.preventDefault();
      search.focus();
    }
  }

  if (event.key === 'Escape') {
    body.classList.remove('sidebar-open');
  }
});

// ---------- Top bar gets a shadow once the page scrolls ----------

const topbar = document.querySelector('.topbar');
if (topbar) {
  const update = () => topbar.classList.toggle('is-scrolled', window.scrollY > 4);
  update();
  window.addEventListener('scroll', update, { passive: true });
}

// ---------- A soft light that follows the pointer over cards ----------

document.addEventListener('pointermove', (event) => {
  const card = event.target.closest?.('[data-spot]');
  if (!card) return;

  const box = card.getBoundingClientRect();
  card.style.setProperty('--mx', `${event.clientX - box.left}px`);
  card.style.setProperty('--my', `${event.clientY - box.top}px`);
});

// ---------- Numbers count up when the page opens ----------

if (!reduceMotion) {
  document.querySelectorAll('[data-count]').forEach((element) => {
    const target = Number(element.dataset.count);
    const duration = 900;
    const start = performance.now();

    const tick = (now) => {
      const progress = Math.min((now - start) / duration, 1);
      const eased = 1 - Math.pow(1 - progress, 3);
      element.textContent = Math.round(target * eased);

      if (progress < 1) requestAnimationFrame(tick);
    };

    requestAnimationFrame(tick);
  });
}

// ---------- Show / hide password ----------

document.querySelectorAll('[data-toggle-password]').forEach((button) => {
  button.addEventListener('click', () => {
    const input = document.getElementById(button.dataset.togglePassword);
    if (!input) return;

    const show = input.type === 'password';
    input.type = show ? 'text' : 'password';
    button.textContent = show ? 'Hide' : 'Show';
    button.setAttribute('aria-pressed', String(show));
  });
});

// ---------- Forms: stop double submits ----------

document.querySelectorAll('form[data-once]').forEach((form) => {
  const button = form.querySelector('[type="submit"]');

  form.addEventListener('submit', () => {
    button?.classList.add('is-loading');
    setTimeout(() => { if (button) button.disabled = true; }, 0);
  });

  // Coming back with the browser's back button shouldn't leave the button stuck
  window.addEventListener('pageshow', () => {
    button?.classList.remove('is-loading');
    if (button) button.disabled = false;
  });
});
