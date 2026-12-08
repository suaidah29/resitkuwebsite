<?php
/** General pages must not reuse the homepage (including missing URLs). */
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head><meta charset="<?php bloginfo( 'charset' ); ?>"><meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1"><?php wp_head(); ?></head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<nav class="is-scrolled" aria-label="Utama">
<a class="logo" href="<?php echo esc_url( home_url( '/' ) ); ?>"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/logo-nav.png' ) ); ?>" alt="Resitku" width="1600" height="974"></a>
<div class="links"><a href="<?php echo esc_url( home_url( '/#ciri' ) ); ?>">Ciri</a><a href="<?php echo esc_url( home_url( '/#harga' ) ); ?>">Harga</a><a href="<?php echo esc_url( home_url( '/hubungi/' ) ); ?>">Hubungi Kami</a></div>
<a class="btn btn-yellow" href="<?php echo esc_url( home_url( '/' ) ); ?>">Laman Utama</a>
</nav>
<main class="content-page">
<?php if ( is_404() ) : ?>
<p class="eyebrow">404</p><h1>Halaman tidak ditemui</h1>
<p>Alamat ini mungkin telah berubah. Kembali ke laman utama untuk mengenali Resitku atau hubungi kami untuk bantuan.</p>
<a class="btn btn-yellow" href="<?php echo esc_url( home_url( '/' ) ); ?>">Kembali ke laman utama</a>
<?php elseif ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
<article><h1><?php the_title(); ?></h1>
<?php if ( is_page( 'virtual-accountant' ) ) : ?>
<p>Dapatkan sokongan untuk mengurus rekod dan laporan bulanan perniagaan anda bersama pasukan Resitku.</p>
<h2>Bantuan mengurus rekod akaun bisnes</h2>
<p>Susun dokumen perbelanjaan dan pendapatan supaya rekod lebih mudah disemak. Sokongan virtual accountant membantu anda memantau rekod, laporan bulanan dan peringatan akaun serta cukai.</p>
<h2>Mulakan dengan keperluan perniagaan anda</h2>
<p>Beritahu kami jenis perniagaan, keadaan rekod semasa dan bantuan yang diperlukan. Pasukan kami akan menerangkan skop perkhidmatan dan langkah seterusnya.</p>
<a class="btn btn-yellow" href="<?php echo esc_url( home_url( '/hubungi/?mesej=Hai%20Resitku%2C%20saya%20berminat%20dengan%20perkhidmatan%20virtual%20accountant.' ) ); ?>">Tanya tentang Virtual Accountant</a>
<p class="content-related"><a href="<?php echo esc_url( home_url( '/#cara-guna' ) ); ?>">Lihat cara Resitku menyusun resit</a> &middot; <a href="<?php echo esc_url( home_url( '/#harga' ) ); ?>">Semak pelan aplikasi</a></p>
<?php else : the_content(); endif; ?>
</article>
<?php endwhile; else : ?>
<h1>Tiada kandungan dijumpai</h1><p><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Kembali ke laman utama Resitku</a></p>
<?php endif; ?>
</main>
<?php get_template_part( 'footer', 'site' ); ?>
