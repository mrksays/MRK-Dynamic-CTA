<?php
defined( 'ABSPATH' ) || exit;

/* ── Bulk edit HTML box ── */
add_action( 'bulk_edit_custom_box', function ( $column, $post_type ) {
    if ( $post_type !== 'cta' || $column !== 'cta_post_type' ) return;
    $options = dcta_post_type_options();
    ?>
    <fieldset class="inline-edit-col-right">
        <div class="inline-edit-col">
            <label><strong><?php esc_html_e( 'Show CTA For', 'mrk-dynamic-cta' ); ?></strong></label>
            <p class="description" style="margin-top:4px; font-style:italic;">
                <?php esc_html_e( 'Leave all unchecked = no change. Tick items to replace for all selected CTAs.', 'mrk-dynamic-cta' ); ?>
            </p>
            <?php /* Sentinel: JS disables this when any checkbox is ticked, removing it from POST */ ?>
            <input type="hidden" name="cta_bulk_no_change" value="1" id="cta_bulk_no_change">
            <div style="max-height:180px; overflow-y:auto; border:1px solid #dcdcde;
                        border-radius:3px; padding:6px 8px; margin-top:4px; background:#fff;">
                <?php foreach ( $options as $value => $label ) : ?>
                    <label style="display:block; margin-bottom:3px;">
                        <input type="checkbox" class="cta-bulk-cb"
                               name="cta_post_types[]"
                               value="<?php echo esc_attr( $value ); ?>">
                        <?php echo esc_html( $label ); ?>
                    </label>
                <?php endforeach; ?>
            </div>
        </div>
    </fieldset>
    <?php
}, 10, 2 );

/* ── Bulk edit save ── */
add_action( 'bulk_edit_posts', function ( $updated_post_ids, $shared_post_data ) {

    if ( ! isset( $_REQUEST['post_type'] ) || $_REQUEST['post_type'] !== 'cta' ) return;

    // Sentinel still present = user left all boxes unticked = no change
    if ( ! empty( $_REQUEST['cta_bulk_no_change'] ) ) return;

    $raw    = isset( $_REQUEST['cta_post_types'] ) ? (array) $_REQUEST['cta_post_types'] : array();
    $values = dcta_sanitize_post_types( $raw );

    foreach ( (array) $updated_post_ids as $post_id ) {
        if ( ! current_user_can( 'edit_post', $post_id ) ) continue;

        if ( empty( $values ) ) {
            delete_post_meta( $post_id, 'cta_post_types' );
        } else {
            update_post_meta( $post_id, 'cta_post_types', $values );
        }
    }

}, 10, 2 );
