<?php
/**
 * The screen "Settings > Clinic details".
 *
 * @package Wrenhollow
 */

defined( 'ABSPATH' ) || exit;

/**
 * Adds the menu entry.
 */
function wrenhollow_add_clinic_page() {
	add_options_page(
		__( 'Clinic details', 'wrenhollow' ),
		__( 'Clinic details', 'wrenhollow' ),
		'manage_options',
		'wrenhollow-clinic',
		'wrenhollow_render_clinic_page'
	);
}
add_action( 'admin_menu', 'wrenhollow_add_clinic_page' );

/**
 * Prints the screen.
 */
function wrenhollow_render_clinic_page() {
	$clinic = wrenhollow_get_clinic();
	$option = WRENHOLLOW_CLINIC_OPTION;
	$fields = array(
		'phone'  => __( 'Phone number', 'wrenhollow' ),
		'email'  => __( 'Email address', 'wrenhollow' ),
		'street' => __( 'Street address', 'wrenhollow' ),
		'city'   => __( 'City', 'wrenhollow' ),
		'region' => __( 'State', 'wrenhollow' ),
		'postal' => __( 'ZIP code', 'wrenhollow' ),
	);
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Clinic details', 'wrenhollow' ); ?></h1>
		<p><?php esc_html_e( 'Change a detail here and it changes everywhere on the website: header, contact section, footer and search engine data.', 'wrenhollow' ); ?></p>
		<form action="options.php" method="post">
			<?php settings_fields( 'wrenhollow_clinic_page' ); ?>
			<table class="form-table" role="presentation">
				<?php foreach ( $fields as $key => $label ) : ?>
					<tr>
						<th scope="row"><label for="wrenhollow-<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $label ); ?></label></th>
						<td><input class="regular-text" type="<?php echo 'email' === $key ? 'email' : 'text'; ?>" id="wrenhollow-<?php echo esc_attr( $key ); ?>" name="<?php echo esc_attr( "{$option}[{$key}]" ); ?>" value="<?php echo esc_attr( $clinic[ $key ] ); ?>" required></td>
					</tr>
				<?php endforeach; ?>
			</table>

			<h2><?php esc_html_e( 'Opening hours', 'wrenhollow' ); ?></h2>
			<p><?php esc_html_e( 'Leave both times empty on days when the clinic is closed.', 'wrenhollow' ); ?></p>
			<table class="form-table" role="presentation">
				<?php foreach ( wrenhollow_get_week_days() as $day => $name ) : ?>
					<tr>
						<th scope="row"><?php echo esc_html( $name ); ?></th>
						<td>
							<?php
							foreach (
								array(
									'opens'  => __( 'Opens', 'wrenhollow' ),
									'closes' => __( 'Closes', 'wrenhollow' ),
								) as $moment => $label
							) :
								?>
								<label>
									<?php echo esc_html( $label ); ?>
									<span class="screen-reader-text"><?php echo esc_html( $name ); ?></span>
									<input type="time" name="<?php echo esc_attr( "{$option}[hours][{$day}][{$moment}]" ); ?>" value="<?php echo esc_attr( $clinic['hours'][ $day ][ $moment ] ); ?>">
								</label>&nbsp;
							<?php endforeach; ?>
						</td>
					</tr>
				<?php endforeach; ?>
			</table>
			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}
