<?php
defined( 'ABSPATH' ) || exit;

/**
 * Returns the allowed "Show CTA For" options.
 *
 * Includes:
 *   - "All Pages" sentinel (value: "all_pages")
 *   - Every published WordPress Page (value: "page_{ID}")
 *   - Every public custom post type archive (value: "{post_type}_archive")
 *
 * This replaces the old hardcoded list so any WordPress site can use the plugin
 * without code changes.
 *
 * @return array  key => label
 */
function dcta_post_type_options() {
    $options = array();

    // ── 1. All Pages (site-wide) ──────────────────────────────────────────
    $options['all_pages'] = __( 'All Pages (entire website)', 'mrk-dynamic-cta' );

    // ── 2. Individual WordPress Pages ────────────────────────────────────
    $pages = get_pages( array(
        'post_status' => 'publish',
        'sort_column' => 'post_title',
        'sort_order'  => 'ASC',
    ) );

    if ( ! empty( $pages ) ) {
        foreach ( $pages as $page ) {
            $options[ 'page_' . $page->ID ] = $page->post_title;
        }
    }

    // ── 3. Public Custom Post Type archives ───────────────────────────────
    $post_types = get_post_types( array(
        'public'   => true,
        '_builtin' => false,
    ), 'objects' );

    foreach ( $post_types as $pt ) {
        // Skip the CTA post type itself
        if ( $pt->name === 'cta' ) continue;
        $options[ 'cpt_' . $pt->name ] = sprintf(
            /* translators: %s: Post type label */
            __( '%s (archive)', 'mrk-dynamic-cta' ),
            $pt->labels->name
        );
    }

    // ── 4. Built-in Posts / Blog ──────────────────────────────────────────
    $options['blog'] = __( 'Blog / Posts page', 'mrk-dynamic-cta' );

    return $options;
}

/**
 * Sanitise and validate the cta_post_types array.
 * Accepts any key that exists in dcta_post_type_options().
 *
 * @param  mixed $raw  Array or comma-separated string from $_POST / $_REQUEST.
 * @return array       Validated array of allowed values.
 */
function dcta_sanitize_post_types( $raw ) {
    $allowed = array_keys( dcta_post_type_options() );
    $values  = is_array( $raw ) ? $raw : explode( ',', (string) $raw );

    return array_values( array_filter(
        array_map( 'sanitize_text_field', $values ),
        fn( $v ) => in_array( $v, $allowed, true )
    ) );
}

/* -----------------------------------------------------------------------
 * SAVE META  (full edit screen + quick edit)
 * --------------------------------------------------------------------- */
add_action( 'save_post_cta', function ( $post_id ) {

    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;
    if ( ! current_user_can( 'edit_post', $post_id ) ) return;

    // Nonce check (meta box adds it; quick-edit does not, so we skip if absent)
    if ( isset( $_POST['dcta_nonce'] ) && ! wp_verify_nonce( $_POST['dcta_nonce'], 'dcta_save_meta' ) ) return;

    // Skip during bulk edit – handled by bulk_edit_posts hook in bulk-edit.php
    $wp_action = isset( $_POST['action'] ) ? $_POST['action'] : '';
    if ( strpos( $wp_action, 'bulk-' ) === 0 ) return;

    // Scalar fields (full edit screen only)
    $scalar_fields = array( 'logo', 'button_text', 'button_url' );
    foreach ( $scalar_fields as $field ) {
        $key = 'cta_' . $field;
        if ( isset( $_POST[ $key ] ) ) {
            update_post_meta( $post_id, $key, sanitize_text_field( $_POST[ $key ] ) );
        }
    }
    if ( isset( $_POST['cta_description'] ) ) {
        update_post_meta( $post_id, 'cta_description', sanitize_textarea_field( $_POST['cta_description'] ) );
    }

    // cta_post_types
    if ( ! isset( $_POST['cta_post_types'] ) ) {
        delete_post_meta( $post_id, 'cta_post_types' );
        return;
    }

    update_post_meta( $post_id, 'cta_post_types', dcta_sanitize_post_types( $_POST['cta_post_types'] ) );
} );
