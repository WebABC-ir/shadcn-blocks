<?php
defined( 'ABSPATH' ) || exit;

shadcn_blocks_enqueue_block_assets();

$items      = is_array( $attributes['items'] ?? null ) ? $attributes['items'] : array();
$exclusive  = ! empty( $attributes['exclusive'] );
$first_open = ! empty( $attributes['firstOpen'] );
$faq_schema = ! empty( $attributes['faqSchema'] );
$group_name = $exclusive ? wp_unique_id( 'bcx-acc-' ) : '';

if ( empty( $items ) ) {
	return;
}

$wrapper = get_block_wrapper_attributes( array( 'class' => 'bcx-accordion' ) );
$schema_entities = array();
?>
<div <?php echo $wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php foreach ( $items as $idx => $item ) : ?>
		<?php
		$q = trim( (string) ( $item['question'] ?? '' ) );
		$a = trim( (string) ( $item['answer'] ?? '' ) );
		if ( '' === $q ) {
			continue;
		}
		if ( $faq_schema && '' !== $a ) {
			$schema_entities[] = array(
				'@type'          => 'Question',
				'name'           => wp_strip_all_tags( $q ),
				'acceptedAnswer' => array(
					'@type' => 'Answer',
					'text'  => wp_strip_all_tags( $a ),
				),
			);
		}
		?>
		<details class="bcx-accordion__item"<?php echo '' !== $group_name ? ' name="' . esc_attr( $group_name ) . '"' : ''; ?><?php echo ( 0 === $idx && $first_open ) ? ' open' : ''; ?>>
			<summary class="bcx-accordion__trigger">
				<span><?php echo esc_html( $q ); ?></span>
				<span class="bcx-accordion__chevron" aria-hidden="true"></span>
			</summary>
			<div class="bcx-accordion__content"><?php echo wp_kses_post( wpautop( $a ) ); ?></div>
		</details>
	<?php endforeach; ?>
</div>
<?php if ( $faq_schema && ! empty( $schema_entities ) ) : ?>
	<script type="application/ld+json"><?php echo wp_json_encode( array( '@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => $schema_entities ), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ); ?></script>
<?php endif; ?>
