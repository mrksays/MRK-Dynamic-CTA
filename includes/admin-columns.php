<?php
defined( 'ABSPATH' ) || exit;

/* ── Column header ── */
add_filter( 'manage_cta_posts_columns', function ( $columns ) {
    $columns['cta_post_type'] = __( 'Show CTA For', 'mrk-dynamic-cta' );
    return $columns;
} );

/* ── Column content ── */
add_action( 'manage_cta_posts_custom_column', function ( $column, $post_id ) {
    if ( $column !== 'cta_post_type' ) return;

    $values = get_post_meta( $post_id, 'cta_post_types', true );

    if ( ! empty( $values ) && is_array( $values ) ) {
        $all_options = dcta_post_type_options();
        $labels = array_map( function( $v ) use ( $all_options ) {
            // Use the human-readable label if it exists in options
            if ( isset( $all_options[ $v ] ) ) {
                return $all_options[ $v ];
            }
            // Fallback: prettify raw key
            return ucwords( str_replace( array( 'page_', 'cpt_', '_', '-' ), array( 'Page #', '', ' ', ' ' ), $v ) );
        }, $values );
        echo esc_html( implode( ', ', $labels ) );
    } else {
        echo '—';
    }
}, 10, 2 );

/* ── Filter dropdown ── */
add_action( 'restrict_manage_posts', function () {
    global $typenow;
    if ( $typenow !== 'cta' ) return;

    $options = array( '' => __( 'All Targets', 'mrk-dynamic-cta' ) ) + dcta_post_type_options();
    $current = sanitize_text_field( $_GET['cta_post_type'] ?? '' );

    echo '<select name="cta_post_type">';
    foreach ( $options as $key => $label ) {
        printf(
            '<option value="%s"%s>%s</option>',
            esc_attr( $key ),
            selected( $current, $key, false ),
            esc_html( $label )
        );
    }
    echo '</select>';
} );

/* ── Filter query ── */
add_action( 'pre_get_posts', function ( $query ) {
    global $pagenow;
    if (
        is_admin() && $pagenow === 'edit.php' &&
        isset( $_GET['post_type'] ) && $_GET['post_type'] === 'cta' &&
        ! empty( $_GET['cta_post_type'] )
    ) {
        $value = sanitize_text_field( $_GET['cta_post_type'] );
        $query->set( 'meta_query', array(
            array( 'key' => 'cta_post_types', 'value' => '"' . $value . '"', 'compare' => 'LIKE' ),
        ) );
    }
} );
