<?php
defined( 'ABSPATH' ) || exit;

$dismissible = ! empty( $attributes['dismissible'] );
if ( $dismissible ) {
	shadcn_blocks_enqueue_block_assets( 'shadcn-blocks-announcement-bar' );
} else {
	shadcn_blocks_enqueue_block_assets();
}

$variant = in_array( $attributes['variant'] ?? 'primary', array( 'primary', 'secondary', 'destructive' ), true ) ? $attributes['variant'] : 'primary';
$uid     = sanitize_key( (string) ( $attributes['uid'] ?? 'promo-1' ) );
$wrap    = array(
	'class' => 'bcx-announce bcx-announce--' . $variant,
	'role'  => 'region',
	'aria-label' => __( 'Announcement', 'shadcn-blocks' ),
);
if ( $dismissible ) {
	$wrap['data-dismiss-key'] = 'bcx_ann_' . $uid;
}
?>
<div <?php echo get_block_wrapper_attributes( $wrap ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php if ( ! empty( $attributes['badge'] ) ) : ?>
		<span class="bcx-badge bcx-badge--secondary"><?php echo esc_html( (string) $attributes['badge'] ); ?></span>
	<?php endif; ?>
	<span><?php echo esc_html( (string) ( $attributes['message'] ?? '' ) ); ?></span>
	<?php if ( ! empty( $attributes['ctaLabel'] ) && ! empty( $attributes['ctaUrl'] ) ) : ?>
		<a class="bcx-announce__cta" href="<?php echo esc_url( (string) $attributes['ctaUrl'] ); ?>"><?php echo esc_html( (string) $attributes['ctaLabel'] ); ?></a>
	<?php endif; ?>
	<?php if ( $dismissible ) : ?>
		<button type="button" class="bcx-announce__close" data-bcx-announce-close aria-label="<?php esc_attr_e( 'Dismiss announcement', 'shadcn-blocks' ); ?>">&times;</button>
	<?php endif; ?>
</div>
