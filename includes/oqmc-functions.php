<?php
/**
 * Shared helper functions.
 *
 * @package OQMC_Calculator
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Default settings.
 *
 * @return array
 */
function oqmc_get_defaults() {
	return array(
		'calc_title'            => __( 'MAO Calculator', 'offerquill-mao-calculator' ),
		'calc_subtitle'         => __( 'Calculate your Maximum Allowable Offer with confidence.', 'offerquill-mao-calculator' ),
		'default_rule'          => 70,
		'default_arv'           => 200000,
		'default_rehab'         => 10000,
		'default_wholesale_fee' => 15000,
		'show_wholesale'        => '1',
		'primary_color'         => '#0d9488',
	);
}

/**
 * Get saved settings merged with defaults.
 *
 * @return array
 */
function oqmc_get_settings() {
	$saved = get_option( 'oqmc_settings', array() );
	if ( ! is_array( $saved ) ) {
		$saved = array();
	}
	return wp_parse_args( $saved, oqmc_get_defaults() );
}
