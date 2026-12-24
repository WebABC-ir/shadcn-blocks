<?php
defined( 'ABSPATH' ) || exit;
shadcn_blocks_enqueue_block_assets();

$title         = (string) ( $attributes['title'] ?? __( 'Editorial Verdict', 'shadcn-blocks' ) );
$verdict       = (string) ( $attributes['verdict'] ?? '' );
$score         = max( 0.0, min( 10.0, (float) ( $attributes['score'] ?? 0 ) ) );
$pros          = is_array( $attributes['pros'] ?? null ) ? $attributes['pros'] : array();
$cons          = is_array( $attributes['cons'] ?? null ) ? $attributes['cons'] : array();
$cta_label     = (string) ( $attributes['ctaLabel'] ?? '' );
$cta_url       = (string) ( $attributes['ctaUrl'] ?? '' );
$enable_schema = ! empty( $attributes['enableSchema'] );
$item_name     = (string) ( $attributes['itemName'] ?? '' );

$wrapper = get_block_wrapper_attributes( array( 'class' => 'bcx-pc' ) );
?>
<section <?php echo $wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<header class="bcx-pc__head">
		<h3 class="bcx-pc__title"><?php echo esc_html( $title ); ?></h3>
		<?php if ( $score > 0 ) : ?>
			<span class="bcx-pc__score"><?php echo esc_html( number_format( $score, 1 ) . ' / 10' ); ?></span>
		<?php endif; ?>
	</header>
	<div class="bcx-pc__grid">
		<div class="bcx-pc__col bcx-pc__col--pros">
			<h4 class="bcx-pc__sub bcx-pc__sub--pro"><?php esc_html_e( 'Pros', 'shadcn-blocks' ); ?></h4>
			<ul class="bcx-pc__list">
				<?php foreach ( $pros as $line ) : if ( '' === trim( (string) $line ) ) { continue; } ?>
					<li class="bcx-pc__item">
						<span class="bcx-pc__icon bcx-pc__icon--pro"><?php echo shadcn_blocks_render_icon( 'check-circle', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						<span><?php echo esc_html( (string) $line ); ?></span>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
		<div class="bcx-pc__col bcx-pc__col--cons">
			<h4 class="bcx-pc__sub bcx-pc__sub--con"><?php esc_html_e( 'Cons', 'shadcn-blocks' ); ?></h4>
			<ul class="bcx-pc__list">
				<?php foreach ( $cons as $line ) : if ( '' === trim( (string) $line ) ) { continue; } ?>
					<li class="bcx-pc__item">
						<span class="bcx-pc__icon bcx-pc__icon--con"><?php echo shadcn_blocks_render_icon( 'x', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						<span><?php echo esc_html( (string) $line ); ?></span>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	</div>
	<?php if ( '' !== $verdict || ( '' !== $cta_label && '' !== $cta_url ) ) : ?>
		<footer class="bcx-pc__foot">
			<?php if ( '' !== $verdict ) : ?><p class="bcx-pc__verdict"><?php echo esc_html( $verdict ); ?></p><?php endif; ?>
			<?php if ( '' !== $cta_label && '' !== $cta_url ) : ?>
				<a class="bcx-pc__cta" href="<?php echo esc_url( $cta_url ); ?>"><?php echo esc_html( $cta_label ); ?></a>
			<?php endif; ?>
		</footer>
	<?php endif; ?>
</section>
<?php
if ( $enable_schema ) {
	$schema = array(
		'@context'     => 'https://schema.org',
		'@type'        => 'Review',
		'itemReviewed' => array(
			'@type' => 'Thing',
			'name'  => '' !== $item_name ? $item_name : get_the_title(),
		),
		'reviewBody'   => $verdict,
		'positiveNotes' => array(
			'@type'           => 'ItemList',
			'itemListElement' => array_values( array_map( static fn( $t, $i ) => array( '@type' => 'ListItem', 'position' => $i + 1, 'name' => (string) $t ), $pros, array_keys( $pros ) ) ),
		),
		'negativeNotes' => array(
			'@type'           => 'ItemList',
			'itemListElement' => array_values( array_map( static fn( $t, $i ) => array( '@type' => 'ListItem', 'position' => $i + 1, 'name' => (string) $t ), $cons, array_keys( $cons ) ) ),
		),
	);
	if ( $score > 0 ) {
		$schema['reviewRating'] = array(
			'@type'       => 'Rating',
			'ratingValue' => round( $score, 1 ),
			'bestRating'  => 10,
			'worstRating' => 1,
		);
	}
	echo shadcn_blocks_render_json_ld( $schema ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}
