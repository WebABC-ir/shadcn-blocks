<?php
defined( 'ABSPATH' ) || exit;
shadcn_blocks_enqueue_block_assets();

$releases = is_array( $attributes['releases'] ?? null ) ? $attributes['releases'] : array();
$allowed  = array( 'added', 'fixed', 'changed', 'security', 'breaking' );

if ( empty( $releases ) ) {
	return;
}

$wrapper = get_block_wrapper_attributes( array( 'class' => 'bcx-clog' ) );
?>
<div <?php echo $wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php foreach ( $releases as $rel ) :
		$ver     = (string) ( $rel['version'] ?? '' );
		$date    = (string) ( $rel['date'] ?? '' );
		$summary = (string) ( $rel['summary'] ?? '' );
		$changes = is_array( $rel['changes'] ?? null ) ? $rel['changes'] : array();
		?>
		<article class="bcx-clog__rel">
			<header class="bcx-clog__head">
				<?php if ( '' !== $ver ) : ?><span class="bcx-clog__ver"><?php echo esc_html( $ver ); ?></span><?php endif; ?>
				<?php if ( '' !== $date ) : ?><time class="bcx-clog__date"><?php echo esc_html( $date ); ?></time><?php endif; ?>
			</header>
			<?php if ( '' !== $summary ) : ?><p class="bcx-clog__sum"><?php echo esc_html( $summary ); ?></p><?php endif; ?>
			<?php if ( ! empty( $changes ) ) : ?>
				<ul class="bcx-clog__list">
					<?php foreach ( $changes as $ch ) :
						$type = in_array( $ch['type'] ?? 'added', $allowed, true ) ? (string) $ch['type'] : 'added';
						$text = (string) ( $ch['text'] ?? '' );
						if ( '' === $text ) { continue; }
						?>
						<li class="bcx-clog__item">
							<span class="bcx-clog__tag bcx-clog__tag--<?php echo esc_attr( $type ); ?>"><?php echo esc_html( $type ); ?></span>
							<span><?php echo esc_html( $text ); ?></span>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</article>
	<?php endforeach; ?>
</div>
