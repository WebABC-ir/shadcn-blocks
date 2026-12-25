<?php
/**
 * Zero-JS Server-Rendered HTML Sitemap Block.
 *
 * Cherry-picked from Rank Math Free (modules/sitemap/html-sitemap/).
 *
 * @package ShadcnBlocks
 */

defined( 'ABSPATH' ) || exit;

$show_pages = ! isset( $attributes['showPages'] ) || ! empty( $attributes['showPages'] );
$show_posts = ! isset( $attributes['showPosts'] ) || ! empty( $attributes['showPosts'] );
$show_cats  = ! isset( $attributes['showCategories'] ) || ! empty( $attributes['showCategories'] );
$max_posts  = max( 1, min( 200, absint( $attributes['maxPosts'] ?? 50 ) ) );

$wrapper = get_block_wrapper_attributes( array( 'class' => 'bcx-html-sitemap' ) );
?>
<nav <?php echo $wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> aria-label="<?php esc_attr_e( 'HTML Sitemap', 'shadcn-blocks' ); ?>" style="display:grid;gap:1.5rem;">
	<?php if ( $show_pages ) : ?>
		<section>
			<h2 style="font-size:1.125rem;font-weight:600;margin:0 0 0.75rem;"><?php esc_html_e( 'Pages', 'shadcn-blocks' ); ?></h2>
			<ul style="margin:0;padding-inline-start:1.25rem;display:grid;gap:0.35rem;">
				<?php wp_list_pages( array( 'title_li' => '', 'depth' => 3 ) ); ?>
			</ul>
		</section>
	<?php endif; ?>

	<?php if ( $show_cats ) : ?>
		<section>
			<h2 style="font-size:1.125rem;font-weight:600;margin:0 0 0.75rem;"><?php esc_html_e( 'Categories', 'shadcn-blocks' ); ?></h2>
			<ul style="margin:0;padding-inline-start:1.25rem;display:grid;gap:0.35rem;">
				<?php wp_list_categories( array( 'title_li' => '', 'hide_empty' => true, 'show_count' => true ) ); ?>
			</ul>
		</section>
	<?php endif; ?>

	<?php if ( $show_posts ) : ?>
		<?php
		$recent_posts = get_posts(
			array(
				'post_type'              => 'post',
				'post_status'            => 'publish',
				'posts_per_page'         => $max_posts,
				'has_password'           => false,
				'no_found_rows'          => true,
				'update_post_meta_cache' => false,
				'update_post_term_cache' => false,
			)
		);
		?>
		<?php if ( ! empty( $recent_posts ) ) : ?>
			<section>
				<h2 style="font-size:1.125rem;font-weight:600;margin:0 0 0.75rem;"><?php esc_html_e( 'Articles', 'shadcn-blocks' ); ?></h2>
				<ul style="margin:0;padding-inline-start:1.25rem;display:grid;gap:0.35rem;">
					<?php foreach ( $recent_posts as $p ) : ?>
						<li><a href="<?php echo esc_url( (string) get_permalink( $p ) ); ?>"><?php echo esc_html( wp_strip_all_tags( get_the_title( $p ) ) ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			</section>
		<?php endif; ?>
	<?php endif; ?>
</nav>
