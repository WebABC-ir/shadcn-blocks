<?php
defined( 'ABSPATH' ) || exit;

shadcn_blocks_enqueue_block_assets( 'shadcn-blocks-form' );
shadcn_blocks_enqueue_web_component( 'inline-validation', 'loading-button', 'motion' );

$form_id  = sanitize_key( (string) ( $attributes['formId'] ?? 'contact-form' ) );
$fields   = is_array( $attributes['fields'] ?? null ) ? $attributes['fields'] : array();
$submit   = (string) ( $attributes['submitLabel'] ?? __( 'Send Message', 'shadcn-blocks' ) );
$success  = (string) ( $attributes['successMessage'] ?? __( 'Thanks! Your message has been received.', 'shadcn-blocks' ) );
$redirect = (string) ( $attributes['redirectUrl'] ?? '' );

$post_id = 0;
if ( isset( $block ) && $block instanceof WP_Block ) {
	$post_id = (int) ( $block->context['postId'] ?? 0 );
}
if ( $post_id <= 0 ) {
	$post_id = (int) get_the_ID();
}

$plugin_settings  = shadcn_blocks_get_settings();
$captcha_provider = (string) ( $plugin_settings['captcha_provider'] ?? 'none' );
$captcha_site_key = trim( (string) ( $plugin_settings['captcha_site_key'] ?? '' ) );
?>
<form <?php echo get_block_wrapper_attributes( array(
	'class'              => 'bcx-card bcx-card__inner bcx-form',
	'data-form-id'       => $form_id,
	'data-post-id'       => (string) $post_id,
	'data-endpoint'      => esc_url_raw( rest_url( 'shadcn-blocks/v1/form/submit' ) ),
	'data-nonce'         => wp_create_nonce( 'wp_rest' ),
	'data-form-nonce'    => wp_create_nonce( 'shadcn_blocks_form_' . $form_id ),
	'data-success-msg'   => $success,
	'data-redirect'      => esc_url( $redirect ),
	'data-sending-label' => __( 'Sending...', 'shadcn-blocks' ),
	'novalidate'         => 'novalidate',
) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<input type="text" name="bcx_hp" value="" tabindex="-1" autocomplete="off" class="bcx-form-hp" aria-hidden="true" />
	<div class="bcx-form-grid">
		<?php foreach ( $fields as $f ) : ?>
			<?php
			$fname = sanitize_key( (string) ( $f['name'] ?? 'field' ) );
			$label = (string) ( $f['label'] ?? '' );
			$type  = sanitize_key( (string) ( $f['type'] ?? 'text' ) );
			$ph    = (string) ( $f['placeholder'] ?? '' );
			$desc  = (string) ( $f['description'] ?? '' );
			$pref  = (string) ( $f['prefix'] ?? '' );
			$suff  = (string) ( $f['suffix'] ?? '' );
			$req   = ! empty( $f['required'] );
			$full  = 'half' !== ( $f['width'] ?? 'full' );
			$fid   = wp_unique_id( 'bcx-f-' );
			$desc_id = '' !== $desc ? $fid . '-desc' : '';
			$err_id  = $fid . '-err';
			$sif   = sanitize_key( (string) ( $f['showIfField'] ?? '' ) );
			$siv   = (string) ( $f['showIfValue'] ?? '' );

			if ( 'hidden' === $type ) {
				echo '<input type="hidden" name="' . esc_attr( $fname ) . '" value="' . esc_attr( $ph ) . '" />';
				continue;
			}
			$cond_attrs = '' !== $sif
				? ' data-show-if-field="' . esc_attr( $sif ) . '" data-show-if-value="' . esc_attr( $siv ) . '"'
				: '';
			$described_by = trim( $desc_id . ' ' . $err_id );
			?>
			<div class="bcx-form-field<?php echo $full ? ' bcx-form-field--full' : ''; ?>"<?php echo $cond_attrs; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
				<?php if ( 'checkbox' === $type ) : ?>
					<label class="bcx-form-check" for="<?php echo esc_attr( $fid ); ?>">
						<input id="<?php echo esc_attr( $fid ); ?>" type="checkbox" class="bcx-checkbox" name="<?php echo esc_attr( $fname ); ?>" value="1" aria-describedby="<?php echo esc_attr( $described_by ); ?>" <?php echo $req ? 'required' : ''; ?> />
						<span><?php echo esc_html( $label ); ?><?php echo $req ? ' <span aria-hidden="true">*</span>' : ''; ?></span>
					</label>
				<?php elseif ( 'switch' === $type ) : ?>
					<div class="bcx-form-switch-row">
						<div>
							<label class="bcx-label" for="<?php echo esc_attr( $fid ); ?>"><?php echo esc_html( $label ); ?></label>
							<?php if ( '' !== $desc ) : ?><span id="<?php echo esc_attr( $desc_id ); ?>" class="bcx-field-desc"><?php echo esc_html( $desc ); ?></span><?php endif; ?>
						</div>
						<input type="hidden" name="<?php echo esc_attr( $fname ); ?>" value="0" data-bcx-switch-val />
						<button id="<?php echo esc_attr( $fid ); ?>" type="button" class="bcx-switch" role="switch" aria-checked="false" data-bcx-form-switch aria-label="<?php echo esc_attr( $label ); ?>">
							<span class="bcx-switch__thumb" aria-hidden="true"></span>
						</button>
					</div>
				<?php elseif ( 'radio' === $type ) : ?>
					<?php
					$opts = array_filter( array_map( 'trim', explode( ',', (string) ( $f['options'] ?? '' ) ) ) );
					$radio_cards = 'cards' === ( $f['radioStyle'] ?? '' );
					?>
					<fieldset class="bcx-form-fieldset">
						<legend class="bcx-label"><?php echo esc_html( $label ); ?><?php echo $req ? ' <span aria-hidden="true">*</span>' : ''; ?></legend>
						<div class="<?php echo $radio_cards ? 'bcx-form-radio-cards' : 'bcx-form-radios'; ?>">
							<?php foreach ( $opts as $opt ) : ?>
								<label class="<?php echo $radio_cards ? 'bcx-form-radio-card' : 'bcx-form-check'; ?>">
									<input type="radio" class="bcx-radio" name="<?php echo esc_attr( $fname ); ?>" value="<?php echo esc_attr( $opt ); ?>" <?php echo $req ? 'required' : ''; ?> />
									<span><?php echo esc_html( $opt ); ?></span>
								</label>
							<?php endforeach; ?>
						</div>
					</fieldset>
				<?php elseif ( 'range' === $type ) : ?>
					<?php
					$rmin  = isset( $f['min'] ) && is_numeric( $f['min'] ) ? (string) $f['min'] : '0';
					$rmax  = isset( $f['max'] ) && is_numeric( $f['max'] ) ? (string) $f['max'] : '100';
					$rstep = isset( $f['step'] ) && is_numeric( $f['step'] ) ? (string) $f['step'] : '1';
					$rval  = '' !== $ph && is_numeric( $ph ) ? $ph : $rmin;
					?>
					<div class="bcx-form-range-head">
						<label class="bcx-label" for="<?php echo esc_attr( $fid ); ?>"><?php echo esc_html( $label ); ?></label>
						<output class="bcx-badge bcx-badge--secondary" for="<?php echo esc_attr( $fid ); ?>" data-bcx-range-out><?php echo esc_html( $pref . $rval . $suff ); ?></output>
					</div>
					<input id="<?php echo esc_attr( $fid ); ?>" type="range" class="bcx-range" name="<?php echo esc_attr( $fname ); ?>" min="<?php echo esc_attr( $rmin ); ?>" max="<?php echo esc_attr( $rmax ); ?>" step="<?php echo esc_attr( $rstep ); ?>" value="<?php echo esc_attr( $rval ); ?>" data-prefix="<?php echo esc_attr( $pref ); ?>" data-suffix="<?php echo esc_attr( $suff ); ?>" />
				<?php else : ?>
					<label class="bcx-label" for="<?php echo esc_attr( $fid ); ?>">
						<?php echo esc_html( $label ); ?><?php echo $req ? ' <span aria-hidden="true">*</span>' : ''; ?>
					</label>
					<?php if ( 'textarea' === $type ) : ?>
						<textarea id="<?php echo esc_attr( $fid ); ?>" name="<?php echo esc_attr( $fname ); ?>" class="bcx-textarea" rows="4" placeholder="<?php echo esc_attr( $ph ); ?>" aria-describedby="<?php echo esc_attr( $described_by ); ?>" <?php echo $req ? 'required' : ''; ?>></textarea>
					<?php elseif ( 'select' === $type || 'searchable-select' === $type ) : ?>
						<?php
						$is_searchable = ( 'searchable-select' === $type || ! empty( $f['searchable'] ) );
						if ( $is_searchable ) {
							shadcn_blocks_enqueue_block_assets( 'shadcn-blocks-wc-enhancements' );
							if ( function_exists( 'shadcn_blocks_wc_enqueue_bridge_css' ) ) {
								shadcn_blocks_wc_enqueue_bridge_css();
							}
						}
						$raw_opts = array_filter( array_map( 'trim', explode( ',', (string) ( $f['options'] ?? '' ) ) ) );
						$groups   = array();
						$flat     = array();
						foreach ( $raw_opts as $ro ) {
							if ( false !== strpos( $ro, '::' ) ) {
								list( $g, $o ) = array_map( 'trim', explode( '::', $ro, 2 ) );
								$groups[ $g ][] = $o;
							} else {
								$flat[] = $ro;
							}
						}
						?>
						<select id="<?php echo esc_attr( $fid ); ?>" name="<?php echo esc_attr( $fname ); ?>" class="bcx-select" aria-describedby="<?php echo esc_attr( $described_by ); ?>" <?php echo $is_searchable ? 'data-bcx-searchable-select="1" data-placeholder="' . esc_attr( $ph ) . '"' : ''; ?> <?php echo $req ? 'required' : ''; ?>>
							<?php if ( '' !== $ph ) : ?><option value=""><?php echo esc_html( $ph ); ?></option><?php endif; ?>
							<?php foreach ( $flat as $opt ) : ?>
								<option value="<?php echo esc_attr( $opt ); ?>"><?php echo esc_html( $opt ); ?></option>
							<?php endforeach; ?>
							<?php foreach ( $groups as $glabel => $gopts ) : ?>
								<optgroup label="<?php echo esc_attr( $glabel ); ?>">
									<?php foreach ( $gopts as $opt ) : ?>
										<option value="<?php echo esc_attr( $opt ); ?>"><?php echo esc_html( $opt ); ?></option>
									<?php endforeach; ?>
								</optgroup>
							<?php endforeach; ?>
						</select>
					<?php else : ?>
						<?php $html_type = in_array( $type, array( 'text', 'email', 'tel', 'url', 'number', 'date', 'time', 'file' ), true ) ? $type : 'text'; ?>
						<?php if ( '' !== $pref || '' !== $suff ) : ?>
							<div class="bcx-input-group">
								<?php if ( '' !== $pref ) : ?><span class="bcx-input-group__addon"><?php echo esc_html( $pref ); ?></span><?php endif; ?>
								<input id="<?php echo esc_attr( $fid ); ?>" type="<?php echo esc_attr( $html_type ); ?>" name="<?php echo esc_attr( $fname ); ?>" class="bcx-input" placeholder="<?php echo esc_attr( $ph ); ?>" aria-describedby="<?php echo esc_attr( $described_by ); ?>" <?php echo $req ? 'required' : ''; ?> />
								<?php if ( '' !== $suff ) : ?><span class="bcx-input-group__addon"><?php echo esc_html( $suff ); ?></span><?php endif; ?>
							</div>
						<?php else : ?>
							<input id="<?php echo esc_attr( $fid ); ?>" type="<?php echo esc_attr( $html_type ); ?>" name="<?php echo esc_attr( $fname ); ?>" class="bcx-input" placeholder="<?php echo esc_attr( $ph ); ?>" aria-describedby="<?php echo esc_attr( $described_by ); ?>" <?php echo $req ? 'required' : ''; ?> />
						<?php endif; ?>
					<?php endif; ?>
				<?php endif; ?>
				<?php if ( '' !== $desc && 'switch' !== $type ) : ?>
					<span id="<?php echo esc_attr( $desc_id ); ?>" class="bcx-field-desc"><?php echo esc_html( $desc ); ?></span>
				<?php endif; ?>
				<span id="<?php echo esc_attr( $err_id ); ?>" class="bcx-field-error" data-bcx-field-error hidden></span>
			</div>
		<?php endforeach; ?>
	</div>
	<?php if ( 'none' !== $captcha_provider && '' !== $captcha_site_key ) : ?>
		<div class="bcx-form-captcha">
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
	<div class="bcx-form-actions">
		<button type="submit" class="bcx-btn">
			<span class="bcx-spinner" data-bcx-form-spinner hidden aria-hidden="true"></span>
			<span data-bcx-form-submit-label><?php echo esc_html( $submit ); ?></span>
		</button>
		<div data-bcx-form-status role="status" aria-live="polite" class="bcx-form-status" hidden></div>
	</div>
</form>
