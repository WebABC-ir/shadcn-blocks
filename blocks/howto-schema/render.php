<?php
defined( 'ABSPATH' ) || exit;
shadcn_blocks_enqueue_block_assets();

$title         = (string) ( $attributes['title'] ?? '' );
$description   = (string) ( $attributes['description'] ?? '' );
$total_time    = (string) ( $attributes['totalTime'] ?? '' );
$iso_time      = (string) ( $attributes['isoTime'] ?? '' );
$est_cost      = (string) ( $attributes['estimatedCost'] ?? '' );
$supplies      = is_array( $attributes['supplies'] ?? null ) ? array_values( array_filter( array_map( 'strval', $attributes['supplies'] ) ) ) : array();
$steps         = is_array( $attributes['steps'] ?? null ) ? $attributes['steps'] : array();
$enable_schema = ! empty( $attributes['enableSchema'] );

if ( empty( $steps ) ) {
	return;
}

$wrapper = get_block_wrapper_attributes( array( 'class' => 'bcx-howto' ) );
?>
<section <?php echo $wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<header>
		<?php if ( '' !== $title ) : ?><h2 class="bcx-howto__title"><?php echo esc_html( $title ); ?></h2><?php endif; ?>
		<?php if ( '' !== $description ) : ?><p class="bcx-howto__desc"><?php echo esc_html( $description ); ?></p><?php endif; ?>
	</header>
	<?php if ( '' !== $total_time || '' !== $est_cost ) : ?>
		<div class="bcx-howto__meta">
			<?php if ( '' !== $total_time ) : ?>
				<span class="bcx-howto__meta-item"><?php echo shadcn_blocks_render_icon( 'clock', 15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php echo esc_html( $total_time ); ?></span></span>
			<?php endif; ?>
			<?php if ( '' !== $est_cost ) : ?>
				<span class="bcx-howto__meta-item"><?php echo shadcn_blocks_render_icon( 'tag', 15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php echo esc_html( $est_cost ); ?></span></span>
			<?php endif; ?>
		</div>
	<?php endif; ?>
	<?php if ( ! empty( $supplies ) ) : ?>
		<div class="bcx-howto__supplies">
			<?php foreach ( $supplies as $sup ) : ?>
				<span class="bcx-howto__chip"><?php echo esc_html( $sup ); ?></span>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>
	<ol class="bcx-howto__list">
		<?php foreach ( $steps as $idx => $st ) :
			$st_title = (string) ( $st['title'] ?? '' );
			$st_text  = (string) ( $st['text'] ?? '' );
			?>
			<li class="bcx-howto__step">
				<span class="bcx-howto__num" aria-hidden="true"><?php echo (int) ( $idx + 1 ); ?></span>
				<div>
					<?php if ( '' !== $st_title ) : ?><h3 class="bcx-howto__step-title"><?php echo esc_html( $st_title ); ?></h3><?php endif; ?>
					<?php if ( '' !== $st_text ) : ?><p class="bcx-howto__step-text"><?php echo esc_html( $st_text ); ?></p><?php endif; ?>
				</div>
			</li>
		<?php endforeach; ?>
	</ol>
</section>
<?php
if ( $enable_schema ) {
	$schema_steps = array();
	foreach ( $steps as $idx => $st ) {
		$schema_steps[] = array(
			'@type'    => 'HowToStep',
			'position' => $idx + 1,
			'name'     => (string) ( $st['title'] ?? '' ),
			'text'     => (string) ( $st['text'] ?? '' ),
		);
	}
	$schema = array(
		'@context'    => 'https://schema.org',
		'@type'       => 'HowTo',
		'name'        => '' !== $title ? $title : get_the_title(),
		'description' => $description,
		'step'        => $schema_steps,
	);
	if ( '' !== $iso_time ) {
		$schema['totalTime'] = $iso_time;
	}
	if ( ! empty( $supplies ) ) {
		$schema['supply'] = array_map( static fn( $s ) => array( '@type' => 'HowToSupply', 'name' => $s ), $supplies );
	}
	echo shadcn_blocks_render_json_ld( $schema ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}
