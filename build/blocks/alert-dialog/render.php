<?php
defined( 'ABSPATH' ) || exit;

shadcn_blocks_enqueue_web_component( 'alert-dialog' );

$trig_lbl = (string) ( $attributes['triggerLabel'] ?? __( 'Confirm', 'shadcn-blocks' ) );
$trig_var = in_array( $attributes['triggerVariant'] ?? 'outline', array( 'default', 'outline', 'destructive' ), true ) ? (string) $attributes['triggerVariant'] : 'outline';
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
	<ui-alert-dialog id="<?php echo esc_attr( $uid ); ?>">
		<ui-alert-dialog-trigger class="<?php echo esc_attr( $btn_cls ); ?>">
			<?php echo esc_html( $trig_lbl ); ?>
		</ui-alert-dialog-trigger>
		<ui-alert-dialog-backdrop class="bcx-dialog__backdrop" hidden></ui-alert-dialog-backdrop>
		<ui-alert-dialog-content class="bcx-dialog" style="width:min(calc(100vw - 2rem),30rem);padding:1.5rem;" hidden>
			<ui-alert-dialog-title style="display:block;margin:0 0 0.5rem;font-size:1.125rem;font-weight:600;"><?php echo esc_html( $title ); ?></ui-alert-dialog-title>
			<?php if ( '' !== $desc ) : ?>
				<ui-alert-dialog-description style="display:block;margin:0 0 1.25rem;font-size:0.875rem;color:var(--muted-foreground);line-height:1.6;"><?php echo esc_html( $desc ); ?></ui-alert-dialog-description>
			<?php endif; ?>
			<div style="display:flex;justify-content:flex-end;gap:0.5rem;flex-wrap:wrap;">
				<ui-alert-dialog-close class="bcx-btn bcx-btn--outline"><?php echo esc_html( $cancel ); ?></ui-alert-dialog-close>
				<a class="bcx-btn<?php echo $destr ? ' bcx-btn--destructive' : ''; ?>" href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $confirm ); ?></a>
			</div>
		</ui-alert-dialog-content>
	</ui-alert-dialog>
</div>
