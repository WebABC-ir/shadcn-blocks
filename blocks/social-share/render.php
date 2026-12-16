<?php
defined( 'ABSPATH' ) || exit;

$show_copy = ! empty( $attributes['showCopy'] );
if ( $show_copy ) {
	shadcn_blocks_enqueue_block_assets( 'shadcn-blocks-copy-link' );
} else {
	shadcn_blocks_enqueue_block_assets();
}

$url   = get_permalink() ?: home_url( '/' );
$title = get_the_title() ?: get_bloginfo( 'name' );
$label = (string) ( $attributes['label'] ?? '' );

$links = array(
	'X'        => 'https://twitter.com/intent/tweet?url=' . rawurlencode( $url ) . '&text=' . rawurlencode( $title ),
	'LinkedIn' => 'https://www.linkedin.com/sharing/share-offsite/?url=' . rawurlencode( $url ),
	'Facebook' => 'https://www.facebook.com/sharer/sharer.php?u=' . rawurlencode( $url ),
	'WhatsApp' => 'https://wa.me/?text=' . rawurlencode( $title . ' ' . $url ),
	'Email'    => 'mailto:?subject=' . rawurlencode( $title ) . '&body=' . rawurlencode( $url ),
);
?>
<div <?php echo get_block_wrapper_attributes( array( 'style' => 'display:flex;align-items:center;gap:0.5rem;flex-wrap:wrap;' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php if ( '' !== $label ) : ?>
		<span style="font-size:0.875rem;font-weight:500;"><?php echo esc_html( $label ); ?></span>
	<?php endif; ?>
	<?php foreach ( $links as $net => $href ) : ?>
		<a class="bcx-btn bcx-btn--outline bcx-btn--sm" href="<?php echo esc_url( $href ); ?>" target="_blank" rel="noopener noreferrer">
			<?php echo esc_html( $net ); ?>
		</a>
	<?php endforeach; ?>
	<?php if ( $show_copy ) : ?>
		<button type="button" class="bcx-btn bcx-btn--secondary bcx-btn--sm" data-bcx-copy-url="<?php echo esc_url( $url ); ?>" data-copied-label="<?php esc_attr_e( 'Copied!', 'shadcn-blocks' ); ?>">
			<?php echo shadcn_blocks_get_svg_icon( 'copy', array( 'size' => 14 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<span><?php esc_html_e( 'Copy Link', 'shadcn-blocks' ); ?></span>
		</button>
	<?php endif; ?>
</div>
