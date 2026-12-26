<?php
defined( 'ABSPATH' ) || exit;
shadcn_blocks_enqueue_block_assets( 'shadcn-blocks-navigation-menu' );

$align      = in_array( (string) ( $attributes['align'] ?? 'start' ), array( 'start', 'center', 'end' ), true ) ? (string) $attributes['align'] : 'start';
$aria_label = (string) ( $attributes['ariaLabel'] ?? __( 'Main navigation', 'shadcn-blocks' ) );
$items      = is_array( $attributes['items'] ?? null ) ? $attributes['items'] : array();

if ( empty( $items ) ) {
	return;
}

$wrapper = get_block_wrapper_attributes(
	array(
		'class'             => 'bcx-navmenu bcx-navmenu--' . $align,
		'aria-label'        => $aria_label,
		'data-bcx-navmenu'  => '1',
	)
);
?>
<nav <?php echo $wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<ul class="bcx-navmenu__list">
		<?php foreach ( $items as $idx => $it ) :
			$label    = (string) ( $it['label'] ?? '' );
			$url      = (string) ( $it['url'] ?? '' );
			$children = is_array( $it['children'] ?? null ) ? $it['children'] : array();
			$panel_id = wp_unique_id( 'bcx-nm-panel-' );
			?>
			<li class="bcx-navmenu__item">
				<?php if ( ! empty( $children ) ) : ?>
					<button type="button" class="bcx-navmenu__trigger" data-bcx-nm-trigger aria-expanded="false" aria-controls="<?php echo esc_attr( $panel_id ); ?>">
						<span><?php echo esc_html( $label ); ?></span>
						<span class="bcx-navmenu__caret" aria-hidden="true">&#9662;</span>
					</button>
					<div id="<?php echo esc_attr( $panel_id ); ?>" class="bcx-navmenu__panel" data-bcx-nm-panel hidden>
						<ul class="bcx-navmenu__grid">
							<?php foreach ( $children as $ch ) :
								$ctitle = (string) ( $ch['title'] ?? '' );
								$cdesc  = (string) ( $ch['description'] ?? '' );
								$curl   = (string) ( $ch['url'] ?? '#' );
								?>
								<li>
									<a class="bcx-navmenu__card" href="<?php echo esc_url( $curl ); ?>">
										<span class="bcx-navmenu__card-title"><?php echo esc_html( $ctitle ); ?></span>
										<?php if ( '' !== $cdesc ) : ?>
											<span class="bcx-navmenu__card-desc"><?php echo esc_html( $cdesc ); ?></span>
										<?php endif; ?>
									</a>
								</li>
							<?php endforeach; ?>
						</ul>
					</div>
				<?php else : ?>
					<a class="bcx-navmenu__link" href="<?php echo esc_url( '' !== $url ? $url : '#' ); ?>"><?php echo esc_html( $label ); ?></a>
				<?php endif; ?>
			</li>
		<?php endforeach; ?>
	</ul>
</nav>
