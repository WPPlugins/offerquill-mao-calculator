<?php
/**
 * Plugin Name:       Offerquill MAO Calculator
 * Description:       Maximum Allowable Offer calculator for house flippers and wholesalers. Use the [oqmc_calculator] shortcode on any page or post.
 * Version:           1.0.0
 * Requires at least: 5.6
 * Requires PHP:      7.4
 * Author:            Yogesh Pandey
 * Author URI:        https://profiles.wordpress.org/yogesh1995/
 * License:           GPLv2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       offerquill-mao-calculator
 *
 * @package OQMC_Calculator
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'OQMC_VERSION', '1.0.0' );
define( 'OQMC_PLUGIN_PATH', plugin_dir_path( __FILE__ ) );
define( 'OQMC_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'OQMC_PLUGIN_BASENAME', plugin_basename( __FILE__ ) );

require_once OQMC_PLUGIN_PATH . 'includes/oqmc-functions.php';
require_once OQMC_PLUGIN_PATH . 'includes/oqmc-shortcode.php';

if ( is_admin() ) {
	require_once OQMC_PLUGIN_PATH . 'admin/oqmc-admin.php';
}

/**
 * Register (but do not enqueue) front-end assets.
 * They are enqueued only when the shortcode is rendered.
 */
function oqmc_register_assets() {
	wp_register_style(
		'oqmc-style',
		OQMC_PLUGIN_URL . 'public/css/oqmc-style.css',
		array(),
		OQMC_VERSION
	);

	wp_register_script(
		'oqmc-script',
		OQMC_PLUGIN_URL . 'public/js/oqmc-script.js',
		array(),
		OQMC_VERSION,
		true
	);
}
add_action( 'wp_enqueue_scripts', 'oqmc_register_assets' );
