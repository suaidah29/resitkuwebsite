(() => {
  const scene = document.querySelector('.problem-scene');
  if (!scene) return;
  const person = scene.querySelector('.problem-person');
  const reduced = matchMedia('(prefers-reduced-motion: reduce)');
  const assetBase = scene.dataset.assetBase || 'assets/receipts/';
  const names = ['aeon', 'alltech', 'fitnation', 'klinik', 'popular', 'restoran'];
  // Positions avoid the face; the upper-right receipt moves toward the raised hand.
  const paths = [
    [8,-12,3,59,-24,20,12,'far'], [76,-24,76,22,27,-16,13,'mid'],
    [40,-23,28,3,-17,24,10,'far'], [94,3,87,65,22,-29,13,'mid'],
    [5,22,7,82,-15,18,15,'near'], [58,-32,54,8,14,-25,9,'far'],
    [80,32,74,86,-25,20,15,'near'], [22,-15,13,15,30,-12,11,'mid']
  ];
  const papers = paths.map((path,i) => {
    const el = document.createElement('div'); el.className = 'rc';
    const img = document.createElement('img'); img.src = `${assetBase}${names[i % names.length]}.webp`;
    img.alt = ''; img.decoding = 'async'; el.append(img);
    scene.querySelector('#' + path[7]).append(el);
    return {el,path};
  });
  let pending = false;
  function render() {
    pending = false;
    const rect = scene.getBoundingClientRect();
    const progress = reduced.matches ? .62 : Math.max(0,Math.min(1,(innerHeight*.9 - rect.top)/(innerHeight*.55 + rect.height*.25)));
    const eased = progress * progress * (3 - 2 * progress);
    papers.forEach(({el,path:[x0,y0,x1,y1,r0,r1,width]},i) => {
      const p = i === 1 ? Math.min(1,eased*1.45) : Math.max(0,Math.min(1,(eased-i*.025)*1.18));
      // Flutter ayun-berpusing macam kertas; sin(πp) = 0 di mula & hujung, jadi resit mendarat tepat di tangan.
      const fl = reduced.matches ? 0 : Math.sin(Math.PI * p), ph = i * 1.9;
      const x = (x0+(x1-x0)*p + Math.sin(p*7+ph)*5*fl)*rect.width/100;
      const y = (y0+(y1-y0)*p)*rect.height/100;
      const rot = r0+(r1-r0)*p + Math.sin(p*9+ph)*14*fl;
      const tilt = `rotateY(${Math.sin(p*8+ph)*55*fl}deg) rotateX(${Math.cos(p*6+ph)*30*fl}deg)`;
      el.style.width = `${width}%`;
      el.style.opacity = reduced.matches ? '.85' : String(Math.min(1,p*5));
      el.style.transform = `translate3d(${x}px,${y}px,0) rotate(${rot}deg) perspective(700px) ${tilt}`;
    });
    person.style.transform = reduced.matches ? 'none' : `translate(${(1-Math.min(1,eased*1.45))*-22}px,${(1-Math.min(1,eased*1.45))*34}px) rotate(${(1-Math.min(1,eased*1.45))*-6}deg)`;
  }
  function schedule() { if (!pending) { pending=true; requestAnimationFrame(render); } }
  addEventListener('scroll',schedule,{passive:true});
  addEventListener('resize',schedule,{passive:true});
  reduced.addEventListener('change',schedule);
  render();
})();
