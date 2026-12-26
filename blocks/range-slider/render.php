<?php
/**
 * Range Slider block render callback.
 * Shadcn single or dual-thumb range input with optional WooCommerce price filter submission.
 *
 * @package ShadcnBlocks
 */

defined( 'ABSPATH' ) || exit;

$label           = sanitize_text_field( (string) ( $attributes['label'] ?? '' ) );
$description     = sanitize_text_field( (string) ( $attributes['description'] ?? '' ) );
$mode            = ( 'range' === ( $attributes['mode'] ?? 'single' ) ) ? 'range' : 'single';
$min             = (float) ( $attributes['min'] ?? 0 );
$max             = (float) ( $attributes['max'] ?? 100 );
if ( $max <= $min ) {
	$max = $min + 100;
}
$step            = max( 0.01, (float) ( $attributes['step'] ?? 1 ) );
$val_min         = max( $min, min( $max, (float) ( $attributes['value'] ?? $min ) ) );
$val_max         = max( $val_min, min( $max, (float) ( $attributes['valueMax'] ?? $max ) ) );
$prefix          = sanitize_text_field( (string) ( $attributes['prefix'] ?? '' ) );
$suffix          = sanitize_text_field( (string) ( $attributes['suffix'] ?? '' ) );
$field_name      = sanitize_key( (string) ( $attributes['fieldName'] ?? 'range_value' ) );
$wc_price_filter = ! empty( $attributes['wcPriceFilter'] );
$apply_label     = sanitize_text_field( (string) ( $attributes['applyLabel'] ?? __( 'Apply Filter', 'shadcn-blocks' ) ) );

if ( $wc_price_filter ) {
	$mode = 'range';
	if ( isset( $_GET['min_price'] ) && is_numeric( $_GET['min_price'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$val_min = max( $min, min( $max, (float) $_GET['min_price'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	}
	if ( isset( $_GET['max_price'] ) && is_numeric( $_GET['max_price'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$val_max = max( $val_min, min( $max, (float) $_GET['max_price'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	}
}

$span    = $max - $min;
$pct_min = ( 'range' === $mode ) ? ( ( $val_min - $min ) / $span ) * 100 : 0;
$pct_max = ( 'range' === $mode ) ? ( ( $val_max - $min ) / $span ) * 100 : ( ( $val_min - $min ) / $span ) * 100;

$uid = wp_unique_id( 'bcx-rslider-' );
shadcn_blocks_enqueue_block_assets( 'shadcn-blocks-range-slider' );

$fmt = static function ( float $n ) use ( $prefix, $suffix ): string {
	$s = ( floor( $n ) === $n ) ? (string) (int) $n : rtrim( rtrim( number_format( $n, 2, '.', '' ), '0' ), '.' );
	return $prefix . $s . $suffix;
};

$wrapper_attributes = get_block_wrapper_attributes(
	array(
		'class'                => 'bcx-rslider bcx-rslider--' . $mode,
		'data-bcx-rslider'     => $mode,
		'data-min'             => (string) $min,
		'data-max'             => (string) $max,
		'data-step'            => (string) $step,
		'data-prefix'          => $prefix,
		'data-suffix'          => $suffix,
		'data-wc-price-filter' => $wc_price_filter ? '1' : '0',
		'style'                => sprintf( '--bcx-rs-start:%.2f%%;--bcx-rs-end:%.2f%%;', $pct_min, $pct_max ),
	)
);
?>
<div <?php echo $wrapper_attributes; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="bcx-rslider__header">
		<?php if ( '' !== $label ) : ?>
			<label class="bcx-rslider__label" for="<?php echo esc_attr( $uid . '-min' ); ?>"><?php echo esc_html( $label ); ?></label>
		<?php endif; ?>
		<output class="bcx-rslider__output" for="<?php echo esc_attr( $uid . '-min' . ( 'range' === $mode ? ' ' . $uid . '-max' : '' ) ); ?>">
			<?php
			if ( 'range' === $mode ) {
				echo esc_html( $fmt( $val_min ) . ' – ' . $fmt( $val_max ) );
			} else {
				echo esc_html( $fmt( $val_min ) );
			}
			?>
		</output>
	</div>

	<div class="bcx-rslider__track-wrap">
		<div class="bcx-rslider__track" aria-hidden="true">
			<div class="bcx-rslider__fill"></div>
		</div>
		<input
			type="range"
			id="<?php echo esc_attr( $uid . '-min' ); ?>"
			class="bcx-rslider__input bcx-rslider__input--min"
			name="<?php echo esc_attr( $wc_price_filter ? 'min_price' : ( 'range' === $mode ? $field_name . '_min' : $field_name ) ); ?>"
			min="<?php echo esc_attr( (string) $min ); ?>"
			max="<?php echo esc_attr( (string) $max ); ?>"
			step="<?php echo esc_attr( (string) $step ); ?>"
			value="<?php echo esc_attr( (string) $val_min ); ?>"
			aria-label="<?php echo esc_attr( '' !== $label ? $label . ( 'range' === $mode ? ' ' . __( 'minimum', 'shadcn-blocks' ) : '' ) : __( 'Value', 'shadcn-blocks' ) ); ?>"
		/>
		<?php if ( 'range' === $mode ) : ?>
			<input
				type="range"
				id="<?php echo esc_attr( $uid . '-max' ); ?>"
				class="bcx-rslider__input bcx-rslider__input--max"
				name="<?php echo esc_attr( $wc_price_filter ? 'max_price' : $field_name . '_max' ); ?>"
				min="<?php echo esc_attr( (string) $min ); ?>"
				max="<?php echo esc_attr( (string) $max ); ?>"
				step="<?php echo esc_attr( (string) $step ); ?>"
				value="<?php echo esc_attr( (string) $val_max ); ?>"
				aria-label="<?php echo esc_attr( '' !== $label ? $label . ' ' . __( 'maximum', 'shadcn-blocks' ) : __( 'Maximum value', 'shadcn-blocks' ) ); ?>"
			/>
		<?php endif; ?>
	</div>

	<div class="bcx-rslider__bounds">
		<span><?php echo esc_html( $fmt( $min ) ); ?></span>
		<span><?php echo esc_html( $fmt( $max ) ); ?></span>
	</div>

	<?php if ( '' !== $description ) : ?>
		<p class="bcx-field-desc"><?php echo esc_html( $description ); ?></p>
	<?php endif; ?>

	<?php if ( $wc_price_filter ) : ?>
		<div class="bcx-rslider__actions">
			<button type="button" class="bcx-btn bcx-btn--sm" data-bcx-rs-apply><?php echo esc_html( $apply_label ); ?></button>
		</div>
	<?php endif; ?>
</div>
