<?php
defined( 'ABSPATH' ) || exit;
shadcn_blocks_enqueue_block_assets();

$heading    = (string) ( $attributes['heading'] ?? __( 'Business Hours', 'shadcn-blocks' ) );
$show_stat  = ! empty( $attributes['showStatus'] );
$use_schema = ! empty( $attributes['enableSchema'] );
$days       = is_array( $attributes['days'] ?? null ) ? $attributes['days'] : array();
$today_name = (string) current_time( 'l' );
$now_hm     = (string) current_time( 'H:i' );
$is_open    = false;
$specs      = array();

foreach ( $days as $d ) {
	$day    = (string) ( $d['day'] ?? '' );
	$closed = ! empty( $d['closed'] );
	$open   = (string) ( $d['open'] ?? '' );
	$close  = (string) ( $d['close'] ?? '' );
	if ( ! $closed && '' !== $open && '' !== $close ) {
		$specs[] = array(
			'@type'     => 'OpeningHoursSpecification',
			'dayOfWeek' => $day,
			'opens'     => $open,
			'closes'    => $close,
		);
		if ( 0 === strcasecmp( $day, $today_name ) && $now_hm >= $open && $now_hm <= $close ) {
			$is_open = true;
		}
	}
}
?>
<section <?php echo get_block_wrapper_attributes( array( 'class' => 'bcx-hours' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="bcx-hours__head">
		<h3 class="bcx-hours__title"><?php echo esc_html( $heading ); ?></h3>
		<?php if ( $show_stat ) : ?>
			<span class="bcx-badge <?php echo $is_open ? '' : 'bcx-badge--outline'; ?>">
				<?php echo $is_open ? esc_html__( 'Open Now', 'shadcn-blocks' ) : esc_html__( 'Closed', 'shadcn-blocks' ); ?>
			</span>
		<?php endif; ?>
	</div>
	<ul class="bcx-hours__list">
		<?php foreach ( $days as $d ) : ?>
			<?php
			$day      = (string) ( $d['day'] ?? '' );
			$closed   = ! empty( $d['closed'] );
			$is_today = 0 === strcasecmp( $day, $today_name );
			?>
			<li class="bcx-hours__row<?php echo $is_today ? ' is-today' : ''; ?>">
				<span><?php echo esc_html( $day ); ?></span>
				<span class="bcx-hours__time">
					<?php echo $closed ? esc_html__( 'Closed', 'shadcn-blocks' ) : esc_html( (string) ( $d['open'] ?? '' ) . ' – ' . (string) ( $d['close'] ?? '' ) ); ?>
				</span>
			</li>
		<?php endforeach; ?>
	</ul>
</section>
<?php if ( $use_schema && ! empty( $specs ) ) : ?>
<?php echo shadcn_blocks_render_json_ld( array( '@context' => 'https://schema.org', '@type' => 'LocalBusiness', 'name' => get_bloginfo( 'name' ), 'openingHoursSpecification' => $specs ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
<?php endif; ?>
