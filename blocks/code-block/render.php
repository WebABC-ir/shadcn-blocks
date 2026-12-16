<?php
defined( 'ABSPATH' ) || exit;

$show_copy = ! empty( $attributes['showCopy'] );
$gist_url  = trim( (string) ( $attributes['gistUrl'] ?? '' ) );
if ( $show_copy && '' === $gist_url ) {
	shadcn_blocks_enqueue_block_assets( 'shadcn-blocks-code-copy' );
} else {
	shadcn_blocks_enqueue_block_assets();
}

$filename = (string) ( $attributes['filename'] ?? '' );
$lang     = (string) ( $attributes['language'] ?? '' );
$code     = (string) ( $attributes['code'] ?? '' );
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => 'bcx-card bcx-code-block' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php if ( '' !== $gist_url && preg_match( '#^https://gist\.github\.com/[a-zA-Z0-9_\-/]+$#', $gist_url ) ) : ?>
		<div style="padding:0.75rem 1rem;display:flex;justify-content:space-between;align-items:center;border-block-end:1px solid var(--border);background:var(--muted);">
			<span style="font-family:var(--font-mono);font-size:0.8125rem;"><?php echo esc_html( $filename ?: 'GitHub Gist' ); ?></span>
			<a class="bcx-btn bcx-btn--outline bcx-btn--sm" href="<?php echo esc_url( $gist_url ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Open Gist', 'shadcn-blocks' ); ?></a>
		</div>
		<script src="<?php echo esc_url( rtrim( $gist_url, '/' ) . '.js' ); ?>"></script>
	<?php else : ?>
		<div style="display:flex;justify-content:space-between;align-items:center;padding:0.5rem 0.875rem;border-block-end:1px solid var(--border);background:var(--muted);">
			<span style="font-family:var(--font-mono);font-size:0.8125rem;"><?php echo esc_html( $filename ); ?></span>
			<div style="display:flex;gap:0.5rem;align-items:center;">
				<?php if ( '' !== $lang ) : ?>
					<span class="bcx-badge"><?php echo esc_html( $lang ); ?></span>
				<?php endif; ?>
				<?php if ( $show_copy ) : ?>
					<button type="button" class="bcx-btn bcx-btn--outline bcx-btn--sm" data-bcx-copy-code data-copied="<?php esc_attr_e( 'Copied', 'shadcn-blocks' ); ?>"><?php esc_html_e( 'Copy', 'shadcn-blocks' ); ?></button>
				<?php endif; ?>
			</div>
		</div>
		<pre style="margin:0;padding:1rem;overflow-x:auto;font-family:var(--font-mono);font-size:0.8125rem;line-height:1.6;"><code><?php echo esc_html( $code ); ?></code></pre>
	<?php endif; ?>
</div>
