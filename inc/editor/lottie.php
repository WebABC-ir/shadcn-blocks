<?php
/**
 * Lottie Animation Block (shadcn-blocks/lottie).
 *
 * Lightweight server-rendered block with lazy-loaded player, hover/scroll/autoplay triggers,
 * and prefers-reduced-motion support.
 *
 * @package ShadcnBlocks
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register the shadcn-blocks/lottie dynamic block.
 */
function shadcn_blocks_register_lottie_block(): void {
	if ( function_exists( 'shadcn_blocks_is_block_enabled' ) && ! shadcn_blocks_is_block_enabled( 'lottie' ) ) {
		return;
	}

	register_block_type(
		'shadcn-blocks/lottie',
		array(
			'api_version'     => 3,
			'title'           => __( 'Lottie Animation', 'shadcn-blocks' ),
			'category'        => 'shadcn-blocks',
			'icon'            => 'controls-play',
			'description'     => __( 'Lightweight Lottie JSON animation with autoplay, hover, or scroll triggers.', 'shadcn-blocks' ),
			'attributes'      => array(
				'src'       => array(
					'type'    => 'string',
					'default' => '',
				),
				'loop'      => array(
					'type'    => 'boolean',
					'default' => true,
				),
				'autoplay'  => array(
					'type'    => 'boolean',
					'default' => true,
				),
				'speed'     => array(
					'type'    => 'number',
					'default' => 1,
				),
				'trigger'   => array(
					'type'    => 'string',
					'default' => 'autoplay',
				),
				'width'     => array(
					'type'    => 'string',
					'default' => '320px',
				),
				'height'    => array(
					'type'    => 'string',
					'default' => '320px',
				),
				'ariaLabel' => array(
					'type'    => 'string',
					'default' => '',
				),
			),
			'supports'        => array(
				'align'   => true,
				'spacing' => array(
					'margin'  => true,
					'padding' => true,
				),
			),
			'render_callback' => 'shadcn_blocks_render_lottie_block',
		)
	);
}
add_action( 'init', 'shadcn_blocks_register_lottie_block', 20 );

/**
 * Render the Lottie block container and schedule the tiny lazy loader script once.
 *
 * @param array<string, mixed> $attributes Block attributes.
 * @return string
 */
function shadcn_blocks_render_lottie_block( array $attributes ): string {
	$src = esc_url( (string) ( $attributes['src'] ?? '' ) );
	if ( '' === $src ) {
		return '';
	}

	$loop    = ! empty( $attributes['loop'] );
	$auto    = ! empty( $attributes['autoplay'] );
	$speed   = max( 0.1, min( 5.0, (float) ( $attributes['speed'] ?? 1 ) ) );
	$trigger = sanitize_key( (string) ( $attributes['trigger'] ?? 'autoplay' ) );
	if ( ! in_array( $trigger, array( 'autoplay', 'hover', 'scroll' ), true ) ) {
		$trigger = 'autoplay';
	}

	$width  = preg_replace( '/[^0-9a-zA-Z.%-]/', '', (string) ( $attributes['width'] ?? '320px' ) ) ?: '320px';
	$height = preg_replace( '/[^0-9a-zA-Z.%-]/', '', (string) ( $attributes['height'] ?? '320px' ) ) ?: '320px';
	$label  = sanitize_text_field( (string) ( $attributes['ariaLabel'] ?? '' ) );

	shadcn_blocks_enqueue_lottie_loader();

	$wrapper_attrs = get_block_wrapper_attributes(
		array(
			'class'          => 'bc-lottie',
			'style'          => sprintf( 'width:%s;height:%s;max-width:100%%;', $width, $height ),
			'data-bc-lottie' => '1',
			'data-src'       => $src,
			'data-loop'      => $loop ? '1' : '0',
			'data-autoplay'  => $auto ? '1' : '0',
			'data-speed'     => (string) $speed,
			'data-trigger'   => $trigger,
			'role'           => '' !== $label ? 'img' : 'presentation',
			'aria-label'     => '' !== $label ? $label : null,
		)
	);

	return '<div ' . $wrapper_attrs . '></div>';
}

/**
 * Enqueue a tiny vanilla lazy loader for Lottie containers (runs once per page).
 */
function shadcn_blocks_enqueue_lottie_loader(): void {
	static $enqueued = false;
	if ( $enqueued || is_admin() ) {
		return;
	}
	$enqueued = true;

	add_action(
		'wp_footer',
		static function (): void {
			$local_player = file_exists( SHADCN_BLOCKS_DIR . '/assets/js/lottie-player.js' )
				? SHADCN_BLOCKS_URI . '/assets/js/lottie-player.js'
				: '';
			$player_src = (string) apply_filters( 'shadcn_blocks_lottie_player_url', $local_player );
			?>
<script>
(function(){
  var nodes = document.querySelectorAll('[data-bc-lottie]');
  if (!nodes.length) return;
  var reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var playerSrc = <?php echo wp_json_encode( esc_url_raw( $player_src ) ); ?>;
  var loaded = false;
  function ensurePlayer(cb) {
    if (window.customElements && window.customElements.get('lottie-player')) { cb(); return; }
    if (!playerSrc) return;
    if (loaded) { window.addEventListener('bc-lottie-ready', cb, { once: true }); return; }
    loaded = true;
    var s = document.createElement('script');
    s.src = playerSrc;
    s.async = true;
    s.onload = function(){ window.dispatchEvent(new Event('bc-lottie-ready')); cb(); };
    document.head.appendChild(s);
  }
  function mount(el) {
    if (el.dataset.bcMounted) return;
    el.dataset.bcMounted = '1';
    ensurePlayer(function(){
      var p = document.createElement('lottie-player');
      p.setAttribute('src', el.dataset.src || '');
      p.setAttribute('background', 'transparent');
      p.setAttribute('speed', el.dataset.speed || '1');
      if (el.dataset.loop === '1') p.setAttribute('loop', '');
      var trigger = el.dataset.trigger || 'autoplay';
      if (!reduced && trigger === 'autoplay' && el.dataset.autoplay === '1') {
        p.setAttribute('autoplay', '');
      }
      p.style.width = '100%';
      p.style.height = '100%';
      el.appendChild(p);
      if (trigger === 'hover' && !reduced) {
        el.addEventListener('mouseenter', function(){ if (p.play) p.play(); });
        el.addEventListener('mouseleave', function(){ if (p.pause) p.pause(); });
      } else if (trigger === 'scroll' && !reduced && 'IntersectionObserver' in window) {
        var io = new IntersectionObserver(function(entries){
          entries.forEach(function(en){
            if (en.isIntersecting) { if (p.play) p.play(); }
            else { if (p.pause) p.pause(); }
          });
        }, { threshold: 0.25 });
        io.observe(el);
      }
    });
  }
  if ('IntersectionObserver' in window) {
    var lazy = new IntersectionObserver(function(entries, obs){
      entries.forEach(function(en){
        if (en.isIntersecting) { obs.unobserve(en.target); mount(en.target); }
      });
    }, { rootMargin: '200px' });
    nodes.forEach(function(n){ lazy.observe(n); });
  } else {
    nodes.forEach(mount);
  }
})();
</script>
			<?php
		},
		30
	);
}
