(() => {
const still = matchMedia('(prefers-reduced-motion: reduce)').matches;
const CARDS = '.journey-card,.eco-reward-grid>*,.rl-shelf>:not(.marketplace-product-card),[data-lazy-list="user-inspections"]>*,[data-lazy-list="member-listings"]>*';
if (!still && matchMedia('(hover:hover)').matches) document.addEventListener('pointermove', e => {
  const c = e.target.closest(CARDS); if (!c) return;
  c.classList.add('fx-card');
  const r = c.getBoundingClientRect(), x = (e.clientX - r.left) / r.width, y = (e.clientY - r.top) / r.height;
  c.style.setProperty('--rx', (.5 - y) * 9 + 'deg'); c.style.setProperty('--ry', (x - .5) * 9 + 'deg');
  c.style.setProperty('--gx', x * 100 + '%'); c.style.setProperty('--gy', y * 100 + '%');
});

const band = document.querySelector('.kinetic p');
if (band && !still) addEventListener('scroll', () => band.style.setProperty('--k', -(scrollY * .45 % (band.offsetWidth / 3)) + 'px'), { passive: true });

const hero = document.querySelector('[data-nova]'); if (!hero) return;
const introSplash = document.querySelector('.ink');
const introStyle = introSplash ? getComputedStyle(introSplash) : null;
const introActive = Boolean(introSplash && !still && introStyle.visibility !== 'hidden' && introStyle.animationName.includes('ink-out'));
const assistant = document.querySelector('[data-reloop-assistant]');
if (introActive) {
  hero.classList.add('is-intro-covered');
  assistant?.classList.add('is-intro-hidden');
}
const cv = hero.querySelector('canvas'), g = cv.getContext('2d'), photos = [...hero.querySelectorAll('.nova-photos img')];
const off = document.createElement('canvas'); off.width = off.height = 300;
const o = off.getContext('2d', { willReadFrequently: true });
const box2 = (x, y, w, h, r) => { o.beginPath(); o.roundRect(x, y, w, h, r); o.stroke(); };
const ring = (x, y, r, a = 0, b = 7) => { o.beginPath(); o.arc(x, y, r, a, b); o.stroke(); };
const shapes = [
  () => { box2(90, 25, 120, 250, 24); box2(128, 40, 44, 8, 4); ring(150, 250, 9); },
  () => { box2(55, 70, 190, 125, 10); box2(20, 205, 260, 20, 10); },
  () => { ring(150, 150, 100, Math.PI, 0); box2(35, 145, 45, 90, 20); box2(220, 145, 45, 90, 20); },
  () => { box2(30, 85, 240, 160, 22); box2(95, 55, 80, 30, 8); ring(150, 165, 55); ring(150, 165, 25); }
];
const targets = shapes.map(draw => {
  o.clearRect(0, 0, 300, 300); o.lineWidth = 13; o.strokeStyle = '#000'; draw();
  const d = o.getImageData(0, 0, 300, 300).data, pts = [];
  for (let y = 0; y < 300; y += 4) for (let x = 0; x < 300; x += 4) if (d[(y * 300 + x) * 4 + 3] > 128) pts.push([x - 150, y - 150]);
  return pts;
});
let W, H, cx, cy, k, step = 0, mx = -999, my = -999, live = true;
const size = () => {
  const d = Math.min(devicePixelRatio, 2); W = hero.clientWidth; H = hero.clientHeight;
  cv.width = W * d; cv.height = H * d; g.setTransform(d, 0, 0, d, 0, 0);
  const narrow = W <= 800, rtl = document.documentElement.dir === 'rtl';
  cx = narrow ? W / 2 : W * (rtl ? .27 : .73); cy = narrow ? H * .26 : H / 2;
  k = Math.min(narrow ? W : W * .46, narrow ? H * .46 : H) / 330;
};
size(); addEventListener('resize', () => { size(); if (still) paint(); });
const dots = Array.from({ length: innerWidth < 800 ? 900 : 1900 }, (_, i) => ({ x: Math.random() * W, y: Math.random() * H, vx: 0, vy: 0, i }));
const next = () => { photos.forEach((p, i) => p.classList.toggle('on', i === step % 4)); };
next();
function paint() {
  g.clearRect(0, 0, W, H);
  const lightTheme = document.documentElement.dataset.theme === 'light';
  const pts = targets[step % 4];
  for (const p of dots) {
    const t = pts[(p.i * 7) % pts.length], tx = cx + t[0] * k + (p.i % 5 - 2), ty = cy + t[1] * k + (p.i % 7 - 3);
    if (still) { p.x = tx; p.y = ty; }
    else {
      p.vx = (p.vx + (tx - p.x) * .012) * .87; p.vy = (p.vy + (ty - p.y) * .012) * .87;
      const dx = p.x - mx, dy = p.y - my, q = dx * dx + dy * dy;
      if (q < 9000) { p.vx += dx / (q + 60) * 45; p.vy += dy / (q + 60) * 45; }
      p.x += p.vx; p.y += p.vy;
    }
    g.fillStyle = lightTheme ? (p.i % 9 ? '#6f9d25' : '#203326') : (p.i % 9 ? '#c5f04a' : '#fff'); g.fillRect(p.x, p.y, 2.4, 2.4);
  }
  if (!still && live) requestAnimationFrame(paint);
}
hero.addEventListener('pointermove', e => { const r = hero.getBoundingClientRect(); mx = e.clientX - r.left; my = e.clientY - r.top; });
hero.addEventListener('pointerleave', () => { mx = my = -999; });
hero.addEventListener('pointerdown', () => dots.forEach(p => { p.vx += (Math.random() - .5) * 60; p.vy += (Math.random() - .5) * 60; }));
new IntersectionObserver(([e]) => { const was = live; live = e.isIntersecting; if (live && !was && !still) paint(); }).observe(hero);
let rotationTimer = null;
const startPhotoRotation = () => {
  if (!still && !rotationTimer) rotationTimer = setInterval(() => { if (live) { step++; next(); } }, 4200);
};
if (introActive) {
  let introFinished = false;
  const finishIntro = () => {
    if (introFinished) return;
    introFinished = true;
    introSplash.removeEventListener('animationend', onIntroAnimationEnd);
    removeEventListener('wheel', skipIntro);
    removeEventListener('touchmove', skipIntro);
    removeEventListener('keydown', skipIntroOnKey);
    hero.classList.remove('is-intro-covered');
    assistant?.classList.remove('is-intro-hidden');
    startPhotoRotation();
  };
  const onIntroAnimationEnd = event => {
    if (event.target === introSplash && event.animationName === 'ink-out') finishIntro();
  };
  const skipIntro = () => {
    finishIntro();
    introSplash.remove();
  };
  const skipIntroOnKey = event => {
    if (['ArrowDown', 'ArrowUp', 'PageDown', 'PageUp', ' ', 'Home', 'End'].includes(event.key)) skipIntro();
  };
  introSplash.addEventListener('animationend', onIntroAnimationEnd);
  addEventListener('wheel', skipIntro, { passive: true, once: true });
  addEventListener('touchmove', skipIntro, { passive: true, once: true });
  addEventListener('keydown', skipIntroOnKey);
} else {
  startPhotoRotation();
}
paint();
})();
