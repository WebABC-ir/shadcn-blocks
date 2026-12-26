<?php
defined( 'ABSPATH' ) || exit;
shadcn_blocks_enqueue_block_assets();

$variant     = in_array( (string) ( $attributes['variant'] ?? 'default' ), array( 'default', 'compact', 'group' ), true ) ? (string) $attributes['variant'] : 'default';
$attachments = is_array( $attributes['attachments'] ?? null ) ? $attributes['attachments'] : array();

if ( empty( $attachments ) ) {
	$attachments = array(
		array(
			'title'        => (string) ( $attributes['title'] ?? '' ),
			'description'  => (string) ( $attributes['description'] ?? '' ),
			'fileUrl'      => (string) ( $attributes['fileUrl'] ?? '' ),
			'previewUrl'   => (string) ( $attributes['previewUrl'] ?? '' ),
			'thumbnailUrl' => (string) ( $attributes['thumbnailUrl'] ?? '' ),
			'fileType'     => (string) ( $attributes['fileType'] ?? 'FILE' ),
			'fileSize'     => (string) ( $attributes['fileSize'] ?? '' ),
			'version'      => (string) ( $attributes['version'] ?? '' ),
			'buttonLabel'  => (string) ( $attributes['buttonLabel'] ?? __( 'Download', 'shadcn-blocks' ) ),
		),
	);
}

$is_group = count( $attachments ) > 1 || 'group' === $variant;
$wrapper  = get_block_wrapper_attributes(
	array(
		'class' => $is_group ? 'bcx-attach-group bcx-scroll-fade--x' : 'bcx-fdown bcx-fdown--' . $variant,
	)
);
?>
<?php if ( $is_group ) : ?>
<div <?php echo $wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php foreach ( $attachments as $att ) :
		$title   = (string) ( $att['title'] ?? '' );
		$desc    = (string) ( $att['description'] ?? '' );
		$url     = (string) ( $att['fileUrl'] ?? '' );
		$thumb   = (string) ( $att['thumbnailUrl'] ?? '' );
		$ftype   = strtoupper( (string) ( $att['fileType'] ?? 'FILE' ) );
		$fsize   = (string) ( $att['fileSize'] ?? '' );
		$ver     = (string) ( $att['version'] ?? '' );
		$meta    = array_filter( array( $ftype, $fsize, $ver ) );
		?>
		<div class="bcx-fdown bcx-fdown--compact">
			<div class="bcx-fdown__lead">
				<?php if ( '' !== $thumb ) : ?>
					<img class="bcx-fdown__thumb" src="<?php echo esc_url( $thumb ); ?>" alt="<?php echo esc_attr( $title ); ?>" loading="lazy" decoding="async" />
				<?php else : ?>
					<span class="bcx-fdown__badge" aria-hidden="true"><?php echo esc_html( substr( $ftype, 0, 5 ) ); ?></span>
				<?php endif; ?>
				<div class="bcx-fdown__info">
					<?php if ( '' !== $title ) : ?><h3 class="bcx-fdown__title"><?php echo esc_html( $title ); ?></h3><?php endif; ?>
					<?php if ( ! empty( $meta ) ) : ?><span class="bcx-fdown__meta"><?php echo esc_html( implode( ' · ', $meta ) ); ?></span><?php endif; ?>
				</div>
			</div>
			<?php if ( '' !== $url ) : ?>
				<a class="bcx-btn bcx-btn--outline bcx-btn--sm" href="<?php echo esc_url( $url ); ?>" download aria-label="<?php echo esc_attr( sprintf( __( 'Download %s', 'shadcn-blocks' ), $title ) ); ?>">
					<?php echo shadcn_blocks_render_icon( 'external-link', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</a>
			<?php endif; ?>
		</div>
	<?php endforeach; ?>
</div>
<?php else :
	$att         = $attachments[0];
	$title       = (string) ( $att['title'] ?? '' );
	$desc        = (string) ( $att['description'] ?? '' );
	$file_url    = (string) ( $att['fileUrl'] ?? '' );
	$preview_url = (string) ( $att['previewUrl'] ?? '' );
	$thumb_url   = (string) ( $att['thumbnailUrl'] ?? '' );
	$file_type   = strtoupper( (string) ( $att['fileType'] ?? 'FILE' ) );
	$file_size   = (string) ( $att['fileSize'] ?? '' );
	$version     = (string) ( $att['version'] ?? '' );
	$button_label = (string) ( $att['buttonLabel'] ?? __( 'Download', 'shadcn-blocks' ) );
	$meta_parts  = array_filter( array( $file_type, $file_size, $version ) );
	?>
<div <?php echo $wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="bcx-fdown__lead">
		<?php if ( '' !== $thumb_url ) : ?>
			<img class="bcx-fdown__thumb" src="<?php echo esc_url( $thumb_url ); ?>" alt="<?php echo esc_attr( $title ); ?>" loading="lazy" decoding="async" />
		<?php else : ?>
			<span class="bcx-fdown__badge" aria-hidden="true"><?php echo esc_html( substr( $file_type, 0, 5 ) ); ?></span>
		<?php endif; ?>
		<div class="bcx-fdown__info">
			<?php if ( '' !== $title ) : ?><h3 class="bcx-fdown__title"><?php echo esc_html( $title ); ?></h3><?php endif; ?>
			<?php if ( '' !== $desc && 'compact' !== $variant ) : ?><p class="bcx-fdown__desc"><?php echo esc_html( $desc ); ?></p><?php endif; ?>
			<?php if ( ! empty( $meta_parts ) ) : ?><span class="bcx-fdown__meta"><?php echo esc_html( implode( ' · ', $meta_parts ) ); ?></span><?php endif; ?>
		</div>
	</div>
	<div class="bcx-fdown__actions">
		<?php if ( '' !== $preview_url ) : ?>
			<a class="bcx-btn bcx-btn--outline bcx-btn--sm" href="<?php echo esc_url( $preview_url ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Preview', 'shadcn-blocks' ); ?></a>
		<?php endif; ?>
		<?php if ( '' !== $file_url ) : ?>
			<a class="bcx-fdown__btn" href="<?php echo esc_url( $file_url ); ?>" download>
				<span><?php echo esc_html( $button_label ); ?></span>
				<?php echo shadcn_blocks_render_icon( 'external-link', 15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</a>
		<?php endif; ?>
	</div>
</div>
<?php endif; ?>
