<?php
defined( 'ABSPATH' ) || exit;
shadcn_blocks_enqueue_block_assets();

$cols  = max( 2, min( 4, absint( $attributes['columns'] ?? 3 ) ) );
$gap   = sanitize_text_field( (string) ( $attributes['gap'] ?? '1rem' ) );
$items = is_array( $attributes['items'] ?? null ) ? $attributes['items'] : array();
$spans = array( '1x1', '2x1', '1x2', '2x2' );
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => 'bcx-bento', 'style' => '--bcx-bento-cols:' . $cols . ';--bcx-bento-gap:' . esc_attr( $gap ) . ';' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php foreach ( $items as $it ) : ?>
		<?php
		$title = (string) ( $it['title'] ?? '' );
		$desc  = (string) ( $it['description'] ?? '' );
		$badge = (string) ( $it['badge'] ?? '' );
		$url   = (string) ( $it['url'] ?? '' );
		$span  = in_array( $it['span'] ?? '1x1', $spans, true ) ? $it['span'] : '1x1';
		?>
		<article class="bcx-bento__cell bcx-bento__cell--<?php echo esc_attr( $span ); ?>">
			<?php if ( '' !== $badge ) : ?>
				<div><span class="bcx-badge bcx-badge--secondary"><?php echo esc_html( $badge ); ?></span></div>
			<?php endif; ?>
			<div>
				<h3 class="bcx-bento__title">
					<?php if ( '' !== $url ) : ?>
						<a class="bcx-stretched-link" href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $title ); ?></a>
					<?php else : ?>
						<?php echo esc_html( $title ); ?>
					<?php endif; ?>
				</h3>
				<?php if ( '' !== $desc ) : ?>
					<p class="bcx-bento__desc"><?php echo esc_html( $desc ); ?></p>
				<?php endif; ?>
			</div>
		</article>
	<?php endforeach; ?>
</div>
