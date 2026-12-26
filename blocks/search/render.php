<?php
defined( 'ABSPATH' ) || exit;

shadcn_blocks_enqueue_block_assets( 'shadcn-blocks-command-search' );

$mode          = 'inline' === ( $attributes['mode'] ?? 'command' ) ? 'inline' : 'command';
$placeholder   = (string) ( $attributes['placeholder'] ?? __( 'Search...', 'shadcn-blocks' ) );
$btn_label     = (string) ( $attributes['buttonLabel'] ?? __( 'Search...', 'shadcn-blocks' ) );
$show_scope    = ! empty( $attributes['showScope'] );
$show_shortcut = ! isset( $attributes['showShortcut'] ) || ! empty( $attributes['showShortcut'] );
$submit_label  = (string) ( $attributes['submitLabel'] ?? '' );
$endpoint      = esc_url_raw( rest_url( 'wp/v2/search' ) );
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => 'bcx-search-block', 'data-bcx-command-search' => '1', 'data-search-endpoint' => $endpoint ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php if ( 'command' === $mode ) : ?>
		<button type="button" class="bcx-input-group bcx-search-trigger" data-bcx-cmdk-open aria-haspopup="dialog">
			<span class="bcx-input-group__addon" aria-hidden="true">
				<?php echo shadcn_blocks_get_svg_icon( 'search', array( 'size' => 15 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</span>
			<span class="bcx-search-trigger__label"><?php echo esc_html( $btn_label ); ?></span>
			<?php if ( $show_shortcut ) : ?>
				<span class="bcx-input-group__addon bcx-input-group__addon--end">
					<kbd class="bcx-kbd">&#8984;K</kbd>
				</span>
			<?php endif; ?>
		</button>
		<dialog class="bcx-dialog bcx-cmdk" style="width:min(92vw,34rem);">
			<div class="bcx-cmdk__header">
				<div class="bcx-input-group bcx-input-group--flush">
					<span class="bcx-input-group__addon" aria-hidden="true">
						<?php echo shadcn_blocks_get_svg_icon( 'search', array( 'size' => 16 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</span>
					<input type="search" class="bcx-input-group__field" data-bcx-search-input placeholder="<?php echo esc_attr( $placeholder ); ?>" aria-label="<?php echo esc_attr( $placeholder ); ?>" />
					<span class="bcx-input-group__addon bcx-input-group__addon--end">
						<kbd class="bcx-kbd">Esc</kbd>
					</span>
				</div>
			</div>
			<div data-bcx-search-results class="bcx-cmdk__results"></div>
		</dialog>
	<?php else : ?>
		<form role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>" class="bcx-search-inline-form">
			<div class="bcx-input-group bcx-search-group">
				<span class="bcx-input-group__addon" aria-hidden="true">
					<?php echo shadcn_blocks_get_svg_icon( 'search', array( 'size' => 15 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</span>
				<?php if ( $show_scope ) : ?>
					<select name="post_type" class="bcx-input-group__select" aria-label="<?php esc_attr_e( 'Search scope', 'shadcn-blocks' ); ?>">
						<option value="any"><?php esc_html_e( 'All', 'shadcn-blocks' ); ?></option>
						<option value="post"><?php esc_html_e( 'Posts', 'shadcn-blocks' ); ?></option>
						<option value="page"><?php esc_html_e( 'Pages', 'shadcn-blocks' ); ?></option>
						<?php if ( class_exists( 'WooCommerce' ) ) : ?>
							<option value="product"><?php esc_html_e( 'Products', 'shadcn-blocks' ); ?></option>
						<?php endif; ?>
					</select>
				<?php endif; ?>
				<input type="search" name="s" class="bcx-input-group__field" data-bcx-search-input placeholder="<?php echo esc_attr( $placeholder ); ?>" aria-label="<?php echo esc_attr( $placeholder ); ?>" />
				<?php if ( '' !== $submit_label ) : ?>
					<button type="submit" class="bcx-btn bcx-btn--sm bcx-input-group__submit"><?php echo esc_html( $submit_label ); ?></button>
				<?php else : ?>
					<button type="submit" class="bcx-btn bcx-btn--ghost bcx-btn--sm bcx-input-group__submit" aria-label="<?php esc_attr_e( 'Submit search', 'shadcn-blocks' ); ?>">
						<?php echo shadcn_blocks_get_svg_icon( 'arrow-right', array( 'size' => 15 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</button>
				<?php endif; ?>
			</div>
			<div data-bcx-search-results class="bcx-search-results-popover"></div>
		</form>
	<?php endif; ?>
</div>
