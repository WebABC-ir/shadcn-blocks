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
	'github'    => trim( (string) ( $attributes['githubUrl'] ?? '' ) ),
	'x'         => trim( (string) ( $attributes['twitterUrl'] ?? '' ) ),
	'linkedin'  => trim( (string) ( $attributes['linkedinUrl'] ?? '' ) ),
	'telegram'  => trim( (string) ( $attributes['telegramUrl'] ?? '' ) ),
	'instagram' => trim( (string) ( $attributes['instagramUrl'] ?? '' ) ),
	'bale'      => trim( (string) ( $attributes['baleUrl'] ?? '' ) ),
	'eitaa'     => trim( (string) ( $attributes['eitaaUrl'] ?? '' ) ),
	'website'   => trim( (string) ( $attributes['websiteUrl'] ?? '' ) ),
	'email'     => trim( (string) ( $attributes['emailUrl'] ?? '' ) ),
);

$network_catalog = function_exists( 'shadcn_get_social_networks' ) ? shadcn_get_social_networks() : array();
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
		<div style="display:flex;flex-wrap:wrap;gap:0.5rem;margin-block-start:1rem;">
			<?php foreach ( $socials as $net => $url ) : ?>
				<?php
				if ( '' === $url ) {
					continue;
				}
				$is_email = ( 'email' === $net );
				if ( $is_email && ! str_starts_with( strtolower( $url ), 'mailto:' ) && is_email( $url ) ) {
					$url = 'mailto:' . $url;
				}
				$label = isset( $network_catalog[ $net ]['label'] ) ? $network_catalog[ $net ]['label'] : ucfirst( $net );
				$svg   = function_exists( 'shadcn_render_social_svg' )
					? shadcn_render_social_svg( $net, 15 )
					: shadcn_blocks_get_svg_icon( $net, array( 'size' => 15 ) );
				?>
				<a class="bcx-btn bcx-btn--outline bcx-btn--sm" href="<?php echo esc_url( $url ); ?>"<?php echo $is_email ? '' : ' target="_blank" rel="noopener noreferrer"'; ?> aria-label="<?php echo esc_attr( $label ); ?>">
					<?php echo $svg; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</a>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>
</article>
