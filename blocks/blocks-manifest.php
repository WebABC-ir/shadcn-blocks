<?php
// Auto-generated block metadata manifest.
return array(
	'accordion' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'shadcn-blocks/accordion',
		'version' => '0.9.0',
		'title' => 'Accordion & FAQ',
		'category' => 'shadcn-blocks',
		'icon' => 'list-view',
		'description' => 'Zero-JS accessible accordion using native HTML details/summary with optional exclusive mode and FAQPage JSON-LD schema.',
		'keywords' => array('accordion', 'faq', 'collapse', 'details', 'shadcn'),
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'align' => array('wide', 'full'),
			'spacing' => array(
				'margin' => true,
				'padding' => true,
			),
			'color' => array(
				'background' => true,
				'text' => true,
				'link' => true,
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true,
			),
		),
		'styles' => array(array(
				'name' => 'default',
				'label' => 'Divided',
				'isDefault' => true,
			), array(
				'name' => 'cards',
				'label' => 'Separated Cards',
			), array(
				'name' => 'bordered',
				'label' => 'Bordered Box',
			)),
		'attributes' => array(
			'exclusive' => array(
				'type' => 'boolean',
				'default' => true,
			),
			'firstOpen' => array(
				'type' => 'boolean',
				'default' => true,
			),
			'faqSchema' => array(
				'type' => 'boolean',
				'default' => false,
			),
			'items' => array(
				'type' => 'array',
				'default' => array(array(
						'question' => 'Does this load React on the frontend?',
						'answer' => 'No. Every block renders on the server with clean HTML and zero frontend React runtime.',
					), array(
						'question' => 'Does it support RTL languages?',
						'answer' => 'Yes. All layout, spacing, borders, and icons use CSS logical properties for native RTL support.',
					)),
			),
		),
		'editorScript' => 'shadcn-blocks-editor-bundle',
		'render' => 'file:./render.php',
		'style' => 'file:./style.css',
	),
	'advanced-image' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'shadcn-blocks/advanced-image',
		'version' => '0.5.0',
		'title' => 'Advanced Image & Mask',
		'category' => 'shadcn-blocks',
		'icon' => 'format-image',
		'description' => 'Image block with 10 CSS/SVG blob masks, overlays, hover filters, captions, and optional lightbox.',
		'supports' => array(
			'html' => false,
			'align' => array('left', 'center', 'right', 'wide', 'full'),
			'anchor' => true,
			'spacing' => array(
				'margin' => true,
				'padding' => true,
			),
			'color' => array(
				'background' => true,
				'text' => true,
				'link' => true,
			),
		),
		'attributes' => array(
			'url' => array(
				'type' => 'string',
				'default' => '',
			),
			'alt' => array(
				'type' => 'string',
				'default' => '',
			),
			'caption' => array(
				'type' => 'string',
				'default' => '',
			),
			'aspectRatio' => array(
				'type' => 'string',
				'default' => '16/9',
			),
			'mask' => array(
				'type' => 'string',
				'default' => 'none',
			),
			'hoverFilter' => array(
				'type' => 'string',
				'default' => 'zoom',
			),
			'overlayColor' => array(
				'type' => 'string',
				'default' => '',
			),
			'overlayOpacity' => array(
				'type' => 'number',
				'default' => 0,
			),
			'enableLightbox' => array(
				'type' => 'boolean',
				'default' => false,
			),
			'isLcp' => array(
				'type' => 'boolean',
				'default' => false,
			),
		),
		'editorScript' => 'shadcn-blocks-editor-bundle',
		'render' => 'file:./render.php',
		'style' => 'file:./style.css',
	),
	'alert-dialog' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'shadcn-blocks/alert-dialog',
		'version' => '0.5.0',
		'title' => 'Alert Dialog',
		'category' => 'shadcn-blocks',
		'icon' => 'warning',
		'description' => 'Shadcn confirmation/destructive modal dialog requiring explicit user acknowledgement.',
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'spacing' => array(
				'margin' => true,
				'padding' => true,
			),
			'color' => array(
				'background' => true,
				'text' => true,
				'link' => true,
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true,
			),
		),
		'attributes' => array(
			'triggerLabel' => array(
				'type' => 'string',
				'default' => 'Delete Account',
			),
			'triggerVariant' => array(
				'type' => 'string',
				'default' => 'outline',
			),
			'title' => array(
				'type' => 'string',
				'default' => 'Are you absolutely sure?',
			),
			'description' => array(
				'type' => 'string',
				'default' => 'This action cannot be undone. This will permanently delete your data from our servers.',
			),
			'cancelLabel' => array(
				'type' => 'string',
				'default' => 'Cancel',
			),
			'confirmLabel' => array(
				'type' => 'string',
				'default' => 'Continue',
			),
			'confirmUrl' => array(
				'type' => 'string',
				'default' => '#',
			),
			'destructive' => array(
				'type' => 'boolean',
				'default' => true,
			),
		),
		'editorScript' => 'shadcn-blocks-editor-bundle',
		'render' => 'file:./render.php',
	),
	'announcement-bar' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'shadcn-blocks/announcement-bar',
		'version' => '0.9.2',
		'title' => 'Announcement / Promo Bar',
		'category' => 'shadcn-blocks',
		'icon' => 'megaphone',
		'description' => 'Full-width dismissible promo banner with badge, CTA link, and localStorage-persisted dismissal.',
		'keywords' => array('announcement', 'banner', 'promo', 'notice', 'bar'),
		'supports' => array(
			'html' => false,
			'align' => array('wide', 'full'),
		),
		'attributes' => array(
			'uid' => array(
				'type' => 'string',
				'default' => 'promo-1',
			),
			'badge' => array(
				'type' => 'string',
				'default' => 'New',
			),
			'message' => array(
				'type' => 'string',
				'default' => 'Free shipping on orders over $50 this week.',
			),
			'ctaLabel' => array(
				'type' => 'string',
				'default' => 'Shop now',
			),
			'ctaUrl' => array(
				'type' => 'string',
				'default' => '/shop/',
			),
			'variant' => array(
				'type' => 'string',
				'default' => 'primary',
			),
			'dismissible' => array(
				'type' => 'boolean',
				'default' => true,
			),
		),
		'textdomain' => 'shadcn-blocks',
		'editorScript' => 'shadcn-blocks-editor-bundle',
		'style' => 'file:./style.css',
		'render' => 'file:./render.php',
	),
	'audio-player' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'shadcn-blocks/audio-player',
		'version' => '0.9.2',
		'title' => 'Audio & Podcast Card',
		'category' => 'shadcn-blocks',
		'icon' => 'format-audio',
		'description' => 'Zero-JS native HTML5 audio and podcast episode card with responsive cover art, metadata, and download link.',
		'keywords' => array('audio', 'podcast', 'player', 'mp3', 'episode', 'sound'),
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'align' => array('wide'),
			'spacing' => array(
				'margin' => true,
				'padding' => true,
			),
		),
		'attributes' => array(
			'audioUrl' => array(
				'type' => 'string',
				'default' => '',
			),
			'title' => array(
				'type' => 'string',
				'default' => 'Episode 01 — Building Zero-JS WordPress Sites',
			),
			'subtitle' => array(
				'type' => 'string',
				'default' => 'Shadcn Engineering Podcast',
			),
			'badge' => array(
				'type' => 'string',
				'default' => 'EP 01',
			),
			'duration' => array(
				'type' => 'string',
				'default' => '24:10',
			),
			'coverId' => array(
				'type' => 'number',
				'default' => 0,
			),
			'coverUrl' => array(
				'type' => 'string',
				'default' => '',
			),
			'showDownload' => array(
				'type' => 'boolean',
				'default' => true,
			),
		),
		'editorScript' => 'shadcn-blocks-editor-bundle',
		'style' => 'file:./style.css',
		'render' => 'file:./render.php',
	),
	'avatar-group' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'shadcn-blocks/avatar-group',
		'version' => '0.3.0',
		'title' => 'Avatar Group',
		'category' => 'shadcn-blocks',
		'icon' => 'groups',
		'description' => 'Zero-JS overlapping avatar stack with initials fallback, sizes, and overflow badge.',
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'spacing' => array(
				'margin' => true,
				'padding' => true,
			),
			'color' => array(
				'background' => true,
				'text' => true,
				'link' => true,
			),
		),
		'attributes' => array(
			'avatars' => array(
				'type' => 'array',
				'default' => array(array(
						'name' => 'Alice Chen',
						'url' => '',
					), array(
						'name' => 'Liam Patel',
						'url' => '',
					), array(
						'name' => 'Noah Kim',
						'url' => '',
					), array(
						'name' => 'Emma Ross',
						'url' => '',
					)),
			),
			'size' => array(
				'type' => 'string',
				'default' => 'md',
			),
			'overflowCount' => array(
				'type' => 'string',
				'default' => '+12',
			),
			'caption' => array(
				'type' => 'string',
				'default' => 'Trusted by 2,400+ WordPress teams',
			),
		),
		'editorScript' => 'shadcn-blocks-editor-bundle',
		'render' => 'file:./render.php',
		'style' => 'file:./style.css',
	),
	'back-to-top' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'shadcn-blocks/back-to-top',
		'version' => '0.9.2',
		'title' => 'Back to Top Button',
		'category' => 'shadcn-blocks',
		'icon' => 'arrow-up-alt2',
		'description' => 'Floating logical-positioned scroll-to-top button with rAF-throttled scroll threshold and reduced-motion support.',
		'keywords' => array('back to top', 'scroll', 'up', 'button', 'navigation'),
		'supports' => array(
			'html' => false,
		),
		'attributes' => array(
			'threshold' => array(
				'type' => 'number',
				'default' => 320,
			),
			'label' => array(
				'type' => 'string',
				'default' => 'Back to top',
			),
			'position' => array(
				'type' => 'string',
				'default' => 'end',
			),
		),
		'textdomain' => 'shadcn-blocks',
		'editorScript' => 'shadcn-blocks-editor-bundle',
		'style' => 'file:./style.css',
		'render' => 'file:./render.php',
	),
	'bar-chart' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'shadcn-blocks/bar-chart',
		'version' => '0.9.2',
		'title' => 'Accessible Bar Chart',
		'category' => 'shadcn-blocks',
		'icon' => 'chart-bar',
		'description' => 'Zero-JS pure-CSS accessible vertical bar chart with value labels, unit suffix, and semantic color tokens.',
		'keywords' => array('chart', 'bar chart', 'graph', 'data', 'analytics', 'metrics'),
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'align' => array('wide'),
			'spacing' => array(
				'margin' => true,
				'padding' => true,
			),
		),
		'attributes' => array(
			'title' => array(
				'type' => 'string',
				'default' => 'Core Web Vitals — Page Weight (KB)',
			),
			'caption' => array(
				'type' => 'string',
				'default' => 'Lower is faster. Measured on cold mobile cache.',
			),
			'unit' => array(
				'type' => 'string',
				'default' => 'KB',
			),
			'height' => array(
				'type' => 'number',
				'default' => 200,
			),
			'bars' => array(
				'type' => 'array',
				'default' => array(array(
						'label' => 'Shadcn',
						'value' => 16,
						'highlight' => true,
					), array(
						'label' => 'Suite A',
						'value' => 94,
						'highlight' => false,
					), array(
						'label' => 'Suite B',
						'value' => 148,
						'highlight' => false,
					), array(
						'label' => 'Suite C',
						'value' => 210,
						'highlight' => false,
					)),
			),
		),
		'editorScript' => 'shadcn-blocks-editor-bundle',
		'style' => 'file:./style.css',
		'render' => 'file:./render.php',
	),
	'before-after' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'shadcn-blocks/before-after',
		'version' => '0.8.0',
		'title' => 'Before / After Slider',
		'category' => 'shadcn-blocks',
		'icon' => 'image-flip-horizontal',
		'description' => 'Accessible draggable image comparison slider built on a native range input.',
		'supports' => array(
			'html' => false,
			'align' => array('wide', 'full'),
			'anchor' => true,
			'spacing' => array(
				'margin' => true,
				'padding' => true,
			),
		),
		'attributes' => array(
			'beforeUrl' => array(
				'type' => 'string',
				'default' => '',
			),
			'beforeAlt' => array(
				'type' => 'string',
				'default' => 'Before',
			),
			'afterUrl' => array(
				'type' => 'string',
				'default' => '',
			),
			'afterAlt' => array(
				'type' => 'string',
				'default' => 'After',
			),
			'initial' => array(
				'type' => 'number',
				'default' => 50,
			),
		),
		'editorScript' => 'shadcn-blocks-editor-bundle',
		'render' => 'file:./render.php',
		'style' => 'file:./style.css',
	),
	'bento-grid' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'shadcn-blocks/bento-grid',
		'version' => '0.9.2',
		'title' => 'Bento Grid',
		'category' => 'shadcn-blocks',
		'icon' => 'grid-view',
		'description' => 'Zero-JS asymmetric 2D CSS Grid bento showcase with configurable cell spans (1x1, 2x1, 1x2, 2x2).',
		'keywords' => array('bento', 'grid', 'showcase', 'mosaic', 'features'),
		'supports' => array(
			'html' => false,
			'align' => array('wide', 'full'),
			'spacing' => array(
				'margin' => true,
				'padding' => true,
			),
		),
		'attributes' => array(
			'columns' => array(
				'type' => 'number',
				'default' => 3,
			),
			'gap' => array(
				'type' => 'string',
				'default' => '1rem',
			),
			'items' => array(
				'type' => 'array',
				'default' => array(array(
						'title' => 'Zero Frontend React',
						'description' => 'Pure semantic HTML and deferred vanilla JS under 5 KB.',
						'badge' => 'Performance',
						'span' => '2x1',
						'url' => '',
					), array(
						'title' => 'Native LTR & RTL',
						'description' => '100% CSS logical properties out of the box.',
						'badge' => 'i18n',
						'span' => '1x1',
						'url' => '',
					), array(
						'title' => 'Modular Assets',
						'description' => 'Disabled blocks ship 0 KB of PHP, CSS, and JS.',
						'badge' => 'Architecture',
						'span' => '1x1',
						'url' => '',
					), array(
						'title' => '8 Shadcn Styles',
						'description' => 'Switch Vega, Nova, Maia, Lyra, Mira, Luma, Sera, and Rhea globally or per block.',
						'badge' => 'Design',
						'span' => '2x1',
						'url' => '',
					)),
			),
		),
		'textdomain' => 'shadcn-blocks',
		'editorScript' => 'shadcn-blocks-editor-bundle',
		'style' => 'file:./style.css',
		'render' => 'file:./render.php',
	),
	'blockquote' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'shadcn-blocks/blockquote',
		'version' => '0.2.0',
		'title' => 'Editorial Blockquote',
		'category' => 'shadcn-blocks',
		'icon' => 'format-quote',
		'description' => 'Zero-JS Shadcn editorial pull-quote with border-start, card, or centered variants.',
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'spacing' => array(
				'margin' => true,
				'padding' => true,
			),
			'color' => array(
				'background' => true,
				'text' => true,
				'link' => true,
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true,
			),
		),
		'attributes' => array(
			'quote' => array(
				'type' => 'string',
				'default' => 'Shadcn keeps our frontend at zero kilobytes of JavaScript while maintaining full shadcn/ui polish.',
			),
			'author' => array(
				'type' => 'string',
				'default' => 'Sara Jenkins',
			),
			'role' => array(
				'type' => 'string',
				'default' => 'Principal Engineer',
			),
			'variant' => array(
				'type' => 'string',
				'default' => 'border',
			),
			'avatarUrl' => array(
				'type' => 'string',
				'default' => '',
			),
			'enableShareX' => array(
				'type' => 'boolean',
				'default' => false,
			),
		),
		'editorScript' => 'shadcn-blocks-editor-bundle',
		'render' => 'file:./render.php',
		'style' => 'file:./style.css',
	),
	'breadcrumbs' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'shadcn-blocks/breadcrumbs',
		'version' => '0.9.0',
		'title' => 'Breadcrumbs',
		'category' => 'shadcn-blocks',
		'icon' => 'ellipsis',
		'description' => 'Dynamic WordPress hierarchy breadcrumb trail with BreadcrumbList JSON-LD schema and RTL-safe separators.',
		'keywords' => array('breadcrumbs', 'navigation', 'seo', 'schema', 'shadcn'),
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'spacing' => array(
				'margin' => true,
				'padding' => true,
			),
			'color' => array(
				'background' => true,
				'text' => true,
				'link' => true,
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true,
			),
		),
		'attributes' => array(
			'homeLabel' => array(
				'type' => 'string',
				'default' => 'Home',
			),
			'separator' => array(
				'type' => 'string',
				'default' => 'chevron',
			),
			'showCurrent' => array(
				'type' => 'boolean',
				'default' => true,
			),
			'outputSchema' => array(
				'type' => 'boolean',
				'default' => false,
			),
			'collapseAfter' => array(
				'type' => 'number',
				'default' => 4,
			),
		),
		'editorScript' => 'shadcn-blocks-editor-bundle',
		'render' => 'file:./render.php',
		'style' => 'file:./style.css',
	),
	'business-hours' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'shadcn-blocks/business-hours',
		'version' => '0.9.2',
		'title' => 'Business Hours',
		'category' => 'shadcn-blocks',
		'icon' => 'clock',
		'description' => 'Zero-JS weekly opening hours table with current-day highlight, live Open/Closed status, and Local SEO JSON-LD.',
		'keywords' => array('hours', 'opening', 'schedule', 'store', 'local seo'),
		'supports' => array(
			'html' => false,
			'spacing' => array(
				'margin' => true,
				'padding' => true,
			),
		),
		'attributes' => array(
			'heading' => array(
				'type' => 'string',
				'default' => 'Business Hours',
			),
			'showStatus' => array(
				'type' => 'boolean',
				'default' => true,
			),
			'enableSchema' => array(
				'type' => 'boolean',
				'default' => false,
			),
			'days' => array(
				'type' => 'array',
				'default' => array(array(
						'day' => 'Monday',
						'open' => '09:00',
						'close' => '18:00',
						'closed' => false,
					), array(
						'day' => 'Tuesday',
						'open' => '09:00',
						'close' => '18:00',
						'closed' => false,
					), array(
						'day' => 'Wednesday',
						'open' => '09:00',
						'close' => '18:00',
						'closed' => false,
					), array(
						'day' => 'Thursday',
						'open' => '09:00',
						'close' => '18:00',
						'closed' => false,
					), array(
						'day' => 'Friday',
						'open' => '09:00',
						'close' => '17:00',
						'closed' => false,
					), array(
						'day' => 'Saturday',
						'open' => '10:00',
						'close' => '14:00',
						'closed' => false,
					), array(
						'day' => 'Sunday',
						'open' => '',
						'close' => '',
						'closed' => true,
					)),
			),
		),
		'textdomain' => 'shadcn-blocks',
		'editorScript' => 'shadcn-blocks-editor-bundle',
		'style' => 'file:./style.css',
		'render' => 'file:./render.php',
	),
	'button-group' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'shadcn-blocks/button-group',
		'version' => '0.9.2',
		'title' => 'Button Group & Dual CTA',
		'category' => 'shadcn-blocks',
		'icon' => 'button',
		'description' => 'Zero-JS multi-button group or dual-CTA bar with shadcn variants, Lucide icons, and optional OR divider.',
		'keywords' => array('button', 'dual button', 'cta', 'actions', 'links'),
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'align' => array('wide', 'full'),
			'spacing' => array(
				'margin' => true,
				'padding' => true,
			),
		),
		'attributes' => array(
			'buttons' => array(
				'type' => 'array',
				'default' => array(array(
						'label' => 'Get Started',
						'url' => '#',
						'variant' => 'default',
						'icon' => 'arrow-right',
						'newTab' => false,
					), array(
						'label' => 'Live Demo',
						'url' => '#',
						'variant' => 'outline',
						'icon' => 'play',
						'newTab' => false,
					)),
			),
			'align' => array(
				'type' => 'string',
				'default' => 'start',
			),
			'size' => array(
				'type' => 'string',
				'default' => 'md',
			),
			'showDivider' => array(
				'type' => 'boolean',
				'default' => false,
			),
			'dividerText' => array(
				'type' => 'string',
				'default' => 'OR',
			),
		),
		'editorScript' => 'shadcn-blocks-editor-bundle',
		'style' => 'file:./style.css',
		'render' => 'file:./render.php',
	),
	'calendar' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'shadcn-blocks/calendar',
		'version' => '0.9.3',
		'title' => 'Calendar Grid',
		'category' => 'shadcn-blocks',
		'icon' => 'calendar-alt',
		'description' => 'Server-rendered shadcn Calendar month grid with prev/next month navigation, selectable dates, and event markers.',
		'keywords' => array('calendar', 'month', 'events', 'schedule', 'availability', 'shadcn'),
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'spacing' => array(
				'margin' => true,
				'padding' => true,
			),
			'color' => array(
				'background' => true,
				'text' => true,
			),
		),
		'attributes' => array(
			'initialMonth' => array(
				'type' => 'string',
				'default' => '',
			),
			'weekStartsOn' => array(
				'type' => 'number',
				'default' => 0,
			),
			'interactive' => array(
				'type' => 'boolean',
				'default' => true,
			),
			'events' => array(
				'type' => 'array',
				'default' => array(array(
						'date' => '2026-12-28',
						'title' => 'Release Webinar',
						'url' => '#',
					), array(
						'date' => '2027-01-15',
						'title' => 'WordPress Meetup',
						'url' => '#',
					)),
			),
		),
		'editorScript' => 'shadcn-blocks-editor-bundle',
		'style' => 'file:./style.css',
		'render' => 'file:./render.php',
	),
	'callout' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'shadcn-blocks/callout',
		'version' => '0.8.0',
		'title' => 'Callout',
		'category' => 'shadcn-blocks',
		'icon' => 'info-outline',
		'description' => 'Inline editorial callout box for tips, notes, warnings, and destructive notices.',
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'spacing' => array(
				'margin' => true,
				'padding' => true,
			),
			'color' => array(
				'background' => true,
				'text' => true,
				'link' => true,
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true,
			),
		),
		'attributes' => array(
			'variant' => array(
				'type' => 'string',
				'default' => 'info',
			),
			'title' => array(
				'type' => 'string',
				'default' => 'Note',
			),
			'content' => array(
				'type' => 'string',
				'default' => 'Add helpful context or a warning message here.',
			),
		),
		'editorScript' => 'shadcn-blocks-editor-bundle',
		'render' => 'file:./render.php',
		'styles' => array(array(
				'name' => 'default',
				'label' => 'Accent Border',
				'isDefault' => true,
			), array(
				'name' => 'soft',
				'label' => 'Soft Tint',
			), array(
				'name' => 'minimal',
				'label' => 'Minimal Outline',
			), array(
				'name' => 'solid',
				'label' => 'Solid',
			)),
		'style' => 'file:./style.css',
	),
	'changelog' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'shadcn-blocks/changelog',
		'version' => '0.9.2',
		'title' => 'Changelog & Release Notes',
		'category' => 'shadcn-blocks',
		'icon' => 'list-view',
		'description' => 'Zero-JS versioned software changelog with semantic Added, Fixed, Changed, Security, and Breaking badges.',
		'keywords' => array('changelog', 'release notes', 'version', 'updates', 'roadmap'),
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'align' => array('wide'),
			'spacing' => array(
				'margin' => true,
				'padding' => true,
			),
		),
		'attributes' => array(
			'releases' => array(
				'type' => 'array',
				'default' => array(array(
						'version' => 'v1.2.0',
						'date' => '2026-12-20',
						'summary' => 'Modular zero-payload architecture and performance upgrades.',
						'changes' => array(array(
								'type' => 'added',
								'text' => 'Added 19 modular Zero-JS and lightweight blocks.',
							), array(
								'type' => 'fixed',
								'text' => 'Fixed RTL logical positioning across drawers and popovers.',
							)),
					)),
			),
		),
		'editorScript' => 'shadcn-blocks-editor-bundle',
		'style' => 'file:./style.css',
		'render' => 'file:./render.php',
	),
	'chart' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'shadcn-blocks/chart',
		'version' => '1.0.0',
		'title' => 'Chart',
		'category' => 'shadcn-blocks',
		'icon' => 'chart-bar',
		'description' => 'Server-rendered SVG bar, line, area, and donut charts styled with shadcn chart tokens and optional interactive tooltips.',
		'keywords' => array('chart', 'graph', 'bar', 'line', 'area', 'donut', 'analytics', 'data'),
		'textdomain' => 'shadcn-blocks',
		'attributes' => array(
			'chartType' => array(
				'type' => 'string',
				'default' => 'bar',
				'enum' => array('bar', 'line', 'area', 'donut'),
			),
			'title' => array(
				'type' => 'string',
				'default' => 'Monthly Visitors',
			),
			'description' => array(
				'type' => 'string',
				'default' => 'January – June',
			),
			'unit' => array(
				'type' => 'string',
				'default' => '',
			),
			'unitPosition' => array(
				'type' => 'string',
				'default' => 'suffix',
				'enum' => array('prefix', 'suffix'),
			),
			'showLegend' => array(
				'type' => 'boolean',
				'default' => true,
			),
			'showGrid' => array(
				'type' => 'boolean',
				'default' => true,
			),
			'showValues' => array(
				'type' => 'boolean',
				'default' => false,
			),
			'height' => array(
				'type' => 'number',
				'default' => 260,
			),
			'data' => array(
				'type' => 'array',
				'default' => array(array(
						'label' => 'Jan',
						'value' => 186,
						'value2' => 80,
					), array(
						'label' => 'Feb',
						'value' => 305,
						'value2' => 200,
					), array(
						'label' => 'Mar',
						'value' => 237,
						'value2' => 120,
					), array(
						'label' => 'Apr',
						'value' => 173,
						'value2' => 190,
					), array(
						'label' => 'May',
						'value' => 209,
						'value2' => 130,
					), array(
						'label' => 'Jun',
						'value' => 214,
						'value2' => 140,
					)),
			),
			'series1Label' => array(
				'type' => 'string',
				'default' => 'Desktop',
			),
			'series2Label' => array(
				'type' => 'string',
				'default' => '',
			),
		),
		'supports' => array(
			'html' => false,
			'align' => array('wide', 'full'),
			'spacing' => array(
				'margin' => true,
				'padding' => true,
			),
		),
		'editorScript' => 'shadcn-blocks-editor-bundle',
		'style' => 'file:./style.css',
		'render' => 'file:./render.php',
	),
	'click-to-tweet' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'shadcn-blocks/click-to-tweet',
		'version' => '0.9.2',
		'title' => 'Click to Tweet / Share Quote',
		'category' => 'shadcn-blocks',
		'icon' => 'twitter',
		'description' => 'Zero-JS shareable pull-quote card with 1-click X/Twitter intent URL and optional @via attribution.',
		'keywords' => array('tweet', 'click to tweet', 'share quote', 'x', 'social quote'),
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'align' => array('wide'),
			'spacing' => array(
				'margin' => true,
				'padding' => true,
			),
		),
		'attributes' => array(
			'quote' => array(
				'type' => 'string',
				'default' => 'Zero frontend React and modular per-block CSS/JS makes WordPress feel instant.',
			),
			'via' => array(
				'type' => 'string',
				'default' => '',
			),
			'buttonLabel' => array(
				'type' => 'string',
				'default' => 'Post on X',
			),
		),
		'editorScript' => 'shadcn-blocks-editor-bundle',
		'style' => 'file:./style.css',
		'render' => 'file:./render.php',
	),
	'code-block' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'shadcn-blocks/code-block',
		'version' => '0.6.0',
		'title' => 'Code Block & Gist',
		'category' => 'shadcn-blocks',
		'icon' => 'editor-code',
		'description' => 'Shadcn syntax-framed code block with language badge, 1-click Copy, or GitHub Gist embed.',
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'spacing' => array(
				'margin' => true,
				'padding' => true,
			),
			'color' => array(
				'background' => true,
				'text' => true,
				'link' => true,
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true,
			),
		),
		'attributes' => array(
			'filename' => array(
				'type' => 'string',
				'default' => 'theme-tokens.css',
			),
			'language' => array(
				'type' => 'string',
				'default' => 'css',
			),
			'code' => array(
				'type' => 'string',
				'default' => ':root {
  --primary: #18181b;
  --radius: 0.5rem;
}',
			),
			'gistUrl' => array(
				'type' => 'string',
				'default' => '',
			),
			'showCopy' => array(
				'type' => 'boolean',
				'default' => true,
			),
			'showLineNumbers' => array(
				'type' => 'boolean',
				'default' => false,
			),
			'highlightLines' => array(
				'type' => 'string',
				'default' => '',
			),
			'maxHeight' => array(
				'type' => 'number',
				'default' => 0,
			),
			'tabs' => array(
				'type' => 'array',
				'default' => array(),
			),
		),
		'editorScript' => 'shadcn-blocks-editor-bundle',
		'render' => 'file:./render.php',
		'style' => 'file:./style.css',
	),
	'collapsible' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'shadcn-blocks/collapsible',
		'version' => '0.1.0',
		'title' => 'Collapsible',
		'category' => 'shadcn-blocks',
		'icon' => 'arrow-down-alt2',
		'description' => 'Zero-JS expandable/collapsible disclosure panel built on native HTML details/summary with InnerBlocks support.',
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'spacing' => array(
				'margin' => true,
				'padding' => true,
			),
			'color' => array(
				'background' => true,
				'text' => true,
			),
		),
		'attributes' => array(
			'title' => array(
				'type' => 'string',
				'default' => 'Show additional options',
			),
			'badge' => array(
				'type' => 'string',
				'default' => '',
			),
			'defaultOpen' => array(
				'type' => 'boolean',
				'default' => false,
			),
			'variant' => array(
				'type' => 'string',
				'default' => 'card',
			),
		),
		'editorScript' => 'shadcn-blocks-editor-bundle',
		'render' => 'file:./render.php',
		'style' => 'file:./style.css',
	),
	'combobox' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'shadcn-blocks/combobox',
		'version' => '1.0.0',
		'title' => 'Combobox',
		'category' => 'shadcn-blocks',
		'icon' => 'search',
		'description' => 'Searchable ARIA combobox and listbox for jump-to links, WordPress taxonomy terms, or custom filterable options.',
		'keywords' => array('combobox', 'autocomplete', 'select', 'search', 'picker', 'taxonomy'),
		'textdomain' => 'shadcn-blocks',
		'attributes' => array(
			'label' => array(
				'type' => 'string',
				'default' => 'Select an option',
			),
			'placeholder' => array(
				'type' => 'string',
				'default' => 'Choose...',
			),
			'searchPlaceholder' => array(
				'type' => 'string',
				'default' => 'Search options...',
			),
			'emptyText' => array(
				'type' => 'string',
				'default' => 'No results found.',
			),
			'source' => array(
				'type' => 'string',
				'default' => 'custom',
				'enum' => array('custom', 'category', 'post_tag'),
			),
			'navigateOnSelect' => array(
				'type' => 'boolean',
				'default' => true,
			),
			'fieldName' => array(
				'type' => 'string',
				'default' => '',
			),
			'items' => array(
				'type' => 'array',
				'default' => array(array(
						'label' => 'Documentation',
						'value' => 'docs',
						'url' => '#docs',
					), array(
						'label' => 'Components',
						'value' => 'components',
						'url' => '#components',
					), array(
						'label' => 'Themes',
						'value' => 'themes',
						'url' => '#themes',
					), array(
						'label' => 'Examples',
						'value' => 'examples',
						'url' => '#examples',
					)),
			),
		),
		'supports' => array(
			'html' => false,
			'spacing' => array(
				'margin' => true,
			),
		),
		'editorScript' => 'shadcn-blocks-editor-bundle',
		'style' => 'file:./style.css',
		'render' => 'file:./render.php',
	),
	'comparison-table' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'shadcn-blocks/comparison-table',
		'version' => '0.8.0',
		'title' => 'Comparison Table',
		'category' => 'shadcn-blocks',
		'icon' => 'editor-table',
		'description' => 'Responsive feature comparison matrix with check/cross indicators.',
		'supports' => array(
			'html' => false,
			'align' => array('wide', 'full'),
			'anchor' => true,
			'spacing' => array(
				'margin' => true,
				'padding' => true,
			),
			'color' => array(
				'background' => true,
				'text' => true,
				'link' => true,
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true,
			),
		),
		'attributes' => array(
			'columns' => array(
				'type' => 'array',
				'default' => array('Feature', 'Starter', 'Pro'),
			),
			'rows' => array(
				'type' => 'array',
				'default' => array(array('Custom domains', 'yes', 'yes'), array('Team roles', 'no', 'yes'), array('Priority support', 'no', 'yes')),
			),
		),
		'editorScript' => 'shadcn-blocks-editor-bundle',
		'render' => 'file:./render.php',
		'styles' => array(array(
				'name' => 'default',
				'label' => 'Standard',
				'isDefault' => true,
			), array(
				'name' => 'compact',
				'label' => 'Compact',
			), array(
				'name' => 'highlighted',
				'label' => 'Highlighted Plan',
			)),
		'style' => 'file:./style.css',
	),
	'content-toggle' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'shadcn-blocks/content-toggle',
		'version' => '0.9.2',
		'title' => 'Content Toggle Switch',
		'category' => 'shadcn-blocks',
		'icon' => 'controls-repeat',
		'description' => 'Accessible two-state ARIA switch toggling between two content panels (e.g. Monthly/Annual, Personal/Team).',
		'keywords' => array('toggle', 'switch', 'content toggle', 'compare', 'monthly yearly'),
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'align' => array('wide'),
			'spacing' => array(
				'margin' => true,
				'padding' => true,
			),
		),
		'attributes' => array(
			'labelA' => array(
				'type' => 'string',
				'default' => 'Monthly',
			),
			'labelB' => array(
				'type' => 'string',
				'default' => 'Annual',
			),
			'badgeB' => array(
				'type' => 'string',
				'default' => 'Save 20%',
			),
			'headingA' => array(
				'type' => 'string',
				'default' => 'Flexible Monthly Access',
			),
			'contentA' => array(
				'type' => 'string',
				'default' => 'Pay month-to-month with zero long-term commitment and cancel anytime.',
			),
			'headingB' => array(
				'type' => 'string',
				'default' => 'Annual Plan — 2 Months Free',
			),
			'contentB' => array(
				'type' => 'string',
				'default' => 'Lock in annual pricing, priority support, and 20% savings across your team.',
			),
			'defaultB' => array(
				'type' => 'boolean',
				'default' => false,
			),
		),
		'editorScript' => 'shadcn-blocks-editor-bundle',
		'style' => 'file:./style.css',
		'render' => 'file:./render.php',
	),
	'countdown' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'shadcn-blocks/countdown',
		'version' => '0.3.0',
		'title' => 'Countdown Timer',
		'category' => 'shadcn-blocks',
		'icon' => 'clock',
		'description' => 'Fixed target date or Evergreen per-visitor countdown timer with expiry actions.',
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'spacing' => array(
				'margin' => true,
				'padding' => true,
			),
			'color' => array(
				'background' => true,
				'text' => true,
				'link' => true,
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true,
			),
		),
		'attributes' => array(
			'mode' => array(
				'type' => 'string',
				'default' => 'evergreen',
			),
			'targetDate' => array(
				'type' => 'string',
				'default' => '2027-01-01T00:00:00Z',
			),
			'evergreenHours' => array(
				'type' => 'number',
				'default' => 48,
			),
			'expiryAction' => array(
				'type' => 'string',
				'default' => 'message',
			),
			'expiryMessage' => array(
				'type' => 'string',
				'default' => 'This offer has ended.',
			),
			'redirectUrl' => array(
				'type' => 'string',
				'default' => '',
			),
		),
		'editorScript' => 'shadcn-blocks-editor-bundle',
		'render' => 'file:./render.php',
		'style' => 'file:./style.css',
	),
	'counter' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'shadcn-blocks/counter',
		'version' => '0.3.0',
		'title' => 'Stat Counter & Ring',
		'category' => 'shadcn-blocks',
		'icon' => 'chart-line',
		'description' => 'Animated IntersectionObserver stat counter with optional linear bar or circular SVG progress ring.',
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'spacing' => array(
				'margin' => true,
				'padding' => true,
			),
			'color' => array(
				'background' => true,
				'text' => true,
				'link' => true,
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true,
			),
		),
		'attributes' => array(
			'target' => array(
				'type' => 'number',
				'default' => 100,
			),
			'prefix' => array(
				'type' => 'string',
				'default' => '',
			),
			'suffix' => array(
				'type' => 'string',
				'default' => '/100',
			),
			'decimals' => array(
				'type' => 'number',
				'default' => 0,
			),
			'label' => array(
				'type' => 'string',
				'default' => 'Lighthouse Performance Score',
			),
			'visualMode' => array(
				'type' => 'string',
				'default' => 'ring',
			),
			'progressPct' => array(
				'type' => 'number',
				'default' => 100,
			),
		),
		'editorScript' => 'shadcn-blocks-editor-bundle',
		'render' => 'file:./render.php',
		'style' => 'file:./style.css',
	),
	'coupon-card' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'shadcn-blocks/coupon-card',
		'version' => '0.9.2',
		'title' => 'Coupon & Promo Code',
		'category' => 'shadcn-blocks',
		'icon' => 'tickets-alt',
		'description' => 'Dashed promo deal card with discount badge, expiry notice, CTA link, and 1-click copyable coupon code.',
		'keywords' => array('coupon', 'promo', 'discount', 'voucher', 'deal', 'copy code'),
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'align' => array('wide'),
			'spacing' => array(
				'margin' => true,
				'padding' => true,
			),
		),
		'attributes' => array(
			'badge' => array(
				'type' => 'string',
				'default' => '25% OFF',
			),
			'title' => array(
				'type' => 'string',
				'default' => 'Spring Launch Discount',
			),
			'description' => array(
				'type' => 'string',
				'default' => 'Apply this promo code at checkout to save 25% on all annual plans.',
			),
			'code' => array(
				'type' => 'string',
				'default' => 'SHADCN25',
			),
			'expiry' => array(
				'type' => 'string',
				'default' => 'Valid through Dec 31',
			),
			'ctaLabel' => array(
				'type' => 'string',
				'default' => 'Redeem Offer',
			),
			'ctaUrl' => array(
				'type' => 'string',
				'default' => '#',
			),
		),
		'editorScript' => 'shadcn-blocks-editor-bundle',
		'style' => 'file:./style.css',
		'render' => 'file:./render.php',
	),
	'cta' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'shadcn-blocks/cta',
		'version' => '0.3.0',
		'title' => 'Call to Action',
		'category' => 'shadcn-blocks',
		'icon' => 'megaphone',
		'description' => 'Zero-JS conversion CTA banner with eyebrow badge, headline, copy, and dual actions.',
		'supports' => array(
			'html' => false,
			'align' => array('wide', 'full'),
			'anchor' => true,
			'spacing' => array(
				'margin' => true,
				'padding' => true,
			),
			'color' => array(
				'background' => true,
				'text' => true,
				'link' => true,
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true,
			),
		),
		'attributes' => array(
			'eyebrow' => array(
				'type' => 'string',
				'default' => 'Ready to ship?',
			),
			'title' => array(
				'type' => 'string',
				'default' => 'Build with Shadcn WP today',
			),
			'description' => array(
				'type' => 'string',
				'default' => 'Zero frontend React overhead. Fast, lightweight performance out of the box.',
			),
			'primaryLabel' => array(
				'type' => 'string',
				'default' => 'Get Started',
			),
			'primaryUrl' => array(
				'type' => 'string',
				'default' => '#',
			),
			'secondaryLabel' => array(
				'type' => 'string',
				'default' => 'Documentation',
			),
			'secondaryUrl' => array(
				'type' => 'string',
				'default' => '#',
			),
			'layout' => array(
				'type' => 'string',
				'default' => 'split',
			),
			'surface' => array(
				'type' => 'string',
				'default' => 'card',
			),
		),
		'editorScript' => 'shadcn-blocks-editor-bundle',
		'render' => 'file:./render.php',
		'styles' => array(array(
				'name' => 'default',
				'label' => 'Card',
				'isDefault' => true,
			), array(
				'name' => 'split',
				'label' => 'Split',
			), array(
				'name' => 'banner',
				'label' => 'Slim Banner',
			), array(
				'name' => 'glass',
				'label' => 'Glass',
			)),
		'style' => 'file:./style.css',
	),
	'data-table' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'shadcn-blocks/data-table',
		'version' => '0.6.0',
		'title' => 'Data Table',
		'category' => 'shadcn-blocks',
		'icon' => 'editor-table',
		'description' => 'Structured shadcn Data Table with optional live search filter, clickable column sorting, and sticky header.',
		'supports' => array(
			'html' => false,
			'align' => array('wide', 'full'),
			'anchor' => true,
			'spacing' => array(
				'margin' => true,
				'padding' => true,
			),
			'color' => array(
				'background' => true,
				'text' => true,
				'link' => true,
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true,
			),
		),
		'attributes' => array(
			'headers' => array(
				'type' => 'array',
				'default' => array('Block', 'Category', 'JS Payload', 'Status'),
			),
			'rows' => array(
				'type' => 'array',
				'default' => array(array('Section', 'Layout', '0 KB', 'Stable'), array('Query Grid', 'Dynamic', '0.83 KB', 'Stable'), array('Form Builder', 'Forms', '0.82 KB', 'Stable')),
			),
			'searchable' => array(
				'type' => 'boolean',
				'default' => true,
			),
			'sortable' => array(
				'type' => 'boolean',
				'default' => true,
			),
			'striped' => array(
				'type' => 'boolean',
				'default' => true,
			),
			'stickyHeader' => array(
				'type' => 'boolean',
				'default' => false,
			),
		),
		'editorScript' => 'shadcn-blocks-editor-bundle',
		'render' => 'file:./render.php',
		'style' => 'file:./style.css',
	),
	'date-picker' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'shadcn-blocks/date-picker',
		'version' => '1.0.0',
		'title' => 'Date Picker',
		'category' => 'shadcn-blocks',
		'icon' => 'calendar-alt',
		'description' => 'Popover calendar single-date or date-range picker synced to an ISO form input with zero React.',
		'keywords' => array('date', 'picker', 'calendar', 'range', 'input', 'booking', 'schedule'),
		'textdomain' => 'shadcn-blocks',
		'attributes' => array(
			'label' => array(
				'type' => 'string',
				'default' => 'Pick a date',
			),
			'placeholder' => array(
				'type' => 'string',
				'default' => 'Select a date',
			),
			'mode' => array(
				'type' => 'string',
				'default' => 'single',
				'enum' => array('single', 'range'),
			),
			'fieldName' => array(
				'type' => 'string',
				'default' => 'selected_date',
			),
			'defaultValue' => array(
				'type' => 'string',
				'default' => '',
			),
			'minDate' => array(
				'type' => 'string',
				'default' => '',
			),
			'maxDate' => array(
				'type' => 'string',
				'default' => '',
			),
			'weekStartsOn' => array(
				'type' => 'number',
				'default' => 0,
			),
			'helperText' => array(
				'type' => 'string',
				'default' => '',
			),
		),
		'supports' => array(
			'html' => false,
			'spacing' => array(
				'margin' => true,
			),
		),
		'editorScript' => 'shadcn-blocks-editor-bundle',
		'style' => 'file:./style.css',
		'render' => 'file:./render.php',
	),
	'drawer' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'shadcn-blocks/drawer',
		'version' => '0.9.0',
		'title' => 'Drawer / Sheet',
		'category' => 'shadcn-blocks',
		'icon' => 'align-pull-right',
		'description' => 'Accessible slide-over sheet/drawer using native HTML dialog with InnerBlocks content and RTL-logical slide direction.',
		'keywords' => array('drawer', 'sheet', 'offcanvas', 'sidebar', 'dialog', 'shadcn'),
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'spacing' => array(
				'margin' => true,
				'padding' => true,
			),
			'color' => array(
				'background' => true,
				'text' => true,
				'link' => true,
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true,
			),
		),
		'attributes' => array(
			'triggerLabel' => array(
				'type' => 'string',
				'default' => 'Open Drawer',
			),
			'triggerVariant' => array(
				'type' => 'string',
				'default' => 'outline',
			),
			'title' => array(
				'type' => 'string',
				'default' => 'Panel Details',
			),
			'description' => array(
				'type' => 'string',
				'default' => '',
			),
			'side' => array(
				'type' => 'string',
				'default' => 'end',
			),
		),
		'editorScript' => 'shadcn-blocks-editor-bundle',
		'render' => 'file:./render.php',
		'style' => 'file:./style.css',
	),
	'dynamic-list' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'shadcn-blocks/dynamic-list',
		'version' => '0.6.0',
		'title' => 'Dynamic List & Repeater',
		'category' => 'shadcn-blocks',
		'icon' => 'list-view',
		'description' => 'Zero-JS dynamic repeating list for categories, tags, taxonomies, post meta, or ACF/Meta Box repeaters.',
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'spacing' => array(
				'margin' => true,
				'padding' => true,
			),
			'color' => array(
				'background' => true,
				'text' => true,
				'link' => true,
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true,
			),
		),
		'attributes' => array(
			'source' => array(
				'type' => 'string',
				'default' => 'categories',
			),
			'key' => array(
				'type' => 'string',
				'default' => '',
			),
			'subKey' => array(
				'type' => 'string',
				'default' => '',
			),
			'display' => array(
				'type' => 'string',
				'default' => 'badges',
			),
		),
		'editorScript' => 'shadcn-blocks-editor-bundle',
		'render' => 'file:./render.php',
	),
	'embed-lite' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'shadcn-blocks/embed-lite',
		'version' => '0.8.0',
		'title' => 'Lite Video Embed',
		'category' => 'shadcn-blocks',
		'icon' => 'video-alt3',
		'description' => 'Zero-overhead facade embed for YouTube/Vimeo that loads iframe bytes only when clicked.',
		'supports' => array(
			'html' => false,
			'align' => array('wide'),
			'anchor' => true,
			'spacing' => array(
				'margin' => true,
				'padding' => true,
			),
		),
		'attributes' => array(
			'url' => array(
				'type' => 'string',
				'default' => '',
			),
			'posterUrl' => array(
				'type' => 'string',
				'default' => '',
			),
			'title' => array(
				'type' => 'string',
				'default' => 'Play video',
			),
		),
		'editorScript' => 'shadcn-blocks-editor-bundle',
		'render' => 'file:./render.php',
		'style' => 'file:./style.css',
	),
	'empty-state' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'shadcn-blocks/empty-state',
		'version' => '0.5.0',
		'title' => 'Empty State',
		'category' => 'shadcn-blocks',
		'icon' => 'archive',
		'description' => 'Zero-JS shadcn Empty State card with Lucide icon, copy, and primary/secondary actions.',
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'spacing' => array(
				'margin' => true,
				'padding' => true,
			),
			'color' => array(
				'background' => true,
				'text' => true,
				'link' => true,
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true,
			),
		),
		'attributes' => array(
			'icon' => array(
				'type' => 'string',
				'default' => 'layers',
			),
			'title' => array(
				'type' => 'string',
				'default' => 'No projects created yet',
			),
			'description' => array(
				'type' => 'string',
				'default' => 'Get started by creating your first Shadcn WP project or importing a starter pattern.',
			),
			'primaryLabel' => array(
				'type' => 'string',
				'default' => 'Create Project',
			),
			'primaryUrl' => array(
				'type' => 'string',
				'default' => '#',
			),
			'secondaryLabel' => array(
				'type' => 'string',
				'default' => 'Learn More',
			),
			'secondaryUrl' => array(
				'type' => 'string',
				'default' => '#',
			),
			'dashed' => array(
				'type' => 'boolean',
				'default' => true,
			),
		),
		'editorScript' => 'shadcn-blocks-editor-bundle',
		'render' => 'file:./render.php',
		'style' => 'file:./style.css',
	),
	'enhanced-text' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'shadcn-blocks/enhanced-text',
		'version' => '0.5.0',
		'title' => 'Enhanced Editorial Text',
		'category' => 'shadcn-blocks',
		'icon' => 'editor-alignleft',
		'description' => 'Zero-JS multi-column body text with drop cap, column rules, and callout highlight variants.',
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'spacing' => array(
				'margin' => true,
				'padding' => true,
			),
			'color' => array(
				'background' => true,
				'text' => true,
				'link' => true,
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true,
			),
		),
		'attributes' => array(
			'content' => array(
				'type' => 'string',
				'default' => 'Shadcn WP Blocks delivers crisp multi-column editorial typography, callout highlights, and drop caps without shipping a single kilobyte of frontend JavaScript.',
			),
			'columns' => array(
				'type' => 'number',
				'default' => 1,
			),
			'columnRule' => array(
				'type' => 'boolean',
				'default' => false,
			),
			'dropCap' => array(
				'type' => 'boolean',
				'default' => false,
			),
			'variant' => array(
				'type' => 'string',
				'default' => 'plain',
			),
		),
		'editorScript' => 'shadcn-blocks-editor-bundle',
		'render' => 'file:./render.php',
		'style' => 'file:./style.css',
	),
	'events' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'shadcn-blocks/events',
		'version' => '0.6.0',
		'title' => 'Events & iCal Schedule',
		'category' => 'shadcn-blocks',
		'icon' => 'calendar-alt',
		'description' => 'Zero-JS upcoming events schedule supporting manual entries or cached external .ics iCal feeds.',
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'spacing' => array(
				'margin' => true,
				'padding' => true,
			),
			'color' => array(
				'background' => true,
				'text' => true,
				'link' => true,
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true,
			),
		),
		'attributes' => array(
			'mode' => array(
				'type' => 'string',
				'default' => 'manual',
			),
			'icalUrl' => array(
				'type' => 'string',
				'default' => '',
			),
			'maxEvents' => array(
				'type' => 'number',
				'default' => 5,
			),
			'enableSchema' => array(
				'type' => 'boolean',
				'default' => false,
			),
			'items' => array(
				'type' => 'array',
				'default' => array(array(
						'date' => '2027-02-14',
						'time' => '10:00 AM',
						'title' => 'Shadcn WP v1.0 Community Summit',
						'location' => 'San Francisco / Online',
						'url' => '#',
					), array(
						'date' => '2027-03-01',
						'time' => '02:00 PM',
						'title' => 'WordPress 7.2 Performance Workshop',
						'location' => 'Live Stream',
						'url' => '#',
					)),
			),
		),
		'editorScript' => 'shadcn-blocks-editor-bundle',
		'render' => 'file:./render.php',
	),
	'features' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'shadcn-blocks/features',
		'version' => '0.5.0',
		'title' => 'Features Showcase',
		'category' => 'shadcn-blocks',
		'icon' => 'screenoptions',
		'description' => 'Zero-JS multi-column Features & Services Showcase grid with Lucide icons, badges, and action links.',
		'supports' => array(
			'html' => false,
			'align' => array('wide', 'full'),
			'anchor' => true,
			'spacing' => array(
				'margin' => true,
				'padding' => true,
				'blockGap' => true,
			),
			'color' => array(
				'background' => true,
				'text' => true,
				'link' => true,
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true,
			),
		),
		'attributes' => array(
			'columns' => array(
				'type' => 'number',
				'default' => 3,
			),
			'surface' => array(
				'type' => 'string',
				'default' => 'card',
			),
			'items' => array(
				'type' => 'array',
				'default' => array(array(
						'icon' => 'zap',
						'badge' => 'Fast',
						'title' => '0 KB Static Pages',
						'description' => 'Zero React hydration overhead on public views.',
						'linkLabel' => 'Learn more',
						'linkUrl' => '#',
					), array(
						'icon' => 'palette',
						'badge' => 'Styles',
						'title' => '6 Shadcn Presets',
						'description' => 'Vega, Nova, Maia, Lyra, Mira, and Luma out of the box.',
						'linkLabel' => 'Explore',
						'linkUrl' => '#',
					), array(
						'icon' => 'globe',
						'badge' => 'i18n',
						'title' => 'Native LTR & RTL',
						'description' => 'Built on pure CSS Logical Properties.',
						'linkLabel' => 'Read docs',
						'linkUrl' => '#',
					)),
			),
		),
		'editorScript' => 'shadcn-blocks-editor-bundle',
		'render' => 'file:./render.php',
		'styles' => array(array(
				'name' => 'default',
				'label' => 'Card Grid',
				'isDefault' => true,
			), array(
				'name' => 'minimal',
				'label' => 'Minimal',
			), array(
				'name' => 'bento',
				'label' => 'Bento',
			)),
		'style' => 'file:./style.css',
	),
	'file-download' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'shadcn-blocks/file-download',
		'version' => '0.9.3',
		'title' => 'File Download / Attachment',
		'category' => 'shadcn-blocks',
		'icon' => 'download',
		'description' => 'Zero-JS shadcn Attachment & file download card with thumbnail preview, size/type metadata, and optional horizontal AttachmentGroup strip.',
		'keywords' => array('download', 'file', 'pdf', 'attachment', 'brochure', 'asset'),
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'align' => array('wide'),
			'spacing' => array(
				'margin' => true,
				'padding' => true,
			),
		),
		'attributes' => array(
			'title' => array(
				'type' => 'string',
				'default' => '2026 Architecture Whitepaper',
			),
			'description' => array(
				'type' => 'string',
				'default' => 'Complete guide to modular block performance and Core Web Vitals.',
			),
			'fileUrl' => array(
				'type' => 'string',
				'default' => '#',
			),
			'previewUrl' => array(
				'type' => 'string',
				'default' => '',
			),
			'thumbnailUrl' => array(
				'type' => 'string',
				'default' => '',
			),
			'fileType' => array(
				'type' => 'string',
				'default' => 'PDF',
			),
			'fileSize' => array(
				'type' => 'string',
				'default' => '2.4 MB',
			),
			'version' => array(
				'type' => 'string',
				'default' => 'v2.0',
			),
			'buttonLabel' => array(
				'type' => 'string',
				'default' => 'Download',
			),
			'variant' => array(
				'type' => 'string',
				'default' => 'default',
			),
			'attachments' => array(
				'type' => 'array',
				'default' => array(),
			),
		),
		'editorScript' => 'shadcn-blocks-editor-bundle',
		'style' => 'file:./style.css',
		'render' => 'file:./render.php',
	),
	'flip-card' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'shadcn-blocks/flip-card',
		'version' => '0.9.2',
		'title' => 'Flip Card',
		'category' => 'shadcn-blocks',
		'icon' => 'image-flip-horizontal',
		'description' => 'Zero-JS accessible 3D front/back flip card on hover or focus-within with reduced-motion cross-fade.',
		'keywords' => array('flip', 'card', '3d', 'hover', 'reveal'),
		'supports' => array(
			'html' => false,
			'spacing' => array(
				'margin' => true,
			),
		),
		'attributes' => array(
			'frontBadge' => array(
				'type' => 'string',
				'default' => 'Feature',
			),
			'frontTitle' => array(
				'type' => 'string',
				'default' => 'Interactive Flip Card',
			),
			'frontText' => array(
				'type' => 'string',
				'default' => 'Hover or focus to reveal details.',
			),
			'backTitle' => array(
				'type' => 'string',
				'default' => 'Zero JavaScript',
			),
			'backText' => array(
				'type' => 'string',
				'default' => 'Pure CSS 3D transform with accessible focus-within and reduced-motion cross-fade.',
			),
			'ctaLabel' => array(
				'type' => 'string',
				'default' => 'Learn More',
			),
			'ctaUrl' => array(
				'type' => 'string',
				'default' => '#',
			),
			'minHeight' => array(
				'type' => 'number',
				'default' => 240,
			),
		),
		'textdomain' => 'shadcn-blocks',
		'editorScript' => 'shadcn-blocks-editor-bundle',
		'style' => 'file:./style.css',
		'render' => 'file:./render.php',
	),
	'form' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'shadcn-blocks/form',
		'version' => '0.4.0',
		'title' => 'Form Builder',
		'category' => 'shadcn-blocks',
		'icon' => 'feedback',
		'description' => 'AJAX form builder with honeypot spam guard, CPT entry storage, email alerts, and webhooks.',
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'spacing' => array(
				'margin' => true,
				'padding' => true,
			),
			'color' => array(
				'background' => true,
				'text' => true,
				'link' => true,
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true,
			),
		),
		'attributes' => array(
			'formId' => array(
				'type' => 'string',
				'default' => 'contact-form',
			),
			'fields' => array(
				'type' => 'array',
				'default' => array(array(
						'name' => 'name',
						'label' => 'Full Name',
						'type' => 'text',
						'placeholder' => 'Your name',
						'required' => true,
						'width' => 'half',
						'options' => '',
					), array(
						'name' => 'email',
						'label' => 'Email Address',
						'type' => 'email',
						'placeholder' => 'jane@example.com',
						'required' => true,
						'width' => 'half',
						'options' => '',
					), array(
						'name' => 'message',
						'label' => 'Message',
						'type' => 'textarea',
						'placeholder' => 'How can we help?',
						'required' => true,
						'width' => 'full',
						'options' => '',
					)),
			),
			'submitLabel' => array(
				'type' => 'string',
				'default' => 'Send Message',
			),
			'successMessage' => array(
				'type' => 'string',
				'default' => 'Thanks! Your message has been received.',
			),
			'recipientEmail' => array(
				'type' => 'string',
				'default' => '',
			),
			'webhookUrl' => array(
				'type' => 'string',
				'default' => '',
			),
			'redirectUrl' => array(
				'type' => 'string',
				'default' => '',
			),
			'saveEntry' => array(
				'type' => 'boolean',
				'default' => true,
			),
			'autoRespond' => array(
				'type' => 'boolean',
				'default' => false,
			),
			'autoRespondSubject' => array(
				'type' => 'string',
				'default' => 'We received your message',
			),
			'autoRespondMessage' => array(
				'type' => 'string',
				'default' => 'Thanks for contacting us. Our team will reply shortly.',
			),
		),
		'editorScript' => 'shadcn-blocks-editor-bundle',
		'render' => 'file:./render.php',
		'style' => 'file:./style.css',
	),
	'gallery' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'shadcn-blocks/gallery',
		'version' => '0.2.0',
		'title' => 'Advanced Gallery',
		'category' => 'shadcn-blocks',
		'icon' => 'format-gallery',
		'description' => 'Grid, Masonry, Collage, Offset, Stacked, or Carousel gallery with optional native dialog Lightbox.',
		'supports' => array(
			'html' => false,
			'align' => array('wide', 'full'),
			'anchor' => true,
			'spacing' => array(
				'margin' => true,
				'padding' => true,
				'blockGap' => true,
			),
			'color' => array(
				'background' => true,
				'text' => true,
				'link' => true,
			),
		),
		'attributes' => array(
			'images' => array(
				'type' => 'array',
				'default' => array(),
			),
			'layout' => array(
				'type' => 'string',
				'default' => 'grid',
			),
			'columns' => array(
				'type' => 'number',
				'default' => 3,
			),
			'aspectRatio' => array(
				'type' => 'string',
				'default' => '4/3',
			),
			'enableLightbox' => array(
				'type' => 'boolean',
				'default' => true,
			),
		),
		'editorScript' => 'shadcn-blocks-editor-bundle',
		'render' => 'file:./render.php',
		'style' => 'file:./style.css',
	),
	'heading' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'shadcn-blocks/heading',
		'version' => '0.2.0',
		'title' => 'Advanced Heading',
		'category' => 'shadcn-blocks',
		'icon' => 'heading',
		'description' => 'Semantic heading with eyebrow badge, gradient text, dynamic field binding, and optional typed strings.',
		'supports' => array(
			'html' => false,
			'align' => array('left', 'center', 'right'),
			'anchor' => true,
			'spacing' => array(
				'margin' => true,
				'padding' => true,
			),
			'color' => array(
				'background' => true,
				'text' => true,
				'link' => true,
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true,
			),
		),
		'attributes' => array(
			'tag' => array(
				'type' => 'string',
				'default' => 'h2',
			),
			'text' => array(
				'type' => 'string',
				'default' => 'Build modern interfaces faster',
			),
			'eyebrow' => array(
				'type' => 'string',
				'default' => '',
			),
			'size' => array(
				'type' => 'string',
				'default' => 'lg',
			),
			'align' => array(
				'type' => 'string',
				'default' => 'start',
			),
			'gradient' => array(
				'type' => 'boolean',
				'default' => false,
			),
			'typedWords' => array(
				'type' => 'string',
				'default' => '',
			),
			'dynamicSource' => array(
				'type' => 'string',
				'default' => 'none',
			),
			'dynamicKey' => array(
				'type' => 'string',
				'default' => '',
			),
		),
		'editorScript' => 'shadcn-blocks-editor-bundle',
		'render' => 'file:./render.php',
		'style' => 'file:./style.css',
	),
	'horizontal-scroller' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'shadcn-blocks/horizontal-scroller',
		'version' => '0.2.0',
		'title' => 'Horizontal Scroller',
		'category' => 'shadcn-blocks',
		'icon' => 'slides',
		'description' => 'Touch-friendly CSS scroll-snap horizontal track with optional prev/next arrows.',
		'supports' => array(
			'html' => false,
			'align' => array('wide', 'full'),
			'anchor' => true,
			'spacing' => array(
				'margin' => true,
				'padding' => true,
				'blockGap' => true,
			),
			'color' => array(
				'background' => true,
				'text' => true,
				'link' => true,
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true,
			),
		),
		'attributes' => array(
			'itemWidth' => array(
				'type' => 'string',
				'default' => '18rem',
			),
			'gap' => array(
				'type' => 'string',
				'default' => '1rem',
			),
			'hideScrollbar' => array(
				'type' => 'boolean',
				'default' => true,
			),
			'showArrows' => array(
				'type' => 'boolean',
				'default' => true,
			),
		),
		'editorScript' => 'shadcn-blocks-editor-bundle',
		'render' => 'file:./render.php',
		'style' => 'file:./style.css',
	),
	'hotspot' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'shadcn-blocks/hotspot',
		'version' => '0.9.2',
		'title' => 'Image Hotspots',
		'category' => 'shadcn-blocks',
		'icon' => 'location',
		'description' => 'Responsive image with percentage-positioned pulsing pins and accessible popover callouts.',
		'keywords' => array('hotspot', 'image', 'pin', 'tooltip', 'shoppable'),
		'supports' => array(
			'html' => false,
			'align' => array('wide', 'full'),
			'spacing' => array(
				'margin' => true,
			),
		),
		'attributes' => array(
			'imageId' => array(
				'type' => 'number',
				'default' => 0,
			),
			'imageUrl' => array(
				'type' => 'string',
				'default' => '',
			),
			'imageAlt' => array(
				'type' => 'string',
				'default' => '',
			),
			'pins' => array(
				'type' => 'array',
				'default' => array(array(
						'x' => 30,
						'y' => 40,
						'title' => 'Feature Callout',
						'description' => 'Highlight product details or UI elements.',
						'url' => '',
					), array(
						'x' => 70,
						'y' => 60,
						'title' => 'Second Pin',
						'description' => 'Click or press Escape to dismiss.',
						'url' => '',
					)),
			),
		),
		'textdomain' => 'shadcn-blocks',
		'editorScript' => 'shadcn-blocks-editor-bundle',
		'style' => 'file:./style.css',
		'render' => 'file:./render.php',
	),
	'hover-card' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'shadcn-blocks/hover-card',
		'version' => '0.6.0',
		'title' => 'Hover Card',
		'category' => 'shadcn-blocks',
		'icon' => 'id-alt',
		'description' => 'Zero-JS pure-CSS floating profile, post author, or WooCommerce product preview card on hover or keyboard focus.',
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'spacing' => array(
				'margin' => true,
				'padding' => true,
			),
			'color' => array(
				'background' => true,
				'text' => true,
				'link' => true,
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true,
			),
		),
		'attributes' => array(
			'source' => array(
				'type' => 'string',
				'default' => 'custom',
			),
			'triggerVariant' => array(
				'type' => 'string',
				'default' => 'link',
			),
			'triggerLabel' => array(
				'type' => 'string',
				'default' => '@shadcn-wp',
			),
			'triggerUrl' => array(
				'type' => 'string',
				'default' => '#',
			),
			'title' => array(
				'type' => 'string',
				'default' => 'Shadcn WP',
			),
			'badge' => array(
				'type' => 'string',
				'default' => 'v0.9',
			),
			'description' => array(
				'type' => 'string',
				'default' => 'High-performance WordPress block suite built on CSS Logical Properties.',
			),
			'footerMeta' => array(
				'type' => 'string',
				'default' => '101 Blocks · 0 KB React',
			),
			'avatarUrl' => array(
				'type' => 'string',
				'default' => '',
			),
			'align' => array(
				'type' => 'string',
				'default' => 'start',
			),
			'side' => array(
				'type' => 'string',
				'default' => 'bottom',
			),
		),
		'editorScript' => 'shadcn-blocks-editor-bundle',
		'render' => 'file:./render.php',
		'style' => 'file:./style.css',
	),
	'howto-schema' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'shadcn-blocks/howto-schema',
		'version' => '0.9.2',
		'title' => 'How-To Guide & Schema',
		'category' => 'shadcn-blocks',
		'icon' => 'editor-ol',
		'description' => 'Zero-JS step-by-step How-To guide with total time, cost, supplies chips, and automatic HowTo JSON-LD schema.',
		'keywords' => array('howto', 'how to', 'guide', 'tutorial', 'schema', 'instructions'),
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'align' => array('wide'),
			'spacing' => array(
				'margin' => true,
				'padding' => true,
			),
		),
		'attributes' => array(
			'title' => array(
				'type' => 'string',
				'default' => 'How to Optimize WordPress Core Web Vitals',
			),
			'description' => array(
				'type' => 'string',
				'default' => 'Follow these steps to achieve sub-second LCP and zero layout shift.',
			),
			'totalTime' => array(
				'type' => 'string',
				'default' => '15 mins',
			),
			'isoTime' => array(
				'type' => 'string',
				'default' => 'PT15M',
			),
			'estimatedCost' => array(
				'type' => 'string',
				'default' => '$0',
			),
			'supplies' => array(
				'type' => 'array',
				'default' => array('WordPress 6.5+', 'Shadcn Blocks Plugin'),
			),
			'steps' => array(
				'type' => 'array',
				'default' => array(array(
						'title' => 'Disable unused blocks',
						'text' => 'Open the Block Manager and turn off any blocks your site does not use.',
					), array(
						'title' => 'Enable LCP priority',
						'text' => 'Toggle Priority / Above-the-fold (LCP) on your hero image block.',
					)),
			),
			'enableSchema' => array(
				'type' => 'boolean',
				'default' => false,
			),
		),
		'editorScript' => 'shadcn-blocks-editor-bundle',
		'style' => 'file:./style.css',
		'render' => 'file:./render.php',
	),
	'html-sitemap' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'shadcn-blocks/html-sitemap',
		'title' => 'HTML Sitemap',
		'category' => 'shadcn-blocks',
		'icon' => 'networking',
		'description' => 'Zero-JS server-rendered hierarchical HTML sitemap for pages, posts, and categories.',
		'attributes' => array(
			'showPages' => array(
				'type' => 'boolean',
				'default' => true,
			),
			'showPosts' => array(
				'type' => 'boolean',
				'default' => true,
			),
			'showCategories' => array(
				'type' => 'boolean',
				'default' => true,
			),
			'maxPosts' => array(
				'type' => 'number',
				'default' => 50,
			),
		),
		'supports' => array(
			'html' => false,
			'align' => array('wide', 'full'),
		),
		'editorScript' => 'shadcn-blocks-editor-bundle',
		'render' => 'file:./render.php',
		'textdomain' => 'shadcn-blocks',
	),
	'icon' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'shadcn-blocks/icon',
		'version' => '0.2.0',
		'title' => 'Icon & Info Box',
		'category' => 'shadcn-blocks',
		'icon' => 'star-filled',
		'description' => 'Zero-JS inline Lucide SVG or custom SVG icon with optional Info Box card.',
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'spacing' => array(
				'margin' => true,
				'padding' => true,
			),
			'color' => array(
				'background' => true,
				'text' => true,
				'link' => true,
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true,
			),
		),
		'attributes' => array(
			'icon' => array(
				'type' => 'string',
				'default' => 'sparkles',
			),
			'customSvg' => array(
				'type' => 'string',
				'default' => '',
			),
			'shape' => array(
				'type' => 'string',
				'default' => 'rounded',
			),
			'size' => array(
				'type' => 'number',
				'default' => 22,
			),
			'title' => array(
				'type' => 'string',
				'default' => 'Zero Runtime Overhead',
			),
			'description' => array(
				'type' => 'string',
				'default' => 'Pure Shadcn CSS and inline SVGs with zero icon-font requests.',
			),
			'linkUrl' => array(
				'type' => 'string',
				'default' => '',
			),
			'cardMode' => array(
				'type' => 'boolean',
				'default' => true,
			),
			'animation' => array(
				'type' => 'string',
				'default' => 'none',
			),
		),
		'editorScript' => 'shadcn-blocks-editor-bundle',
		'render' => 'file:./render.php',
		'style' => 'file:./style.css',
	),
	'icon-list' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'shadcn-blocks/icon-list',
		'version' => '0.2.0',
		'title' => 'Icon List',
		'category' => 'shadcn-blocks',
		'icon' => 'editor-ul',
		'description' => 'Zero-JS multi-column Lucide icon list with semantic color tokens.',
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'spacing' => array(
				'margin' => true,
				'padding' => true,
			),
			'color' => array(
				'background' => true,
				'text' => true,
				'link' => true,
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true,
			),
		),
		'attributes' => array(
			'items' => array(
				'type' => 'array',
				'default' => array(array(
						'icon' => 'check-circle',
						'text' => 'Zero React runtime on public pages',
						'subtext' => '',
					), array(
						'icon' => 'check-circle',
						'text' => '6 official shadcn/ui structural styles',
						'subtext' => '',
					), array(
						'icon' => 'check-circle',
						'text' => 'Native LTR & RTL logical CSS',
						'subtext' => '',
					)),
			),
			'columns' => array(
				'type' => 'number',
				'default' => 1,
			),
			'iconColor' => array(
				'type' => 'string',
				'default' => 'primary',
			),
		),
		'editorScript' => 'shadcn-blocks-editor-bundle',
		'render' => 'file:./render.php',
		'style' => 'file:./style.css',
	),
	'image-overlay' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'shadcn-blocks/image-overlay',
		'version' => '0.5.0',
		'title' => 'Image Overlay Card',
		'category' => 'shadcn-blocks',
		'icon' => 'cover-image',
		'description' => 'Zero-JS linked media card with eyebrow, title, subtitle, and hover-reactive gradient overlay.',
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'spacing' => array(
				'margin' => true,
				'padding' => true,
			),
			'color' => array(
				'background' => true,
				'text' => true,
				'link' => true,
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true,
			),
		),
		'attributes' => array(
			'imageUrl' => array(
				'type' => 'string',
				'default' => '',
			),
			'eyebrow' => array(
				'type' => 'string',
				'default' => 'Featured',
			),
			'title' => array(
				'type' => 'string',
				'default' => 'Design Systems at Scale',
			),
			'subtitle' => array(
				'type' => 'string',
				'default' => 'Zero runtime CSS tokens synced across WordPress.',
			),
			'linkUrl' => array(
				'type' => 'string',
				'default' => '#',
			),
			'variant' => array(
				'type' => 'string',
				'default' => 'gradient',
			),
			'aspectRatio' => array(
				'type' => 'string',
				'default' => '4/3',
			),
			'isLcp' => array(
				'type' => 'boolean',
				'default' => false,
			),
		),
		'editorScript' => 'shadcn-blocks-editor-bundle',
		'render' => 'file:./render.php',
		'style' => 'file:./style.css',
	),
	'item' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'shadcn-blocks/item',
		'version' => '0.9.3',
		'title' => 'Item / Action Row',
		'category' => 'shadcn-blocks',
		'icon' => 'list-view',
		'description' => 'Zero-JS universal shadcn Item row with media/icon/avatar, title, description, badge, and trailing action.',
		'keywords' => array('item', 'row', 'list', 'action', 'link', 'shadcn'),
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'spacing' => array(
				'margin' => true,
				'padding' => true,
			),
			'color' => array(
				'background' => true,
				'text' => true,
				'link' => true,
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true,
			),
		),
		'attributes' => array(
			'variant' => array(
				'type' => 'string',
				'default' => 'outline',
			),
			'size' => array(
				'type' => 'string',
				'default' => 'md',
			),
			'divided' => array(
				'type' => 'boolean',
				'default' => true,
			),
			'items' => array(
				'type' => 'array',
				'default' => array(array(
						'icon' => 'layers',
						'avatarUrl' => '',
						'title' => 'Design System Tokens',
						'description' => 'OKLCH color tokens and 8 shadcn structural styles synced across WordPress.',
						'badge' => 'v0.9',
						'actionLabel' => 'Open',
						'url' => '#',
					), array(
						'icon' => 'zap',
						'avatarUrl' => '',
						'title' => 'Zero Frontend React',
						'description' => 'Server-rendered HTML with modular per-block CSS and deferred vanilla JS.',
						'badge' => '0 KB',
						'actionLabel' => 'Read',
						'url' => '#',
					)),
			),
		),
		'editorScript' => 'shadcn-blocks-editor-bundle',
		'style' => 'file:./style.css',
		'render' => 'file:./render.php',
	),
	'kbd' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'shadcn-blocks/kbd',
		'version' => '0.8.0',
		'title' => 'Keyboard Shortcut',
		'category' => 'shadcn-blocks',
		'icon' => 'editor-code',
		'description' => 'Display a keyboard shortcut sequence using semantic <kbd> keycaps.',
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'spacing' => array(
				'margin' => true,
				'padding' => true,
			),
			'color' => array(
				'background' => true,
				'text' => true,
				'link' => true,
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true,
			),
		),
		'attributes' => array(
			'keys' => array(
				'type' => 'string',
				'default' => 'Cmd + K',
			),
			'label' => array(
				'type' => 'string',
				'default' => 'Open search',
			),
		),
		'editorScript' => 'shadcn-blocks-editor-bundle',
		'render' => 'file:./render.php',
		'style' => 'file:./style.css',
	),
	'login-form' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'shadcn-blocks/login-form',
		'version' => '0.4.0',
		'title' => 'Login / Account Card',
		'category' => 'shadcn-blocks',
		'icon' => 'lock',
		'description' => 'Zero-JS shadcn/ui WordPress login form and logged-in user summary card.',
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'spacing' => array(
				'margin' => true,
				'padding' => true,
			),
			'color' => array(
				'background' => true,
				'text' => true,
				'link' => true,
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true,
			),
		),
		'attributes' => array(
			'title' => array(
				'type' => 'string',
				'default' => 'Sign in to your account',
			),
			'subtitle' => array(
				'type' => 'string',
				'default' => 'Enter your WordPress credentials below.',
			),
			'submitLabel' => array(
				'type' => 'string',
				'default' => 'Sign In',
			),
			'redirectUrl' => array(
				'type' => 'string',
				'default' => '',
			),
			'showLostPassword' => array(
				'type' => 'boolean',
				'default' => true,
			),
		),
		'editorScript' => 'shadcn-blocks-editor-bundle',
		'render' => 'file:./render.php',
	),
	'logo-cloud' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'shadcn-blocks/logo-cloud',
		'version' => '0.3.0',
		'title' => 'Logo Cloud & Marquee',
		'category' => 'shadcn-blocks',
		'icon' => 'images-alt2',
		'description' => 'Zero-JS client logo grid or pure-CSS infinite marquee respecting prefers-reduced-motion.',
		'supports' => array(
			'html' => false,
			'align' => array('wide', 'full'),
			'anchor' => true,
			'spacing' => array(
				'margin' => true,
				'padding' => true,
			),
			'color' => array(
				'background' => true,
				'text' => true,
				'link' => true,
			),
		),
		'attributes' => array(
			'title' => array(
				'type' => 'string',
				'default' => 'Trusted by engineering teams worldwide',
			),
			'mode' => array(
				'type' => 'string',
				'default' => 'grid',
			),
			'logos' => array(
				'type' => 'array',
				'default' => array(array(
						'name' => 'Company name',
						'url' => '',
					), array(
						'name' => 'Shadcn UI',
						'url' => '',
					), array(
						'name' => 'CloudGrid',
						'url' => '',
					), array(
						'name' => 'Vertex Labs',
						'url' => '',
					), array(
						'name' => 'NovaStack',
						'url' => '',
					)),
			),
		),
		'editorScript' => 'shadcn-blocks-editor-bundle',
		'render' => 'file:./render.php',
		'style' => 'file:./style.css',
	),
	'map' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'shadcn-blocks/map',
		'version' => '0.4.0',
		'title' => 'Privacy-First Map',
		'category' => 'shadcn-blocks',
		'icon' => 'location-alt',
		'description' => 'OpenStreetMap or Google Maps embed with zero-KB click-to-load privacy facade.',
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'spacing' => array(
				'margin' => true,
				'padding' => true,
			),
		),
		'attributes' => array(
			'provider' => array(
				'type' => 'string',
				'default' => 'osm',
			),
			'query' => array(
				'type' => 'string',
				'default' => 'San Francisco, CA',
			),
			'lat' => array(
				'type' => 'string',
				'default' => '37.7749',
			),
			'lng' => array(
				'type' => 'string',
				'default' => '-122.4194',
			),
			'zoom' => array(
				'type' => 'number',
				'default' => 13,
			),
			'height' => array(
				'type' => 'number',
				'default' => 360,
			),
			'facade' => array(
				'type' => 'boolean',
				'default' => true,
			),
		),
		'editorScript' => 'shadcn-blocks-editor-bundle',
		'render' => 'file:./render.php',
		'style' => 'file:./style.css',
	),
	'menu-list' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'shadcn-blocks/menu-list',
		'version' => '0.6.0',
		'title' => 'Food / Service Menu List',
		'category' => 'shadcn-blocks',
		'icon' => 'list-view',
		'description' => 'Zero-JS restaurant or service price menu with item descriptions, badges, and dotted price leaders.',
		'supports' => array(
			'html' => false,
			'align' => array('wide', 'full'),
			'anchor' => true,
			'spacing' => array(
				'margin' => true,
				'padding' => true,
			),
			'color' => array(
				'background' => true,
				'text' => true,
				'link' => true,
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true,
			),
		),
		'attributes' => array(
			'sectionTitle' => array(
				'type' => 'string',
				'default' => 'Signature Menu',
			),
			'columns' => array(
				'type' => 'number',
				'default' => 2,
			),
			'items' => array(
				'type' => 'array',
				'default' => array(array(
						'name' => 'Artisan Espresso',
						'price' => '$4.50',
						'description' => 'Single-origin Ethiopian roast with velvety crema.',
						'badge' => 'Popular',
					), array(
						'name' => 'Matcha Oat Latte',
						'price' => '$6.00',
						'description' => 'Ceremonial-grade Uji matcha whisked over oat milk.',
						'badge' => 'Vegan',
					), array(
						'name' => 'Avocado Sourdough',
						'price' => '$12.00',
						'description' => 'Heirloom tomato, flaky sea salt, and chili oil.',
						'badge' => '',
					)),
			),
		),
		'editorScript' => 'shadcn-blocks-editor-bundle',
		'render' => 'file:./render.php',
		'style' => 'file:./style.css',
	),
	'navigation-menu' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'shadcn-blocks/navigation-menu',
		'version' => '0.9.3',
		'title' => 'Navigation Menu',
		'category' => 'shadcn-blocks',
		'icon' => 'menu',
		'description' => 'Standalone shadcn Navigation Menu bar with rich multi-column dropdown panels, keyboard navigation, and logical alignment.',
		'keywords' => array('navigation', 'menu', 'mega menu', 'navbar', 'dropdown', 'shadcn'),
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'align' => array('wide', 'full'),
			'spacing' => array(
				'margin' => true,
				'padding' => true,
			),
		),
		'attributes' => array(
			'align' => array(
				'type' => 'string',
				'default' => 'start',
			),
			'ariaLabel' => array(
				'type' => 'string',
				'default' => 'Main navigation',
			),
			'items' => array(
				'type' => 'array',
				'default' => array(array(
						'label' => 'Getting Started',
						'url' => '',
						'children' => array(array(
								'title' => 'Introduction',
								'description' => 'Zero-React shadcn components built for WordPress.',
								'url' => '#intro',
							), array(
								'title' => 'Installation',
								'description' => 'Activate and switch between 8 structural styles.',
								'url' => '#install',
							)),
					), array(
						'label' => 'Components',
						'url' => '',
						'children' => array(array(
								'title' => 'Form Builder',
								'description' => 'Accessible fields, validation, and CPT storage.',
								'url' => '#form',
							), array(
								'title' => 'Data Table',
								'description' => 'Sortable, searchable tables with sticky headers.',
								'url' => '#table',
							)),
					), array(
						'label' => 'Documentation',
						'url' => '#docs',
						'children' => array(),
					)),
			),
		),
		'editorScript' => 'shadcn-blocks-editor-bundle',
		'style' => 'file:./style.css',
		'render' => 'file:./render.php',
	),
	'pagination' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'shadcn-blocks/pagination',
		'version' => '0.6.0',
		'title' => 'Shadcn Pagination',
		'category' => 'shadcn-blocks',
		'icon' => 'leftright',
		'description' => 'Zero-JS semantic archive/query pagination styled with Shadcn buttons and RTL-mirrored arrows.',
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'spacing' => array(
				'margin' => true,
				'padding' => true,
			),
			'color' => array(
				'background' => true,
				'text' => true,
				'link' => true,
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true,
			),
		),
		'attributes' => array(
			'align' => array(
				'type' => 'string',
				'default' => 'center',
			),
			'prevLabel' => array(
				'type' => 'string',
				'default' => 'Previous',
			),
			'nextLabel' => array(
				'type' => 'string',
				'default' => 'Next',
			),
			'midSize' => array(
				'type' => 'number',
				'default' => 2,
			),
			'compact' => array(
				'type' => 'boolean',
				'default' => false,
			),
		),
		'editorScript' => 'shadcn-blocks-editor-bundle',
		'render' => 'file:./render.php',
		'style' => 'file:./style.css',
	),
	'popover' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'shadcn-blocks/popover',
		'version' => '1.0.0',
		'title' => 'Popover',
		'category' => 'shadcn-blocks',
		'icon' => 'admin-comments',
		'description' => 'Accessible shadcn click-triggered floating popover panel supporting InnerBlocks, logical placements, and Escape/outside-click dismiss.',
		'keywords' => array('popover', 'floating', 'overlay', 'panel', 'dropdown', 'details'),
		'textdomain' => 'shadcn-blocks',
		'attributes' => array(
			'triggerLabel' => array(
				'type' => 'string',
				'default' => 'Open Popover',
			),
			'triggerVariant' => array(
				'type' => 'string',
				'default' => 'outline',
				'enum' => array('default', 'outline', 'secondary', 'ghost'),
			),
			'title' => array(
				'type' => 'string',
				'default' => 'Dimensions',
			),
			'description' => array(
				'type' => 'string',
				'default' => 'Set the dimensions for the layer.',
			),
			'side' => array(
				'type' => 'string',
				'default' => 'bottom',
				'enum' => array('bottom', 'top', 'start', 'end'),
			),
			'align' => array(
				'type' => 'string',
				'default' => 'start',
				'enum' => array('start', 'center', 'end'),
			),
			'width' => array(
				'type' => 'string',
				'default' => '20rem',
			),
		),
		'supports' => array(
			'html' => false,
			'spacing' => array(
				'margin' => true,
			),
		),
		'editorScript' => 'shadcn-blocks-editor-bundle',
		'style' => 'file:./style.css',
		'render' => 'file:./render.php',
	),
	'popup' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'shadcn-blocks/popup',
		'version' => '0.6.0',
		'title' => 'Popup / Trigger Modal',
		'category' => 'shadcn-blocks',
		'icon' => 'admin-page',
		'description' => 'Native dialog popup with Click, Delay, Scroll %, or Exit-Intent triggers and frequency capping.',
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'spacing' => array(
				'margin' => true,
				'padding' => true,
			),
			'color' => array(
				'background' => true,
				'text' => true,
				'link' => true,
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true,
			),
		),
		'attributes' => array(
			'triggerType' => array(
				'type' => 'string',
				'default' => 'click',
			),
			'buttonLabel' => array(
				'type' => 'string',
				'default' => 'Open Offer',
			),
			'title' => array(
				'type' => 'string',
				'default' => 'Special Announcement',
			),
			'description' => array(
				'type' => 'string',
				'default' => 'Subscribe or claim your offer below.',
			),
			'delayMs' => array(
				'type' => 'number',
				'default' => 3000,
			),
			'scrollPct' => array(
				'type' => 'number',
				'default' => 50,
			),
			'frequencyHours' => array(
				'type' => 'number',
				'default' => 24,
			),
			'maxWidth' => array(
				'type' => 'string',
				'default' => '32rem',
			),
		),
		'editorScript' => 'shadcn-blocks-editor-bundle',
		'render' => 'file:./render.php',
	),
	'post-navigation' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'shadcn-blocks/post-navigation',
		'version' => '0.9.2',
		'title' => 'Prev / Next Post Navigation',
		'category' => 'shadcn-blocks',
		'icon' => 'leftright',
		'description' => 'Zero-JS dynamic single-post Previous & Next article cards with RTL-aware arrows and optional featured thumbnails.',
		'keywords' => array('post navigation', 'previous post', 'next post', 'article nav', 'single'),
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'align' => array('wide'),
			'spacing' => array(
				'margin' => true,
				'padding' => true,
			),
		),
		'attributes' => array(
			'prevLabel' => array(
				'type' => 'string',
				'default' => 'Previous Article',
			),
			'nextLabel' => array(
				'type' => 'string',
				'default' => 'Next Article',
			),
			'showThumb' => array(
				'type' => 'boolean',
				'default' => true,
			),
			'inSameTerm' => array(
				'type' => 'boolean',
				'default' => false,
			),
		),
		'editorScript' => 'shadcn-blocks-editor-bundle',
		'style' => 'file:./style.css',
		'render' => 'file:./render.php',
	),
	'pricing-table' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'shadcn-blocks/pricing-table',
		'version' => '0.9.0',
		'title' => 'Pricing Table',
		'category' => 'shadcn-blocks',
		'icon' => 'money-alt',
		'description' => 'SaaS pricing cards with optional Monthly/Annual billing toggle, highlighted tier badge, feature checkmarks, and CTA buttons.',
		'keywords' => array('pricing', 'plans', 'saas', 'tiers', 'shadcn'),
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'align' => array('wide', 'full'),
			'spacing' => array(
				'margin' => true,
				'padding' => true,
				'blockGap' => true,
			),
			'color' => array(
				'background' => true,
				'text' => true,
				'link' => true,
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true,
			),
		),
		'attributes' => array(
			'showBillingToggle' => array(
				'type' => 'boolean',
				'default' => true,
			),
			'monthlyLabel' => array(
				'type' => 'string',
				'default' => 'Monthly',
			),
			'annualLabel' => array(
				'type' => 'string',
				'default' => 'Annual',
			),
			'annualBadge' => array(
				'type' => 'string',
				'default' => 'Save 20%',
			),
			'plans' => array(
				'type' => 'array',
				'default' => array(array(
						'name' => 'Starter',
						'description' => 'For personal sites and quick launches.',
						'monthlyPrice' => '$0',
						'annualPrice' => '$0',
						'monthlyPeriod' => '/mo',
						'annualPeriod' => '/yr',
						'badge' => '',
						'featured' => false,
						'features' => '60 Gutenberg blocks
8 Shadcn structural styles
Zero frontend React',
						'ctaLabel' => 'Get Started',
						'ctaUrl' => '#',
					), array(
						'name' => 'Pro',
						'description' => 'For agencies and high-converting stores.',
						'monthlyPrice' => '$29',
						'annualPrice' => '$279',
						'monthlyPeriod' => '/mo',
						'annualPeriod' => '/yr',
						'badge' => 'Most Popular',
						'featured' => true,
						'features' => 'Everything in Starter
Dynamic data & ACF bindings
Priority support & updates',
						'ctaLabel' => 'Start Free Trial',
						'ctaUrl' => '#',
					), array(
						'name' => 'Enterprise',
						'description' => 'Custom SLAs and multi-site governance.',
						'monthlyPrice' => '$99',
						'annualPrice' => '$949',
						'monthlyPeriod' => '/mo',
						'annualPeriod' => '/yr',
						'badge' => '',
						'featured' => false,
						'features' => 'Unlimited WordPress sites
Role-based design lock
Dedicated engineering channel',
						'ctaLabel' => 'Contact Sales',
						'ctaUrl' => '#',
					)),
			),
		),
		'editorScript' => 'shadcn-blocks-editor-bundle',
		'render' => 'file:./render.php',
		'style' => 'file:./style.css',
	),
	'progress-bar' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'shadcn-blocks/progress-bar',
		'version' => '0.9.2',
		'title' => 'Progress & Skill Bars',
		'category' => 'shadcn-blocks',
		'icon' => 'chart-bar',
		'description' => 'Zero-JS multi-item horizontal progress and skill bars with semantic color tokens and ARIA progressbar.',
		'keywords' => array('progress', 'bar', 'skill', 'meter', 'percentage'),
		'supports' => array(
			'html' => false,
			'spacing' => array(
				'margin' => true,
				'padding' => true,
			),
		),
		'attributes' => array(
			'variant' => array(
				'type' => 'string',
				'default' => 'primary',
			),
			'showPercent' => array(
				'type' => 'boolean',
				'default' => true,
			),
			'items' => array(
				'type' => 'array',
				'default' => array(array(
						'label' => 'Core Web Vitals (LCP / INP / CLS)',
						'value' => 99,
					), array(
						'label' => 'Accessibility (WCAG 2.2 AA)',
						'value' => 96,
					), array(
						'label' => 'Modular Zero-Payload Architecture',
						'value' => 100,
					)),
			),
		),
		'textdomain' => 'shadcn-blocks',
		'editorScript' => 'shadcn-blocks-editor-bundle',
		'style' => 'file:./style.css',
		'render' => 'file:./render.php',
	),
	'pros-cons' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'shadcn-blocks/pros-cons',
		'version' => '0.9.2',
		'title' => 'Pros & Cons Verdict',
		'category' => 'shadcn-blocks',
		'icon' => 'thumbs-up',
		'description' => 'Zero-JS editorial Pros & Cons review verdict card with score pill, CTA button, and optional Review JSON-LD.',
		'keywords' => array('pros', 'cons', 'review', 'verdict', 'comparison', 'schema'),
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'align' => array('wide'),
			'spacing' => array(
				'margin' => true,
				'padding' => true,
			),
		),
		'attributes' => array(
			'title' => array(
				'type' => 'string',
				'default' => 'Editorial Verdict',
			),
			'verdict' => array(
				'type' => 'string',
				'default' => 'Fast, modular, and zero-bloat for production WordPress sites.',
			),
			'score' => array(
				'type' => 'number',
				'default' => 9.4,
			),
			'pros' => array(
				'type' => 'array',
				'default' => array('Zero frontend React or jQuery runtime', 'Full LTR & RTL logical CSS support', 'Modular per-block CSS/JS loading'),
			),
			'cons' => array(
				'type' => 'array',
				'default' => array('Requires WordPress 6.5+ for full manifest speed'),
			),
			'ctaLabel' => array(
				'type' => 'string',
				'default' => '',
			),
			'ctaUrl' => array(
				'type' => 'string',
				'default' => '',
			),
			'enableSchema' => array(
				'type' => 'boolean',
				'default' => false,
			),
			'itemName' => array(
				'type' => 'string',
				'default' => '',
			),
		),
		'editorScript' => 'shadcn-blocks-editor-bundle',
		'style' => 'file:./style.css',
		'render' => 'file:./render.php',
	),
	'query-grid' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'shadcn-blocks/query-grid',
		'version' => '0.4.0',
		'title' => 'Advanced Query Grid',
		'category' => 'shadcn-blocks',
		'icon' => 'grid-view',
		'description' => 'Zero-JS static post/CPT grid with optional live REST taxonomy filters and Load More pagination.',
		'supports' => array(
			'html' => false,
			'align' => array('wide', 'full'),
			'anchor' => true,
			'spacing' => array(
				'margin' => true,
				'padding' => true,
				'blockGap' => true,
			),
			'color' => array(
				'background' => true,
				'text' => true,
				'link' => true,
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true,
			),
		),
		'attributes' => array(
			'postType' => array(
				'type' => 'string',
				'default' => 'post',
			),
			'taxonomy' => array(
				'type' => 'string',
				'default' => 'category',
			),
			'taxonomy2' => array(
				'type' => 'string',
				'default' => '',
			),
			'showTax2' => array(
				'type' => 'boolean',
				'default' => false,
			),
			'postsPerPage' => array(
				'type' => 'number',
				'default' => 6,
			),
			'columns' => array(
				'type' => 'number',
				'default' => 3,
			),
			'layout' => array(
				'type' => 'string',
				'default' => 'grid',
			),
			'showFilters' => array(
				'type' => 'boolean',
				'default' => true,
			),
			'showSearch' => array(
				'type' => 'boolean',
				'default' => false,
			),
			'showSort' => array(
				'type' => 'boolean',
				'default' => false,
			),
			'showCount' => array(
				'type' => 'boolean',
				'default' => false,
			),
			'showLoadMore' => array(
				'type' => 'boolean',
				'default' => true,
			),
			'showPriceRange' => array(
				'type' => 'boolean',
				'default' => false,
			),
			'showExcerpt' => array(
				'type' => 'boolean',
				'default' => true,
			),
			'showMeta' => array(
				'type' => 'boolean',
				'default' => true,
			),
			'noResultsText' => array(
				'type' => 'string',
				'default' => 'No matching posts found.',
			),
		),
		'editorScript' => 'shadcn-blocks-editor-bundle',
		'render' => 'file:./render.php',
		'style' => 'file:./style.css',
	),
	'questionnaire' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'shadcn-blocks/questionnaire',
		'version' => '0.9.3',
		'title' => 'Questionnaire / Multi-Step Quiz',
		'category' => 'shadcn-blocks',
		'icon' => 'forms',
		'description' => 'Multi-step shadcn Questionnaire with single-choice, multiple-choice, freeform, skippable steps, progress bar, and WP REST form submission.',
		'keywords' => array('questionnaire', 'quiz', 'survey', 'multi-step', 'wizard', 'shadcn'),
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'spacing' => array(
				'margin' => true,
				'padding' => true,
			),
			'color' => array(
				'background' => true,
				'text' => true,
			),
		),
		'attributes' => array(
			'formId' => array(
				'type' => 'string',
				'default' => 'questionnaire-1',
			),
			'submitLabel' => array(
				'type' => 'string',
				'default' => 'Finish & Submit',
			),
			'successMessage' => array(
				'type' => 'string',
				'default' => 'Thanks! Your responses have been saved.',
			),
			'showProgress' => array(
				'type' => 'boolean',
				'default' => true,
			),
			'steps' => array(
				'type' => 'array',
				'default' => array(array(
						'name' => 'goal',
						'title' => 'What are you building with WordPress?',
						'description' => 'Choose the closest fit so we can tailor recommendations.',
						'type' => 'single',
						'options' => 'Marketing & Landing Pages, WooCommerce Store, Documentation & LMS, Editorial / Blog',
						'skippable' => false,
					), array(
						'name' => 'priorities',
						'title' => 'Which priorities matter most?',
						'description' => 'Select all that apply, or skip this step.',
						'type' => 'multi',
						'options' => 'Core Web Vitals (0 KB React), RTL / Multilingual, WooCommerce Conversion, Custom Design Tokens',
						'skippable' => true,
					), array(
						'name' => 'email',
						'title' => 'Where should we send your tailored plan?',
						'description' => 'Optional — leave blank if you prefer not to share.',
						'type' => 'text',
						'placeholder' => 'you@company.com',
						'skippable' => true,
					)),
			),
		),
		'editorScript' => 'shadcn-blocks-editor-bundle',
		'style' => 'file:./style.css',
		'render' => 'file:./render.php',
	),
	'range-slider' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'shadcn-blocks/range-slider',
		'version' => '1.0.0',
		'title' => 'Range Slider',
		'category' => 'shadcn-blocks',
		'icon' => 'leftright',
		'description' => 'Shadcn single or dual-thumb range slider with live value readout and optional WooCommerce price filter integration.',
		'keywords' => array('slider', 'range', 'price', 'filter', 'input', 'min', 'max', 'woocommerce'),
		'textdomain' => 'shadcn-blocks',
		'attributes' => array(
			'label' => array(
				'type' => 'string',
				'default' => 'Price Range',
			),
			'description' => array(
				'type' => 'string',
				'default' => '',
			),
			'mode' => array(
				'type' => 'string',
				'default' => 'single',
				'enum' => array('single', 'range'),
			),
			'min' => array(
				'type' => 'number',
				'default' => 0,
			),
			'max' => array(
				'type' => 'number',
				'default' => 100,
			),
			'step' => array(
				'type' => 'number',
				'default' => 1,
			),
			'value' => array(
				'type' => 'number',
				'default' => 50,
			),
			'valueMax' => array(
				'type' => 'number',
				'default' => 80,
			),
			'prefix' => array(
				'type' => 'string',
				'default' => '',
			),
			'suffix' => array(
				'type' => 'string',
				'default' => '',
			),
			'fieldName' => array(
				'type' => 'string',
				'default' => 'range_value',
			),
			'wcPriceFilter' => array(
				'type' => 'boolean',
				'default' => false,
			),
			'applyLabel' => array(
				'type' => 'string',
				'default' => 'Apply Filter',
			),
		),
		'supports' => array(
			'html' => false,
			'spacing' => array(
				'margin' => true,
				'padding' => true,
			),
		),
		'editorScript' => 'shadcn-blocks-editor-bundle',
		'style' => 'file:./style.css',
		'render' => 'file:./render.php',
	),
	'reading-progress' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'shadcn-blocks/reading-progress',
		'version' => '0.9.0',
		'title' => 'Reading Progress Bar',
		'category' => 'shadcn-blocks',
		'icon' => 'minus',
		'description' => 'Zero-JS scroll-driven reading progress bar using native CSS animation-timeline: scroll().',
		'keywords' => array('reading', 'progress', 'scroll', 'bar', 'shadcn'),
		'supports' => array(
			'html' => false,
			'anchor' => true,
		),
		'attributes' => array(
			'height' => array(
				'type' => 'number',
				'default' => 3,
			),
			'position' => array(
				'type' => 'string',
				'default' => 'top',
			),
		),
		'editorScript' => 'shadcn-blocks-editor-bundle',
		'render' => 'file:./render.php',
		'style' => 'file:./style.css',
	),
	'reading-time' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'shadcn-blocks/reading-time',
		'version' => '0.9.2',
		'title' => 'Post Meta & Reading Time',
		'category' => 'shadcn-blocks',
		'icon' => 'clock',
		'description' => 'Zero-JS dynamic WordPress post metadata bar showing estimated reading time, word count, date, and primary category.',
		'keywords' => array('reading time', 'post meta', 'word count', 'date', 'byline'),
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'spacing' => array(
				'margin' => true,
				'padding' => true,
			),
		),
		'attributes' => array(
			'wpm' => array(
				'type' => 'number',
				'default' => 220,
			),
			'showWords' => array(
				'type' => 'boolean',
				'default' => true,
			),
			'showDate' => array(
				'type' => 'boolean',
				'default' => true,
			),
			'showUpdated' => array(
				'type' => 'boolean',
				'default' => false,
			),
			'showCategory' => array(
				'type' => 'boolean',
				'default' => true,
			),
		),
		'editorScript' => 'shadcn-blocks-editor-bundle',
		'style' => 'file:./style.css',
		'render' => 'file:./render.php',
	),
	'register-form' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'shadcn-blocks/register-form',
		'version' => '0.6.0',
		'title' => 'Registration Form',
		'category' => 'shadcn-blocks',
		'icon' => 'admin-users',
		'description' => 'Front-end WordPress user registration card with honeypot, nonce, auto-login, and subscriber role guard.',
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'spacing' => array(
				'margin' => true,
				'padding' => true,
			),
			'color' => array(
				'background' => true,
				'text' => true,
				'link' => true,
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true,
			),
		),
		'attributes' => array(
			'title' => array(
				'type' => 'string',
				'default' => 'Create an account',
			),
			'subtitle' => array(
				'type' => 'string',
				'default' => 'Enter your details below to register.',
			),
			'submitLabel' => array(
				'type' => 'string',
				'default' => 'Create Account',
			),
			'autoLogin' => array(
				'type' => 'boolean',
				'default' => true,
			),
			'redirectUrl' => array(
				'type' => 'string',
				'default' => '',
			),
		),
		'editorScript' => 'shadcn-blocks-editor-bundle',
		'render' => 'file:./render.php',
	),
	'row' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'shadcn-blocks/row',
		'version' => '0.2.0',
		'title' => 'Multi-Column Row',
		'category' => 'shadcn-blocks',
		'icon' => 'columns',
		'description' => 'Zero-JS responsive CSS Grid row with custom column ratios and mobile stacking order.',
		'supports' => array(
			'html' => false,
			'align' => array('wide', 'full'),
			'anchor' => true,
			'spacing' => array(
				'margin' => true,
				'padding' => true,
				'blockGap' => true,
			),
			'color' => array(
				'background' => true,
				'text' => true,
				'link' => true,
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true,
			),
		),
		'attributes' => array(
			'ratio' => array(
				'type' => 'string',
				'default' => 'equal-2',
			),
			'tabletCols' => array(
				'type' => 'number',
				'default' => 2,
			),
			'mobileCols' => array(
				'type' => 'number',
				'default' => 1,
			),
			'gap' => array(
				'type' => 'string',
				'default' => '1.5rem',
			),
			'alignItems' => array(
				'type' => 'string',
				'default' => 'stretch',
			),
			'reverseMobile' => array(
				'type' => 'boolean',
				'default' => false,
			),
		),
		'editorScript' => 'shadcn-blocks-editor-bundle',
		'render' => 'file:./render.php',
		'style' => 'file:./style.css',
	),
	'scroll-area' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'shadcn-blocks/scroll-area',
		'version' => '0.9.3',
		'title' => 'Scroll Area',
		'category' => 'shadcn-blocks',
		'icon' => 'scroll',
		'description' => 'Zero-JS styled vertical or horizontal scrollable container with thin Shadcn scrollbars and optional edge fade.',
		'keywords' => array('scroll', 'scroll area', 'overflow', 'pane', 'shadcn'),
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'spacing' => array(
				'margin' => true,
				'padding' => true,
			),
			'color' => array(
				'background' => true,
				'text' => true,
			),
		),
		'attributes' => array(
			'orientation' => array(
				'type' => 'string',
				'default' => 'vertical',
			),
			'maxHeight' => array(
				'type' => 'number',
				'default' => 320,
			),
			'bordered' => array(
				'type' => 'boolean',
				'default' => true,
			),
			'edgeFade' => array(
				'type' => 'boolean',
				'default' => true,
			),
			'label' => array(
				'type' => 'string',
				'default' => 'Scrollable content',
			),
		),
		'editorScript' => 'shadcn-blocks-editor-bundle',
		'style' => 'file:./style.css',
		'render' => 'file:./render.php',
	),
	'search' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'shadcn-blocks/search',
		'version' => '0.4.0',
		'title' => 'Command Search & Input Group',
		'category' => 'shadcn-blocks',
		'icon' => 'search',
		'description' => 'Shadcn Input Group inline live search (with optional scope filter) or Cmd+K command palette querying WordPress REST search.',
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'spacing' => array(
				'margin' => true,
				'padding' => true,
			),
			'color' => array(
				'background' => true,
				'text' => true,
				'link' => true,
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true,
			),
		),
		'attributes' => array(
			'mode' => array(
				'type' => 'string',
				'default' => 'command',
			),
			'placeholder' => array(
				'type' => 'string',
				'default' => 'Search documentation, posts...',
			),
			'buttonLabel' => array(
				'type' => 'string',
				'default' => 'Search...',
			),
			'showScope' => array(
				'type' => 'boolean',
				'default' => false,
			),
			'showShortcut' => array(
				'type' => 'boolean',
				'default' => true,
			),
			'submitLabel' => array(
				'type' => 'string',
				'default' => '',
			),
		),
		'editorScript' => 'shadcn-blocks-editor-bundle',
		'render' => 'file:./render.php',
		'style' => 'file:./style.css',
	),
	'section' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'shadcn-blocks/section',
		'version' => '0.2.0',
		'title' => 'Section / Container',
		'category' => 'shadcn-blocks',
		'icon' => 'align-wide',
		'description' => 'Zero-JS Shadcn container with max-width, semantic surface, sticky mode, background overlay, and clickable link.',
		'supports' => array(
			'html' => false,
			'align' => array('wide', 'full'),
			'anchor' => true,
			'spacing' => array(
				'margin' => true,
				'padding' => true,
				'blockGap' => true,
			),
			'color' => array(
				'background' => true,
				'text' => true,
				'link' => true,
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true,
			),
		),
		'attributes' => array(
			'maxWidth' => array(
				'type' => 'string',
				'default' => 'wide',
			),
			'surface' => array(
				'type' => 'string',
				'default' => 'transparent',
			),
			'padding' => array(
				'type' => 'string',
				'default' => 'md',
			),
			'sticky' => array(
				'type' => 'boolean',
				'default' => false,
			),
			'stickyOffset' => array(
				'type' => 'number',
				'default' => 0,
			),
			'clickableUrl' => array(
				'type' => 'string',
				'default' => '',
			),
			'bgImage' => array(
				'type' => 'string',
				'default' => '',
			),
			'overlayOpacity' => array(
				'type' => 'number',
				'default' => 50,
			),
		),
		'editorScript' => 'shadcn-blocks-editor-bundle',
		'render' => 'file:./render.php',
		'style' => 'file:./style.css',
	),
	'shape-divider' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'shadcn-blocks/shape-divider',
		'version' => '0.2.0',
		'title' => 'SVG Shape Divider',
		'category' => 'shadcn-blocks',
		'icon' => 'chart-area',
		'description' => 'Zero-JS multi-layer SVG section transition divider with semantic token colors.',
		'supports' => array(
			'html' => false,
			'align' => array('wide', 'full'),
			'anchor' => true,
			'spacing' => array(
				'margin' => true,
				'padding' => true,
			),
		),
		'attributes' => array(
			'shape' => array(
				'type' => 'string',
				'default' => 'wave',
			),
			'layers' => array(
				'type' => 'number',
				'default' => 2,
			),
			'height' => array(
				'type' => 'number',
				'default' => 72,
			),
			'colorToken' => array(
				'type' => 'string',
				'default' => 'muted',
			),
			'flipX' => array(
				'type' => 'boolean',
				'default' => false,
			),
			'flipY' => array(
				'type' => 'boolean',
				'default' => false,
			),
		),
		'editorScript' => 'shadcn-blocks-editor-bundle',
		'render' => 'file:./render.php',
		'style' => 'file:./style.css',
	),
	'show-more' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'shadcn-blocks/show-more',
		'version' => '0.3.0',
		'title' => 'Show More / Expand',
		'category' => 'shadcn-blocks',
		'icon' => 'arrow-down-alt2',
		'description' => 'Collapsible content area with optional fade gradient and accessible expand/collapse button.',
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'spacing' => array(
				'margin' => true,
				'padding' => true,
			),
			'color' => array(
				'background' => true,
				'text' => true,
				'link' => true,
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true,
			),
		),
		'attributes' => array(
			'collapsedHeight' => array(
				'type' => 'number',
				'default' => 160,
			),
			'moreLabel' => array(
				'type' => 'string',
				'default' => 'Show more',
			),
			'lessLabel' => array(
				'type' => 'string',
				'default' => 'Show less',
			),
			'fadeMask' => array(
				'type' => 'boolean',
				'default' => true,
			),
		),
		'editorScript' => 'shadcn-blocks-editor-bundle',
		'render' => 'file:./render.php',
		'style' => 'file:./style.css',
	),
	'sidebar' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'shadcn-blocks/sidebar',
		'version' => '0.9.3',
		'title' => 'Sidebar Navigation',
		'category' => 'shadcn-blocks',
		'icon' => 'align-pull-left',
		'description' => 'Collapsible shadcn Sidebar navigation for docs, LMS courses, and account hubs with sticky rail and mobile drawer.',
		'keywords' => array('sidebar', 'docs', 'navigation', 'menu', 'lms', 'shadcn'),
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'align' => array('wide', 'full'),
			'spacing' => array(
				'margin' => true,
				'padding' => true,
			),
		),
		'attributes' => array(
			'title' => array(
				'type' => 'string',
				'default' => 'Documentation',
			),
			'side' => array(
				'type' => 'string',
				'default' => 'start',
			),
			'collapsible' => array(
				'type' => 'boolean',
				'default' => true,
			),
			'sticky' => array(
				'type' => 'boolean',
				'default' => true,
			),
			'mobileLabel' => array(
				'type' => 'string',
				'default' => 'Menu',
			),
			'groups' => array(
				'type' => 'array',
				'default' => array(array(
						'heading' => 'Getting Started',
						'open' => true,
						'links' => array(array(
								'label' => 'Introduction',
								'url' => '#intro',
								'badge' => '',
								'active' => true,
							), array(
								'label' => 'Installation',
								'url' => '#install',
								'badge' => 'New',
								'active' => false,
							), array(
								'label' => 'Theming & Styles',
								'url' => '#theming',
								'badge' => '',
								'active' => false,
							)),
					), array(
						'heading' => 'Components',
						'open' => true,
						'links' => array(array(
								'label' => 'Accordion',
								'url' => '#accordion',
								'badge' => '',
								'active' => false,
							), array(
								'label' => 'Form Builder',
								'url' => '#form',
								'badge' => '',
								'active' => false,
							)),
					)),
			),
		),
		'editorScript' => 'shadcn-blocks-editor-bundle',
		'style' => 'file:./style.css',
		'render' => 'file:./render.php',
	),
	'skeleton' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'shadcn-blocks/skeleton',
		'version' => '0.8.0',
		'title' => 'Skeleton',
		'category' => 'shadcn-blocks',
		'icon' => 'editor-removeformatting',
		'description' => 'Accessible loading placeholder primitive (text, card, avatar, or table rows).',
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'spacing' => array(
				'margin' => true,
				'padding' => true,
			),
		),
		'attributes' => array(
			'variant' => array(
				'type' => 'string',
				'default' => 'card',
			),
			'lines' => array(
				'type' => 'number',
				'default' => 3,
			),
			'animation' => array(
				'type' => 'string',
				'default' => 'pulse',
			),
			'columns' => array(
				'type' => 'number',
				'default' => 1,
			),
		),
		'editorScript' => 'shadcn-blocks-editor-bundle',
		'render' => 'file:./render.php',
		'style' => 'file:./style.css',
	),
	'slider' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'shadcn-blocks/slider',
		'version' => '0.3.0',
		'title' => 'Carousel / Content Slider',
		'category' => 'shadcn-blocks',
		'icon' => 'slides',
		'description' => 'Accessible InnerBlocks slider with responsive slides-per-view, RTL arrows, swipe, and autoplay.',
		'supports' => array(
			'html' => false,
			'align' => array('wide', 'full'),
			'anchor' => true,
			'spacing' => array(
				'margin' => true,
				'padding' => true,
				'blockGap' => true,
			),
			'color' => array(
				'background' => true,
				'text' => true,
				'link' => true,
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true,
			),
		),
		'attributes' => array(
			'slidesPerView' => array(
				'type' => 'number',
				'default' => 1,
			),
			'gap' => array(
				'type' => 'string',
				'default' => '1rem',
			),
			'loop' => array(
				'type' => 'boolean',
				'default' => true,
			),
			'autoplayMs' => array(
				'type' => 'number',
				'default' => 0,
			),
			'showDots' => array(
				'type' => 'boolean',
				'default' => true,
			),
			'showArrows' => array(
				'type' => 'boolean',
				'default' => true,
			),
			'showCounter' => array(
				'type' => 'boolean',
				'default' => false,
			),
			'arrowPosition' => array(
				'type' => 'string',
				'default' => 'bottom',
			),
		),
		'editorScript' => 'shadcn-blocks-editor-bundle',
		'render' => 'file:./render.php',
		'style' => 'file:./style.css',
		'keywords' => array('carousel', 'slider', 'slides'),
	),
	'social-links' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'shadcn-blocks/social-links',
		'version' => '0.9.2',
		'title' => 'Social Profile Links',
		'category' => 'shadcn-blocks',
		'icon' => 'share',
		'description' => 'Zero-JS Global & Persian social profile SVG links (X, Telegram, WhatsApp, Instagram, Bale, Eitaa, Aparat, Rubika, Soroush+, Gap, iGap, Virgool, etc.) synced with Customizer + Google Preferred Sources.',
		'keywords' => array('social', 'social icons', 'profiles', 'follow', 'links', 'bale', 'eitaa', 'aparat', 'rubika', 'telegram', 'google preferred'),
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'spacing' => array(
				'margin' => true,
				'padding' => true,
			),
		),
		'attributes' => array(
			'useCustomizer' => array(
				'type' => 'boolean',
				'default' => false,
			),
			'links' => array(
				'type' => 'array',
				'default' => array(array(
						'network' => 'x',
						'label' => 'X',
						'url' => 'https://x.com',
					), array(
						'network' => 'linkedin',
						'label' => 'LinkedIn',
						'url' => 'https://linkedin.com',
					), array(
						'network' => 'github',
						'label' => 'GitHub',
						'url' => 'https://github.com',
					)),
			),
			'variant' => array(
				'type' => 'string',
				'default' => 'outline',
			),
			'iconSize' => array(
				'type' => 'number',
				'default' => 18,
			),
			'showLabels' => array(
				'type' => 'boolean',
				'default' => false,
			),
			'align' => array(
				'type' => 'string',
				'default' => 'start',
			),
			'showGooglePreferred' => array(
				'type' => 'boolean',
				'default' => false,
			),
			'googlePreferredUrl' => array(
				'type' => 'string',
				'default' => '',
			),
			'googlePreferredLabel' => array(
				'type' => 'string',
				'default' => '',
			),
		),
		'editorScript' => 'shadcn-blocks-editor-bundle',
		'style' => 'file:./style.css',
		'render' => 'file:./render.php',
	),
	'social-share' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'shadcn-blocks/social-share',
		'version' => '0.9.2',
		'title' => 'Social Share',
		'category' => 'shadcn-blocks',
		'icon' => 'share',
		'description' => 'Zero-tracking native share bar with inline SVGs for Global & Persian networks (X, Telegram, WhatsApp, Bale, Eitaa, Rubika, Soroush+, LinkedIn, Facebook, Reddit, Email), Copy Link, and Google Preferred Sources.',
		'keywords' => array('share', 'social share', 'telegram', 'bale', 'eitaa', 'rubika', 'whatsapp', 'google preferred'),
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'spacing' => array(
				'margin' => true,
				'padding' => true,
			),
			'color' => array(
				'background' => true,
				'text' => true,
				'link' => true,
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true,
			),
		),
		'attributes' => array(
			'label' => array(
				'type' => 'string',
				'default' => 'Share:',
			),
			'networks' => array(
				'type' => 'string',
				'default' => 'x,telegram,whatsapp,bale,eitaa,linkedin,email',
			),
			'variant' => array(
				'type' => 'string',
				'default' => 'outline',
			),
			'iconSize' => array(
				'type' => 'number',
				'default' => 16,
			),
			'showLabels' => array(
				'type' => 'boolean',
				'default' => true,
			),
			'align' => array(
				'type' => 'string',
				'default' => 'start',
			),
			'showCopy' => array(
				'type' => 'boolean',
				'default' => true,
			),
			'showGooglePreferred' => array(
				'type' => 'boolean',
				'default' => false,
			),
			'googlePreferredUrl' => array(
				'type' => 'string',
				'default' => '',
			),
			'googlePreferredLabel' => array(
				'type' => 'string',
				'default' => '',
			),
			'showNativeShare' => array(
				'type' => 'boolean',
				'default' => false,
			),
			'showPrint' => array(
				'type' => 'boolean',
				'default' => false,
			),
		),
		'editorScript' => 'shadcn-blocks-editor-bundle',
		'style' => 'file:./style.css',
		'render' => 'file:./render.php',
	),
	'spacer' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'shadcn-blocks/spacer',
		'version' => '0.2.0',
		'title' => 'Responsive Spacer',
		'category' => 'shadcn-blocks',
		'icon' => 'image-flip-vertical',
		'description' => 'Zero-JS per-device vertical spacing block with optional hairline divider.',
		'supports' => array(
			'html' => false,
			'anchor' => true,
		),
		'attributes' => array(
			'desktopHeight' => array(
				'type' => 'number',
				'default' => 48,
			),
			'tabletHeight' => array(
				'type' => 'number',
				'default' => 36,
			),
			'mobileHeight' => array(
				'type' => 'number',
				'default' => 24,
			),
			'showDivider' => array(
				'type' => 'boolean',
				'default' => false,
			),
		),
		'editorScript' => 'shadcn-blocks-editor-bundle',
		'render' => 'file:./render.php',
		'style' => 'file:./style.css',
	),
	'spinner' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'shadcn-blocks/spinner',
		'version' => '1.0.0',
		'title' => 'Spinner',
		'category' => 'shadcn-blocks',
		'icon' => 'update',
		'description' => 'Zero-JS accessible shadcn loading spinner with size, label, and inline or badge layout variants.',
		'keywords' => array('spinner', 'loading', 'loader', 'progress', 'status', 'indicator'),
		'textdomain' => 'shadcn-blocks',
		'attributes' => array(
			'size' => array(
				'type' => 'string',
				'default' => 'md',
				'enum' => array('sm', 'md', 'lg', 'xl'),
			),
			'label' => array(
				'type' => 'string',
				'default' => 'Loading...',
			),
			'showLabel' => array(
				'type' => 'boolean',
				'default' => true,
			),
			'variant' => array(
				'type' => 'string',
				'default' => 'inline',
				'enum' => array('inline', 'badge', 'card'),
			),
			'align' => array(
				'type' => 'string',
				'default' => 'start',
				'enum' => array('start', 'center', 'end'),
			),
		),
		'supports' => array(
			'html' => false,
			'spacing' => array(
				'margin' => true,
			),
		),
		'editorScript' => 'shadcn-blocks-editor-bundle',
		'style' => 'file:./style.css',
		'render' => 'file:./render.php',
	),
	'split-content' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'shadcn-blocks/split-content',
		'version' => '0.2.0',
		'title' => 'Split Content',
		'category' => 'shadcn-blocks',
		'icon' => 'align-pull-left',
		'description' => 'Zero-JS two-panel aligned media and nested content block.',
		'supports' => array(
			'html' => false,
			'align' => array('wide', 'full'),
			'anchor' => true,
			'spacing' => array(
				'margin' => true,
				'padding' => true,
				'blockGap' => true,
			),
			'color' => array(
				'background' => true,
				'text' => true,
				'link' => true,
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true,
			),
		),
		'attributes' => array(
			'mediaPosition' => array(
				'type' => 'string',
				'default' => 'start',
			),
			'mediaUrl' => array(
				'type' => 'string',
				'default' => '',
			),
			'mediaAlt' => array(
				'type' => 'string',
				'default' => '',
			),
			'aspectRatio' => array(
				'type' => 'string',
				'default' => '4/3',
			),
			'mobileMediaFirst' => array(
				'type' => 'boolean',
				'default' => true,
			),
			'isLcp' => array(
				'type' => 'boolean',
				'default' => false,
			),
		),
		'editorScript' => 'shadcn-blocks-editor-bundle',
		'render' => 'file:./render.php',
		'style' => 'file:./style.css',
	),
	'star-rating' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'shadcn-blocks/star-rating',
		'version' => '0.9.2',
		'title' => 'Star Rating & Trust Score',
		'category' => 'shadcn-blocks',
		'icon' => 'star-filled',
		'description' => 'Zero-JS fractional SVG star rating badge with review count and optional AggregateRating JSON-LD schema.',
		'keywords' => array('rating', 'stars', 'review', 'score', 'trust'),
		'supports' => array(
			'html' => false,
			'align' => array('left', 'center', 'right'),
			'spacing' => array(
				'margin' => true,
				'padding' => true,
			),
		),
		'attributes' => array(
			'rating' => array(
				'type' => 'number',
				'default' => 4.9,
			),
			'maxStars' => array(
				'type' => 'number',
				'default' => 5,
			),
			'reviewCount' => array(
				'type' => 'number',
				'default' => 248,
			),
			'label' => array(
				'type' => 'string',
				'default' => 'Rated 4.9/5 from 248 verified reviews',
			),
			'itemName' => array(
				'type' => 'string',
				'default' => '',
			),
			'enableSchema' => array(
				'type' => 'boolean',
				'default' => false,
			),
			'size' => array(
				'type' => 'string',
				'default' => 'md',
			),
		),
		'textdomain' => 'shadcn-blocks',
		'editorScript' => 'shadcn-blocks-editor-bundle',
		'style' => 'file:./style.css',
		'render' => 'file:./render.php',
	),
	'steps' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'shadcn-blocks/steps',
		'version' => '0.5.0',
		'title' => 'Numbered Steps',
		'category' => 'shadcn-blocks',
		'icon' => 'editor-ol',
		'description' => 'Zero-JS horizontal or vertical numbered process steps and onboarding stepper.',
		'supports' => array(
			'html' => false,
			'align' => array('wide', 'full'),
			'anchor' => true,
			'spacing' => array(
				'margin' => true,
				'padding' => true,
				'blockGap' => true,
			),
			'color' => array(
				'background' => true,
				'text' => true,
				'link' => true,
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true,
			),
		),
		'attributes' => array(
			'layout' => array(
				'type' => 'string',
				'default' => 'horizontal',
			),
			'items' => array(
				'type' => 'array',
				'default' => array(array(
						'number' => '01',
						'badge' => 'Install',
						'title' => 'Activate Plugin',
						'description' => 'Works alongside Shadcn theme or any WordPress block theme.',
					), array(
						'number' => '02',
						'badge' => 'Style',
						'title' => 'Pick Shadcn Style',
						'description' => 'Choose Vega, Nova, Maia, Lyra, Mira, or Luma globally or per block.',
					), array(
						'number' => '03',
						'badge' => 'Ship',
						'title' => 'Fast & Lightweight',
						'description' => 'Zero React frontend runtime and deferred vanilla JS.',
					)),
			),
		),
		'editorScript' => 'shadcn-blocks-editor-bundle',
		'render' => 'file:./render.php',
		'style' => 'file:./style.css',
	),
	'table-of-contents' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'shadcn-blocks/table-of-contents',
		'version' => '0.3.0',
		'title' => 'Table of Contents',
		'category' => 'shadcn-blocks',
		'icon' => 'list-view',
		'description' => 'Server-parsed H2-H4 heading outline with automatic anchor IDs and optional scrollspy.',
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'spacing' => array(
				'margin' => true,
				'padding' => true,
			),
			'color' => array(
				'background' => true,
				'text' => true,
				'link' => true,
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true,
			),
		),
		'attributes' => array(
			'title' => array(
				'type' => 'string',
				'default' => 'On This Page',
			),
			'maxDepth' => array(
				'type' => 'number',
				'default' => 3,
			),
			'defaultOpen' => array(
				'type' => 'boolean',
				'default' => true,
			),
			'scrollspy' => array(
				'type' => 'boolean',
				'default' => true,
			),
		),
		'editorScript' => 'shadcn-blocks-editor-bundle',
		'render' => 'file:./render.php',
		'style' => 'file:./style.css',
	),
	'tabs' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'shadcn-blocks/tabs',
		'version' => '0.9.0',
		'title' => 'Tabs',
		'category' => 'shadcn-blocks',
		'icon' => 'table-row-before',
		'description' => 'Accessible shadcn/ui tabs with keyboard navigation, RTL arrow support, and optional URL hash sync.',
		'keywords' => array('tabs', 'switcher', 'panels', 'shadcn'),
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'align' => array('wide', 'full'),
			'spacing' => array(
				'margin' => true,
				'padding' => true,
			),
			'color' => array(
				'background' => true,
				'text' => true,
				'link' => true,
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true,
			),
		),
		'styles' => array(array(
				'name' => 'default',
				'label' => 'Segmented Pill',
				'isDefault' => true,
			), array(
				'name' => 'underline',
				'label' => 'Underline',
			), array(
				'name' => 'vertical',
				'label' => 'Vertical',
			)),
		'attributes' => array(
			'syncHash' => array(
				'type' => 'boolean',
				'default' => false,
			),
			'items' => array(
				'type' => 'array',
				'default' => array(array(
						'label' => 'Overview',
						'slug' => 'overview',
						'content' => 'Clean server-rendered tabs styled with Shadcn WP tokens.',
					), array(
						'label' => 'Features',
						'slug' => 'features',
						'content' => 'Full keyboard navigation with ArrowLeft, ArrowRight, Home, and End.',
					), array(
						'label' => 'Specs',
						'slug' => 'specs',
						'content' => 'Zero React on the frontend and native RTL support.',
					)),
			),
		),
		'editorScript' => 'shadcn-blocks-editor-bundle',
		'render' => 'file:./render.php',
		'style' => 'file:./style.css',
	),
	'team-member' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'shadcn-blocks/team-member',
		'version' => '0.3.1',
		'title' => 'Team / Author Profile',
		'category' => 'shadcn-blocks',
		'icon' => 'admin-users',
		'description' => 'Zero-JS team member or dynamic post author bio card with inline SVG social links.',
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'spacing' => array(
				'margin' => true,
				'padding' => true,
			),
			'color' => array(
				'background' => true,
				'text' => true,
				'link' => true,
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true,
			),
		),
		'attributes' => array(
			'authorMode' => array(
				'type' => 'boolean',
				'default' => false,
			),
			'name' => array(
				'type' => 'string',
				'default' => 'Ali Bakhtiari',
			),
			'role' => array(
				'type' => 'string',
				'default' => 'Design Systems Lead',
			),
			'bio' => array(
				'type' => 'string',
				'default' => 'Building zero-bloat WordPress experiences with Shadcn and logical CSS.',
			),
			'avatarUrl' => array(
				'type' => 'string',
				'default' => '',
			),
			'githubUrl' => array(
				'type' => 'string',
				'default' => '',
			),
			'twitterUrl' => array(
				'type' => 'string',
				'default' => '',
			),
			'linkedinUrl' => array(
				'type' => 'string',
				'default' => '',
			),
			'telegramUrl' => array(
				'type' => 'string',
				'default' => '',
			),
			'instagramUrl' => array(
				'type' => 'string',
				'default' => '',
			),
			'baleUrl' => array(
				'type' => 'string',
				'default' => '',
			),
			'eitaaUrl' => array(
				'type' => 'string',
				'default' => '',
			),
			'websiteUrl' => array(
				'type' => 'string',
				'default' => '',
			),
			'emailUrl' => array(
				'type' => 'string',
				'default' => '',
			),
		),
		'editorScript' => 'shadcn-blocks-editor-bundle',
		'render' => 'file:./render.php',
	),
	'testimonial' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'shadcn-blocks/testimonial',
		'version' => '0.3.0',
		'title' => 'Testimonials',
		'category' => 'shadcn-blocks',
		'icon' => 'format-status',
		'description' => 'Zero-JS customer reviews grid or scroller with inline SVG star ratings and avatars.',
		'supports' => array(
			'html' => false,
			'align' => array('wide', 'full'),
			'anchor' => true,
			'spacing' => array(
				'margin' => true,
				'padding' => true,
				'blockGap' => true,
			),
			'color' => array(
				'background' => true,
				'text' => true,
				'link' => true,
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true,
			),
		),
		'attributes' => array(
			'items' => array(
				'type' => 'array',
				'default' => array(array(
						'quote' => 'Switching to Shadcn gave us 100/100 mobile Lighthouse scores overnight.',
						'author' => 'Maya Lin',
						'role' => 'CTO, Vercelio',
						'avatarUrl' => '',
						'rating' => 5,
					), array(
						'quote' => 'The 6 shadcn styles let us pivot from dense admin UI to spacious landing pages in one click.',
						'author' => 'David Park',
						'role' => 'Lead Designer',
						'avatarUrl' => '',
						'rating' => 5,
					)),
			),
			'layout' => array(
				'type' => 'string',
				'default' => 'grid',
			),
			'columns' => array(
				'type' => 'number',
				'default' => 2,
			),
		),
		'editorScript' => 'shadcn-blocks-editor-bundle',
		'render' => 'file:./render.php',
		'styles' => array(array(
				'name' => 'default',
				'label' => 'Card Grid',
				'isDefault' => true,
			), array(
				'name' => 'editorial',
				'label' => 'Editorial Quote',
			), array(
				'name' => 'compact',
				'label' => 'Compact Strip',
			)),
	),
	'timeline' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'shadcn-blocks/timeline',
		'version' => '0.4.0',
		'title' => 'Vertical Timeline',
		'category' => 'shadcn-blocks',
		'icon' => 'backup',
		'description' => 'Zero-JS chronological vertical timeline with dates, badges, and milestone cards.',
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'spacing' => array(
				'margin' => true,
				'padding' => true,
				'blockGap' => true,
			),
			'color' => array(
				'background' => true,
				'text' => true,
				'link' => true,
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true,
			),
		),
		'attributes' => array(
			'items' => array(
				'type' => 'array',
				'default' => array(array(
						'date' => 'v0.1.0',
						'badge' => 'Foundation',
						'title' => 'Core Engine & 6 Shadcn Styles',
						'description' => 'Released Vega, Nova, Maia, Lyra, Mira, and Luma structural styles with JIT CSS.',
					), array(
						'date' => 'v0.4.0',
						'badge' => 'Complete',
						'title' => '30 Zero-React Blocks & Abilities API',
						'description' => 'Full Gutenberg suite with WP 7.2 Abilities, MCP JSON-RPC, and WP-CLI.',
					)),
			),
		),
		'editorScript' => 'shadcn-blocks-editor-bundle',
		'render' => 'file:./render.php',
		'style' => 'file:./style.css',
	),
	'toast' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'shadcn-blocks/toast',
		'version' => '0.3.0',
		'title' => 'Toast / Notification',
		'category' => 'shadcn-blocks',
		'icon' => 'bell',
		'description' => 'Dismissible semantic toast notification triggered on click or page load.',
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'spacing' => array(
				'margin' => true,
				'padding' => true,
			),
			'color' => array(
				'background' => true,
				'text' => true,
				'link' => true,
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true,
			),
		),
		'attributes' => array(
			'triggerLabel' => array(
				'type' => 'string',
				'default' => 'Show Toast',
			),
			'title' => array(
				'type' => 'string',
				'default' => 'Saved to library',
			),
			'description' => array(
				'type' => 'string',
				'default' => 'Your Shadcn component changes are live.',
			),
			'position' => array(
				'type' => 'string',
				'default' => 'bottom-end',
			),
			'durationMs' => array(
				'type' => 'number',
				'default' => 4500,
			),
			'autoShow' => array(
				'type' => 'boolean',
				'default' => false,
			),
		),
		'editorScript' => 'shadcn-blocks-editor-bundle',
		'render' => 'file:./render.php',
		'style' => 'file:./style.css',
	),
	'toggle-group' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'shadcn-blocks/toggle-group',
		'version' => '0.6.0',
		'title' => 'Toggle Group',
		'category' => 'shadcn-blocks',
		'icon' => 'button',
		'description' => 'Single or multi-select shadcn Toggle Group buttons with optional panel switching.',
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'spacing' => array(
				'margin' => true,
				'padding' => true,
			),
			'color' => array(
				'background' => true,
				'text' => true,
				'link' => true,
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true,
			),
		),
		'attributes' => array(
			'multi' => array(
				'type' => 'boolean',
				'default' => false,
			),
			'showPanels' => array(
				'type' => 'boolean',
				'default' => true,
			),
			'items' => array(
				'type' => 'array',
				'default' => array(array(
						'label' => 'Monthly',
						'content' => 'Billed monthly with instant cancellation.',
					), array(
						'label' => 'Yearly',
						'content' => 'Save 20% with annual billing.',
					), array(
						'label' => 'Lifetime',
						'content' => 'One-time license with lifetime updates.',
					)),
			),
		),
		'editorScript' => 'shadcn-blocks-editor-bundle',
		'render' => 'file:./render.php',
	),
	'tooltip' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'shadcn-blocks/tooltip',
		'version' => '0.5.0',
		'title' => 'Tooltip',
		'category' => 'shadcn-blocks',
		'icon' => 'editor-help',
		'description' => 'Zero-JS pure-CSS accessible hover & focus tooltip with logical placements.',
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'spacing' => array(
				'margin' => true,
				'padding' => true,
			),
			'color' => array(
				'background' => true,
				'text' => true,
				'link' => true,
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true,
			),
		),
		'attributes' => array(
			'triggerText' => array(
				'type' => 'string',
				'default' => 'Hover for details',
			),
			'tooltipText' => array(
				'type' => 'string',
				'default' => 'Ships 0 KB of frontend JavaScript.',
			),
			'placement' => array(
				'type' => 'string',
				'default' => 'top',
			),
		),
		'editorScript' => 'shadcn-blocks-editor-bundle',
		'render' => 'file:./render.php',
		'style' => 'file:./style.css',
	),
	'trust-badges' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'shadcn-blocks/trust-badges',
		'version' => '0.9.2',
		'title' => 'Trust & Commerce Badges',
		'category' => 'shadcn-blocks',
		'icon' => 'shield',
		'description' => 'Zero-JS lazy-loaded Persian & commerce trust badges (eNamad, Samandehi, ZarinPal, Torob, Emalls, Digikala, Snapp! Pay, Shaparak, Zibal, IDPay, Ecunion) + Google Preferred Sources.',
		'keywords' => array('trust', 'badges', 'enamad', 'samandehi', 'zarinpal', 'torob', 'emalls', 'digikala', 'snapppay', 'shaparak', 'zibal', 'idpay', 'ecunion', 'google preferred', 'اینماد', 'ساماندهی', 'زرین‌پال', 'ترب'),
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'spacing' => array(
				'margin' => true,
				'padding' => true,
			),
		),
		'attributes' => array(
			'useCustomizer' => array(
				'type' => 'boolean',
				'default' => true,
			),
			'badges' => array(
				'type' => 'array',
				'default' => array(array(
						'badge' => 'enamad',
						'label' => '',
						'sub' => '',
						'url' => '',
						'image' => '',
					), array(
						'badge' => 'samandehi',
						'label' => '',
						'sub' => '',
						'url' => '',
						'image' => '',
					), array(
						'badge' => 'zarinpal',
						'label' => '',
						'sub' => '',
						'url' => '',
						'image' => '',
					), array(
						'badge' => 'torob',
						'label' => '',
						'sub' => '',
						'url' => '',
						'image' => '',
					)),
			),
			'layout' => array(
				'type' => 'string',
				'default' => 'cards',
			),
			'align' => array(
				'type' => 'string',
				'default' => 'start',
			),
			'grayscale' => array(
				'type' => 'boolean',
				'default' => false,
			),
			'showSub' => array(
				'type' => 'boolean',
				'default' => true,
			),
			'showGooglePreferred' => array(
				'type' => 'boolean',
				'default' => false,
			),
		),
		'editorScript' => 'shadcn-blocks-editor-bundle',
		'style' => 'file:./style.css',
		'render' => 'file:./render.php',
	),
	'video-popup' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'shadcn-blocks/video-popup',
		'version' => '0.2.0',
		'title' => 'Video Popup',
		'category' => 'shadcn-blocks',
		'icon' => 'format-video',
		'description' => 'Lazy-iframe video poster opening YouTube, Vimeo, or MP4 inside a native dialog lightbox.',
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'spacing' => array(
				'margin' => true,
				'padding' => true,
			),
			'color' => array(
				'background' => true,
				'text' => true,
				'link' => true,
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true,
			),
		),
		'attributes' => array(
			'videoUrl' => array(
				'type' => 'string',
				'default' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
			),
			'posterUrl' => array(
				'type' => 'string',
				'default' => '',
			),
			'aspectRatio' => array(
				'type' => 'string',
				'default' => '16/9',
			),
			'title' => array(
				'type' => 'string',
				'default' => 'Watch Product Demo',
			),
			'enableSchema' => array(
				'type' => 'boolean',
				'default' => false,
			),
		),
		'editorScript' => 'shadcn-blocks-editor-bundle',
		'render' => 'file:./render.php',
		'style' => 'file:./style.css',
	),
	'wc-category-showcase' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'shadcn-blocks/wc-category-showcase',
		'version' => '0.9.2',
		'title' => 'WC Category Showcase',
		'category' => 'shadcn-blocks',
		'icon' => 'category',
		'description' => 'Zero-JS responsive WooCommerce product categories grid with thumbnails, product counts, and Shadcn style variations.',
		'keywords' => array('woocommerce', 'categories', 'taxonomy', 'shop', 'shadcn'),
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'align' => array('wide', 'full'),
			'spacing' => array(
				'margin' => true,
				'padding' => true,
				'blockGap' => true,
			),
			'color' => array(
				'background' => true,
				'text' => true,
				'link' => true,
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true,
			),
		),
		'styles' => array(array(
				'name' => 'default',
				'label' => 'Card Grid',
				'isDefault' => true,
			), array(
				'name' => 'pills',
				'label' => 'Pill Strip',
			)),
		'attributes' => array(
			'columns' => array(
				'type' => 'number',
				'default' => 4,
			),
			'limit' => array(
				'type' => 'number',
				'default' => 8,
			),
			'hideEmpty' => array(
				'type' => 'boolean',
				'default' => true,
			),
			'showCount' => array(
				'type' => 'boolean',
				'default' => true,
			),
			'parentOnly' => array(
				'type' => 'boolean',
				'default' => true,
			),
		),
		'editorScript' => 'shadcn-blocks-editor-bundle',
		'style' => 'file:./style.css',
		'render' => 'file:./render.php',
	),
	'wc-free-shipping-bar' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'shadcn-blocks/wc-free-shipping-bar',
		'version' => '0.9.2',
		'title' => 'WC Free Shipping Progress',
		'category' => 'shadcn-blocks',
		'icon' => 'awards',
		'description' => 'Zero-JS WooCommerce free-shipping threshold progress bar computed from the live cart subtotal.',
		'keywords' => array('woocommerce', 'shipping', 'progress', 'cart', 'shadcn'),
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'spacing' => array(
				'margin' => true,
				'padding' => true,
			),
			'color' => array(
				'background' => true,
				'text' => true,
			),
		),
		'attributes' => array(
			'threshold' => array(
				'type' => 'number',
				'default' => 100,
			),
			'remainingText' => array(
				'type' => 'string',
				'default' => 'Add {amount} more to unlock Free Shipping!',
			),
			'unlockedText' => array(
				'type' => 'string',
				'default' => 'You have unlocked Free Shipping!',
			),
		),
		'editorScript' => 'shadcn-blocks-editor-bundle',
		'style' => 'file:./style.css',
		'render' => 'file:./render.php',
	),
	'wc-mini-cart' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'shadcn-blocks/wc-mini-cart',
		'version' => '0.9.2',
		'title' => 'WC Mini Cart Drawer',
		'category' => 'shadcn-blocks',
		'icon' => 'cart',
		'description' => 'Zero-React slide-over WooCommerce cart drawer powered by native dialog and Store API with free-shipping meter.',
		'keywords' => array('woocommerce', 'cart', 'mini-cart', 'drawer', 'shadcn'),
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'spacing' => array(
				'margin' => true,
				'padding' => true,
			),
			'color' => array(
				'background' => true,
				'text' => true,
				'link' => true,
			),
		),
		'attributes' => array(
			'label' => array(
				'type' => 'string',
				'default' => 'Cart',
			),
			'title' => array(
				'type' => 'string',
				'default' => 'Your Cart',
			),
			'freeShippingThreshold' => array(
				'type' => 'number',
				'default' => 100,
			),
			'autoOpenOnAdd' => array(
				'type' => 'boolean',
				'default' => true,
			),
		),
		'editorScript' => 'shadcn-blocks-editor-bundle',
		'style' => 'file:./style.css',
		'render' => 'file:./render.php',
	),
	'wc-product-badges' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'shadcn-blocks/wc-product-badges',
		'version' => '0.9.2',
		'title' => 'WC Dynamic Product Badges',
		'category' => 'shadcn-blocks',
		'icon' => 'tag',
		'description' => 'Zero-JS dynamic WooCommerce product badges (-XX% discount, Low Stock, New Arrival, Featured, Out of Stock).',
		'keywords' => array('woocommerce', 'badge', 'sale', 'stock', 'shadcn'),
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'spacing' => array(
				'margin' => true,
				'padding' => true,
			),
		),
		'attributes' => array(
			'newDays' => array(
				'type' => 'number',
				'default' => 14,
			),
			'lowStockThreshold' => array(
				'type' => 'number',
				'default' => 5,
			),
			'maxBadges' => array(
				'type' => 'number',
				'default' => 3,
			),
		),
		'editorScript' => 'shadcn-blocks-editor-bundle',
		'style' => 'file:./style.css',
		'render' => 'file:./render.php',
	),
	'wc-product-grid' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'shadcn-blocks/wc-product-grid',
		'version' => '0.9.2',
		'title' => 'WC Product Grid',
		'category' => 'shadcn-blocks',
		'icon' => 'products',
		'description' => 'Zero-React WooCommerce product grid with dynamic sale/stock/new badges, ratings, and optional Store API AJAX Add to Cart.',
		'keywords' => array('woocommerce', 'products', 'shop', 'grid', 'shadcn'),
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'align' => array('wide', 'full'),
			'spacing' => array(
				'margin' => true,
				'padding' => true,
				'blockGap' => true,
			),
			'color' => array(
				'background' => true,
				'text' => true,
				'link' => true,
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true,
			),
		),
		'styles' => array(array(
				'name' => 'default',
				'label' => 'Card Grid',
				'isDefault' => true,
			), array(
				'name' => 'minimal',
				'label' => 'Minimal',
			), array(
				'name' => 'compact',
				'label' => 'Compact',
			)),
		'attributes' => array(
			'columns' => array(
				'type' => 'number',
				'default' => 3,
			),
			'perPage' => array(
				'type' => 'number',
				'default' => 6,
			),
			'source' => array(
				'type' => 'string',
				'default' => 'newest',
			),
			'category' => array(
				'type' => 'string',
				'default' => '',
			),
			'showBadges' => array(
				'type' => 'boolean',
				'default' => true,
			),
			'showRating' => array(
				'type' => 'boolean',
				'default' => true,
			),
			'showAddToCart' => array(
				'type' => 'boolean',
				'default' => true,
			),
			'aspectRatio' => array(
				'type' => 'string',
				'default' => '4/5',
			),
			'isLcp' => array(
				'type' => 'boolean',
				'default' => false,
			),
		),
		'editorScript' => 'shadcn-blocks-editor-bundle',
		'style' => 'file:./style.css',
		'render' => 'file:./render.php',
	),
);
