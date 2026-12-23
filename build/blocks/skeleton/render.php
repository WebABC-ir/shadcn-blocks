<?php
defined( 'ABSPATH' ) || exit;

shadcn_blocks_enqueue_block_assets();

$allowed = array( 'text', 'card', 'avatar', 'table' );
$variant = in_array( (string) ( $attributes['variant'] ?? 'card' ), $allowed, true ) ? (string) $attributes['variant'] : 'card';
$lines   = max( 1, min( 10, (int) ( $attributes['lines'] ?? 3 ) ) );
$wrapper = get_block_wrapper_attributes( array(
	'class'       => 'bcx-skeleton-group bcx-skeleton-group--' . $variant,
	'aria-hidden' => 'true',
) );
?>
<div <?php echo $wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php if ( 'avatar' === $variant ) : ?>
		<div class="bcx-skeleton bcx-skeleton--circle"></div>
		<div class="bcx-skeleton-lines">
			<div class="bcx-skeleton" style="inline-size:45%"></div>
			<div class="bcx-skeleton" style="inline-size:70%"></div>
		</div>
	<?php elseif ( 'card' === $variant ) : ?>
		<div class="bcx-skeleton bcx-skeleton--media"></div>
		<?php for ( $i = 0; $i < $lines; $i++ ) : ?>
			<div class="bcx-skeleton" style="inline-size:<?php echo $i === $lines - 1 ? '65' : '100'; ?>%"></div>
		<?php endfor; ?>
	<?php else : ?>
		<?php for ( $i = 0; $i < $lines; $i++ ) : ?>
			<div class="bcx-skeleton" style="inline-size:<?php echo $i === $lines - 1 ? '60' : '100'; ?>%"></div>
		<?php endfor; ?>
	<?php endif; ?>
</div>
