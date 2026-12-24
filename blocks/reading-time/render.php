<?php
defined( 'ABSPATH' ) || exit;
shadcn_blocks_enqueue_block_assets();

$post_id       = get_the_ID();
$wpm           = max( 80, min( 600, absint( $attributes['wpm'] ?? 220 ) ) );
$show_words    = ! empty( $attributes['showWords'] );
$show_date     = ! empty( $attributes['showDate'] );
$show_updated  = ! empty( $attributes['showUpdated'] );
$show_category = ! empty( $attributes['showCategory'] );

$content = $post_id ? (string) get_post_field( 'post_content', $post_id ) : '';
$words   = str_word_count( wp_strip_all_tags( strip_shortcodes( $content ) ) );
$minutes = max( 1, (int) ceil( $words / $wpm ) );

$wrapper = get_block_wrapper_attributes( array( 'class' => 'bcx-rmeta' ) );
?>
<div <?php echo $wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php if ( $show_category && $post_id ) :
		$cats = get_the_category( $post_id );
		if ( ! empty( $cats ) && isset( $cats[0] ) ) : ?>
			<a class="bcx-rmeta__cat" href="<?php echo esc_url( get_category_link( $cats[0]->term_id ) ); ?>"><?php echo esc_html( $cats[0]->name ); ?></a>
		<?php endif;
	endif; ?>
	<span class="bcx-rmeta__item">
		<?php echo shadcn_blocks_render_icon( 'clock', 15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		<span><?php echo esc_html( sprintf( _n( '%d min read', '%d min read', $minutes, 'shadcn-blocks' ), $minutes ) ); ?></span>
	</span>
	<?php if ( $show_words && $words > 0 ) : ?>
		<span class="bcx-rmeta__item"><?php echo esc_html( sprintf( __( '%s words', 'shadcn-blocks' ), number_format_i18n( $words ) ) ); ?></span>
	<?php endif; ?>
	<?php if ( $show_date && $post_id ) : ?>
		<span class="bcx-rmeta__item">
			<?php echo shadcn_blocks_render_icon( 'calendar', 15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<time datetime="<?php echo esc_attr( get_the_date( 'c', $post_id ) ); ?>">
				<?php echo esc_html( $show_updated ? get_the_modified_date( '', $post_id ) : get_the_date( '', $post_id ) ); ?>
			</time>
		</span>
	<?php endif; ?>
</div>
