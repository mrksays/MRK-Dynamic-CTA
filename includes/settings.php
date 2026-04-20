<?php
defined( 'ABSPATH' ) || exit;

/* ── Register settings ── */
add_action( 'admin_init', function () {
    register_setting( 'dcta_settings_group', 'dcta_styles', array(
        'sanitize_callback' => 'dcta_sanitize_styles',
        'default'           => dcta_default_styles(),
    ) );
} );

function dcta_default_styles() {
    return array(
        'bg_color'      => '#2A261F',
        'text_color'    => '#ffffff',
        'btn_color'     => '#D01C00',
        'btn_hover'     => '#0e926b',
        'btn_txt_color' => '#ffffff',
        'padding'       => '20',
        'border_radius' => '0',
        'font_size'     => '16',
    );
}

function dcta_sanitize_styles( $input ) {
    $defaults  = dcta_default_styles();
    $sanitized = array();

    $color_fields = array( 'bg_color', 'text_color', 'btn_color', 'btn_hover', 'btn_txt_color' );
    foreach ( $color_fields as $key ) {
        $val = isset( $input[ $key ] ) ? trim( $input[ $key ] ) : '';
        // Accept hex colors only
        $sanitized[ $key ] = preg_match( '/^#[0-9a-fA-F]{3,8}$/', $val ) ? $val : $defaults[ $key ];
    }

    $int_fields = array( 'padding', 'border_radius', 'font_size' );
    foreach ( $int_fields as $key ) {
        $sanitized[ $key ] = isset( $input[ $key ] ) ? (string) max( 0, min( 200, intval( $input[ $key ] ) ) ) : $defaults[ $key ];
    }

    return $sanitized;
}

/* ── Register admin menu page ── */
add_action( 'admin_menu', function () {
    add_submenu_page(
        'edit.php?post_type=cta',
        __( 'CTA Styles', 'dynamic-cta' ),
        __( 'CTA Styles', 'dynamic-cta' ),
        'manage_options',
        'dcta-settings',
        'dcta_settings_page'
    );
} );

/* ── Enqueue colour-picker on settings page ── */
add_action( 'admin_enqueue_scripts', function ( $hook ) {
    if ( strpos( $hook, 'dcta-settings' ) === false ) return;
    wp_enqueue_style( 'wp-color-picker' );
    wp_enqueue_script( 'wp-color-picker' );
    wp_enqueue_script(
        'dcta-settings',
        DCTA_URL . 'admin/settings.js',
        array( 'jquery', 'wp-color-picker' ),
        DCTA_VERSION,
        true
    );
} );

/* ── Settings page HTML ── */
function dcta_settings_page() {
    if ( ! current_user_can( 'manage_options' ) ) return;

    $opts     = wp_parse_args( (array) get_option( 'dcta_styles', array() ), dcta_default_styles() );
    $saved_ok = isset( $_GET['settings-updated'] ) && $_GET['settings-updated'];
    ?>
    <div class="wrap">
        <h1><?php esc_html_e( 'Dynamic CTA — Style Settings', 'dynamic-cta' ); ?></h1>

        <?php if ( $saved_ok ) : ?>
            <div class="notice notice-success is-dismissible">
                <p><?php esc_html_e( 'Styles saved successfully.', 'dynamic-cta' ); ?></p>
            </div>
        <?php endif; ?>

        <div style="display:flex; gap:40px; align-items:flex-start; flex-wrap:wrap; margin-top:20px;">

            <!-- ── FORM ── -->
            <div style="flex:1; min-width:320px; max-width:560px;">
                <form method="post" action="options.php" id="dcta-style-form">
                    <?php settings_fields( 'dcta_settings_group' ); ?>

                    <table class="form-table">
                        <tr>
                            <th scope="row"><?php esc_html_e( 'Background Color', 'dynamic-cta' ); ?></th>
                            <td>
                                <input type="text" name="dcta_styles[bg_color]"
                                       value="<?php echo esc_attr( $opts['bg_color'] ); ?>"
                                       class="dcta-color-picker" data-target="preview-bg">
                            </td>
                        </tr>
                        <tr>
                            <th scope="row"><?php esc_html_e( 'Text Color', 'dynamic-cta' ); ?></th>
                            <td>
                                <input type="text" name="dcta_styles[text_color]"
                                       value="<?php echo esc_attr( $opts['text_color'] ); ?>"
                                       class="dcta-color-picker" data-target="preview-text">
                            </td>
                        </tr>
                        <tr>
                            <th scope="row"><?php esc_html_e( 'Button Color', 'dynamic-cta' ); ?></th>
                            <td>
                                <input type="text" name="dcta_styles[btn_color]"
                                       value="<?php echo esc_attr( $opts['btn_color'] ); ?>"
                                       class="dcta-color-picker" data-target="preview-btn">
                            </td>
                        </tr>
                        <tr>
                            <th scope="row"><?php esc_html_e( 'Button Hover Color', 'dynamic-cta' ); ?></th>
                            <td>
                                <input type="text" name="dcta_styles[btn_hover]"
                                       value="<?php echo esc_attr( $opts['btn_hover'] ); ?>"
                                       class="dcta-color-picker" data-target="preview-btn-hover">
                                <p class="description"><?php esc_html_e( 'Hover over the button in the preview to test.', 'dynamic-cta' ); ?></p>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row"><?php esc_html_e( 'Button Text Color', 'dynamic-cta' ); ?></th>
                            <td>
                                <input type="text" name="dcta_styles[btn_txt_color]"
                                       value="<?php echo esc_attr( $opts['btn_txt_color'] ); ?>"
                                       class="dcta-color-picker" data-target="preview-btn-txt">
                            </td>
                        </tr>
                        <tr>
                            <th scope="row"><?php esc_html_e( 'Padding (px)', 'dynamic-cta' ); ?></th>
                            <td>
                                <input type="number" name="dcta_styles[padding]"
                                       value="<?php echo esc_attr( $opts['padding'] ); ?>"
                                       min="0" max="100" step="1"
                                       class="small-text dcta-range-input" data-target="preview-padding">
                                <input type="range" min="0" max="100" step="1"
                                       value="<?php echo esc_attr( $opts['padding'] ); ?>"
                                       class="dcta-range-slider" data-linked="preview-padding"
                                       style="vertical-align:middle; width:180px; margin-left:8px;">
                            </td>
                        </tr>
                        <tr>
                            <th scope="row"><?php esc_html_e( 'Border Radius (px)', 'dynamic-cta' ); ?></th>
                            <td>
                                <input type="number" name="dcta_styles[border_radius]"
                                       value="<?php echo esc_attr( $opts['border_radius'] ); ?>"
                                       min="0" max="60" step="1"
                                       class="small-text dcta-range-input" data-target="preview-radius">
                                <input type="range" min="0" max="60" step="1"
                                       value="<?php echo esc_attr( $opts['border_radius'] ); ?>"
                                       class="dcta-range-slider" data-linked="preview-radius"
                                       style="vertical-align:middle; width:180px; margin-left:8px;">
                            </td>
                        </tr>
                        <tr>
                            <th scope="row"><?php esc_html_e( 'Font Size (px)', 'dynamic-cta' ); ?></th>
                            <td>
                                <input type="number" name="dcta_styles[font_size]"
                                       value="<?php echo esc_attr( $opts['font_size'] ); ?>"
                                       min="10" max="36" step="1"
                                       class="small-text dcta-range-input" data-target="preview-font">
                                <input type="range" min="10" max="36" step="1"
                                       value="<?php echo esc_attr( $opts['font_size'] ); ?>"
                                       class="dcta-range-slider" data-linked="preview-font"
                                       style="vertical-align:middle; width:180px; margin-left:8px;">
                            </td>
                        </tr>
                    </table>

                    <p style="margin-top:8px;">
                        <?php submit_button( __( 'Save Styles', 'dynamic-cta' ), 'primary', 'submit', false ); ?>
                        &nbsp;
                        <button type="button" id="dcta-reset-defaults" class="button button-secondary">
                            <?php esc_html_e( 'Reset to Defaults', 'dynamic-cta' ); ?>
                        </button>
                    </p>
                </form>
            </div>

            <!-- ── LIVE PREVIEW ── -->
            <div style="flex:0 0 300px;">
                <h3 style="margin-top:0"><?php esc_html_e( 'Live Preview', 'dynamic-cta' ); ?></h3>

                <div id="dcta-preview"
                     style="background-color:<?php echo esc_attr( $opts['bg_color'] ); ?>;
                            padding:<?php echo esc_attr( $opts['padding'] ); ?>px;
                            border-radius:<?php echo esc_attr( $opts['border_radius'] ); ?>px;
                            font-size:<?php echo esc_attr( $opts['font_size'] ); ?>px;
                            max-width:300px;">

                    <h3 style="color:<?php echo esc_attr( $opts['text_color'] ); ?>; margin:0 0 8px; font-size:1.1em;">
                        <?php esc_html_e( 'Your CTA Title Here', 'dynamic-cta' ); ?>
                    </h3>
					<div class="cta-main-image">
                <img width="100%" height="auto" src="https://placehold.co/600x800/png" class="attachment-full size-full wp-post-image" alt="Your CTA Title Here Image" decoding="async" >            
					</div>
                    <p style="color:<?php echo esc_attr( $opts['text_color'] ); ?>; margin:0 0 14px; font-size:0.9em;">
                        <?php esc_html_e( 'This is the CTA description text. It will appear below the title.', 'dynamic-cta' ); ?>
                    </p>
                    <a id="dcta-preview-btn"
                       href="#"
                       onclick="return false;"
                       style="display:block;
                              text-align:center;
                              padding:12px 20px;
                              background-color:<?php echo esc_attr( $opts['btn_color'] ); ?>;
                              color:<?php echo esc_attr( $opts['btn_txt_color'] ); ?>;
                              font-weight:600;
                              text-transform:uppercase;
                              text-decoration:none;
                              border-radius:3px;">
                        <?php esc_html_e( 'Donate Now →', 'dynamic-cta' ); ?>
                    </a>
                </div>

                <p class="description" style="margin-top:8px;">
                    <?php esc_html_e( 'Preview updates as you change values. Save to apply on the front end.', 'dynamic-cta' ); ?>
                </p>
            </div>

        </div><!-- /.wrap flex -->
    </div>
    <?php
}
