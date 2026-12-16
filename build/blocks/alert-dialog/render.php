<?php
defined( 'ABSPATH' ) || exit;

shadcn_blocks_enqueue_block_assets( 'shadcn-blocks-alert-dialog' );

$trig_lbl = (string) ( $attributes['triggerLabel'] ?? __( 'Confirm', 'shadcn-blocks' ) );
$trig_var = in_array( $attributes['triggerVariant'] ?? 'outline', array( 'default', 'outline', 'destructive' ), true ) ? $attributes['triggerVariant'] : 'outline';
$btn_cls  = 'bcx-btn' . ( 'default' !== $trig_var ? ' bcx-btn--' . $trig_var : '' );
$title    = (string) ( $attributes['title'] ?? '' );
$desc     = (string) ( $attributes['description'] ?? '' );
$cancel   = (string) ( $attributes['cancelLabel'] ?? __( 'Cancel', 'shadcn-blocks' ) );
$confirm  = (string) ( $attributes['confirmLabel'] ?? __( 'Continue', 'shadcn-blocks' ) );
$url      = (string) ( $attributes['confirmUrl'] ?? '#' );
$destr    = ! empty( $attributes['destructive'] );
$uid      = wp_unique_id( 'bcx-ad-' );
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => 'bcx-alert-dialog-wrap' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<button type="button" class="<?php echo esc_attr( $btn_cls ); ?>" data-bcx-ad-open aria-haspopup="dialog" aria-controls="<?php echo esc_attr( $uid ); ?>">
		<?php echo esc_html( $trig_lbl ); ?>
	</button>
	<dialog id="<?php echo esc_attr( $uid ); ?>" class="bcx-dialog" role="alertdialog" aria-modal="true" aria-labelledby="<?php echo esc_attr( $uid ); ?>-t" style="width:min(calc(100vw - 2rem),30rem);padding:1.5rem;">
		<h2 id="<?php echo esc_attr( $uid ); ?>-t" style="margin:0 0 0.5rem;font-size:1.125rem;font-weight:600;"><?php echo esc_html( $title ); ?></h2>
		<?php if ( '' !== $desc ) : ?>
			<p style="margin:0 0 1.25rem;font-size:0.875rem;color:var(--muted-foreground);line-height:1.6;"><?php echo esc_html( $desc ); ?></p>
		<?php endif; ?>
		<div style="display:flex;justify-content:flex-end;gap:0.5rem;flex-wrap:wrap;">
			<button type="button" class="bcx-btn bcx-btn--outline" data-bcx-ad-cancel><?php echo esc_html( $cancel ); ?></button>
			<a class="bcx-btn<?php echo $destr ? ' bcx-btn--destructive' : ''; ?>" href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $confirm ); ?></a>
		</div>
	</dialog>
</div>
