<?php
defined( 'ABSPATH' ) || exit;

shadcn_blocks_enqueue_block_assets( 'shadcn-blocks-popup' );

$trig   = in_array( $attributes['triggerType'] ?? 'click', array( 'click', 'delay', 'scroll', 'exit' ), true ) ? $attributes['triggerType'] : 'click';
$lbl    = (string) ( $attributes['buttonLabel'] ?? __( 'Open', 'shadcn-blocks' ) );
$title  = (string) ( $attributes['title'] ?? '' );
$desc   = (string) ( $attributes['description'] ?? '' );
$delay  = max( 0, absint( $attributes['delayMs'] ?? 3000 ) );
$scroll = max( 5, min( 100, absint( $attributes['scrollPct'] ?? 50 ) ) );
$cap    = max( 0, absint( $attributes['frequencyHours'] ?? 24 ) );
$mw     = sanitize_text_field( (string) ( $attributes['maxWidth'] ?? '32rem' ) );
$uid    = wp_unique_id( 'pop-' );
?>
<div <?php echo get_block_wrapper_attributes( array(
	'class'          => 'bcx-popup-wrap',
	'data-uid'       => $uid,
	'data-trigger'   => $trig,
	'data-delay'     => (string) $delay,
	'data-scroll'    => (string) $scroll,
	'data-cap-hours' => (string) $cap,
) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php if ( 'click' === $trig ) : ?>
		<button type="button" class="bcx-btn" data-bcx-popup-open><?php echo esc_html( $lbl ); ?></button>
	<?php endif; ?>
	<dialog class="bcx-dialog" style="width:min(calc(100vw - 2rem),<?php echo esc_attr( $mw ); ?>);padding:1.5rem;">
		<div style="display:flex;justify-content:space-between;align-items:flex-start;gap:1rem;margin-block-end:1rem;">
			<div>
				<?php if ( '' !== $title ) : ?>
					<h2 style="margin:0;font-size:1.125rem;font-weight:600;"><?php echo esc_html( $title ); ?></h2>
				<?php endif; ?>
				<?php if ( '' !== $desc ) : ?>
					<p style="margin:0.25rem 0 0;font-size:0.875rem;color:var(--muted-foreground);"><?php echo esc_html( $desc ); ?></p>
				<?php endif; ?>
			</div>
			<button type="button" class="bcx-btn bcx-btn--ghost bcx-btn--sm" data-bcx-popup-close aria-label="<?php esc_attr_e( 'Close', 'shadcn-blocks' ); ?>">&times;</button>
		</div>
		<div><?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
	</dialog>
</div>
