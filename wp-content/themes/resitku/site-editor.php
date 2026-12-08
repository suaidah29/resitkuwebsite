<?php
/** Visual content controls for the existing Resitku design. */
defined( 'ABSPATH' ) || exit;

function resitku_pricing_visible() {
    return (bool) get_option( 'resitku_show_pricing', false );
}

function resitku_whatsapp_number() {
    return preg_replace( '/\D/', '', get_option( 'resitku_whatsapp', '60105538836' ) );
}

function resitku_editor_attributes() {
    return array( 'data-en', 'href', 'src', 'alt', 'placeholder', 'aria-label', 'data-en-placeholder', 'data-en-aria-label', 'data-en-alt', 'data-ph-ms', 'data-ph-en', 'data-href-ms', 'data-href-en', 'data-id', 'data-frames', 'data-held' );
}

function resitku_editor_scope() {
    if ( is_front_page() ) { return 'home'; }
    if ( resitku_is_contact_route() ) { return 'contact'; }
    return 'page-' . get_queried_object_id();
}

function resitku_editor_allowed_html() {
    return array( 'span' => array( 'class' => true ), 'em' => array(), 'strong' => array(), 'b' => array(), 'i' => array(), 'br' => array(), 'small' => array(), 'u' => array(), 's' => array(), 'sup' => array(), 'sub' => array() );
}

function resitku_editor_fragment( $doc, $node, $html ) {
    $part = new DOMDocument( '1.0', 'UTF-8' );
    $part->loadHTML( '<?xml encoding="UTF-8"><div>' . wp_kses( $html, resitku_editor_allowed_html() ) . '</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD | LIBXML_NONET );
    while ( $node->firstChild ) { $node->removeChild( $node->firstChild ); }
    foreach ( iterator_to_array( $part->getElementsByTagName( 'div' )->item( 0 )->childNodes ) as $child ) {
        $node->appendChild( $doc->importNode( $child, true ) );
    }
}

function resitku_render_editable_site( $html ) {
    if ( stripos( $html, '<body' ) === false || ! class_exists( 'DOMDocument' ) ) { return $html; }
    $editing = isset( $_GET['resitku_edit'] ) && current_user_can( 'edit_theme_options' );
    // libxml's HTML parser can rewrite JavaScript containing HTML strings.
    // Keep script/style blocks byte-for-byte intact while editing the document.
    $raw_blocks = array();
    $html = preg_replace_callback( '~<(script|style)\b[^>]*>.*?</\1\s*>~is', function ( $match ) use ( &$raw_blocks ) {
        $token = '<!--resitku-raw-' . count( $raw_blocks ) . '-' . hash( 'sha256', $match[0] ) . '-->';
        $raw_blocks[ $token ] = $match[0];
        return $token;
    }, $html );
    $previous = libxml_use_internal_errors( true );
    $doc = new DOMDocument( '1.0', 'UTF-8' );
    $doc->loadHTML( '<?xml encoding="UTF-8">' . $html, LIBXML_NONET );
    $xp = new DOMXPath( $doc );
    $changes = get_option( 'resitku_content_' . resitku_editor_scope(), array() );
    $nodes = array();
    foreach ( $xp->query( '//body//*[not(ancestor-or-self::script or ancestor-or-self::style or ancestor::svg or ancestor::*[@data-ms] or ancestor-or-self::noscript or ancestor-or-self::*[@id="wpadminbar"])]' ) as $node ) {
        // Compute all keys before changing any text or tree structure.
        $nodes[] = array( $node, substr( hash( 'sha256', $node->getNodePath() ), 0, 24 ) );
    }
    foreach ( $nodes as list( $node, $key ) ) {
        if ( $editing ) { $node->setAttribute( 'data-rk-key', $key ); }
        if ( empty( $changes[ $key ] ) ) { continue; }
        $change = $changes[ $key ];
        foreach ( $change as $name => $value ) {
            if ( 'html' === $name ) {
                resitku_editor_fragment( $doc, $node, $value );
                if ( $node->hasAttribute( 'data-ms' ) ) { $node->setAttribute( 'data-ms', $value ); }
            } elseif ( 'hidden' === $name ) {
                continue; // Apply last so custom styles cannot reveal a hidden element.
            } elseif ( 'css' === $name ) {
                $node->setAttribute( 'style', $node->getAttribute( 'style' ) . ';' . safecss_filter_attr( $value ) );
            } elseif ( in_array( $name, resitku_editor_attributes(), true ) ) {
                $node->setAttribute( $name, $value );
                if ( 'placeholder' === $name && $node->hasAttribute( 'data-ph-ms' ) ) { $node->setAttribute( 'data-ph-ms', $value ); }
                if ( 'href' === $name && $node->hasAttribute( 'data-href-ms' ) ) { $node->setAttribute( 'data-href-ms', $value ); }
                if ( 'src' === $name ) { $node->removeAttribute( 'srcset' ); $node->removeAttribute( 'sizes' ); }
            }
        }
        if ( ! empty( $change['hidden'] ) ) { $node->setAttribute( 'style', $node->getAttribute( 'style' ) . ';display:none!important' ); }
    }
    if ( ! resitku_pricing_visible() ) {
        // Remove pricing from the response, including navigation on other pages.
        if ( ! $editing ) {
            foreach ( iterator_to_array( $xp->query( '//*[@id="harga"]' ) ) as $node ) { $node->parentNode->removeChild( $node ); }
        }
        foreach ( iterator_to_array( $xp->query( '//a[contains(@href,"#harga")]' ) ) as $node ) {
            if ( $xp->query( 'ancestor::nav | ancestor::footer', $node )->length && ! preg_match( '/\bbtn\b/', $node->getAttribute( 'class' ) ) ) {
                if ( ! $editing ) { $node->parentNode->removeChild( $node ); }
            } else {
                $node->setAttribute( 'href', home_url( '/hubungi/' ) );
            }
        }
    }
    foreach ( iterator_to_array( $doc->childNodes ) as $node ) {
        if ( XML_PI_NODE === $node->nodeType ) { $doc->removeChild( $node ); }
    }
    $result = strtr( $doc->saveHTML(), $raw_blocks );
    libxml_clear_errors();
    libxml_use_internal_errors( $previous );
    return $result;
}

add_action( 'template_redirect', function () {
    if ( is_feed() || is_embed() || is_trackback() ) { return; }
    if ( isset( $_GET['resitku_edit'] ) && current_user_can( 'edit_theme_options' ) ) { nocache_headers(); }
    ob_start( 'resitku_render_editable_site' );
}, -20 );

add_action( 'admin_menu', function () {
    add_menu_page( 'Editor Resitku', 'Editor Resitku', 'edit_theme_options', 'resitku-editor', 'resitku_editor_admin', 'dashicons-edit-page', 25 );
} );

add_action( 'admin_enqueue_scripts', function ( $hook ) {
    if ( 'toplevel_page_resitku-editor' !== $hook ) { return; }
    wp_enqueue_media();
    wp_enqueue_style( 'resitku-editor', get_theme_file_uri( 'assets/site-editor.css' ), array(), filemtime( get_theme_file_path( 'assets/site-editor.css' ) ) );
    wp_enqueue_script( 'resitku-editor', get_theme_file_uri( 'assets/site-editor.js' ), array( 'media-editor' ), filemtime( get_theme_file_path( 'assets/site-editor.js' ) ), true );
    wp_localize_script( 'resitku-editor', 'resitkuEditor', array( 'nonce' => wp_create_nonce( 'resitku_editor' ), 'ajax' => admin_url( 'admin-ajax.php' ) ) );
} );

function resitku_editor_admin() {
    if ( ! current_user_can( 'edit_theme_options' ) ) { return; }
    ?>
    <div class="wrap rk-editor">
      <h1>Editor Resitku</h1>
      <p>Pilih halaman, kemudian klik teks, gambar atau elemen dalam pratonton. Pilih bekas induk untuk menukar latar dan jarak sesuatu bahagian. Perubahan disimpan apabila anda klik <b>Simpan elemen</b>.</p>
      <div class="rk-toolbar">
        <label>Halaman <select id="rk-page">
          <option value="<?php echo esc_url( home_url( '/?resitku_edit=1' ) ); ?>" data-scope="home">Laman utama</option>
          <option value="<?php echo esc_url( add_query_arg( 'resitku_edit', '1', home_url( '/hubungi/' ) ) ); ?>" data-scope="contact">Hubungi</option>
          <?php foreach ( get_pages() as $page ) : ?>
          <option value="<?php echo esc_url( add_query_arg( 'resitku_edit', '1', get_permalink( $page ) ) ); ?>" data-scope="page-<?php echo (int) $page->ID; ?>"><?php echo esc_html( $page->post_title ); ?></option>
          <?php endforeach; ?>
        </select></label>
        <label><input type="checkbox" id="rk-pricing" <?php checked( resitku_pricing_visible() ); ?>> Paparkan harga di laman dan menu</label>
        <button class="button" id="rk-save-pricing">Simpan paparan harga</button>
        <label>WhatsApp borang <input id="rk-whatsapp" type="tel" value="<?php echo esc_attr( resitku_whatsapp_number() ); ?>" placeholder="60123456789"></label>
        <button class="button" id="rk-save-whatsapp">Simpan WhatsApp</button>
        <label>Pratonton <select id="rk-width"><option value="100%">Desktop</option><option value="390px">Telefon</option></select></label>
      </div>
      <p>Bahagian harga tetap kelihatan dalam editor supaya boleh disunting walaupun disembunyikan daripada pengunjung.</p>
      <p id="rk-status" role="status" aria-live="polite"></p>
      <div class="rk-workspace">
        <aside id="rk-controls">
          <p id="rk-selection">Klik elemen dalam pratonton untuk mula.</p>
          <button type="button" class="button" id="rk-parent" disabled>Pilih bekas induk</button>
          <label>Cari elemen <input id="rk-search" type="search" placeholder="Tajuk, teks atau nama gambar"></label>
          <select id="rk-elements" aria-label="Semua elemen" size="6"></select>
          <form id="rk-form" hidden>
            <label id="rk-html-label">Teks BM <textarea name="html" rows="5"></textarea><small>Format ringkas seperti &lt;em&gt;, &lt;strong&gt; dan &lt;br&gt; dibenarkan.</small></label>
            <label id="rk-en-label">Teks EN <textarea name="data-en" rows="4"></textarea></label>
            <label>Pautan <input name="href" type="text"></label>
            <label>URL gambar / video <input name="src" type="text"><button type="button" class="button" id="rk-media">Pilih dari Media Library</button></label>
            <label>Teks alternatif gambar <input name="alt" type="text"></label>
            <label>Teks alternatif EN <input name="data-en-alt" type="text"></label>
            <label>Placeholder <input name="placeholder" type="text"></label>
            <label>Placeholder EN <input name="data-en-placeholder" type="text"></label>
            <label>Label aksesibiliti <input name="aria-label" type="text"></label>
            <label>Label aksesibiliti EN <input name="data-en-aria-label" type="text"></label>
            <label>Placeholder BM (borang) <input name="data-ph-ms" type="text"></label>
            <label>Placeholder EN (borang) <input name="data-ph-en" type="text"></label>
            <label>Pautan BM <input name="data-href-ms" type="text"></label>
            <label>Pautan EN <input name="data-href-en" type="text"></label>
            <label>ID video YouTube <input name="data-id" type="text"></label>
            <label>Gambar animasi pertama <input name="data-frames" type="text"></label>
            <label>Gambar animasi kedua <input name="data-held" type="text"></label>
            <label>Warna teks <input name="color" placeholder="#1c1c1c"></label>
            <label>Warna latar <input name="background-color" placeholder="#ffffff"></label>
            <label>Saiz teks <input name="font-size" placeholder="24px / 1.5rem"></label>
            <label>Jenis fon <input name="font-family" placeholder="Inter, sans-serif"></label>
            <label>Ketebalan teks <input name="font-weight" placeholder="400 / 700"></label>
            <label>Jarak dalam <input name="padding" placeholder="24px"></label>
            <label>Jarak luar <input name="margin" placeholder="0 auto"></label>
            <label>Lebar maksimum <input name="max-width" placeholder="640px / 100%"></label>
            <label>Lebar <input name="width" placeholder="100% / 240px"></label>
            <label>Tinggi <input name="height" placeholder="auto / 240px"></label>
            <label>Lengkung bucu <input name="border-radius" placeholder="16px"></label>
            <label>Gambar latar <input name="background-image" placeholder="https://..."><button type="button" class="button" id="rk-background">Pilih gambar latar</button></label>
            <label>Penjajaran <select name="text-align"><option value="">Asal</option><option>left</option><option>center</option><option>right</option></select></label>
            <label><input name="hidden" type="checkbox"> Sembunyikan elemen</label>
            <button class="button button-primary" type="submit">Simpan elemen</button>
            <button class="button" id="rk-reset" type="button">Pulihkan elemen asal</button>
          </form>
        </aside>
        <div class="rk-preview"><iframe id="rk-frame" title="Pratonton boleh sunting Resitku" src="<?php echo esc_url( home_url( '/?resitku_edit=1' ) ); ?>"></iframe></div>
      </div>
    </div>
    <?php
}

add_action( 'wp_ajax_resitku_editor', function () {
    check_ajax_referer( 'resitku_editor', 'nonce' );
    if ( ! current_user_can( 'edit_theme_options' ) ) { wp_send_json_error( 'Tiada kebenaran.', 403 ); }
    $mode = sanitize_key( $_POST['mode'] ?? '' );
    if ( 'whatsapp' === $mode ) {
        $number = preg_replace( '/\D/', '', wp_unslash( $_POST['number'] ?? '' ) );
        if ( ! preg_match( '/^[1-9][0-9]{7,14}$/', $number ) ) { wp_send_json_error( 'Masukkan nombor dengan kod negara, contohnya 60123456789.', 400 ); }
        update_option( 'resitku_whatsapp', $number, false );
        wp_send_json_success();
    }
    if ( 'pricing' === $mode ) {
        update_option( 'resitku_show_pricing', '1' === ( $_POST['visible'] ?? '' ), false );
        wp_send_json_success();
    }
    $scope = sanitize_key( $_POST['scope'] ?? '' );
    if ( ! preg_match( '/^(home|contact|page-[0-9]+)$/', $scope ) ) { wp_send_json_error( 'Halaman tidak sah.', 400 ); }
    $option = 'resitku_content_' . $scope;
    $all = get_option( $option, array() );
    if ( 'read' === $mode ) { wp_send_json_success( $all ); }
    $key = sanitize_key( $_POST['key'] ?? '' );
    if ( ! preg_match( '/^[a-f0-9]{24}$/', $key ) ) { wp_send_json_error( 'Elemen tidak sah.', 400 ); }
    if ( 'reset' === $mode ) { unset( $all[ $key ] ); }
    elseif ( 'save' === $mode ) {
        $input = json_decode( wp_unslash( $_POST['changes'] ?? '{}' ), true );
        if ( ! is_array( $input ) ) { wp_send_json_error( 'Data tidak sah.', 400 ); }
        $clean = array();
        foreach ( $input as $name => $value ) {
            if ( ! is_scalar( $value ) ) { continue; }
            if ( in_array( $name, array( 'html', 'data-en' ), true ) ) { $clean[ $name ] = wp_kses( $value, resitku_editor_allowed_html() ); }
            elseif ( in_array( $name, array( 'href', 'src', 'data-href-ms', 'data-href-en', 'data-frames', 'data-held' ), true ) ) { $clean[ $name ] = esc_url_raw( $value ); }
            elseif ( in_array( $name, resitku_editor_attributes(), true ) ) { $clean[ $name ] = sanitize_text_field( $value ); }
            elseif ( 'css' === $name ) { $clean[ $name ] = safecss_filter_attr( $value ); }
            elseif ( 'hidden' === $name ) { $clean[ $name ] = (bool) $value; }
        }
        $all[ $key ] = $clean;
    } else { wp_send_json_error( 'Tindakan tidak sah.', 400 ); }
    update_option( $option, $all, false );
    wp_send_json_success();
} );
