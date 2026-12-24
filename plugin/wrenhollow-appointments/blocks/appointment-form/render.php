<?php
/**
 * Prints the form, or the thank-you message after a request was sent.
 *
 * @var array $attributes Block attributes.
 *
 * @package WrenhollowAppointments
 */

defined( 'ABSPATH' ) || exit;

$wrenhollow_state   = wrenhollow_appointments_form_state();
$wrenhollow_choices = wrenhollow_appointments_get_choices();
$wrenhollow_wrapper = get_block_wrapper_attributes(
	array(
		'class' => 'wrenhollow-form',
		'id'    => 'wrenhollow-form',
	)
);

// After sending, the address ends in #wrenhollow-result. The browser scrolls to that element
// and moves the focus there, also without JavaScript.

// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Only decides which text is shown.
if ( isset( $_GET['appointment'] ) && 'sent' === $_GET['appointment'] && ! $wrenhollow_state['notice'] ) :
	?>
	<div <?php echo $wrenhollow_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by WordPress. ?>>
		<div class="wrenhollow-form__success" id="wrenhollow-result" role="status" tabindex="-1">
			<h3><?php echo esc_html( $attributes['successTitle'] ); ?></h3>
			<p><?php echo esc_html( $attributes['successText'] ); ?></p>
		</div>
	</div>
	<?php
	return;
endif;

$wrenhollow_consent_error = $wrenhollow_state['errors']['consent'] ?? '';
$wrenhollow_privacy_url   = get_privacy_policy_url();
$wrenhollow_fields        = array(
	array(
		'name'     => 'name',
		'label'    => __( 'Your name', 'wrenhollow-appointments' ),
		'type'     => 'text',
		'complete' => 'name',
	),
	array(
		'name'     => 'phone',
		'label'    => __( 'Phone number', 'wrenhollow-appointments' ),
		'type'     => 'tel',
		'complete' => 'tel',
	),
	array(
		'name'     => 'email',
		'label'    => __( 'Email address', 'wrenhollow-appointments' ),
		'type'     => 'email',
		'complete' => 'email',
	),
	array(
		'name'    => 'day',
		'label'   => __( 'Preferred day', 'wrenhollow-appointments' ),
		'type'    => 'select',
		'choices' => $wrenhollow_choices['day'],
	),
	array(
		'name'    => 'time',
		'label'   => __( 'Preferred time of day', 'wrenhollow-appointments' ),
		'type'    => 'select',
		'choices' => $wrenhollow_choices['time'],
	),
	array(
		'name'    => 'reason',
		'label'   => __( 'Reason for your visit', 'wrenhollow-appointments' ),
		'type'    => 'select',
		'choices' => $wrenhollow_choices['reason'],
		'help'    => $attributes['medicalNotice'],
	),
);
?>
<div <?php echo $wrenhollow_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by WordPress. ?>>
	<form method="post" action="#wrenhollow-result" data-messages="<?php echo esc_attr( wp_json_encode( wrenhollow_appointments_get_messages() ) ); ?>" data-notice="<?php esc_attr_e( 'Almost there. Please check the marked fields.', 'wrenhollow-appointments' ); ?>">
		<div class="wrenhollow-form__notice" id="wrenhollow-result" role="alert" tabindex="-1" <?php echo $wrenhollow_state['notice'] ? '' : 'hidden'; ?>><?php echo esc_html( $wrenhollow_state['notice'] ); ?></div>

		<p class="wrenhollow-form__hint"><?php esc_html_e( 'All fields are required.', 'wrenhollow-appointments' ); ?></p>

		<div class="wrenhollow-form__grid">
			<?php
			foreach ( $wrenhollow_fields as $wrenhollow_field ) {
				wrenhollow_appointments_render_field( $wrenhollow_field, $wrenhollow_state );
			}
			?>
		</div>

		<div class="wrenhollow-field wrenhollow-field--check<?php echo $wrenhollow_consent_error ? ' has-error' : ''; ?>" data-field="consent">
			<input type="checkbox" id="wrenhollow-consent" name="wrenhollow_consent" value="1" aria-describedby="wrenhollow-consent-error" <?php echo $wrenhollow_consent_error ? 'aria-invalid="true"' : ''; ?> <?php checked( $wrenhollow_state['values']['consent'] ?? '', '1' ); ?> required>
			<label for="wrenhollow-consent"><?php esc_html_e( 'You may use these details to contact me about this request.', 'wrenhollow-appointments' ); ?></label>
			<?php if ( $wrenhollow_privacy_url ) : ?>
				<p class="wrenhollow-field__help"><a href="<?php echo esc_url( $wrenhollow_privacy_url ); ?>"><?php esc_html_e( 'How we handle your details', 'wrenhollow-appointments' ); ?></a></p>
			<?php endif; ?>
			<p class="wrenhollow-field__error" id="wrenhollow-consent-error"><?php echo esc_html( $wrenhollow_consent_error ); ?></p>
		</div>

		<?php // Honeypot: people do not see this field, simple spam programs fill it in. ?>
		<div class="wrenhollow-form__extra" aria-hidden="true">
			<label for="wrenhollow-website"><?php esc_html_e( 'Leave this field empty', 'wrenhollow-appointments' ); ?></label>
			<input type="text" id="wrenhollow-website" name="wrenhollow_website" value="" tabindex="-1" autocomplete="off">
		</div>

		<?php wp_nonce_field( WRENHOLLOW_APPOINTMENTS_ACTION, 'wrenhollow_nonce', false ); ?>
		<button type="submit" class="wp-element-button"><?php echo esc_html( $attributes['buttonLabel'] ); ?></button>
	</form>
</div>
