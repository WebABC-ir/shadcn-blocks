<?php
defined( 'ABSPATH' ) || exit;

shadcn_blocks_enqueue_block_assets( 'shadcn-blocks-command-search' );

$mode        = 'inline' === ( $attributes['mode'] ?? 'command' ) ? 'inline' : 'command';
$placeholder = (string) ( $attributes['placeholder'] ?? __( 'Search...', 'shadcn-blocks' ) );
$btn_label   = (string) ( $attributes['buttonLabel'] ?? __( 'Search...', 'shadcn-blocks' ) );
$endpoint    = esc_url_raw( rest_url( 'wp/v2/search' ) );
?>
<div <?php echo get_block_wrapper_attributes( array( 'data-bcx-command-search' => '1', 'data-search-endpoint' => $endpoint ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php if ( 'command' === $mode ) : ?>
		<button type="button" class="bcx-btn bcx-btn--outline" data-bcx-cmdk-open style="justify-content:space-between;min-inline-size:14rem;">
			<span style="display:inline-flex;align-items:center;gap:0.5rem;">
				<?php echo shadcn_blocks_get_svg_icon( 'search', array( 'size' => 15 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<span><?php echo esc_html( $btn_label ); ?></span>
			</span>
			<kbd class="bcx-badge bcx-badge--muted">&#8984;K</kbd>
		</button>
		<dialog class="bcx-dialog bcx-cmdk" style="width:min(92vw,34rem);">
			<div style="padding:0.75rem 1rem;border-block-end:1px solid var(--border);">
				<input type="search" class="bcx-input" data-bcx-search-input placeholder="<?php echo esc_attr( $placeholder ); ?>" aria-label="<?php echo esc_attr( $placeholder ); ?>" />
			</div>
			<div data-bcx-search-results style="max-height:20rem;overflow-y:auto;padding:0.5rem;"></div>
		</dialog>
	<?php else : ?>
		<form role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>" style="position:relative;">
			<input type="search" name="s" class="bcx-input" data-bcx-search-input placeholder="<?php echo esc_attr( $placeholder ); ?>" aria-label="<?php echo esc_attr( $placeholder ); ?>" />
			<div data-bcx-search-results style="margin-block-start:0.25rem;"></div>
		</form>
	<?php endif; ?>
</div>
