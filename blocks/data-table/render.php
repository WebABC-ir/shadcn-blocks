<?php
defined( 'ABSPATH' ) || exit;

$search = ! empty( $attributes['searchable'] );
$sort   = ! empty( $attributes['sortable'] );
if ( $search || $sort ) {
	if ( $sort ) {
		shadcn_blocks_enqueue_web_component( 'data-table', 'sortable-table' );
	} else {
		shadcn_blocks_enqueue_web_component( 'data-table' );
	}
} else {
	shadcn_blocks_enqueue_block_assets();
}

$headers = is_array( $attributes['headers'] ?? null ) ? $attributes['headers'] : array();
$rows    = is_array( $attributes['rows'] ?? null ) ? $attributes['rows'] : array();
$cls     = array( 'bcx-table' );
if ( ! empty( $attributes['striped'] ) ) {
	$cls[] = 'bcx-table--striped';
}
if ( ! empty( $attributes['stickyHeader'] ) ) {
	$cls[] = 'bcx-table--sticky';
}
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => 'bcx-data-table' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php if ( $search || $sort ) : ?>
		<sc-data-table style="display:block;">
	<?php endif; ?>
	<?php if ( $search ) : ?>
		<div style="margin-block-end:0.75rem;">
			<input type="search" class="bcx-input" data-filter style="max-inline-size:18rem;" placeholder="<?php esc_attr_e( 'Filter rows...', 'shadcn-blocks' ); ?>" aria-label="<?php esc_attr_e( 'Filter table rows', 'shadcn-blocks' ); ?>" />
		</div>
	<?php endif; ?>
	<div class="bcx-table-wrap">
		<table class="<?php echo esc_attr( implode( ' ', $cls ) ); ?>">
			<?php if ( ! empty( $headers ) ) : ?>
				<thead>
					<tr>
						<?php foreach ( $headers as $h ) : ?>
							<th<?php echo $sort ? ' data-sort="text" aria-sort="none"' : ''; ?>>
								<?php if ( $sort ) : ?>
									<button type="button" style="background:none;border:0;padding:0;font:inherit;color:inherit;cursor:pointer;display:inline-flex;align-items:center;gap:0.35rem;">
										<span><?php echo esc_html( (string) $h ); ?></span>
										<span aria-hidden="true">&#8597;</span>
									</button>
								<?php else : ?>
									<?php echo esc_html( (string) $h ); ?>
								<?php endif; ?>
							</th>
						<?php endforeach; ?>
					</tr>
				</thead>
			<?php endif; ?>
			<tbody>
				<?php foreach ( $rows as $row ) : ?>
					<?php $row = is_array( $row ) ? $row : array(); ?>
					<tr>
						<?php foreach ( $headers as $ci => $_ ) : ?>
							<td><?php echo esc_html( (string) ( $row[ $ci ] ?? '' ) ); ?></td>
						<?php endforeach; ?>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	</div>
	<?php if ( $search || $sort ) : ?>
		</sc-data-table>
	<?php endif; ?>
</div>
