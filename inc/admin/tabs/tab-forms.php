<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
		<!-- TAB 4: FORMS & ENTRIES -->
		<section class="bcx-admin__panel<?php echo 'forms' === $active_tab ? ' is-active' : ''; ?>" data-panel="forms">
			<div class="bcx-admin__card">
				<div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:0.75rem;margin-block-end:1rem;">
					<h2 style="margin:0;font-size:1.125rem;"><?php esc_html_e( 'Form Configuration & Recent Entries', 'shadcn-blocks' ); ?></h2>
					<a class="bcx-btn bcx-btn--outline" href="<?php echo esc_url( $export_url ); ?>"><?php esc_html_e( 'Export CSV', 'shadcn-blocks' ); ?></a>
				</div>
				<div class="bcx-admin__grid-3" style="margin-block-end:1.25rem;">
					<label>
						<span class="bcx-label"><?php esc_html_e( 'Default Recipient Email', 'shadcn-blocks' ); ?></span>
						<input type="email" id="bcx-form-email" class="bcx-input" value="<?php echo esc_attr( (string) $settings['form_default_email'] ); ?>" />
					</label>
					<label>
						<span class="bcx-label"><?php esc_html_e( 'Anti-Spam Provider', 'shadcn-blocks' ); ?></span>
						<select id="bcx-captcha-provider" class="bcx-select">
							<option value="none" <?php selected( $settings['captcha_provider'], 'none' ); ?>><?php esc_html_e( 'Built-in Honeypot + Rate Limit', 'shadcn-blocks' ); ?></option>
							<option value="turnstile" <?php selected( $settings['captcha_provider'], 'turnstile' ); ?>>Cloudflare Turnstile</option>
							<option value="hcaptcha" <?php selected( $settings['captcha_provider'], 'hcaptcha' ); ?>>hCaptcha</option>
							<option value="recaptcha" <?php selected( $settings['captcha_provider'], 'recaptcha' ); ?>>Google reCAPTCHA</option>
						</select>
					</label>
					<label>
						<span class="bcx-label"><?php esc_html_e( 'Captcha Site Key (optional)', 'shadcn-blocks' ); ?></span>
						<input type="text" id="bcx-captcha-key" class="bcx-input" value="<?php echo esc_attr( (string) $settings['captcha_site_key'] ); ?>" />
					</label>
				</div>
				<button type="button" class="bcx-btn" id="bcx-save-forms-btn" style="margin-bottom:1.25rem;"><?php esc_html_e( 'Save Form Settings', 'shadcn-blocks' ); ?></button>

				<table class="bcx-admin__table">
					<thead>
						<tr>
							<th><?php esc_html_e( 'ID', 'shadcn-blocks' ); ?></th>
							<th><?php esc_html_e( 'Submission Title', 'shadcn-blocks' ); ?></th>
							<th><?php esc_html_e( 'Date', 'shadcn-blocks' ); ?></th>
						</tr>
					</thead>
					<tbody>
						<?php if ( empty( $entries ) ) : ?>
							<tr><td colspan="3" style="color:var(--muted-foreground);"><?php esc_html_e( 'No form submissions recorded yet.', 'shadcn-blocks' ); ?></td></tr>
						<?php else : ?>
							<?php foreach ( $entries as $entry ) : ?>
								<tr>
									<td>#<?php echo esc_html( (string) $entry->ID ); ?></td>
									<td><?php echo esc_html( $entry->post_title ); ?></td>
									<td><?php echo esc_html( get_the_date( 'Y-m-d H:i', $entry ) ); ?></td>
								</tr>
							<?php endforeach; ?>
						<?php endif; ?>
					</tbody>
				</table>
			</div>
		</section>
