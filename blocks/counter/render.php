<?php
defined( 'ABSPATH' ) || exit;

shadcn_blocks_enqueue_block_assets( 'shadcn-blocks-counter' );

$target   = (float) ( $attributes['target'] ?? 100 );
$prefix   = (string) ( $attributes['prefix'] ?? '' );
$suffix   = (string) ( $attributes['suffix'] ?? '' );
$decimals = max( 0, min( 3, absint( $attributes['decimals'] ?? 0 ) ) );
$label    = (string) ( $attributes['label'] ?? '' );
$mode     = in_array( $attributes['visualMode'] ?? 'ring', array( 'none', 'bar', 'ring' ), true ) ? $attributes['visualMode'] : 'ring';
$pct      = max( 0, min( 100, absint( $attributes['progressPct'] ?? 100 ) ) );
$circum   = 2 * M_PI * 26;
$offset   = $circum * ( 1 - ( $pct / 100 ) );
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => 'bcx-card bcx-card__inner bcx-counter' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div style="display:flex;align-items:center;justify-content:space-between;gap:1rem;">
		<div>
			<div class="bcx-counter__val" data-bcx-counter data-target="<?php echo esc_attr( (string) $target ); ?>" data-decimals="<?php echo esc_attr( (string) $decimals ); ?>" data-prefix="<?php echo esc_attr( $prefix ); ?>" data-suffix="<?php echo esc_attr( $suffix ); ?>">
				<?php echo esc_html( $prefix . number_format( $target, $decimals, '.', '' ) . $suffix ); ?>
			</div>
			<?php if ( '' !== $label ) : ?>
				<div style="font-size:0.875rem;color:var(--muted-foreground);margin-block-start:0.25rem;"><?php echo esc_html( $label ); ?></div>
			<?php endif; ?>
		</div>
		<?php if ( 'ring' === $mode ) : ?>
			<svg width="64" height="64" viewBox="0 0 64 64" class="bcx-ring-svg" aria-hidden="true">
				<circle cx="32" cy="32" r="26" fill="none" stroke="var(--secondary)" stroke-width="6" />
				<circle cx="32" cy="32" r="26" fill="none" stroke="var(--primary)" stroke-width="6" stroke-linecap="round" stroke-dasharray="<?php echo esc_attr( (string) round( $circum, 2 ) ); ?>" stroke-dashoffset="<?php echo esc_attr( (string) round( $offset, 2 ) ); ?>" />
			</svg>
		<?php endif; ?>
	</div>
	<?php if ( 'bar' === $mode ) : ?>
		<div style="height:0.5rem;border-radius:9999px;background:var(--secondary);overflow:hidden;margin-block-start:0.5rem;">
			<div style="height:100%;width:<?php echo esc_attr( (string) $pct ); ?>%;background:var(--primary);border-radius:9999px;"></div>
		</div>
	<?php endif; ?>
</div>
