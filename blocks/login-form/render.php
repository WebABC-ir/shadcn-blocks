<?php
defined( 'ABSPATH' ) || exit;

shadcn_blocks_enqueue_block_assets();

$title    = (string) ( $attributes['title'] ?? __( 'Sign in', 'shadcn-blocks' ) );
$subtitle = (string) ( $attributes['subtitle'] ?? '' );
$submit   = (string) ( $attributes['submitLabel'] ?? __( 'Sign In', 'shadcn-blocks' ) );
$redirect = ! empty( $attributes['redirectUrl'] ) ? esc_url_raw( (string) $attributes['redirectUrl'] ) : ( get_permalink() ?: home_url( '/' ) );
$lost_pw  = ! empty( $attributes['showLostPassword'] );
$uid      = wp_unique_id( 'bcx-login-' );
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => 'bcx-card bcx-card__inner', 'style' => 'max-inline-size:26rem;' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php if ( is_user_logged_in() ) : ?>
		<?php $user = wp_get_current_user(); ?>
		<div style="display:flex;align-items:center;gap:0.875rem;margin-block-end:1rem;">
			<span class="bcx-avatar bcx-avatar--md">
				<?php echo shadcn_blocks_render_responsive_img( array( 'url' => (string) get_avatar_url( $user->ID, array( 'size' => 96 ) ), 'alt' => $user->display_name, 'width' => 96, 'height' => 96, 'fetchpriority' => 'low' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</span>
			<div>
				<strong style="display:block;"><?php echo esc_html( $user->display_name ); ?></strong>
				<span style="font-size:0.75rem;color:var(--muted-foreground);">
					<?php echo esc_html( sprintf( __( 'Member since %s', 'shadcn-blocks' ), gmdate( 'M Y', strtotime( $user->user_registered ) ?: time() ) ) ); ?>
				</span>
			</div>
		</div>
		<a class="bcx-btn bcx-btn--outline" style="width:100%;" href="<?php echo esc_url( wp_logout_url( $redirect ) ); ?>">
			<?php echo shadcn_blocks_get_svg_icon( 'log-out', array( 'size' => 15 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<span><?php esc_html_e( 'Sign Out', 'shadcn-blocks' ); ?></span>
		</a>
	<?php else : ?>
		<h3 style="margin:0 0 0.25rem;font-size:1.125rem;"><?php echo esc_html( $title ); ?></h3>
		<?php if ( '' !== $subtitle ) : ?>
			<p style="margin:0 0 1rem;font-size:0.875rem;color:var(--muted-foreground);"><?php echo esc_html( $subtitle ); ?></p>
		<?php endif; ?>
		<form method="post" action="<?php echo esc_url( site_url( 'wp-login.php', 'login_post' ) ); ?>" style="display:grid;gap:0.875rem;">
			<div>
				<label class="bcx-label" for="<?php echo esc_attr( $uid . '-user' ); ?>"><?php esc_html_e( 'Username or Email', 'shadcn-blocks' ); ?></label>
				<input id="<?php echo esc_attr( $uid . '-user' ); ?>" type="text" name="log" class="bcx-input" autocomplete="username" required />
			</div>
			<div>
				<label class="bcx-label" for="<?php echo esc_attr( $uid . '-pass' ); ?>"><?php esc_html_e( 'Password', 'shadcn-blocks' ); ?></label>
				<input id="<?php echo esc_attr( $uid . '-pass' ); ?>" type="password" name="pwd" class="bcx-input" autocomplete="current-password" required />
			</div>
			<div style="display:flex;align-items:center;justify-content:space-between;font-size:0.8125rem;">
				<label style="display:flex;align-items:center;gap:0.4rem;">
					<input type="checkbox" name="rememberme" value="forever" />
					<span><?php esc_html_e( 'Remember me', 'shadcn-blocks' ); ?></span>
				</label>
				<?php if ( $lost_pw ) : ?>
					<a href="<?php echo esc_url( wp_lostpassword_url() ); ?>" style="color:var(--muted-foreground);"><?php esc_html_e( 'Forgot password?', 'shadcn-blocks' ); ?></a>
				<?php endif; ?>
			</div>
			<input type="hidden" name="redirect_to" value="<?php echo esc_url( $redirect ); ?>" />
			<button type="submit" name="wp-submit" class="bcx-btn" style="width:100%;"><?php echo esc_html( $submit ); ?></button>
		</form>
	<?php endif; ?>
</div>
