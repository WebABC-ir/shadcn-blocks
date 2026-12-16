<?php
defined( 'ABSPATH' ) || exit;

shadcn_blocks_enqueue_block_assets( 'shadcn-blocks-toast' );

$pos       = in_array( $attributes['position'] ?? 'bottom-end', array( 'bottom-end', 'bottom-start', 'top-end', 'top-start' ), true ) ? $attributes['position'] : 'bottom-end';
$duration  = max( 0, absint( $attributes['durationMs'] ?? 4500 ) );
$auto      = ! empty( $attributes['autoShow'] );
$trigger   = (string) ( $attributes['triggerLabel'] ?? __( 'Show Toast', 'shadcn-blocks' ) );
$title     = (string) ( $attributes['title'] ?? '' );
$desc      = (string) ( $attributes['description'] ?? '' );
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => 'bcx-toast-wrap' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php if ( ! $auto ) : ?>
		<button type="button" class="bcx-btn bcx-btn--outline" data-bcx-toast-trigger><?php echo esc_html( $trigger ); ?></button>
	<?php endif; ?>
	<template data-position="<?php echo esc_attr( $pos ); ?>" data-duration="<?php echo esc_attr( (string) $duration ); ?>"<?php echo $auto ? ' data-bcx-toast-auto="1"' : ''; ?>>
		<div class="bcx-toast">
			<div>
				<?php if ( '' !== $title ) : ?>
					<strong style="display:block;font-size:0.875rem;"><?php echo esc_html( $title ); ?></strong>
				<?php endif; ?>
				<?php if ( '' !== $desc ) : ?>
					<div style="font-size:0.8125rem;color:var(--muted-foreground);margin-block-start:0.15rem;"><?php echo esc_html( $desc ); ?></div>
				<?php endif; ?>
			</div>
			<button type="button" class="bcx-btn bcx-btn--ghost bcx-btn--sm" data-bcx-toast-close aria-label="<?php esc_attr_e( 'Dismiss', 'shadcn-blocks' ); ?>">&times;</button>
		</div>
	</template>
</div>
