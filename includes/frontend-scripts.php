<?php
defined( 'ABSPATH' ) || exit;
add_action( 'wp_enqueue_scripts', function () {

    wp_enqueue_style(
        'dynamic-cta',
        DCTA_URL . 'css/cta-style.css',
        array(),
        DCTA_VERSION
    );

    wp_enqueue_script(
        'dynamic-cta',
        DCTA_URL . 'js/cta-ajax.js',
        array( 'jquery' ),
        DCTA_VERSION,
        true
    );

    wp_localize_script( 'dynamic-cta', 'cta_ajax', array(
        'ajax_url' => admin_url( 'admin-ajax.php' ),
    ) );
});