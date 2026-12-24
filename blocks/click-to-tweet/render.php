<?php
defined( 'ABSPATH' ) || exit;
shadcn_blocks_enqueue_block_assets();

$quote = trim( (string) ( $attributes['quote'] ?? '' ) );
$via   = ltrim( trim( (string) ( $attributes['via'] ?? '' ) ), '@' );
$label = (string) ( $attributes['buttonLabel'] ?? __( 'Post on X', 'shadcn-blocks' ) );

if ( '' === $quote ) {
	return;
}

$params = array(
	'text' => $quote,
	'url'  => get_permalink() ?: home_url( '/' ),
);
if ( '' !== $via ) {
	$params['via'] = $via;
}
$intent_url = add_query_arg( $params, 'https://twitter.com/intent/tweet' );
$wrapper    = get_block_wrapper_attributes( array( 'class' => 'bcx-ctt' ) );
?>
<aside <?php echo $wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<p class="bcx-ctt__quote"><?php echo esc_html( $quote ); ?></p>
	<div class="bcx-ctt__foot">
		<?php if ( '' !== $via ) : ?><span class="bcx-ctt__via">@<?php echo esc_html( $via ); ?></span><?php endif; ?>
		<a class="bcx-ctt__btn" href="<?php echo esc_url( $intent_url ); ?>" target="_blank" rel="noopener noreferrer">
			<?php echo shadcn_blocks_render_icon( 'twitter', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<span><?php echo esc_html( $label ); ?></span>
		</a>
	</div>
</aside>
