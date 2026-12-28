<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
		<!-- TAB 1: BLOCKS -->
		<section class="bcx-admin__panel<?php echo 'blocks' === $active_tab ? ' is-active' : ''; ?>" data-panel="blocks">
			<?php
			$cat_labels = function_exists( 'shadcn_blocks_get_block_category_labels' ) ? shadcn_blocks_get_block_category_labels() : array();
			$cat_counts = array();
			foreach ( $catalog as $m ) {
				$c                = (string) ( $m['category'] ?? 'utility' );
				$cat_counts[ $c ] = ( $cat_counts[ $c ] ?? 0 ) + 1;
			}
			$categories = array_values( array_unique( array_merge( array_keys( $cat_labels ), array_keys( $cat_counts ) ) ) );
			?>
			<div class="bcx-admin__card" style="display:flex;flex-direction:column;gap:0.75rem;">
				<div style="display:flex;flex-wrap:wrap;gap:0.75rem;align-items:center;justify-content:space-between;">
					<input type="search" id="bcx-block-search" class="bcx-input" style="max-width:320px;" placeholder="<?php echo esc_attr( sprintf( __( 'Search %d blocks by name or category...', 'shadcn-blocks' ), count( $catalog ) ) ); ?>" />
					<div style="display:flex;gap:0.5rem;">
						<button type="button" class="bcx-btn bcx-btn--secondary" data-bulk-blocks="1"><?php esc_html_e( 'Enable All', 'shadcn-blocks' ); ?></button>
						<button type="button" class="bcx-btn bcx-btn--outline" data-bulk-blocks="0"><?php esc_html_e( 'Disable All', 'shadcn-blocks' ); ?></button>
					</div>
				</div>
				<div style="display:flex;flex-wrap:wrap;gap:0.4rem;" id="bcx-cat-filters">
					<button type="button" class="bcx-btn bcx-btn--sm" data-cat-filter="all" data-cat-label="<?php esc_attr_e( 'All', 'shadcn-blocks' ); ?>" aria-pressed="true"><?php echo esc_html( sprintf( __( 'All (%d)', 'shadcn-blocks' ), count( $catalog ) ) ); ?></button>
					<?php foreach ( $categories as $cat ) : ?>
						<?php if ( empty( $cat_counts[ $cat ] ) ) continue; ?>
						<?php $lbl = $cat_labels[ $cat ] ?? ucfirst( $cat ); ?>
						<button type="button" class="bcx-btn bcx-btn--outline bcx-btn--sm" data-cat-filter="<?php echo esc_attr( $cat ); ?>" data-cat-label="<?php echo esc_attr( $lbl ); ?>" aria-pressed="false"><?php echo esc_html( $lbl . ' (' . $cat_counts[ $cat ] . ')' ); ?></button>
					<?php endforeach; ?>
				</div>
			</div>
			<div class="bcx-admin__grid-3" id="bcx-blocks-grid">
				<?php foreach ( $catalog as $slug => $meta ) : ?>
					<?php $is_on = ! empty( $enabled_blocks[ $slug ] ); ?>
					<div class="bcx-block-card" data-block-card="<?php echo esc_attr( strtolower( $meta['title'] . ' ' . $slug . ' ' . $meta['category'] ) ); ?>" data-block-cat="<?php echo esc_attr( (string) $meta['category'] ); ?>">
						<div>
							<div style="display:flex;justify-content:space-between;align-items:center;gap:0.5rem;margin-block-end:0.35rem;">
								<strong style="font-size:0.9375rem;"><?php echo esc_html( (string) $meta['title'] ); ?></strong>
								<button type="button" class="bcx-switch bcx-block-toggle" role="switch" aria-checked="<?php echo $is_on ? 'true' : 'false'; ?>" data-slug="<?php echo esc_attr( $slug ); ?>" aria-label="<?php echo esc_attr( (string) $meta['title'] ); ?>">
									<span class="bcx-switch__thumb"></span>
								</button>
							</div>
							<p style="margin:0;font-size:0.8125rem;color:var(--muted-foreground);"><?php echo esc_html( (string) $meta['description'] ); ?></p>
						</div>
						<?php
						$block_css_file = SHADCN_BLOCKS_DIR . '/build/blocks/' . $slug . '/style.css';
						$css_label      = file_exists( $block_css_file )
							? number_format( (int) filesize( $block_css_file ) / 1024, 2 ) . ' KB'
							: '0 B';
						?>
						<div style="display:flex;gap:0.4rem;flex-wrap:wrap;align-items:center;">
							<span class="bcx-badge"><?php echo esc_html( ucfirst( (string) $meta['category'] ) ); ?></span>
							<span class="bcx-badge"><?php echo esc_html( 'CSS: ' . $css_label ); ?></span>
							<span class="bcx-badge"><?php echo esc_html( 'JS: ' . (string) $meta['js_budget'] ); ?></span>
							<code style="font-size:0.7rem;color:var(--muted-foreground);">shadcn-blocks/<?php echo esc_html( $slug ); ?></code>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		</section>
