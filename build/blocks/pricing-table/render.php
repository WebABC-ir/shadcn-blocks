<?php
defined( 'ABSPATH' ) || exit;

$show_toggle = ! empty( $attributes['showBillingToggle'] );
if ( $show_toggle ) {
	shadcn_blocks_enqueue_web_component( 'pricing-toggle' );
} else {
	shadcn_blocks_enqueue_block_assets();
}

$plans         = is_array( $attributes['plans'] ?? null ) ? $attributes['plans'] : array();
$monthly_label = (string) ( $attributes['monthlyLabel'] ?? __( 'Monthly', 'shadcn-blocks' ) );
$annual_label  = (string) ( $attributes['annualLabel'] ?? __( 'Annual', 'shadcn-blocks' ) );
$annual_badge  = (string) ( $attributes['annualBadge'] ?? '' );

if ( empty( $plans ) ) {
	return;
}

$wrapper = get_block_wrapper_attributes( array(
	'class' => 'bcx-pricing',
) );
?>
<div <?php echo $wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php if ( $show_toggle ) : ?>
		<sc-pricing-toggle period="monthly" class="bcx-pricing__scope">
			<div class="bcx-pricing__toggle" role="group" aria-label="<?php esc_attr_e( 'Billing cycle', 'shadcn-blocks' ); ?>">
				<button type="button" class="bcx-pricing__toggle-btn is-active" data-period-trigger="monthly" aria-pressed="true" data-active><?php echo esc_html( $monthly_label ); ?></button>
				<button type="button" class="bcx-pricing__toggle-btn" data-period-trigger="annual" aria-pressed="false">
					<?php echo esc_html( $annual_label ); ?>
					<?php if ( '' !== $annual_badge ) : ?>
						<span class="bcx-badge bcx-badge--secondary"><?php echo esc_html( $annual_badge ); ?></span>
					<?php endif; ?>
				</button>
			</div>
	<?php endif; ?>

	<div class="bcx-pricing__grid">
		<?php foreach ( $plans as $plan ) : ?>
			<?php
			$featured  = ! empty( $plan['featured'] );
			$badge     = trim( (string) ( $plan['badge'] ?? '' ) );
			$features  = array_filter( array_map( 'trim', explode( "\n", (string) ( $plan['features'] ?? '' ) ) ) );
			$cta_label = (string) ( $plan['ctaLabel'] ?? __( 'Get Started', 'shadcn-blocks' ) );
			$cta_url   = (string) ( $plan['ctaUrl'] ?? '#' );
			$m_price   = (string) ( $plan['monthlyPrice'] ?? '' );
			$a_price   = (string) ( $plan['annualPrice'] ?? '' );
			$m_period  = (string) ( $plan['monthlyPeriod'] ?? '/mo' );
			$a_period  = (string) ( $plan['annualPeriod'] ?? '/yr' );
			?>
			<article class="bcx-card bcx-pricing__card<?php echo $featured ? ' is-featured' : ''; ?>">
				<div class="bcx-card__inner bcx-pricing__inner">
					<div class="bcx-pricing__head">
						<h3 class="bcx-pricing__name"><?php echo esc_html( (string) ( $plan['name'] ?? '' ) ); ?></h3>
						<?php if ( '' !== $badge ) : ?>
							<span class="bcx-badge<?php echo $featured ? '' : ' bcx-badge--secondary'; ?>"><?php echo esc_html( $badge ); ?></span>
						<?php endif; ?>
					</div>
					<?php if ( ! empty( $plan['description'] ) ) : ?>
						<p class="bcx-pricing__desc"><?php echo esc_html( (string) $plan['description'] ); ?></p>
					<?php endif; ?>
					<div class="bcx-pricing__price-row">
						<span class="bcx-pricing__price" data-price-monthly="<?php echo esc_attr( $m_price ); ?>" data-price-annual="<?php echo esc_attr( $a_price ); ?>"><?php echo esc_html( $m_price ); ?></span>
						<span class="bcx-pricing__period" data-price-monthly="<?php echo esc_attr( $m_period ); ?>" data-price-annual="<?php echo esc_attr( $a_period ); ?>"><?php echo esc_html( $m_period ); ?></span>
					</div>
					<?php if ( ! empty( $features ) ) : ?>
						<ul class="bcx-pricing__features">
							<?php foreach ( $features as $feat ) : ?>
								<li><span class="bcx-pricing__check" aria-hidden="true">&#10003;</span><span><?php echo esc_html( $feat ); ?></span></li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
					<div class="bcx-pricing__cta">
						<a class="bcx-btn<?php echo $featured ? '' : ' bcx-btn--outline'; ?> bcx-pricing__btn" href="<?php echo esc_url( $cta_url ); ?>"><?php echo esc_html( $cta_label ); ?></a>
					</div>
				</div>
			</article>
		<?php endforeach; ?>
	</div>

	<?php if ( $show_toggle ) : ?>
		</sc-pricing-toggle>
	<?php endif; ?>
</div>
