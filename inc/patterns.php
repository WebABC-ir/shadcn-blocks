<?php
/**
 * Block Patterns Library (6 Ready-to-Use Shadcn Basecoat Patterns).
 *
 * @package ShadcnBlocks
 */

defined( 'ABSPATH' ) || exit;

/**
 * Return definitions for all 6 Shadcn Blocks patterns.
 *
 * @return array<string, array<string, string>>
 */
function shadcn_blocks_get_patterns_catalog(): array {
	return array(
		'shadcn-blocks/hero-saas-launch'          => array(
			'title'       => __( 'Hero SaaS Launch (Basecoat)', 'shadcn-blocks' ),
			'description' => __( 'Centered launch hero with eyebrow badge, heading, CTA, and logo cloud.', 'shadcn-blocks' ),
			'content'     => '<!-- wp:shadcn-blocks/section {"surface":"background","padding":"lg"} --><section class="wp-block-shadcn-blocks-section bcx-section bcx-section--surface-background bcx-section--pad-lg"><div class="bcx-section__inner bcx-section__inner--wide"><!-- wp:shadcn-blocks/heading {"tag":"h1","size":"xl","align":"center","eyebrow":"v0.7 Release","text":"Build WordPress UI with zero React bloat","gradient":true} /--><!-- wp:shadcn-blocks/cta {"layout":"centered","surface":"muted"} /--><!-- wp:shadcn-blocks/logo-cloud {"mode":"grid"} /--></div></section><!-- /wp:shadcn-blocks/section -->',
		),
		'shadcn-blocks/features-bento-showcase'   => array(
			'title'       => __( 'Features Bento Showcase', 'shadcn-blocks' ),
			'description' => __( 'Section with heading and 3-column Basecoat features showcase.', 'shadcn-blocks' ),
			'content'     => '<!-- wp:shadcn-blocks/section {"surface":"muted","padding":"md"} --><section class="wp-block-shadcn-blocks-section bcx-section bcx-section--surface-muted bcx-section--pad-md"><div class="bcx-section__inner bcx-section__inner--wide"><!-- wp:shadcn-blocks/heading {"eyebrow":"Capabilities","text":"Engineered for 100/100 Lighthouse"} /--><!-- wp:shadcn-blocks/features {"columns":3} /--></div></section><!-- /wp:shadcn-blocks/section -->',
		),
		'shadcn-blocks/steps-onboarding'          => array(
			'title'       => __( '3-Step Onboarding Flow', 'shadcn-blocks' ),
			'description' => __( 'Numbered process steps paired with an alert callout.', 'shadcn-blocks' ),
			'content'     => '<!-- wp:shadcn-blocks/section {"surface":"background","padding":"md"} --><section class="wp-block-shadcn-blocks-section bcx-section bcx-section--surface-background bcx-section--pad-md"><div class="bcx-section__inner bcx-section__inner--wide"><!-- wp:shadcn-blocks/heading {"text":"Go live in three steps","align":"center"} /--><!-- wp:shadcn-blocks/steps {"layout":"horizontal"} /--></div></section><!-- /wp:shadcn-blocks/section -->',
		),
		'shadcn-blocks/social-proof-testimonials' => array(
			'title'       => __( 'Social Proof & Testimonials', 'shadcn-blocks' ),
			'description' => __( 'Avatar stack paired with 2-column verified customer testimonials.', 'shadcn-blocks' ),
			'content'     => '<!-- wp:shadcn-blocks/section {"surface":"card","padding":"md"} --><section class="wp-block-shadcn-blocks-section bcx-section bcx-section--surface-card bcx-section--pad-md"><div class="bcx-section__inner bcx-section__inner--wide"><!-- wp:shadcn-blocks/avatar-group /--><!-- wp:shadcn-blocks/testimonial {"columns":2} /--></div></section><!-- /wp:shadcn-blocks/section -->',
		),
		'shadcn-blocks/contact-split-form'        => array(
			'title'       => __( 'Split Contact & Map Section', 'shadcn-blocks' ),
			'description' => __( '2-column row combining the Shadcn Form Builder and Privacy-First Map.', 'shadcn-blocks' ),
			'content'     => '<!-- wp:shadcn-blocks/row {"ratio":"1fr-2fr"} --><div class="wp-block-shadcn-blocks-row bcx-row"><!-- wp:shadcn-blocks/map {"facade":true} /--><!-- wp:shadcn-blocks/form /--></div><!-- /wp:shadcn-blocks/row -->',
		),
		'shadcn-blocks/changelog-timeline'        => array(
			'title'       => __( 'Release Changelog Timeline', 'shadcn-blocks' ),
			'description' => __( 'Heading paired with a vertical milestone timeline.', 'shadcn-blocks' ),
			'content'     => '<!-- wp:shadcn-blocks/section {"maxWidth":"content","padding":"md"} --><section class="wp-block-shadcn-blocks-section bcx-section bcx-section--pad-md"><div class="bcx-section__inner bcx-section__inner--content"><!-- wp:shadcn-blocks/heading {"eyebrow":"Changelog","text":"Product Updates"} /--><!-- wp:shadcn-blocks/timeline /--></div></section><!-- /wp:shadcn-blocks/section -->',
		),
	);
}

/**
 * Register pattern category and all 6 patterns on init.
 */
function shadcn_blocks_register_patterns(): void {
	if ( function_exists( 'register_block_pattern_category' ) ) {
		register_block_pattern_category(
			'shadcn-blocks',
			array( 'label' => __( 'Shadcn Basecoat', 'shadcn-blocks' ) )
		);
	}

	if ( ! function_exists( 'register_block_pattern' ) ) {
		return;
	}

	foreach ( shadcn_blocks_get_patterns_catalog() as $slug => $meta ) {
		register_block_pattern(
			$slug,
			array(
				'title'       => $meta['title'],
				'description' => $meta['description'],
				'categories'  => array( 'shadcn-blocks' ),
				'content'     => $meta['content'],
			)
		);
	}
}
add_action( 'init', 'shadcn_blocks_register_patterns' );
