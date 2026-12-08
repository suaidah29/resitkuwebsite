<?php
// Import the local legal pages once when WordPress is available.
add_action( 'init', function () {
	if ( get_option( 'resitku_legal_pages_v1' ) ) { return; }
	$docs = json_decode( file_get_contents( get_theme_file_path( 'legal-import.json' ) ), true );
	if ( ! is_array( $docs ) ) { return; }
	foreach ( $docs as $doc ) {
		if ( get_page_by_path( $doc['slug'] ) ) { continue; }
		$id = wp_insert_post( wp_slash( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => $doc['title'], 'post_name' => $doc['slug'], 'post_content' => $doc['content'] ) ), true );
		if ( is_wp_error( $id ) || ! $id ) { return; }
		update_post_meta( $id, '_wp_page_template', 'page-legal.php' );
		update_post_meta( $id, '_resitku_legal_intro', $doc['intro'] );
	}
	update_option( 'resitku_legal_pages_v1', 1, false );
}, 20 );
add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'resitku-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&family=Pacifico&display=swap', array(), null );
	wp_enqueue_style( 'resitku', get_stylesheet_uri(), array(), filemtime( get_stylesheet_directory() . '/style.css' ) );
	wp_enqueue_script( 'resitku-nav', get_theme_file_uri( 'assets/nav-menu.js' ), array(), filemtime( get_theme_file_path( 'assets/nav-menu.js' ) ), true );
	if ( is_page_template( 'page-legal.php' ) ) {
		wp_enqueue_style( 'resitku-legal', get_theme_file_uri( 'assets/legal.css' ), array( 'resitku' ), filemtime( get_theme_file_path( 'assets/legal.css' ) ) );
	}
	if ( is_front_page() ) {
		wp_enqueue_style( 'resitku-problem', get_theme_file_uri( 'assets/problem-scene.css' ), array( 'resitku' ), filemtime( get_theme_file_path( 'assets/problem-scene.css' ) ) );
		wp_enqueue_script( 'resitku-problem', get_theme_file_uri( 'assets/problem-scene.js' ), array(), filemtime( get_theme_file_path( 'assets/problem-scene.js' ) ), true );	}
} );

// Favicon (ikon tab) untuk laman, wp-admin dan halaman log masuk.
foreach ( array( 'wp_head', 'admin_head', 'login_head' ) as $hook ) {
	add_action( $hook, function () {
		echo '<link rel="icon" type="image/png" href="' . esc_url( get_theme_file_uri( 'assets/logo-icon.png' ) ) . '">' . "\n";
	}, 2 );
}

// Meta SEO halaman utama (tajuk ada dalam front-page.php). Teks BM; versi EN ditukar oleh suis bahasa melalui data-en.
add_action( 'wp_head', function () {
	if ( ! is_front_page() || defined( 'RANK_MATH_VERSION' ) ) { return; }
	$url  = home_url( '/' );
	$img  = get_theme_file_uri( 'assets/logo-nav.png' );
	$ms   = 'Aplikasi urus resit, akaun dan cukai bisnes. Snap & upload, AI baca dan susun, siap untuk laporan dan tuntutan cukai. 40,000+ pengguna.';
	$en   = 'App to manage business receipts, accounts and tax. Snap & upload, AI reads and organises, ready for reports and tax claims. 40,000+ users.';
	$ttl  = 'Resitku – Aplikasi Urus Cukai & Akaun Bisnes';
	$org  = array(
		'@context' => 'https://schema.org',
		'@type'    => 'Organization',
		'name'     => 'Resitku',
		'url'      => $url,
		'logo'     => $img,
		'sameAs'   => array( 'https://www.instagram.com/resitkumy', 'https://www.facebook.com/resitkuMY', 'https://www.tiktok.com/@resitkumy' ),
	);
	echo '<meta name="description" content="' . esc_attr( $ms ) . '" data-ms="' . esc_attr( $ms ) . '" data-en="' . esc_attr( $en ) . '">' . "\n";
	echo '<link rel="canonical" href="' . esc_url( $url ) . '">' . "\n";
	foreach ( array( 'og:type' => 'website', 'og:site_name' => 'Resitku', 'og:title' => $ttl, 'og:description' => $ms, 'og:url' => $url, 'og:image' => $img, 'og:locale' => 'ms_MY' ) as $p => $c ) {
		echo '<meta property="' . esc_attr( $p ) . '" content="' . esc_attr( $c ) . '">' . "\n";
	}
	echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
	echo '<script type="application/ld+json">' . wp_json_encode( $org, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
}, 1 );

// Butang bantuan terapung (maskot resit melambai); klik = buka kad + butang mengecil.
add_action( 'wp_footer', function () {
	$wa = resitku_whatsapp_number();
	?>
<div class="chatfab" id="chatfab">
  <div class="chatfab-card" id="chatfab-card" role="dialog" aria-label="Bantuan" hidden>
    <p class="cf-title"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M21 12a8 8 0 0 1-11.7 7.1L4 20l1-4.6A8 8 0 1 1 21 12z"/></svg><b data-ms="Perlukan Bantuan?" data-en="Need Help?">Perlukan Bantuan?</b></p>
    <p class="cf-text" data-ms="Ada pertanyaan? Kami sedia membantu." data-en="Have a question? We're here to help.">Ada pertanyaan? Kami sedia membantu.</p>
    <button type="button" class="cf-send"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 21l1.65-4.9A9 9 0 1 1 8 19.5z"/><path d="M9 8.5c0 3.5 3 6.5 6.5 6.5l1.2-1.5-2-1-.9.9c-1-.4-2-1.4-2.4-2.4l.9-.9-1-2z"/></svg><span data-ms="Hantar Mesej" data-en="Send Message">Hantar Mesej</span></button>
  </div>
  <form class="chatfab-form" id="chatfab-form" aria-labelledby="cf-ft" hidden novalidate>
    <button type="button" class="cf-x" aria-label="Tutup" data-en-aria-label="Close"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
    <h2 id="cf-ft" data-ms="Hubungi Pasukan Resitku" data-en="Contact the Resitku Team">Hubungi Pasukan Resitku</h2>
    <p class="cf-intro" data-ms="Isi maklumat di bawah dan kami akan terus berhubung melalui WhatsApp." data-en="Fill in the details below and we'll get in touch on WhatsApp.">Isi maklumat di bawah dan kami akan terus berhubung melalui WhatsApp.</p>
    <div class="cf-grid">
      <div><label for="cf-name"><span data-ms="Nama" data-en="Name">Nama</span> <i>*</i></label><input id="cf-name" name="name" type="text" autocomplete="name" required placeholder="Nama penuh anda" data-en-placeholder="Your full name"></div>
      <div><label for="cf-co"><span data-ms="Syarikat" data-en="Company">Syarikat</span></label><input id="cf-co" name="company" type="text" autocomplete="organization" placeholder="Nama syarikat (jika ada)" data-en-placeholder="Company name (if any)"></div>
      <div><label for="cf-tel"><span data-ms="Telefon" data-en="Phone">Telefon</span> <i>*</i></label><input id="cf-tel" name="phone" type="tel" inputmode="tel" autocomplete="tel" required placeholder="Cth. 012-345 6789" data-en-placeholder="E.g. 012-345 6789"></div>
      <div><label for="cf-mail">Email</label><input id="cf-mail" name="email" type="email" autocomplete="email" placeholder="anda@email.com"></div>
    </div>
    <label for="cf-topic" data-ms="Saya berminat mengenai" data-en="I'm interested in">Saya berminat mengenai</label>
    <select id="cf-topic" name="topic"><option>Resitku</option><option>Resitku Biz</option><option>Demo Produk</option><option>Harga</option><option>Kerjasama</option><option>Lain-lain</option></select>
    <div class="cf-lbl"><label for="cf-msg" data-ms="Bagaimana kami boleh membantu?" data-en="How can we help?">Bagaimana kami boleh membantu?</label><span id="cf-count" aria-hidden="true">0/500</span></div>
    <textarea id="cf-msg" name="message" rows="3" maxlength="500" placeholder="Ceritakan sedikit tentang keperluan anda..." data-en-placeholder="Tell us a little about what you need..."></textarea>
    <button type="submit" class="cf-submit"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 21l1.65-4.9A9 9 0 1 1 8 19.5z"/><path d="M9 8.5c0 3.5 3 6.5 6.5 6.5l1.2-1.5-2-1-.9.9c-1-.4-2-1.4-2.4-2.4l.9-.9-1-2z"/></svg><span data-ms="Hantar ke WhatsApp" data-en="Send to WhatsApp">Hantar ke WhatsApp</span></button>
  </form>
  <button type="button" class="chatfab-btn" aria-expanded="false" aria-controls="chatfab-card" aria-label="Bantuan WhatsApp" data-en-aria-label="WhatsApp help">
    <svg class="cf-mascot" viewBox="0 0 64 64" aria-hidden="true">
      <g class="cf-arm"><path d="M46 34l8-10" stroke="#fff" stroke-width="3.5" stroke-linecap="round" fill="none"/><circle cx="54.5" cy="23.5" r="3.4" fill="#fff"/></g>
      <path d="M18 10h28v40l-4.7 4-4.6-4-4.7 4-4.6-4-4.7 4-4.7-4z" fill="#fff"/>
      <rect x="22" y="14" width="14" height="2" rx="1" fill="#E5A800"/><rect x="22" y="18" width="9" height="2" rx="1" fill="#E5A800"/>
      <circle cx="27" cy="30" r="1.9" fill="#1c1c1c"/><circle cx="37" cy="30" r="1.9" fill="#1c1c1c"/>
      <circle cx="24" cy="35" r="2" fill="#ff9aa2" opacity=".7"/><circle cx="40" cy="35" r="2" fill="#ff9aa2" opacity=".7"/>
      <path d="M28.5 35.5q3.500 3.500 7 0" stroke="#1c1c1c" stroke-width="1.6" stroke-linecap="round" fill="none"/>
    </svg>
    <span class="cf-wa"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 21l1.65-4.9A9 9 0 1 1 8 19.5z"/><path d="M9 8.5c0 3.5 3 6.5 6.5 6.5l1.2-1.5-2-1-.9.9c-1-.4-2-1.4-2.4-2.4l.9-.9-1-2z"/></svg></span>
  </button>
</div>
<script>
(function () {
  var box = document.getElementById('chatfab'), btn = box.querySelector('.chatfab-btn'), card = document.getElementById('chatfab-card');
  // hover (desktop) = kad bantuan; klik butang / "Hantar Mesej" = borang, butang mengecil; klik butang kecil / X / Esc = tutup
  var form = document.getElementById('chatfab-form'), hov = matchMedia('(hover: hover)'), count = document.getElementById('cf-count');
  function hint(v) { card.hidden = !v; }
  function openForm(v) {
    form.hidden = !v; hint(false); box.classList.toggle('is-mini', v); btn.setAttribute('aria-expanded', v);
    if (v) form.name.focus();
  }
  box.addEventListener('mouseenter', function () { if (hov.matches && form.hidden) hint(true); });
  box.addEventListener('mouseleave', function () { hint(false); });
  btn.addEventListener('focus', function () { if (form.hidden) hint(true); });
  box.addEventListener('focusout', function (e) { if (!box.contains(e.relatedTarget)) hint(false); });
  btn.addEventListener('click', function () { openForm(form.hidden); });
  card.querySelector('.cf-send').addEventListener('click', function () { openForm(true); });
  form.querySelector('.cf-x').addEventListener('click', function () { openForm(false); btn.focus(); });
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape') { if (!form.hidden) { openForm(false); btn.focus(); } else hint(false); } });
  form.message.addEventListener('input', function () { count.textContent = form.message.value.length + '/500'; });
  form.addEventListener('submit', function (e) {
    e.preventDefault();
    var bad = [form.name, form.phone].filter(function (f) { var no = !f.value.trim(); f.setAttribute('aria-invalid', no); return no; });
    if (bad.length) { bad[0].focus(); return; }
    var v = function (f) { return f.value.trim(); };
    var text = 'Hai Resitku, saya ' + v(form.name) + (v(form.company) ? ' dari ' + v(form.company) : '') + '.\nTelefon: ' + v(form.phone) + (v(form.email) ? '\nEmail: ' + v(form.email) : '') + '\nBerminat: ' + form.topic.value + (v(form.message) ? '\n\n' + v(form.message) : '');
    window.open('https://wa.me/<?php echo esc_js( $wa ); ?>?text=' + encodeURIComponent(text), '_blank', 'noopener');
  });
})();
</script>
	<?php
} );

// /hubungi dihidangkan terus oleh tema (tiada Page WordPress diperlukan).
add_action( 'template_redirect', function () {
	$path = untrailingslashit( (string) wp_parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH ) );
	if ( $path !== untrailingslashit( (string) wp_parse_url( home_url( '/hubungi' ), PHP_URL_PATH ) ) ) {
		return;
	}
	status_header( 200 );
	nocache_headers();
	require get_theme_file_path( 'contact.php' );
	exit;
} );

// Harga boleh ditukar di Appearance > Customize > Harga Resitku (tanpa sentuh kod).
add_action( 'customize_register', function ( $wp_customize ) {
	$wp_customize->add_section( 'resitku_pricing', array( 'title' => 'Harga Resitku', 'priority' => 30 ) );
	$fields = array(
		'std_price'  => array( 'Harga Pelan Standard setahun (RM)', 169, 'number' ),
		'prem_price' => array( 'Harga Pelan Premium setahun (RM)', 699, 'number' ),
		'std_url'    => array( 'Pautan butang Langgan Pelan Standard', home_url( '/hubungi' ), 'url' ),
		'prem_url'   => array( 'Pautan butang Langgan Pelan Premium', home_url( '/hubungi' ), 'url' ),
		'apps_url'   => array( 'Pautan butang Pelan Percuma', 'https://apps.apple.com/my/app/resitku/id6443491787', 'url' ),
		'biz_url'    => array( 'Pautan butang Resitku Biz (percuma)', home_url( '/hubungi' ), 'url' ),
		'login_url'  => array( 'Pautan butang Log Masuk', home_url( '/hubungi' ), 'url' ),
	);
	foreach ( $fields as $id => $f ) {
		$wp_customize->add_setting( 'resitku_' . $id, array( 'default' => $f[1], 'sanitize_callback' => 'url' === $f[2] ? 'esc_url_raw' : 'sanitize_text_field' ) );
		$wp_customize->add_control( 'resitku_' . $id, array( 'section' => 'resitku_pricing', 'label' => $f[0], 'type' => $f[2], 'input_attrs' => 'number' === $f[2] ? array( 'min' => 0, 'step' => 1 ) : array() ) );
	}
} );

// Load shared responsive rules after section-specific styles.
add_action( 'wp_enqueue_scripts', function () {
    wp_enqueue_style( 'resitku-responsive', get_theme_file_uri( 'assets/responsive.css' ), array( 'resitku' ), filemtime( get_theme_file_path( 'assets/responsive.css' ) ) );
}, 30 );

// Let WordPress and Rank Math own the document title and metadata.
add_action( 'after_setup_theme', function () { add_theme_support( 'title-tag' ); } );
function resitku_is_contact_route() {
    return untrailingslashit( (string) wp_parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH ) ) === untrailingslashit( (string) wp_parse_url( home_url( '/hubungi/' ), PHP_URL_PATH ) );
}
add_filter( 'rank_math/frontend/title', function ( $title ) {
    return resitku_is_contact_route() ? 'Hubungi Resitku - Bantuan Aplikasi & Akaun Bisnes' : $title;
} );
add_filter( 'rank_math/frontend/description', function ( $description ) {
    if ( resitku_is_contact_route() ) { return 'Hubungi pasukan Resitku untuk bantuan aplikasi, pengurusan resit dan akaun bisnes. Hantar pertanyaan melalui borang atau WhatsApp.'; }
    if ( is_page_template( 'page-legal.php' ) && ! get_post_meta( get_queried_object_id(), 'rank_math_description', true ) ) {
        return wp_strip_all_tags( get_post_meta( get_queried_object_id(), '_resitku_legal_intro', true ) );
    }
    return $description;
} );
add_filter( 'rank_math/frontend/canonical', function ( $url ) {
    return resitku_is_contact_route() ? home_url( '/hubungi/' ) : $url;
} );
add_filter( 'pre_get_document_title', function ( $title ) {
    if ( ! defined( 'RANK_MATH_VERSION' ) && resitku_is_contact_route() ) { return 'Hubungi Kami - Resitku'; }
    return $title;
}, 20 );

// The contact endpoint is a real theme page, not a missing WordPress post.
add_action( 'wp', function () {
    if ( resitku_is_contact_route() ) { global $wp_query; $wp_query->is_404 = false; }
}, 0 );
add_filter( 'rank_math/frontend/robots', function ( $robots ) {
    if ( resitku_is_contact_route() && get_option( 'blog_public' ) ) { $robots['index'] = 'index'; }
    if ( is_singular() && in_array( get_post_field( 'post_name', get_queried_object_id() ), array( 'hello-world', 'sample-page' ), true ) ) { $robots['index'] = 'noindex'; }
    return $robots;
} );
add_filter( 'rank_math/sitemap/entry', function ( $url, $type, $object ) {
    if ( 'post' === $type && isset( $object->post_name ) && in_array( $object->post_name, array( 'hello-world', 'sample-page' ), true ) ) { return false; }
    return $url;
}, 10, 3 );
add_filter( 'rank_math/sitemap/page_content', function ( $xml ) {
    return $xml . '<url><loc>' . esc_url( home_url( '/hubungi/' ) ) . '</loc></url>';
} );
add_filter( 'rank_math/opengraph/facebook/locale', function ( $locale ) { return 'ms_MY'; } );

require_once get_theme_file_path( 'seo.php' );
require_once get_theme_file_path( 'site-editor.php' );
