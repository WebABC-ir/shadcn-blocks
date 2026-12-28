<?php
/**
 * Chart block render callback.
 * Server-rendered inline SVG bar, line, area, and donut charts (zero React, CSP-safe).
 *
 * @package ShadcnBlocks
 */

defined( 'ABSPATH' ) || exit;

$chart_type    = in_array( $attributes['chartType'] ?? 'bar', array( 'bar', 'line', 'area', 'donut' ), true ) ? $attributes['chartType'] : 'bar';
$title         = sanitize_text_field( (string) ( $attributes['title'] ?? '' ) );
$description   = sanitize_text_field( (string) ( $attributes['description'] ?? '' ) );
$unit          = sanitize_text_field( (string) ( $attributes['unit'] ?? '' ) );
$unit_position = ( 'prefix' === ( $attributes['unitPosition'] ?? 'suffix' ) ) ? 'prefix' : 'suffix';
$show_legend   = ! empty( $attributes['showLegend'] );
$show_grid     = ! empty( $attributes['showGrid'] );
$show_values   = ! empty( $attributes['showValues'] );
$height        = max( 160, min( 560, (int) ( $attributes['height'] ?? 260 ) ) );
$series1_label = sanitize_text_field( (string) ( $attributes['series1Label'] ?? __( 'Series 1', 'shadcn-blocks' ) ) );
$series2_label = sanitize_text_field( (string) ( $attributes['series2Label'] ?? '' ) );
$raw_data      = is_array( $attributes['data'] ?? null ) ? $attributes['data'] : array();

$points = array();
foreach ( $raw_data as $row ) {
	if ( ! is_array( $row ) ) {
		continue;
	}
	$label = sanitize_text_field( (string) ( $row['label'] ?? '' ) );
	$val1  = isset( $row['value'] ) ? (float) $row['value'] : 0.0;
	$val2  = ( '' !== $series2_label && isset( $row['value2'] ) && '' !== $row['value2'] ) ? (float) $row['value2'] : null;
	$points[] = array(
		'label'  => $label,
		'value'  => max( 0.0, $val1 ),
		'value2' => null !== $val2 ? max( 0.0, $val2 ) : null,
	);
}

if ( empty( $points ) ) {
	return '';
}

$has_series2 = '' !== $series2_label && 'donut' !== $chart_type;
$chart_id    = wp_unique_id( 'bcx-chart-' );

$format_val = static function ( float $num ) use ( $unit, $unit_position ): string {
	$formatted = ( floor( $num ) === $num ) ? number_format_i18n( $num, 0 ) : number_format_i18n( $num, 1 );
	if ( '' === $unit ) {
		return $formatted;
	}
	return 'prefix' === $unit_position ? $unit . $formatted : $formatted . $unit;
};

$palette = array(
	'var(--chart-1, #e76e50)',
	'var(--chart-2, #2a9d90)',
	'var(--chart-3, #274754)',
	'var(--chart-4, #e8c468)',
	'var(--chart-5, #f4a462)',
);

$wrapper_attributes = get_block_wrapper_attributes(
	array(
		'class'              => 'bcx-chart bcx-chart--' . $chart_type,
		'id'                 => $chart_id,
		'data-bcx-chart'     => $chart_type,
		'data-unit'          => $unit,
		'data-unit-position' => $unit_position,
	)
);

// Enqueue plugin base CSS + lightweight hover tooltip enhancement only when rendered.
shadcn_blocks_enqueue_block_assets( 'shadcn-blocks-chart' );
if ( 'bar' === $chart_type && count( $points ) <= 12 && ! $has_series2 ) {
	shadcn_blocks_enqueue_web_component( 'spark-bars', 'motion' );
} else {
	shadcn_blocks_enqueue_web_component( 'motion' );
}

$view_w = 600;
$view_h = $height;
$pad_t  = 18;
$pad_r  = 16;
$pad_b  = 34;
$pad_l  = 44;
$plot_w = $view_w - $pad_l - $pad_r;
$plot_h = $view_h - $pad_t - $pad_b;

$max_val = 0.0;
foreach ( $points as $pt ) {
	if ( $pt['value'] > $max_val ) {
		$max_val = $pt['value'];
	}
	if ( $has_series2 && null !== $pt['value2'] && $pt['value2'] > $max_val ) {
		$max_val = $pt['value2'];
	}
}
if ( $max_val <= 0 ) {
	$max_val = 100.0;
}
// Nice ceiling for gridlines.
$magnitude = pow( 10, floor( log10( $max_val ) ) );
$nice_max  = ceil( $max_val / $magnitude ) * $magnitude;
if ( $nice_max <= 0 ) {
	$nice_max = 100.0;
}
$grid_steps = 4;
$count      = count( $points );
?>
<figure <?php echo $wrapper_attributes; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php if ( '' !== $title || '' !== $description ) : ?>
		<figcaption class="bcx-chart__header">
			<?php if ( '' !== $title ) : ?>
				<div class="bcx-chart__title"><?php echo esc_html( $title ); ?></div>
			<?php endif; ?>
			<?php if ( '' !== $description ) : ?>
				<div class="bcx-chart__desc"><?php echo esc_html( $description ); ?></div>
			<?php endif; ?>
		</figcaption>
	<?php endif; ?>

	<div class="bcx-chart__canvas">
		<?php if ( 'donut' === $chart_type ) : ?>
			<?php
			$total = 0.0;
			foreach ( $points as $pt ) {
				$total += $pt['value'];
			}
			if ( $total <= 0 ) {
				$total = 1.0;
			}
			$size         = min( 280, $height );
			$cx           = $size / 2;
			$cy           = $size / 2;
			$radius       = ( $size / 2 ) - 24;
			$stroke_w     = 28;
			$circumf      = 2 * M_PI * $radius;
			$offset_accum = 0.0;
			?>
			<div class="bcx-chart__donut-wrap">
				<svg
					class="bcx-chart__svg bcx-chart__svg--donut"
					viewBox="0 0 <?php echo esc_attr( (string) $size ); ?> <?php echo esc_attr( (string) $size ); ?>"
					width="<?php echo esc_attr( (string) $size ); ?>"
					height="<?php echo esc_attr( (string) $size ); ?>"
					role="img"
					aria-label="<?php echo esc_attr( '' !== $title ? $title : __( 'Donut chart', 'shadcn-blocks' ) ); ?>"
				>
					<circle
						cx="<?php echo esc_attr( (string) $cx ); ?>"
						cy="<?php echo esc_attr( (string) $cy ); ?>"
						r="<?php echo esc_attr( (string) $radius ); ?>"
						fill="none"
						stroke="var(--muted)"
						stroke-width="<?php echo esc_attr( (string) $stroke_w ); ?>"
					/>
					<?php foreach ( $points as $i => $pt ) : ?>
						<?php
						$fraction = $pt['value'] / $total;
						$dash_len = $fraction * $circumf;
						$dash_gap = max( 0.0, $circumf - $dash_len );
						$color    = $palette[ $i % count( $palette ) ];
						$pct      = round( $fraction * 100, 1 );
						?>
						<circle
							class="bcx-chart__hit"
							cx="<?php echo esc_attr( (string) $cx ); ?>"
							cy="<?php echo esc_attr( (string) $cy ); ?>"
							r="<?php echo esc_attr( (string) $radius ); ?>"
							fill="none"
							stroke="<?php echo esc_attr( $color ); ?>"
							stroke-width="<?php echo esc_attr( (string) $stroke_w ); ?>"
							stroke-dasharray="<?php echo esc_attr( sprintf( '%.2f %.2f', $dash_len, $dash_gap ) ); ?>"
							stroke-dashoffset="<?php echo esc_attr( sprintf( '%.2f', -$offset_accum ) ); ?>"
							transform="rotate(-90 <?php echo esc_attr( (string) $cx ); ?> <?php echo esc_attr( (string) $cy ); ?>)"
							tabindex="0"
							data-label="<?php echo esc_attr( $pt['label'] ); ?>"
							data-series="<?php echo esc_attr( $pt['label'] ); ?>"
							data-value="<?php echo esc_attr( $format_val( $pt['value'] ) . ' (' . $pct . '%)' ); ?>"
							data-color="<?php echo esc_attr( $color ); ?>"
						>
							<title><?php echo esc_html( $pt['label'] . ': ' . $format_val( $pt['value'] ) . ' (' . $pct . '%)' ); ?></title>
						</circle>
						<?php $offset_accum += $dash_len; ?>
					<?php endforeach; ?>
					<text x="<?php echo esc_attr( (string) $cx ); ?>" y="<?php echo esc_attr( (string) ( $cy - 4 ) ); ?>" text-anchor="middle" class="bcx-chart__donut-total">
						<?php echo esc_html( $format_val( $total ) ); ?>
					</text>
					<text x="<?php echo esc_attr( (string) $cx ); ?>" y="<?php echo esc_attr( (string) ( $cy + 16 ) ); ?>" text-anchor="middle" class="bcx-chart__donut-sub">
						<?php esc_html_e( 'Total', 'shadcn-blocks' ); ?>
					</text>
				</svg>
			</div>
		<?php else : ?>
			<svg
				class="bcx-chart__svg"
				viewBox="0 0 <?php echo esc_attr( (string) $view_w ); ?> <?php echo esc_attr( (string) $view_h ); ?>"
				preserveAspectRatio="xMidYMid meet"
				role="img"
				aria-label="<?php echo esc_attr( '' !== $title ? $title : __( 'Data chart', 'shadcn-blocks' ) ); ?>"
			>
				<?php if ( 'area' === $chart_type ) : ?>
					<defs>
						<linearGradient id="<?php echo esc_attr( $chart_id . '-grad1' ); ?>" x1="0" y1="0" x2="0" y2="1">
							<stop offset="5%" stop-color="<?php echo esc_attr( $palette[0] ); ?>" stop-opacity="0.38" />
							<stop offset="95%" stop-color="<?php echo esc_attr( $palette[0] ); ?>" stop-opacity="0.02" />
						</linearGradient>
						<?php if ( $has_series2 ) : ?>
							<linearGradient id="<?php echo esc_attr( $chart_id . '-grad2' ); ?>" x1="0" y1="0" x2="0" y2="1">
								<stop offset="5%" stop-color="<?php echo esc_attr( $palette[1] ); ?>" stop-opacity="0.32" />
								<stop offset="95%" stop-color="<?php echo esc_attr( $palette[1] ); ?>" stop-opacity="0.02" />
							</linearGradient>
						<?php endif; ?>
					</defs>
				<?php endif; ?>

				<?php if ( $show_grid ) : ?>
					<g class="bcx-chart__grid">
						<?php for ( $g = 0; $g <= $grid_steps; $g++ ) : ?>
							<?php
							$gy      = $pad_t + $plot_h - ( ( $g / $grid_steps ) * $plot_h );
							$tick_v  = ( $g / $grid_steps ) * $nice_max;
							?>
							<line x1="<?php echo esc_attr( (string) $pad_l ); ?>" y1="<?php echo esc_attr( sprintf( '%.1f', $gy ) ); ?>" x2="<?php echo esc_attr( (string) ( $view_w - $pad_r ) ); ?>" y2="<?php echo esc_attr( sprintf( '%.1f', $gy ) ); ?>" />
							<text x="<?php echo esc_attr( (string) ( $pad_l - 8 ) ); ?>" y="<?php echo esc_attr( sprintf( '%.1f', $gy + 4 ) ); ?>" text-anchor="end" class="bcx-chart__axis-label">
								<?php echo esc_html( $format_val( $tick_v ) ); ?>
							</text>
						<?php endfor; ?>
					</g>
				<?php endif; ?>

				<?php if ( 'bar' === $chart_type ) : ?>
					<?php
					$slot_w = $plot_w / max( 1, $count );
					$gap    = min( 14, $slot_w * 0.24 );
					$bar_w  = $has_series2 ? max( 6, ( $slot_w - $gap - 4 ) / 2 ) : max( 10, $slot_w - $gap );
					?>
					<g class="bcx-chart__bars">
						<?php foreach ( $points as $i => $pt ) : ?>
							<?php
							$slot_x = $pad_l + ( $i * $slot_w );
							$h1     = ( $pt['value'] / $nice_max ) * $plot_h;
							$y1     = $pad_t + $plot_h - $h1;
							$x1     = $has_series2 ? ( $slot_x + $gap / 2 ) : ( $slot_x + ( $slot_w - $bar_w ) / 2 );
							?>
							<rect
								class="bcx-chart__bar bcx-chart__hit"
								x="<?php echo esc_attr( sprintf( '%.1f', $x1 ) ); ?>"
								y="<?php echo esc_attr( sprintf( '%.1f', $y1 ) ); ?>"
								width="<?php echo esc_attr( sprintf( '%.1f', $bar_w ) ); ?>"
								height="<?php echo esc_attr( sprintf( '%.1f', max( 1.0, $h1 ) ) ); ?>"
								rx="4"
								fill="<?php echo esc_attr( $palette[0] ); ?>"
								tabindex="0"
								data-label="<?php echo esc_attr( $pt['label'] ); ?>"
								data-series="<?php echo esc_attr( $series1_label ); ?>"
								data-value="<?php echo esc_attr( $format_val( $pt['value'] ) ); ?>"
								data-color="<?php echo esc_attr( $palette[0] ); ?>"
							>
								<title><?php echo esc_html( $pt['label'] . ' — ' . $series1_label . ': ' . $format_val( $pt['value'] ) ); ?></title>
							</rect>
							<?php if ( $show_values ) : ?>
								<text x="<?php echo esc_attr( sprintf( '%.1f', $x1 + $bar_w / 2 ) ); ?>" y="<?php echo esc_attr( sprintf( '%.1f', max( $pad_t + 10, $y1 - 5 ) ) ); ?>" text-anchor="middle" class="bcx-chart__value-label">
									<?php echo esc_html( $format_val( $pt['value'] ) ); ?>
								</text>
							<?php endif; ?>

							<?php if ( $has_series2 && null !== $pt['value2'] ) : ?>
								<?php
								$h2 = ( $pt['value2'] / $nice_max ) * $plot_h;
								$y2 = $pad_t + $plot_h - $h2;
								$x2 = $x1 + $bar_w + 4;
								?>
								<rect
									class="bcx-chart__bar bcx-chart__hit"
									x="<?php echo esc_attr( sprintf( '%.1f', $x2 ) ); ?>"
									y="<?php echo esc_attr( sprintf( '%.1f', $y2 ) ); ?>"
									width="<?php echo esc_attr( sprintf( '%.1f', $bar_w ) ); ?>"
									height="<?php echo esc_attr( sprintf( '%.1f', max( 1.0, $h2 ) ) ); ?>"
									rx="4"
									fill="<?php echo esc_attr( $palette[1] ); ?>"
									tabindex="0"
									data-label="<?php echo esc_attr( $pt['label'] ); ?>"
									data-series="<?php echo esc_attr( $series2_label ); ?>"
									data-value="<?php echo esc_attr( $format_val( $pt['value2'] ) ); ?>"
									data-color="<?php echo esc_attr( $palette[1] ); ?>"
								>
									<title><?php echo esc_html( $pt['label'] . ' — ' . $series2_label . ': ' . $format_val( $pt['value2'] ) ); ?></title>
								</rect>
							<?php endif; ?>

							<text x="<?php echo esc_attr( sprintf( '%.1f', $slot_x + $slot_w / 2 ) ); ?>" y="<?php echo esc_attr( (string) ( $view_h - 10 ) ); ?>" text-anchor="middle" class="bcx-chart__axis-label">
								<?php echo esc_html( $pt['label'] ); ?>
							</text>
						<?php endforeach; ?>
					</g>
				<?php else : ?>
					<?php
					// Line or Area chart.
					$step_x   = $count > 1 ? ( $plot_w / ( $count - 1 ) ) : 0;
					$coords1  = array();
					$coords2  = array();
					$baseline = $pad_t + $plot_h;

					foreach ( $points as $i => $pt ) {
						$px        = $count > 1 ? ( $pad_l + ( $i * $step_x ) ) : ( $pad_l + $plot_w / 2 );
						$py1       = $baseline - ( ( $pt['value'] / $nice_max ) * $plot_h );
						$coords1[] = array( 'x' => $px, 'y' => $py1, 'pt' => $pt );

						if ( $has_series2 && null !== $pt['value2'] ) {
							$py2       = $baseline - ( ( $pt['value2'] / $nice_max ) * $plot_h );
							$coords2[] = array( 'x' => $px, 'y' => $py2, 'pt' => $pt );
						}
					}

					$build_path = static function ( array $coords ): string {
						$parts = array();
						foreach ( $coords as $idx => $c ) {
							$parts[] = ( 0 === $idx ? 'M' : 'L' ) . sprintf( '%.1f %.1f', $c['x'], $c['y'] );
						}
						return implode( ' ', $parts );
					};

					$path1 = $build_path( $coords1 );
					$path2 = ! empty( $coords2 ) ? $build_path( $coords2 ) : '';
					?>
					<?php if ( 'area' === $chart_type && count( $coords1 ) > 1 ) : ?>
						<?php
						$first1 = $coords1[0];
						$last1  = $coords1[ count( $coords1 ) - 1 ];
						$area1  = $path1 . sprintf( ' L%.1f %.1f L%.1f %.1f Z', $last1['x'], $baseline, $first1['x'], $baseline );
						?>
						<path d="<?php echo esc_attr( $area1 ); ?>" fill="url(#<?php echo esc_attr( $chart_id . '-grad1' ); ?>)" />
						<?php if ( $has_series2 && count( $coords2 ) > 1 ) : ?>
							<?php
							$first2 = $coords2[0];
							$last2  = $coords2[ count( $coords2 ) - 1 ];
							$area2  = $path2 . sprintf( ' L%.1f %.1f L%.1f %.1f Z', $last2['x'], $baseline, $first2['x'], $baseline );
							?>
							<path d="<?php echo esc_attr( $area2 ); ?>" fill="url(#<?php echo esc_attr( $chart_id . '-grad2' ); ?>)" />
						<?php endif; ?>
					<?php endif; ?>

					<?php if ( '' !== $path1 ) : ?>
						<path d="<?php echo esc_attr( $path1 ); ?>" fill="none" stroke="<?php echo esc_attr( $palette[0] ); ?>" stroke-width="2.25" stroke-linejoin="round" stroke-linecap="round" />
					<?php endif; ?>
					<?php if ( '' !== $path2 ) : ?>
						<path d="<?php echo esc_attr( $path2 ); ?>" fill="none" stroke="<?php echo esc_attr( $palette[1] ); ?>" stroke-width="2.25" stroke-linejoin="round" stroke-linecap="round" />
					<?php endif; ?>

					<g class="bcx-chart__points">
						<?php foreach ( $coords1 as $c ) : ?>
							<circle
								class="bcx-chart__dot bcx-chart__hit"
								cx="<?php echo esc_attr( sprintf( '%.1f', $c['x'] ) ); ?>"
								cy="<?php echo esc_attr( sprintf( '%.1f', $c['y'] ) ); ?>"
								r="4.5"
								fill="<?php echo esc_attr( $palette[0] ); ?>"
								stroke="var(--background)"
								stroke-width="2"
								tabindex="0"
								data-label="<?php echo esc_attr( $c['pt']['label'] ); ?>"
								data-series="<?php echo esc_attr( $series1_label ); ?>"
								data-value="<?php echo esc_attr( $format_val( $c['pt']['value'] ) ); ?>"
								data-color="<?php echo esc_attr( $palette[0] ); ?>"
							>
								<title><?php echo esc_html( $c['pt']['label'] . ' — ' . $series1_label . ': ' . $format_val( $c['pt']['value'] ) ); ?></title>
							</circle>
							<?php if ( $show_values ) : ?>
								<text x="<?php echo esc_attr( sprintf( '%.1f', $c['x'] ) ); ?>" y="<?php echo esc_attr( sprintf( '%.1f', max( $pad_t + 10, $c['y'] - 9 ) ) ); ?>" text-anchor="middle" class="bcx-chart__value-label">
									<?php echo esc_html( $format_val( $c['pt']['value'] ) ); ?>
								</text>
							<?php endif; ?>
							<text x="<?php echo esc_attr( sprintf( '%.1f', $c['x'] ) ); ?>" y="<?php echo esc_attr( (string) ( $view_h - 10 ) ); ?>" text-anchor="middle" class="bcx-chart__axis-label">
								<?php echo esc_html( $c['pt']['label'] ); ?>
							</text>
						<?php endforeach; ?>

						<?php foreach ( $coords2 as $c ) : ?>
							<circle
								class="bcx-chart__dot bcx-chart__hit"
								cx="<?php echo esc_attr( sprintf( '%.1f', $c['x'] ) ); ?>"
								cy="<?php echo esc_attr( sprintf( '%.1f', $c['y'] ) ); ?>"
								r="4.5"
								fill="<?php echo esc_attr( $palette[1] ); ?>"
								stroke="var(--background)"
								stroke-width="2"
								tabindex="0"
								data-label="<?php echo esc_attr( $c['pt']['label'] ); ?>"
								data-series="<?php echo esc_attr( $series2_label ); ?>"
								data-value="<?php echo esc_attr( $format_val( (float) $c['pt']['value2'] ) ); ?>"
								data-color="<?php echo esc_attr( $palette[1] ); ?>"
							>
								<title><?php echo esc_html( $c['pt']['label'] . ' — ' . $series2_label . ': ' . $format_val( (float) $c['pt']['value2'] ) ); ?></title>
							</circle>
						<?php endforeach; ?>
					</g>
				<?php endif; ?>
			</svg>
		<?php endif; ?>

		<div class="bcx-chart__tooltip" role="status" aria-live="polite" hidden></div>
	</div>

	<?php if ( $show_legend ) : ?>
		<div class="bcx-chart__legend">
			<?php if ( 'donut' === $chart_type ) : ?>
				<?php foreach ( $points as $i => $pt ) : ?>
					<span class="bcx-chart__legend-item">
						<span class="bcx-chart__swatch" style="background-color:<?php echo esc_attr( $palette[ $i % count( $palette ) ] ); ?>"></span>
						<span><?php echo esc_html( $pt['label'] ); ?></span>
						<span class="bcx-chart__legend-val"><?php echo esc_html( $format_val( $pt['value'] ) ); ?></span>
					</span>
				<?php endforeach; ?>
			<?php else : ?>
				<span class="bcx-chart__legend-item">
					<span class="bcx-chart__swatch" style="background-color:<?php echo esc_attr( $palette[0] ); ?>"></span>
					<span><?php echo esc_html( $series1_label ); ?></span>
				</span>
				<?php if ( $has_series2 ) : ?>
					<span class="bcx-chart__legend-item">
						<span class="bcx-chart__swatch" style="background-color:<?php echo esc_attr( $palette[1] ); ?>"></span>
						<span><?php echo esc_html( $series2_label ); ?></span>
					</span>
				<?php endif; ?>
			<?php endif; ?>
		</div>
	<?php endif; ?>
</figure>
