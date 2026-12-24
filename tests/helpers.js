import { expect, test as base } from '@playwright/test';

export const ADMIN_STATE = '.tmp/admin.json';

/** Runs a command of the test helper inside WordPress and returns the state afterwards. */
export async function wp( request, command = 'state', { value = '', name = '' } = {} ) {
	const query = new URLSearchParams( { wrenhollow_test: command, value, name } );
	return ( await request.get( `/?${ query }` ) ).json();
}

/**
 * Gives every test its own visitor: an unused name and network address.
 * That way the tests can run at the same time without counting each other's requests.
 */
export const test = base.extend( {
	visitor: async ( {}, use, testInfo ) => {
		const letters = testInfo.testId.replace( /[^a-z]/g, '' ).slice( -8 );
		const run = Date.now().toString( 36 ).replace( /\d/g, ( digit ) => 'ghijklmnop'[ digit ] );
		const name = `Nadia Brooks ${ letters }${ run }`;
		await use( {
			name,
			fields: {
				wrenhollow_name: name,
				wrenhollow_phone: '(619) 555-0143',
				wrenhollow_email: 'nadia.brooks@example.com',
				wrenhollow_day: 'tuesday',
				wrenhollow_time: 'morning',
				wrenhollow_reason: 'first-visit',
				wrenhollow_consent: '1',
			},
		} );
	},
	extraHTTPHeaders: async ( { visitor }, use ) => {
		await use( { 'X-Test-Visitor': visitor.name.replace( /\W/g, '-' ) } );
	},
} );

/** Signs in. WordPress moves the focus while its login page loads, so check the fields before sending. */
export async function signIn( page, user, password ) {
	await page.goto( '/wp-login.php' );
	await expect( async () => {
		await page.locator( '#user_login' ).fill( user );
		await page.locator( '#user_pass' ).fill( password );
		await expect( page.locator( '#user_login' ) ).toHaveValue( user, { timeout: 500 } );
		await expect( page.locator( '#user_pass' ) ).toHaveValue( password, { timeout: 500 } );
	} ).toPass();
	await page.locator( '#wp-submit' ).click();
	await page.waitForURL( /wp-admin/ );
}

/** Reads a fresh nonce from the public page, like a visitor's browser does. */
export async function getNonce( request ) {
	const html = await ( await request.get( '/' ) ).text();
	return html.match( /name="wrenhollow_nonce" value="([^"]+)"/ )[ 1 ];
}

/** Sends the form straight to the server and does not follow the redirect. */
export function send( request, fields, headers = {} ) {
	return request.post( '/', { form: fields, headers, maxRedirects: 0 } );
}

export async function fillForm( page, values ) {
	await page.getByLabel( 'Your name' ).fill( values.wrenhollow_name );
	await page.getByLabel( 'Phone number' ).fill( values.wrenhollow_phone );
	await page.getByLabel( 'Email address' ).fill( values.wrenhollow_email );
	await page.getByLabel( 'Preferred day' ).selectOption( values.wrenhollow_day );
	await page.getByLabel( 'Preferred time of day' ).selectOption( values.wrenhollow_time );
	await page.getByLabel( 'Reason for your visit' ).selectOption( values.wrenhollow_reason );
	await page.getByLabel( 'You may use these details' ).check();
}
