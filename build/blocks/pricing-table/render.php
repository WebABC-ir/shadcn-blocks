<?php
defined( 'ABSPATH' ) || exit;

$show_toggle = ! empty( $attributes['showBillingToggle'] );
if ( $show_toggle ) {
	shadcn_blocks_enqueue_block_assets( 'shadcn-blocks-pricing' );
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
	'class'        => 'bcx-pricing',
	'data-billing' => 'monthly',
) );
?>
<div <?php echo $wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php if ( $show_toggle ) : ?>
		<div class="bcx-pricing__toggle" role="group" aria-label="<?php esc_attr_e( 'Billing cycle', 'shadcn-blocks' ); ?>">
			<button type="button" class="bcx-pricing__toggle-btn is-active" data-bcx-billing-toggle="monthly" aria-pressed="true"><?php echo esc_html( $monthly_label ); ?></button>
			<button type="button" class="bcx-pricing__toggle-btn" data-bcx-billing-toggle="annual" aria-pressed="false">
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
			$features  = array_filter( array_map( 'trim', explode( "
", (string) ( $plan['features'] ?? '' ) ) ) );
			$cta_label = (string) ( $plan['ctaLabel'] ?? __( 'Get Started', 'shadcn-blocks' ) );
			$cta_url   = (string) ( $plan['ctaUrl'] ?? '#' );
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
						<span class="bcx-pricing__price" data-price-monthly="<?php echo esc_attr( (string) ( $plan['monthlyPrice'] ?? '' ) ); ?>" data-price-annual="<?php echo esc_attr( (string) ( $plan['annualPrice'] ?? '' ) ); ?>"><?php echo esc_html( (string) ( $plan['monthlyPrice'] ?? '' ) ); ?></span>
						<span class="bcx-pricing__period" data-period-monthly="<?php echo esc_attr( (string) ( $plan['monthlyPeriod'] ?? '/mo' ) ); ?>" data-period-annual="<?php echo esc_attr( (string) ( $plan['annualPeriod'] ?? '/yr' ) ); ?>"><?php echo esc_html( (string) ( $plan['monthlyPeriod'] ?? '/mo' ) ); ?></span>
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
</div>
