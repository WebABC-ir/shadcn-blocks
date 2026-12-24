<?php
defined( 'ABSPATH' ) || exit;
shadcn_blocks_enqueue_block_assets();

$title        = (string) ( $attributes['title'] ?? '' );
$desc         = (string) ( $attributes['description'] ?? '' );
$file_url     = (string) ( $attributes['fileUrl'] ?? '' );
$file_type    = strtoupper( (string) ( $attributes['fileType'] ?? 'FILE' ) );
$file_size    = (string) ( $attributes['fileSize'] ?? '' );
$version      = (string) ( $attributes['version'] ?? '' );
$button_label = (string) ( $attributes['buttonLabel'] ?? __( 'Download', 'shadcn-blocks' ) );
$meta_parts   = array_filter( array( $file_type, $file_size, $version ) );

$wrapper = get_block_wrapper_attributes( array( 'class' => 'bcx-fdown' ) );
?>
<div <?php echo $wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="bcx-fdown__lead">
		<span class="bcx-fdown__badge" aria-hidden="true"><?php echo esc_html( substr( $file_type, 0, 5 ) ); ?></span>
		<div>
			<?php if ( '' !== $title ) : ?><h3 class="bcx-fdown__title"><?php echo esc_html( $title ); ?></h3><?php endif; ?>
			<?php if ( '' !== $desc ) : ?><p class="bcx-fdown__desc"><?php echo esc_html( $desc ); ?></p><?php endif; ?>
			<?php if ( ! empty( $meta_parts ) ) : ?><span class="bcx-fdown__meta"><?php echo esc_html( implode( ' · ', $meta_parts ) ); ?></span><?php endif; ?>
		</div>
	</div>
	<?php if ( '' !== $file_url ) : ?>
		<a class="bcx-fdown__btn" href="<?php echo esc_url( $file_url ); ?>" download>
			<span><?php echo esc_html( $button_label ); ?></span>
			<?php echo shadcn_blocks_render_icon( 'external-link', 15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</a>
	<?php endif; ?>
</div>
