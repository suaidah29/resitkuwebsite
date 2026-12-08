<?php
/* Template Name: Resitku — Dasar & Terma */
the_post();
$legal_title = get_the_title();
$legal_toc = array();
$legal_content = preg_replace_callback( '/<h2[^>]*>(.*?)<\/h2>/s', function ( $match ) use ( &$legal_toc ) {
    $number = count( $legal_toc ) + 1;
    $id = 'bahagian-' . $number;
    $legal_toc[] = array( $id, wp_strip_all_tags( $match[1] ) );
    return '<h2 id="' . $id . '"><span>' . sprintf( '%02d', $number ) . '</span>' . $match[1] . '</h2>';
}, apply_filters( 'the_content', get_the_content() ) );
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head><meta charset="<?php bloginfo( 'charset' ); ?>"><meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1"><?php wp_head(); ?></head>
<body <?php body_class( 'legal-page' ); ?>>
<?php wp_body_open(); ?>
<nav class="is-scrolled legal-nav" aria-label="Utama">
  <a class="logo" href="<?php echo esc_url( home_url( '/' ) ); ?>"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/logo-nav.png' ) ); ?>" width="1600" height="974" alt="Resitku"></a>
  <div class="links"><a href="<?php echo esc_url( home_url( '/#ciri' ) ); ?>">Ciri</a><a href="<?php echo esc_url( home_url( '/#cara-guna' ) ); ?>">Cara Guna</a><a href="<?php echo esc_url( home_url( '/#resitku-biz' ) ); ?>">Resitku Biz</a><a href="<?php echo esc_url( home_url( '/#harga' ) ); ?>">Harga</a><a href="<?php echo esc_url( home_url( '/#faq' ) ); ?>">Soalan Lazim</a></div>
  <a class="btn btn-yellow" href="<?php echo esc_url( home_url( '/' ) ); ?>">Laman Utama <span aria-hidden="true">↗</span></a>
</nav>
<main class="legal-main" id="legal-top">
  <header class="legal-heading"><p class="legal-label">RESITKU · DASAR &amp; TERMA</p><h1><?php echo esc_html( $legal_title ); ?></h1><p class="legal-intro"><?php echo esc_html( get_post_meta( get_the_ID(), '_resitku_legal_intro', true ) ); ?></p><div class="legal-dates"><p>Tarikh berkuat kuasa: <strong>21 Julai 2026</strong></p><p>Terakhir dikemas kini: <strong>21 Julai 2026</strong></p></div></header>
  <div class="legal-layout">
    <aside class="legal-aside"><details open><summary>Kandungan</summary><ol><?php foreach ( $legal_toc as $entry ) : ?><li><a href="#<?php echo esc_attr( $entry[0] ); ?>"><?php echo esc_html( $entry[1] ); ?></a></li><?php endforeach; ?></ol></details></aside>
    <div class="legal-reading"><div class="legal-search"><label for="legal-search">Cari dalam <?php echo esc_html( $legal_title ); ?></label><input type="search" id="legal-search" placeholder="Taip kata kunci…" autocomplete="off"><p id="legal-search-status" role="status" aria-live="polite"></p></div><article class="legal-document"><?php echo $legal_content; // WordPress content, with generated heading IDs. ?></article><div class="legal-related"><a href="<?php echo esc_url( home_url( '/dasar-privasi/' ) ); ?>">Dasar Privasi</a><a href="<?php echo esc_url( home_url( '/terma-penggunaan/' ) ); ?>">Terma Perkhidmatan</a><a href="<?php echo esc_url( home_url( '/hubungi/' ) ); ?>">Hubungi Kami</a><a href="#legal-top">Kembali ke atas ↑</a></div></div>
  </div>
</main>
<?php get_template_part( 'footer', 'site' ); ?>
<script>
(() => {
  const article = document.querySelector('.legal-document');
  const input = document.getElementById('legal-search');
  const status = document.getElementById('legal-search-status');
  const groups = []; let group;
  [...article.children].forEach(node => {
    if (node.tagName === 'H2') { group = document.createElement('section'); group.className = 'legal-section'; article.insertBefore(group, node); groups.push(group); }
    if (group) group.appendChild(node);
  });
  input.addEventListener('input', () => {
    const query = input.value.trim().toLocaleLowerCase('ms'); let count = 0;
    groups.forEach(section => { section.hidden = query !== '' && !section.textContent.toLocaleLowerCase('ms').includes(query); if (!section.hidden) count++; });
    status.textContent = query ? (count ? count + ' bahagian dijumpai.' : 'Tiada padanan. Cuba kata kunci lain.') : '';
  });
  document.querySelectorAll('.legal-aside a').forEach(link => link.addEventListener('click', () => { input.value = ''; input.dispatchEvent(new Event('input')); }));
})();
</script>
<?php wp_footer(); ?></body></html>
