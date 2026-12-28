<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
		<!-- TAB: CONVERSIONS -->
		<section class="bcx-admin__panel<?php echo 'conversions' === $active_tab ? ' is-active' : ''; ?>" data-panel="conversions">
			<div class="bcx-admin__card">
				<div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:0.75rem;margin-block-end:1rem;">
					<div>
						<h2 style="margin:0;font-size:1.125rem;"><?php esc_html_e( 'Conversions (Popups, Slide-ins, Banners & In-Content)', 'shadcn-blocks' ); ?></h2>
						<p style="margin:0.25rem 0 0;font-size:0.8125rem;color:var(--muted-foreground);"><?php esc_html_e( 'Zero-bloat native <dialog> popups and logical LTR/RTL slide-ins with scheduling, UTM/referrer targeting, and local beacon counters.', 'shadcn-blocks' ); ?></p>
					</div>
					<div style="display:flex;gap:0.5rem;flex-wrap:wrap;">
						<a class="bcx-btn bcx-btn--outline" href="<?php echo esc_url( admin_url( 'edit.php?post_type=shadcn_conversion' ) ); ?>"><?php esc_html_e( 'Manage All', 'shadcn-blocks' ); ?></a>
						<a class="bcx-btn" href="<?php echo esc_url( admin_url( 'post-new.php?post_type=shadcn_conversion' ) ); ?>"><?php esc_html_e( 'Add New Conversion', 'shadcn-blocks' ); ?></a>
					</div>
				</div>
				<table class="bcx-admin__table">
					<thead>
						<tr>
							<th><?php esc_html_e( 'Title', 'shadcn-blocks' ); ?></th>
							<th><?php esc_html_e( 'Type', 'shadcn-blocks' ); ?></th>
							<th><?php esc_html_e( 'Trigger', 'shadcn-blocks' ); ?></th>
							<th><?php esc_html_e( 'Target', 'shadcn-blocks' ); ?></th>
							<th><?php esc_html_e( 'Status', 'shadcn-blocks' ); ?></th>
							<th><?php esc_html_e( 'Impressions / Conversions', 'shadcn-blocks' ); ?></th>
							<th><?php esc_html_e( 'Actions', 'shadcn-blocks' ); ?></th>
						</tr>
					</thead>
					<tbody>
						<?php if ( empty( $conversions ) ) : ?>
							<tr><td colspan="7" style="color:var(--muted-foreground);"><?php esc_html_e( 'No conversions created yet. Click "Add New Conversion" to create your first popup, slide-in, or banner.', 'shadcn-blocks' ); ?></td></tr>
						<?php else : ?>
							<?php foreach ( $conversions as $conv ) : ?>
								<?php
								$c_type = (string) get_post_meta( $conv->ID, '_bcx_conv_type', true ) ?: 'popup';
								$c_trig = (string) get_post_meta( $conv->ID, '_bcx_conv_trigger', true ) ?: 'time';
								$c_targ = (string) get_post_meta( $conv->ID, '_bcx_conv_target', true ) ?: 'all';
								$c_imp  = (int) get_post_meta( $conv->ID, '_bcx_conv_impressions', true );
								$c_hit  = (int) get_post_meta( $conv->ID, '_bcx_conv_conversions', true );
								$c_cvr  = $c_imp > 0 ? number_format( ( $c_hit / $c_imp ) * 100, 1 ) . '%' : '—';
								?>
								<tr>
									<td><strong><a href="<?php echo esc_url( (string) get_edit_post_link( $conv->ID ) ); ?>"><?php echo esc_html( $conv->post_title ?: __( '(Untitled)', 'shadcn-blocks' ) ); ?></a></strong></td>
									<td><span class="bcx-badge"><?php echo esc_html( str_replace( '_', ' ', ucfirst( $c_type ) ) ); ?></span></td>
									<td><?php echo esc_html( str_replace( '_', ' ', ucfirst( $c_trig ) ) ); ?></td>
									<td><?php echo esc_html( str_replace( '_', ' ', ucfirst( $c_targ ) ) ); ?></td>
									<td><span class="bcx-badge <?php echo 'publish' === $conv->post_status ? 'bcx-badge--primary' : ''; ?>"><?php echo esc_html( ucfirst( $conv->post_status ) ); ?></span></td>
									<td><?php echo esc_html( sprintf( '%d / %d (%s)', $c_imp, $c_hit, $c_cvr ) ); ?></td>
									<td><a class="bcx-btn bcx-btn--outline bcx-btn--sm" href="<?php echo esc_url( (string) get_edit_post_link( $conv->ID ) ); ?>"><?php esc_html_e( 'Edit', 'shadcn-blocks' ); ?></a></td>
								</tr>
							<?php endforeach; ?>
						<?php endif; ?>
					</tbody>
				</table>
			</div>
		</section>
