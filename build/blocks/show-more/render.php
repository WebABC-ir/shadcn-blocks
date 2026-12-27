<?php
defined( 'ABSPATH' ) || exit;

shadcn_blocks_enqueue_web_component( 'show-more' );

$height  = max( 60, absint( $attributes['collapsedHeight'] ?? 160 ) );
$more    = (string) ( $attributes['moreLabel'] ?? __( 'Show more', 'shadcn-blocks' ) );
$less    = (string) ( $attributes['lessLabel'] ?? __( 'Show less', 'shadcn-blocks' ) );
$fade    = ! empty( $attributes['fadeMask'] );
$body_id = wp_unique_id( 'bcx-more-' );
?>
<sc-show-more <?php echo get_block_wrapper_attributes( array( 'class' => 'bcx-show-more', 'data-collapsed-h' => (string) $height ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div id="<?php echo esc_attr( $body_id ); ?>" class="bcx-show-more__body" style="max-height:<?php echo esc_attr( (string) $height ); ?>px;">
		<?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		<?php if ( $fade ) : ?>
			<div class="bcx-show-more__fade" aria-hidden="true"></div>
		<?php endif; ?>
	</div>
	<div style="margin-block-start:0.75rem;">
		<button type="button" class="bcx-btn bcx-btn--outline bcx-btn--sm" data-toggle data-more-label="<?php echo esc_attr( $more ); ?>" data-less-label="<?php echo esc_attr( $less ); ?>" aria-expanded="false" aria-controls="<?php echo esc_attr( $body_id ); ?>">
			<?php echo esc_html( $more ); ?>
		</button>
	</div>
</sc-show-more>
