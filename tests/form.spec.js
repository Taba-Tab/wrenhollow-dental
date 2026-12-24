import { expect } from '@playwright/test';
import { ADMIN_STATE, fillForm, getNonce, send, signIn, test, wp } from './helpers.js';

test( 'a valid request is stored as new and the clinic is notified', async ( { page, request, visitor } ) => {
	await page.goto( '/' );
	await fillForm( page, visitor.fields );
	await page.getByRole( 'button', { name: 'Send my request' } ).click();

	const success = page.locator( '.wrenhollow-form__success' );
	await expect( success ).toContainText( 'your request has arrived' );
	await expect( success ).toBeFocused();
	await expect( success ).toBeInViewport();

	// Reloading must not send the request again.
	await page.reload();

	const { count, latest, mails } = await wp( request, 'state', { name: visitor.name } );
	expect( count ).toBe( 1 );
	expect( latest ).toMatchObject( {
		post_status: 'private',
		meta: {
			_wrenhollow_status: 'new',
			_wrenhollow_phone: '(619) 555-0143',
			_wrenhollow_email: 'nadia.brooks@example.com',
			_wrenhollow_day: 'tuesday',
			_wrenhollow_time: 'morning',
			_wrenhollow_reason: 'first-visit',
		},
	} );
	const mail = mails.filter( ( { message } ) => message.includes( `post=${ latest.id }&` ) );
	expect( mail ).toHaveLength( 1 );
	expect( mail[ 0 ].message ).not.toMatch( /Nadia|555-0143|nadia\.brooks/ );
} );

test( 'the browser shows a message for every empty field and sends nothing', async ( { page } ) => {
	const posts = [];
	page.on( 'request', ( request ) => request.method() === 'POST' && posts.push( request.url() ) );
	await page.goto( '/' );
	await page.getByRole( 'button', { name: 'Send my request' } ).click();

	const name = page.getByLabel( 'Your name' );
	await expect( page.locator( '.wrenhollow-field.has-error' ) ).toHaveCount( 7 );
	await expect( name ).toBeFocused();
	await expect( name ).toHaveAccessibleDescription( 'Please enter your name.' );
	await expect( name ).toHaveAttribute( 'aria-invalid', 'true' );

	await name.fill( 'Nadia' );
	await expect( page.locator( '.wrenhollow-field.has-error' ) ).toHaveCount( 6 );
	expect( posts ).toEqual( [] );
} );

test( 'the server checks every field again and keeps the input', async ( { request, visitor } ) => {
	const wrenhollow_nonce = await getNonce( request );
	const cases = [
		[ 'wrenhollow_name', '', 'Please enter your name.' ],
		[ 'wrenhollow_phone', '555-01', 'Please enter a phone number' ],
		[ 'wrenhollow_phone', 'call me maybe 6195550143', 'Please enter a phone number' ],
		[ 'wrenhollow_email', 'not-an-email', 'Please enter an email address' ],
		[ 'wrenhollow_day', 'sunday', 'Please choose a day.' ],
		[ 'wrenhollow_time', 'midnight', 'Please choose a time of day.' ],
		[ 'wrenhollow_reason', 'made-up', 'Please choose a reason.' ],
		[ 'wrenhollow_consent', '', 'Please tick this box' ],
	];
	await Promise.all(
		cases.map( async ( [ field, value, message ] ) => {
			const response = await send( request, { ...visitor.fields, wrenhollow_nonce, [ field ]: value } );
			const visible = ( await response.text() ).replace( /data-messages="[^"]*"/, '' );
			expect( response.status(), field ).toBe( 400 );
			expect( visible, field ).toContain( message );
			expect( visible.match( /has-error"/g ), field ).toHaveLength( 1 );
			if ( field !== 'wrenhollow_name' ) {
				expect( visible, field ).toContain( `value="${ visitor.name }"` );
			}
		} )
	);
	expect( ( await wp( request, 'state', { name: visitor.name } ) ).count ).toBe( 0 );
} );

test( 'input is escaped when the form is shown again', async ( { request, visitor } ) => {
	const response = await send( request, {
		...visitor.fields,
		wrenhollow_nonce: await getNonce( request ),
		wrenhollow_name: 'Eve" onfocus="alert(1)',
		wrenhollow_email: '"><script>alert(2)</script>',
	} );
	const html = await response.text();
	expect( html ).toContain( 'value="Eve&quot; onfocus=&quot;alert(1)"' );
	expect( html ).not.toContain( '<script>alert(2)' );
} );

test.describe( 'without JavaScript', () => {
	test.use( { javaScriptEnabled: false } );

	test( 'the form shows errors, keeps the input and can be sent', async ( { page, request, visitor } ) => {
		await page.goto( '/' );
		await fillForm( page, { ...visitor.fields, wrenhollow_phone: '12345' } );
		await page.getByRole( 'button', { name: 'Send my request' } ).click();
		await expect( page.getByRole( 'alert' ) ).toContainText( 'Please check the marked fields' );
		await expect( page.getByRole( 'alert' ) ).toBeInViewport();
		await expect( page.getByLabel( 'Your name' ) ).toHaveValue( visitor.name );
		await expect( page.getByLabel( 'Preferred day' ) ).toHaveValue( 'tuesday' );

		await page.getByLabel( 'Phone number' ).fill( '619-555-0143' );
		await page.getByRole( 'button', { name: 'Send my request' } ).click();
		await expect( page.locator( '.wrenhollow-form__success' ) ).toBeInViewport();
		expect( ( await wp( request, 'state', { name: visitor.name } ) ).count ).toBe( 1 );
	} );
} );

test( 'a request without a valid nonce is rejected', async ( { request, visitor } ) => {
	await Promise.all(
		[ {}, { wrenhollow_nonce: 'wrong' } ].map( async ( extra ) => {
			const response = await send( request, { ...visitor.fields, ...extra } );
			expect( response.status() ).toBe( 403 );
			expect( await response.text() ).toContain( `value="${ visitor.name }"` );
		} )
	);
	expect( ( await wp( request, 'state', { name: visitor.name } ) ).count ).toBe( 0 );
} );

test( 'a filled honeypot field is rejected', async ( { request, visitor } ) => {
	const response = await send( request, { ...visitor.fields, wrenhollow_nonce: await getNonce( request ), wrenhollow_website: 'https://spam.example' } );
	expect( response.status() ).toBe( 400 );
	expect( ( await wp( request, 'state', { name: visitor.name } ) ).count ).toBe( 0 );
} );

test( 'the sixth request within an hour is refused', async ( { request, visitor } ) => {
	const fields = { ...visitor.fields, wrenhollow_nonce: await getNonce( request ) };
	for ( let i = 1; i <= 5; i++ ) {
		expect( ( await send( request, fields ) ).status(), `request ${ i }` ).toBe( 303 );
	}
	const response = await send( request, fields );
	expect( response.status() ).toBe( 429 );
	expect( await response.text() ).toContain( 'try again in an hour' );
	expect( ( await wp( request, 'state', { name: visitor.name } ) ).count ).toBe( 5 );
} );

test( 'visitors cannot read requests through a URL, search, sitemap or the REST API', async ( { request } ) => {
	// Uses the demo request of "Marisol Vega".
	const { latest } = await wp( request, 'state', { name: 'Marisol Vega' } );
	await Promise.all(
		[
			`/?p=${ latest.id }`,
			`/?post_type=wrenhollow_request&p=${ latest.id }`,
			'/?post_type=wrenhollow_request',
			'/?s=Marisol',
			'/?feed=rss2&post_type=wrenhollow_request',
			'/wp-sitemap.xml',
			'/wp-json/wp/v2/search?search=Marisol',
			`/wp-json/wp/v2/posts/${ latest.id }`,
			'/wp-json/wp/v2/wrenhollow_request',
			'/wp-json/wp/v2/types',
			'/wp-admin/edit.php?post_type=wrenhollow_request',
		].map( async ( path ) => {
			const text = await ( await request.get( path ) ).text();
			expect( text, path ).not.toMatch( /555-0112|Marisol Vega|marisol\.vega/ );
			if ( path.endsWith( '/types' ) ) {
				expect( text ).not.toContain( 'wrenhollow_request' );
			}
		} )
	);
	expect( ( await request.get( '/wp-json/wp/v2/wrenhollow_request' ) ).status() ).toBe( 404 );
} );

test( 'a website editor without the capability cannot read requests', async ( { page, request } ) => {
	const { latest } = await wp( request, 'editor-user', { name: 'Marisol Vega' } );
	await signIn( page, 'test-editor', 'test-editor-pass' );
	await expect( page.locator( '#adminmenu' ) ).not.toContainText( 'Appointments' );
	await Promise.all(
		[ 'edit.php?post_type=wrenhollow_request', `post.php?post=${ latest.id }&action=edit` ].map( async ( path ) => {
			const response = await page.request.get( `/wp-admin/${ path }` );
			expect( response.status(), path ).toBe( 403 );
			expect( await response.text(), path ).not.toContain( '555-0112' );
		} )
	);
} );

test.describe( 'admin area', () => {
	test.use( { storageState: ADMIN_STATE } );

	test( 'the owner finds a new request, changes its status and filters the list', async ( { page, visitor } ) => {
		await page.goto( '/' );
		await fillForm( page, visitor.fields );
		await page.getByRole( 'button', { name: 'Send my request' } ).click();
		await expect( page.locator( '.wrenhollow-form__success' ) ).toBeVisible();

		await page.goto( '/wp-admin/edit.php?post_type=wrenhollow_request' );
		await expect( page.locator( 'thead th' ) ).toHaveText( [ /Name/, 'Phone', 'Preferred day', 'Status', /Received/ ] );
		const row = page.locator( 'tbody tr', { hasText: visitor.name } );
		await expect( row ).toContainText( '(619) 555-0143' );
		await expect( row ).toContainText( 'Tuesday, Morning' );
		await expect( row.locator( '.wrenhollow-status' ) ).toHaveText( 'New' );

		await row.locator( '.row-title' ).click();
		await expect( page.locator( '.wrenhollow-details' ) ).toContainText( 'nadia.brooks@example.com' );
		await page.getByLabel( 'Where does this request stand?' ).selectOption( 'contacted' );
		await page.getByRole( 'button', { name: 'Save status' } ).click();
		await expect( page.locator( '#message' ) ).toContainText( 'Status saved.' );
		const { latest } = await wp( page.request, 'state', { name: visitor.name } );
		expect( latest ).toMatchObject( { post_status: 'private', meta: { _wrenhollow_status: 'contacted' } } );

		await page.goto( '/wp-admin/edit.php?post_type=wrenhollow_request&wrenhollow_status=contacted' );
		await expect( row ).toBeVisible();
		await expect( page.locator( 'tbody .wrenhollow-status:not(.is-contacted)' ) ).toHaveCount( 0 );
	} );

	test( 'notifications go to the saved address, and a failed email is shown', async ( { page, visitor } ) => {
		await page.goto( '/wp-admin/edit.php?post_type=wrenhollow_request&page=wrenhollow-appointments-settings' );
		await page.getByLabel( 'Send notifications to' ).fill( 'frontdesk@example.com' );
		await page.getByRole( 'button', { name: 'Save Changes' } ).click();
		await expect( page.locator( '.notice-success, .updated' ).first() ).toBeVisible();

		const wrenhollow_nonce = await getNonce( page.request );
		await send( page.request, { ...visitor.fields, wrenhollow_nonce }, { 'X-Test-Mail-Fails': '1' } );
		const { latest, mails } = await wp( page.request, 'state', { name: visitor.name } );
		expect( mails.find( ( { message } ) => message.includes( `post=${ latest.id }&` ) ).to ).toBe( 'frontdesk@example.com' );
		await page.goto( `/wp-admin/post.php?post=${ latest.id }&action=edit` );
		await expect( page.locator( '.notice-warning', { hasText: 'could not be sent' } ) ).toBeVisible();
	} );
} );
