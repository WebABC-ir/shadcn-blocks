<?php
defined( 'ABSPATH' ) || exit;

shadcn_blocks_enqueue_block_assets();

$keys_raw = (string) ( $attributes['keys'] ?? 'Cmd + K' );
$label    = (string) ( $attributes['label'] ?? '' );
$parts    = array_filter( array_map( 'trim', explode( '+', $keys_raw ) ) );
$wrapper  = get_block_wrapper_attributes( array( 'class' => 'bcx-kbd-group' ) );
?>
<span <?php echo $wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php foreach ( $parts as $idx => $key ) : ?>
		<?php if ( $idx > 0 ) : ?><span class="bcx-kbd-sep" aria-hidden="true">+</span><?php endif; ?>
		<kbd class="bcx-kbd"><?php echo esc_html( $key ); ?></kbd>
	<?php endforeach; ?>
	<?php if ( '' !== $label ) : ?>
		<span class="bcx-kbd-label"><?php echo esc_html( $label ); ?></span>
	<?php endif; ?>
</span>
