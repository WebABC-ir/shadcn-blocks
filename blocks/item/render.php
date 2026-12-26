<?php
defined( 'ABSPATH' ) || exit;
shadcn_blocks_enqueue_block_assets();

$variant = in_array( (string) ( $attributes['variant'] ?? 'outline' ), array( 'default', 'outline', 'muted' ), true ) ? (string) $attributes['variant'] : 'outline';
$size    = in_array( (string) ( $attributes['size'] ?? 'md' ), array( 'sm', 'md' ), true ) ? (string) $attributes['size'] : 'md';
$divided = ! empty( $attributes['divided'] );
$items   = is_array( $attributes['items'] ?? null ) ? $attributes['items'] : array();

if ( empty( $items ) ) {
	return;
}

$wrapper = get_block_wrapper_attributes(
	array(
		'class' => 'bcx-item-group bcx-item-group--' . $variant . ' bcx-item-group--' . $size . ( $divided ? ' bcx-item-group--divided' : '' ),
		'role'  => 'list',
	)
);
?>
<div <?php echo $wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php foreach ( $items as $it ) :
		$icon   = sanitize_key( (string) ( $it['icon'] ?? '' ) );
		$avatar = (string) ( $it['avatarUrl'] ?? '' );
		$title  = (string) ( $it['title'] ?? '' );
		$desc   = (string) ( $it['description'] ?? '' );
		$badge  = (string) ( $it['badge'] ?? '' );
		$action = (string) ( $it['actionLabel'] ?? '' );
		$url    = (string) ( $it['url'] ?? '' );
		?>
		<div class="bcx-item" role="listitem">
			<?php if ( '' !== $avatar ) : ?>
				<span class="bcx-avatar bcx-avatar--sm"><img src="<?php echo esc_url( $avatar ); ?>" alt="<?php echo esc_attr( $title ); ?>" loading="lazy" decoding="async" /></span>
			<?php elseif ( '' !== $icon && function_exists( 'shadcn_blocks_render_icon' ) ) : ?>
				<span class="bcx-item__media" aria-hidden="true"><?php echo shadcn_blocks_render_icon( $icon, 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			<?php endif; ?>
			<div class="bcx-item__content">
				<div class="bcx-item__title-row">
					<?php if ( '' !== $url && '' === $action ) : ?>
						<a class="bcx-item__title bcx-stretched-link" href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $title ); ?></a>
					<?php else : ?>
						<span class="bcx-item__title"><?php echo esc_html( $title ); ?></span>
					<?php endif; ?>
					<?php if ( '' !== $badge ) : ?>
						<span class="bcx-badge bcx-badge--secondary"><?php echo esc_html( $badge ); ?></span>
					<?php endif; ?>
				</div>
				<?php if ( '' !== $desc ) : ?>
					<p class="bcx-item__desc"><?php echo esc_html( $desc ); ?></p>
				<?php endif; ?>
			</div>
			<?php if ( '' !== $url ) : ?>
				<div class="bcx-item__actions">
					<?php if ( '' !== $action ) : ?>
						<a class="bcx-btn bcx-btn--outline bcx-btn--sm" href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $action ); ?></a>
					<?php else : ?>
						<span class="bcx-item__chevron bcx-rtl-flip" aria-hidden="true">&rsaquo;</span>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</div>
	<?php endforeach; ?>
</div>
