/* Menu hamburger mudah alih: dijana di sini supaya satu fail melayani semua templat (utama, hubungi, legal). */
(function () {
  var nav = document.querySelector('nav[aria-label]'), links = nav && nav.querySelector('.links');
  if (!links) return;
  var cta = nav.querySelector('.cta') || nav;
  var btn = document.createElement('button');
  btn.type = 'button'; btn.className = 'nav-toggle'; btn.setAttribute('aria-expanded', 'false');
  btn.setAttribute('aria-controls', 'nav-links'); btn.setAttribute('aria-label', 'Menu');
  btn.innerHTML = '<span></span><span></span><span></span>';
  links.id = 'nav-links';
  cta.appendChild(btn);
  var language = nav.querySelector('.lang');
  var mobile = matchMedia('(max-width: 960px)');
  function placeLanguage() {
    if (!language) return;
    if (mobile.matches) links.appendChild(language);
    else cta.insertBefore(language, cta.firstChild);
  }
  placeLanguage();
  mobile.addEventListener('change', placeLanguage);
  // Butang CTA disalin ke panel untuk telefon kecil (bar nav terlalu sempit); CSS sembunyikan salinan ini pada skrin lebih lebar.
  nav.querySelectorAll('.cta .btn, :scope > .btn').forEach(function (b) {
    var c = b.cloneNode(true); c.classList.add('links-cta'); links.appendChild(c);
  });
  function set(open) { nav.classList.toggle('menu-open', open); btn.setAttribute('aria-expanded', open); }
  btn.addEventListener('click', function () { set(!nav.classList.contains('menu-open')); });
  links.addEventListener('click', function (e) { if (e.target.closest('a')) set(false); });
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && nav.classList.contains('menu-open')) { set(false); btn.focus(); } });
  document.addEventListener('click', function (e) { if (!nav.contains(e.target)) set(false); });
  matchMedia('(min-width: 961px)').addEventListener('change', function (m) { if (m.matches) set(false); });
})();
