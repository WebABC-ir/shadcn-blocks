<?php
defined( 'ABSPATH' ) || exit;
shadcn_blocks_enqueue_block_assets();

$quote = trim( (string) ( $attributes['quote'] ?? '' ) );
$via   = ltrim( trim( (string) ( $attributes['via'] ?? '' ) ), '@' );
$label = (string) ( $attributes['buttonLabel'] ?? __( 'Post on X', 'shadcn-blocks' ) );

if ( '' === $quote ) {
	return;
}

$page_url = get_permalink() ?: home_url( '/' );
if ( function_exists( 'shadcn_build_social_share_url' ) ) {
	$intent_url = shadcn_build_social_share_url( 'x', $page_url, $quote );
	if ( '' !== $via && '' !== $intent_url ) {
		$intent_url = add_query_arg( 'via', $via, $intent_url );
	}
} else {
	$params = array(
		'text' => $quote,
		'url'  => $page_url,
	);
	if ( '' !== $via ) {
		$params['via'] = $via;
	}
	$intent_url = add_query_arg( $params, 'https://twitter.com/intent/tweet' );
}

$x_icon  = function_exists( 'shadcn_render_social_svg' )
	? shadcn_render_social_svg( 'x', 14 )
	: shadcn_blocks_render_icon( 'twitter', 14 );
$wrapper = get_block_wrapper_attributes( array( 'class' => 'bcx-ctt' ) );
?>
<aside <?php echo $wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<p class="bcx-ctt__quote"><?php echo esc_html( $quote ); ?></p>
	<div class="bcx-ctt__foot">
		<?php if ( '' !== $via ) : ?><span class="bcx-ctt__via">@<?php echo esc_html( $via ); ?></span><?php endif; ?>
		<a class="bcx-ctt__btn" href="<?php echo esc_url( $intent_url ); ?>" target="_blank" rel="noopener noreferrer">
			<?php echo $x_icon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<span><?php echo esc_html( $label ); ?></span>
		</a>
	</div>
</aside>
