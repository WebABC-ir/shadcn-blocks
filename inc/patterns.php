<?php
/**
 * Block Patterns Library (12 Ready-to-Use Shadcn Basecoat Patterns).
 *
 * @package ShadcnBlocks
 */

defined( 'ABSPATH' ) || exit;

/**
 * Return definitions for all 12 Shadcn Blocks patterns.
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
		'shadcn-blocks/saas-pricing-faq'          => array(
			'title'       => __( 'SaaS Pricing & FAQ Section', 'shadcn-blocks' ),
			'description' => __( 'Heading, Monthly/Annual Pricing Table, and FAQ Accordion with JSON-LD schema.', 'shadcn-blocks' ),
			'content'     => '<!-- wp:shadcn-blocks/section {"surface":"background","padding":"lg"} --><section class="wp-block-shadcn-blocks-section bcx-section bcx-section--surface-background bcx-section--pad-lg"><div class="bcx-section__inner bcx-section__inner--wide"><!-- wp:shadcn-blocks/heading {"eyebrow":"Pricing","text":"Simple, transparent plans","align":"center"} /--><!-- wp:shadcn-blocks/pricing-table /--><!-- wp:shadcn-blocks/accordion {"faqSchema":true} /--></div></section><!-- /wp:shadcn-blocks/section -->',
		),
		'shadcn-blocks/docs-article-layout'       => array(
			'title'       => __( 'Documentation Page Layout', 'shadcn-blocks' ),
			'description' => __( 'Breadcrumbs, Reading Progress, Table of Contents, Callout, and Code Block.', 'shadcn-blocks' ),
			'content'     => '<!-- wp:shadcn-blocks/reading-progress /--><!-- wp:shadcn-blocks/section {"maxWidth":"content","padding":"md"} --><section class="wp-block-shadcn-blocks-section bcx-section bcx-section--pad-md"><div class="bcx-section__inner bcx-section__inner--content"><!-- wp:shadcn-blocks/breadcrumbs /--><!-- wp:shadcn-blocks/heading {"tag":"h1","text":"Getting Started"} /--><!-- wp:shadcn-blocks/table-of-contents /--><!-- wp:shadcn-blocks/callout {"variant":"tip","title":"Quick Tip","content":"All Shadcn blocks render on the server with zero frontend React."} /--><!-- wp:shadcn-blocks/code-block {"filename":"install.sh","language":"bash","code":"wp plugin activate shadcn-blocks"} /--></div></section><!-- /wp:shadcn-blocks/section -->',
		),
		'shadcn-blocks/feature-tabs-showcase'     => array(
			'title'       => __( 'Interactive Feature Tabs', 'shadcn-blocks' ),
			'description' => __( 'Centered heading paired with accessible URL-synced product tabs.', 'shadcn-blocks' ),
			'content'     => '<!-- wp:shadcn-blocks/section {"surface":"muted","padding":"md"} --><section class="wp-block-shadcn-blocks-section bcx-section bcx-section--surface-muted bcx-section--pad-md"><div class="bcx-section__inner bcx-section__inner--wide"><!-- wp:shadcn-blocks/heading {"eyebrow":"Architecture","text":"Explore every layer","align":"center"} /--><!-- wp:shadcn-blocks/tabs {"syncHash":true} /--></div></section><!-- /wp:shadcn-blocks/section -->',
		),
		'shadcn-blocks/comparison-cta'            => array(
			'title'       => __( 'Comparison Matrix & CTA', 'shadcn-blocks' ),
			'description' => __( 'Feature comparison matrix paired with a conversion call-to-action.', 'shadcn-blocks' ),
			'content'     => '<!-- wp:shadcn-blocks/section {"surface":"background","padding":"md"} --><section class="wp-block-shadcn-blocks-section bcx-section bcx-section--surface-background bcx-section--pad-md"><div class="bcx-section__inner bcx-section__inner--wide"><!-- wp:shadcn-blocks/heading {"eyebrow":"Compare","text":"Why teams switch","align":"center"} /--><!-- wp:shadcn-blocks/comparison-table /--><!-- wp:shadcn-blocks/cta {"layout":"centered"} /--></div></section><!-- /wp:shadcn-blocks/section -->',
		),
		'shadcn-blocks/slide-over-drawer-cta'     => array(
			'title'       => __( 'Slide-Over Contact Drawer', 'shadcn-blocks' ),
			'description' => __( 'Compact bar that opens a native slide-over Drawer with a Form Builder.', 'shadcn-blocks' ),
			'content'     => '<!-- wp:shadcn-blocks/section {"surface":"card","padding":"sm"} --><section class="wp-block-shadcn-blocks-section bcx-section bcx-section--surface-card bcx-section--pad-sm"><div class="bcx-section__inner bcx-section__inner--wide"><!-- wp:shadcn-blocks/drawer {"triggerLabel":"Request a Demo","triggerVariant":"primary","title":"Book a Walkthrough","side":"end"} --><!-- wp:shadcn-blocks/form /--><!-- /wp:shadcn-blocks/drawer --></div></section><!-- /wp:shadcn-blocks/section -->',
		),
		'shadcn-blocks/metrics-bento-strip'       => array(
			'title'       => __( 'Metrics & Bento Features', 'shadcn-blocks' ),
			'description' => __( '3-column counter metrics strip above a Bento features grid.', 'shadcn-blocks' ),
			'content'     => '<!-- wp:shadcn-blocks/section {"surface":"background","padding":"md"} --><section class="wp-block-shadcn-blocks-section bcx-section bcx-section--surface-background bcx-section--pad-md"><div class="bcx-section__inner bcx-section__inner--wide"><!-- wp:shadcn-blocks/row {"ratio":"1fr-1fr-1fr"} --><div class="wp-block-shadcn-blocks-row bcx-row"><!-- wp:shadcn-blocks/counter {"target":65,"suffix":"+","label":"Gutenberg Blocks"} /--><!-- wp:shadcn-blocks/counter {"target":100,"suffix":"/100","label":"Lighthouse Score"} /--><!-- wp:shadcn-blocks/counter {"target":0,"suffix":" KB","label":"Frontend React"} /--></div><!-- /wp:shadcn-blocks/row --><!-- wp:shadcn-blocks/features {"columns":3,"className":"is-style-bento"} /--></div></section><!-- /wp:shadcn-blocks/section -->',
		),
		'shadcn-blocks/wc-featured-shop'          => array(
			'title'       => __( 'WooCommerce Storefront Showcase', 'shadcn-blocks' ),
			'description' => __( 'Category showcase paired with a 3-column Shadcn WooCommerce Product Grid.', 'shadcn-blocks' ),
			'content'     => '<!-- wp:shadcn-blocks/section {"surface":"background","padding":"lg"} --><section class="wp-block-shadcn-blocks-section bcx-section bcx-section--surface-background bcx-section--pad-lg"><div class="bcx-section__inner bcx-section__inner--wide"><!-- wp:shadcn-blocks/heading {"eyebrow":"Shop","text":"Featured Products","align":"center"} /--><!-- wp:shadcn-blocks/wc-category-showcase {"columns":4,"limit":4} /--><!-- wp:shadcn-blocks/wc-product-grid {"columns":3,"perPage":6,"source":"featured"} /--></div></section><!-- /wp:shadcn-blocks/section -->',
		),
		'shadcn-blocks/wc-conversion-strip'       => array(
			'title'       => __( 'WooCommerce Free Shipping & Sale Strip', 'shadcn-blocks' ),
			'description' => __( 'Live free-shipping progress bar above an On-Sale WooCommerce product grid.', 'shadcn-blocks' ),
			'content'     => '<!-- wp:shadcn-blocks/section {"surface":"muted","padding":"md"} --><section class="wp-block-shadcn-blocks-section bcx-section bcx-section--surface-muted bcx-section--pad-md"><div class="bcx-section__inner bcx-section__inner--wide"><!-- wp:shadcn-blocks/wc-free-shipping-bar {"threshold":100} /--><!-- wp:shadcn-blocks/wc-product-grid {"columns":4,"perPage":4,"source":"on_sale"} /--></div></section><!-- /wp:shadcn-blocks/section -->',
		),
	);
}

/**
 * Register pattern category and all 12 patterns on init.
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
		if ( preg_match_all( '/<!--\s+wp:shadcn-blocks\/([a-z0-9\-]+)/', (string) $meta['content'], $matches ) ) {
			$all_enabled = true;
			$wc_ready = class_exists( 'WooCommerce' ) && shadcn_blocks_is_module_enabled( 'woocommerce' );
			foreach ( array_unique( $matches[1] ) as $req_block ) {
				if ( ( ! $wc_ready && 0 === strpos( $req_block, 'wc-' ) ) || ! shadcn_blocks_is_block_enabled( $req_block ) ) {
					$all_enabled = false;
					break;
				}
			}
			if ( ! $all_enabled ) {
				continue;
			}
		}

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
