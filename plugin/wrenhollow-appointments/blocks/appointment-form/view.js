/**
 * Checks the form in the browser before it is sent.
 *
 * The form also works without this file: the browser's own checks run first,
 * and the server checks everything again in every case.
 */
( function () {
	const form = document.querySelector( '.wrenhollow-form form' );
	if ( ! form ) {
		return;
	}

	const messages = JSON.parse( form.dataset.messages );
	const notice = form.querySelector( '.wrenhollow-form__notice' );
	const fields = [ ...form.querySelectorAll( '[data-field]' ) ];
	const getInput = ( field ) => field.querySelector( 'input, select' );

	// We show our own messages instead of the browser bubbles.
	form.noValidate = true;

	function isValid( name, input ) {
		const value = input.value.trim();
		switch ( name ) {
			case 'name':
				return value.length >= 2 && value.length <= 100;
			case 'phone': {
				const digits = value.replace( /\D/g, '' ).length;
				return /^[0-9+().\-\s]+$/.test( value ) && digits >= 10 && digits <= 15;
			}
			case 'email':
				return /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test( value );
			case 'consent':
				return input.checked;
			default:
				return value !== '';
		}
	}

	function check( field ) {
		const name = field.dataset.field;
		const input = getInput( field );
		const valid = isValid( name, input );

		field.classList.toggle( 'has-error', ! valid );
		field.querySelector( '.wrenhollow-field__error' ).textContent = valid ? '' : messages[ name ];
		if ( valid ) {
			input.removeAttribute( 'aria-invalid' );
		} else {
			input.setAttribute( 'aria-invalid', 'true' );
		}
		return valid;
	}

	form.addEventListener( 'submit', ( event ) => {
		const wrong = fields.filter( ( field ) => ! check( field ) );
		if ( wrong.length ) {
			event.preventDefault();
			notice.hidden = false;
			notice.textContent = form.dataset.notice;
			getInput( wrong[ 0 ] ).focus();
			return;
		}
		// Prevents a second request when somebody clicks twice.
		form.querySelector( '[type="submit"]' ).disabled = true;
	} );

	// Once a field was marked as wrong, remove the message as soon as it is right.
	form.addEventListener( 'input', ( event ) => {
		const field = event.target.closest( '.has-error[data-field]' );
		if ( field ) {
			check( field );
		}
	} );

	// Coming back with the browser's back button must not leave the button disabled.
	window.addEventListener( 'pageshow', () => {
		form.querySelector( '[type="submit"]' ).disabled = false;
	} );
} )();
