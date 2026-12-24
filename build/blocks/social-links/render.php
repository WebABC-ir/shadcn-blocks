<?php
defined( 'ABSPATH' ) || exit;
shadcn_blocks_enqueue_block_assets();

$links       = is_array( $attributes['links'] ?? null ) ? $attributes['links'] : array();
$variant     = in_array( $attributes['variant'] ?? 'outline', array( 'outline', 'solid', 'ghost', 'pill' ), true ) ? (string) $attributes['variant'] : 'outline';
$show_labels = ! empty( $attributes['showLabels'] );
$align       = in_array( $attributes['align'] ?? 'start', array( 'start', 'center', 'end' ), true ) ? (string) $attributes['align'] : 'start';
$icon_map    = array(
	'twitter'  => 'twitter',
	'linkedin' => 'linkedin',
	'github'   => 'github',
	'facebook' => 'facebook',
	'globe'    => 'globe',
	'mail'     => 'mail',
	'phone'    => 'phone',
	'send'     => 'send',
);

if ( empty( $links ) ) {
	return;
}

$wrapper = get_block_wrapper_attributes(
	array(
		'class'      => 'bcx-slinks bcx-slinks--' . $variant . ' bcx-slinks--' . $align,
		'aria-label' => __( 'Social profile links', 'shadcn-blocks' ),
	)
);
?>
<ul <?php echo $wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php foreach ( $links as $item ) :
		$net   = sanitize_key( (string) ( $item['network'] ?? 'globe' ) );
		$icon  = $icon_map[ $net ] ?? 'globe';
		$label = (string) ( $item['label'] ?? ucfirst( $net ) );
		$url   = (string) ( $item['url'] ?? '' );
		if ( '' === $url ) {
			continue;
		}
		$is_ext = 0 === strpos( $url, 'http' );
		?>
		<li>
			<a class="bcx-slinks__a" href="<?php echo esc_url( $url ); ?>" aria-label="<?php echo esc_attr( $label ); ?>"<?php echo $is_ext ? ' target="_blank" rel="noopener noreferrer"' : ''; ?>>
				<?php echo shadcn_blocks_render_icon( $icon, 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<?php if ( $show_labels ) : ?><span><?php echo esc_html( $label ); ?></span><?php endif; ?>
			</a>
		</li>
	<?php endforeach; ?>
</ul>
