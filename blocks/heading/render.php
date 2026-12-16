<?php
defined( 'ABSPATH' ) || exit;

$typed_raw = trim( (string) ( $attributes['typedWords'] ?? '' ) );
$words     = '' !== $typed_raw ? array_values( array_filter( array_map( 'trim', explode( ',', $typed_raw ) ) ) ) : array();

if ( count( $words ) > 1 ) {
	shadcn_blocks_enqueue_block_assets( 'shadcn-blocks-typed' );
} else {
	shadcn_blocks_enqueue_block_assets();
}

$allowed_tags = array( 'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'p', 'div' );
$tag          = in_array( $attributes['tag'] ?? 'h2', $allowed_tags, true ) ? $attributes['tag'] : 'h2';
$size         = in_array( $attributes['size'] ?? 'lg', array( 'sm', 'md', 'lg', 'xl' ), true ) ? $attributes['size'] : 'lg';
$align        = in_array( $attributes['align'] ?? 'start', array( 'start', 'center', 'end' ), true ) ? $attributes['align'] : 'start';
$eyebrow      = (string) ( $attributes['eyebrow'] ?? '' );
$text         = (string) ( $attributes['text'] ?? '' );

if ( ! empty( $attributes['dynamicSource'] ) && 'none' !== $attributes['dynamicSource'] && ! empty( $attributes['dynamicKey'] ) && function_exists( 'shadcn_blocks_resolve_dynamic_field' ) ) {
	$dyn = shadcn_blocks_resolve_dynamic_field( (string) $attributes['dynamicSource'], (string) $attributes['dynamicKey'] );
	if ( '' !== $dyn ) {
		$text = $dyn;
	}
}

$h_cls = 'bcx-heading bcx-heading--' . $size . ( ! empty( $attributes['gradient'] ) ? ' bcx-heading--gradient' : '' );
$align_items = 'center' === $align ? 'center' : ( 'end' === $align ? 'flex-end' : 'flex-start' );
$wrap_style  = sprintf( 'text-align:%s;align-items:%s;', esc_attr( $align ), esc_attr( $align_items ) );
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => 'bcx-heading-wrap', 'style' => $wrap_style ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php if ( '' !== $eyebrow ) : ?>
		<span class="bcx-eyebrow"><?php echo esc_html( $eyebrow ); ?></span>
	<?php endif; ?>
	<<?php echo tag_escape( $tag ); ?> class="<?php echo esc_attr( $h_cls ); ?>">
		<?php echo wp_kses_post( $text ); ?>
		<?php if ( count( $words ) > 1 ) : ?>
			<span data-bcx-typed="<?php echo esc_attr( (string) wp_json_encode( $words ) ); ?>"><?php echo esc_html( $words[0] ); ?></span><span class="bcx-typed-cursor" aria-hidden="true"></span>
		<?php endif; ?>
	</<?php echo tag_escape( $tag ); ?>>
</div>
