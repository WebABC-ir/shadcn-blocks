<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
		<!-- TAB 4B: WOOKIT -->
		<section class="bcx-admin__panel<?php echo 'shopkit' === $active_tab ? ' is-active' : ''; ?>" data-panel="shopkit">
			<div class="bcx-admin__card">
				<div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:0.75rem;margin-block-end:1rem;">
					<h2 style="margin:0;font-size:1.125rem;"><?php esc_html_e( 'WooCommerce WooKit Settings', 'shadcn-blocks' ); ?></h2>
					<div style="display:flex;gap:0.5rem;">
						<span class="bcx-badge <?php echo $wc_active ? 'bcx-badge--primary' : ''; ?>"><?php echo $wc_active ? esc_html__( 'WooCommerce Active', 'shadcn-blocks' ) : esc_html__( 'WooCommerce Inactive', 'shadcn-blocks' ); ?></span>
						<span class="bcx-badge"><?php echo ! empty( $modules['shop-kit'] ) ? esc_html__( 'Module Enabled', 'shadcn-blocks' ) : esc_html__( 'Module Disabled', 'shadcn-blocks' ); ?></span>
					</div>
				</div>
				<?php if ( ! $wc_active ) : ?>
					<p style="margin:0 0 1rem;font-size:0.8125rem;color:var(--muted-foreground);"><?php esc_html_e( 'Options saved here take effect automatically once WooCommerce is active and the shop-kit module is enabled.', 'shadcn-blocks' ); ?></p>
				<?php endif; ?>

				<h3 style="margin:0 0 0.75rem;font-size:1rem;"><?php esc_html_e( 'Dynamic Cart & Checkout Notice', 'shadcn-blocks' ); ?></h3>
				<div style="display:grid;gap:0.85rem;margin-block-end:1.25rem;">
					<label style="display:flex;align-items:center;gap:0.5rem;">
						<input type="checkbox" id="bcx-sk-notice-enabled" <?php checked( ! empty( $sk_notice['enabled'] ) ); ?> />
						<span><?php esc_html_e( 'Enable dynamic cart/checkout notice banner', 'shadcn-blocks' ); ?></span>
					</label>
					<label>
						<span class="bcx-label"><?php esc_html_e( 'Message (use {remaining} for dynamic amount left to reach Max Subtotal)', 'shadcn-blocks' ); ?></span>
						<input type="text" id="bcx-sk-notice-message" class="bcx-input" value="<?php echo esc_attr( (string) ( $sk_notice['message'] ?? '' ) ); ?>" placeholder="<?php esc_attr_e( 'Add {remaining} more for free shipping!', 'shadcn-blocks' ); ?>" />
					</label>
					<div class="bcx-admin__grid-2" style="gap:0.75rem;">
						<label>
							<span class="bcx-label"><?php esc_html_e( 'Min Subtotal (0 = no minimum)', 'shadcn-blocks' ); ?></span>
							<input type="number" step="0.01" min="0" id="bcx-sk-notice-min" class="bcx-input" value="<?php echo esc_attr( (string) ( $sk_notice['min_subtotal'] ?? 0 ) ); ?>" />
						</label>
						<label>
							<span class="bcx-label"><?php esc_html_e( 'Max Subtotal (threshold for {remaining})', 'shadcn-blocks' ); ?></span>
							<input type="number" step="0.01" min="0" id="bcx-sk-notice-max" class="bcx-input" value="<?php echo esc_attr( (string) ( $sk_notice['max_subtotal'] ?? 0 ) ); ?>" />
						</label>
					</div>
					<div class="bcx-admin__grid-2" style="gap:0.75rem;">
						<label>
							<span class="bcx-label"><?php esc_html_e( 'CTA Label (optional)', 'shadcn-blocks' ); ?></span>
							<input type="text" id="bcx-sk-notice-cta-label" class="bcx-input" value="<?php echo esc_attr( (string) ( $sk_notice['cta_label'] ?? '' ) ); ?>" placeholder="<?php esc_attr_e( 'Continue shopping', 'shadcn-blocks' ); ?>" />
						</label>
						<label>
							<span class="bcx-label"><?php esc_html_e( 'CTA URL (optional)', 'shadcn-blocks' ); ?></span>
							<input type="url" id="bcx-sk-notice-cta-url" class="bcx-input" value="<?php echo esc_attr( (string) ( $sk_notice['cta_url'] ?? '' ) ); ?>" placeholder="/shop/" />
						</label>
					</div>
				</div>

				<hr style="margin-block:1.25rem;border:0;border-block-start:1px solid var(--border);" />

				<h3 style="margin:0 0 0.75rem;font-size:1rem;"><?php esc_html_e( '1-Click Checkout Order Bump', 'shadcn-blocks' ); ?></h3>
				<div style="display:grid;gap:0.85rem;margin-block-end:1.25rem;">
					<label style="display:flex;align-items:center;gap:0.5rem;">
						<input type="checkbox" id="bcx-sk-bump-enabled" <?php checked( ! empty( $sk_bump['enabled'] ) ); ?> />
						<span><?php esc_html_e( 'Enable 1-click order bump above the Place Order button', 'shadcn-blocks' ); ?></span>
					</label>
					<div class="bcx-admin__grid-2" style="gap:0.75rem;">
						<label>
							<span class="bcx-label"><?php esc_html_e( 'Bump Product', 'shadcn-blocks' ); ?></span>
							<?php if ( ! empty( $sk_products ) ) : ?>
								<select id="bcx-sk-bump-product" class="bcx-select">
									<option value="0"><?php esc_html_e( '— Select product —', 'shadcn-blocks' ); ?></option>
									<?php foreach ( $sk_products as $p ) : ?>
										<option value="<?php echo esc_attr( (string) $p->ID ); ?>" <?php selected( absint( $sk_bump['product_id'] ?? 0 ), $p->ID ); ?>><?php echo esc_html( $p->post_title . ' (#' . $p->ID . ')' ); ?></option>
									<?php endforeach; ?>
								</select>
							<?php else : ?>
								<input type="number" min="0" id="bcx-sk-bump-product" class="bcx-input" value="<?php echo esc_attr( (string) absint( $sk_bump['product_id'] ?? 0 ) ); ?>" placeholder="<?php esc_attr_e( 'Product ID', 'shadcn-blocks' ); ?>" />
							<?php endif; ?>
						</label>
						<label>
							<span class="bcx-label"><?php esc_html_e( 'Badge Label', 'shadcn-blocks' ); ?></span>
							<input type="text" id="bcx-sk-bump-badge" class="bcx-input" value="<?php echo esc_attr( (string) ( $sk_bump['badge'] ?? '' ) ); ?>" placeholder="<?php esc_attr_e( 'One-Time Offer', 'shadcn-blocks' ); ?>" />
						</label>
					</div>
					<label>
						<span class="bcx-label"><?php esc_html_e( 'Headline (blank = Add {Product Name} to your order)', 'shadcn-blocks' ); ?></span>
						<input type="text" id="bcx-sk-bump-headline" class="bcx-input" value="<?php echo esc_attr( (string) ( $sk_bump['headline'] ?? '' ) ); ?>" />
					</label>
					<label>
						<span class="bcx-label"><?php esc_html_e( 'Short Description (blank = product short description)', 'shadcn-blocks' ); ?></span>
						<textarea id="bcx-sk-bump-desc" class="bcx-textarea" rows="2"><?php echo esc_textarea( (string) ( $sk_bump['description'] ?? '' ) ); ?></textarea>
					</label>
				</div>

				<hr style="margin-block:1.25rem;border:0;border-block-start:1px solid var(--border);" />

				<h3 style="margin:0 0 0.75rem;font-size:1rem;"><?php esc_html_e( 'Custom Add-to-Cart Button Text', 'shadcn-blocks' ); ?></h3>
				<div class="bcx-admin__grid-3" style="gap:0.75rem;margin-block-end:1.25rem;">
					<label>
						<span class="bcx-label"><?php esc_html_e( 'Simple Product (Archive)', 'shadcn-blocks' ); ?></span>
						<input type="text" id="bcx-sk-atc-simple" class="bcx-input" value="<?php echo esc_attr( (string) ( $sk_atc['simple'] ?? '' ) ); ?>" placeholder="<?php esc_attr_e( 'Add to cart', 'shadcn-blocks' ); ?>" />
					</label>
					<label>
						<span class="bcx-label"><?php esc_html_e( 'Variable Product (Archive)', 'shadcn-blocks' ); ?></span>
						<input type="text" id="bcx-sk-atc-variable" class="bcx-input" value="<?php echo esc_attr( (string) ( $sk_atc['variable'] ?? '' ) ); ?>" placeholder="<?php esc_attr_e( 'Select options', 'shadcn-blocks' ); ?>" />
					</label>
					<label>
						<span class="bcx-label"><?php esc_html_e( 'Single Product Page', 'shadcn-blocks' ); ?></span>
						<input type="text" id="bcx-sk-atc-single" class="bcx-input" value="<?php echo esc_attr( (string) ( $sk_atc['single'] ?? '' ) ); ?>" placeholder="<?php esc_attr_e( 'Add to cart', 'shadcn-blocks' ); ?>" />
					</label>
					<label>
						<span class="bcx-label"><?php esc_html_e( 'Grouped Product (Archive)', 'shadcn-blocks' ); ?></span>
						<input type="text" id="bcx-sk-atc-grouped" class="bcx-input" value="<?php echo esc_attr( (string) ( $sk_atc['grouped'] ?? '' ) ); ?>" placeholder="<?php esc_attr_e( 'View products', 'shadcn-blocks' ); ?>" />
					</label>
					<label>
						<span class="bcx-label"><?php esc_html_e( 'External Product (Archive)', 'shadcn-blocks' ); ?></span>
						<input type="text" id="bcx-sk-atc-external" class="bcx-input" value="<?php echo esc_attr( (string) ( $sk_atc['external'] ?? '' ) ); ?>" placeholder="<?php esc_attr_e( 'Buy product', 'shadcn-blocks' ); ?>" />
					</label>
				</div>

				<hr style="margin-block:1.25rem;border:0;border-block-start:1px solid var(--border);" />

				<h3 style="margin:0 0 0.75rem;font-size:1rem;"><?php esc_html_e( 'Variations, Swatches & Snackbar Notices', 'shadcn-blocks' ); ?></h3>
				<div class="bcx-admin__grid-3" style="gap:0.75rem;margin-block-end:1.25rem;align-items:center;">
					<label>
						<span class="bcx-label"><?php esc_html_e( 'Variable Product Price Format', 'shadcn-blocks' ); ?></span>
						<select id="bcx-sk-var-price" class="bcx-select">
							<option value="range" <?php selected( $sk_var_price, 'range' ); ?>><?php esc_html_e( 'Default Range ($10 – $50)', 'shadcn-blocks' ); ?></option>
							<option value="low" <?php selected( $sk_var_price, 'low' ); ?>><?php esc_html_e( 'Lowest Only (From $10)', 'shadcn-blocks' ); ?></option>
							<option value="high" <?php selected( $sk_var_price, 'high' ); ?>><?php esc_html_e( 'Highest Only (Up to $50)', 'shadcn-blocks' ); ?></option>
						</select>
					</label>
					<label style="display:flex;align-items:center;gap:0.5rem;">
						<input type="checkbox" id="bcx-sk-swatches-enabled" <?php checked( $sk_swatches ); ?> />
						<span><?php esc_html_e( 'Zero-jQuery Variation Swatches', 'shadcn-blocks' ); ?></span>
					</label>
					<label style="display:flex;align-items:center;gap:0.5rem;">
						<input type="checkbox" id="bcx-sk-snackbar-enabled" <?php checked( $sk_snackbar ); ?> />
						<span><?php esc_html_e( 'Floating OKLCH Snackbar Notices', 'shadcn-blocks' ); ?></span>
					</label>
					<label style="display:flex;align-items:center;gap:0.5rem;">
						<input type="checkbox" id="bcx-sk-catalog-mode" <?php checked( $sk_catalog ); ?> />
						<span><?php esc_html_e( 'Catalog mode (hide purchase actions)', 'shadcn-blocks' ); ?></span>
					</label>
					<label style="display:flex;align-items:center;gap:0.5rem;">
						<input type="checkbox" id="bcx-sk-show-variations" <?php checked( $sk_variations ); ?> />
						<span><?php esc_html_e( 'Show single variations in the catalog', 'shadcn-blocks' ); ?></span>
					</label>
				</div>

				<hr style="margin-block:1.25rem;border:0;border-block-start:1px solid var(--border);" />

				<h3 style="margin:0 0 0.75rem;font-size:1rem;"><?php esc_html_e( 'Checkout Field Manager Lite', 'shadcn-blocks' ); ?></h3>
				<div class="bcx-admin__grid-3" style="gap:0.75rem;margin-block-end:1.25rem;">
					<label style="display:flex;align-items:center;gap:0.5rem;">
						<input type="checkbox" id="bcx-sk-cf-company" <?php checked( ! empty( $sk_checkout['hide_company'] ) ); ?> />
						<span><?php esc_html_e( 'Hide Company field', 'shadcn-blocks' ); ?></span>
					</label>
					<label style="display:flex;align-items:center;gap:0.5rem;">
						<input type="checkbox" id="bcx-sk-cf-address2" <?php checked( ! empty( $sk_checkout['hide_address_2'] ) ); ?> />
						<span><?php esc_html_e( 'Hide Address Line 2', 'shadcn-blocks' ); ?></span>
					</label>
					<label style="display:flex;align-items:center;gap:0.5rem;">
						<input type="checkbox" id="bcx-sk-cf-phone" <?php checked( ! empty( $sk_checkout['hide_phone'] ) ); ?> />
						<span><?php esc_html_e( 'Hide Billing Phone', 'shadcn-blocks' ); ?></span>
					</label>
					<label style="display:flex;align-items:center;gap:0.5rem;">
						<input type="checkbox" id="bcx-sk-cf-opt-phone" <?php checked( ! empty( $sk_checkout['optional_phone'] ) ); ?> />
						<span><?php esc_html_e( 'Make Phone Optional', 'shadcn-blocks' ); ?></span>
					</label>
					<label style="display:flex;align-items:center;gap:0.5rem;">
						<input type="checkbox" id="bcx-sk-cf-notes" <?php checked( ! empty( $sk_checkout['hide_order_notes'] ) ); ?> />
						<span><?php esc_html_e( 'Hide Order Notes', 'shadcn-blocks' ); ?></span>
					</label>
				</div>

				<button type="button" class="bcx-btn" id="bcx-save-shopkit-btn"><?php esc_html_e( 'Save WooKit Settings', 'shadcn-blocks' ); ?></button>
			</div>
		</section>
