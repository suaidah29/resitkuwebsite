<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1">

<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#utama" data-ms="Langkau ke kandungan" data-en="Skip to content">Langkau ke kandungan</a>
<header class="hero">
  <nav aria-label="Utama" data-en-aria-label="Main">
    <a class="logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">
      <img src="<?php echo esc_url( get_theme_file_uri( 'assets/' ) ); ?>logo-nav.png" alt="Resitku" width="1600" height="974">
    </a>
    <div class="links">
      <a href="#ciri" data-ms="Ciri" data-en="Features">Ciri</a>
      <a href="#cara-guna" data-ms="Cara Guna" data-en="How It Works">Cara Guna</a>
      <a href="#resitku-biz">Resitku Biz</a>
      <a href="#harga" data-ms="Harga" data-en="Pricing">Harga</a>
      <a href="#faq" data-ms="Soalan Lazim" data-en="FAQ">Soalan Lazim</a>
    </div>
    <div class="cta">
      <div class="lang" role="group" aria-label="Bahasa / Language">
        <button type="button" data-lang="ms" aria-pressed="true">BM</button>
        <button type="button" data-lang="en" aria-pressed="false">EN</button>
      </div>
      <a class="btn btn-outline" href="<?php echo esc_url( get_theme_mod( 'resitku_login_url', home_url( '/hubungi' ) ) ); ?>" data-ms="Log Masuk" data-en="Log In">Log Masuk</a>
      <a class="btn btn-yellow" href="#harga"><span data-ms="Mulakan" data-en="Get Started">Mulakan</span>
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 5l7 7-7 7"/></svg>
      </a>
    </div>
  </nav>

  <div class="wrap">
    <div class="copy">
      <span class="badge" data-ms="Mudah dan Selamat" data-en="Simple and Secure">Mudah dan Selamat</span>
      <h1 data-ms="Aplikasi Urus Cukai &amp; Akaun Bisnes Dengan <span class='ul'>Pantas</span>, <em>Snap &amp; Upload Jer.</em>" data-en="The App to Manage Business Tax &amp; Accounts <span class='ul'>Quickly</span>, <em>Just Snap &amp; Upload.</em>">Aplikasi Urus Cukai &amp; Akaun Bisnes Dengan <span class="ul">Pantas</span>, <em>Snap &amp; Upload Jer.</em></h1>
      <p class="lead" data-ms="Dari resit hingga akaun dan cukai, semuanya tersusun kemas di satu tempat supaya anda boleh fokus membesarkan perniagaan." data-en="From receipts to accounts and tax, everything is neatly organised in one place so you can focus on growing your business.">Dari resit hingga akaun dan cukai, semuanya tersusun kemas di satu tempat supaya anda boleh fokus membesarkan perniagaan.</p>
      <div class="stores">
        <a class="store" href="https://apps.apple.com/my/app/resitku/id6443491787" target="_blank" rel="noopener" aria-label="Download on the App Store">
          <svg viewBox="0 0 24 24" fill="#fff" aria-hidden="true"><path d="M16.4 12.6c0-2.3 1.9-3.4 2-3.5-1.1-1.600-2.800-1.800-3.400-1.800-1.400-.1-2.800.9-3.500.9-.7 0-1.800-.8-3-.8-1.500 0-3 .9-3.800 2.300-1.600 2.800-.4 7 1.200 9.300.8 1.100 1.700 2.400 2.900 2.300 1.200 0 1.600-.7 3-.7s1.800.7 3 .7c1.200 0 2-1.100 2.800-2.200.9-1.300 1.200-2.500 1.300-2.600-.1 0-2.500-1-2.500-3.900zM14.100 5.700c.6-.8 1.100-1.900.9-3-.9 0-2.100.6-2.800 1.400-.6.700-1.100 1.800-1 2.900 1.100.1 2.200-.5 2.900-1.300z"/></svg>
          <span><small>Download on the</small><b>App Store</b></span>
        </a>
        <a class="store" href="https://play.google.com/store/apps/details?id=com.resitku.resitku" target="_blank" rel="noopener" aria-label="Get it on Google Play">
          <svg viewBox="0 0 24 24" aria-hidden="true"><path fill="#00D7FE" d="M3 2.500v19l10-9.500z"/><path fill="#00F076" d="M3 2.500 16.500 10 13 12z"/><path fill="#FF3A44" d="M3 21.500 16.500 14 13 12z"/><path fill="#FFD500" d="M16.500 10 21 12.500c.8.500.8 1.500 0 2L16.500 14 13 12z"/></svg>
          <span><small>GET IT ON</small><b>Google Play</b></span>
        </a>
        <a class="store" href="https://appgallery.huawei.com/app/C107320507" target="_blank" rel="noopener" aria-label="Explore it on Huawei AppGallery">
          <svg viewBox="0 0 24 24" aria-hidden="true"><rect width="24" height="24" rx="5.500" fill="#CE0E2D"/><path d="M8 7.500c.8 1 1.800 1.500 4 1.500s3.200-.5 4-1.500" fill="none" stroke="#fff" stroke-width="1.200" stroke-linecap="round"/><text x="12" y="18" fill="#fff" font-size="4.500" font-weight="700" text-anchor="middle" font-family="Arial,sans-serif">HUAWEI</text></svg>
          <span><small>EXPLORE IT ON</small><b>AppGallery</b></span>
        </a>
      </div>
      <p class="proof"><b>40,000+</b> <span data-ms="pengguna mempercayai Resitku" data-en="users trust Resitku">pengguna mempercayai Resitku</span></p>
    </div>
  </div>
<?php
// Hujan resit 3 lapisan (belakang kecil+kabur+perlahan, depan besar+laju) untuk kesan kedalaman.
$files  = array( 'aeon' => 1086, 'klinik' => 899, 'popular' => 1294, 'fitnation' => 1001, 'restoran' => 1117, 'alltech' => 1040 );
$names  = array_keys( $files );
$layers = array( // lebar px, tempoh s, kabur px, legap
  'back'  => array( 85, 26, 2.5, .55 ),
  'mid'   => array( 130, 16, 0, .95 ),
  'front' => array( 190, 10, 1.5, 1 ),
);
$count = array( 'back' => 9, 'mid' => 8, 'front' => 5 );
mt_srand( 7 ); // tetap supaya susunan sama setiap kali
?>
<section class="rain" aria-hidden="true">
  <?php foreach ( $layers as $k => $l ) : for ( $i = 0; $i < $count[ $k ]; $i++ ) :
    $n = $names[ ( $i + strlen( $k ) ) % 6 ];
    $x = ( $i + mt_rand( 0, 70 ) / 100 ) * 100 / $count[ $k ] - 2; ?>
    <img class="l-<?php echo esc_attr( $k ); ?><?php echo ( $k === 'front' && $i === 3 ) ? ' catch-source' : ''; ?>" src="<?php echo esc_url( get_theme_file_uri( 'assets/receipts/' . $n . '.webp' ) ); ?>" alt="" width="560" height="<?php echo (int) $files[ $n ]; ?>" style="--x:<?php echo round( $x, 1 ); ?>%;--w:<?php echo (int) ( $l[0] * mt_rand( 90, 115 ) / 100 ); ?>px;--d:<?php echo round( $l[1] * mt_rand( 85, 120 ) / 100, 1 ); ?>s;--delay:<?php echo mt_rand( 0, 8 ); ?>s;--r:<?php echo mt_rand( -14, 14 ); ?>deg;--b:<?php echo $l[2]; ?>px;--o:<?php echo $l[3]; ?>;--sw:<?php echo mt_rand( 14, 40 ); ?>px">
  <?php endfor; endforeach; ?>
</section>
</header>

<main id="utama" tabindex="-1">
<section class="problem" id="masalah" aria-labelledby="problem-h">
  <div class="flood" aria-hidden="true"></div>
  <div class="problem-in">
    <div class="problem-layout">
    <div class="problem-copy">
    <p class="eyebrow" data-ms="Realiti" data-en="The Reality">Realiti</p>
    <h2 id="problem-h" data-ms="Masalah yang <em>individu &amp; business owner</em> kerap hadapi" data-en="Problems <em>individuals &amp; business owners</em> often face">Masalah yang <em>individu &amp; business owner</em> kerap hadapi</h2>
    <p class="intro" data-ms="Kerja harian ramai boleh uruskan. Tapi bila sampai bab rekod, laporan dan cukai, mulalah pening." data-en="Most owners handle the day-to-day just fine. But records, reports and tax? That's where it gets messy.">Kerja harian ramai boleh uruskan. Tapi bila sampai bab rekod, laporan dan cukai, mulalah pening.</p>

    </div>
    <div class="problem-scene" aria-hidden="true">
      <div class="problem-scene-art">
        <img class="problem-scene-photo" src="<?php echo esc_url( get_theme_file_uri( 'assets/problem-stall.webp' ) . '?v=' . filemtime( get_theme_file_path( 'assets/problem-stall.webp' ) ) ); ?>" alt="" width="1600" height="900" decoding="async">
        <canvas class="problem-catch" width="1600" height="900" data-frames="<?php echo esc_url( get_theme_file_uri( 'assets/problem-man-reaching.png' ) . '?v=' . filemtime( get_theme_file_path( 'assets/problem-man-reaching.png' ) ) ); ?>" data-held="<?php echo esc_url( get_theme_file_uri( 'assets/problem-man-held.png' ) . '?v=' . filemtime( get_theme_file_path( 'assets/problem-man-held.png' ) ) ); ?>" hidden></canvas>
        <i class="problem-lock"></i>
      </div>
    </div>
    <ol class="steps">
      <li class="pcard" data-tag="DENDA">
        <span class="pi"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3 2.5 20h19z"/><path d="M12 10v5M12 18v.01"/></svg></span>
        <h3 data-ms="Kena penalti LHDN, lagi?" data-en="Hit with another LHDN penalty?">Kena penalti LHDN, lagi?</h3>
        <p data-ms="Lewat hantar atau rekod tak lengkap, denda datang tanpa amaran." data-en="Late filing or incomplete records, and the penalty lands without warning.">Lewat hantar atau rekod tak lengkap, denda datang tanpa amaran.</p>
      </li>
      <li class="pcard" data-tag="DITOLAK">
        <span class="pi"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 3h9l4 4v14H6z"/><path d="M14 3v5h5M9 13h7M9 17h5"/></svg></span>
        <h3 data-ms="Pinjaman &amp; geran sukar lulus" data-en="Struggling to get loans &amp; grants">Pinjaman &amp; geran sukar lulus</h3>
        <p data-ms="Bank dan agensi mahu penyata kewangan yang kemas, tapi rekod anda bersepah." data-en="Banks and agencies want tidy financial statements, but your records are all over the place.">Bank dan agensi mahu penyata kewangan yang kemas, tapi rekod anda bersepah.</p>
      </li>
      <li class="pcard" data-tag="RUGI?">
        <span class="pi"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M9.5 9.5a2.5 2.5 0 1 1 3.5 2.3c-.7.4-1 .9-1 1.7M12 17v.01"/></svg></span>
        <h3 data-ms="Jual banyak, tapi duit ke mana?" data-en="Selling a lot, but where did the money go?">Jual banyak, tapi duit ke mana?</h3>
        <p data-ms="Tak pasti untung atau rugi sehingga hujung tahun." data-en="Not sure if you are in profit or loss until year-end.">Tak pasti untung atau rugi sehingga hujung tahun.</p>
      </li>
      <li class="pcard" data-tag="PANIK">
        <span class="pi"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg></span>
        <h3 data-ms="Resit hilang, musim cukai dah sampai" data-en="Receipts lost, tax season is here">Resit hilang, musim cukai dah sampai</h3>
        <p data-ms="Kutip semula dokumen dan semak transaksi lama sampai lewat malam." data-en="Digging up documents and rechecking old transactions late into the night.">Kutip semula dokumen dan semak transaksi lama sampai lewat malam.</p>
      </li>
      <li class="pcard" data-tag="KELIRU">
        <span class="pi"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 8h13l-3-3M20 16H7l3 3"/></svg></span>
        <h3 data-ms="Duit bisnes &amp; peribadi bercampur" data-en="Business &amp; personal money mixed up">Duit bisnes &amp; peribadi bercampur</h3>
        <p data-ms="Susah nak tahu untung sebenar, dan rekod jadi kelam-kabut bila tiba masa buat cukai." data-en="Hard to know your real profit, and records turn chaotic when tax time comes.">Susah nak tahu untung sebenar, dan rekod jadi kelam-kabut bila tiba masa buat cukai.</p>
      </li>
    </ol>
    <p class="pclose" data-ms="Anda tidak sepatutnya menunggu sehingga hujung tahun untuk memahami keadaan kewangan perniagaan anda. <b>Resitku membantu anda bermula dengan lebih teratur, dari hari pertama.</b>" data-en="You shouldn't have to wait until year-end to understand your business finances. <b>Resitku helps you start more organised, from day one.</b>">Anda tidak sepatutnya menunggu sehingga hujung tahun untuk memahami keadaan kewangan perniagaan anda. <b>Resitku membantu anda bermula dengan lebih teratur, dari hari pertama.</b></p>
    </div>
    <div class="problem-flash" aria-hidden="true"></div>
  </div>
</section>

<section class="solve" id="ciri" aria-labelledby="solve-h">
  <div class="solve-in">
    <div class="solve-copy">
      <p class="eyebrow" data-ms="Kenalkan Resitku" data-en="Meet Resitku">Kenalkan Resitku</p>
      <h2 id="solve-h" data-ms="Urusan akaun dan cukai.<br><em>Satu tempat.</em>" data-en="Accounts and tax matters.<br><em>One place.</em>">Urusan akaun dan cukai.<br><em>Satu tempat.</em></h2>
      <p class="intro" data-ms="<b class=&quot;hl&quot;>Snap perbelanjaan dan pendapatan</b>, Resitku susun selebihnya, dari rekod harian hingga laporan untung rugi. Anda fokus membesarkan perniagaan, bukan mengejar kertas." data-en="<b class=&quot;hl&quot;>Snap your expenses and income</b>, and Resitku organises the rest, from daily records to profit and loss reports. You focus on growing your business, not chasing paper."><b class="hl">Snap perbelanjaan dan pendapatan</b>, Resitku susun selebihnya, dari rekod harian hingga laporan untung rugi. Anda fokus membesarkan perniagaan, bukan mengejar kertas.</p>
    </div>
    <div class="fstage">
    <ul class="fcol">
      <li class="fcard" data-g="rekod" style="--i:0;--r:-1.5deg;--x:70px;--y:0px"><span class="fi"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 20V4M3 8l4-4 4 4M17 4v16M13 16l4 4 4-4"/></svg></span><div><h3 data-ms="Duit Masuk &amp; Keluar" data-en="Money In &amp; Out">Duit Masuk &amp; Keluar</h3><p data-ms="Rekod pendapatan dan jejaki perbelanjaan, tahu ke mana duit anda pergi." data-en="Record income and track spending, know where your money goes.">Rekod pendapatan dan jejaki perbelanjaan, tahu ke mana duit anda pergi.</p></div></li>
      <li class="fcard" data-g="rekod" style="--i:1;--r:1.2deg;--x:0px;--y:0px"><span class="fi"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 8V5a1 1 0 0 1 1-1h3M16 4h3a1 1 0 0 1 1 1v3M20 16v3a1 1 0 0 1-1 1h-3M8 20H5a1 1 0 0 1-1-1v-3"/><path d="M12 9l1 2 2 1-2 1-1 2-1-2-2-1 2-1z"/></svg></span><div><h3 data-ms="AI Automation" data-en="AI Automation">AI Automation</h3><p data-ms="Snap sahaja, AI uruskan selebihnya." data-en="Just snap, AI handles the rest.">Snap sahaja, AI uruskan selebihnya.</p></div></li>
      <li class="fcard" data-g="akaun" style="--i:2;--r:-1deg;--x:70px;--y:0px"><span class="fi"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 4h11a3 3 0 0 1 3 3v13H8a3 3 0 0 1-3-3z"/><path d="M5 17a3 3 0 0 1 3-3h11M9 8h6"/></svg></span><div><h3 data-ms="Akaun Bisnes Tersusun" data-en="Organised Business Accounts">Akaun Bisnes Tersusun</h3><p data-ms="Resit terus jadi rekod akaun, tanpa perlu taip semula." data-en="Receipts become accounting records, no retyping needed.">Resit terus jadi rekod akaun, tanpa perlu taip semula.</p></div></li>
      <li class="fcard" data-g="akaun" style="--i:3;--r:1.5deg;--x:30px;--y:0px"><span class="fi"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 7a2 2 0 0 1 2-2h4l2 2h8a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg></span><div><h3 data-ms="Simpanan Dokumen Selamat" data-en="Secure Document Storage">Simpanan Dokumen Selamat</h3><p data-ms="Semua resit dan dokumen disimpan kemas, mudah dicari bila-bila masa." data-en="All receipts and documents stored neatly, easy to find anytime.">Semua resit dan dokumen disimpan kemas, mudah dicari bila-bila masa.</p></div></li>
    </ul>
      <div class="solve-stage">
        <div class="device-float">
          <img class="mockup" src="<?php echo esc_url( get_theme_file_uri( 'assets/mockup-devices.png' ) ); ?>" alt="Resitku pada laptop aluminium dengan papan kekunci dan telefon: laporan untung rugi dan ringkasan resit" data-en-alt="Resitku on an aluminium laptop with keyboard and phone: profit and loss report and receipt summary" width="1536" height="1024" loading="lazy" decoding="async">
        </div>
      </div>
    <ul class="fcol">
      <li class="fcard" data-g="akaun" style="--i:4;--r:1.5deg;--x:-70px;--y:0px"><span class="fi"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3v9h9"/><path d="M20.5 15A9 9 0 1 1 9 3.5"/></svg></span><div><h3 data-ms="Untung Rugi &amp; Kunci Kira-kira" data-en="Profit &amp; Loss and Balance Sheet">Untung Rugi &amp; Kunci Kira-kira</h3><p data-ms="Lihat prestasi perniagaan tanpa perlu kira manual." data-en="See how your business performs without manual calculation.">Lihat prestasi perniagaan tanpa perlu kira manual.</p></div></li>
      <li class="fcard" data-g="akaun" style="--i:5;--r:-1.2deg;--x:0px;--y:0px"><span class="fi"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 3h12v18l-3-2-3 2-3-2-3 2z"/><path d="M9 8h6M9 12h6"/></svg></span><div><h3 data-ms="Invois &amp; Pelanggan" data-en="Invoices &amp; Customers">Invois &amp; Pelanggan</h3><p data-ms="Urus pelanggan dan jejak siapa yang belum bayar." data-en="Manage customers and track who has not paid.">Urus pelanggan dan jejak siapa yang belum bayar.</p></div></li>
      <li class="fcard" data-g="patuh" style="--i:6;--r:1deg;--x:-100px;--y:0px"><span class="fi"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6z"/><path d="M9 12l2 2 4-4"/></svg></span><div><h3 data-ms="Patuh Percukaian" data-en="Tax Ready">Patuh Percukaian</h3><p data-ms="Rekod kewangan tersusun untuk penyediaan cukai." data-en="Organised records ready for tax preparation.">Rekod kewangan tersusun untuk penyediaan cukai.</p></div></li>
      <li class="fcard" data-g="patuh" style="--i:7;--r:-1.5deg;--x:-30px;--y:0px"><span class="fi"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="9" cy="8" r="3"/><path d="M3 20a6 6 0 0 1 12 0"/><circle cx="17" cy="9" r="2.5"/><path d="M17 14a5 5 0 0 1 4 5"/></svg></span><div><h3 data-ms="Bantuan Profesional" data-en="Professional Help">Bantuan Profesional</h3><p data-ms="Akses kepada akauntan dan ejen cukai berdaftar." data-en="Access registered accountants and tax agents.">Akses kepada akauntan dan ejen cukai berdaftar.</p></div></li>
    </ul>
    </div>
  </div>
</section>

<script>
(function () { // kad keluar dari mockup serentak; main semula setiap kali section masuk skrin
  var st = document.querySelector('.fstage');
  if (!('IntersectionObserver' in window)) { st.classList.add('in'); return; }
  new IntersectionObserver(function (e) {
    var r = e[0].intersectionRatio;
    if (r >= .25) st.classList.add('in'); else if (r === 0) st.classList.remove('in'); // buang hanya bila betul-betul keluar skrin
  }, { threshold: [0, .25] }).observe(st);
})();
</script>

<?php
$slogan  = array( 'Bukan Sekadar Aplikasi Simpan Resit', 'More Than Just a Receipt-Saving App' );
$marquee = array( $slogan, $slogan, $slogan, $slogan ); // diulang supaya jalur penuh lebar skrin tanpa jurang
?>
<div class="ticker" aria-label="Resit terurus, akaun kemas, cukai bersedia">
  <div class="ticker-track">
    <?php for ( $g = 0; $g < 2; $g++ ) : ?>
    <div class="ticker-group"<?php echo $g ? ' aria-hidden="true"' : ''; ?>>
      <?php foreach ( $marquee as $m ) : ?>
      <span data-ms="<?php echo esc_attr( $m[0] ); ?>" data-en="<?php echo esc_attr( $m[1] ); ?>"><?php echo $m[0]; ?></span><i aria-hidden="true">✦</i>
      <?php endforeach; ?>
    </div>
    <?php endfor; ?>
  </div>
</div>

<section class="demo" id="cara-guna" aria-labelledby="demo-h">
  <div class="demo-stick">
    <div class="demo-snap" aria-hidden="true"><i></i><i></i><i></i><i></i><i></i></div>
    <div class="demo-copy">
      <p class="eyebrow" data-ms="Cara Guna" data-en="How It Works">Cara Guna</p>
      <h2 id="demo-h" data-ms="Resit Dah Di Tangan.<br><em>Biar Resitku Susunkan.</em>" data-en="Receipt in Hand.<br><em>Let Resitku Organise It.</em>">Resit Dah Di Tangan.<br><em>Biar Resitku Susunkan.</em></h2>
      <p class="intro" data-ms="Snap perbelanjaan dan pendapatan. Resitku bantu baca dan susun, anda semak dan sahkan." data-en="Snap your expenses and income. Resitku helps read and organise them; you review and confirm.">Snap perbelanjaan dan pendapatan. Resitku bantu baca dan susun, anda semak dan sahkan.</p>
      <ol class="dsteps">
      <li class="dstep on" data-i="0"><button type="button" class="dbtn"><span class="dnum">01</span><span class="dtt" data-ms="Pilih Jenis Rekod" data-en="Choose the Record Type">Pilih Jenis Rekod</span></button><div class="dbody"><p data-ms="Mula dengan memilih sama ada ia perbelanjaan atau pendapatan, satu resit atau banyak sekali gus." data-en="Start by choosing whether it is an expense or income, a single receipt or many at once.">Mula dengan memilih sama ada ia perbelanjaan atau pendapatan, satu resit atau banyak sekali gus.</p></div></li>
      <li class="dstep" data-i="1"><button type="button" class="dbtn"><span class="dnum">02</span><span class="dtt" data-ms="Snap Resit Anda" data-en="Snap Your Receipt">Snap Resit Anda</span></button><div class="dbody"><p data-ms="Ambil gambar resit sebaik sahaja anda menerimanya. Tak perlu lagi simpan kertas yang mudah lusuh." data-en="Take a photo of your receipt the moment you get it. No more fragile paper to keep.">Ambil gambar resit sebaik sahaja anda menerimanya. Tak perlu lagi simpan kertas yang mudah lusuh.</p></div></li>
      <li class="dstep" data-i="2"><button type="button" class="dbtn"><span class="dnum">03</span><span class="dtt" data-ms="AI Baca, Anda Semak" data-en="AI Reads, You Review">AI Baca, Anda Semak</span></button><div class="dbody"><p data-ms="Biar AI membaca nama kedai, tarikh dan jumlah. Anda hanya perlu semak dan sahkan." data-en="Let AI read the shop name, date and total. You just review and confirm.">Biar AI membaca nama kedai, tarikh dan jumlah. Anda hanya perlu semak dan sahkan.</p></div></li>
      <li class="dstep" data-i="3"><button type="button" class="dbtn"><span class="dnum">04</span><span class="dtt" data-ms="Disusun Mengikut Kategori" data-en="Organised by Category">Disusun Mengikut Kategori</span></button><div class="dbody"><p data-ms="Setiap resit dikategorikan secara automatik mengikut jenis perniagaan anda, dan boleh disemak sebagai Approved, Pending atau Rejected." data-en="Every receipt is categorised automatically based on the nature of your business, and can be reviewed as Approved, Pending or Rejected.">Setiap resit dikategorikan secara automatik mengikut jenis perniagaan anda, dan boleh disemak sebagai Approved, Pending atau Rejected.</p></div></li>
      <li class="dstep" data-i="4"><button type="button" class="dbtn"><span class="dnum">05</span><span class="dtt" data-ms="Terus Jadi Laporan" data-en="Instantly a Report">Terus Jadi Laporan</span></button><div class="dbody"><p data-ms="Jumlah pendapatan dan perbelanjaan dikira untuk anda. Lihat gambaran untung rugi bila-bila masa." data-en="Total income and expenses are calculated for you. See your profit and loss any time.">Jumlah pendapatan dan perbelanjaan dikira untuk anda. Lihat gambaran untung rugi bila-bila masa.</p></div></li>
      </ol>
    </div>
    <div class="dphone"><div class="dscreen">
          <img src="<?php echo esc_url( get_theme_file_uri( 'assets/demo-1-scanner.webp' ) ); ?>" alt="Skrin Scanner: pilih perbelanjaan atau pendapatan, tunggal atau berbilang" data-en-alt="Scanner screen: choose expense or income, single or multiple" width="560" height="1214" loading="lazy" class="on">
          <img src="<?php echo esc_url( get_theme_file_uri( 'assets/demo-2-snap.webp' ) ); ?>" alt="Kamera app Resitku sedang menangkap gambar resit" data-en-alt="The Resitku app camera capturing a receipt" width="560" height="1214" loading="lazy" aria-hidden="true">
          <img src="<?php echo esc_url( get_theme_file_uri( 'assets/demo-3-ai.webp' ) ); ?>" alt="Skrin muat naik resit dengan butang Analyze with AI" data-en-alt="Receipt upload screen with the Analyze with AI button" width="560" height="1214" loading="lazy" aria-hidden="true">
          <img src="<?php echo esc_url( get_theme_file_uri( 'assets/demo-4-tersusun.webp' ) ); ?>" alt="Senarai resit yang telah dimuat naik dengan kategori dan tarikh" data-en-alt="List of uploaded receipts with categories and dates" width="560" height="1214" loading="lazy" aria-hidden="true">
          <img src="<?php echo esc_url( get_theme_file_uri( 'assets/demo-5-laporan.webp' ) ); ?>" alt="Skrin Insights dengan laporan perbelanjaan dan untung rugi" data-en-alt="Insights screen with spending and profit and loss reports" width="560" height="1214" loading="lazy" aria-hidden="true">
          <div class="dscan" aria-hidden="true"><i class="dscan-box"><b></b><b></b><b></b><b></b><em></em></i><span class="dscan-tag"><s></s><span data-ms="OCR Berkuasa AI" data-en="AI-Powered OCR">OCR Berkuasa AI</span></span></div>
    </div>
    <div class="dstats" aria-label="Prestasi OCR berkuasa AI">
      <div class="dstat"><b>99.2%</b><span data-ms="Ketepatan data" data-en="Data accuracy">Ketepatan data</span></div>
      <div class="dstat"><b>0.8s</b><span data-ms="Purata bacaan" data-en="Average read time">Purata bacaan</span></div>
      <div class="dstat"><b>12</b><span data-ms="Bahasa disokong" data-en="Languages supported">Bahasa disokong</span></div>
    </div>
    <div class="dcloud">
      <i class="dcloud-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M7 18a4.5 4.5 0 0 1-.6-8.96A6 6 0 0 1 18 9.5a4 4 0 0 1-.5 8.5z"/></svg></i>
      <b data-ms="7 Tahun" data-en="7 Years">7 Tahun</b>
      <span data-ms="Resit anda disimpan selamat dalam cloud, sedia bila-bila masa untuk semakan cukai." data-en="Your receipts stay safely in the cloud, ready any time for tax reviews.">Resit anda disimpan selamat dalam cloud, sedia bila-bila masa untuk semakan cukai.</span>
      <em aria-hidden="true"><s></s><s></s><s></s><s></s><s></s><s></s><s></s></em>
    </div></div>
    <a class="demo-next" href="#resitku-biz"><span data-ms="Bisnes makin besar? Ada yang lebih lengkap" data-en="Business growing? There's a fuller system">Bisnes makin besar? Ada yang lebih lengkap</span><b>Resitku Biz<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></b></a>
  </div>
  <div class="demo-fx">
    <div class="demo-fill" aria-hidden="true"></div>
    <div class="biz-hero">
      <span class="biz-new"><span class="sp" style="--a:0"></span><span class="sp" style="--a:45"></span><span class="sp" style="--a:90"></span><span class="sp" style="--a:135"></span><span class="sp" style="--a:180"></span><span class="sp" style="--a:225"></span><span class="sp" style="--a:270"></span><span class="sp" style="--a:315"></span><span class="dot" aria-hidden="true"></span><span data-ms="BARU" data-en="NEW">BARU</span></span>
      <p class="biz-mark">Resitku <b>Biz</b></p>
      <p class="biz-hero-t" data-ms="Akaun perniagaan anda, kemas dan sentiasa siap" data-en="Your business accounts, always neat and ready">Akaun perniagaan anda, kemas dan sentiasa siap</p>
    </div>
    <div class="biz-laptop" aria-hidden="true">
      <div class="biz-floating-device">
      <div class="biz-scroll-device">
      <div class="biz-laptop-base"><img class="biz-laptop-frame" src="<?php echo esc_url( get_theme_file_uri( 'assets/biz-laptop-frame.jpg' ) ); ?>" alt="" width="736" height="736" loading="eager" decoding="async"></div>
      <div class="biz-laptop-lid">
        <img class="biz-laptop-frame" src="<?php echo esc_url( get_theme_file_uri( 'assets/biz-laptop-frame.jpg' ) ); ?>" alt="" width="736" height="736" loading="eager" decoding="async">
        <div class="biz-laptop-screen">
          <img src="<?php echo esc_url( get_theme_file_uri( 'assets/biz-dashboard-appvolusi.png' ) ); ?>" alt="" loading="eager" decoding="async">
          <img class="biz-dashboard-positive" src="<?php echo esc_url( get_theme_file_uri( 'assets/biz-dashboard-appvolusi-positive.svg' ) ); ?>" alt="" loading="eager" decoding="async">
          <?php foreach ( array( 'jualan', 'belian', 'bank', 'akaun', 'einvois' ) as $i => $t ) : ?>
          <img class="biz-tour-shot" src="<?php echo esc_url( get_theme_file_uri( 'assets/tour-' . ( $i + 1 ) . '-' . $t . '.webp' ) ); ?>" alt="" width="1586" height="992" loading="lazy" decoding="async">
          <?php endforeach; ?>
        </div>
      </div>
      </div>
    </div>
      </div>
    <div class="biz-pops" aria-hidden="true">
      <div class="biz-pop p1"><i class="pi"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M8 12.500l2.800 2.800L16 9.500"/></svg></i><span><b data-ms="Pelanggan dah bayar" data-en="Customer paid">Pelanggan dah bayar</b><small data-ms="INV-0231 · RM 2,400" data-en="INV-0231 · RM 2,400">INV-0231 · RM 2,400</small></span></div>
      <div class="biz-pop p2"><i class="pi"><svg viewBox="0 0 24 24"><path d="M4 16l6-6 4 4 6-7M15 7h5v5"/></svg></i><span><b data-ms="Untung bulan ni" data-en="This month's profit">Untung bulan ni</b><small data-ms="RM 52,170 · naik 42.2%" data-en="RM 52,170 · up 42.2%">RM 52,170 · naik 42.2%</small></span></div>
      <div class="biz-pop p3"><i class="pi"><svg viewBox="0 0 24 24"><rect x="4" y="5" width="16" height="15" rx="2"/><path d="M8 3v4M16 3v4M4 10h16M9 15l2 2 4-4"/></svg></i><span><b data-ms="Hujung tahun tak panik" data-en="Year-end, no panic">Hujung tahun tak panik</b><small data-ms="14 daripada 19 dah siap" data-en="14 of 19 done">14 daripada 19 dah siap</small></span></div>
    </div>
    <div class="biz-steps">
      <p class="eyebrow" data-ms="Dalam Resitku Biz" data-en="Inside Resitku Biz">Dalam Resitku Biz</p>
      <h2 data-ms="Satu sistem. <em>Semua yang bisnes anda perlukan.</em>" data-en="One system. <em>Everything your business needs.</em>">Satu sistem. <em>Semua yang bisnes anda perlukan.</em></h2>
      <ol class="tsteps">
        <li class="tstep" data-i="0"><button type="button" class="tbtn"><span class="tnum">01</span><span class="ttt" data-ms="Hantar invois, nampak siapa dah bayar" data-en="Send invoices, see who has paid">Hantar invois, nampak siapa dah bayar</span></button><div class="tbody"><div class="tin"><p data-ms="Invois, sebut harga dan resit di satu tempat. Setiap invois ada status, jadi anda tahu siapa perlu diingatkan." data-en="Invoices, quotations and receipts in one place. Every invoice has a status, so you know who needs a reminder.">Invois, sebut harga dan resit di satu tempat. Setiap invois ada status, jadi anda tahu siapa perlu diingatkan.</p></div></div></li>
        <li class="tstep" data-i="1"><button type="button" class="tbtn"><span class="tnum">02</span><span class="ttt" data-ms="Tahu apa yang anda berhutang, dan bila" data-en="Know what you owe, and when">Tahu apa yang anda berhutang, dan bila</span></button><div class="tbody"><div class="tin"><p data-ms="Pesanan belian, bil dan pembayaran pembekal tersusun, dengan umur hutang supaya tiada bayaran tertinggal." data-en="Purchase orders, supplier bills and payments stay organised, with aging so no payment slips through.">Pesanan belian, bil dan pembayaran pembekal tersusun, dengan umur hutang supaya tiada bayaran tertinggal.</p></div></div></li>
        <li class="tstep" data-i="2"><button type="button" class="tbtn"><span class="tnum">03</span><span class="ttt" data-ms="Padankan penyata bank dengan buku" data-en="Match bank statements to your books">Padankan penyata bank dengan buku</span></button><div class="tbody"><div class="tin"><p data-ms="Muat naik penyata, dan semak baris demi baris. Tiada lagi tertanya-tanya ke mana duit pergi." data-en="Upload a statement and check it line by line. No more wondering where the money went.">Muat naik penyata, dan semak baris demi baris. Tiada lagi tertanya-tanya ke mana duit pergi.</p></div></div></li>
        <li class="tstep" data-i="3"><button type="button" class="tbtn"><span class="tnum">04</span><span class="ttt" data-ms="Laporan siap, akauntan pun senang" data-en="Reports ready, easy for your accountant too">Laporan siap, akauntan pun senang</span></button><div class="tbody"><div class="tin"><p data-ms="Untung rugi, kunci kira-kira dan aliran tunai terus dikira. Eksport untuk akauntan bila perlu." data-en="Profit and loss, balance sheet and cash flow, calculated for you. Export for your accountant when needed.">Untung rugi, kunci kira-kira dan aliran tunai terus dikira. Eksport untuk akauntan bila perlu.</p></div></div></li>
        <li class="tstep" data-i="4"><button type="button" class="tbtn"><span class="tnum">05</span><span class="ttt" data-ms="Urus e-Invois tanpa pening" data-en="Handle e-Invoice without the headache">Urus e-Invois tanpa pening</span></button><div class="tbody"><div class="tin"><p data-ms="Jualan yang tak minta e-Invois dikumpul untuk laporan bulanan ke LHDN." data-en="Sales without an e-Invoice request are gathered for the monthly LHDN report.">Jualan yang tak minta e-Invois dikumpul untuk laporan bulanan ke LHDN.</p></div></div></li>
      </ol>
    </div>
    <div class="demo-cap">
      <p class="eyebrow" data-ms="Juga Di Web" data-en="Also on the Web">Juga Di Web</p>
      <p class="demo-cap-t" data-ms="Analisis laporan <em>lebih terperinci</em>" data-en="<em>More detailed</em> report analysis">Analisis laporan <em>lebih terperinci</em></p>
      <?php
      $zoom = array(
        array( 'profit', 'z1', 'Untung bersih sekali pandang', 'Net profit at a glance', 'Jumlah pendapatan, perbelanjaan dan margin dikira terus.', 'Income, expenses and margin calculated for you.' ),
        array( 'pie',    'z2', 'Pendapatan vs belanja', 'Income vs expenses', 'Agihan pendapatan dan perbelanjaan dalam satu carta.', 'Your income and expense split in one chart.' ),
        array( 'trend',  'z3', 'Trend bulanan', 'Monthly trend', 'Nampak bulan mana jualan naik dan kos melonjak.', 'See which months sales rose and costs spiked.' ),
        array( 'pnl',    'z4', 'Penyata Untung Rugi', 'Profit &amp; Loss Statement', 'Setiap sumber hasil tersenarai, siap untuk akauntan.', 'Every revenue line listed, ready for your accountant.' ),
      );
      foreach ( $zoom as $z ) : ?>
      <figure class="zoom <?php echo esc_attr( $z[1] ); ?>">
        <img src="<?php echo esc_url( get_theme_file_uri( 'assets/biz-zoom-' . $z[0] . '.webp' ) ); ?>" alt="" loading="lazy" decoding="async">
        <figcaption><b data-ms="<?php echo esc_attr( $z[2] ); ?>" data-en="<?php echo esc_attr( $z[3] ); ?>"><?php echo $z[2]; ?></b><span data-ms="<?php echo esc_attr( $z[4] ); ?>" data-en="<?php echo esc_attr( $z[5] ); ?>"><?php echo $z[4]; ?></span></figcaption>
      </figure>
      <?php endforeach; ?>
      <a class="demo-cap-cta" href="<?php echo esc_url( get_theme_mod( 'resitku_apps_url', 'https://apps.apple.com/my/app/resitku/id6443491787' ) ); ?>"><span data-ms="Cuba di web" data-en="Try it on the web">Cuba di web</span><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
    </div>
  </div>
</section>


<?php
$partners = array(
  'najib-wahab'       => 'Najib Wahab &amp; Associates',
  'ikm'               => 'ILKM Kuala Lumpur',
  'norman-consulting' => 'Norman Consulting',
  'kktm'              => 'KKTM Rembau',
  'mara'              => 'MARA',
  'dpmm'              => 'Dewan Perniagaan Melayu Malaysia',
  'mysti'             => 'MySTI',
  'meedc'             => 'MEEDC',
  'mystartup'         => 'MyStartup',
  'shell-livewire'    => 'Shell LiveWIRE',
  'rhb-1337'          => 'RHB x 1337 Ventures',
);
?>
<script>
(function () { // kesan "snap": bila Cara Guna masuk skrin, bingkai kamera mengunci fokus, kilat putih, kemudian gambar jelas
  var d = document.querySelector('.demo');
  if (!d || !('IntersectionObserver' in window) || matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  d.classList.add('snap-ready');
  new IntersectionObserver(function (e) { d.classList.toggle('snap', e[0].isIntersecting); }, { rootMargin: '0px 0px -35% 0px' }).observe(d);
})();
</script>
<section class="partners" aria-labelledby="partners-h">
  <h2 id="partners-h" data-ms="Rakan Kolaborasi &amp; <em>Pengiktirafan</em>" data-en="Partners &amp; <em>Recognition</em>">Rakan Kolaborasi &amp; <em>Pengiktirafan</em></h2>
  <div class="marquee">
    <ul class="mtrack">
      <?php for ( $round = 0; $round < 2; $round++ ) : foreach ( $partners as $f => $alt ) : ?>
      <li<?php echo $round ? ' aria-hidden="true"' : ''; ?>><img src="<?php echo esc_url( get_theme_file_uri( 'assets/partners/' . $f . '.webp' ) . '?v=' . filemtime( get_theme_file_path( 'assets/partners/' . $f . '.webp' ) ) ); ?>" alt="<?php echo $round ? '' : esc_attr( html_entity_decode( $alt ) ); ?>" loading="lazy" decoding="async"></li>
      <?php endforeach; endfor; ?>
    </ul>
  </div>
</section>

<section class="offer" id="tawaran" aria-labelledby="offer-h">
  <h2 id="offer-h" data-ms="Apa Yang Kami <em>Tawarkan</em>" data-en="What We <em>Offer</em>">Apa Yang Kami <em>Tawarkan</em></h2>
  <ul class="offer-grid">
    <li class="ocard">
      <div class="oimg"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/sistem-perakaunan-percuma.webp' ) . '?v=' . filemtime( get_theme_file_path( 'assets/sistem-perakaunan-percuma.webp' ) ) ); ?>" width="880" height="880" loading="lazy" decoding="async" alt="Sistem perakaunan percuma: dari rekod bersepah kepada akaun kemas dengan Resitku"><span class="otag" data-ms="Percuma" data-en="Free">Percuma</span></div>
      <div class="obody">
        <h3 data-ms="Sistem Perakaunan &amp; Cukai Percuma" data-en="Free Accounting &amp; Tax System">Sistem Perakaunan &amp; Cukai Percuma</h3>
        <p data-ms="Urus resit, akaun dan persediaan cukai perniagaan anda dengan Resitku Apps dan Resitku Biz." data-en="Manage your receipts, accounts and tax preparation with Resitku Apps and Resitku Biz.">Urus resit, akaun dan persediaan cukai perniagaan anda dengan Resitku Apps dan Resitku Biz.</p>
        <a class="olink" href="#harga" data-ms="Mula Percuma &rarr;" data-en="Start Free &rarr;">Mula Percuma &rarr;</a>
      </div>
    </li>
    <li class="ocard">
      <div class="oimg"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/ejen-cukai-berlesen.webp' ) . '?v=' . filemtime( get_theme_file_path( 'assets/ejen-cukai-berlesen.webp' ) ) ); ?>" width="896" height="896" loading="lazy" decoding="async" alt="Upah ejen cukai LHDN berlesen: rekod kewangan tepat, hantar borang cukai tepat masa, pematuhan cukai tanpa rasa bimbang"></div>
      <div class="obody">
        <h3 data-ms="Upah Ejen Cukai Berlesen" data-en="Hire a Licensed Tax Agent">Upah Ejen Cukai Berlesen</h3>
        <p data-ms="Dihubungkan dengan ejen cukai berlesen rakan kami untuk urusan percukaian perniagaan anda." data-en="Get connected with our partner licensed tax agents for your business tax matters.">Dihubungkan dengan ejen cukai berlesen rakan kami untuk urusan percukaian perniagaan anda.</p>
        <a class="olink" href="#pakej-cukai" aria-haspopup="dialog" data-ms="Ketahui Lanjut &rarr;" data-en="Learn More &rarr;">Ketahui Lanjut &rarr;</a>
      </div>
    </li>
    <li class="ocard">
      <div class="oimg"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/virtual-accountant-bertauliah.webp' ) . '?v=' . filemtime( get_theme_file_path( 'assets/virtual-accountant-bertauliah.webp' ) ) ); ?>" width="896" height="896" loading="lazy" decoding="async" alt="Upah virtual akauntan bertauliah: dapatkan akauntan sendiri dengan bayaran mampu milik"></div>
      <div class="obody">
        <h3 data-ms="Upah Virtual Accountant Bertauliah" data-en="Hire a Certified Virtual Accountant">Upah Virtual Accountant Bertauliah</h3>
        <p data-ms="Sokongan untuk memantau rekod, laporan bulanan dan peringatan akaun serta cukai bagi pihak anda." data-en="Support to keep watch of your records, monthly reports and account and tax reminders on your behalf.">Sokongan untuk memantau rekod, laporan bulanan dan peringatan akaun serta cukai bagi pihak anda.</p>
        <a class="olink" href="#pakej-akauntan" aria-haspopup="dialog" data-ms="Ketahui Lanjut &rarr;" data-en="Learn More &rarr;">Ketahui Lanjut &rarr;</a>
      </div>
    </li>
  </ul>
<?php // Pop-up pakej ejen cukai: dibuka oleh "Ketahui Lanjut" pada kad Upah Ejen Cukai. Harga di sini sentiasa dipaparkan (tidak ikut tetapan sembunyi harga).
$rk_wa = resitku_whatsapp_number();
$rk_pakej = array(
	array(
		'id' => 'b', 'tag' => array( 'Ada bisnes', 'Business owner' ),
		'name' => array( 'Hantar Borang B', 'File Form B' ), 'from' => array( 'Bermula', 'From' ), 'price' => 'RM600',
		'what' => array( 'Borang B ialah borang cukai pendapatan LHDN untuk individu yang menjalankan perniagaan, sama ada milikan tunggal atau perkongsian.', 'Form B is the LHDN income tax return for individuals who run a business, either as a sole proprietor or in a partnership.' ),
		'pts' => array(
			array( 'Untuk peniaga, freelancer dan pemilik bisnes berdaftar', 'For traders, freelancers and registered business owners' ),
			array( 'Pendapatan bisnes dan pendapatan lain dalam satu borang', 'Business income and other income in one form' ),
			array( 'Tarikh akhir: 30 Jun setiap tahun', 'Deadline: 30 June each year' ),
		),
		'wa' => array( 'Hai Resitku, saya berminat dengan pakej Hantar Borang B (bermula RM600).', 'Hi Resitku, I am interested in the File Form B package (from RM600).' ),
	),
	array(
		'id' => 'be', 'tag' => array( 'Tiada bisnes', 'No business' ),
		'name' => array( 'Hantar Borang BE', 'File Form BE' ), 'from' => array( '', '' ), 'price' => 'RM300',
		'what' => array( 'Borang BE ialah borang cukai pendapatan LHDN untuk individu yang tiada pendapatan perniagaan, contohnya pekerja makan gaji.', 'Form BE is the LHDN income tax return for individuals with no business income, such as salaried employees.' ),
		'pts' => array(
			array( 'Untuk pekerja bergaji, termasuk pendapatan sewa atau dividen', 'For salaried employees, including rental or dividend income' ),
			array( 'Kami bantu semak pelepasan cukai yang boleh dituntut', 'We help check the tax reliefs you can claim' ),
			array( 'Tarikh akhir: 30 April setiap tahun', 'Deadline: 30 April each year' ),
		),
		'wa' => array( 'Hai Resitku, saya berminat dengan pakej Hantar Borang BE (RM300).', 'Hi Resitku, I am interested in the File Form BE package (RM300).' ),
	),
);
$rk_ok = '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg>';
?>
  <dialog class="pakej" id="pakej-cukai" aria-labelledby="pakej-h">
    <div class="pakej-in">
      <button type="button" class="pakej-x" aria-label="Tutup" data-en-aria-label="Close"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18"/></svg></button>
      <p class="eyebrow" data-ms="Ejen Cukai Berlesen" data-en="Licensed Tax Agent">Ejen Cukai Berlesen</p>
      <h3 id="pakej-h" data-ms="Pilih pakej <em>hantar borang cukai</em>" data-en="Choose your <em>tax filing</em> package">Pilih pakej <em>hantar borang cukai</em></h3>
      <p class="pakej-intro" data-ms="Ejen cukai berlesen rakan kami sediakan dan hantar borang cukai pendapatan anda kepada LHDN. Pilih ikut jenis pendapatan anda." data-en="Our partner licensed tax agents prepare and file your income tax return with LHDN. Choose based on your type of income.">Ejen cukai berlesen rakan kami sediakan dan hantar borang cukai pendapatan anda kepada LHDN. Pilih ikut jenis pendapatan anda.</p>
      <div class="pakej-grid">
      <?php foreach ( $rk_pakej as $k ) : $u = 'https://wa.me/' . $rk_wa . '?text='; ?>
        <article class="pplan pplan-<?php echo esc_attr( $k['id'] ); ?>">
          <span class="pplan-tag" data-ms="<?php echo esc_attr( $k['tag'][0] ); ?>" data-en="<?php echo esc_attr( $k['tag'][1] ); ?>"><?php echo esc_html( $k['tag'][0] ); ?></span>
          <h4 data-ms="<?php echo esc_attr( $k['name'][0] ); ?>" data-en="<?php echo esc_attr( $k['name'][1] ); ?>"><?php echo esc_html( $k['name'][0] ); ?></h4>
          <p class="pplan-price"><?php if ( $k['from'][0] ) : ?><small data-ms="<?php echo esc_attr( $k['from'][0] ); ?>" data-en="<?php echo esc_attr( $k['from'][1] ); ?>"><?php echo esc_html( $k['from'][0] ); ?></small> <?php endif; ?><b><?php echo esc_html( $k['price'] ); ?></b></p>
          <p class="pplan-what" data-ms="<?php echo esc_attr( $k['what'][0] ); ?>" data-en="<?php echo esc_attr( $k['what'][1] ); ?>"><?php echo esc_html( $k['what'][0] ); ?></p>
          <ul>
          <?php foreach ( $k['pts'] as $pt ) : ?>
            <li><?php echo $rk_ok; ?><span data-ms="<?php echo esc_attr( $pt[0] ); ?>" data-en="<?php echo esc_attr( $pt[1] ); ?>"><?php echo esc_html( $pt[0] ); ?></span></li>
          <?php endforeach; ?>
          </ul>
          <a class="pplan-cta" href="<?php echo esc_url( $u . rawurlencode( $k['wa'][0] ) ); ?>" data-href-ms="<?php echo esc_url( $u . rawurlencode( $k['wa'][0] ) ); ?>" data-href-en="<?php echo esc_url( $u . rawurlencode( $k['wa'][1] ) ); ?>" target="_blank" rel="noopener"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 21l1.65-4.9A9 9 0 1 1 8 19.5z"/><path d="M9 8.5c0 3.5 3 6.5 6.5 6.5l1.2-1.5-2-1-.9.9c-1-.4-2-1.4-2.4-2.4l.9-.9-1-2z"/></svg><span data-ms="Pilih Pakej Ini" data-en="Choose This Package">Pilih Pakej Ini</span></a>
        </article>
      <?php endforeach; ?>
      </div>
      <p class="pakej-note" data-ms="Tak pasti borang mana satu? WhatsApp kami dan kami bantu semak. Harga Borang B bergantung pada saiz dan kerumitan rekod bisnes anda." data-en="Not sure which form? WhatsApp us and we will help you check. Form B pricing depends on the size and complexity of your business records.">Tak pasti borang mana satu? WhatsApp kami dan kami bantu semak. Harga Borang B bergantung pada saiz dan kerumitan rekod bisnes anda.</p>
    </div>
  </dialog>
<?php // Pop-up pakej Virtual Accountant: dibuka oleh "Ketahui Lanjut" pada kad Upah Virtual Accountant. Item berkaitan cukai sengaja tidak dimasukkan.
$rk_va = array(
	array( 'id' => 'starter',  'name' => 'Starter',  'price' => '699',   'limit' => '50K',  'f' => array(
		array( 'Akaun tahunan', 'Annual accounts' ), array( 'Untung rugi + kunci kira‑kira', 'P&L + balance sheet' ), array( 'Resitku (Freemium)', 'Resitku (Freemium)' ),
		array( '1 kali konsultasi', '1 consultation' ), array( 'Review rekod tahunan', 'Annual record review' ), array( 'Sokongan asas', 'Basic support' ) ) ),
	array( 'id' => 'basic',    'name' => 'Basic',    'price' => '999',   'limit' => '100K', 'f' => array(
		array( 'Akaun tahunan', 'Annual accounts' ), array( 'Untung rugi + kunci kira‑kira', 'P&L + balance sheet' ), array( 'Penyesuaian bank', 'Bank reconciliation' ), array( 'Lejar penuh', 'Full ledger' ), array( 'Resitku (Freemium)', 'Resitku (Freemium)' ),
		array( '2 kali konsultasi', '2 consultations' ), array( 'Review rekod tahunan', 'Annual record review' ), array( 'Sokongan asas', 'Basic support' ) ) ),
	array( 'id' => 'standard', 'name' => 'Standard', 'price' => '1,399', 'limit' => '300K', 'f' => array(
		array( 'Akaun tahunan', 'Annual accounts' ), array( 'Untung rugi + kunci kira‑kira', 'P&L + balance sheet' ), array( 'Penyesuaian bank', 'Bank reconciliation' ), array( 'Lejar penuh', 'Full ledger' ), array( 'Resitku (Premium)', 'Resitku (Premium)' ),
		array( '3 kali konsultasi', '3 consultations' ), array( 'Review rekod setiap 6 bulan', 'Record review every 6 months' ), array( 'Sokongan WhatsApp', 'WhatsApp support' ) ) ),
	array( 'id' => 'advance',  'name' => 'Advance',  'price' => '1,899', 'limit' => '500K', 'f' => array(
		array( 'Akaun tahunan', 'Annual accounts' ), array( 'Untung rugi + kunci kira‑kira', 'P&L + balance sheet' ), array( 'Penyesuaian bank', 'Bank reconciliation' ), array( 'Lejar penuh', 'Full ledger' ), array( 'Resitku (Premium)', 'Resitku (Premium)' ),
		array( 'Konsultasi tanpa had', 'Unlimited consultations' ), array( 'Review rekod', 'Record review' ), array( 'Sokongan keutamaan', 'Priority support' ) ) ),
);
?>
  <dialog class="pakej pakej--va" id="pakej-akauntan" aria-labelledby="pakej-va-h">
    <div class="pakej-in">
      <button type="button" class="pakej-x" aria-label="Tutup" data-en-aria-label="Close"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18"/></svg></button>
      <p class="eyebrow" data-ms="Virtual Accountant Bertauliah" data-en="Certified Virtual Accountant">Virtual Accountant Bertauliah</p>
      <h3 id="pakej-va-h" data-ms="Akauntan sendiri, <em>bayaran mampu milik</em>" data-en="Your own accountant, <em>at an affordable fee</em>">Akauntan sendiri, <em>bayaran mampu milik</em></h3>
      <p class="pakej-intro" data-ms="Akauntan bertauliah rakan kami sediakan akaun tahunan dan pantau rekod bisnes anda. Pilih pakej ikut had jualan tahunan bisnes anda." data-en="Our partner certified accountants prepare your annual accounts and keep watch of your business records. Choose a package based on your annual sales.">Akauntan bertauliah rakan kami sediakan akaun tahunan dan pantau rekod bisnes anda. Pilih pakej ikut had jualan tahunan bisnes anda.</p>
      <div class="pakej-grid pakej-grid--4">
      <?php foreach ( $rk_va as $k ) : $u = 'https://wa.me/' . $rk_wa . '?text='; $m = array( 'Hai Resitku, saya berminat dengan pakej Virtual Accountant ' . $k['name'] . ' (RM' . $k['price'] . ').', 'Hi Resitku, I am interested in the Virtual Accountant ' . $k['name'] . ' package (RM' . $k['price'] . ').' ); ?>
        <article class="pplan vplan vplan-<?php echo esc_attr( $k['id'] ); ?>">
          <h4><?php echo esc_html( $k['name'] ); ?></h4>
          <p class="pplan-price"><small>RM</small><b><?php echo esc_html( $k['price'] ); ?></b></p>
          <p class="vplan-limit"><span data-ms="Had jualan tahunan" data-en="Annual sales limit">Had jualan tahunan</span> <b>RM<?php echo esc_html( $k['limit'] ); ?></b></p>
          <ul>
          <?php foreach ( $k['f'] as $pt ) : ?>
            <li><?php echo $rk_ok; ?><span data-ms="<?php echo esc_attr( $pt[0] ); ?>" data-en="<?php echo esc_attr( $pt[1] ); ?>"><?php echo esc_html( $pt[0] ); ?></span></li>
          <?php endforeach; ?>
          </ul>
          <a class="pplan-cta" href="<?php echo esc_url( $u . rawurlencode( $m[0] ) ); ?>" data-href-ms="<?php echo esc_url( $u . rawurlencode( $m[0] ) ); ?>" data-href-en="<?php echo esc_url( $u . rawurlencode( $m[1] ) ); ?>" target="_blank" rel="noopener"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 21l1.65-4.9A9 9 0 1 1 8 19.5z"/><path d="M9 8.5c0 3.5 3 6.5 6.5 6.5l1.2-1.5-2-1-.9.9c-1-.4-2-1.4-2.4-2.4l.9-.9-1-2z"/></svg><span data-ms="Pilih <?php echo esc_attr( $k['name'] ); ?>" data-en="Choose <?php echo esc_attr( $k['name'] ); ?>">Pilih <?php echo esc_html( $k['name'] ); ?></span></a>
        </article>
      <?php endforeach; ?>
      </div>
      <p class="pakej-note" data-ms="Tak pasti pakej mana sesuai? WhatsApp kami dan kami bantu pilih ikut saiz bisnes anda." data-en="Not sure which package fits? WhatsApp us and we will help you choose based on your business size.">Tak pasti pakej mana sesuai? WhatsApp kami dan kami bantu pilih ikut saiz bisnes anda.</p>
    </div>
  </dialog>
</section>

<?php
$check = '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12.500l4.500 4.500L19 7.500"/></svg>';
$p = array( // [BM, EN]
	'inc'  => array( 'Akses Pendapatan', 'Income access' ),
	'exp'  => array( 'Akses Perbelanjaan', 'Expense access' ),
	'pl'   => array( 'Laporan P&L Ringkas (Pendapatan & Perbelanjaan)', 'Summary P&L report (income & expenses)' ),
	'doc'  => array( 'Muat Naik Dokumen Tanpa Had', 'Unlimited document upload' ),
	'stor' => array( 'Storan Tanpa Had', 'Unlimited storage' ),
	'news' => array( 'Berita Terkini', 'Latest news' ),
	'sup'  => array( 'Sokongan Teknikal', 'Technical support' ),
	'plan' => array( 'Perundingan & Perancangan Cukai', 'Tax consultation & planning' ),
	'file' => array( 'Penghantaran Cukai (tahun semasa)', 'Tax filing (current year)' ),
);
$feat_ie = array( 'Ciri (Pendapatan & Perbelanjaan)', 'Features (Income & Expenses)' );
$plans = array(
	array( 'cls' => '', 'cap' => '', 'name' => array( 'Pelan Percuma', 'Free Plan' ), 'for' => array( 'Individu & Perniagaan Kecil', 'Individuals & Small Businesses' ),
		'price' => 0, 'cta' => array( 'Mula Percuma', 'Start Free' ), 'url' => get_theme_mod( 'resitku_apps_url', 'https://apps.apple.com/my/app/resitku/id6443491787' ),
		'feat' => $feat_ie, 'perks' => array( 'inc', 'exp', 'pl', 'news', 'sup' ),
		'note' => array( 'Penggunaan terhad mengikut bilangan resit. Muat naik dokumen dan storan juga terhad.', 'Usage is limited by the number of receipts. Document upload and storage are also limited.' ) ),
	array( 'cls' => ' plan--pop', 'cap' => '', 'stamp' => 'Popular', 'name' => array( 'Pelan Standard', 'Standard Plan' ), 'for' => array( 'Individu & Perniagaan Kecil', 'Individuals & Small Businesses' ),
		'price' => (float) get_theme_mod( 'resitku_std_price', 169 ), 'cta' => array( 'Langgan', 'Subscribe' ), 'url' => get_theme_mod( 'resitku_std_url', home_url( '/hubungi' ) ),
		'feat' => $feat_ie, 'perks' => array( 'inc', 'exp', 'pl', 'doc', 'stor', 'news', 'sup' ) ),
	array( 'cls' => '', 'cap' => '', 'name' => array( 'Pelan Premium', 'Premium Plan' ), 'for' => array( 'Individu, Perniagaan Kecil & Sederhana', 'Individuals, Small & Medium Businesses' ),
		'price' => (float) get_theme_mod( 'resitku_prem_price', 699 ), 'cta' => array( 'Langgan', 'Subscribe' ), 'url' => get_theme_mod( 'resitku_prem_url', home_url( '/hubungi' ) ),
		'feat' => array( 'Ciri (Pendapatan & Perbelanjaan + Penghantaran Cukai)', 'Features (Income & Expenses + Tax Filing)' ), 'perks' => array( 'inc', 'exp', 'pl', 'doc', 'stor', 'news', 'sup', 'plan', 'file' ) ),
	array( 'cls' => '', 'cap' => array( 'RESITKU BIZ · BARU', 'RESITKU BIZ · NEW' ), 'name' => array( 'Resitku Biz', 'Resitku Biz' ), 'for' => array( 'Sistem akaun penuh untuk bisnes yang mahu semuanya di satu tempat.', 'A full accounting system for businesses that want everything in one place.' ),
		'price' => 0, 'cta' => array( 'Dapatkan Resitku Biz', 'Get Resitku Biz' ), 'url' => get_theme_mod( 'resitku_biz_url', home_url( '/hubungi' ) ),
		'feat' => array( 'Ciri Resitku Biz', 'Resitku Biz features' ), 'perks' => array(
			array( 'Hantar invois, nampak siapa dah bayar', 'Send invoices, see who has paid' ),
			array( 'Tahu apa yang anda berhutang, dan bila', 'Know what you owe, and when' ),
			array( 'Padankan penyata bank dengan buku', 'Match bank statements to your books' ),
			array( 'Laporan siap, akauntan pun senang', 'Reports ready, easy for your accountant' ),
			array( 'Urus e-Invois tanpa pening', 'Handle e-Invoice without the headache' ),
		) ),
);
$biz = array_pop( $plans ); // Resitku Biz dipaparkan sebagai jalur lebar di bawah 3 kad
$t = function ( $pair ) { return 'data-ms="' . esc_attr( $pair[0] ) . '" data-en="' . esc_attr( $pair[1] ) . '"'; };
?>
<div class="pt-stack"><?php /* bekas supaya sticky Harga tamat bila Testimoni tamat, tidak melimpah ke bahagian seterusnya */ ?>
<section class="pricing" id="harga" aria-labelledby="pricing-h">
  <p class="eyebrow" data-ms="Harga" data-en="Pricing">Harga</p>
  <h2 id="pricing-h" data-ms="Pilih Pelan yang <em>Sesuai</em>" data-en="Pick the <em>Right</em> Plan">Pilih Pelan yang <em>Sesuai</em></h2>
  <p class="psub" data-ms="Mulakan percuma. Naik taraf bila perniagaan anda berkembang." data-en="Start free. Upgrade as your business grows.">Mulakan percuma. Naik taraf bila perniagaan anda berkembang.</p>
  <div class="pgrid">
    <?php foreach ( $plans as $pl ) : ?>
    <article class="plan<?php echo esc_attr( $pl['cls'] ); ?>">
      <?php if ( ! empty( $pl['stamp'] ) ) : ?><span class="plan-stamp"><?php echo esc_html( $pl['stamp'] ); ?></span><?php endif; ?>
      <div class="plan-in">
        <?php if ( $pl['cap'] ) : ?><p class="plan-cap" <?php echo $t( $pl['cap'] ); ?>><?php echo esc_html( $pl['cap'][0] ); ?></p><?php endif; ?>
        <h3 <?php echo $t( $pl['name'] ); ?>><?php echo esc_html( $pl['name'][0] ); ?></h3>
        <p class="plan-for" <?php echo $t( $pl['for'] ); ?>><?php echo esc_html( $pl['for'][0] ); ?></p>
        <div class="plan-price">
          <?php if ( $pl['price'] > 0 ) : ?>
          <strong><small>RM</small><?php echo esc_html( number_format( (float) $pl['price'], 0 ) ); ?></strong><span data-ms="/ tahun" data-en="/ year">/ tahun</span>
          <?php else : ?>
          <strong data-ms="Percuma" data-en="Free">Percuma</strong>
          <?php endif; ?>
        </div>
        <a class="plan-cta" href="<?php echo esc_url( $pl['url'] ); ?>" <?php echo $t( $pl['cta'] ); ?>><?php echo esc_html( $pl['cta'][0] ); ?></a>
        <p class="plan-feat" <?php echo $t( $pl['feat'] ); ?>><?php echo esc_html( $pl['feat'][0] ); ?></p>
        <ul class="plan-list">
          <?php foreach ( $pl['perks'] as $k ) : $x = is_array( $k ) ? $k : $p[ $k ]; ?>
          <li><?php echo $check; ?><span <?php echo $t( $x ); ?>><?php echo esc_html( $x[0] ); ?></span></li>
          <?php endforeach; ?>
        </ul>
        <?php if ( ! empty( $pl['note'] ) ) : ?><p class="plan-note" <?php echo $t( $pl['note'] ); ?>><?php echo esc_html( $pl['note'][0] ); ?></p><?php endif; ?>
      </div>
    </article>
    <?php endforeach; ?>
  </div>
  <div class="pbiz">
    <div class="pbiz-t">
      <p class="plan-cap" <?php echo $t( $biz['cap'] ); ?>><?php echo esc_html( $biz['cap'][0] ); ?></p>
      <h3 <?php echo $t( $biz['name'] ); ?>><?php echo esc_html( $biz['name'][0] ); ?></h3><span class="pbiz-free" data-ms="Percuma" data-en="Free">Percuma</span>
      <p class="pbiz-for" <?php echo $t( $biz['for'] ); ?>><?php echo esc_html( $biz['for'][0] ); ?></p>
    </div>
    <ul class="pbiz-l">
      <?php foreach ( $biz['perks'] as $x ) : ?>
      <li><?php echo $check; ?><span <?php echo $t( $x ); ?>><?php echo esc_html( $x[0] ); ?></span></li>
      <?php endforeach; ?>
    </ul>
    <a class="plan-cta" href="<?php echo esc_url( $biz['url'] ); ?>" <?php echo $t( $biz['cta'] ); ?>><?php echo esc_html( $biz['cta'][0] ); ?></a>
  </div>
  <p class="pnote" data-ms="Harga dalam MYR. Langganan tahunan. Batal bila-bila masa." data-en="Prices in MYR. Annual subscription. Cancel anytime.">Harga dalam MYR. Langganan tahunan. Batal bila-bila masa.</p>
</section>

<?php $yt = 'sIBPXzNuu1o'; ?>
<section class="testi" id="testimoni" aria-labelledby="testi-h">
  <p class="eyebrow" data-ms="Testimoni" data-en="Testimonial">Testimoni</p>
  <h2 id="testi-h" data-ms="Dengar Sendiri Daripada <em>Peniaga Sebenar</em>" data-en="Hear It From <em>Real Business Owners</em>">Dengar Sendiri Daripada <em>Peniaga Sebenar</em></h2>
  <p class="psub" data-ms="Tengok bagaimana Resitku bantu urus akaun dalam masa 5 minit sahaja." data-en="See how Resitku helps manage accounts in just 5 minutes.">Tengok bagaimana Resitku bantu urus akaun dalam masa 5 minit sahaja.</p>
  <div class="testi-scene">
  <div class="testi-quotes">
    <?php
    $reviews = array(
      array( 'Resitku GAME CHANGER', 'Resitku sangat membantu! Kini tak perlu lagi risau pasal resit hilang, semua dah tersusun dengan baik. Memudahkan hidup terutama masa musim cukai! 👍' ),
      array( 'Resitku = LIFE SAVER!!', 'Apps yang sangat function! Senang nak simpan semua resit, dan sangat efisien untuk buat laporan perbelanjaan. Sangat recommend!' ),
      array( 'Terbaik', 'Apps yang memudahkan urusan. Interface yang user friendly.' ),
      array( 'Sangat membantu', 'Thanks Resitku! Sangat membantu dan memudahkan kerja, tak perlu saya nak note setiap resit lagi dah, upload je dekat resitku!' ),
      array( 'Mudah', 'Resitku ni sangat membantu saya nak settlekan resit-resit tertunggak. Nak declare cukai senang je. Siap boleh tolak sekali cukai tu. Terbaik Resitku! 👍' ),
      array( 'Senang settle cukai', 'Simpan resit semua dlm ni sbb saya sbgai mkn gaji tkde masa nk simpn sendiri resit ni' ),
    );
    foreach ( $reviews as $review ) : ?>
    <figure class="testi-card">
      <span class="testi-stars" role="img" aria-label="5 daripada 5 bintang" data-en-aria-label="5 out of 5 stars">★★★★★</span>
      <h3><?php echo esc_html( $review[0] ); ?></h3>
      <blockquote><?php echo esc_html( $review[1] ); ?></blockquote>
    </figure>
    <?php endforeach; ?>
  </div>
  <div class="tvid">
    <a class="vid" href="https://youtu.be/<?php echo esc_attr( $yt ); ?>" target="_blank" rel="noopener" data-id="<?php echo esc_attr( $yt ); ?>" aria-label="Tonton video testimoni peniaga Resitku" data-en-aria-label="Watch the Resitku business owner testimonial video">
      <img src="https://i.ytimg.com/vi/<?php echo esc_attr( $yt ); ?>/maxresdefault.jpg" onerror="this.onerror=null;this.src='https://i.ytimg.com/vi/<?php echo esc_attr( $yt ); ?>/hqdefault.jpg'" alt="" width="1280" height="720" loading="lazy" decoding="async">
      <span class="vid-play" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M8 5.500v13l11-6.500z"/></svg></span>
    </a>
    <p class="tvid-cap"><b data-ms="Kisah peniaga sebenar" data-en="A real business story">Kisah peniaga sebenar</b><span data-ms="Klik untuk tonton" data-en="Click to watch">Klik untuk tonton</span></p>
  </div>
  </div>
</section>
</div>
<script>
(function () { // Harga melekat (sticky) bila hujungnya sampai tepi bawah skrin; Testimoni menimpanya. top bergantung tinggi bahagian, jadi dikira di sini
  var p = document.querySelector('.pricing'); if (!p) return;
  p.style.position = 'sticky';
  function fit() { p.style.top = Math.min(0, innerHeight - p.offsetHeight) + 'px'; }
  fit(); addEventListener('resize', fit);
  if (window.ResizeObserver) new ResizeObserver(fit).observe(p);
})();
</script>
<script>
(function () { // klik kad video = popup; YouTube dimuat hanya bila dibuka dan dibuang bila ditutup (video berhenti). Tanpa JS/dialog, pautan ke YouTube masih berfungsi
  var a = document.querySelector('.vid');
  if (!a) return;
  a.addEventListener('click', function (e) {
    e.preventDefault();
    var f = document.createElement('iframe'), box = document.createElement('div');
    f.src = 'https://www.youtube-nocookie.com/embed/' + a.dataset.id + '?autoplay=1&rel=0&playsinline=1';
    f.title = 'Video testimoni Resitku'; f.allow = 'autoplay; encrypted-media; picture-in-picture; fullscreen'; f.allowFullscreen = true;
    box.className = 'vid'; box.appendChild(f);
    a.replaceWith(box); // anchor tidak boleh mengandungi iframe, jadi ganti terus kad dengan pemain
    f.focus();
  });
})();
</script>

<?php get_template_part( 'section', 'faq' ); ?>
<?php $cimg = function ( $f ) { return esc_url( get_theme_file_uri( 'assets/community/' . $f . '.webp' ) ); }; ?>
<section class="comm" id="komuniti" aria-labelledby="comm-h">
  <div class="crow">
    <div class="ctext">
      <p class="eyebrow" data-ms="Komuniti" data-en="Community">Komuniti</p>
      <h2 id="comm-h" data-ms="Ikuti Komuniti <em>Resitku</em>" data-en="Join the <em>Resitku</em> Community">Ikuti Komuniti <em>Resitku</em></h2>
      <p data-ms="Kami turun padang bertemu usahawan sebenar. Ikuti kami untuk tip akaun dan cukai, info terkini, dan lihat sendiri bagaimana peniaga lain urus bisnes dengan Resitku." data-en="We go out and meet real entrepreneurs. Follow us for accounting and tax tips, the latest updates, and see how other business owners run their business with Resitku.">Kami turun padang bertemu usahawan sebenar. Ikuti kami untuk tip akaun dan cukai, info terkini, dan lihat sendiri bagaimana peniaga lain urus bisnes dengan Resitku.</p>
      <div class="csoc">
        <a href="https://www.instagram.com/resitkumy" target="_blank" rel="noopener" aria-label="Instagram Resitku"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.500" cy="6.500" r=".6" fill="currentColor"/></svg></a>
        <a href="https://www.facebook.com/resitkuMY" target="_blank" rel="noopener" aria-label="Facebook Resitku"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg></a>
        <a href="https://www.tiktok.com/@resitkumy" target="_blank" rel="noopener" aria-label="TikTok Resitku"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M14 3v11.500a3.500 3.500 0 1 1-3.500-3.500"/><path d="M14 3c.4 2.600 2 4.200 5 4.500"/></svg></a>
        <a href="https://wa.me/60105538836" target="_blank" rel="noopener" aria-label="WhatsApp Resitku"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 21l1.650-4.900A9 9 0 1 1 8 19.500z"/><path d="M9 8.500c0 3.500 3 6.500 6.500 6.500l1.200-1.500-2-1-.9.900c-1-.4-2-1.400-2.400-2.400l.9-.9-1-2z"/></svg></a>
      </div>
    </div>
    <div class="cpics">
      <img src="<?php echo $cimg( 'event-painpoint' ); ?>" alt="Sesi perkongsian Resitku bersama usahawan" data-en-alt="A Resitku sharing session with entrepreneurs" width="1394" height="923" loading="lazy" decoding="async">
      <img src="<?php echo $cimg( 'event-polo' ); ?>" alt="Wakil Resitku bercakap kepada peserta bengkel" data-en-alt="A Resitku representative speaking to workshop participants" width="619" height="923" loading="lazy" decoding="async">
    </div>
  </div>
  <div class="crow crow--rev">
    <div class="cpics">
      <img src="<?php echo $cimg( 'event-selfie' ); ?>" alt="Swafoto bersama komuniti peniaga Resitku" data-en-alt="A selfie with the Resitku business community" width="1146" height="855" loading="lazy" decoding="async">    </div>
    <div class="ctext">
      <h3 data-ms="Belajar Bersama, <em>Berkembang Bersama</em>" data-en="Learn Together, <em>Grow Together</em>">Belajar Bersama, <em>Berkembang Bersama</em></h3>
      <p data-ms="Daripada bengkel hingga sesi santai bersama komuniti peniaga, kami sentiasa dekat dengan usahawan yang kami bantu." data-en="From workshops to casual sessions with business communities, we stay close to the entrepreneurs we help.">Daripada bengkel hingga sesi santai bersama komuniti peniaga, kami sentiasa dekat dengan usahawan yang kami bantu.</p>
    </div>
  </div>
  <div class="ccta">
    <div>
      <h3 data-ms="Dapatkan <em>Konsultasi Percuma</em>" data-en="Get a <em>Free Consultation</em>">Dapatkan <em>Konsultasi Percuma</em></h3>
      <p data-ms="Tak pasti mula dari mana? Berbual dengan pasukan kami tentang akaun, cukai dan rekod bisnes anda." data-en="Not sure where to start? Talk to our team about your business accounts, tax and records.">Tak pasti mula dari mana? Berbual dengan pasukan kami tentang akaun, cukai dan rekod bisnes anda.</p>
    </div>
    <a class="btn btn-yellow" href="<?php echo esc_url( home_url( '/hubungi' ) ); ?>" data-ms="Tempah Konsultasi Percuma &rarr;" data-en="Book a Free Consultation &rarr;">Tempah Konsultasi Percuma &rarr;</a>
  </div>
  <a class="cad" href="https://gerakluu.com" target="_blank" rel="noopener">
    <svg viewBox="0 0 48 48" aria-hidden="true"><rect width="48" height="48" rx="11" fill="#D4FF3F"/><path fill="#11151c" d="M12 37l7-24h7l-7 24zM24 37l7-24h7l-7 24z"/><path fill="#D4FF3F" d="M29 20l3-3 3 3-3 3z"/></svg>
    <span><small data-ms="Dah cuba Gerak Luu? Produk terbaharu kami" data-en="Tried Gerak Luu yet? Our newest product">Dah cuba Gerak Luu? Produk terbaharu kami</small><b>Gerak Luu</b><span data-ms="Navigasi untuk jalan Malaysia" data-en="Navigation for Malaysian roads">Navigasi untuk jalan Malaysia</span></span>
    <i aria-hidden="true">gerakluu.com &rarr;</i>
    <small class="cad-credit" aria-hidden="true">Imej peta &copy; Google</small>
  </a>
</section>

</main>
<?php get_template_part( 'footer', 'site' ); ?>
<script>
(function () { // skrin dan langkah bertukar mengikut scroll; klik langkah untuk lompat
  var sec = document.querySelector('.demo'), steps = sec.querySelectorAll('.dstep'), imgs = sec.querySelectorAll('.dscreen img'), n = steps.length, cur = -1, ticking = false;
  var phone = sec.querySelector('.dphone'), reduced = matchMedia('(prefers-reduced-motion: reduce)'), target = 0, progress = 0, frame = 0, lastTime = 0;
  function animate(time) {
    frame = 0;
    var dt = lastTime ? Math.min(64, time - lastTime) : 16;
    lastTime = time;
    progress += (target - progress) * (1 - Math.exp(-dt / 140));
    pg += (tg - pg) * (1 - Math.exp(-dt / 200));
    fx();
    var sp = Math.min(1, progress / S), wave = Math.sin(sp * n * Math.PI);
    phone.style.setProperty('--phone-x', (wave * 9).toFixed(3) + 'px');
    phone.style.setProperty('--phone-y', (-Math.sin(sp * n * Math.PI * 2) * 5).toFixed(3) + 'px');
    phone.style.setProperty('--phone-rx', (wave * 2).toFixed(3) + 'deg');
    phone.style.setProperty('--phone-ry', (wave * 9).toFixed(3) + 'deg');
    phone.style.setProperty('--phone-rz', (wave * 1.8).toFixed(3) + 'deg');
    if ((Math.abs(target - progress) > .00001 || Math.abs(tg - pg) > .00001) && !reduced.matches) frame = requestAnimationFrame(animate);
    else lastTime = 0;
  }
  function span() { return sec.offsetHeight - 2 * innerHeight; } // 100vh tambahan CSS dikhaskan untuk tirai putih
  var TAIL = .4, tg = 0, pg = 0; // TAIL: bahagian akhir scroll untuk Resitku Biz: kad (0-.2), laptop ke kiri (.2-.32), 5 langkah (.34-1). tg sasaran, pg dilicinkan
  var T0 = .34, tsteps = sec.querySelectorAll('.biz-steps .tstep'), shots = sec.querySelectorAll('.biz-tour-shot'), ti = -1;
  function setTour(i) {
    if (i === ti) return; ti = i;
    tsteps.forEach(function (s, k) { s.classList.toggle('on', k === i); });
    shots.forEach(function (m, k) { m.classList.toggle('on', k === i); });
  }
  tsteps.forEach(function (s, k) { s.querySelector('.tbtn').addEventListener('click', function () {
    scrollTo({ top: sec.getBoundingClientRect().top + scrollY + ((1 - TAIL) + TAIL * (T0 + (k + .5) / tsteps.length * (1 - T0))) * span(), behavior: reduced.matches ? 'instant' : 'smooth' });
  }); });
  var S = .50;// Keep the tutorial readable and give the photographic reveal more scroll frames.
  function ss(x) { x = Math.max(0, Math.min(1, x)); return x * x * x * (x * (x * 6 - 15) + 10); } // smootherstep
  function fx() { // c: teks dan telefon keluar ke kiri, e: laptop masuk dari kanan (lewat sedikit), r: dashboard tersingkap dan angka naik
    var q = Math.max(0, (progress - S) / (1 - S)), c = ss(q / .37), e = ss((q - .05) / .37), r = ss((q - .28) / .17), f = ss((q - .55) / .45); // f: bulatan kuning memenuhi skrin
    sec.style.setProperty('--f', f.toFixed(5));
    // Finish the screen change exactly when the yellow circle covers the viewport.
    var yellowCoverage = Math.hypot(innerWidth / 2, innerHeight / 2 + 60) / (innerWidth / 2 + innerHeight);
    sec.style.setProperty('--dashboard', ss((f - yellowCoverage + .035) / .035).toFixed(5));
    sec.style.setProperty('--c', c.toFixed(5));
    sec.style.setProperty('--e', e.toFixed(5));
    sec.style.setProperty('--r', r.toFixed(5));
    sec.classList.toggle('out', c >= .99999);
    var b = ss((f - .45) / .55); // Resitku Biz terbit bersama bulatan kuning; kapsyen "Juga Di Web" (Resitku biasa) pudar
    sec.style.setProperty('--b', b.toFixed(5));
    sec.style.setProperty('--p', ss(Math.min(1, pg / .2)).toFixed(5)); // kad terapung
    sec.style.setProperty('--m', ss((pg - .2) / .12).toFixed(5)); // laptop ke kiri, hero dan kad pudar
    var s = ss((pg - .26) / .1);
    sec.style.setProperty('--s', s.toFixed(5)); // panel langkah muncul di kanan
    sec.classList.toggle('tour-on', s > .4);
    // Use the same smoothed scroll position for the laptop, screens and steps.
    var tourProgress = Math.max(0, Math.min(1, (pg - T0) / (1 - T0)));
    var phase = tourProgress * tsteps.length * Math.PI;
    var wave = reduced.matches ? 0 : Math.sin(phase);
    sec.style.setProperty('--laptop-x', (wave * 10).toFixed(3) + 'px');
    sec.style.setProperty('--laptop-y', (reduced.matches ? 0 : -Math.sin(phase * 2) * 6).toFixed(3) + 'px');
    sec.style.setProperty('--laptop-rx', (wave * 1.5).toFixed(3) + 'deg');
    sec.style.setProperty('--laptop-ry', (wave * 6).toFixed(3) + 'deg');
    sec.style.setProperty('--laptop-rz', (wave * 1.2).toFixed(3) + 'deg');
    setTour(pg > T0 ? Math.min(tsteps.length - 1, Math.floor(tourProgress * tsteps.length)) : -1);
    sec.classList.toggle('biz-on', b > .7); // picu percikan dan kilauan
  }
  function set(i) {
    if (i === cur) return; cur = i;
    sec.classList.toggle('last', i === n - 1); // langkah akhir: tunjuk jambatan ke Resitku Biz
    steps.forEach(function (s, k) { s.classList.toggle('on', k === i); s.querySelector('.dbtn').setAttribute('aria-expanded', k === i); });
    imgs.forEach(function (m, k) { m.classList.toggle('on', k === i); m.setAttribute('aria-hidden', k !== i); });
  }
  function update() {
    ticking = false;
    var raw = Math.max(0, Math.min(1, -sec.getBoundingClientRect().top / span())), p = Math.min(.9999, raw / (1 - TAIL));
    tg = Math.max(0, (raw - (1 - TAIL)) / TAIL); // ekor scroll selepas kuning penuh: Resitku Biz muncul
    set(Math.floor(Math.min(p / S, .9999) * n));
    target = p;
    if (reduced.matches) { progress = p; pg = tg; fx(); }
    else if (!frame) frame = requestAnimationFrame(animate);
  }
  steps.forEach(function (s, k) { s.querySelector('.dbtn').addEventListener('click', function () {
    scrollTo({ top: sec.getBoundingClientRect().top + scrollY + (k + .5) / n * S * (1 - TAIL) * span(), behavior: reduced.matches ? 'instant' : 'smooth' });
  }); });
  addEventListener('scroll', function () { if (!ticking) { ticking = true; requestAnimationFrame(update); } }, { passive: true });
  addEventListener('resize', update); update();
  function bizTop() { return sec.getBoundingClientRect().top + scrollY + ((1 - TAIL) + TAIL * .03) * span(); } // sebaik sahaja bulatan kuning penuh dan Resitku Biz terbit
  function goBiz() { scrollTo({ top: bizTop(), behavior: reduced.matches ? 'instant' : 'smooth' }); }
  document.querySelectorAll('a[href$="#resitku-biz"]').forEach(function (a) {
    a.addEventListener('click', function (e) { e.preventDefault(); goBiz(); history.replaceState(null, '', '#resitku-biz'); });
  });
  if (location.hash === '#resitku-biz') addEventListener('load', function () { scrollTo({ top: bizTop(), behavior: 'instant' }); }); // datang dari halaman lain
})();
</script>

<script>
(function () { // resit jatuh mengikut scroll; lapisan depan lebih laju daripada belakang
  var hero = document.querySelector('.hero'), imgs = document.querySelectorAll('.rain img:not(.catch-source)');
  if (!imgs.length || matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  // Kertas jatuh: berayun seperti bandul, condong ke arah ayunan, terbalik 3D perlahan, dan bergerak lebih laju bila scroll laju.
  var speed = { 'l-back': 1.5, 'l-mid': 2.1, 'l-front': 2.8 }, items = [], sy = 0, prev = 0, last = 0, running = false;
  function init() {
    var H = hero.offsetHeight;
    items = Array.prototype.map.call(imgs, function (el) {
      var cs = getComputedStyle(el), k = el.className, rnd = Math.random();
      return { el: el, s: speed[k] || 2, y0: -el.offsetHeight - Math.random() * H * 0.5,
               r: parseFloat(cs.getPropertyValue('--r')) || 0, sw: parseFloat(cs.getPropertyValue('--sw')) || 20,
               ph: Math.random() * 6.28, fq: 1 / (150 + rnd * 120), tilt: 9 + Math.random() * 12, // fq: kitaran ayunan setiap ~150-270px scroll
               fl: 18 + Math.random() * 24, fp: Math.random() * 6.28 };
    });
    sy = scrollY; prev = sy; kick();
  }
  function frame(now) {
    var dt = last ? Math.min(64, now - last) : 16; last = now;
    sy += (scrollY - sy) * (1 - Math.exp(-dt / 110)); // inersia: resit mengejar scroll, tidak melekat
    var v = (sy - prev) / dt * 16; prev = sy;
    var boost = 1 + Math.min(Math.abs(v) / 40, .55); // scroll laju = ayunan lebih lebar
    var idle = Math.sin(now / 900);
    items.forEach(function (it) {
      var a = sy * it.fq * 6.283 + it.ph;
      var x = Math.sin(a) * it.sw * boost + idle * 2.5;
      var y = it.y0 + sy * it.s;
      var rz = it.r + Math.cos(a) * it.tilt * boost + idle * .8; // condong ikut arah ayunan
      var rx = Math.sin(sy * it.fq * 3.9 + it.fp) * it.fl;        // terbalik depan-belakang
      var ry = Math.sin(sy * it.fq * 2.7 + it.fp * 1.7) * it.fl * .6;
      it.el.style.transform = 'translate3d(' + x.toFixed(1) + 'px,' + y.toFixed(1) + 'px,0) perspective(900px) rotate(' + rz.toFixed(2) + 'deg) rotateX(' + rx.toFixed(1) + 'deg) rotateY(' + ry.toFixed(1) + 'deg)';
    });
    if (scrollY > hero.offsetHeight + 200 && Math.abs(scrollY - sy) < .5) { running = false; last = 0; return; } // hero keluar skrin: berhenti
    requestAnimationFrame(frame);
  }
  function kick() { if (!running) { running = true; requestAnimationFrame(frame); } }
  addEventListener('scroll', kick, { passive: true });
  addEventListener('resize', init);
  addEventListener('load', init);
})();
(function () { // pop-up pakej (ejen cukai, virtual accountant): pautan a[href="#pakej-..."] buka <dialog> sama id; tutup dengan X, Esc (asli) atau klik di luar
  document.querySelectorAll('a[href^="#pakej-"]').forEach(function (opener) {
    var dlg = document.getElementById(opener.getAttribute('href').slice(1));
    if (!dlg || typeof dlg.showModal !== 'function') return;
    opener.addEventListener('click', function (e) { e.preventDefault(); dlg.showModal(); document.documentElement.classList.add('pakej-open'); });
    dlg.querySelector('.pakej-x').addEventListener('click', function () { dlg.close(); });
    dlg.addEventListener('click', function (e) { if (e.target === dlg) dlg.close(); });
    dlg.addEventListener('close', function () { document.documentElement.classList.remove('pakej-open'); opener.focus(); });
  });
})();
(function () { // masalah aktif ikut scroll
  var list = document.querySelector('.steps');
  if (!list) return;
  var steps = list.querySelectorAll('.pcard'), ticking = false;
  list.classList.add('live');
  function update() {
    ticking = false;
    var mid = innerHeight / 2, best = 0, d = Infinity, all = false;
    if (matchMedia('(min-width:901px)').matches) { // desktop: bahagian dipaku, resit aktif ikut kemajuan scroll dalam section
      var sr = list.closest('.problem').getBoundingClientRect(), raw = -sr.top / Math.max(1, sr.height - innerHeight), pr = Math.max(0, Math.min(.999, raw / .75));
      best = Math.floor(pr * steps.length); // kad bergilir dalam 75% pertama; baki = ruang rehat sebelum gelembung kuning
      all = raw >= .8; // semua masalah ditanda ✓ sebelum resit terbang ke penyelesaian
    } else steps.forEach(function (s, i) { var r = s.getBoundingClientRect(), dd = Math.abs(r.top + r.height / 2 - mid); if (dd < d) { d = dd; best = i; } });
    steps.forEach(function (s, i) { s.classList.toggle('on', i === best); s.classList.toggle('done', all || i < best); });
  }
  addEventListener('scroll', function () { if (!ticking) { ticking = true; requestAnimationFrame(update); } }, { passive: true });
  addEventListener('resize', update); update();
})();
(function () { // lengkung kuning naik menimpa section masalah bila scroll mendekati penyelesaian
  var sec = document.querySelector('.problem'), flood = document.querySelector('.flood');
  if (!sec || !flood || matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  var ticking = false;
  function update() {
    ticking = false;
    var r = sec.getBoundingClientRect(), n = Math.max(0, Math.min(1, (innerHeight - r.bottom - innerHeight * .2) / (innerHeight * .45))); // tunggu 20% skrin dulu, beri ruang pada kad
    flood.style.setProperty('--f', (n * n * (3 - 2 * n)).toFixed(3));
  }
  addEventListener('scroll', function () { if (!ticking) { ticking = true; requestAnimationFrame(update); } }, { passive: true });
  addEventListener('resize', update); update();
})();
(function () { // bahagian penyelesaian: telefon naik, baris tersusun; semua ikut scroll
  var stage = document.querySelector('.solve-stage');
  if (!stage || matchMedia('(prefers-reduced-motion: reduce)').matches) return; // tanpa gerak: kekal keadaan akhir (nilai asal CSS)
  var ticking = false;
  function clamp(n) { return Math.max(0, Math.min(1, n)); }
  function ease(n) { return n * n * (3 - 2 * n); }
  function update() {
    ticking = false;
    var p = clamp((innerHeight * .95 - stage.getBoundingClientRect().top) / (innerHeight * .55));
    stage.style.setProperty('--u', ease(clamp(p / .35)).toFixed(3));
    stage.style.setProperty('--rows', (clamp((p - .65) / .3) * 5).toFixed(2));
  }
  addEventListener('scroll', function () { if (!ticking) { ticking = true; requestAnimationFrame(update); } }, { passive: true });
  addEventListener('resize', update); update();
})();
(function () {
  var nav = document.querySelector('nav');
  function onScroll() { nav.classList.toggle('is-scrolled', window.scrollY > 10); }
  addEventListener('scroll', onScroll, { passive: true }); onScroll();
})();
(function () {
  var btns = document.querySelectorAll('.lang button');
  var titles = { ms: document.title, en: 'Resitku – The App to Manage Business Tax & Accounts' };
  var meta = document.querySelector('meta[name="description"]');
  function setLang(l) {
    document.documentElement.lang = l;
    document.title = titles[l];
    if (meta) meta.content = meta.dataset[l];
    document.querySelectorAll('[data-ms]:not(meta)').forEach(function (el) { el.innerHTML = el.dataset[l]; /* kandungan statik dipercayai */ });
    ['alt', 'aria-label', 'placeholder'].forEach(function (a) { // simpan nilai BM asal sekali, kemudian tukar mengikut bahasa
      document.querySelectorAll('[data-en-' + a + ']').forEach(function (el) {
        if (!el.hasAttribute('data-ms-' + a)) el.setAttribute('data-ms-' + a, el.getAttribute(a));
        el.setAttribute(a, el.getAttribute('data-' + l + '-' + a));
      });
    });
    document.querySelectorAll('[data-href-' + l + ']').forEach(function (el) { el.href = el.getAttribute('data-href-' + l); });
    btns.forEach(function (b) { b.setAttribute('aria-pressed', b.dataset.lang === l); });
    try { localStorage.setItem('resitku-lang', l); } catch (e) {}
  }
  btns.forEach(function (b) { b.addEventListener('click', function () { setLang(b.dataset.lang); }); });
  var saved; try { saved = localStorage.getItem('resitku-lang'); } catch (e) {}
  if (saved === 'en') addEventListener('DOMContentLoaded', function () { setLang('en'); }); // tunggu DOM siap supaya butang bantuan (wp_footer) turut diterjemah
})();
</script>
<?php wp_footer(); ?>
</body>
</html>


