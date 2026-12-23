<?php
defined( 'ABSPATH' ) || exit;

shadcn_blocks_enqueue_block_assets();

$columns = is_array( $attributes['columns'] ?? null ) ? $attributes['columns'] : array();
$rows    = is_array( $attributes['rows'] ?? null ) ? $attributes['rows'] : array();
$wrapper = get_block_wrapper_attributes( array( 'class' => 'bcx-comparison-wrap' ) );

$render_cell = static function ( string $val ): string {
	$lower = strtolower( trim( $val ) );
	if ( in_array( $lower, array( 'yes', 'true', '✓' ), true ) ) {
		return '<span class="bcx-cmp-yes" aria-label="' . esc_attr__( 'Included', 'shadcn-blocks' ) . '">&#10003;</span>';
	}
	if ( in_array( $lower, array( 'no', 'false', '✕', '-' ), true ) ) {
		return '<span class="bcx-cmp-no" aria-label="' . esc_attr__( 'Not included', 'shadcn-blocks' ) . '">&#8212;</span>';
	}
	return esc_html( $val );
};
?>
<div <?php echo $wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<table class="bcx-comparison-table">
		<?php if ( ! empty( $columns ) ) : ?>
		<thead>
			<tr>
				<?php foreach ( $columns as $col ) : ?>
					<th scope="col"><?php echo esc_html( (string) $col ); ?></th>
				<?php endforeach; ?>
			</tr>
		</thead>
		<?php endif; ?>
		<tbody>
			<?php foreach ( $rows as $row ) : ?>
				<?php if ( ! is_array( $row ) ) { continue; } ?>
				<tr>
					<?php foreach ( $row as $ci => $cell ) : ?>
						<?php if ( 0 === $ci ) : ?>
							<th scope="row"><?php echo esc_html( (string) $cell ); ?></th>
						<?php else : ?>
							<td><?php echo $render_cell( (string) $cell ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></td>
						<?php endif; ?>
					<?php endforeach; ?>
				</tr>
			<?php endforeach; ?>
		</tbody>
	</table>
</div>
