<?php
defined( 'ABSPATH' ) || exit;
shadcn_blocks_enqueue_block_assets( 'shadcn-blocks-questionnaire' );
shadcn_blocks_enqueue_web_component( 'wizard-steps', 'motion' );

$form_id      = sanitize_key( (string) ( $attributes['formId'] ?? 'questionnaire-1' ) );
$submit_label = (string) ( $attributes['submitLabel'] ?? __( 'Finish & Submit', 'shadcn-blocks' ) );
$success_msg  = (string) ( $attributes['successMessage'] ?? __( 'Thanks! Your responses have been saved.', 'shadcn-blocks' ) );
$show_prog    = ! array_key_exists( 'showProgress', $attributes ) || ! empty( $attributes['showProgress'] );
$steps        = is_array( $attributes['steps'] ?? null ) ? $attributes['steps'] : array();
$total        = count( $steps );

if ( 0 === $total ) {
	return;
}

$post_id = ( isset( $block ) && $block instanceof WP_Block && ! empty( $block->context['postId'] ) )
	? (int) $block->context['postId']
	: (int) get_the_ID();

$wrapper = get_block_wrapper_attributes(
	array(
		'class'              => 'bcx-card bcx-card__inner bcx-quest',
		'data-bcx-quest'     => '1',
		'data-total'         => (string) $total,
		'data-form-id'       => $form_id,
		'data-post-id'       => (string) $post_id,
		'data-endpoint'      => esc_url_raw( rest_url( 'shadcn-blocks/v1/form/submit' ) ),
		'data-nonce'         => wp_create_nonce( 'wp_rest' ),
		'data-form-nonce'    => wp_create_nonce( 'shadcn_blocks_form_' . $form_id ),
		'data-success-msg'   => $success_msg,
	)
);
?>
<form <?php echo $wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> novalidate>
	<input type="text" name="bcx_hp" value="" tabindex="-1" autocomplete="off" class="bcx-quest__hp" aria-hidden="true" />
	<?php if ( $show_prog ) : ?>
		<div class="bcx-quest__prog-wrap">
			<span class="bcx-quest__counter" data-bcx-quest-counter>
				<?php
				/* translators: 1: current step number, 2: total steps */
				printf( esc_html__( 'Question %1$d of %2$d', 'shadcn-blocks' ), 1, $total );
				?>
			</span>
			<div class="bcx-quest__track" role="progressbar" aria-valuemin="1" aria-valuemax="<?php echo (int) $total; ?>" aria-valuenow="1" data-bcx-quest-bar>
				<div class="bcx-quest__fill" style="inline-size:<?php echo esc_attr( round( 100 / $total, 2 ) . '%' ); ?>"></div>
			</div>
		</div>
	<?php endif; ?>

	<?php foreach ( $steps as $idx => $st ) :
		$sname     = sanitize_key( (string) ( $st['name'] ?? ( 'q_' . ( $idx + 1 ) ) ) );
		$stitle    = (string) ( $st['title'] ?? '' );
		$sdesc     = (string) ( $st['description'] ?? '' );
		$stype     = in_array( (string) ( $st['type'] ?? 'single' ), array( 'single', 'multi', 'text' ), true ) ? (string) $st['type'] : 'single';
		$skippable = ! empty( $st['skippable'] );
		$ph        = (string) ( $st['placeholder'] ?? __( 'Type your answer...', 'shadcn-blocks' ) );
		$opts      = array_filter( array_map( 'trim', explode( ',', (string) ( $st['options'] ?? '' ) ) ) );
		$letters   = range( 'A', 'Z' );
		?>
		<fieldset class="bcx-quest__step" data-bcx-quest-step="<?php echo (int) $idx; ?>" data-skippable="<?php echo $skippable ? '1' : '0'; ?>" data-type="<?php echo esc_attr( $stype ); ?>"<?php echo 0 === $idx ? '' : ' hidden'; ?>>
			<legend class="bcx-quest__title"><?php echo esc_html( $stitle ); ?></legend>
			<?php if ( '' !== $sdesc ) : ?>
				<p class="bcx-quest__desc"><?php echo esc_html( $sdesc ); ?></p>
			<?php endif; ?>

			<?php if ( 'text' === $stype ) : ?>
				<input type="text" class="bcx-input" name="<?php echo esc_attr( $sname ); ?>" placeholder="<?php echo esc_attr( $ph ); ?>" aria-label="<?php echo esc_attr( $stitle ); ?>" />
			<?php else : ?>
				<div class="bcx-quest__options">
					<?php foreach ( $opts as $oi => $opt ) : ?>
						<label class="bcx-quest__opt">
							<input type="<?php echo 'multi' === $stype ? 'checkbox' : 'radio'; ?>" class="<?php echo 'multi' === $stype ? 'bcx-checkbox' : 'bcx-radio'; ?>" name="<?php echo esc_attr( 'multi' === $stype ? $sname . '[]' : $sname ); ?>" value="<?php echo esc_attr( $opt ); ?>" />
							<span class="bcx-quest__opt-text"><?php echo esc_html( $opt ); ?></span>
							<?php if ( isset( $letters[ $oi ] ) ) : ?>
								<kbd class="bcx-quest__key" aria-hidden="true"><?php echo esc_html( $letters[ $oi ] ); ?></kbd>
							<?php endif; ?>
						</label>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>

			<span class="bcx-field-error" data-bcx-quest-error hidden></span>
		</fieldset>
	<?php endforeach; ?>

	<div class="bcx-quest__footer">
		<button type="button" class="bcx-btn bcx-btn--outline bcx-btn--sm ui-press" data-bcx-quest-prev hidden><?php esc_html_e( 'Back', 'shadcn-blocks' ); ?></button>
		<div class="bcx-quest__footer-end">
			<button type="button" class="bcx-btn bcx-btn--ghost bcx-btn--sm ui-press" data-bcx-quest-skip hidden><?php esc_html_e( 'Skip', 'shadcn-blocks' ); ?></button>
			<button type="button" class="bcx-btn bcx-btn--sm ui-press" data-bcx-quest-next><?php esc_html_e( 'Continue', 'shadcn-blocks' ); ?></button>
			<button type="submit" class="bcx-btn bcx-btn--sm ui-press" data-bcx-quest-submit hidden>
				<span class="bcx-spinner" data-bcx-quest-spinner hidden aria-hidden="true"></span>
				<span><?php echo esc_html( $submit_label ); ?></span>
			</button>
		</div>
	</div>
	<div class="bcx-quest__status" data-bcx-quest-status role="status" aria-live="polite" hidden></div>
</form>
