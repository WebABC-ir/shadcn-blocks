<?php
defined( 'ABSPATH' ) || exit;
$code = (string) ( $attributes['code'] ?? '' );
if ( '' !== $code ) {
	shadcn_blocks_enqueue_block_assets( 'shadcn-blocks-code-copy' );
} else {
	shadcn_blocks_enqueue_block_assets();
}

$badge     = (string) ( $attributes['badge'] ?? '' );
$title     = (string) ( $attributes['title'] ?? '' );
$desc      = (string) ( $attributes['description'] ?? '' );
$expiry    = (string) ( $attributes['expiry'] ?? '' );
$cta_label = (string) ( $attributes['ctaLabel'] ?? '' );
$cta_url   = (string) ( $attributes['ctaUrl'] ?? '' );

$wrapper = get_block_wrapper_attributes( array( 'class' => 'bcx-coupon' ) );
?>
<div <?php echo $wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="bcx-coupon__main">
		<?php if ( '' !== $badge ) : ?><span class="bcx-coupon__badge"><?php echo esc_html( $badge ); ?></span><?php endif; ?>
		<?php if ( '' !== $title ) : ?><h3 class="bcx-coupon__title"><?php echo esc_html( $title ); ?></h3><?php endif; ?>
		<?php if ( '' !== $desc ) : ?><p class="bcx-coupon__desc"><?php echo esc_html( $desc ); ?></p><?php endif; ?>
		<?php if ( '' !== $expiry ) : ?><span class="bcx-coupon__exp"><?php echo esc_html( $expiry ); ?></span><?php endif; ?>
	</div>
	<div class="bcx-coupon__side">
		<?php if ( '' !== $code ) : ?>
			<button type="button" class="bcx-coupon__code" data-bcx-copy-code data-bcx-copy-text="<?php echo esc_attr( $code ); ?>" data-copied="<?php esc_attr_e( 'Copied!', 'shadcn-blocks' ); ?>">
				<?php echo esc_html( $code ); ?>
			</button>
		<?php endif; ?>
		<?php if ( '' !== $cta_label && '' !== $cta_url ) : ?>
			<a class="bcx-coupon__cta" href="<?php echo esc_url( $cta_url ); ?>"><?php echo esc_html( $cta_label ); ?></a>
		<?php endif; ?>
	</div>
</div>
