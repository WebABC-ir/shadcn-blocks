<?php
defined( 'ABSPATH' ) || exit;

shadcn_blocks_enqueue_block_assets();

$author_mode = ! empty( $attributes['authorMode'] );
$name        = (string) ( $attributes['name'] ?? '' );
$role        = (string) ( $attributes['role'] ?? '' );
$bio         = (string) ( $attributes['bio'] ?? '' );
$avatar_url  = (string) ( $attributes['avatarUrl'] ?? '' );

if ( $author_mode ) {
	$author_id = (int) get_the_author_meta( 'ID' );
	if ( $author_id > 0 ) {
		$name       = (string) get_the_author_meta( 'display_name', $author_id );
		$bio        = (string) get_the_author_meta( 'description', $author_id );
		$avatar_url = (string) get_avatar_url( $author_id, array( 'size' => 128 ) );
		if ( '' === $role ) {
			$role = __( 'Author', 'shadcn-blocks' );
		}
	}
}

$parts = preg_split( '/\s+/', trim( $name ) ) ?: array();
$init  = strtoupper( substr( (string) ( $parts[0] ?? 'U' ), 0, 1 ) . substr( (string) ( $parts[1] ?? '' ), 0, 1 ) );

$socials = array(
	'github'   => (string) ( $attributes['githubUrl'] ?? '' ),
	'twitter'  => (string) ( $attributes['twitterUrl'] ?? '' ),
	'linkedin' => (string) ( $attributes['linkedinUrl'] ?? '' ),
);
?>
<article <?php echo get_block_wrapper_attributes( array( 'class' => 'bcx-card bcx-card--hover bcx-card__inner' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div style="display:flex;align-items:center;gap:0.875rem;margin-block-end:0.75rem;">
		<span class="bcx-avatar bcx-avatar--lg">
			<?php if ( '' !== $avatar_url ) : ?>
				<?php echo shadcn_blocks_render_responsive_img( array( 'id' => absint( $attributes['avatarId'] ?? 0 ), 'url' => $avatar_url, 'size' => 'medium', 'alt' => $name, 'width' => 96, 'height' => 96, 'fetchpriority' => 'low' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<?php else : ?>
				<?php echo esc_html( $init ); ?>
			<?php endif; ?>
		</span>
		<div>
			<strong style="display:block;font-size:1rem;"><?php echo esc_html( $name ); ?></strong>
			<?php if ( '' !== $role ) : ?>
				<span class="bcx-badge bcx-badge--secondary" style="margin-block-start:0.25rem;"><?php echo esc_html( $role ); ?></span>
			<?php endif; ?>
		</div>
	</div>
	<?php if ( '' !== $bio ) : ?>
		<p style="margin:0;font-size:0.875rem;color:var(--muted-foreground);line-height:1.6;"><?php echo esc_html( $bio ); ?></p>
	<?php endif; ?>
	<?php $has_social = count( array_filter( $socials ) ) > 0; ?>
	<?php if ( $has_social ) : ?>
		<div style="display:flex;gap:0.5rem;margin-block-start:1rem;">
			<?php foreach ( $socials as $net => $url ) : ?>
				<?php if ( '' !== $url ) : ?>
					<a class="bcx-btn bcx-btn--outline bcx-btn--sm" href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr( ucfirst( $net ) ); ?>">
						<?php echo shadcn_blocks_get_svg_icon( $net, array( 'size' => 15 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</a>
				<?php endif; ?>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>
</article>
