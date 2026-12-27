<?php
/**
 * Code Block & Gist render callback.
 * Supports single code snippet, multi-tab code switcher (`<ui-tabs>`), line numbers,
 * highlighted lines, scrollable max-height fade, 1-click Copy (`<sc-copy-button>`), and GitHub Gist embed.
 *
 * @package ShadcnBlocks
 */

defined( 'ABSPATH' ) || exit;

$show_copy         = ! empty( $attributes['showCopy'] );
$show_line_numbers = ! empty( $attributes['showLineNumbers'] );
$highlight_raw     = sanitize_text_field( (string) ( $attributes['highlightLines'] ?? '' ) );
$max_height        = max( 0, min( 900, (int) ( $attributes['maxHeight'] ?? 0 ) ) );
$gist_url          = trim( (string) ( $attributes['gistUrl'] ?? '' ) );
$tabs              = is_array( $attributes['tabs'] ?? null ) ? $attributes['tabs'] : array();
$has_tabs          = count( $tabs ) > 1;

if ( '' === $gist_url ) {
	$wc_modules = array();
	if ( $has_tabs ) {
		$wc_modules[] = 'tabs';
	}
	if ( $show_copy ) {
		$wc_modules[] = 'copy-button';
	}
	if ( ! empty( $wc_modules ) ) {
		shadcn_blocks_enqueue_web_component( ...$wc_modules );
	} else {
		shadcn_blocks_enqueue_block_assets();
	}
} else {
	shadcn_blocks_enqueue_block_assets();
}

$filename = (string) ( $attributes['filename'] ?? '' );
$lang     = (string) ( $attributes['language'] ?? '' );
$code     = (string) ( $attributes['code'] ?? '' );

// Parse highlighted line numbers like "2,4-6".
$highlighted = array();
if ( '' !== $highlight_raw ) {
	foreach ( explode( ',', $highlight_raw ) as $part ) {
		$part = trim( $part );
		if ( preg_match( '/^(\d+)-(\d+)$/', $part, $m ) ) {
			$a = (int) $m[1];
			$b = (int) $m[2];
			for ( $n = min( $a, $b ); $n <= max( $a, $b ); $n++ ) {
				$highlighted[ $n ] = true;
			}
		} elseif ( ctype_digit( $part ) ) {
			$highlighted[ (int) $part ] = true;
		}
	}
}

$render_code_lines = static function ( string $raw_code, bool $numbered, array $hl ): string {
	if ( ! $numbered && empty( $hl ) ) {
		return '<code>' . esc_html( $raw_code ) . '</code>';
	}
	$lines = preg_split( "/\r\n|\n|\r/", $raw_code ) ?: array( $raw_code );
	$out   = '<code class="bcx-code-lines' . ( $numbered ? ' is-numbered' : '' ) . '">';
	foreach ( $lines as $i => $line ) {
		$num = $i + 1;
		$cls = 'bcx-code-line' . ( isset( $hl[ $num ] ) ? ' is-highlighted' : '' );
		$out .= '<span class="' . $cls . '">';
		if ( $numbered ) {
			$out .= '<span class="bcx-code-line__num" aria-hidden="true">' . $num . '</span>';
		}
		$out .= '<span class="bcx-code-line__text">' . esc_html( '' === $line ? ' ' : $line ) . '</span></span>';
	}
	$out .= '</code>';
	return $out;
};

$uid       = wp_unique_id( 'bcx-code-' );
$pre_style = $max_height > 0 ? sprintf( 'max-block-size:%dpx;overflow:auto;', $max_height ) : '';
$pre_class = 'bcx-code-block__pre' . ( $max_height > 0 ? ' bcx-scroll-fade' : '' );
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => 'bcx-card bcx-code-block' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php if ( '' !== $gist_url && preg_match( '#^https://gist\.github\.com/[a-zA-Z0-9_\-/]+$#', $gist_url ) ) : ?>
		<div class="bcx-code-block__head">
			<span class="bcx-code-block__file"><?php echo esc_html( $filename ?: 'GitHub Gist' ); ?></span>
			<a class="bcx-btn bcx-btn--outline bcx-btn--sm" href="<?php echo esc_url( $gist_url ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Open Gist', 'shadcn-blocks' ); ?></a>
		</div>
		<script src="<?php echo esc_url( rtrim( $gist_url, '/' ) . '.js' ); ?>"></script>
	<?php elseif ( $has_tabs ) : ?>
		<ui-tabs default-value="tab-0">
			<div class="bcx-code-block__head">
				<ui-tabs-list class="bcx-code-block__tabs">
					<?php foreach ( $tabs as $idx => $tab ) : ?>
						<?php $t_label = sanitize_text_field( (string) ( $tab['label'] ?? ( 'Tab ' . ( $idx + 1 ) ) ) ); ?>
						<ui-tabs-trigger
							class="bcx-code-block__tab"
							value="<?php echo esc_attr( 'tab-' . $idx ); ?>"
						><?php echo esc_html( $t_label ); ?></ui-tabs-trigger>
					<?php endforeach; ?>
				</ui-tabs-list>
			</div>
			<?php foreach ( $tabs as $idx => $tab ) : ?>
				<?php
				$t_code = (string) ( $tab['code'] ?? '' );
				$p_id   = $uid . '-p-' . $idx;
				?>
				<ui-tabs-panel value="<?php echo esc_attr( 'tab-' . $idx ); ?>"<?php echo 0 === $idx ? '' : ' hidden'; ?>>
					<?php if ( $show_copy ) : ?>
						<div class="bcx-code-block__meta" style="display:flex;justify-content:flex-end;padding:0.35rem 0.75rem 0;">
							<sc-copy-button target="#<?php echo esc_attr( $p_id ); ?>" copied-label="<?php esc_attr_e( 'Copied', 'shadcn-blocks' ); ?>">
								<button type="button" class="bcx-btn bcx-btn--outline bcx-btn--sm"><?php esc_html_e( 'Copy', 'shadcn-blocks' ); ?></button>
							</sc-copy-button>
						</div>
					<?php endif; ?>
					<pre
						id="<?php echo esc_attr( $p_id ); ?>"
						class="<?php echo esc_attr( $pre_class ); ?>"
						style="<?php echo esc_attr( $pre_style ); ?>"
					><?php echo $render_code_lines( $t_code, $show_line_numbers, $highlighted ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></pre>
				</ui-tabs-panel>
			<?php endforeach; ?>
		</ui-tabs>
	<?php else : ?>
		<div class="bcx-code-block__head">
			<span class="bcx-code-block__file"><?php echo esc_html( $filename ); ?></span>
			<div class="bcx-code-block__meta">
				<?php if ( '' !== $lang ) : ?>
					<span class="bcx-badge"><?php echo esc_html( $lang ); ?></span>
				<?php endif; ?>
				<?php if ( $show_copy ) : ?>
					<sc-copy-button target="#<?php echo esc_attr( $uid ); ?>" copied-label="<?php esc_attr_e( 'Copied', 'shadcn-blocks' ); ?>">
						<button type="button" class="bcx-btn bcx-btn--outline bcx-btn--sm"><?php esc_html_e( 'Copy', 'shadcn-blocks' ); ?></button>
					</sc-copy-button>
				<?php endif; ?>
			</div>
		</div>
		<pre id="<?php echo esc_attr( $uid ); ?>" class="<?php echo esc_attr( $pre_class ); ?>" style="<?php echo esc_attr( $pre_style ); ?>"><?php echo $render_code_lines( $code, $show_line_numbers, $highlighted ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></pre>
	<?php endif; ?>
</div>
