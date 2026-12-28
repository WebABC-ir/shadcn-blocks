<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
		<!-- TAB 3: EXTENSIONS & GOVERNANCE -->
		<section class="bcx-admin__panel<?php echo 'extensions' === $active_tab ? ' is-active' : ''; ?>" data-panel="extensions">
			<div class="bcx-admin__card">
				<?php
				$mod_cats   = function_exists( 'shadcn_blocks_get_module_categories' ) ? shadcn_blocks_get_module_categories() : array( 'general' => __( 'Extensions', 'shadcn-blocks' ) );
				$mod_active = count( array_filter( $modules ) );
				?>
				<div style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:0.75rem;margin-block-end:1.25rem;">
					<div>
						<h2 style="margin:0;font-size:1.05rem;"><?php esc_html_e( 'Extension Modules', 'shadcn-blocks' ); ?></h2>
						<p style="margin:0.2rem 0 0;font-size:0.8125rem;color:var(--muted-foreground);"><?php esc_html_e( 'Disabled modules incur zero PHP parse and zero frontend asset overhead.', 'shadcn-blocks' ); ?></p>
					</div>
					<div style="display:flex;gap:0.5rem;align-items:center;">
						<span class="bcx-badge bcx-badge--primary"><?php echo esc_html( sprintf( __( '%1$d / %2$d Active', 'shadcn-blocks' ), $mod_active, count( $mod_catalog ) ) ); ?></span>
						<span class="bcx-badge"><?php echo esc_html( sprintf( __( 'JIT Cache: %d', 'shadcn-blocks' ), (int) $jit_stats['transient_count'] ) ); ?></span>
					</div>
				</div>

				<?php foreach ( $mod_cats as $cat_key => $cat_label ) : ?>
					<?php
					$cat_items = array_filter( $mod_catalog, static fn( array $m ): bool => ( (string) ( $m['category'] ?? 'general' ) ) === $cat_key );
					if ( empty( $cat_items ) ) {
						continue;
					}
					?>
					<div class="bcx-cat-group">
						<h3 class="bcx-cat-group__title">
							<span><?php echo esc_html( $cat_label ); ?></span>
							<span class="bcx-badge"><?php echo (int) count( $cat_items ); ?></span>
						</h3>
						<div class="bcx-admin__grid-3">
							<?php foreach ( $cat_items as $m_slug => $m_meta ) : ?>
								<div class="bcx-block-card">
									<div style="display:flex;justify-content:space-between;align-items:flex-start;gap:0.75rem;">
										<strong style="font-size:0.875rem;line-height:1.35;"><?php echo esc_html( (string) $m_meta['label'] ); ?></strong>
										<button type="button" class="bcx-switch bcx-module-toggle" role="switch" aria-checked="<?php echo ! empty( $modules[ $m_slug ] ) ? 'true' : 'false'; ?>" data-module="<?php echo esc_attr( $m_slug ); ?>" aria-label="<?php echo esc_attr( (string) $m_meta['label'] ); ?>">
											<span class="bcx-switch__thumb"></span>
										</button>
									</div>
									<p style="margin:0;font-size:0.78125rem;line-height:1.45;color:var(--muted-foreground);"><?php echo esc_html( (string) $m_meta['description'] ); ?></p>
								</div>
							<?php endforeach; ?>
						</div>
					</div>
				<?php endforeach; ?>
			</div>

			<div class="bcx-admin__card">
				<h2 style="margin:0 0 0.75rem;font-size:1.05rem;"><?php esc_html_e( 'Governance & Standalone Maintenance Mode', 'shadcn-blocks' ); ?></h2>
				<div style="margin-block-end:1.15rem;">
					<label style="display:flex;align-items:center;gap:0.5rem;font-size:0.875rem;">
						<input type="checkbox" id="bcx-role-lock" <?php checked( ! empty( $settings['role_lock_non_admins'] ) ); ?> />
						<span><?php esc_html_e( 'Lock design & style panels for non-administrator roles (Content-Only Governance)', 'shadcn-blocks' ); ?></span>
					</label>
				</div>
				<div class="bcx-admin__grid-3" style="margin-bottom:1rem;">
					<label style="display:flex;align-items:center;gap:0.5rem;font-size:0.875rem;">
						<input type="checkbox" id="bcx-maint-enabled" <?php checked( ! empty( $settings['maintenance_enabled'] ) ); ?> />
						<span><?php esc_html_e( 'Enable Maintenance / Coming Soon Screen', 'shadcn-blocks' ); ?></span>
					</label>
					<label>
						<span class="bcx-label"><?php esc_html_e( 'HTTP Status Mode', 'shadcn-blocks' ); ?></span>
						<select id="bcx-maint-mode" class="bcx-select">
							<option value="503" <?php selected( $settings['maintenance_mode'] ?? '503', '503' ); ?>>503 Maintenance (Retry-After)</option>
							<option value="200" <?php selected( $settings['maintenance_mode'] ?? '503', '200' ); ?>>200 Coming Soon</option>
						</select>
					</label>
					<label>
						<span class="bcx-label"><?php esc_html_e( 'Headline', 'shadcn-blocks' ); ?></span>
						<input type="text" id="bcx-maint-title" class="bcx-input" value="<?php echo esc_attr( (string) ( $settings['maintenance_title'] ?? '' ) ); ?>" />
					</label>
				</div>
				<label style="display:block;margin-bottom:1rem;">
					<span class="bcx-label"><?php esc_html_e( 'Message', 'shadcn-blocks' ); ?></span>
					<input type="text" id="bcx-maint-msg" class="bcx-input" value="<?php echo esc_attr( (string) ( $settings['maintenance_message'] ?? '' ) ); ?>" />
				</label>
				<button type="button" class="bcx-btn" id="bcx-save-gov-btn"><?php esc_html_e( 'Save Extensions & Governance', 'shadcn-blocks' ); ?></button>
			</div>
		</section>
