<?php
/**
 * The block "Appointment request form".
 *
 * @package WrenhollowAppointments
 */

defined( 'ABSPATH' ) || exit;

/**
 * Registers the block. Its style and script are listed in block.json, so WordPress
 * only loads them on pages that contain the form.
 */
function wrenhollow_appointments_register_block() {
	register_block_type( WRENHOLLOW_APPOINTMENTS_DIR . 'blocks/appointment-form' );
}
add_action( 'init', 'wrenhollow_appointments_register_block' );

/**
 * Prints one form field with its label, help text and error message.
 *
 * @param array $field {
 *     Field description.
 *
 *     @type string $name     Field name without prefix.
 *     @type string $label    Visible label.
 *     @type string $type     text, tel, email or select.
 *     @type string $complete Value of the autocomplete attribute.
 *     @type string $help     Optional help text.
 *     @type array  $choices  Choices of a select field.
 * }
 * @param array $state  Result of wrenhollow_appointments_form_state().
 */
function wrenhollow_appointments_render_field( $field, $state ) {
	$name      = $field['name'];
	$id        = "wrenhollow-{$name}";
	$value     = $state['values'][ $name ] ?? '';
	$error     = $state['errors'][ $name ] ?? '';
	$help      = $field['help'] ?? '';
	$described = trim( ( $help ? "{$id}-help " : '' ) . "{$id}-error" );
	?>
	<div class="wrenhollow-field<?php echo $error ? ' has-error' : ''; ?>" data-field="<?php echo esc_attr( $name ); ?>">
		<label for="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $field['label'] ); ?></label>
		<?php if ( $help ) : ?>
			<p class="wrenhollow-field__help" id="<?php echo esc_attr( "{$id}-help" ); ?>"><?php echo esc_html( $help ); ?></p>
		<?php endif; ?>
		<?php if ( 'select' === $field['type'] ) : ?>
			<select id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( "wrenhollow_{$name}" ); ?>" aria-describedby="<?php echo esc_attr( $described ); ?>" <?php echo $error ? 'aria-invalid="true"' : ''; ?> required>
				<option value=""><?php esc_html_e( 'Please choose', 'wrenhollow-appointments' ); ?></option>
				<?php foreach ( $field['choices'] as $key => $label ) : ?>
					<option value="<?php echo esc_attr( $key ); ?>" <?php selected( $value, $key ); ?>><?php echo esc_html( $label ); ?></option>
				<?php endforeach; ?>
			</select>
		<?php else : ?>
			<input type="<?php echo esc_attr( $field['type'] ); ?>" id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( "wrenhollow_{$name}" ); ?>" value="<?php echo esc_attr( $value ); ?>" autocomplete="<?php echo esc_attr( $field['complete'] ); ?>" aria-describedby="<?php echo esc_attr( $described ); ?>" <?php echo $error ? 'aria-invalid="true"' : ''; ?> maxlength="200" required>
		<?php endif; ?>
		<p class="wrenhollow-field__error" id="<?php echo esc_attr( "{$id}-error" ); ?>"><?php echo esc_html( $error ); ?></p>
	</div>
	<?php
}
