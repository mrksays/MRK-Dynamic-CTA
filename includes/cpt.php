<?php
defined( 'ABSPATH' ) || exit;

add_action( 'init', function () {
    register_post_type( 'cta', array(
        'labels'   => array(
            'name'               => __( 'CTAs', 'dynamic-cta' ),
            'singular_name'      => __( 'CTA', 'dynamic-cta' ),
            'add_new_item'       => __( 'Add New CTA', 'dynamic-cta' ),
            'edit_item'          => __( 'Edit CTA', 'dynamic-cta' ),
            'search_items'       => __( 'Search CTAs', 'dynamic-cta' ),
            'not_found'          => __( 'No CTAs found.', 'dynamic-cta' ),
            'not_found_in_trash' => __( 'No CTAs found in trash.', 'dynamic-cta' ),
        ),
        'public'       => false,
        'show_ui'      => true,
        'show_in_menu' => true,
        'menu_icon'    => 'dashicons-megaphone',
        'supports'     => array( 'title', 'thumbnail' ),
    ) );
} );
