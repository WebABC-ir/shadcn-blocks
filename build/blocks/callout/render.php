<?php
defined( 'ABSPATH' ) || exit;

shadcn_blocks_enqueue_block_assets();

$allowed  = array( 'info', 'tip', 'success', 'warning', 'destructive' );
$variant  = in_array( (string) ( $attributes['variant'] ?? 'info' ), $allowed, true ) ? (string) $attributes['variant'] : 'info';
$title    = (string) ( $attributes['title'] ?? '' );
$content  = (string) ( $attributes['content'] ?? '' );
$role     = in_array( $variant, array( 'warning', 'destructive' ), true ) ? 'alert' : 'note';
$wrapper  = get_block_wrapper_attributes( array(
	'class' => 'bcx-callout bcx-callout--' . $variant,
	'role'  => $role,
) );
?>
<aside <?php echo $wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php if ( '' !== $title ) : ?>
		<p class="bcx-callout__title"><?php echo esc_html( $title ); ?></p>
	<?php endif; ?>
	<?php if ( '' !== $content ) : ?>
		<div class="bcx-callout__body"><?php echo wp_kses_post( $content ); ?></div>
	<?php endif; ?>
</aside>
