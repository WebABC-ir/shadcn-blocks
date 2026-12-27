<?php
defined( 'ABSPATH' ) || exit;

shadcn_blocks_enqueue_web_component( 'toast-trigger' );

$pos      = in_array( $attributes['position'] ?? 'bottom-end', array( 'bottom-end', 'bottom-start', 'top-end', 'top-start' ), true ) ? $attributes['position'] : 'bottom-end';
$duration = max( 0, absint( $attributes['durationMs'] ?? 4500 ) );
$auto     = ! empty( $attributes['autoShow'] );
$trigger  = (string) ( $attributes['triggerLabel'] ?? __( 'Show Toast', 'shadcn-blocks' ) );
$title    = (string) ( $attributes['title'] ?? '' );
$desc     = (string) ( $attributes['description'] ?? '' );
$attrs    = array(
	'class'    => 'bcx-toast-wrap',
	'position' => $pos,
	'duration' => (string) $duration,
);
if ( $auto ) {
	$attrs['auto'] = '';
}
?>
<sc-toast-trigger <?php echo get_block_wrapper_attributes( $attrs ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php if ( ! $auto ) : ?>
		<button type="button" class="bcx-btn bcx-btn--outline" data-toast-trigger><?php echo esc_html( $trigger ); ?></button>
	<?php endif; ?>
	<template>
		<div class="bcx-toast">
			<div>
				<?php if ( '' !== $title ) : ?>
					<strong style="display:block;font-size:0.875rem;"><?php echo esc_html( $title ); ?></strong>
				<?php endif; ?>
				<?php if ( '' !== $desc ) : ?>
					<div style="font-size:0.8125rem;color:var(--muted-foreground);margin-block-start:0.15rem;"><?php echo esc_html( $desc ); ?></div>
				<?php endif; ?>
			</div>
			<button type="button" class="bcx-btn bcx-btn--ghost bcx-btn--sm" data-toast-close aria-label="<?php esc_attr_e( 'Dismiss', 'shadcn-blocks' ); ?>">&times;</button>
		</div>
	</template>
</sc-toast-trigger>
