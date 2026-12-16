<?php
defined( 'ABSPATH' ) || exit;

shadcn_blocks_enqueue_block_assets();

$source  = sanitize_key( (string) ( $attributes['source'] ?? 'categories' ) );
$key     = sanitize_key( (string) ( $attributes['key'] ?? '' ) );
$sub_key = sanitize_key( (string) ( $attributes['subKey'] ?? '' ) );
$display = in_array( $attributes['display'] ?? 'badges', array( 'badges', 'list', 'cards' ), true ) ? $attributes['display'] : 'badges';
$pid     = get_the_ID();
$entries = array();

if ( in_array( $source, array( 'categories', 'tags', 'taxonomy' ), true ) ) {
	$tax   = 'categories' === $source ? 'category' : ( 'tags' === $source ? 'post_tag' : $key );
	$terms = ( '' !== $tax && taxonomy_exists( $tax ) && $pid ) ? get_the_terms( $pid, $tax ) : array();
	if ( is_array( $terms ) && ! is_wp_error( $terms ) ) {
		foreach ( $terms as $term ) {
			$link      = get_term_link( $term );
			$entries[] = array(
				'label' => $term->name,
				'url'   => is_string( $link ) ? $link : '',
			);
		}
	}
} elseif ( 'acf_repeater' === $source && function_exists( 'get_field' ) && $pid && '' !== $key ) {
	$rows = get_field( $key, $pid );
	if ( is_array( $rows ) ) {
		foreach ( $rows as $row ) {
			$val = is_array( $row ) && '' !== $sub_key ? ( $row[ $sub_key ] ?? '' ) : $row;
			if ( is_scalar( $val ) && '' !== (string) $val ) {
				$entries[] = array( 'label' => (string) $val, 'url' => '' );
			}
		}
	}
} elseif ( 'metabox_group' === $source && function_exists( 'rwmb_meta' ) && $pid && '' !== $key ) {
	$rows = rwmb_meta( $key, array(), $pid );
	if ( is_array( $rows ) ) {
		foreach ( $rows as $row ) {
			$val = is_array( $row ) && '' !== $sub_key ? ( $row[ $sub_key ] ?? '' ) : $row;
			if ( is_scalar( $val ) && '' !== (string) $val ) {
				$entries[] = array( 'label' => (string) $val, 'url' => '' );
			}
		}
	}
} elseif ( 'post_meta' === $source && $pid && '' !== $key ) {
	$raw = get_post_meta( $pid, $key, true );
	$arr = is_array( $raw ) ? $raw : ( is_string( $raw ) ? array_filter( array_map( 'trim', explode( ',', $raw ) ) ) : array() );
	foreach ( $arr as $val ) {
		if ( is_scalar( $val ) && '' !== (string) $val ) {
			$entries[] = array( 'label' => (string) $val, 'url' => '' );
		}
	}
}

if ( empty( $entries ) ) {
	return;
}
?>
<div <?php echo get_block_wrapper_attributes(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php if ( 'list' === $display ) : ?>
		<ul style="margin:0;padding-inline-start:1.25rem;display:grid;gap:0.35rem;">
			<?php foreach ( $entries as $e ) : ?>
				<li><?php echo '' !== $e['url'] ? '<a href="' . esc_url( $e['url'] ) . '">' . esc_html( $e['label'] ) . '</a>' : esc_html( $e['label'] ); ?></li>
			<?php endforeach; ?>
		</ul>
	<?php elseif ( 'cards' === $display ) : ?>
		<div class="bcx-row" style="--bcx-cols-desktop:repeat(auto-fit,minmax(160px,1fr));">
			<?php foreach ( $entries as $e ) : ?>
				<div class="bcx-card bcx-card__inner" style="font-size:0.875rem;font-weight:500;">
					<?php echo '' !== $e['url'] ? '<a class="bcx-stretched-link" href="' . esc_url( $e['url'] ) . '" style="text-decoration:none;color:inherit;">' . esc_html( $e['label'] ) . '</a>' : esc_html( $e['label'] ); ?>
				</div>
			<?php endforeach; ?>
		</div>
	<?php else : ?>
		<div style="display:flex;flex-wrap:wrap;gap:0.5rem;">
			<?php foreach ( $entries as $e ) : ?>
				<?php if ( '' !== $e['url'] ) : ?>
					<a class="bcx-badge bcx-badge--secondary" style="text-decoration:none;" href="<?php echo esc_url( $e['url'] ); ?>"><?php echo esc_html( $e['label'] ); ?></a>
				<?php else : ?>
					<span class="bcx-badge bcx-badge--secondary"><?php echo esc_html( $e['label'] ); ?></span>
				<?php endif; ?>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>
</div>
