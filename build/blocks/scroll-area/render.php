<?php
defined( 'ABSPATH' ) || exit;
shadcn_blocks_enqueue_block_assets();

$orientation = 'horizontal' === ( $attributes['orientation'] ?? 'vertical' ) ? 'horizontal' : 'vertical';
$max_h       = max( 120, min( 1200, absint( $attributes['maxHeight'] ?? 320 ) ) );
$bordered    = ! empty( $attributes['bordered'] );
$edge_fade   = ! empty( $attributes['edgeFade'] );
$label       = (string) ( $attributes['label'] ?? __( 'Scrollable content', 'shadcn-blocks' ) );

$classes = array( 'bcx-scroll-area', 'bcx-scroll-area--' . $orientation );
if ( $bordered ) {
	$classes[] = 'bcx-scroll-area--bordered';
}
if ( $edge_fade ) {
	$classes[] = 'horizontal' === $orientation ? 'bcx-scroll-fade--x' : 'bcx-scroll-fade';
}

$style = 'vertical' === $orientation ? 'max-block-size:' . $max_h . 'px;' : '';

$wrapper = get_block_wrapper_attributes(
	array(
		'class'      => implode( ' ', $classes ),
		'style'      => $style,
		'tabindex'   => '0',
		'role'       => 'region',
		'aria-label' => $label,
	)
);
?>
<div <?php echo $wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="bcx-scroll-area__viewport">
		<?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Rendered InnerBlocks. ?>
	</div>
</div>
