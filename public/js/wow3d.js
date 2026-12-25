const story = document.querySelector('[data-device-story]');
const weak = matchMedia('(prefers-reduced-motion: reduce)').matches || (navigator.deviceMemory || 8) < 4 || navigator.connection?.saveData;

async function start() {
  const T = await import('https://cdn.jsdelivr.net/npm/three@0.170.0/build/three.module.min.js');
  const scene = story.querySelector('.ds-scene');
  const renderer = new T.WebGLRenderer({ antialias: true, alpha: true });
  renderer.setPixelRatio(Math.min(devicePixelRatio, 1.5));
  const camera = new T.PerspectiveCamera(32, 1, .1, 100);
  camera.position.z = 17;
  const world = new T.Scene(), phone = new T.Group();
  world.add(phone, new T.HemisphereLight(0xffffff, 0x0e3b36, 1.6));
  const key = new T.DirectionalLight(0xffffff, 2.2); key.position.set(4, 5, 8);
  const rim = new T.DirectionalLight(0xb86b3c, 3); rim.position.set(-6, -2, 3);
  world.add(key, rim);

  const slab = (w, h, d, r, color, metal = .5, rough = .35) => {
    const s = new T.Shape(), x = -w / 2, y = -h / 2;
    s.moveTo(x + r, y); s.lineTo(x + w - r, y); s.quadraticCurveTo(x + w, y, x + w, y + r);
    s.lineTo(x + w, y + h - r); s.quadraticCurveTo(x + w, y + h, x + w - r, y + h);
    s.lineTo(x + r, y + h); s.quadraticCurveTo(x, y + h, x, y + h - r);
    s.lineTo(x, y + r); s.quadraticCurveTo(x, y, x + r, y);
    return new T.Mesh(new T.ExtrudeGeometry(s, { depth: d, bevelEnabled: true, bevelSize: .04, bevelThickness: .04, bevelSegments: 2 }),
      new T.MeshStandardMaterial({ color, metalness: metal, roughness: rough }));
  };
  const add = (parent, mesh, x, y, z) => { mesh.position.set(x, y, z); parent.add(mesh); return mesh; };
  const layers = [-2.4, -.8, .9, 2.6].map((spread, i) => {
    const g = new T.Group(); g.userData = { spread, rest: (i - 1.5) * .14 }; phone.add(g); return g;
  });
  const [back, battery, board, screen] = layers;
  add(back, slab(3.2, 6.4, .12, .4, 0xaeb8b5, .9, .3), 0, 0, 0);
  add(back, slab(1.1, 1.1, .08, .3, 0x16211f), -.7, 2.2, -.14);
  add(battery, slab(2.3, 3.6, .14, .2, 0x222f2c), 0, -.6, 0);
  add(battery, slab(1.4, .25, .04, .05, 0xb86b3c, .8), 0, .9, .18);
  add(board, slab(2.8, 5.8, .06, .2, 0x16564b, .2, .6), 0, 0, 0);
  [[-.6, 1.8, 1, 1], [.5, .2, 1.2, 1.2], [-.4, -1.7, 1.4, .8]].forEach(([x, y, w, h]) => add(board, slab(w, h, .12, .06, 0x111716), x, y, .1));
  for (let i = 0; i < 14; i++) add(board, slab(.04, .5 + (i % 3) * .3, .02, .01, i % 2 ? 0xb86b3c : 0xd9b25f, 1, .25), -1.2 + i * .18, -.6 + ((i * 7) % 5) * .5 - 1, .09);
  add(screen, slab(3.2, 6.4, .08, .4, 0x0a1110, .6, .12), 0, 0, 0);
  add(screen, slab(2.9, 6, .01, .3, 0x12453d, .1, .2), 0, 0, .13);
  const wordCanvas = document.createElement('canvas');
  wordCanvas.width = 768; wordCanvas.height = 240;
  const wordContext = wordCanvas.getContext('2d');
  wordContext.clearRect(0, 0, wordCanvas.width, wordCanvas.height);
  wordContext.textAlign = 'center'; wordContext.textBaseline = 'middle';
  wordContext.font = '700 116px Arial, sans-serif';
  wordContext.shadowColor = '#9eff45'; wordContext.shadowBlur = 34;
  wordContext.fillStyle = '#c7ff62'; wordContext.fillText('RELOOP', 384, 120);
  wordContext.shadowBlur = 12; wordContext.fillText('RELOOP', 384, 120);
  const wordTexture = new T.CanvasTexture(wordCanvas);
  wordTexture.colorSpace = T.SRGBColorSpace;
  const wordMaterial = new T.MeshBasicMaterial({ map: wordTexture, transparent: true, opacity: .95, blending: T.AdditiveBlending, depthTest: false, depthWrite: false, toneMapped: false, side: T.DoubleSide });
  const wordMesh = add(screen, new T.Mesh(new T.PlaneGeometry(2.55, .8), wordMaterial), 0, 0, .28);
  wordMesh.renderOrder = 10;

  scene.append(renderer.domElement);
  scene.classList.add('is-3d');
  const resize = () => {
    const w = scene.clientWidth, h = scene.clientHeight;
    renderer.setSize(w, h, false); camera.aspect = w / h; camera.updateProjectionMatrix();
  };
  new ResizeObserver(resize).observe(scene);

  let px = 0, py = 0, visible = false, frame = 0;
  story.addEventListener('pointermove', (e) => { px = e.clientX / innerWidth - .5; py = e.clientY / innerHeight - .5; }, { passive: true });
  const smooth = (v) => { v = Math.min(1, Math.max(0, v)); return v * v * (3 - 2 * v); };
  const tick = (time) => {
    const r = story.getBoundingClientRect();
    const range = Math.max(1, r.height - innerHeight);
    const t = Math.min(1, Math.max(0, -r.top / range));
    const open = smooth(t);
    layers.forEach((g) => { g.position.z = g.userData.rest + g.userData.spread * open; g.position.x = g.userData.spread * open * .25; });
    phone.rotation.y += ((-.35 - open * .75 + px * .8 + Math.sin(time / 1800) * .12) - phone.rotation.y) * .08;
    phone.rotation.x += ((open * .25 + py * .4) - phone.rotation.x) * .08;
    wordMaterial.opacity = .76 + (Math.sin(time / 520) + 1) * .12;
    renderer.render(world, camera);
    frame = visible ? requestAnimationFrame(tick) : 0;
  };
  new IntersectionObserver(([e]) => {
    visible = e.isIntersecting;
    if (visible && !frame) frame = requestAnimationFrame(tick);
  }).observe(story);
}

if (story && !weak) {
  const go = () => (window.requestIdleCallback || setTimeout)(() => start().catch(() => {}));
  document.readyState === 'complete' ? go() : addEventListener('load', go);
}
