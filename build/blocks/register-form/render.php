<?php
defined( 'ABSPATH' ) || exit;

shadcn_blocks_enqueue_block_assets( 'shadcn-blocks-register-form' );

$title    = (string) ( $attributes['title'] ?? __( 'Create an account', 'shadcn-blocks' ) );
$subtitle = (string) ( $attributes['subtitle'] ?? '' );
$submit   = (string) ( $attributes['submitLabel'] ?? __( 'Create Account', 'shadcn-blocks' ) );
$auto     = ! empty( $attributes['autoLogin'] );
$redirect = (string) ( $attributes['redirectUrl'] ?? '' );

if ( is_user_logged_in() ) {
	?>
	<div <?php echo get_block_wrapper_attributes( array( 'class' => 'bcx-card bcx-card__inner', 'style' => 'max-inline-size:28rem;' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
		<p style="margin:0;font-size:0.875rem;color:var(--muted-foreground);"><?php esc_html_e( 'You are already signed in.', 'shadcn-blocks' ); ?></p>
	</div>
	<?php
	return;
}

if ( ! get_option( 'users_can_register' ) ) {
	?>
	<div <?php echo get_block_wrapper_attributes( array( 'class' => 'bcx-card bcx-card__inner', 'style' => 'max-inline-size:28rem;' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
		<p style="margin:0;font-size:0.875rem;color:var(--muted-foreground);"><?php esc_html_e( 'User registration is currently disabled on this site.', 'shadcn-blocks' ); ?></p>
	</div>
	<?php
	return;
}
?>
<form <?php echo get_block_wrapper_attributes( array(
	'class'           => 'bcx-card bcx-card__inner bcx-register-form',
	'style'           => 'max-inline-size:28rem;',
	'data-endpoint'   => esc_url_raw( rest_url( 'shadcn-blocks/v1/auth/register' ) ),
	'data-nonce'      => wp_create_nonce( 'wp_rest' ),
	'data-reg-nonce'  => wp_create_nonce( 'shadcn_blocks_register' ),
	'data-auto-login' => $auto ? '1' : '0',
	'data-redirect'   => esc_url( $redirect ),
) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<input type="text" name="bcx_hp" value="" tabindex="-1" autocomplete="off" style="position:absolute;inset-inline-start:-9999px;" aria-hidden="true" />
	<h3 style="margin:0 0 0.25rem;font-size:1.125rem;"><?php echo esc_html( $title ); ?></h3>
	<?php if ( '' !== $subtitle ) : ?>
		<p style="margin:0 0 1rem;font-size:0.875rem;color:var(--muted-foreground);"><?php echo esc_html( $subtitle ); ?></p>
	<?php endif; ?>
	<div class="bcx-form-grid">
		<div>
			<label class="bcx-label" for="bcx-reg-fn"><?php esc_html_e( 'First Name', 'shadcn-blocks' ); ?></label>
			<input id="bcx-reg-fn" type="text" name="first_name" class="bcx-input" />
		</div>
		<div>
			<label class="bcx-label" for="bcx-reg-ln"><?php esc_html_e( 'Last Name', 'shadcn-blocks' ); ?></label>
			<input id="bcx-reg-ln" type="text" name="last_name" class="bcx-input" />
		</div>
		<div class="bcx-form-field--full">
			<label class="bcx-label" for="bcx-reg-user"><?php esc_html_e( 'Username *', 'shadcn-blocks' ); ?></label>
			<input id="bcx-reg-user" type="text" name="username" class="bcx-input" autocomplete="username" required />
		</div>
		<div class="bcx-form-field--full">
			<label class="bcx-label" for="bcx-reg-email"><?php esc_html_e( 'Email Address *', 'shadcn-blocks' ); ?></label>
			<input id="bcx-reg-email" type="email" name="email" class="bcx-input" autocomplete="email" required />
		</div>
		<div class="bcx-form-field--full">
			<label class="bcx-label" for="bcx-reg-pw"><?php esc_html_e( 'Password *', 'shadcn-blocks' ); ?></label>
			<input id="bcx-reg-pw" type="password" name="password" class="bcx-input" autocomplete="new-password" minlength="8" required />
		</div>
	</div>
	<div style="margin-block-start:1rem;display:grid;gap:0.5rem;">
		<button type="submit" class="bcx-btn" style="width:100%;"><?php echo esc_html( $submit ); ?></button>
		<div data-bcx-reg-status role="status" aria-live="polite" style="font-size:0.875rem;color:var(--muted-foreground);" hidden></div>
	</div>
</form>
