(() => {
  const root = document.documentElement;
  const read = () => { try { return localStorage.getItem('reloop-view'); } catch { return null; } };
  const setView = (v) => {
    root.classList.toggle('view-modern', v === 'modern');
    document.querySelectorAll('[data-view]').forEach(b => b.setAttribute('aria-pressed', b.dataset.view === v));
  };
  setView(read() || 'modern');
  document.addEventListener('click', (e) => {
    const b = e.target.closest('[data-view]');
    if (!b) return;
    try { localStorage.setItem('reloop-view', b.dataset.view); } catch {}
    document.startViewTransition ? document.startViewTransition(() => setView(b.dataset.view)) : setView(b.dataset.view);
  });

  const story = document.querySelector('[data-device-story]');
  if (!story) return;
  const items = story.querySelectorAll('li');
  const still = matchMedia('(prefers-reduced-motion: reduce)').matches;
  let queued = false;
  const draw = () => {
    queued = false;
    const r = story.getBoundingClientRect();
    const range = Math.max(1, r.height - innerHeight);
    const t = still ? .5 : Math.min(1, Math.max(0, -r.top / range));
    story.style.setProperty('--p', t.toFixed(3));
    const active = Math.min(3, Math.floor(t * 4));
    items.forEach((li, i) => li.classList.toggle('on', still || i === active));
  };
  addEventListener('scroll', () => { if (!queued) { queued = true; requestAnimationFrame(draw); } }, { passive: true });
  addEventListener('resize', draw);
  draw();
})();

// انتقال الصورة من كرت المنتج إلى صفحته
document.addEventListener('click', (e) => {
  const img = e.target.closest('.marketplace-product-card')?.querySelector('.marketplace-product-photo');
  if (!img || !e.target.closest('a')) return;
  document.querySelectorAll('.marketplace-product-photo').forEach(i => i.style.viewTransitionName = '');
  img.style.viewTransitionName = 'product-photo';
});
