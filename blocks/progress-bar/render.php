<?php
defined( 'ABSPATH' ) || exit;
shadcn_blocks_enqueue_block_assets();

$variant = in_array( $attributes['variant'] ?? 'primary', array( 'primary', 'destructive', 'muted' ), true ) ? $attributes['variant'] : 'primary';
$show    = ! empty( $attributes['showPercent'] );
$items   = is_array( $attributes['items'] ?? null ) ? $attributes['items'] : array();
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => 'bcx-pbar-list bcx-pbar--' . $variant ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php foreach ( $items as $it ) : ?>
		<?php
		$label = (string) ( $it['label'] ?? '' );
		$val   = max( 0, min( 100, absint( $it['value'] ?? 0 ) ) );
		?>
		<div class="bcx-pbar">
			<div class="bcx-pbar__head">
				<span><?php echo esc_html( $label ); ?></span>
				<?php if ( $show ) : ?>
					<span class="bcx-pbar__pct"><?php echo esc_html( $val . '%' ); ?></span>
				<?php endif; ?>
			</div>
			<div class="bcx-pbar__track" role="progressbar" aria-valuenow="<?php echo esc_attr( (string) $val ); ?>" aria-valuemin="0" aria-valuemax="100" aria-label="<?php echo esc_attr( $label ); ?>">
				<div class="bcx-pbar__fill" style="inline-size:<?php echo esc_attr( (string) $val ); ?>%;"></div>
			</div>
		</div>
	<?php endforeach; ?>
</div>
