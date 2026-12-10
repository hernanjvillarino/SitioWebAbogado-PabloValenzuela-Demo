/* Estudio Jurídico Valenzuela y Asoc. · efectos de scroll y formulario de contacto */
(() => {
  'use strict';
  document.documentElement.classList.add('js');

  const $ = (id) => document.getElementById(id);
  const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;

  // Aparición de bloques al entrar en pantalla
  const io = new IntersectionObserver((entries) => entries.forEach((e) => {
    if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); }
  }), { threshold: 0.15 });
  document.querySelectorAll('.rv').forEach((el) => io.observe(el));

  const nav = $('nav'), bar = $('bar');
  const bgimg = $('bgimg'), hcopy = $('hcopy');
  const cards = [...document.querySelectorAll('.card')];
  const line = $('line'), fill = $('fill');
  const photo = $('photo'), photoImg = photo ? photo.querySelector('img') : null;
  const clamp = (v) => Math.min(1, Math.max(0, v));

  let ticking = false;
  const onScroll = () => {
    ticking = false;
    const y = scrollY, h = document.documentElement.scrollHeight - innerHeight;
    bar.style.width = (h > 0 ? (y / h) * 100 : 0) + '%';
    nav.classList.toggle('solid', y > innerHeight * 0.6);
    if (reduce) return;

    const hp = Math.min(1, y / innerHeight);
    bgimg.style.transform = `translateY(${y * 0.35}px)`;
    bgimg.style.filter = `brightness(${1 - hp * 0.5})`;
    hcopy.style.transform = `translateY(${y * -0.12}px)`;
    hcopy.style.opacity = 1 - hp * 1.1;

    if (innerWidth > 860) cards.forEach((c, i) => {
      const next = cards[i + 1]; if (!next) return;
      const d = next.getBoundingClientRect().top - c.getBoundingClientRect().top;
      const p = clamp(1 - d / c.offsetHeight);
      c.style.transform = `scale(${1 - p * 0.06})`;
      c.style.filter = `brightness(${1 - p * 0.12})`;
    });

    if (photo) {
      const pr = photo.getBoundingClientRect();
      const pe = clamp((innerHeight - pr.top) / (innerHeight * 0.8));
      const pt = clamp((innerHeight - pr.top) / (innerHeight + pr.height));
      if (innerWidth > 600) photo.style.clipPath = `inset(0 ${(1 - pe) * 12}vw)`;
      photoImg.style.transform = `translateY(${(pt - 0.5) * 16}%) scale(${1.15 - pe * 0.1})`;
    }

    const r = line.getBoundingClientRect();
    const p = clamp((innerHeight * 0.6 - r.top) / r.height);
    fill.style.height = (p * (r.height - 16)) + 'px';
  };
  addEventListener('scroll', () => { if (!ticking) { ticking = true; requestAnimationFrame(onScroll); } }, { passive: true });
  addEventListener('resize', onScroll, { passive: true });
  onScroll();

  // Formulario de contacto: envío sin recargar la página.
  // Sin JavaScript el formulario funciona igual con un envío normal.
  const form = $('form-contacto');
  if (!form || !window.fetch) return;
  const status = $('form-status');
  const button = form.querySelector('button[type=submit]');

  const clearErrors = () => {
    form.querySelectorAll('.field-error[data-js]').forEach((el) => el.remove());
    form.querySelectorAll('[aria-invalid]').forEach((el) => el.removeAttribute('aria-invalid'));
  };
  const showStatus = (text, isError) => {
    status.textContent = text;
    status.classList.toggle('error', !!isError);
    status.hidden = false;
  };

  form.addEventListener('submit', async (ev) => {
    ev.preventDefault();
    clearErrors();
    status.hidden = true;
    button.disabled = true;
    try {
      const res = await fetch(form.action, {
        method: 'POST',
        body: new FormData(form),
        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
        credentials: 'same-origin',
      });
      const data = await res.json().catch(() => ({}));
      if (res.ok) {
        form.reset();
        showStatus(data.message || 'Gracias. Recibimos su consulta y lo contactaremos a la brevedad.');
      } else if (res.status === 422 && data.errors) {
        let first = null;
        Object.entries(data.errors).forEach(([name, msgs]) => {
          const input = form.elements[name];
          if (!input || !input.closest) return;
          input.setAttribute('aria-invalid', 'true');
          const err = document.createElement('span');
          err.className = 'field-error';
          err.dataset.js = '1';
          err.textContent = msgs[0];
          input.closest('label').appendChild(err);
          first = first || input;
        });
        showStatus('Revise los datos marcados.', true);
        if (first) first.focus();
      } else if (res.status === 419) {
        showStatus('La página estuvo abierta mucho tiempo. Recárguela y vuelva a enviar la consulta.', true);
      } else {
        showStatus(data.message || 'No pudimos enviar la consulta. Escríbanos por WhatsApp o llámenos.', true);
      }
    } catch (e) {
      showStatus('No pudimos enviar la consulta. Revise su conexión o escríbanos por WhatsApp.', true);
    } finally {
      button.disabled = false;
    }
  });
})();

// "Consultar mi caso" preselecciona el tipo de caso en el formulario.
document.querySelectorAll('a[data-tipo]').forEach((a) => a.addEventListener('click', () => {
  const sel = document.getElementById('tipo');
  if (sel) sel.value = a.dataset.tipo;
}));
