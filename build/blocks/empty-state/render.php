<?php
defined( 'ABSPATH' ) || exit;

shadcn_blocks_enqueue_block_assets();

$icon    = shadcn_blocks_get_svg_icon( sanitize_key( (string) ( $attributes['icon'] ?? 'layers' ) ), array( 'size' => 22 ) );
$title   = (string) ( $attributes['title'] ?? '' );
$desc    = (string) ( $attributes['description'] ?? '' );
$p_lbl   = (string) ( $attributes['primaryLabel'] ?? '' );
$p_url   = (string) ( $attributes['primaryUrl'] ?? '#' );
$s_lbl   = (string) ( $attributes['secondaryLabel'] ?? '' );
$s_url   = (string) ( $attributes['secondaryUrl'] ?? '#' );
$cls     = 'bcx-empty' . ( ! empty( $attributes['dashed'] ) ? ' bcx-empty--dashed' : '' );
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => $cls ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<span class="bcx-icon-badge"><?php echo $icon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
	<?php if ( '' !== $title ) : ?>
		<h3 style="margin:0;font-size:1.125rem;font-weight:600;"><?php echo wp_kses_post( $title ); ?></h3>
	<?php endif; ?>
	<?php if ( '' !== $desc ) : ?>
		<p style="margin:0;font-size:0.875rem;color:var(--muted-foreground);max-inline-size:28rem;line-height:1.6;"><?php echo wp_kses_post( $desc ); ?></p>
	<?php endif; ?>
	<?php if ( '' !== $p_lbl || '' !== $s_lbl ) : ?>
		<div style="display:flex;gap:0.5rem;flex-wrap:wrap;justify-content:center;margin-block-start:0.25rem;">
			<?php if ( '' !== $p_lbl ) : ?>
				<a class="bcx-btn bcx-btn--sm" href="<?php echo esc_url( $p_url ); ?>"><?php echo esc_html( $p_lbl ); ?></a>
			<?php endif; ?>
			<?php if ( '' !== $s_lbl ) : ?>
				<a class="bcx-btn bcx-btn--outline bcx-btn--sm" href="<?php echo esc_url( $s_url ); ?>"><?php echo esc_html( $s_lbl ); ?></a>
			<?php endif; ?>
		</div>
	<?php endif; ?>
</div>
