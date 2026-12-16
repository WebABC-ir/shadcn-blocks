<?php
defined( 'ABSPATH' ) || exit;

shadcn_blocks_enqueue_block_assets();

$ratios = array(
	'equal-2'     => 'repeat(2, minmax(0, 1fr))',
	'equal-3'     => 'repeat(3, minmax(0, 1fr))',
	'equal-4'     => 'repeat(4, minmax(0, 1fr))',
	'equal-5'     => 'repeat(5, minmax(0, 1fr))',
	'equal-6'     => 'repeat(6, minmax(0, 1fr))',
	'2fr-1fr'     => '2fr 1fr',
	'1fr-2fr'     => '1fr 2fr',
	'3fr-1fr'     => '3fr 1fr',
	'1fr-2fr-1fr' => '1fr 2fr 1fr',
);

$ratio_key   = (string) ( $attributes['ratio'] ?? 'equal-2' );
$desktop     = $ratios[ $ratio_key ] ?? $ratios['equal-2'];
$tablet_cols = max( 1, min( 4, absint( $attributes['tabletCols'] ?? 2 ) ) );
$mobile_cols = max( 1, min( 2, absint( $attributes['mobileCols'] ?? 1 ) ) );
$gap         = sanitize_text_field( (string) ( $attributes['gap'] ?? '1.5rem' ) );
$align       = in_array( $attributes['alignItems'] ?? 'stretch', array( 'stretch', 'start', 'center', 'end' ), true ) ? $attributes['alignItems'] : 'stretch';
$cls         = 'bcx-row' . ( ! empty( $attributes['reverseMobile'] ) ? ' bcx-row--reverse-mobile' : '' );

$style = sprintf(
	'--bcx-cols-desktop:%s;--bcx-cols-tablet:repeat(%d, minmax(0, 1fr));--bcx-cols-mobile:repeat(%d, minmax(0, 1fr));--bcx-row-gap:%s;--bcx-align:%s;',
	esc_attr( $desktop ),
	$tablet_cols,
	$mobile_cols,
	esc_attr( $gap ),
	esc_attr( $align )
);
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => $cls, 'style' => $style ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
</div>
