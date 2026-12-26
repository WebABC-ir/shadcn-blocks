<?php
/**
 * Skeleton block render callback.
 * Supports text, card, avatar, table, product-card, and form variants with pulse or shimmer animation.
 *
 * @package ShadcnBlocks
 */

defined( 'ABSPATH' ) || exit;

shadcn_blocks_enqueue_block_assets();

$allowed   = array( 'text', 'card', 'avatar', 'table', 'product-card', 'form' );
$variant   = in_array( (string) ( $attributes['variant'] ?? 'card' ), $allowed, true ) ? (string) $attributes['variant'] : 'card';
$animation = ( 'shimmer' === ( $attributes['animation'] ?? 'pulse' ) ) ? 'shimmer' : 'pulse';
$lines     = max( 1, min( 10, (int) ( $attributes['lines'] ?? 3 ) ) );
$columns   = max( 1, min( 4, (int) ( $attributes['columns'] ?? 1 ) ) );
$bar_cls   = 'shimmer' === $animation ? 'bcx-skeleton bcx-shimmer' : 'bcx-skeleton';

$wrapper = get_block_wrapper_attributes( array(
	'class'       => sprintf( 'bcx-skeleton-group bcx-skeleton-group--%s bcx-skeleton-group--%s', $variant, $animation ),
	'style'       => $columns > 1 ? sprintf( '--bcx-skel-cols:%d;', $columns ) : '',
	'aria-hidden' => 'true',
) );
?>
<div <?php echo $wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php if ( 'avatar' === $variant ) : ?>
		<div class="<?php echo esc_attr( $bar_cls ); ?> bcx-skeleton--circle"></div>
		<div class="bcx-skeleton-lines">
			<div class="<?php echo esc_attr( $bar_cls ); ?>" style="inline-size:45%"></div>
			<div class="<?php echo esc_attr( $bar_cls ); ?>" style="inline-size:70%"></div>
		</div>
	<?php elseif ( 'product-card' === $variant ) : ?>
		<?php for ( $c = 0; $c < $columns; $c++ ) : ?>
			<div class="bcx-skeleton-card">
				<div class="<?php echo esc_attr( $bar_cls ); ?> bcx-skeleton--product"></div>
				<div class="<?php echo esc_attr( $bar_cls ); ?>" style="inline-size:35%;block-size:0.75rem;"></div>
				<div class="<?php echo esc_attr( $bar_cls ); ?>" style="inline-size:80%;"></div>
				<div class="bcx-skeleton-row">
					<div class="<?php echo esc_attr( $bar_cls ); ?>" style="inline-size:30%;block-size:1.1rem;"></div>
					<div class="<?php echo esc_attr( $bar_cls ); ?>" style="inline-size:42%;block-size:2rem;"></div>
				</div>
			</div>
		<?php endfor; ?>
	<?php elseif ( 'table' === $variant ) : ?>
		<div class="bcx-skeleton-table">
			<div class="bcx-skeleton-table__head">
				<div class="<?php echo esc_attr( $bar_cls ); ?>" style="inline-size:25%"></div>
				<div class="<?php echo esc_attr( $bar_cls ); ?>" style="inline-size:35%"></div>
				<div class="<?php echo esc_attr( $bar_cls ); ?>" style="inline-size:20%"></div>
			</div>
			<?php for ( $i = 0; $i < $lines; $i++ ) : ?>
				<div class="bcx-skeleton-table__row">
					<div class="<?php echo esc_attr( $bar_cls ); ?>" style="inline-size:28%"></div>
					<div class="<?php echo esc_attr( $bar_cls ); ?>" style="inline-size:42%"></div>
					<div class="<?php echo esc_attr( $bar_cls ); ?>" style="inline-size:18%"></div>
				</div>
			<?php endfor; ?>
		</div>
	<?php elseif ( 'form' === $variant ) : ?>
		<?php for ( $i = 0; $i < min( 5, $lines ); $i++ ) : ?>
			<div class="bcx-skeleton-field">
				<div class="<?php echo esc_attr( $bar_cls ); ?>" style="inline-size:28%;block-size:0.75rem;"></div>
				<div class="<?php echo esc_attr( $bar_cls ); ?>" style="inline-size:100%;block-size:2.375rem;"></div>
			</div>
		<?php endfor; ?>
		<div class="<?php echo esc_attr( $bar_cls ); ?>" style="inline-size:8rem;block-size:2.375rem;"></div>
	<?php elseif ( 'card' === $variant ) : ?>
		<?php for ( $c = 0; $c < $columns; $c++ ) : ?>
			<div class="bcx-skeleton-card">
				<div class="<?php echo esc_attr( $bar_cls ); ?> bcx-skeleton--media"></div>
				<?php for ( $i = 0; $i < $lines; $i++ ) : ?>
					<div class="<?php echo esc_attr( $bar_cls ); ?>" style="inline-size:<?php echo $i === $lines - 1 ? '65' : '100'; ?>%"></div>
				<?php endfor; ?>
			</div>
		<?php endfor; ?>
	<?php else : ?>
		<?php for ( $i = 0; $i < $lines; $i++ ) : ?>
			<div class="<?php echo esc_attr( $bar_cls ); ?>" style="inline-size:<?php echo $i === $lines - 1 ? '60' : '100'; ?>%"></div>
		<?php endfor; ?>
	<?php endif; ?>
</div>
