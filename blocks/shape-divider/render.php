<?php
defined( 'ABSPATH' ) || exit;

shadcn_blocks_enqueue_block_assets();

$paths = array(
	'wave'      => 'M0,64 C320,120 640,0 960,64 C1120,96 1280,88 1440,64 L1440,120 L0,120 Z',
	'curve'     => 'M0,0 Q720,120 1440,0 L1440,120 L0,120 Z',
	'tilt'      => 'M0,120 L1440,0 L1440,120 Z',
	'triangle'  => 'M0,120 L720,12 L1440,120 Z',
	'mountains' => 'M0,120 L260,36 L520,92 L840,18 L1120,86 L1440,28 L1440,120 Z',
	'zigzag'    => 'M0,120 L120,40 L240,120 L360,40 L480,120 L600,40 L720,120 L840,40 L960,120 L1080,40 L1200,120 L1320,40 L1440,120 Z',
);

$shape  = (string) ( $attributes['shape'] ?? 'wave' );
$d      = $paths[ $shape ] ?? $paths['wave'];
$layers = max( 1, min( 3, absint( $attributes['layers'] ?? 2 ) ) );
$height = max( 24, min( 220, absint( $attributes['height'] ?? 72 ) ) );
$token  = in_array( $attributes['colorToken'] ?? 'muted', array( 'background', 'muted', 'card', 'primary' ), true ) ? $attributes['colorToken'] : 'muted';

$cls = array( 'bcx-shape-divider' );
if ( ! empty( $attributes['flipX'] ) ) {
	$cls[] = 'bcx-shape-divider--flip-x';
}
if ( ! empty( $attributes['flipY'] ) ) {
	$cls[] = 'bcx-shape-divider--flip-y';
}
$style = sprintf( '--bcx-divider-h:%dpx;color:var(--%s);', $height, esc_attr( $token ) );
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => implode( ' ', $cls ), 'style' => $style, 'aria-hidden' => 'true' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<svg viewBox="0 0 1440 120" preserveAspectRatio="none" focusable="false">
		<?php if ( $layers >= 3 ) : ?>
			<path d="<?php echo esc_attr( $d ); ?>" fill="currentColor" opacity="0.25" transform="translate(0, -14)" />
		<?php endif; ?>
		<?php if ( $layers >= 2 ) : ?>
			<path d="<?php echo esc_attr( $d ); ?>" fill="currentColor" opacity="0.5" transform="translate(0, -7)" />
		<?php endif; ?>
		<path d="<?php echo esc_attr( $d ); ?>" fill="currentColor" />
	</svg>
</div>
