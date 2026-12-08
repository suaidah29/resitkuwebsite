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
  let currentScroll = scrollY;
  let frameId = 0;
  let lastTime = 0;
  const ctx = canvas?.getContext('2d');
  const blend = document.createElement('canvas');
  const blendCtx = blend.getContext('2d');
  const sheet = new Image();
  let ready = false;
  // Eight cells, read left-to-right across two rows. Coordinates are
  // normalized to a 400 x 500 cell, so the original sheet can stay intact.
  const grips = [[302, 144], [300, 150], [302, 165], [300, 168],
    [293, 168], [284, 173], [279, 175], [278, 177]];
  // Smaller than before: less upscaling of the 396px source cell keeps it sharper.
  const owner = { x:110, y:150, width:600, height:750 };
  const paperWidth = 56;
  const contactAt = .58;
  sheet.onload = () => {
    if (!ctx || !blendCtx || sheet.naturalWidth < 4 || sheet.naturalHeight < 2) return;
    blend.width = sheet.naturalWidth / 4;
    blend.height = sheet.naturalHeight / 2;
    ready = true;
    canvas.hidden = false;
    art.classList.add('frames-ready');
    schedule();
  };
  // Keep the existing photograph available if the sequence is missing.
  if (canvas?.dataset.frames) sheet.src = canvas.dataset.frames;

  function drawCell(target, index, alpha) {
    const cellWidth = sheet.naturalWidth / 4;
    const cellHeight = sheet.naturalHeight / 2;
    target.globalAlpha = alpha;
    target.drawImage(sheet, index % 4 * cellWidth, Math.floor(index / 4) * cellHeight,
      cellWidth, cellHeight, 0, 0, blend.width, blend.height);
    target.globalAlpha = 1;
  }

  function armPath(target) {
    // Only the reaching arm changes; keep the original face and apron crisp.
    const sx = blend.width / 400, sy = blend.height / 500;
    const points = [[230,60],[400,60],[400,355],[335,355],[285,315],[255,255],[230,215]];
    target.moveTo(points[0][0] * sx, points[0][1] * sy);
    points.slice(1).forEach(([x,y]) => target.lineTo(x * sx, y * sy));
    target.closePath();
  }

  function composeOwner(index, next, mix) {
    blendCtx.clearRect(0, 0, blend.width, blend.height);
    blendCtx.save();
    blendCtx.beginPath();
    blendCtx.rect(0, 0, blend.width, blend.height);
    armPath(blendCtx);
    blendCtx.clip('evenodd');
    drawCell(blendCtx, 0, 1);
    blendCtx.restore();
    blendCtx.save();
    blendCtx.beginPath();
    armPath(blendCtx);
    blendCtx.clip();
    // Premultiplied weighted sum avoids leaving the previous hand fully visible
    // through transparent pixels of the next frame.
    drawCell(blendCtx, index, 1 - mix);
    if (mix > 0) {
      blendCtx.globalCompositeOperation = 'lighter';
      drawCell(blendCtx, next, mix);
    }
    blendCtx.restore();
  }

  // `pos` is a continuous 0..7 frame position; neighbours are cross-faded.
  function drawOwner(pos, holding) {
    const index = Math.min(7, Math.floor(pos));
    const next = Math.min(7, index + 1);
    const fraction = pos - index;
    const mix = fraction * fraction * (3 - 2 * fraction);
    const gx = grips[index][0] + (grips[next][0] - grips[index][0]) * mix;
    const gy = grips[index][1] + (grips[next][1] - grips[index][1]) * mix;
    const x = owner.x + gx / 400 * owner.width;
    const y = owner.y + gy / 500 * owner.height;
    // Backing store follows the displayed size x devicePixelRatio, so it is not stretched.
    const k = Math.min(3, window.devicePixelRatio || 1) * art.getBoundingClientRect().width / 1600;
    const w = Math.max(1, Math.round(1600 * k)), h = Math.max(1, Math.round(900 * k));
    if (canvas.width !== w || canvas.height !== h) { canvas.width = w; canvas.height = h; }
    ctx.setTransform(w / 1600, 0, 0, h / 900, 0, 0);
    ctx.imageSmoothingEnabled = true;
    ctx.imageSmoothingQuality = 'high';
    ctx.clearRect(0, 0, 1600, 900);
    // Draw the receipt behind the fingers. It uses the same image and anchor
    // as the flying receipt, so there is no second receipt at hand-off.
    if (holding && paper.complete && paper.naturalWidth) {
      const height = paperWidth * paper.naturalHeight / paper.naturalWidth;
      ctx.save();
      ctx.translate(x, y);
      ctx.rotate(-8 * Math.PI / 180);
      ctx.drawImage(paper, -paperWidth / 2, -height * .84, paperWidth, height);
      ctx.restore();
    }
    composeOwner(index, next, mix);
    ctx.save();
    ctx.filter = 'contrast(1.035)';
    ctx.drawImage(blend, owner.x, owner.y, owner.width, owner.height);
    ctx.restore();
    canvas.dataset.frame = String(index);
    canvas.dataset.holding = String(holding);
    return { x, y };
  }

  function render() {
    const rect = art.getBoundingClientRect();
    const scale = rect.width / 1600;
    const top = rect.top + scrollY;
    const end = Math.max(1, top - innerHeight * .08);
    const p = reduced.matches ? 1 : clamp(currentScroll / end);
    const holding = ready && p >= contactAt;
    const gripProgress = clamp((p - contactAt) / (1 - contactAt));
    const pos = gripProgress * gripProgress * (3 - 2 * gripProgress) * 7;
    const hand = ready ? drawOwner(pos, holding) : { x:688, y:257 };
    const handX = rect.left + hand.x * scale;
    const handY = top + hand.y * scale;
    const flight = ready ? clamp(p / contactAt) : p;
    const eased = flight * flight * (3 - 2 * flight);
    const flutter = Math.sin(Math.PI * flight);
    const width = (innerWidth < 640 ? 100 : 155) * (1 - eased) + (ready ? paperWidth : 48) * scale * eased;
    const ratio = paper.naturalHeight / (paper.naturalWidth || 1);
    const startX = innerWidth * .64;
    const startY = hero.offsetHeight * .2;
    const x = startX + (handX - startX) * eased + Math.sin(flight * 11) * 45 * flutter;
    const y = startY + (handY - startY) * flight;
    const angle = -18 * (1 - eased) + Math.sin(flight * 13) * 17 * flutter - 8 * eased;
    paper.style.width = width + 'px';
    paper.style.opacity = holding || reduced.matches ? '0' : String(clamp(p * 12));
    paper.style.transform = 'translate3d(' + (x - width / 2) + 'px,' +
      (y - scrollY - width * ratio * .84) + 'px,0) rotate(' + angle +
      'deg) rotateY(' + (Math.sin(flight * 10) * 35 * flutter) + 'deg)';
  }

  function tick(now) {
    const delta = lastTime ? Math.min(64, now - lastTime) : 16;
    lastTime = now;
    currentScroll = reduced.matches ? scrollY : currentScroll +
      (scrollY - currentScroll) * (1 - Math.exp(-delta / 120));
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
