(() => {
  const s = document.querySelector('[data-cine]');
  if (!s || matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  s.classList.add('is-live');
  let queued = false;
  const draw = () => {
    queued = false;
    const r = s.getBoundingClientRect();
    const p = Math.min(1, Math.max(0, -r.top / (r.height - innerHeight)));
    s.style.setProperty('--p', p.toFixed(4));
    s.dataset.step = p < .3 ? 1 : p < .65 ? 2 : 3;
  };
  const queue = () => { if (!queued) { queued = true; requestAnimationFrame(draw); } };
  addEventListener('scroll', queue, { passive: true });
  addEventListener('resize', queue);
  draw();
})();
(() => {
  const s = document.querySelector('[data-cine]');
  if (!s || !matchMedia('(hover:hover) and (prefers-reduced-motion:no-preference)').matches) return;
  s.addEventListener('pointermove', (e) => {
    s.style.setProperty('--mx', (e.clientX / innerWidth - .5).toFixed(3));
    s.style.setProperty('--my', (e.clientY / innerHeight - .5).toFixed(3));
  });
})();
