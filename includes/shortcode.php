<?php
defined( 'ABSPATH' ) || exit;

add_shortcode( 'dynamic_cta', 'dcta_shortcode' );

/**
 * Resolves the current page context into a value that matches the keys
 * stored in cta_post_types meta:
 *
 *   all_pages          – (never sent; caught on server by "all_pages" LIKE)
 *   page_{ID}          – a specific WordPress page
 *   cpt_{post_type}    – a custom post type archive
 *   blog               – the posts/blog page
 */
function dcta_shortcode() {
    $context = '';

    if ( is_front_page() && is_page() ) {
        // Static front page: treat as its individual page ID
        $context = 'page_' . get_queried_object_id();

    } elseif ( is_home() ) {
        // Posts page (blog)
        $context = 'blog';

    } elseif ( is_page() ) {
        // Any other WordPress page
        $context = 'page_' . get_queried_object_id();

    } elseif ( is_singular() ) {
        // Single post or custom post type singular
        $pt = get_post_type();
        if ( $pt === 'post' ) {
            $context = 'blog';
        } else {
            $context = 'cpt_' . $pt;
        }

    } elseif ( is_post_type_archive() ) {
        $context = 'cpt_' . get_query_var( 'post_type' );
    }

    if ( empty( $context ) ) return '';

    // Flag so the enqueue hook knows to load JS on this page
    $GLOBALS['dcta_shortcode_used'] = true;

    ob_start(); ?>
    <div id="mrk-dynamic-cta" data-posttype="<?php echo esc_attr( $context ); ?>">
        <img src="<?php echo esc_url( includes_url( 'images/spinner.gif' ) ); ?>" alt="<?php esc_attr_e( 'Loading…', 'mrk-dynamic-cta' ); ?>">
    </div>
    <?php
    return ob_get_clean();
}
