<?php
/**
 * Plugin Name:       MRK Dynamic CTA
 * Plugin URI:        https://github.com/mrksays/mrk-dynamic-cta
 * Description:       Cache-safe, randomized Call-to-Action blocks assigned per page, post type, or all pages. Manage CTAs via a custom post type with quick edit, bulk edit, and live style controls.
 * Version:           1.1.0
 * Requires at least: 6.0
 * Requires PHP:      8.0
 * Author:            Muhammad Rameez Khalid
 * Author URI:        https://github.com/mrksays
 * License:           GPL v2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       mrk-dynamic-cta
 */

defined( 'ABSPATH' ) || exit;

/* -----------------------------------------------------------------------
 * CONSTANTS
 * --------------------------------------------------------------------- */
define( 'DCTA_VERSION', '1.1.0' );
define( 'DCTA_DIR',     plugin_dir_path( __FILE__ ) );
define( 'DCTA_URL',     plugin_dir_url( __FILE__ ) );

/* -----------------------------------------------------------------------
 * LOAD MODULES
 * --------------------------------------------------------------------- */
require_once DCTA_DIR . 'includes/cpt.php';
require_once DCTA_DIR . 'includes/meta-box.php';
require_once DCTA_DIR . 'includes/save.php';
require_once DCTA_DIR . 'includes/ajax.php';
require_once DCTA_DIR . 'includes/shortcode.php';
require_once DCTA_DIR . 'includes/frontend-scripts.php';
require_once DCTA_DIR . 'includes/admin-columns.php';
require_once DCTA_DIR . 'includes/quick-edit.php';
require_once DCTA_DIR . 'includes/bulk-edit.php';
require_once DCTA_DIR . 'includes/settings.php';
