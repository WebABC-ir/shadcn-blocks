<?php
/**
 * Per-Page Custom CSS Meta Box & Conditional Singular Output.
 *
 * @package ShadcnBlocks
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register Shadcn Page CSS meta box for public post types.
 */
function shadcn_blocks_register_page_css_metabox(): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$post_types = get_post_types( array( 'public' => true ), 'names' );
	foreach ( $post_types as $pt ) {
		add_meta_box(
			'shadcn_blocks_page_css_box',
			__( 'Shadcn Blocks — Page Custom CSS', 'shadcn-blocks' ),
			'shadcn_blocks_render_page_css_metabox',
			$pt,
			'normal',
			'low'
		);
	}
}
if ( is_admin() ) {
	add_action( 'add_meta_boxes', 'shadcn_blocks_register_page_css_metabox' );
}

/**
 * Render meta box HTML.
 */
function shadcn_blocks_render_page_css_metabox( WP_Post $post ): void {
	wp_nonce_field( 'shadcn_blocks_save_page_css', 'shadcn_blocks_page_css_nonce' );
	$css = (string) get_post_meta( $post->ID, '_shadcn_blocks_page_css', true );
	?>
	<p class="description"><?php esc_html_e( 'Loaded strictly on this post/page URL only.', 'shadcn-blocks' ); ?></p>
	<textarea name="shadcn_blocks_page_css" rows="5" style="width:100%;font-family:monospace;"><?php echo esc_textarea( $css ); ?></textarea>
	<?php
}

/**
 * Save page-specific CSS securely.
 */
function shadcn_blocks_save_page_css( int $post_id ): void {
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'manage_options' ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	$nonce = isset( $_POST['shadcn_blocks_page_css_nonce'] ) ? sanitize_text_field( wp_unslash( (string) $_POST['shadcn_blocks_page_css_nonce'] ) ) : '';
	if ( ! wp_verify_nonce( $nonce, 'shadcn_blocks_save_page_css' ) ) {
		return;
	}
	if ( isset( $_POST['shadcn_blocks_page_css'] ) ) {
		$raw = function_exists( 'shadcn_blocks_sanitize_custom_css' )
			? shadcn_blocks_sanitize_custom_css( wp_unslash( (string) $_POST['shadcn_blocks_page_css'] ) )
			: wp_strip_all_tags( wp_unslash( (string) $_POST['shadcn_blocks_page_css'] ) );
		if ( '' === trim( $raw ) ) {
			delete_post_meta( $post_id, '_shadcn_blocks_page_css' );
		} else {
			update_post_meta( $post_id, '_shadcn_blocks_page_css', $raw );
		}
	}
}
if ( is_admin() ) {
	add_action( 'save_post', 'shadcn_blocks_save_page_css' );
}

/**
 * Print page-specific CSS only on singular views that define it.
 */
function shadcn_blocks_output_page_css(): void {
	if ( ! is_singular() ) {
		return;
	}
	$pid = get_queried_object_id();
	if ( ! $pid ) {
		return;
	}
	$css = trim( (string) get_post_meta( $pid, '_shadcn_blocks_page_css', true ) );
	if ( '' !== $css ) {
		$safe = function_exists( 'shadcn_blocks_sanitize_custom_css' )
			? shadcn_blocks_sanitize_custom_css( Shadcn_Blocks_JIT_CSS::minify( $css ) )
			: wp_strip_all_tags( Shadcn_Blocks_JIT_CSS::minify( $css ) );
		echo '<style id="shadcn-blocks-page-css">' . $safe . '</style>' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Strictly sanitized CSS output.
	}
}
add_action( 'wp_head', 'shadcn_blocks_output_page_css', 95 );
