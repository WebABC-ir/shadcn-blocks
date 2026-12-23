<?php
defined( 'ABSPATH' ) || exit;

shadcn_blocks_enqueue_block_assets();

$height   = max( 2, min( 10, absint( $attributes['height'] ?? 3 ) ) );
$position = 'bottom' === ( $attributes['position'] ?? 'top' ) ? 'bottom' : 'top';

$wrapper = get_block_wrapper_attributes( array(
	'class'       => 'bcx-reading-progress bcx-reading-progress--' . $position,
	'style'       => '--bcx-rp-h:' . $height . 'px;',
	'aria-hidden' => 'true',
) );
?>
<div <?php echo $wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><div class="bcx-reading-progress__bar"></div></div>
