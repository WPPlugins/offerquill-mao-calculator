<?php
/**
 * Runs when the plugin is deleted from the Plugins screen.
 *
 * @package OQMC_Calculator
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

delete_option( 'oqmc_settings' );
