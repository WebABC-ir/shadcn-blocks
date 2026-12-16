<?php
defined( 'ABSPATH' ) || exit;

shadcn_blocks_enqueue_block_assets();

$cols    = max( 1, min( 3, absint( $attributes['columns'] ?? 1 ) ) );
$variant = in_array( $attributes['variant'] ?? 'plain', array( 'plain', 'lead', 'highlight' ), true ) ? $attributes['variant'] : 'plain';
$cls     = array( 'bcx-etext', 'bcx-etext--' . $variant );
if ( ! empty( $attributes['dropCap'] ) ) {
	$cls[] = 'bcx-etext--dropcap';
}
if ( $cols > 1 && ! empty( $attributes['columnRule'] ) ) {
	$cls[] = 'bcx-etext--rule';
}
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => implode( ' ', $cls ), 'style' => '--bcx-text-cols:' . $cols . ';' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php echo wp_kses_post( (string) ( $attributes['content'] ?? '' ) ); ?>
</div>
