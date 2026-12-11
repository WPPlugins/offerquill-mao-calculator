<?php
/**
 * Admin settings page.
 *
 * @package OQMC_Calculator
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Add the top-level admin menu.
 */
function oqmc_add_admin_menu() {
	add_menu_page(
		__( 'Offerquill MAO Calculator', 'offerquill-mao-calculator' ),
		__( 'Offerquill MAO Calculator', 'offerquill-mao-calculator' ),
		'manage_options',
		'offerquill-mao-calculator',
		'oqmc_render_admin_page',
		'dashicons-calculator',
		56
	);
}
add_action( 'admin_menu', 'oqmc_add_admin_menu' );

/**
 * Register the settings.
 */
function oqmc_register_settings() {
	register_setting(
		'oqmc_settings_group',
		'oqmc_settings',
		array(
			'type'              => 'array',
			'sanitize_callback' => 'oqmc_sanitize_settings',
			'default'           => oqmc_get_defaults(),
		)
	);
}
add_action( 'admin_init', 'oqmc_register_settings' );

/**
 * Sanitize settings before saving.
 *
 * @param mixed $input Raw input.
 * @return array
 */
function oqmc_sanitize_settings( $input ) {
	$defaults = oqmc_get_defaults();
	$input    = is_array( $input ) ? $input : array();
	$clean    = array();

	$clean['calc_title']    = sanitize_text_field( $input['calc_title'] ?? $defaults['calc_title'] );
	$clean['calc_subtitle'] = sanitize_text_field( $input['calc_subtitle'] ?? $defaults['calc_subtitle'] );

	$rule                  = absint( $input['default_rule'] ?? $defaults['default_rule'] );
	$clean['default_rule'] = min( 99, max( 1, $rule ) );

	$clean['default_arv']           = absint( $input['default_arv'] ?? $defaults['default_arv'] );
	$clean['default_rehab']         = absint( $input['default_rehab'] ?? $defaults['default_rehab'] );
	$clean['default_wholesale_fee'] = absint( $input['default_wholesale_fee'] ?? $defaults['default_wholesale_fee'] );
	$clean['show_wholesale']        = isset( $input['show_wholesale'] ) ? '1' : '0';

	$color                  = sanitize_hex_color( $input['primary_color'] ?? '' );
	$clean['primary_color'] = $color ? $color : $defaults['primary_color'];

	add_settings_error(
		'oqmc_settings',
		'oqmc_settings_saved',
		__( 'Settings saved successfully.', 'offerquill-mao-calculator' ),
		'success'
	);

	return $clean;
}

/**
 * Load admin CSS only on the plugin settings page.
 *
 * @param string $hook Current admin page hook.
 */
function oqmc_admin_assets( $hook ) {
	if ( 'toplevel_page_offerquill-mao-calculator' !== $hook ) {
		return;
	}
	wp_enqueue_style(
		'oqmc-admin-style',
		OQMC_PLUGIN_URL . 'admin/oqmc-admin.css',
		array(),
		OQMC_VERSION
	);
}
add_action( 'admin_enqueue_scripts', 'oqmc_admin_assets' );

/**
 * Add a "Settings" link on the Plugins screen.
 *
 * @param array $links Existing action links.
 * @return array
 */
function oqmc_plugin_action_links( $links ) {
	$url = admin_url( 'admin.php?page=offerquill-mao-calculator' );
	array_unshift( $links, '<a href="' . esc_url( $url ) . '">' . esc_html__( 'Settings', 'offerquill-mao-calculator' ) . '</a>' );
	return $links;
}
add_filter( 'plugin_action_links_' . OQMC_PLUGIN_BASENAME, 'oqmc_plugin_action_links' );

/**
 * Render the settings page.
 */
function oqmc_render_admin_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$options = oqmc_get_settings();
	?>
	<div class="wrap oqmc-admin-wrap">
		<h1><?php esc_html_e( 'Offerquill MAO Calculator - Settings', 'offerquill-mao-calculator' ); ?></h1>

		<?php settings_errors( 'oqmc_settings' ); ?>

		<div class="oqmc-admin-grid">

			<div class="oqmc-admin-card">
				<h2><?php esc_html_e( 'Calculator Settings', 'offerquill-mao-calculator' ); ?></h2>
				<form method="post" action="options.php">
					<?php settings_fields( 'oqmc_settings_group' ); ?>

					<table class="form-table oqmc-form-table" role="presentation">
						<tr>
							<th scope="row"><label for="calc_title"><?php esc_html_e( 'Calculator Title', 'offerquill-mao-calculator' ); ?></label></th>
							<td><input type="text" id="calc_title" name="oqmc_settings[calc_title]"
									value="<?php echo esc_attr( $options['calc_title'] ); ?>" class="regular-text" /></td>
						</tr>
						<tr>
							<th scope="row"><label for="calc_subtitle"><?php esc_html_e( 'Subtitle', 'offerquill-mao-calculator' ); ?></label></th>
							<td><input type="text" id="calc_subtitle" name="oqmc_settings[calc_subtitle]"
									value="<?php echo esc_attr( $options['calc_subtitle'] ); ?>" class="large-text" /></td>
						</tr>
						<tr>
							<th scope="row">
								<label for="default_rule"><?php esc_html_e( 'Default Rule %', 'offerquill-mao-calculator' ); ?> <span class="oqmc-hint"><?php esc_html_e( '(e.g. 70)', 'offerquill-mao-calculator' ); ?></span></label>
							</th>
							<td><input type="number" id="default_rule" name="oqmc_settings[default_rule]"
									value="<?php echo esc_attr( $options['default_rule'] ); ?>" min="1" max="99" class="small-text" /></td>
						</tr>
						<tr>
							<th scope="row"><label for="default_arv"><?php esc_html_e( 'Default ARV ($)', 'offerquill-mao-calculator' ); ?></label></th>
							<td><input type="number" id="default_arv" name="oqmc_settings[default_arv]"
									value="<?php echo esc_attr( $options['default_arv'] ); ?>" min="0" class="medium-text" /></td>
						</tr>
						<tr>
							<th scope="row"><label for="default_rehab"><?php esc_html_e( 'Default Rehab Estimate ($)', 'offerquill-mao-calculator' ); ?></label></th>
							<td><input type="number" id="default_rehab" name="oqmc_settings[default_rehab]"
									value="<?php echo esc_attr( $options['default_rehab'] ); ?>" min="0" class="medium-text" /></td>
						</tr>
						<tr>
							<th scope="row"><label for="default_wholesale_fee"><?php esc_html_e( 'Default Wholesale Fee ($)', 'offerquill-mao-calculator' ); ?></label></th>
							<td><input type="number" id="default_wholesale_fee" name="oqmc_settings[default_wholesale_fee]"
									value="<?php echo esc_attr( $options['default_wholesale_fee'] ); ?>" min="0" class="medium-text" /></td>
						</tr>
						<tr>
							<th scope="row"><label for="show_wholesale"><?php esc_html_e( 'Show Wholesale MAO Section', 'offerquill-mao-calculator' ); ?></label></th>
							<td>
								<label class="oqmc-toggle">
									<input type="checkbox" id="show_wholesale" name="oqmc_settings[show_wholesale]"
										value="1" <?php checked( $options['show_wholesale'], '1' ); ?> />
									<span class="oqmc-toggle-slider"></span>
								</label>
								<span class="oqmc-hint oqmc-hint-inline"><?php esc_html_e( 'Show or hide the Wholesale MAO result card', 'offerquill-mao-calculator' ); ?></span>
							</td>
						</tr>
						<tr>
							<th scope="row"><label for="primary_color"><?php esc_html_e( 'Accent Color', 'offerquill-mao-calculator' ); ?></label></th>
							<td>
								<input type="color" id="primary_color" name="oqmc_settings[primary_color]"
									value="<?php echo esc_attr( $options['primary_color'] ); ?>" />
								<span class="oqmc-hint"><?php esc_html_e( 'Used for result values and highlights', 'offerquill-mao-calculator' ); ?></span>
							</td>
						</tr>
					</table>

					<?php submit_button( __( 'Save Settings', 'offerquill-mao-calculator' ) ); ?>
				</form>
			</div>

			<div class="oqmc-admin-card oqmc-admin-info">
				<h2><?php esc_html_e( 'How to Use', 'offerquill-mao-calculator' ); ?></h2>
				<p><?php esc_html_e( 'Paste this shortcode on any page or post:', 'offerquill-mao-calculator' ); ?></p>
				<div class="oqmc-shortcode-box">[oqmc_calculator]</div>

				<h3><?php esc_html_e( 'Formulas Used', 'offerquill-mao-calculator' ); ?></h3>
				<div class="oqmc-formula-box">
					<p><strong><?php esc_html_e( 'House Flipper MAO:', 'offerquill-mao-calculator' ); ?></strong><br>
						<code>(ARV x Rule%) - Rehab</code>
					</p>
					<p><strong><?php esc_html_e( 'Wholesale MAO:', 'offerquill-mao-calculator' ); ?></strong><br>
						<code>Flipper MAO - Wholesale Fee</code>
					</p>
				</div>

				<h3><?php esc_html_e( 'Compatibility', 'offerquill-mao-calculator' ); ?></h3>
				<p><?php esc_html_e( 'The shortcode works inside Gutenberg blocks, Elementor, Divi, and the classic editor.', 'offerquill-mao-calculator' ); ?></p>
			</div>

		</div>
	</div>
	<?php
}
