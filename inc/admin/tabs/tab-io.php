<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
		<!-- TAB 7: IMPORT / EXPORT -->
		<section class="bcx-admin__panel<?php echo 'io' === $active_tab ? ' is-active' : ''; ?>" data-panel="io">
			<div class="bcx-admin__card">
				<h2 style="margin-top:0;font-size:1.125rem;"><?php esc_html_e( 'Export / Import Configuration JSON', 'shadcn-blocks' ); ?></h2>
				<textarea id="bcx-io-json" class="bcx-textarea" rows="10"><?php echo esc_textarea( (string) wp_json_encode( array( 'settings' => $settings, 'blocks' => $enabled_blocks, 'modules' => $modules ), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES ) ); ?></textarea>
				<div style="margin-top:0.75rem;display:flex;gap:0.5rem;">
					<button type="button" class="bcx-btn" id="bcx-import-json-btn"><?php esc_html_e( 'Import JSON', 'shadcn-blocks' ); ?></button>
				</div>
			</div>
		</section>
