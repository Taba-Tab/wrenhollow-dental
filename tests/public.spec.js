import { expect, test } from '@playwright/test';

test( 'page loads without console errors, jQuery or outside requests', async ( { page, baseURL } ) => {
	const problems = [];
	const urls = [];
	page.on( 'console', ( message ) => message.type() === 'error' && problems.push( message.text() ) );
	page.on( 'pageerror', ( error ) => problems.push( String( error ) ) );
	page.on( 'request', ( request ) => urls.push( request.url() ) );
	await page.goto( '/' );
	await page.evaluate( () => document.fonts.ready );

	expect( problems ).toEqual( [] );
	expect( urls.filter( ( url ) => /jquery/i.test( url ) ) ).toEqual( [] );
	expect( urls.filter( ( url ) => ! url.startsWith( baseURL ) && ! url.startsWith( 'data:' ) ) ).toEqual( [] );
} );

test( 'all sections exist, with one h1 and no skipped heading level', async ( { page } ) => {
	await page.goto( '/' );
	for ( const id of [ 'services', 'nervous-patients', 'prices', 'team', 'questions', 'appointment' ] ) {
		await expect( page.locator( `section#${ id }` ) ).toBeVisible();
	}
	await expect( page.locator( '.wh-service' ) ).toHaveCount( 6 );
	await expect( page.locator( '.wh-steps li' ) ).toHaveCount( 5 );
	await expect( page.locator( '.wh-person' ) ).toHaveCount( 3 );
	await expect( page.locator( '.wh-question-list details' ) ).toHaveCount( 6 );
	await expect( page.locator( 'footer' ) ).toContainText( 'Concept project by TabaTab' );

	const levels = await page.locator( 'h1, h2, h3, h4, h5, h6' ).evaluateAll( ( all ) => all.map( ( h ) => +h.tagName[ 1 ] ) );
	expect( levels.filter( ( level ) => level === 1 ) ).toHaveLength( 1 );
	expect( levels.every( ( level, i ) => i === 0 || level <= levels[ i - 1 ] + 1 ) ).toBe( true );
} );

test( 'no horizontal scrolling and large enough touch targets from 320 to 1920 px', async ( { page } ) => {
	await page.goto( '/' );
	for ( const width of [ 320, 360, 375, 414, 600, 768, 960, 1024, 1100, 1280, 1440, 1920 ] ) {
		await page.setViewportSize( { width, height: 900 } );
		const result = await page.evaluate( () => ( {
			overflow: document.documentElement.scrollWidth - document.documentElement.clientWidth,
			// The checkbox is smaller, but its label is part of the target.
			small: [ ...document.querySelectorAll( 'a, button, select, summary, input:not([type="checkbox"]):not([type="hidden"])' ) ]
				.filter( ( element ) => ! element.closest( '.wrenhollow-form__extra, .skip-link' ) && element.id !== 'wp-skip-link' && element.checkVisibility() )
				.map( ( element ) => ( { text: element.textContent.trim(), box: element.getBoundingClientRect() } ) )
				.filter( ( { box } ) => box.width < 44 || box.height < 43.9 )
				.map( ( { text, box } ) => `${ text } ${ Math.round( box.width ) }x${ Math.round( box.height ) }` ),
		} ) );
		expect( result, `at ${ width }px` ).toEqual( { overflow: 0, small: [] } );
	}
} );

test( 'title, description, share tags and structured data', async ( { page } ) => {
	await page.goto( '/' );
	await expect( page ).toHaveTitle( /Wrenhollow Dental Studio/ );
	await expect( page.locator( 'meta[name="description"]' ) ).toHaveAttribute( 'content', /San Diego/ );
	const image = await page.locator( 'meta[property="og:image"]' ).getAttribute( 'content' );
	expect( ( await page.request.get( image ) ).headers()[ 'content-type' ] ).toBe( 'image/png' );

	const data = JSON.parse( await page.locator( 'script[type="application/ld+json"]' ).textContent() );
	expect( data[ '@type' ] ).toBe( 'Dentist' );
	expect( data.telephone ).toBe( '+16195550167' );
	expect( data.openingHoursSpecification ).toHaveLength( 5 );
	expect( data.openingHoursSpecification[ 4 ] ).toMatchObject( { opens: '08:00', closes: '14:00' } );
	expect( JSON.stringify( data ) ).not.toMatch( /rating|review/i );
} );

test( 'keyboard: skip link, visible focus and questions', async ( { page } ) => {
	await page.goto( '/' );
	await page.keyboard.press( 'Tab' );
	await expect( page.locator( ':focus' ) ).toHaveText( /skip to content/i );

	await page.getByRole( 'link', { name: 'See prices' } ).focus();
	await page.keyboard.press( 'Shift+Tab' );
	expect( await page.locator( ':focus' ).evaluate( ( element ) => getComputedStyle( element ).outlineStyle ) ).toBe( 'solid' );

	const question = page.locator( '.wh-question-list details' ).first();
	await question.locator( 'summary' ).focus();
	await page.keyboard.press( 'Enter' );
	await expect( question ).toHaveAttribute( 'open', '' );
} );

test( 'phone: call button and menu', async ( { page } ) => {
	await page.setViewportSize( { width: 375, height: 800 } );
	await page.goto( '/' );
	await expect( page.locator( '.wh-call a' ) ).toHaveAttribute( 'href', 'tel:+16195550167' );
	await page.getByRole( 'button', { name: 'Open menu' } ).click();
	await page.getByRole( 'dialog' ).getByRole( 'link', { name: 'Prices' } ).click();
	await expect( page ).toHaveURL( /#prices$/ );
	await expect( page.locator( '#prices h2' ) ).toBeInViewport();
} );

test( 'privacy page and error page use the theme', async ( { page } ) => {
	await page.goto( '/privacy/' );
	await expect( page.locator( 'h1' ) ).toHaveText( 'Privacy' );
	const response = await page.goto( '/does-not-exist/' );
	expect( response.status() ).toBe( 404 );
	await expect( page.locator( 'h1' ) ).toHaveText( 'This page is not here' );
} );
