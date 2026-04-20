<?php
defined( 'ABSPATH' ) || exit;

/* ── Quick edit HTML box ── */
add_action( 'quick_edit_custom_box', function ( $column, $post_type ) {
    if ( $post_type !== 'cta' || $column !== 'cta_post_type' ) return;
    $options = dcta_post_type_options();
    ?>
    <fieldset class="inline-edit-col-right">
        <div class="inline-edit-col">
            <label><strong><?php esc_html_e( 'Show CTA For', 'mrk-dynamic-cta' ); ?></strong></label>
            <div style="max-height:160px; overflow-y:auto; border:1px solid #dcdcde;
                        border-radius:3px; padding:6px 8px; margin-top:4px; background:#fff;">
                <?php foreach ( $options as $value => $label ) : ?>
                    <label style="display:block; margin-bottom:3px;">
                        <input type="checkbox" name="cta_post_types[]" value="<?php echo esc_attr( $value ); ?>">
                        <?php echo esc_html( $label ); ?>
                    </label>
                <?php endforeach; ?>
            </div>
        </div>
    </fieldset>
    <?php
}, 10, 2 );

/* ── Admin JS for quick edit pre-population ── */
add_action( 'admin_footer-edit.php', function () {
    global $post_type;
    if ( $post_type !== 'cta' ) return;
    ?>
<script>
jQuery(function($){

    /* Quick edit: pre-populate checkboxes from hidden data attribute */
    var wpInlineEdit = inlineEditPost.edit;
    inlineEditPost.edit = function( id ) {
        wpInlineEdit.apply( this, arguments );

        var postId = ( typeof id === 'object' ) ? parseInt( this.getId(id) ) : parseInt( id );
        if ( postId <= 0 ) return;

        var editRow = $( '#edit-' + postId );
        editRow.find( 'input[name="cta_post_types[]"]' ).prop( 'checked', false );

        // Read the raw saved values from a data attribute we inject per row
        var rawValues = $( '#post-' + postId ).data('cta-targets');
        if ( rawValues ) {
            var vals = rawValues.toString().split(',');
            editRow.find( 'input[name="cta_post_types[]"]' ).each(function(){
                $(this).prop( 'checked', vals.indexOf( $(this).val() ) !== -1 );
            });
        }
    };

    /* Bulk edit: disable sentinel when any checkbox is ticked */
    $( document ).on( 'change', '.cta-bulk-cb', function(){
        $( '#cta_bulk_no_change' ).prop( 'disabled', $( '.cta-bulk-cb:checked' ).length > 0 );
    });

    /* Reset bulk checkboxes each time the bulk edit row opens */
    $( document ).on( 'click', '#bulk_edit', function(){
        setTimeout(function(){
            $( '.cta-bulk-cb' ).prop( 'checked', false );
            $( '#cta_bulk_no_change' ).prop( 'disabled', false );
        }, 50);
    });

});
</script>
    <?php
} );

/* ── Inject data-cta-targets attribute onto each row for JS pre-population ── */
add_filter( 'post_row_actions', function( $actions, $post ) {
    if ( $post->post_type !== 'cta' ) return $actions;

    $values = get_post_meta( $post->ID, 'cta_post_types', true );
    if ( is_array( $values ) && ! empty( $values ) ) {
        // Output a tiny inline script to set the data attribute after DOM load
        add_action( 'admin_footer', function() use ( $post, $values ) {
            static $done = array();
            if ( isset( $done[ $post->ID ] ) ) return;
            $done[ $post->ID ] = true;
            $json = esc_js( implode( ',', $values ) );
            echo "<script>jQuery('#post-{$post->ID}').data('cta-targets','{$json}');</script>";
        });
    }
    return $actions;
}, 10, 2 );
