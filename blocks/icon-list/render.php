<?php
defined( 'ABSPATH' ) || exit;

shadcn_blocks_enqueue_block_assets();

$items = is_array( $attributes['items'] ?? null ) ? $attributes['items'] : array();
$cols  = max( 1, min( 3, absint( $attributes['columns'] ?? 1 ) ) );
$color = in_array( $attributes['iconColor'] ?? 'primary', array( 'primary', 'success', 'muted', 'destructive' ), true ) ? $attributes['iconColor'] : 'primary';
?>
<ul <?php echo get_block_wrapper_attributes( array( 'class' => 'bcx-icon-list', 'style' => '--bcx-list-cols:' . $cols . ';' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php foreach ( $items as $item ) : ?>
		<?php
		$icon_name = sanitize_key( (string) ( $item['icon'] ?? 'check-circle' ) );
		$svg       = shadcn_blocks_get_svg_icon( $icon_name, array( 'size' => 18 ) );
		if ( '' === $svg ) {
			$svg = shadcn_blocks_get_svg_icon( 'check-circle', array( 'size' => 18 ) );
		}
		?>
		<li class="bcx-icon-list__item">
			<span class="bcx-icon-list__icon bcx-icon-list__icon--<?php echo esc_attr( $color ); ?>"><?php echo $svg; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			<div>
				<div><?php echo esc_html( (string) ( $item['text'] ?? '' ) ); ?></div>
				<?php if ( ! empty( $item['subtext'] ) ) : ?>
					<div style="font-size:0.8125rem;color:var(--muted-foreground);"><?php echo esc_html( (string) $item['subtext'] ); ?></div>
				<?php endif; ?>
			</div>
		</li>
	<?php endforeach; ?>
</ul>
