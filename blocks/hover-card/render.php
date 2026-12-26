<?php
defined( 'ABSPATH' ) || exit;

shadcn_blocks_enqueue_block_assets();

$source  = in_array( $attributes['source'] ?? 'custom', array( 'custom', 'author', 'wc_product' ), true ) ? (string) $attributes['source'] : 'custom';
$variant = in_array( $attributes['triggerVariant'] ?? 'link', array( 'link', 'outline', 'badge' ), true ) ? (string) $attributes['triggerVariant'] : 'link';
$trig    = (string) ( $attributes['triggerLabel'] ?? '@shadcn' );
$url     = (string) ( $attributes['triggerUrl'] ?? '#' );
$title   = (string) ( $attributes['title'] ?? '' );
$badge   = (string) ( $attributes['badge'] ?? '' );
$desc    = (string) ( $attributes['description'] ?? '' );
$meta    = (string) ( $attributes['footerMeta'] ?? '' );
$avatar  = (string) ( $attributes['avatarUrl'] ?? '' );
$avatar_id = absint( $attributes['avatarId'] ?? 0 );
$align   = 'end' === ( $attributes['align'] ?? 'start' ) ? 'end' : 'start';
$side    = 'top' === ( $attributes['side'] ?? 'bottom' ) ? 'top' : 'bottom';

if ( 'author' === $source ) {
	$post_obj  = get_post();
	$author_id = $post_obj ? (int) $post_obj->post_author : get_current_user_id();
	if ( $author_id > 0 ) {
		$author_name = (string) get_the_author_meta( 'display_name', $author_id );
		$author_bio  = (string) get_the_author_meta( 'description', $author_id );
		$author_url  = (string) get_author_posts_url( $author_id );
		$post_count  = (int) count_user_posts( $author_id, 'post', true );
		$title       = $author_name ?: $title;
		$trig        = '@' . ( get_the_author_meta( 'user_nicename', $author_id ) ?: sanitize_title( $title ) );
		$url         = $author_url ?: $url;
		$badge       = __( 'Author', 'shadcn-blocks' );
		$desc        = '' !== $author_bio ? $author_bio : $desc;
		/* translators: %d: published posts count */
		$meta        = sprintf( _n( '%d published post', '%d published posts', $post_count, 'shadcn-blocks' ), $post_count );
		$avatar      = (string) get_avatar_url( $author_id, array( 'size' => 64 ) );
		$avatar_id   = 0;
	}
} elseif ( 'wc_product' === $source && function_exists( 'wc_get_product' ) ) {
	$product = wc_get_product( get_the_ID() );
	if ( $product ) {
		$title     = $product->get_name();
		$trig      = $title;
		$url       = (string) get_permalink( $product->get_id() );
		$badge     = wp_strip_all_tags( $product->get_price_html() );
		$desc      = wp_trim_words( wp_strip_all_tags( (string) $product->get_short_description() ), 22 );
		$meta      = $product->is_in_stock() ? __( 'In stock', 'shadcn-blocks' ) : __( 'Out of stock', 'shadcn-blocks' );
		$avatar_id = (int) $product->get_image_id();
		$avatar    = $avatar_id > 0 ? (string) wp_get_attachment_image_url( $avatar_id, 'thumbnail' ) : '';
	}
}

$init = strtoupper( substr( wp_strip_all_tags( $title ?: 'S' ), 0, 2 ) );
$trig_cls = 'bcx-hover-card-trigger';
if ( 'outline' === $variant ) {
	$trig_cls .= ' bcx-btn bcx-btn--outline bcx-btn--sm';
} elseif ( 'badge' === $variant ) {
	$trig_cls .= ' bcx-badge bcx-badge--secondary';
}
$card_cls = 'bcx-hover-card bcx-hover-card--' . $align . ' bcx-hover-card--' . $side;
?>
<span <?php echo get_block_wrapper_attributes( array( 'class' => 'bcx-hover-card-wrap' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<a href="<?php echo esc_url( $url ); ?>" class="<?php echo esc_attr( $trig_cls ); ?>"><?php echo esc_html( $trig ); ?></a>
	<span class="<?php echo esc_attr( $card_cls ); ?>" role="tooltip">
		<span class="bcx-hover-card__head">
			<span class="bcx-avatar bcx-avatar--sm">
				<?php if ( '' !== $avatar ) : ?>
					<?php echo shadcn_blocks_render_responsive_img( array( 'id' => $avatar_id, 'url' => $avatar, 'size' => 'thumbnail', 'alt' => $title, 'width' => 36, 'height' => 36, 'fetchpriority' => 'low' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<?php else : ?>
					<?php echo esc_html( $init ); ?>
				<?php endif; ?>
			</span>
			<span class="bcx-hover-card__titles">
				<strong class="bcx-hover-card__title"><?php echo esc_html( $title ); ?></strong>
				<?php if ( '' !== $badge ) : ?>
					<span class="bcx-badge bcx-badge--secondary"><?php echo esc_html( $badge ); ?></span>
				<?php endif; ?>
			</span>
		</span>
		<?php if ( '' !== $desc ) : ?>
			<span class="bcx-hover-card__desc"><?php echo esc_html( $desc ); ?></span>
		<?php endif; ?>
		<?php if ( '' !== $meta ) : ?>
			<span class="bcx-hover-card__meta"><?php echo esc_html( $meta ); ?></span>
		<?php endif; ?>
	</span>
</span>
