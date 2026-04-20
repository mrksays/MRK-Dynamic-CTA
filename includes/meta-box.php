<?php
defined( 'ABSPATH' ) || exit;

add_action( 'add_meta_boxes', function () {
    add_meta_box( 'cta_details', __( 'CTA Details', 'mrk-dynamic-cta' ), 'dcta_meta_box_html', 'cta', 'normal', 'high' );
} );

function dcta_meta_box_html( $post ) {
    $scalar_fields = array( 'description', 'logo', 'button_text', 'button_url' );
    foreach ( $scalar_fields as $field ) {
        $$field = get_post_meta( $post->ID, 'cta_' . $field, true );
    }

    $saved = get_post_meta( $post->ID, 'cta_post_types', true );
    if ( ! is_array( $saved ) ) $saved = array();

    $all_options = dcta_post_type_options();

    wp_nonce_field( 'dcta_save_meta', 'dcta_nonce' );
    ?>

    <table class="form-table" style="width:100%">
        <tr>
            <th style="width:140px"><label for="cta_description"><?php esc_html_e( 'Description', 'mrk-dynamic-cta' ); ?></label></th>
            <td><textarea id="cta_description" name="cta_description" rows="4" style="width:100%"><?php echo esc_textarea( $description ); ?></textarea></td>
        </tr>
        <tr>
            <th><label for="cta_logo"><?php esc_html_e( 'Logo Image URL', 'mrk-dynamic-cta' ); ?></label></th>
            <td>
                <input type="text" id="cta_logo" name="cta_logo" value="<?php echo esc_attr( $logo ); ?>" style="width:100%">
                <p class="description"><?php esc_html_e( 'Paste a URL, or use the Featured Image box (right column) for the main banner image.', 'mrk-dynamic-cta' ); ?></p>
            </td>
        </tr>
        <tr>
            <th><label for="cta_button_text"><?php esc_html_e( 'Button Text', 'mrk-dynamic-cta' ); ?></label></th>
            <td><input type="text" id="cta_button_text" name="cta_button_text" value="<?php echo esc_attr( $button_text ); ?>" style="width:100%"></td>
        </tr>
        <tr>
            <th><label for="cta_button_url"><?php esc_html_e( 'Button URL', 'mrk-dynamic-cta' ); ?></label></th>
            <td><input type="url" id="cta_button_url" name="cta_button_url" value="<?php echo esc_attr( $button_url ); ?>" style="width:100%"></td>
        </tr>

        <!-- ── Show CTA For ── -->
        <tr>
            <th style="vertical-align:top; padding-top:12px;">
                <?php esc_html_e( 'Show CTA For', 'mrk-dynamic-cta' ); ?>
            </th>
            <td>

                <?php
                // Separate options into groups
                $page_options = array();
                $cpt_options  = array();
                $misc_options = array(); // all_pages, blog

                foreach ( $all_options as $value => $label ) {
                    if ( $value === 'all_pages' || $value === 'blog' ) {
                        $misc_options[ $value ] = $label;
                    } elseif ( strpos( $value, 'page_' ) === 0 ) {
                        $page_options[ $value ] = $label;
                    } elseif ( strpos( $value, 'cpt_' ) === 0 ) {
                        $cpt_options[ $value ] = $label;
                    }
                }
                ?>

                <!-- Quick-select buttons -->
                <p style="margin:0 0 10px;">
                    <button type="button" id="dcta-select-all-pages"
                            class="button button-small"
                            style="margin-right:6px;">
                        <?php esc_html_e( 'Select All Pages', 'mrk-dynamic-cta' ); ?>
                    </button>
                    <button type="button" id="dcta-clear-all"
                            class="button button-small button-secondary">
                        <?php esc_html_e( 'Clear All', 'mrk-dynamic-cta' ); ?>
                    </button>
                </p>

                <!-- Search / filter box -->
                <p style="margin:0 0 10px;">
                    <input type="text" id="dcta-page-search"
                           placeholder="<?php esc_attr_e( 'Filter pages…', 'mrk-dynamic-cta' ); ?>"
                           style="width:260px;">
                </p>

                <!-- ── Misc (All Pages / Blog) ── -->
                <div style="margin-bottom:10px; padding:8px 10px; background:#f6f7f7; border:1px solid #dcdcde; border-radius:4px;">
                    <?php foreach ( $misc_options as $value => $label ) : ?>
                        <label style="display:block; margin-bottom:4px; font-weight:600;">
                            <input type="checkbox"
                                   class="dcta-cta-target"
                                   name="cta_post_types[]"
                                   value="<?php echo esc_attr( $value ); ?>"
                                   <?php checked( in_array( $value, $saved, true ) ); ?>>
                            <?php echo esc_html( $label ); ?>
                        </label>
                    <?php endforeach; ?>
                </div>

                <!-- ── Individual Pages ── -->
                <?php if ( ! empty( $page_options ) ) : ?>
                    <p style="margin:0 0 6px; font-weight:600; color:#1d2327;">
                        <?php esc_html_e( 'Individual Pages', 'mrk-dynamic-cta' ); ?>
                    </p>
                    <div id="dcta-pages-list"
                         style="max-height:220px; overflow-y:auto; padding:8px 10px;
                                border:1px solid #dcdcde; border-radius:4px; background:#fff;
                                column-count:2; column-gap:20px; margin-bottom:10px;">
                        <?php foreach ( $page_options as $value => $label ) : ?>
                            <label class="dcta-page-item"
                                   style="display:block; margin-bottom:4px; break-inside:avoid;"
                                   data-label="<?php echo esc_attr( strtolower( $label ) ); ?>">
                                <input type="checkbox"
                                       class="dcta-cta-target dcta-page-cb"
                                       name="cta_post_types[]"
                                       value="<?php echo esc_attr( $value ); ?>"
                                       <?php checked( in_array( $value, $saved, true ) ); ?>>
                                <?php echo esc_html( $label ); ?>
                            </label>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <!-- ── Custom Post Type Archives ── -->
                <?php if ( ! empty( $cpt_options ) ) : ?>
                    <p style="margin:0 0 6px; font-weight:600; color:#1d2327;">
                        <?php esc_html_e( 'Post Type Archives', 'mrk-dynamic-cta' ); ?>
                    </p>
                    <div style="padding:8px 10px; border:1px solid #dcdcde; border-radius:4px;
                                background:#fff; margin-bottom:10px;">
                        <?php foreach ( $cpt_options as $value => $label ) : ?>
                            <label style="display:inline-block; margin-right:18px; margin-bottom:4px;">
                                <input type="checkbox"
                                       class="dcta-cta-target"
                                       name="cta_post_types[]"
                                       value="<?php echo esc_attr( $value ); ?>"
                                       <?php checked( in_array( $value, $saved, true ) ); ?>>
                                <?php echo esc_html( $label ); ?>
                            </label>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <p class="description">
                    <?php esc_html_e( 'Choose one or more targets. "All Pages (entire website)" overrides all other selections at display time.', 'mrk-dynamic-cta' ); ?>
                </p>

            </td>
        </tr>
    </table>

    <script>
    jQuery(function($){

        // ── Search/filter pages ──
        $('#dcta-page-search').on('input', function(){
            var q = $(this).val().toLowerCase();
            $('.dcta-page-item').each(function(){
                var lbl = $(this).data('label') || '';
                $(this).toggle( q === '' || lbl.indexOf(q) !== -1 );
            });
        });

        // ── Select all individual pages ──
        $('#dcta-select-all-pages').on('click', function(){
            $('.dcta-page-cb').prop('checked', true);
        });

        // ── Clear all checkboxes ──
        $('#dcta-clear-all').on('click', function(){
            $('.dcta-cta-target').prop('checked', false);
        });

    });
    </script>

    <?php
}
