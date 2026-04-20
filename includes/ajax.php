<?php
defined( 'ABSPATH' ) || exit;

add_action( 'wp_ajax_load_dynamic_cta',        'dcta_ajax_handler' );
add_action( 'wp_ajax_nopriv_load_dynamic_cta', 'dcta_ajax_handler' );

function dcta_ajax_handler() {
    nocache_headers(); // Critical – bypasses full-page caches

    if ( ! isset( $_POST['post_type'] ) ) wp_die();

    /*
     * $_POST['post_type'] now carries one of:
     *   'all_pages'          – matched by the "all_pages" sentinel
     *   'page_{ID}'          – individual page
     *   'cpt_{post_type}'    – custom post type archive
     *   'blog'               – posts / blog page
     */
    $context = sanitize_text_field( $_POST['post_type'] );

    /*
     * Build a meta_query that matches CTAs whose cta_post_types array
     * contains the current context OR the "all_pages" sentinel.
     */
    $meta_query = array(
        'relation' => 'OR',
        // Exact context match
        array(
            'key'     => 'cta_post_types',
            'value'   => '"' . $context . '"',
            'compare' => 'LIKE',
        ),
        // All Pages sentinel always wins
        array(
            'key'     => 'cta_post_types',
            'value'   => '"all_pages"',
            'compare' => 'LIKE',
        ),
    );

    $ctas = get_posts( array(
        'post_type'   => 'cta',
        'numberposts' => -1,
        'fields'      => 'ids',
        'meta_query'  => $meta_query,
    ) );

    if ( empty( $ctas ) ) wp_die();

    shuffle( $ctas );
    $id = $ctas[0];

    // Pull style overrides from plugin settings
    $opts          = get_option( 'dcta_styles', array() );
    $bg_color      = ! empty( $opts['bg_color'] )      ? $opts['bg_color']      : '#2A261F';
    $text_color    = ! empty( $opts['text_color'] )    ? $opts['text_color']    : '#ffffff';
    $btn_color     = ! empty( $opts['btn_color'] )     ? $opts['btn_color']     : '#D01C00';
    $btn_hover     = ! empty( $opts['btn_hover'] )     ? $opts['btn_hover']     : '#0e926b';
    $btn_txt_color = ! empty( $opts['btn_txt_color'] ) ? $opts['btn_txt_color'] : '#ffffff';
    $padding       = ! empty( $opts['padding'] )       ? (int) $opts['padding'] : 20;

    $inline_style = sprintf(
        'background-color:%s; color:%s; padding:%dpx;',
        esc_attr( $bg_color ),
        esc_attr( $text_color ),
        $padding
    );

    $btn_style = sprintf(
        'background-color:%s; color:%s;',
        esc_attr( $btn_color ),
        esc_attr( $btn_txt_color )
    );
    ?>
    <div class="mrk-dynamic-cta"
         style="<?php echo $inline_style; ?>"
         data-btn-hover="<?php echo esc_attr( $btn_hover ); ?>">

        <?php if ( $logo = get_post_meta( $id, 'cta_logo', true ) ) : ?>
            <img class="cta-logo" src="<?php echo esc_url( $logo ); ?>" alt="">
        <?php endif; ?>

        <h3 style="color:<?php echo esc_attr( $text_color ); ?>">
            <?php echo esc_html( get_the_title( $id ) ); ?>
        </h3>

        <?php if ( has_post_thumbnail( $id ) ) : ?>
            <div class="cta-main-image">
                <?php echo get_the_post_thumbnail( $id, 'full' ); ?>
            </div>
        <?php endif; ?>

        <p style="color:<?php echo esc_attr( $text_color ); ?>">
            <?php echo esc_html( get_post_meta( $id, 'cta_description', true ) ); ?>
        </p>

        <div class="cta-btn-container">
            <a class="mrk-cta-btn"
               href="<?php echo esc_url( get_post_meta( $id, 'cta_button_url', true ) ); ?>"
               style="<?php echo $btn_style; ?>">
                <?php echo esc_html( get_post_meta( $id, 'cta_button_text', true ) ); ?>
                <span>&#8594;</span>
            </a>
        </div>

    </div>
    <?php
    wp_die();
}
