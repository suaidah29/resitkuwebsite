<?php
/** Halaman Hubungi (/hubungi). Dimuatkan oleh functions.php; mesej boleh diisi awal melalui ?mesej=. */
$home = home_url( '/' );
$wa   = resitku_whatsapp_number();
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1">

<?php wp_head(); ?>
<style>
  .contact { min-height: 100vh; padding: 150px 24px 90px; background: radial-gradient(ellipse 60% 45% at 85% 8%, rgba(255,255,255,.4), transparent 70%), linear-gradient(180deg, var(--yellow-soft) 0%, var(--yellow) 55%, var(--yellow-dark) 100%); }
  .contact-in { max-width: 620px; margin: auto; }
  .contact .tag { display: inline-block; font: 700 13px/1 var(--font-head); letter-spacing: .2em; text-transform: uppercase; color: var(--ink); }
  .contact h1 { margin: 14px 0 16px; font-size: clamp(38px, 5vw, 56px); line-height: 1.1; }
  .contact .intro { font-size: 18px; line-height: 1.7; color: var(--ink); }
  .cform { margin-top: 36px; padding: 32px; border-radius: 28px; background: #fff; border: 1.5px solid #E8DFC0; box-shadow: 0 18px 40px rgba(120,80,0,.08); }
  .cform label { display: block; margin: 0 0 8px; font-weight: 600; font-size: 15px; }
  .cform label small { font-weight: 400; color: #6b6652; }
  .cform .req { color: var(--yellow-dark); }
  .cform input, .cform textarea { width: 100%; margin-bottom: 22px; padding: 14px 18px; border: 1.5px solid #E8DFC0; border-radius: 16px; background: #FFFDF5; font: 400 16px var(--font); color: var(--ink); }
  .cform textarea { min-height: 150px; resize: vertical; }
  .cform input:focus-visible, .cform textarea:focus-visible { outline: 3px solid var(--yellow); outline-offset: 1px; border-color: var(--yellow-dark); }
  .cform .btn { width: 100%; justify-content: center; border: 0; cursor: pointer; }
  .cform .note { margin: 14px 0 0; text-align: center; font-size: 14px; color: #6b6652; }
  .cform .direct { display: flex; flex-wrap: wrap; justify-content: space-between; gap: 10px 20px; margin-top: 24px; padding-top: 22px; border-top: 1px solid #E8DFC0; font-size: 15px; }
  .cform .direct a { font-weight: 600; }
  .cform .direct a:hover { color: var(--yellow-dark); }
  @media (max-width: 760px) { .contact { padding-top: 120px; } .cform { padding: 22px; } }
</style>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<nav class="is-scrolled" aria-label="Utama">
  <a class="logo" href="<?php echo esc_url( $home ); ?>"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/logo-nav.png' ) ); ?>" alt="Resitku" width="1600" height="974"></a>
  <div class="links">
    <a href="<?php echo esc_url( $home ); ?>#ciri" data-ms="Ciri" data-en="Features">Ciri</a>
    <a href="<?php echo esc_url( $home ); ?>#cara-guna" data-ms="Cara Guna" data-en="How It Works">Cara Guna</a>
    <a href="<?php echo esc_url( $home ); ?>#resitku-biz">Resitku Biz</a>
    <a href="<?php echo esc_url( $home ); ?>#harga" data-ms="Harga" data-en="Pricing">Harga</a>
    <a href="<?php echo esc_url( $home ); ?>#faq" data-ms="Soalan Lazim" data-en="FAQ">Soalan Lazim</a>
  </div>
  <div class="cta">
    <div class="lang" role="group" aria-label="Bahasa / Language">
      <button type="button" data-lang="ms" aria-pressed="true">BM</button>
      <button type="button" data-lang="en" aria-pressed="false">EN</button>
    </div>
    <a class="btn btn-yellow" href="<?php echo esc_url( $home ); ?>"><span data-ms="Laman Utama" data-en="Home">Laman Utama</span></a>
  </div>
</nav>

<main class="contact">
  <div class="contact-in">
    <span class="tag" data-ms="Hubungi" data-en="Contact">Hubungi</span>
    <h1 data-ms="Hubungi Kami" data-en="Contact Us">Hubungi Kami</h1>
    <p class="intro" data-ms="Ada soalan, maklum balas atau perlukan bantuan? Hantar mesej ringkas kepada kami dan pasukan Resitku akan membalas anda melalui WhatsApp." data-en="Have a question, feedback or need help? Send us a short message and the Resitku team will reply to you on WhatsApp.">Ada soalan, maklum balas atau perlukan bantuan? Hantar mesej ringkas kepada kami dan pasukan Resitku akan membalas anda melalui WhatsApp.</p>

    <form class="cform" id="cform" novalidate>
      <label for="c-name"><span data-ms="Nama" data-en="Name">Nama</span> <span class="req">*</span></label>
      <input id="c-name" name="name" type="text" autocomplete="name" required data-ph-ms="Nama anda" data-ph-en="Your name" placeholder="Nama anda">
      <label for="c-mail"><span data-ms="E-mel" data-en="Email">E-mel</span> <small data-ms="(pilihan)" data-en="(optional)">(pilihan)</small></label>
      <input id="c-mail" name="email" type="email" autocomplete="email" placeholder="nama@contoh.com">
      <label for="c-msg"><span data-ms="Mesej" data-en="Message">Mesej</span> <span class="req">*</span></label>
      <textarea id="c-msg" name="message" required data-ph-ms="Bagaimana kami boleh membantu anda?" data-ph-en="How can we help you?" placeholder="Bagaimana kami boleh membantu anda?"></textarea>
      <button class="btn btn-yellow" type="submit"><span data-ms="Hantar melalui WhatsApp" data-en="Send via WhatsApp">Hantar melalui WhatsApp</span></button>
      <p class="note" data-ms="Mesej anda akan dibuka dalam WhatsApp untuk anda hantar kepada pasukan kami." data-en="Your message opens in WhatsApp for you to send to our team.">Mesej anda akan dibuka dalam WhatsApp untuk anda hantar kepada pasukan kami.</p>
      <div class="direct">
        <span><span data-ms="WhatsApp terus:" data-en="WhatsApp directly:">WhatsApp terus:</span> <a href="https://wa.me/<?php echo esc_attr( $wa ); ?>" target="_blank" rel="noopener">+<?php echo esc_html( $wa ); ?></a></span>
        <a href="mailto:support@appvolusi.com">support@appvolusi.com</a>
      </div>
    </form>
  </div>
</main>

<?php get_template_part( 'footer', 'site' ); ?>
<script>
(function () {
  var form = document.getElementById('cform'), msg = form.message, btns = document.querySelectorAll('.lang button');
  function setLang(l) {
    document.documentElement.lang = l;
    document.querySelectorAll('[data-ms]').forEach(function (el) { el.innerHTML = el.dataset[l]; /* kandungan statik dipercayai */ });
    document.querySelectorAll('[data-ph-' + l + ']').forEach(function (el) { el.placeholder = el.getAttribute('data-ph-' + l); });
    btns.forEach(function (b) { b.setAttribute('aria-pressed', b.dataset.lang === l); });
    try { localStorage.setItem('resitku-lang', l); } catch (e) {}
  }
  btns.forEach(function (b) { b.addEventListener('click', function () { setLang(b.dataset.lang); }); });
  var saved; try { saved = localStorage.getItem('resitku-lang'); } catch (e) {}
  if (saved === 'en') setLang('en');

  // Mesej awal daripada butang "Hubungi Sokongan" (?mesej=...)
  var pre = new URLSearchParams(location.search).get('mesej');
  if (pre) msg.value = pre;

  form.addEventListener('submit', function (e) {
    e.preventDefault();
    if (!form.name.value.trim() || !msg.value.trim()) { (form.name.value.trim() ? msg : form.name).focus(); return; }
    var text = msg.value.trim() + '\n\n— ' + form.name.value.trim() + (form.email.value.trim() ? ' (' + form.email.value.trim() + ')' : '');
    window.open('https://wa.me/<?php echo esc_js( $wa ); ?>?text=' + encodeURIComponent(text), '_blank', 'noopener');
  });
})();
</script>
<?php wp_footer(); ?>
</body>
</html>
