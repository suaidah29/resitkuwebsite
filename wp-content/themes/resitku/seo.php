<?php
/** Search metadata for the theme's Malay content; individual Rank Math edits take priority. */
add_filter( 'language_attributes', function ( $attributes ) {
    return is_admin() ? $attributes : preg_replace( '/lang="[^"]*"/', 'lang="ms-MY"', $attributes );
} );
add_filter( 'rank_math/frontend/title', function ( $title ) {
    if ( is_page( 'virtual-accountant' ) && ! get_post_meta( get_queried_object_id(), 'rank_math_title', true ) ) {
        return 'Virtual Accountant untuk Bisnes - Resitku';
    }
    return $title;
}, 20 );
add_filter( 'rank_math/frontend/description', function ( $description ) {
    if ( is_page( 'virtual-accountant' ) && ! get_post_meta( get_queried_object_id(), 'rank_math_description', true ) ) {
        return 'Dapatkan sokongan virtual accountant untuk rekod dan laporan bulanan bisnes anda. Hubungi Resitku untuk membincangkan keperluan perniagaan.';
    }
    return $description;
}, 20 );
add_filter( 'rank_math/json_ld', function ( $data ) {
    foreach ( $data as &$entity ) {
        if ( isset( $entity['inLanguage'] ) ) { $entity['inLanguage'] = 'ms-MY'; }
        if ( is_front_page() && isset( $entity['@type'] ) && 'CollectionPage' === $entity['@type'] ) { $entity['@type'] = 'WebPage'; }
        if ( resitku_is_contact_route() && isset( $entity['@type'] ) && in_array( $entity['@type'], array( 'WebPage', 'CollectionPage' ), true ) ) { $entity['@type'] = 'ContactPage'; }
    }
    unset( $entity );
    if ( is_front_page() ) {
        $data['resitku_application'] = array(
            '@type' => 'SoftwareApplication', '@id' => home_url( '/#application' ),
            'name' => 'Resitku', 'url' => home_url( '/' ),
            'applicationCategory' => 'FinanceApplication', 'operatingSystem' => 'Android, iOS',
            'description' => 'Aplikasi untuk mengurus resit, merekod pendapatan dan perbelanjaan, serta menyediakan laporan akaun bisnes.',
            'inLanguage' => array( 'ms', 'en' ),
            'downloadUrl' => array( 'https://apps.apple.com/my/app/resitku/id6443491787', 'https://play.google.com/store/apps/details?id=com.resitku.resitku' ),
            'publisher' => array( '@id' => home_url( '/#organization' ) )
        );
    }
    return $data;
}, 100 );
