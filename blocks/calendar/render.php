<?php
defined( 'ABSPATH' ) || exit;

$interactive = ! array_key_exists( 'interactive', $attributes ) || ! empty( $attributes['interactive'] );
if ( $interactive ) {
	shadcn_blocks_enqueue_web_component( 'event-calendar' );
} else {
	shadcn_blocks_enqueue_block_assets();
}

$init_month = trim( (string) ( $attributes['initialMonth'] ?? '' ) );
$week_start = (int) ( $attributes['weekStartsOn'] ?? 0 ) === 1 ? 1 : 0;
$events     = is_array( $attributes['events'] ?? null ) ? $attributes['events'] : array();

$tz    = wp_timezone();
$today = ( new DateTimeImmutable( 'now', $tz ) )->format( 'Y-m-d' );
if ( preg_match( '/^\d{4}-\d{2}$/', $init_month ) ) {
	$base = DateTimeImmutable::createFromFormat( 'Y-m-d', $init_month . '-01', $tz );
} else {
	$base = new DateTimeImmutable( 'first day of this month', $tz );
}
if ( ! ( $base instanceof DateTimeImmutable ) ) {
	$base = new DateTimeImmutable( 'first day of this month', $tz );
}

$year      = (int) $base->format( 'Y' );
$month     = (int) $base->format( 'n' );
$days_in_m = (int) $base->format( 't' );
$first_dow = (int) $base->format( 'w' ); // 0 = Sun..6 = Sat.
$offset    = ( $first_dow - $week_start + 7 ) % 7;

$event_map = array();
foreach ( $events as $ev ) {
	$d = trim( (string) ( $ev['date'] ?? '' ) );
	if ( '' !== $d ) {
		$event_map[ $d ][] = array(
			'title' => (string) ( $ev['title'] ?? '' ),
			'url'   => (string) ( $ev['url'] ?? '' ),
		);
	}
}

$weekdays = 1 === $week_start
	? array( 'Mo', 'Tu', 'We', 'Th', 'Fr', 'Sa', 'Su' )
	: array( 'Su', 'Mo', 'Tu', 'We', 'Th', 'Fr', 'Sa' );

$wrapper = get_block_wrapper_attributes(
	array(
		'class'              => 'bcx-card bcx-cal',
		'data-bcx-calendar'  => $interactive ? '1' : '0',
		'data-year'          => (string) $year,
		'data-month'         => (string) $month,
		'data-week-start'    => (string) $week_start,
		'data-today'         => $today,
		'data-events'        => wp_json_encode( $event_map ),
	)
);
?>
<sc-event-calendar <?php echo $wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="bcx-cal__head">
		<?php if ( $interactive ) : ?>
			<button type="button" class="bcx-btn bcx-btn--outline bcx-btn--sm bcx-cal__nav" data-cal-prev data-bcx-cal-prev aria-label="<?php esc_attr_e( 'Previous month', 'shadcn-blocks' ); ?>">&lsaquo;</button>
		<?php endif; ?>
		<div class="bcx-cal__label" data-cal-label data-bcx-cal-label><?php echo esc_html( wp_date( 'F Y', $base->getTimestamp(), $tz ) ); ?></div>
		<?php if ( $interactive ) : ?>
			<button type="button" class="bcx-btn bcx-btn--outline bcx-btn--sm bcx-cal__nav" data-cal-next data-bcx-cal-next aria-label="<?php esc_attr_e( 'Next month', 'shadcn-blocks' ); ?>">&rsaquo;</button>
		<?php endif; ?>
	</div>
	<div class="bcx-cal__grid" role="grid" aria-label="<?php echo esc_attr( wp_date( 'F Y', $base->getTimestamp(), $tz ) ); ?>">
		<div class="bcx-cal__weekdays" role="row">
			<?php foreach ( $weekdays as $wd ) : ?>
				<span class="bcx-cal__wd" role="columnheader"><?php echo esc_html( $wd ); ?></span>
			<?php endforeach; ?>
		</div>
		<div class="bcx-cal__days" data-cal-days data-bcx-cal-days>
			<?php for ( $i = 0; $i < $offset; $i++ ) : ?>
				<span class="bcx-cal__empty" aria-hidden="true"></span>
			<?php endfor; ?>
			<?php for ( $d = 1; $d <= $days_in_m; $d++ ) :
				$iso      = sprintf( '%04d-%02d-%02d', $year, $month, $d );
				$is_today = ( $iso === $today );
				$has_ev   = ! empty( $event_map[ $iso ] );
				?>
				<button type="button" class="bcx-cal__day<?php echo $is_today ? ' is-today' : ''; ?><?php echo $has_ev ? ' has-event' : ''; ?>" data-cal-day data-date="<?php echo esc_attr( $iso ); ?>" aria-pressed="false">
					<span><?php echo (int) $d; ?></span>
					<?php if ( $has_ev ) : ?><span class="bcx-cal__dot" aria-hidden="true"></span><?php endif; ?>
				</button>
			<?php endfor; ?>
		</div>
	</div>
	<div class="bcx-cal__events" data-cal-events data-bcx-cal-events hidden></div>
</sc-event-calendar>
