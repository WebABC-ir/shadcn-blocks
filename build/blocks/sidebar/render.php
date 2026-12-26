<?php
defined( 'ABSPATH' ) || exit;
shadcn_blocks_enqueue_block_assets( 'shadcn-blocks-sidebar' );

$title        = (string) ( $attributes['title'] ?? __( 'Navigation', 'shadcn-blocks' ) );
$side         = 'end' === ( $attributes['side'] ?? 'start' ) ? 'end' : 'start';
$collapsible  = ! empty( $attributes['collapsible'] );
$sticky       = ! empty( $attributes['sticky'] );
$mobile_label = (string) ( $attributes['mobileLabel'] ?? __( 'Menu', 'shadcn-blocks' ) );
$groups       = is_array( $attributes['groups'] ?? null ) ? $attributes['groups'] : array();
$uid          = wp_unique_id( 'bcx-sb-' );

$classes = array( 'bcx-sidebar', 'bcx-sidebar--' . $side );
if ( $sticky ) {
	$classes[] = 'bcx-sidebar--sticky';
}

$wrapper = get_block_wrapper_attributes(
	array(
		'class'            => implode( ' ', $classes ),
		'data-bcx-sidebar' => '1',
	)
);
?>
<div <?php echo $wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="bcx-sidebar__mobile-bar">
		<button type="button" class="bcx-btn bcx-btn--outline bcx-btn--sm" data-bcx-sb-mobile-open aria-controls="<?php echo esc_attr( $uid ); ?>">
			<span>&#9776;</span>
			<span><?php echo esc_html( $mobile_label ); ?></span>
		</button>
		<?php if ( '' !== $title ) : ?>
			<span class="bcx-sidebar__title"><?php echo esc_html( $title ); ?></span>
		<?php endif; ?>
	</div>

	<aside id="<?php echo esc_attr( $uid ); ?>" class="bcx-sidebar__rail" aria-label="<?php echo esc_attr( $title ); ?>">
		<div class="bcx-sidebar__head">
			<?php if ( '' !== $title ) : ?>
				<span class="bcx-sidebar__title"><?php echo esc_html( $title ); ?></span>
			<?php endif; ?>
			<div class="bcx-sidebar__head-btns">
				<?php if ( $collapsible ) : ?>
					<button type="button" class="bcx-btn bcx-btn--ghost bcx-btn--sm bcx-sidebar__collapse-btn" data-bcx-sb-collapse aria-expanded="true" aria-label="<?php esc_attr_e( 'Toggle sidebar', 'shadcn-blocks' ); ?>">&laquo;</button>
				<?php endif; ?>
				<button type="button" class="bcx-btn bcx-btn--ghost bcx-btn--sm bcx-sidebar__close-btn" data-bcx-sb-mobile-close aria-label="<?php esc_attr_e( 'Close navigation', 'shadcn-blocks' ); ?>">&times;</button>
			</div>
		</div>
		<nav class="bcx-sidebar__nav">
			<?php foreach ( $groups as $g ) :
				$ghead = (string) ( $g['heading'] ?? '' );
				$gopen = ! array_key_exists( 'open', $g ) || ! empty( $g['open'] );
				$links = is_array( $g['links'] ?? null ) ? $g['links'] : array();
				?>
				<details class="bcx-sidebar__group"<?php echo $gopen ? ' open' : ''; ?>>
					<?php if ( '' !== $ghead ) : ?>
						<summary class="bcx-sidebar__group-label"><?php echo esc_html( $ghead ); ?></summary>
					<?php endif; ?>
					<ul class="bcx-sidebar__list">
						<?php foreach ( $links as $lk ) :
							$lbl    = (string) ( $lk['label'] ?? '' );
							$url    = (string) ( $lk['url'] ?? '#' );
							$badge  = (string) ( $lk['badge'] ?? '' );
							$active = ! empty( $lk['active'] );
							?>
							<li>
								<a class="bcx-sidebar__link<?php echo $active ? ' is-active' : ''; ?>" href="<?php echo esc_url( $url ); ?>"<?php echo $active ? ' aria-current="page"' : ''; ?>>
									<span><?php echo esc_html( $lbl ); ?></span>
									<?php if ( '' !== $badge ) : ?>
										<span class="bcx-badge bcx-badge--secondary"><?php echo esc_html( $badge ); ?></span>
									<?php endif; ?>
								</a>
							</li>
						<?php endforeach; ?>
					</ul>
				</details>
			<?php endforeach; ?>
		</nav>
	</aside>
</div>
