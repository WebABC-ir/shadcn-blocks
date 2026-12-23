<?php
defined( 'ABSPATH' ) || exit;

shadcn_blocks_enqueue_block_assets( 'shadcn-blocks-form' );

$form_id  = sanitize_key( (string) ( $attributes['formId'] ?? 'contact-form' ) );
$fields   = is_array( $attributes['fields'] ?? null ) ? $attributes['fields'] : array();
$submit   = (string) ( $attributes['submitLabel'] ?? __( 'Send Message', 'shadcn-blocks' ) );
$success  = (string) ( $attributes['successMessage'] ?? __( 'Thanks! Your message has been received.', 'shadcn-blocks' ) );
$redirect = (string) ( $attributes['redirectUrl'] ?? '' );

$form_cfg = array(
	'recipient'    => sanitize_email( (string) ( $attributes['recipientEmail'] ?? '' ) ),
	'webhook'      => esc_url_raw( (string) ( $attributes['webhookUrl'] ?? '' ) ),
	'save'         => ! empty( $attributes['saveEntry'] ),
	'success'      => $success,
	'auto_respond' => ! empty( $attributes['autoRespond'] ),
	'auto_subject' => sanitize_text_field( (string) ( $attributes['autoRespondSubject'] ?? '' ) ),
	'auto_message' => sanitize_textarea_field( (string) ( $attributes['autoRespondMessage'] ?? '' ) ),
);
$all_cfgs = get_option( 'shadcn_blocks_form_configs', array() );
if ( ! is_array( $all_cfgs ) ) {
	$all_cfgs = array();
}
if ( ( $all_cfgs[ $form_id ] ?? null ) !== $form_cfg ) {
	$all_cfgs[ $form_id ] = $form_cfg;
	update_option( 'shadcn_blocks_form_configs', $all_cfgs, false );
}

$plugin_settings  = shadcn_blocks_get_settings();
$captcha_provider = (string) ( $plugin_settings['captcha_provider'] ?? 'none' );
$captcha_site_key = trim( (string) ( $plugin_settings['captcha_site_key'] ?? '' ) );
?>
<form <?php echo get_block_wrapper_attributes( array(
	'class'              => 'bcx-card bcx-card__inner bcx-form',
	'data-form-id'       => $form_id,
	'data-endpoint'      => esc_url_raw( rest_url( 'shadcn-blocks/v1/form/submit' ) ),
	'data-nonce'         => wp_create_nonce( 'wp_rest' ),
	'data-form-nonce'    => wp_create_nonce( 'shadcn_blocks_form_' . $form_id ),
	'data-success-msg'   => $success,
	'data-redirect'      => esc_url( $redirect ),
	'data-sending-label' => __( 'Sending...', 'shadcn-blocks' ),
) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<input type="text" name="bcx_hp" value="" tabindex="-1" autocomplete="off" style="position:absolute;inset-inline-start:-9999px;" aria-hidden="true" />
	<div class="bcx-form-grid">
		<?php foreach ( $fields as $f ) : ?>
			<?php
			$fname = sanitize_key( (string) ( $f['name'] ?? 'field' ) );
			$label = (string) ( $f['label'] ?? '' );
			$type  = sanitize_key( (string) ( $f['type'] ?? 'text' ) );
			$ph    = (string) ( $f['placeholder'] ?? '' );
			$req   = ! empty( $f['required'] );
			$full  = 'half' !== ( $f['width'] ?? 'full' );
			$fid   = wp_unique_id( 'bcx-f-' );
			$sif   = sanitize_key( (string) ( $f['showIfField'] ?? '' ) );
			$siv   = (string) ( $f['showIfValue'] ?? '' );

			if ( 'hidden' === $type ) {
				echo '<input type="hidden" name="' . esc_attr( $fname ) . '" value="' . esc_attr( $ph ) . '" />';
				continue;
			}
			$cond_attrs = '' !== $sif
				? ' data-show-if-field="' . esc_attr( $sif ) . '" data-show-if-value="' . esc_attr( $siv ) . '"'
				: '';
			?>
			<div class="<?php echo $full ? 'bcx-form-field--full' : ''; ?>"<?php echo $cond_attrs; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
				<?php if ( 'checkbox' === $type ) : ?>
					<label style="display:flex;align-items:center;gap:0.5rem;font-size:0.875rem;cursor:pointer;">
						<input type="checkbox" name="<?php echo esc_attr( $fname ); ?>" value="1" <?php echo $req ? 'required' : ''; ?> />
						<span><?php echo esc_html( $label ); ?></span>
					</label>
				<?php elseif ( 'radio' === $type ) : ?>
					<?php $opts = array_filter( array_map( 'trim', explode( ',', (string) ( $f['options'] ?? '' ) ) ) ); ?>
					<span class="bcx-label"><?php echo esc_html( $label ); ?><?php echo $req ? ' <span aria-hidden="true">*</span>' : ''; ?></span>
					<div style="display:flex;flex-wrap:wrap;gap:0.875rem;">
						<?php foreach ( $opts as $opt ) : ?>
							<label style="display:inline-flex;align-items:center;gap:0.4rem;font-size:0.875rem;cursor:pointer;">
								<input type="radio" name="<?php echo esc_attr( $fname ); ?>" value="<?php echo esc_attr( $opt ); ?>" <?php echo $req ? 'required' : ''; ?> />
								<span><?php echo esc_html( $opt ); ?></span>
							</label>
						<?php endforeach; ?>
					</div>
				<?php else : ?>
					<label class="bcx-label" for="<?php echo esc_attr( $fid ); ?>">
						<?php echo esc_html( $label ); ?><?php echo $req ? ' <span aria-hidden="true">*</span>' : ''; ?>
					</label>
					<?php if ( 'textarea' === $type ) : ?>
						<textarea id="<?php echo esc_attr( $fid ); ?>" name="<?php echo esc_attr( $fname ); ?>" class="bcx-textarea" rows="4" placeholder="<?php echo esc_attr( $ph ); ?>" <?php echo $req ? 'required' : ''; ?>></textarea>
					<?php elseif ( 'select' === $type ) : ?>
						<?php $opts = array_filter( array_map( 'trim', explode( ',', (string) ( $f['options'] ?? '' ) ) ) ); ?>
						<select id="<?php echo esc_attr( $fid ); ?>" name="<?php echo esc_attr( $fname ); ?>" class="bcx-select" <?php echo $req ? 'required' : ''; ?>>
							<?php foreach ( $opts as $opt ) : ?>
								<option value="<?php echo esc_attr( $opt ); ?>"><?php echo esc_html( $opt ); ?></option>
							<?php endforeach; ?>
						</select>
					<?php else : ?>
						<?php $html_type = in_array( $type, array( 'text', 'email', 'tel', 'url', 'number', 'date', 'time' ), true ) ? $type : 'text'; ?>
						<input id="<?php echo esc_attr( $fid ); ?>" type="<?php echo esc_attr( $html_type ); ?>" name="<?php echo esc_attr( $fname ); ?>" class="bcx-input" placeholder="<?php echo esc_attr( $ph ); ?>" <?php echo $req ? 'required' : ''; ?> />
					<?php endif; ?>
				<?php endif; ?>
			</div>
		<?php endforeach; ?>
	</div>
	<?php if ( 'none' !== $captcha_provider && '' !== $captcha_site_key ) : ?>
		<div class="bcx-form-captcha" style="margin-block-start:1rem;">
			<?php if ( 'turnstile' === $captcha_provider ) : ?>
				<?php
				shadcn_blocks_add_preconnect_origin( 'https://challenges.cloudflare.com' );
				wp_enqueue_script( 'shadcn-blocks-turnstile', 'https://challenges.cloudflare.com/turnstile/v0/api.js', array(), null, array( 'in_footer' => true, 'strategy' => 'defer' ) );
				?>
				<div class="cf-turnstile" data-sitekey="<?php echo esc_attr( $captcha_site_key ); ?>"></div>
			<?php elseif ( 'hcaptcha' === $captcha_provider ) : ?>
				<?php
				shadcn_blocks_add_preconnect_origin( 'https://js.hcaptcha.com' );
				wp_enqueue_script( 'shadcn-blocks-hcaptcha', 'https://js.hcaptcha.com/1/api.js', array(), null, array( 'in_footer' => true, 'strategy' => 'defer' ) );
				?>
				<div class="h-captcha" data-sitekey="<?php echo esc_attr( $captcha_site_key ); ?>"></div>
			<?php elseif ( 'recaptcha' === $captcha_provider ) : ?>
				<?php
				shadcn_blocks_add_preconnect_origin( 'https://www.google.com' );
				wp_enqueue_script( 'shadcn-blocks-recaptcha', 'https://www.google.com/recaptcha/api.js', array(), null, array( 'in_footer' => true, 'strategy' => 'defer' ) );
				?>
				<div class="g-recaptcha" data-sitekey="<?php echo esc_attr( $captcha_site_key ); ?>"></div>
			<?php endif; ?>
		</div>
	<?php endif; ?>
	<div style="margin-block-start:1.25rem;display:flex;align-items:center;gap:1rem;flex-wrap:wrap;">
		<button type="submit" class="bcx-btn"><?php echo esc_html( $submit ); ?></button>
		<div data-bcx-form-status role="status" aria-live="polite" style="font-size:0.875rem;color:var(--muted-foreground);" hidden></div>
	</div>
</form>
