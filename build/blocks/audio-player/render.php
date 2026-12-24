<?php
defined( 'ABSPATH' ) || exit;
shadcn_blocks_enqueue_block_assets();

$audio_url     = (string) ( $attributes['audioUrl'] ?? '' );
$title         = (string) ( $attributes['title'] ?? '' );
$subtitle      = (string) ( $attributes['subtitle'] ?? '' );
$badge         = (string) ( $attributes['badge'] ?? '' );
$duration      = (string) ( $attributes['duration'] ?? '' );
$cover_id      = absint( $attributes['coverId'] ?? 0 );
$cover_url     = (string) ( $attributes['coverUrl'] ?? '' );
$show_download = ! empty( $attributes['showDownload'] );

$cover_html = shadcn_blocks_render_responsive_img(
	array(
		'id'    => $cover_id,
		'url'   => $cover_url,
		'size'  => 'thumbnail',
		'alt'   => $title,
		'class' => 'bcx-audio__cover',
	)
);

$wrapper = get_block_wrapper_attributes( array( 'class' => 'bcx-audio' ) );
?>
<div <?php echo $wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php if ( '' !== $cover_html ) : echo $cover_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	endif; ?>
	<div class="bcx-audio__body">
		<?php if ( '' !== $badge || '' !== $duration ) : ?>
			<div class="bcx-audio__meta">
				<?php if ( '' !== $badge ) : ?><span class="bcx-audio__badge"><?php echo esc_html( $badge ); ?></span><?php endif; ?>
				<?php if ( '' !== $duration ) : ?><span class="bcx-audio__dur"><?php echo esc_html( $duration ); ?></span><?php endif; ?>
			</div>
		<?php endif; ?>
		<?php if ( '' !== $title ) : ?><h3 class="bcx-audio__title"><?php echo esc_html( $title ); ?></h3><?php endif; ?>
		<?php if ( '' !== $subtitle ) : ?><p class="bcx-audio__sub"><?php echo esc_html( $subtitle ); ?></p><?php endif; ?>
		<?php if ( '' !== $audio_url ) : ?>
			<div class="bcx-audio__ctrl">
				<audio class="bcx-audio__el" controls preload="metadata" src="<?php echo esc_url( $audio_url ); ?>"></audio>
				<?php if ( $show_download ) : ?>
					<a class="bcx-audio__dl" href="<?php echo esc_url( $audio_url ); ?>" download><?php esc_html_e( 'Download', 'shadcn-blocks' ); ?></a>
				<?php endif; ?>
			</div>
		<?php endif; ?>
	</div>
</div>
