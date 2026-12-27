<?php
defined( 'ABSPATH' ) || exit;
shadcn_blocks_enqueue_web_component( 'content-toggle' );

$label_a   = (string) ( $attributes['labelA'] ?? __( 'Option A', 'shadcn-blocks' ) );
$label_b   = (string) ( $attributes['labelB'] ?? __( 'Option B', 'shadcn-blocks' ) );
$badge_b   = (string) ( $attributes['badgeB'] ?? '' );
$heading_a = (string) ( $attributes['headingA'] ?? '' );
$content_a = (string) ( $attributes['contentA'] ?? '' );
$heading_b = (string) ( $attributes['headingB'] ?? '' );
$content_b = (string) ( $attributes['contentB'] ?? '' );
$default_b = ! empty( $attributes['defaultB'] );

$wrapper = get_block_wrapper_attributes(
	array(
		'class'      => 'bcx-ct',
		'data-state' => $default_b ? 'b' : 'a',
	)
);
?>
<sc-content-toggle <?php echo $wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> style="display:block;">
	<div class="bcx-ct__bar">
		<span class="bcx-ct__lbl"><?php echo esc_html( $label_a ); ?></span>
		<button type="button" class="bcx-ct__switch" role="switch" aria-checked="<?php echo $default_b ? 'true' : 'false'; ?>" aria-label="<?php echo esc_attr( $label_a . ' / ' . $label_b ); ?>" data-toggle-switch>
			<span class="bcx-ct__thumb" aria-hidden="true"></span>
		</button>
		<span class="bcx-ct__lbl"><?php echo esc_html( $label_b ); ?></span>
		<?php if ( '' !== $badge_b ) : ?>
			<span class="bcx-ct__badge"><?php echo esc_html( $badge_b ); ?></span>
		<?php endif; ?>
	</div>
	<div class="bcx-ct__pane" data-toggle-pane="a"<?php echo $default_b ? ' hidden' : ''; ?>>
		<?php if ( '' !== $heading_a ) : ?><h3 class="bcx-ct__title"><?php echo esc_html( $heading_a ); ?></h3><?php endif; ?>
		<div class="bcx-ct__body"><?php echo wp_kses_post( wpautop( $content_a ) ); ?></div>
	</div>
	<div class="bcx-ct__pane" data-toggle-pane="b"<?php echo $default_b ? '' : ' hidden'; ?>>
		<?php if ( '' !== $heading_b ) : ?><h3 class="bcx-ct__title"><?php echo esc_html( $heading_b ); ?></h3><?php endif; ?>
		<div class="bcx-ct__body"><?php echo wp_kses_post( wpautop( $content_b ) ); ?></div>
	</div>
</sc-content-toggle>
