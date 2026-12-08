(() => {
  const source = document.querySelector('.rain .catch-source');
  const art = document.querySelector('.problem-scene-art');
  const hero = document.querySelector('.hero');
  const canvas = document.querySelector('.problem-catch');
  if (!source || !art || !hero) return;
  const reduced = matchMedia('(prefers-reduced-motion: reduce)');
  const paper = source.cloneNode();
  paper.className = 'catch-flight';
  paper.removeAttribute('style');
  paper.alt = '';
  paper.setAttribute('aria-hidden', 'true');
  document.body.append(paper);
  source.style.visibility = 'hidden';
  if (canvas) canvas.hidden = true;

  const clamp = value => Math.max(0, Math.min(1, value));
  const smooth = t => t * t * (3 - 2 * t);
  let currentScroll = scrollY;
  let frameId = 0;
  let lastTime = 0;
  const ctx = canvas?.getContext('2d');
  // Two poses of the same man (1122 x 1402): hand reaching, then pinching the receipt.
  const reach = new Image();
  const held = new Image();
  let ready = false;
  let loaded = 0;
  const owner = { x:90, y:130, width:624, height:780 };
  // Where the held receipt is pinched, as a fraction of the pose image.
  const grip = [.765, .262];
  const paperWidth = 70;
  const contactAt = .66;
  const onLoad = () => {
    if (++loaded < 2 || !ctx) return;
    ready = true;
    canvas.hidden = false;
    art.classList.add('frames-ready');
    schedule();
  };
  reach.onload = held.onload = onLoad;
  // Keep the existing photograph available if the poses are missing.
  if (canvas?.dataset.frames && canvas.dataset.held) {
    reach.src = canvas.dataset.frames;
    held.src = canvas.dataset.held;
  }

  function drawOwner(mix) {
    // Backing store follows displayed size x devicePixelRatio, so it is never stretched.
    const k = Math.min(3, devicePixelRatio || 1) * art.getBoundingClientRect().width / 1600;
    const w = Math.max(1, Math.round(1600 * k)), h = Math.max(1, Math.round(900 * k));
    if (canvas.width !== w || canvas.height !== h) { canvas.width = w; canvas.height = h; }
    ctx.setTransform(w / 1600, 0, 0, h / 900, 0, 0);
    ctx.imageSmoothingQuality = 'high';
    ctx.clearRect(0, 0, 1600, 900);
    // Weighted sum: where only one pose has pixels (the arm) it fades cleanly, no ghost hand.
    ctx.globalAlpha = 1 - mix;
    ctx.drawImage(reach, owner.x, owner.y, owner.width, owner.height);
    if (mix > 0) {
      ctx.globalCompositeOperation = 'lighter';
      ctx.globalAlpha = mix;
      ctx.drawImage(held, owner.x, owner.y, owner.width, owner.height);
      ctx.globalCompositeOperation = 'source-over';
    }
    ctx.globalAlpha = 1;
    canvas.dataset.holding = String(mix > .5);
  }

  function render() {
    const rect = art.getBoundingClientRect();
    const scale = rect.width / 1600;
    const top = rect.top + scrollY;
    const end = Math.max(1, top - innerHeight * .08);
    const p = reduced.matches ? 1 : clamp(currentScroll / end);
    const mix = reduced.matches ? 1 : smooth(clamp((p - contactAt + .03) / .1));
    if (ready) drawOwner(mix);
    lockScan();
    const handX = rect.left + (owner.x + grip[0] * owner.width) * scale;
    const handY = top + (owner.y + grip[1] * owner.height) * scale;
    const flight = ready ? clamp(p / contactAt) : p;
    const eased = smooth(flight);
    const flutter = Math.sin(Math.PI * flight);
    const width = (innerWidth < 640 ? 100 : 155) * (1 - eased) + (ready ? paperWidth : 48) * scale * eased;
    const ratio = paper.naturalHeight / (paper.naturalWidth || 1);
    const startX = innerWidth * .64;
    const startY = hero.offsetHeight * .2;
    const x = startX + (handX - startX) * eased + Math.sin(flight * 11) * 45 * flutter;
    const y = startY + (handY - startY) * flight;
    const angle = -18 * (1 - eased) + Math.sin(flight * 13) * 17 * flutter - 8 * eased;
    paper.style.width = width + 'px';
    // The flying receipt fades out exactly as the pose with the receipt fades in.
    paper.style.opacity = reduced.matches ? '0' : String(clamp(p * 12) * (ready ? 1 - mix : 1));
    paper.style.transform = 'translate3d(' + (x - width / 2) + 'px,' +
      (y - scrollY - width * ratio * .84) + 'px,0) rotate(' + angle +
      'deg) rotateY(' + (Math.sin(flight * 10) * 35 * flutter) + 'deg)';
  }

  // Hujung bahagian yang dipaku: bingkai pengimbas mengunci pada resit di tangan lelaki, kilat kamera, kemudian lengkung kuning naik.
  const problem = document.querySelector('.problem');
  const wide = matchMedia('(min-width:901px)');
  function lockScan() {
    if (!problem) return;
    const sr = problem.getBoundingClientRect();
    const raw = wide.matches ? -sr.top / Math.max(1, sr.height - innerHeight) : 0;
    problem.classList.toggle('locked', raw >= .9);
    problem.classList.toggle('flash', raw >= .985);
  }

  function tick(now) {
    const delta = lastTime ? Math.min(64, now - lastTime) : 16;
    lastTime = now;
    currentScroll += (scrollY - currentScroll) * (1 - Math.exp(-delta / 120));
    if (Math.abs(scrollY - currentScroll) < .1) currentScroll = scrollY;
    render();
    frameId = currentScroll === scrollY ? 0 : requestAnimationFrame(tick);
    if (!frameId) lastTime = 0;
  }

  function schedule() {
    if (!frameId) frameId = requestAnimationFrame(tick);
  }
  addEventListener('scroll', schedule, { passive: true });
  addEventListener('resize', schedule, { passive: true });
  reduced.addEventListener('change', schedule);
  paper.addEventListener('load', schedule);
  schedule();
})();
