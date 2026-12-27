<?php
defined( 'ABSPATH' ) || exit;
shadcn_blocks_enqueue_web_component( 'navigation-menu' );

$align      = in_array( (string) ( $attributes['align'] ?? 'start' ), array( 'start', 'center', 'end' ), true ) ? (string) $attributes['align'] : 'start';
$aria_label = (string) ( $attributes['ariaLabel'] ?? __( 'Main navigation', 'shadcn-blocks' ) );
$items      = is_array( $attributes['items'] ?? null ) ? $attributes['items'] : array();

if ( empty( $items ) ) {
	return;
}

$wrapper = get_block_wrapper_attributes(
	array(
		'class'      => 'bcx-navmenu bcx-navmenu--' . $align,
		'aria-label' => $aria_label,
	)
);
?>
<ui-navigation-menu <?php echo $wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<ui-navigation-menu-list class="bcx-navmenu__list">
		<?php foreach ( $items as $idx => $it ) :
			$label    = (string) ( $it['label'] ?? '' );
			$url      = (string) ( $it['url'] ?? '' );
			$children = is_array( $it['children'] ?? null ) ? $it['children'] : array();
			$item_val = 'nav-item-' . (string) $idx;
			?>
			<ui-navigation-menu-item value="<?php echo esc_attr( $item_val ); ?>" class="bcx-navmenu__item">
				<?php if ( ! empty( $children ) ) : ?>
					<ui-navigation-menu-trigger>
						<button type="button" class="bcx-navmenu__trigger">
							<span><?php echo esc_html( $label ); ?></span>
							<span class="bcx-navmenu__caret" aria-hidden="true">&#9662;</span>
						</button>
					</ui-navigation-menu-trigger>
					<ui-navigation-menu-content hidden class="bcx-navmenu__panel">
						<ul class="bcx-navmenu__grid">
							<?php foreach ( $children as $ch ) :
								$ctitle = (string) ( $ch['title'] ?? '' );
								$cdesc  = (string) ( $ch['description'] ?? '' );
								$curl   = (string) ( $ch['url'] ?? '#' );
								?>
								<li>
									<ui-navigation-menu-link>
										<a class="bcx-navmenu__card" href="<?php echo esc_url( $curl ); ?>">
											<span class="bcx-navmenu__card-title"><?php echo esc_html( $ctitle ); ?></span>
											<?php if ( '' !== $cdesc ) : ?>
												<span class="bcx-navmenu__card-desc"><?php echo esc_html( $cdesc ); ?></span>
											<?php endif; ?>
										</a>
									</ui-navigation-menu-link>
								</li>
							<?php endforeach; ?>
						</ul>
					</ui-navigation-menu-content>
				<?php else : ?>
					<ui-navigation-menu-link>
						<a class="bcx-navmenu__link" href="<?php echo esc_url( '' !== $url ? $url : '#' ); ?>"><?php echo esc_html( $label ); ?></a>
					</ui-navigation-menu-link>
				<?php endif; ?>
			</ui-navigation-menu-item>
		<?php endforeach; ?>
	</ui-navigation-menu-list>
	<ui-navigation-menu-viewport hidden side-offset="8" class="bcx-navmenu__viewport"></ui-navigation-menu-viewport>
</ui-navigation-menu>
