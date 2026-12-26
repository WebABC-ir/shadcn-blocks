<?php
/**
 * Combobox block render callback.
 * Searchable ARIA combobox/listbox (custom options or WP taxonomy terms).
 *
 * @package ShadcnBlocks
 */

defined( 'ABSPATH' ) || exit;

$label              = sanitize_text_field( (string) ( $attributes['label'] ?? '' ) );
$placeholder        = sanitize_text_field( (string) ( $attributes['placeholder'] ?? __( 'Select...', 'shadcn-blocks' ) ) );
$search_placeholder = sanitize_text_field( (string) ( $attributes['searchPlaceholder'] ?? __( 'Search...', 'shadcn-blocks' ) ) );
$empty_text         = sanitize_text_field( (string) ( $attributes['emptyText'] ?? __( 'No results found.', 'shadcn-blocks' ) ) );
$source             = in_array( $attributes['source'] ?? 'custom', array( 'custom', 'category', 'post_tag' ), true ) ? $attributes['source'] : 'custom';
$navigate           = ! empty( $attributes['navigateOnSelect'] );
$field_name         = sanitize_key( (string) ( $attributes['fieldName'] ?? '' ) );

$options = array();

if ( 'category' === $source || 'post_tag' === $source ) {
	$terms = get_terms(
		array(
			'taxonomy'   => $source,
			'hide_empty' => true,
			'number'     => 100,
		)
	);
	if ( is_array( $terms ) ) {
		foreach ( $terms as $term ) {
			$link = get_term_link( $term );
			$options[] = array(
				'label' => $term->name,
				'value' => $term->slug,
				'url'   => is_wp_error( $link ) ? '' : $link,
				'count' => (int) $term->count,
			);
		}
	}
} else {
	$raw_items = is_array( $attributes['items'] ?? null ) ? $attributes['items'] : array();
	foreach ( $raw_items as $item ) {
		if ( ! is_array( $item ) ) {
			continue;
		}
		$item_label = sanitize_text_field( (string) ( $item['label'] ?? '' ) );
		if ( '' === $item_label ) {
			continue;
		}
		$options[] = array(
			'label' => $item_label,
			'value' => sanitize_text_field( (string) ( $item['value'] ?? sanitize_title( $item_label ) ) ),
			'url'   => esc_url_raw( (string) ( $item['url'] ?? '' ) ),
			'count' => null,
		);
	}
}

$uid        = wp_unique_id( 'bcx-combobox-' );
$listbox_id = $uid . '-list';

shadcn_blocks_enqueue_block_assets( 'shadcn-blocks-combobox' );

$wrapper_attributes = get_block_wrapper_attributes(
	array(
		'class'              => 'bcx-combobox',
		'data-bcx-combobox'  => '1',
		'data-navigate'      => $navigate ? 'true' : 'false',
	)
);
?>
<div <?php echo $wrapper_attributes; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php if ( '' !== $label ) : ?>
		<label class="bcx-combobox__label" for="<?php echo esc_attr( $uid ); ?>"><?php echo esc_html( $label ); ?></label>
	<?php endif; ?>

	<button
		type="button"
		id="<?php echo esc_attr( $uid ); ?>"
		class="bcx-combobox__trigger"
		role="combobox"
		aria-expanded="false"
		aria-haspopup="listbox"
		aria-controls="<?php echo esc_attr( $listbox_id ); ?>"
		data-placeholder="<?php echo esc_attr( $placeholder ); ?>"
	>
		<span class="bcx-combobox__value"><?php echo esc_html( $placeholder ); ?></span>
		<svg class="bcx-combobox__chevrons" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
			<path d="m7 15 5 5 5-5"></path>
			<path d="m7 9 5-5 5 5"></path>
		</svg>
	</button>

	<?php if ( '' !== $field_name ) : ?>
		<input type="hidden" name="<?php echo esc_attr( $field_name ); ?>" class="bcx-combobox__hidden" value="" />
	<?php endif; ?>

	<div class="bcx-combobox__popover" hidden>
		<div class="bcx-combobox__search-wrap">
			<svg class="bcx-combobox__search-icon" viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
				<circle cx="11" cy="11" r="8"></circle>
				<path d="m21 21-4.3-4.3"></path>
			</svg>
			<input
				type="search"
				class="bcx-combobox__search"
				placeholder="<?php echo esc_attr( $search_placeholder ); ?>"
				aria-label="<?php echo esc_attr( $search_placeholder ); ?>"
				autocomplete="off"
			/>
		</div>

		<ul
			id="<?php echo esc_attr( $listbox_id ); ?>"
			class="bcx-combobox__list"
			role="listbox"
			tabindex="-1"
		>
			<?php foreach ( $options as $idx => $opt ) : ?>
				<li
					id="<?php echo esc_attr( $uid . '-opt-' . $idx ); ?>"
					class="bcx-combobox__option"
					role="option"
					aria-selected="false"
					tabindex="-1"
					data-value="<?php echo esc_attr( $opt['value'] ); ?>"
					data-label="<?php echo esc_attr( $opt['label'] ); ?>"
					<?php if ( '' !== $opt['url'] ) : ?>
						data-url="<?php echo esc_url( $opt['url'] ); ?>"
					<?php endif; ?>
				>
					<svg class="bcx-combobox__check" viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
						<path d="M20 6 9 17l-5-5"></path>
					</svg>
					<span class="bcx-combobox__option-label"><?php echo esc_html( $opt['label'] ); ?></span>
					<?php if ( null !== $opt['count'] ) : ?>
						<span class="bcx-combobox__option-count"><?php echo esc_html( (string) $opt['count'] ); ?></span>
					<?php endif; ?>
				</li>
			<?php endforeach; ?>
		</ul>
		<div class="bcx-combobox__empty" hidden><?php echo esc_html( $empty_text ); ?></div>
	</div>
</div>
