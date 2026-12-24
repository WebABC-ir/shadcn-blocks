<?php
defined( 'ABSPATH' ) || exit;
shadcn_blocks_enqueue_block_assets();

$buttons      = is_array( $attributes['buttons'] ?? null ) ? $attributes['buttons'] : array();
$align        = in_array( $attributes['align'] ?? 'start', array( 'start', 'center', 'end' ), true ) ? (string) $attributes['align'] : 'start';
$size         = in_array( $attributes['size'] ?? 'md', array( 'sm', 'md', 'lg' ), true ) ? (string) $attributes['size'] : 'md';
$show_divider = ! empty( $attributes['showDivider'] );
$divider_text = (string) ( $attributes['dividerText'] ?? 'OR' );
$variants     = array( 'default', 'secondary', 'outline', 'ghost', 'destructive', 'link' );

if ( empty( $buttons ) ) {
	return;
}

$wrapper = get_block_wrapper_attributes(
	array(
		'class' => 'bcx-btngrp bcx-btngrp--' . $align . ' bcx-btngrp--' . $size,
	)
);
?>
<div <?php echo $wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php
	$total = count( $buttons );
	foreach ( $buttons as $idx => $btn ) :
		$label   = (string) ( $btn['label'] ?? '' );
		$url     = (string) ( $btn['url'] ?? '#' );
		$variant = in_array( $btn['variant'] ?? 'default', $variants, true ) ? (string) $btn['variant'] : 'default';
		$icon    = sanitize_key( (string) ( $btn['icon'] ?? '' ) );
		$new_tab = ! empty( $btn['newTab'] );
		if ( '' === $label ) {
			continue;
		}
		?>
		<a class="bcx-btngrp__btn bcx-btngrp__btn--<?php echo esc_attr( $variant ); ?>" href="<?php echo esc_url( $url ); ?>"<?php echo $new_tab ? ' target="_blank" rel="noopener noreferrer"' : ''; ?>>
			<span><?php echo esc_html( $label ); ?></span>
			<?php if ( '' !== $icon ) : ?>
				<?php echo shadcn_blocks_render_icon( $icon, 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<?php endif; ?>
		</a>
		<?php if ( $show_divider && 2 === $total && 0 === $idx ) : ?>
			<span class="bcx-btngrp__or" aria-hidden="true"><?php echo esc_html( $divider_text ); ?></span>
		<?php endif; ?>
	<?php endforeach; ?>
</div>
