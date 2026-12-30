<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
		<!-- TAB 2: SHADCN STYLES & TOKENS -->
		<section class="bcx-admin__panel<?php echo 'styles' === $active_tab ? ' is-active' : ''; ?>" data-panel="styles">
			<div class="bcx-admin__grid-2">
				<div class="bcx-admin__card">
					<h2 style="margin-top:0;font-size:1.125rem;"><?php esc_html_e( 'Official Shadcn Structural Styles', 'shadcn-blocks' ); ?></h2>
					<p style="font-size:0.8125rem;color:var(--muted-foreground);margin-bottom:1rem;"><?php esc_html_e( 'Structural styles transform border-radius, density, control heights, elevation, and typography accents across all blocks.', 'shadcn-blocks' ); ?></p>
					<div class="bcx-admin__grid-2" style="gap:0.75rem;">
						<?php foreach ( $styles as $slug => $st ) : ?>
							<button type="button" class="bcx-style-card bcx-style-pick" data-style="<?php echo esc_attr( $slug ); ?>" aria-pressed="<?php echo ( $active_style === $slug ) ? 'true' : 'false'; ?>">
								<div style="display:flex;justify-content:space-between;align-items:center;width:100%;">
									<strong><?php echo esc_html( $st['label'] ); ?></strong>
									<span class="bcx-badge"><?php echo esc_html( $st['tagline'] ); ?></span>
								</div>
								<span style="font-size:0.75rem;color:var(--muted-foreground);"><?php echo esc_html( $st['description'] ); ?></span>
								<span style="font-size:0.7rem;color:var(--muted-foreground);"><?php echo esc_html( sprintf( __( 'Radius: %1$s · Density: %2$s', 'shadcn-blocks' ), $st['radius'], $st['density'] ) ); ?></span>
							</button>
						<?php endforeach; ?>
					</div>
				</div>

				<div class="bcx-admin__card">
					<h2 style="margin-top:0;font-size:1.125rem;"><?php esc_html_e( 'Live Style Preview', 'shadcn-blocks' ); ?></h2>
					<div id="bcx-live-preview" class="bcx-preview-box" data-shadcn-style="<?php echo esc_attr( $active_style ); ?>" data-theme-palette="<?php echo esc_attr( (string) $settings['palette'] ); ?>">
						<div style="display:flex;justify-content:space-between;align-items:center;margin-block-end:0.75rem;">
							<span class="bcx-badge bcx-badge--primary"><?php echo esc_html( ucfirst( $active_style ) ); ?></span>
							<span style="font-size:0.75rem;color:var(--muted-foreground);"><?php esc_html_e( 'Zero React Frontend', 'shadcn-blocks' ); ?></span>
						</div>
						<h3 style="margin:0 0 0.25rem;font-size:1.05rem;"><?php esc_html_e( 'Deploy faster with Shadcn', 'shadcn-blocks' ); ?></h3>
						<p style="margin:0 0 1rem;font-size:0.8125rem;color:var(--muted-foreground);"><?php esc_html_e( 'Switch between Vega, Nova, Maia, Lyra, Mira, Luma, Sera, and Rhea to preview geometry and density live.', 'shadcn-blocks' ); ?></p>
						<div style="display:flex;flex-direction:column;gap:0.65rem;margin-block-end:1rem;">
							<input type="text" class="bcx-input" value="team@webabc.dev" readonly />
							<div style="display:flex;gap:0.5rem;flex-wrap:wrap;">
								<span class="bcx-btn"><?php esc_html_e( 'Primary Action', 'shadcn-blocks' ); ?></span>
								<span class="bcx-btn bcx-btn--outline"><?php esc_html_e( 'Secondary', 'shadcn-blocks' ); ?></span>
							</div>
						</div>
					</div>

					<hr style="margin-block:1.25rem;border:0;border-block-start:1px solid var(--border);" />

					<div style="display:grid;gap:0.85rem;">
						<label>
							<span class="bcx-label"><?php esc_html_e( 'Color Palette (Standalone Mode)', 'shadcn-blocks' ); ?></span>
							<select id="bcx-palette" class="bcx-select">
								<?php foreach ( $palettes as $p_slug => $p_meta ) : ?>
									<option value="<?php echo esc_attr( $p_slug ); ?>" <?php selected( $settings['palette'], $p_slug ); ?>><?php echo esc_html( $p_meta['label'] ); ?></option>
								<?php endforeach; ?>
							</select>
						</label>
						<label>
							<span class="bcx-label"><?php esc_html_e( 'Color Mode', 'shadcn-blocks' ); ?></span>
							<select id="bcx-color-mode" class="bcx-select">
								<option value="system" <?php selected( $settings['color_mode'], 'system' ); ?>><?php esc_html_e( 'System Auto', 'shadcn-blocks' ); ?></option>
								<option value="light" <?php selected( $settings['color_mode'], 'light' ); ?>><?php esc_html_e( 'Light', 'shadcn-blocks' ); ?></option>
								<option value="dark" <?php selected( $settings['color_mode'], 'dark' ); ?>><?php esc_html_e( 'Dark', 'shadcn-blocks' ); ?></option>
							</select>
						</label>
						<label>
							<span class="bcx-label"><?php esc_html_e( 'Radius Override (optional, blank = use style default)', 'shadcn-blocks' ); ?></span>
							<select id="bcx-radius" class="bcx-select">
								<option value="" <?php selected( $settings['radius'], '' ); ?>><?php esc_html_e( 'Use Active Style Default', 'shadcn-blocks' ); ?></option>
								<option value="0rem" <?php selected( $settings['radius'], '0rem' ); ?>>0rem (Sharp)</option>
								<option value="0.3rem" <?php selected( $settings['radius'], '0.3rem' ); ?>>0.3rem</option>
								<option value="0.5rem" <?php selected( $settings['radius'], '0.5rem' ); ?>>0.5rem</option>
								<option value="0.75rem" <?php selected( $settings['radius'], '0.75rem' ); ?>>0.75rem</option>
								<option value="1rem" <?php selected( $settings['radius'], '1rem' ); ?>>1rem</option>
							</select>
						</label>
						<label>
							<span class="bcx-label"><?php esc_html_e( 'Paste ui.shadcn.com CSS Variables (:root / .dark)', 'shadcn-blocks' ); ?></span>
							<textarea id="bcx-css-import" class="bcx-textarea" rows="3" placeholder=":root { --primary: 221.2 83.2% 53.3%; }"></textarea>
						</label>
						<label>
							<span class="bcx-label"><?php esc_html_e( 'Editor Canvas Width Override (e.g. 1200px, blank = theme default)', 'shadcn-blocks' ); ?></span>
							<input type="text" id="bcx-editor-width" class="bcx-input" value="<?php echo esc_attr( (string) ( $settings['editor_canvas_width'] ?? '' ) ); ?>" placeholder="1280px" />
						</label>
						<label>
							<span class="bcx-label"><?php esc_html_e( 'Global Custom CSS (sitewide :root variables, utility classes & @keyframes)', 'shadcn-blocks' ); ?></span>
							<textarea id="bcx-global-css" class="bcx-textarea" rows="4" placeholder=".gs-highlight { background: var(--accent); }"><?php echo esc_textarea( (string) ( $settings['global_custom_css'] ?? '' ) ); ?></textarea>
						</label>
						<button type="button" class="bcx-btn" id="bcx-save-tokens-btn"><?php esc_html_e( 'Save Styles & Tokens', 'shadcn-blocks' ); ?></button>
					</div>
				</div>
			</div>
		</section>
