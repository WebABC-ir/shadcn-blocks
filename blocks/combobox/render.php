<?php
/**
 * Combobox block render callback.
 * Searchable ARIA combobox powered by `@ui-sdk/web/combobox` (custom options or WP taxonomy terms).
 *
 * @package ShadcnBlocks
 */

defined( 'ABSPATH' ) || exit;

$label              = sanitize_text_field( (string) ( $attributes['label'] ?? '' ) );
$placeholder        = sanitize_text_field( (string) ( $attributes['placeholder'] ?? __( 'Select...', 'shadcn-blocks' ) ) );
$search_placeholder = sanitize_text_field( (string) ( $attributes['searchPlaceholder'] ?? __( 'Search...', 'shadcn-blocks' ) ) );
$empty_text         = sanitize_text_field( (string) ( $attributes['emptyText'] ?? __( 'No results found.', 'shadcn-blocks' ) ) );
$source             = in_array( $attributes['source'] ?? 'custom', array( 'custom', 'category', 'post_tag' ), true ) ? (string) $attributes['source'] : 'custom';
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
			$link      = get_term_link( $term );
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

$uid = wp_unique_id( 'bcx-combobox-' );

shadcn_blocks_enqueue_web_component( 'combobox' );

$wrapper_attributes = get_block_wrapper_attributes(
	array(
		'class'         => 'bcx-combobox',
		'data-navigate' => $navigate ? 'true' : 'false',
	)
);
?>
<div <?php echo $wrapper_attributes; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php if ( '' !== $label ) : ?>
		<label class="bcx-combobox__label" for="<?php echo esc_attr( $uid ); ?>"><?php echo esc_html( $label ); ?></label>
	<?php endif; ?>

	<ui-combobox<?php echo '' !== $field_name ? ' name="' . esc_attr( $field_name ) . '"' : ''; ?>>
		<ui-combobox-input>
			<input
				id="<?php echo esc_attr( $uid ); ?>"
				type="text"
				class="bcx-combobox__trigger"
				placeholder="<?php echo esc_attr( '' !== $search_placeholder ? $search_placeholder : $placeholder ); ?>"
				autocomplete="off"
			/>
		</ui-combobox-input>

		<ui-combobox-content class="bcx-combobox__popover" hidden>
			<?php foreach ( $options as $opt ) : ?>
				<ui-combobox-item
					class="bcx-combobox__option"
					value="<?php echo esc_attr( $opt['value'] ); ?>"
					<?php if ( '' !== $opt['url'] ) : ?>
						data-url="<?php echo esc_url( $opt['url'] ); ?>"
					<?php endif; ?>
				>
					<span class="bcx-combobox__option-label"><?php echo esc_html( $opt['label'] ); ?></span>
					<?php if ( null !== $opt['count'] ) : ?>
						<span class="bcx-combobox__option-count"><?php echo esc_html( (string) $opt['count'] ); ?></span>
					<?php endif; ?>
				</ui-combobox-item>
			<?php endforeach; ?>
			<ui-combobox-empty class="bcx-combobox__empty"><?php echo esc_html( $empty_text ); ?></ui-combobox-empty>
		</ui-combobox-content>
	</ui-combobox>
</div>
