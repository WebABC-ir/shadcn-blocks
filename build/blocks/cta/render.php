<?php
defined( 'ABSPATH' ) || exit;

shadcn_blocks_enqueue_block_assets();

$layout  = 'centered' === ( $attributes['layout'] ?? 'split' ) ? 'centered' : 'split';
$surface = in_array( $attributes['surface'] ?? 'card', array( 'card', 'muted', 'primary' ), true ) ? $attributes['surface'] : 'card';
$eyebrow = (string) ( $attributes['eyebrow'] ?? '' );
$title   = (string) ( $attributes['title'] ?? '' );
$desc    = (string) ( $attributes['description'] ?? '' );
$p_lbl   = (string) ( $attributes['primaryLabel'] ?? '' );
$p_url   = (string) ( $attributes['primaryUrl'] ?? '#' );
$s_lbl   = (string) ( $attributes['secondaryLabel'] ?? '' );
$s_url   = (string) ( $attributes['secondaryUrl'] ?? '#' );

$cls = 'bcx-cta bcx-cta--' . $layout . ' bcx-cta--' . $surface;
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => $cls ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div style="max-inline-size:40rem;<?php echo 'centered' === $layout ? 'margin-inline:auto;' : ''; ?>">
		<?php if ( '' !== $eyebrow ) : ?>
			<span class="bcx-eyebrow" style="margin-block-end:0.625rem;"><?php echo esc_html( $eyebrow ); ?></span>
		<?php endif; ?>
		<?php if ( '' !== $title ) : ?>
			<h2 class="bcx-heading bcx-heading--md"><?php echo wp_kses_post( $title ); ?></h2>
		<?php endif; ?>
		<?php if ( '' !== $desc ) : ?>
			<p style="margin:0.5rem 0 0;opacity:0.85;"><?php echo wp_kses_post( $desc ); ?></p>
		<?php endif; ?>
	</div>
	<?php if ( '' !== $p_lbl || '' !== $s_lbl ) : ?>
		<div style="display:flex;gap:0.625rem;flex-wrap:wrap;<?php echo 'centered' === $layout ? 'justify-content:center;margin-block-start:1.25rem;' : ''; ?>">
			<?php if ( '' !== $p_lbl ) : ?>
				<a class="bcx-btn<?php echo 'primary' === $surface ? ' bcx-btn--secondary' : ''; ?>" href="<?php echo esc_url( $p_url ); ?>"><?php echo esc_html( $p_lbl ); ?></a>
			<?php endif; ?>
			<?php if ( '' !== $s_lbl ) : ?>
				<a class="bcx-btn bcx-btn--outline" href="<?php echo esc_url( $s_url ); ?>"><?php echo esc_html( $s_lbl ); ?></a>
			<?php endif; ?>
		</div>
	<?php endif; ?>
</div>
