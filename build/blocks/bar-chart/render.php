<?php
defined( 'ABSPATH' ) || exit;
shadcn_blocks_enqueue_block_assets();

$title   = (string) ( $attributes['title'] ?? '' );
$caption = (string) ( $attributes['caption'] ?? '' );
$unit    = (string) ( $attributes['unit'] ?? '' );
$height  = max( 100, min( 420, absint( $attributes['height'] ?? 200 ) ) );
$bars    = is_array( $attributes['bars'] ?? null ) ? $attributes['bars'] : array();

if ( empty( $bars ) ) {
	return;
}

$max_val = 0.0;
foreach ( $bars as $b ) {
	$v = max( 0.0, (float) ( $b['value'] ?? 0 ) );
	if ( $v > $max_val ) {
		$max_val = $v;
	}
}
if ( $max_val <= 0 ) {
	$max_val = 1.0;
}

$wrapper = get_block_wrapper_attributes( array( 'class' => 'bcx-bchart' ) );
?>
<figure <?php echo $wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> role="figure" aria-label="<?php echo esc_attr( '' !== $title ? $title : __( 'Bar chart', 'shadcn-blocks' ) ); ?>">
	<?php if ( '' !== $title ) : ?><h3 class="bcx-bchart__title"><?php echo esc_html( $title ); ?></h3><?php endif; ?>
	<div class="bcx-bchart__plot" style="block-size:<?php echo (int) $height; ?>px">
		<?php foreach ( $bars as $b ) :
			$lbl = (string) ( $b['label'] ?? '' );
			$val = max( 0.0, (float) ( $b['value'] ?? 0 ) );
			$hi  = ! empty( $b['highlight'] );
			$pct = round( ( $val / $max_val ) * 100, 1 );
			$txt = ( floor( $val ) === $val ? (string) (int) $val : (string) round( $val, 1 ) ) . $unit;
			?>
			<div class="bcx-bchart__col">
				<span class="bcx-bchart__val"><?php echo esc_html( $txt ); ?></span>
				<div class="bcx-bchart__bar<?php echo $hi ? ' bcx-bchart__bar--hi' : ''; ?>" style="block-size:<?php echo esc_attr( $pct . '%' ); ?>" title="<?php echo esc_attr( $lbl . ': ' . $txt ); ?>"></div>
				<span class="bcx-bchart__lbl"><?php echo esc_html( $lbl ); ?></span>
			</div>
		<?php endforeach; ?>
	</div>
	<?php if ( '' !== $caption ) : ?><figcaption class="bcx-bchart__cap"><?php echo esc_html( $caption ); ?></figcaption><?php endif; ?>
</figure>
