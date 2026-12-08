(() => {
  const section = document.querySelector('#masalah');
  const art = section?.querySelector('.problem-art');
  const photo = art?.querySelector('.problem-background');
  const canvas = art?.querySelector('.problem-motion');
  const paper = document.querySelector('.hero .catch-source');
  if (!art || !canvas || !paper) return;
  const ctx = canvas.getContext('2d');
  if (!ctx) return;
  const reduced = matchMedia('(prefers-reduced-motion: reduce)');
  const clamp = v => Math.max(0, Math.min(1, v));
  const ease = t => t*t*t*(t*(t*6-15)+10);
  // 240 sampled poses, interpolated continuously at the display's refresh rate.
  // Coordinates use the original 1600 x 900 photograph, including its hand.
  const poses = Array.from({length:240}, (_, i) => {
    const t=i/239, f=ease(t), flutter=Math.sin(t*Math.PI*8)*Math.pow(1-t,2);
    return {
      x:650+(400-650)*f+Math.sin(t*Math.PI)*90+flutter*24,
      y:-150+(417+150)*f,
      angle:(18*(1-f)-12*f+flutter*22)*Math.PI/180,
      tilt:1-Math.abs(flutter)*.36
    };
  });
  let raf=0, previous=0, progress=null, visible=true;
  function render(now) {
    raf=0;
    if (!photo.complete || !photo.naturalWidth || !paper.complete || !paper.naturalWidth) return;
    const rect=section.getBoundingClientRect();
    const mobile=innerWidth<=760;
    const anchor=mobile?art.getBoundingClientRect().top:rect.top;
    const target=reduced.matches?1:clamp((innerHeight*.85-anchor)/(innerHeight*(mobile?.65:1.05)));
    const dt=previous?Math.min((now-previous)/1000,.05):1/60;
    previous=now;
    if(progress===null) progress=target;
    progress=reduced.matches?target:progress+(target-progress)*(1-Math.exp(-dt/.16));
    if(Math.abs(progress-target)<.00005) progress=target;
    const w=art.clientWidth,h=art.clientHeight,dpr=Math.min(devicePixelRatio||1,2);
    if(canvas.width!==Math.round(w*dpr)||canvas.height!==Math.round(h*dpr)) {
      canvas.width=Math.round(w*dpr); canvas.height=Math.round(h*dpr);
    }
    ctx.setTransform(dpr,0,0,dpr,0,0); ctx.clearRect(0,0,w,h);
    const scale=Math.max(w/1600,h/900), oy=(h-900*scale)/2;
    ctx.translate(0,oy);ctx.scale(scale,scale);
    const frame=progress*239, a=poses[Math.floor(frame)],b=poses[Math.min(239,Math.floor(frame)+1)],mix=frame%1;
    const lerp=key=>a[key]+(b[key]-a[key])*mix;
    const pw=45,ph=pw*paper.naturalHeight/paper.naturalWidth;
    ctx.save();ctx.translate(lerp('x'),lerp('y'));ctx.rotate(lerp('angle'));ctx.scale(lerp('tilt'),1);
    ctx.globalAlpha=reduced.matches?1:clamp(progress*10);
    ctx.shadowColor='rgba(30,45,30,.22)';ctx.shadowBlur=5;ctx.shadowOffsetY=3;
    ctx.drawImage(paper,-pw/2,-ph,pw,ph);ctx.restore();
    // Restore the photographed fingers above the paper at contact. This keeps
    // the same face and hand and makes the paper sit behind the fingertips.
    if(progress>.75) {
      ctx.save();ctx.beginPath();
      ctx.moveTo(378,416);ctx.lineTo(398,396);ctx.lineTo(414,386);
      ctx.lineTo(419,391);ctx.lineTo(405,407);ctx.lineTo(430,399);
      ctx.lineTo(434,404);ctx.lineTo(411,417);ctx.lineTo(431,415);
      ctx.lineTo(434,421);ctx.lineTo(406,427);ctx.lineTo(393,438);
      ctx.lineTo(376,435);ctx.closePath();ctx.clip();
      ctx.drawImage(photo,0,0,1600,900);ctx.restore();
    }
    canvas.dataset.frame=frame.toFixed(2);
    if(visible && progress!==target && !reduced.matches) raf=requestAnimationFrame(render);
    else previous=0;
  }
  function schedule(){if(!raf)raf=requestAnimationFrame(render);}
  const observer=new IntersectionObserver(entries=>{visible=entries[0].isIntersecting;if(visible)schedule();},{rootMargin:'200px'});
  observer.observe(section);
  addEventListener('scroll',()=>{if(visible)schedule();},{passive:true});
  addEventListener('resize',schedule,{passive:true});
  photo.addEventListener('load',schedule);paper.addEventListener('load',schedule);
  reduced.addEventListener('change',schedule);
  schedule();
})();
