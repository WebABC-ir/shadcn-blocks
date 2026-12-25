<?php
defined( 'ABSPATH' ) || exit;

shadcn_blocks_enqueue_block_assets();

$mode   = 'ical' === ( $attributes['mode'] ?? 'manual' ) ? 'ical' : 'manual';
$ical   = esc_url_raw( (string) ( $attributes['icalUrl'] ?? '' ) );
$max_n  = max( 1, min( 20, absint( $attributes['maxEvents'] ?? 5 ) ) );
$events = array();

if ( 'ical' === $mode && '' !== $ical && wp_http_validate_url( $ical ) ) {
	$t_key  = 'shadcn_blocks_ics_' . md5( $ical );
	$cached = get_transient( $t_key );
	if ( is_array( $cached ) ) {
		$events = $cached;
	} else {
		$resp = wp_safe_remote_get( $ical, array( 'timeout' => 6 ) );
		if ( ! is_wp_error( $resp ) && 200 === wp_remote_retrieve_response_code( $resp ) ) {
			$body = str_replace( array( "\r\n", "\r" ), "\n", (string) wp_remote_retrieve_body( $resp ) );
			if ( preg_match_all( '/BEGIN:VEVENT(.*?)END:VEVENT/is', $body, $matches ) ) {
				foreach ( $matches[1] as $raw_ev ) {
					$summary  = preg_match( '/SUMMARY(?:;[^:]*)?:([^\n]+)/i', $raw_ev, $m ) ? trim( $m[1] ) : '';
					$dtstart  = preg_match( '/DTSTART(?:;[^:]*)?:([^\n]+)/i', $raw_ev, $m ) ? trim( $m[1] ) : '';
					$location = preg_match( '/LOCATION(?:;[^:]*)?:([^\n]+)/i', $raw_ev, $m ) ? trim( $m[1] ) : '';
					$url      = preg_match( '/URL(?:;[^:]*)?:([^\n]+)/i', $raw_ev, $m ) ? trim( $m[1] ) : '';
					$ts       = $dtstart ? strtotime( $dtstart ) : false;
					if ( '' !== $summary ) {
						$events[] = array(
							'date'     => $ts ? gmdate( 'Y-m-d', $ts ) : $dtstart,
							'time'     => $ts ? gmdate( 'H:i', $ts ) : '',
							'title'    => $summary,
							'location' => $location,
							'url'      => $url,
						);
					}
				}
				set_transient( $t_key, $events, HOUR_IN_SECONDS );
			}
		}
	}
	$events = array_slice( $events, 0, $max_n );
} else {
	$events = is_array( $attributes['items'] ?? null ) ? $attributes['items'] : array();
}
?>
<div <?php echo get_block_wrapper_attributes( array( 'style' => 'display:grid;gap:0.75rem;' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php foreach ( $events as $ev ) : ?>
		<article class="bcx-card bcx-card--hover bcx-card__inner" style="flex-direction:row;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:1rem;">
			<div style="display:flex;align-items:center;gap:1rem;">
				<span class="bcx-badge bcx-badge--secondary" style="font-family:var(--font-mono);"><?php echo esc_html( (string) ( $ev['date'] ?? '' ) ); ?></span>
				<div>
					<h3 style="margin:0;font-size:1rem;font-weight:600;"><?php echo esc_html( (string) ( $ev['title'] ?? '' ) ); ?></h3>
					<div style="font-size:0.8125rem;color:var(--muted-foreground);margin-block-start:0.15rem;">
						<?php echo esc_html( implode( ' · ', array_filter( array( (string) ( $ev['time'] ?? '' ), (string) ( $ev['location'] ?? '' ) ) ) ) ); ?>
					</div>
				</div>
			</div>
			<?php if ( ! empty( $ev['url'] ) ) : ?>
				<a class="bcx-btn bcx-btn--outline bcx-btn--sm" href="<?php echo esc_url( (string) $ev['url'] ); ?>"><?php esc_html_e( 'Details', 'shadcn-blocks' ); ?></a>
			<?php endif; ?>
		</article>
	<?php endforeach; ?>
</div>
<?php
if ( ! empty( $attributes['enableSchema'] ) && ! empty( $events ) && function_exists( 'shadcn_blocks_render_json_ld' ) ) {
	$ev_graph = array();
	foreach ( $events as $ev ) {
		$ev_title = trim( wp_strip_all_tags( (string) ( $ev['title'] ?? '' ) ) );
		$ev_date  = trim( (string) ( $ev['date'] ?? '' ) );
		if ( '' === $ev_title || '' === $ev_date ) {
			continue;
		}
		$ev_time = trim( (string) ( $ev['time'] ?? '' ) );
		$start   = shadcn_blocks_event_schema_datetime( $ev_date, $ev_time );
		$node    = array(
			'@type'     => 'Event',
			'name'      => $ev_title,
			'startDate' => $start,
		);
		if ( ! empty( $ev['location'] ) ) {
			$node['location'] = array(
				'@type' => 'Place',
				'name'  => wp_strip_all_tags( (string) $ev['location'] ),
			);
		}
		if ( ! empty( $ev['url'] ) ) {
			$node['url'] = esc_url_raw( (string) $ev['url'] );
		}
		$ev_graph[] = $node;
	}
	if ( ! empty( $ev_graph ) ) {
		$payload = count( $ev_graph ) === 1
			? array_merge( array( '@context' => 'https://schema.org' ), $ev_graph[0] )
			: array( '@context' => 'https://schema.org', '@graph' => $ev_graph );
		echo shadcn_blocks_render_json_ld( $payload ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
}
?>
