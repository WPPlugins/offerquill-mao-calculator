<?php
/**
 * [oqmc_calculator] shortcode.
 *
 * @package OQMC_Calculator
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_shortcode( 'oqmc_calculator', 'oqmc_render_calculator' );

/**
 * Render the calculator.
 *
 * @return string
 */
function oqmc_render_calculator() {
	wp_enqueue_style( 'oqmc-style' );
	wp_enqueue_script( 'oqmc-script' );

	$options = oqmc_get_settings();
	$uid     = wp_unique_id( 'oqmc-' );
	$show_ws = ( '1' === (string) $options['show_wholesale'] );
	$color   = sanitize_hex_color( $options['primary_color'] );
	if ( ! $color ) {
		$color = '#0d9488';
	}

	ob_start();
	?>
	<div class="oqmc-wrap" style="--oqmc-primary: <?php echo esc_attr( $color ); ?>">
		<div class="oqmc-header">
			<h2 class="oqmc-title"><?php echo esc_html( $options['calc_title'] ); ?></h2>
			<p class="oqmc-subtitle"><?php echo esc_html( $options['calc_subtitle'] ); ?></p>
		</div>

		<div class="oqmc-card">

			<div class="oqmc-field">
				<label class="oqmc-label" for="<?php echo esc_attr( $uid ); ?>-rule"><?php esc_html_e( 'Rule %', 'offerquill-mao-calculator' ); ?></label>
				<div class="oqmc-stepper">
					<button type="button" class="oqmc-step-btn oqmc-rule-minus" aria-label="<?php esc_attr_e( 'Decrease', 'offerquill-mao-calculator' ); ?>">
						<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
							<path d="M5 12h14"></path>
						</svg>
					</button>
					<input type="number" id="<?php echo esc_attr( $uid ); ?>-rule" class="oqmc-input oqmc-input-center oqmc-rule"
						value="<?php echo esc_attr( $options['default_rule'] ); ?>"
						min="1" max="99" step="5" />
					<button type="button" class="oqmc-step-btn oqmc-rule-plus" aria-label="<?php esc_attr_e( 'Increase', 'offerquill-mao-calculator' ); ?>">
						<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
							<path d="M5 12h14"></path>
							<path d="M12 5v14"></path>
						</svg>
					</button>
				</div>
			</div>

			<div class="oqmc-field">
				<label class="oqmc-label" for="<?php echo esc_attr( $uid ); ?>-arv"><?php esc_html_e( 'ARV (After Repair Value)', 'offerquill-mao-calculator' ); ?></label>
				<div class="oqmc-input-wrap">
					<span class="oqmc-prefix">$</span>
					<input type="number" id="<?php echo esc_attr( $uid ); ?>-arv" class="oqmc-input oqmc-arv"
						value="<?php echo esc_attr( $options['default_arv'] ); ?>" min="0" />
				</div>
			</div>

			<div class="oqmc-field">
				<label class="oqmc-label" for="<?php echo esc_attr( $uid ); ?>-rehab"><?php esc_html_e( 'Rehab Estimate', 'offerquill-mao-calculator' ); ?></label>
				<div class="oqmc-input-wrap">
					<span class="oqmc-prefix">$</span>
					<input type="number" id="<?php echo esc_attr( $uid ); ?>-rehab" class="oqmc-input oqmc-rehab"
						value="<?php echo esc_attr( $options['default_rehab'] ); ?>" min="0" />
				</div>
			</div>

			<div class="oqmc-divider"></div>

			<div class="oqmc-result-card">
				<span class="oqmc-result-label"><?php esc_html_e( 'House Flipper MAO', 'offerquill-mao-calculator' ); ?></span>
				<span class="oqmc-result-value oqmc-flipper-result" aria-live="polite">$0</span>
			</div>

			<?php if ( $show_ws ) : ?>
				<div class="oqmc-field oqmc-ws-section">
					<label class="oqmc-label" for="<?php echo esc_attr( $uid ); ?>-ws-fee"><?php esc_html_e( 'Wholesale Fee', 'offerquill-mao-calculator' ); ?></label>
					<div class="oqmc-input-wrap">
						<span class="oqmc-prefix">$</span>
						<input type="number" id="<?php echo esc_attr( $uid ); ?>-ws-fee" class="oqmc-input oqmc-ws-fee"
							value="<?php echo esc_attr( $options['default_wholesale_fee'] ); ?>" min="0" />
					</div>
				</div>

				<div class="oqmc-divider"></div>

				<div class="oqmc-result-card oqmc-result-card--secondary oqmc-ws-card">
					<span class="oqmc-result-label"><?php esc_html_e( 'Wholesale MAO', 'offerquill-mao-calculator' ); ?></span>
					<span class="oqmc-result-value oqmc-ws-result" aria-live="polite">$0</span>
				</div>
			<?php endif; ?>

		</div>
	</div>
	<?php
	return ob_get_clean();
}
