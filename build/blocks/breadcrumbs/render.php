<?php
defined( 'ABSPATH' ) || exit;

shadcn_blocks_enqueue_block_assets();

$home_label    = (string) ( $attributes['homeLabel'] ?? __( 'Home', 'shadcn-blocks' ) );
$separator     = (string) ( $attributes['separator'] ?? '/' );
$show_current  = ! empty( $attributes['showCurrent'] );
$output_schema = ! empty( $attributes['outputSchema'] );

$trail = array(
	array(
		'name' => $home_label,
		'url'  => home_url( '/' ),
	),
);

if ( is_singular() ) {
	$post_id = get_queried_object_id();
	$pt      = get_post_type( $post_id );
	if ( 'post' === $pt ) {
		$primary = null;
		foreach ( array( '_shadcn_primary_category', '_yoast_wpseo_primary_category', 'rank_math_primary_category' ) as $meta_key ) {
			$pid = absint( get_post_meta( $post_id, $meta_key, true ) );
			if ( $pid > 0 ) {
				$candidate = get_term( $pid, 'category' );
				if ( $candidate instanceof WP_Term && ! is_wp_error( $candidate ) ) {
					$primary = $candidate;
					break;
				}
			}
		}
		if ( ! $primary ) {
			$cats    = get_the_category( $post_id );
			$primary = ! empty( $cats ) ? $cats[0] : null;
		}
		if ( $primary instanceof WP_Term ) {
			$trail[] = array(
				'name' => $primary->name,
				'url'  => (string) get_category_link( $primary->term_id ),
			);
		}
	} elseif ( 'page' === $pt ) {
		$ancestors = array_reverse( get_post_ancestors( $post_id ) );
		foreach ( $ancestors as $anc_id ) {
			$anc_crumb = function_exists( 'shadcn_get_seo_field' ) ? shadcn_get_seo_field( (int) $anc_id, 'breadcrumb_title' ) : trim( (string) get_post_meta( $anc_id, '_shadcn_breadcrumb_title', true ) );
			$trail[]   = array(
				'name' => '' !== $anc_crumb ? $anc_crumb : get_the_title( $anc_id ),
				'url'  => (string) get_permalink( $anc_id ),
			);
		}
	} elseif ( $pt ) {
		$pt_obj = get_post_type_object( $pt );
		$arch   = get_post_type_archive_link( $pt );
		if ( $pt_obj && $arch ) {
			$trail[] = array(
				'name' => $pt_obj->labels->name,
				'url'  => (string) $arch,
			);
		}
	}
	if ( $show_current ) {
		$crumb_title = function_exists( 'shadcn_get_seo_field' ) ? shadcn_get_seo_field( $post_id, 'breadcrumb_title' ) : trim( (string) get_post_meta( $post_id, '_shadcn_breadcrumb_title', true ) );
		$trail[]     = array(
			'name' => '' !== $crumb_title ? $crumb_title : get_the_title( $post_id ),
			'url'  => '',
		);
	}
} elseif ( is_category() || is_tag() || is_tax() ) {
	$term = get_queried_object();
	if ( $term instanceof WP_Term && $show_current ) {
		$trail[] = array(
			'name' => $term->name,
			'url'  => '',
		);
	}
} elseif ( is_search() && $show_current ) {
	$trail[] = array(
		'name' => sprintf( __( 'Search: %s', 'shadcn-blocks' ), get_search_query() ),
		'url'  => '',
	);
} elseif ( is_archive() && $show_current ) {
	$trail[] = array(
		'name' => wp_strip_all_tags( get_the_archive_title() ),
		'url'  => '',
	);
}

$wrapper = get_block_wrapper_attributes( array(
	'class'      => 'bcx-breadcrumbs',
	'aria-label' => __( 'Breadcrumb', 'shadcn-blocks' ),
) );
$total = count( $trail );
$schema_items = array();
?>
<nav <?php echo $wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<ol class="bcx-breadcrumbs__list">
		<?php foreach ( $trail as $i => $crumb ) : ?>
			<?php
			$is_last = ( $i === $total - 1 );
			$schema_items[] = array_filter( array(
				'@type'    => 'ListItem',
				'position' => $i + 1,
				'name'     => wp_strip_all_tags( (string) $crumb['name'] ),
				'item'     => ! empty( $crumb['url'] ) ? esc_url_raw( (string) $crumb['url'] ) : null,
			) );
			?>
			<?php if ( $i > 0 ) : ?>
				<li class="bcx-breadcrumbs__sep" aria-hidden="true"><?php echo esc_html( $separator ); ?></li>
			<?php endif; ?>
			<li<?php echo $is_last ? ' class="is-current" aria-current="page"' : ''; ?>>
				<?php if ( ! $is_last && ! empty( $crumb['url'] ) ) : ?>
					<a href="<?php echo esc_url( (string) $crumb['url'] ); ?>"><?php echo esc_html( (string) $crumb['name'] ); ?></a>
				<?php else : ?>
					<span><?php echo esc_html( (string) $crumb['name'] ); ?></span>
				<?php endif; ?>
			</li>
		<?php endforeach; ?>
	</ol>
</nav>
<?php
$has_seo_plugin = ( function_exists( 'shadcn_blocks_has_seo_plugin' ) && shadcn_blocks_has_seo_plugin() )
	|| ( function_exists( 'shadcn_has_seo_plugin' ) && shadcn_has_seo_plugin() )
	|| defined( 'RANK_MATH_VERSION' )
	|| defined( 'WPSEO_VERSION' )
	|| defined( 'SEOPRESS_VERSION' )
	|| defined( 'THE_SEO_FRAMEWORK_VERSION' )
	|| defined( 'AIOSEO_VERSION' );
$theme_graph  = function_exists( 'shadcn_should_output_theme_seo' ) && shadcn_should_output_theme_seo();
$allow_schema = ( ! $has_seo_plugin || ! empty( $attributes['forceSchema'] ) ) && ! $theme_graph;
?>
<?php if ( $output_schema && $allow_schema && count( $schema_items ) > 1 ) : ?>
	<?php echo shadcn_blocks_render_json_ld( array( '@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => $schema_items ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
<?php endif; ?>
