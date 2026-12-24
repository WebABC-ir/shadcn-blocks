<?php
defined( 'ABSPATH' ) || exit;
shadcn_blocks_enqueue_block_assets();

$max    = max( 1, min( 10, absint( $attributes['maxStars'] ?? 5 ) ) );
$rating = max( 0.0, min( (float) $max, (float) ( $attributes['rating'] ?? 4.9 ) ) );
$count  = absint( $attributes['reviewCount'] ?? 0 );
$label  = (string) ( $attributes['label'] ?? '' );
$item   = trim( (string) ( $attributes['itemName'] ?? '' ) );
$schema = ! empty( $attributes['enableSchema'] );
$size   = in_array( $attributes['size'] ?? 'md', array( 'sm', 'md', 'lg' ), true ) ? $attributes['size'] : 'md';
$uid    = wp_unique_id( 'bcx-star-' );
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => 'bcx-rating bcx-rating--' . $size ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<span class="bcx-rating__stars" role="img" aria-label="<?php echo esc_attr( sprintf( __( 'Rated %.1f out of %d', 'shadcn-blocks' ), $rating, $max ) ); ?>">
		<?php for ( $i = 1; $i <= $max; $i++ ) : ?>
			<?php
			$fill = max( 0.0, min( 1.0, $rating - ( $i - 1 ) ) );
			$pct  = (int) round( $fill * 100 );
			$gid  = $uid . '-' . $i;
			?>
			<svg viewBox="0 0 24 24" aria-hidden="true">
				<?php if ( $pct > 0 && $pct < 100 ) : ?>
					<defs><linearGradient id="<?php echo esc_attr( $gid ); ?>"><stop offset="<?php echo esc_attr( (string) $pct ); ?>%" stop-color="currentColor"/><stop offset="<?php echo esc_attr( (string) $pct ); ?>%" stop-color="var(--border)"/></linearGradient></defs>
					<path fill="url(#<?php echo esc_attr( $gid ); ?>)" d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
				<?php elseif ( $pct >= 100 ) : ?>
					<path fill="currentColor" d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
				<?php else : ?>
					<path fill="var(--border)" d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
				<?php endif; ?>
			</svg>
		<?php endfor; ?>
	</span>
	<span class="bcx-rating__score"><?php echo esc_html( number_format_i18n( $rating, 1 ) ); ?>/<?php echo esc_html( (string) $max ); ?></span>
	<?php if ( '' !== $label ) : ?>
		<span class="bcx-rating__label"><?php echo esc_html( $label ); ?></span>
	<?php endif; ?>
</div>
<?php if ( $schema && $count > 0 ) : ?>
<?php echo shadcn_blocks_render_json_ld( array( '@context' => 'https://schema.org', '@type' => 'AggregateRating', 'itemReviewed' => array( '@type' => 'Thing', 'name' => '' !== $item ? $item : get_the_title() ), 'ratingValue' => round( $rating, 2 ), 'bestRating' => $max, 'ratingCount' => $count ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
<?php endif; ?>
