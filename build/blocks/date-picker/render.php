<?php
/**
 * Date Picker block render callback.
 * Popover calendar single-date or date-range picker synced to ISO input.
 *
 * @package ShadcnBlocks
 */

defined( 'ABSPATH' ) || exit;

$label         = sanitize_text_field( (string) ( $attributes['label'] ?? '' ) );
$placeholder   = sanitize_text_field( (string) ( $attributes['placeholder'] ?? __( 'Select a date', 'shadcn-blocks' ) ) );
$mode          = ( 'range' === ( $attributes['mode'] ?? 'single' ) ) ? 'range' : 'single';
$field_name    = sanitize_key( (string) ( $attributes['fieldName'] ?? 'selected_date' ) );
$default_value = sanitize_text_field( (string) ( $attributes['defaultValue'] ?? '' ) );
$min_date      = preg_match( '/^\d{4}-\d{2}-\d{2}$/', (string) ( $attributes['minDate'] ?? '' ) ) ? (string) $attributes['minDate'] : '';
$max_date      = preg_match( '/^\d{4}-\d{2}-\d{2}$/', (string) ( $attributes['maxDate'] ?? '' ) ) ? (string) $attributes['maxDate'] : '';
$week_starts   = max( 0, min( 6, (int) ( $attributes['weekStartsOn'] ?? 0 ) ) );
$helper_text   = sanitize_text_field( (string) ( $attributes['helperText'] ?? '' ) );

$uid        = wp_unique_id( 'bcx-datepicker-' );
$popover_id = $uid . '-popover';

shadcn_blocks_enqueue_web_component( 'date-popover' );

$wrapper_attributes = get_block_wrapper_attributes(
	array(
		'class'               => 'bcx-datepicker',
		'data-bcx-datepicker' => '1',
		'data-mode'           => $mode,
		'data-min'            => $min_date,
		'data-max'            => $max_date,
		'data-week-start'     => (string) $week_starts,
		'data-placeholder'    => $placeholder,
		'data-locale'         => str_replace( '_', '-', get_locale() ),
	)
);
?>
<sc-date-popover <?php echo $wrapper_attributes; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php if ( '' !== $label ) : ?>
		<label class="bcx-datepicker__label" for="<?php echo esc_attr( $uid ); ?>"><?php echo esc_html( $label ); ?></label>
	<?php endif; ?>

	<button
		type="button"
		id="<?php echo esc_attr( $uid ); ?>"
		class="bcx-datepicker__trigger"
		aria-expanded="false"
		aria-haspopup="dialog"
		aria-controls="<?php echo esc_attr( $popover_id ); ?>"
	>
		<svg class="bcx-datepicker__icon" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
			<path d="M8 2v4"></path>
			<path d="M16 2v4"></path>
			<rect width="18" height="18" x="3" y="4" rx="2"></rect>
			<path d="M3 10h18"></path>
		</svg>
		<span class="bcx-datepicker__display<?php echo '' === $default_value ? ' is-placeholder' : ''; ?>">
			<?php echo esc_html( '' !== $default_value ? $default_value : $placeholder ); ?>
		</span>
	</button>

	<input
		type="hidden"
		class="bcx-datepicker__input"
		name="<?php echo esc_attr( $field_name ); ?>"
		value="<?php echo esc_attr( $default_value ); ?>"
	/>

	<div
		id="<?php echo esc_attr( $popover_id ); ?>"
		class="bcx-datepicker__popover"
		role="dialog"
		aria-label="<?php esc_attr_e( 'Choose date', 'shadcn-blocks' ); ?>"
		hidden
	>
		<div class="bcx-datepicker__nav">
			<button type="button" class="bcx-datepicker__nav-btn" data-dir="-1" aria-label="<?php esc_attr_e( 'Previous month', 'shadcn-blocks' ); ?>">
				<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-6-6 6-6"></path></svg>
			</button>
			<div class="bcx-datepicker__month" aria-live="polite"></div>
			<button type="button" class="bcx-datepicker__nav-btn" data-dir="1" aria-label="<?php esc_attr_e( 'Next month', 'shadcn-blocks' ); ?>">
				<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 18 6-6-6-6"></path></svg>
			</button>
		</div>
		<div class="bcx-datepicker__weekdays" aria-hidden="true"></div>
		<div class="bcx-datepicker__grid" role="grid"></div>
		<div class="bcx-datepicker__footer">
			<button type="button" class="bcx-datepicker__action" data-action="today"><?php esc_html_e( 'Today', 'shadcn-blocks' ); ?></button>
			<button type="button" class="bcx-datepicker__action" data-action="clear"><?php esc_html_e( 'Clear', 'shadcn-blocks' ); ?></button>
		</div>
	</div>

	<?php if ( '' !== $helper_text ) : ?>
		<p class="bcx-field-desc"><?php echo esc_html( $helper_text ); ?></p>
	<?php endif; ?>
</sc-date-popover>
