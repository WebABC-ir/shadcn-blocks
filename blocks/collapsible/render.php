<?php
defined( 'ABSPATH' ) || exit;

shadcn_blocks_enqueue_block_assets();

$title        = (string) ( $attributes['title'] ?? __( 'Show additional options', 'shadcn-blocks' ) );
$badge        = (string) ( $attributes['badge'] ?? '' );
$default_open = ! empty( $attributes['defaultOpen'] );
$variant      = in_array( $attributes['variant'] ?? 'card', array( 'card', 'bordered', 'ghost' ), true ) ? (string) $attributes['variant'] : 'card';
$cls          = 'bcx-collapsible bcx-collapsible--' . $variant;
?>
<details <?php echo get_block_wrapper_attributes( array( 'class' => $cls ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo $default_open ? ' open' : ''; ?>>
	<summary class="bcx-collapsible__trigger">
		<span class="bcx-collapsible__title-wrap">
			<span class="bcx-collapsible__title"><?php echo esc_html( $title ); ?></span>
			<?php if ( '' !== $badge ) : ?>
				<span class="bcx-badge bcx-badge--secondary"><?php echo esc_html( $badge ); ?></span>
			<?php endif; ?>
		</span>
		<span class="bcx-collapsible__chevron" aria-hidden="true">
			<?php echo shadcn_blocks_get_svg_icon( 'chevrons-up-down', array( 'size' => 15 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</span>
	</summary>
	<div class="bcx-collapsible__content">
		<?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	</div>
</details>
