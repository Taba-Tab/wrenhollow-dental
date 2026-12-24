/**
 * Creates the five portfolio images in portfolio/ from the running local site.
 *   npm start          (in another window)
 *   npm run screenshots
 */
import { chromium } from '@playwright/test';
import { mkdirSync, readFileSync, statSync } from 'node:fs';
import { join, relative } from 'node:path';
import { ROOT } from './site.mjs';

const URL = process.argv[ 2 ] || 'http://127.0.0.1:9400';
const OUT = join( ROOT, 'portfolio' );
mkdirSync( OUT, { recursive: true } );

const browser = await chromium.launch( { channel: 'chrome' } );
const file = ( name ) => join( OUT, name );

async function open( options, path = '/' ) {
	const page = await browser.newPage( { reducedMotion: 'reduce', ...options } );
	await page.goto( URL + path );
	await page.evaluate( () => document.fonts.ready );
	return page;
}

/** Scrolls so that an element starts at the given distance from the top. */
const scrollTo = ( page, selector, distance = 0 ) =>
	page.evaluate(
		async ( [ query, offset ] ) => {
			document.querySelectorAll( 'img' ).forEach( ( image ) => ( image.loading = 'eager' ) );
			const top = document.querySelector( query ).getBoundingClientRect().top + window.scrollY - offset;
			window.scrollTo( { top, behavior: 'instant' } );
			await Promise.all( [ ...document.images ].map( ( image ) => image.decode().catch( () => {} ) ) );
		},
		[ selector, distance ]
	);

async function cover() {
	// A 1120 px wide layout enlarged to 1600x1200 has large type, so it still reads as a thumbnail.
	const page = await open( { viewport: { width: 1120, height: 840 }, deviceScaleFactor: 1600 / 1120 } );
	await page.screenshot( { path: file( '01-cover.png' ) } );
}

async function servicesAndPrices() {
	const page = await open( { viewport: { width: 1360, height: 1000 }, deviceScaleFactor: 1.5 } );
	// Show the two sections directly below each other.
	await page.addStyleTag( { content: 'header.wp-block-template-part, .wh-nervous { display: none !important; } .wh-prices { padding-top: 0 !important; }' } );
	const top = await page.locator( '#services' ).boundingBox();
	const bottom = await page.locator( '#prices' ).boundingBox();
	await page.screenshot( {
		path: file( '02-services-prices.png' ),
		fullPage: true,
		clip: { x: 0, y: top.y, width: 1360, height: bottom.y + bottom.height - top.y },
	} );
}

async function appointment() {
	const page = await open( { viewport: { width: 1360, height: 1000 }, deviceScaleFactor: 1.5 } );
	await page.getByLabel( 'Your name' ).fill( 'Nadia Brooks' );
	await page.getByLabel( 'Phone number' ).fill( '(619) 555-0143' );
	await page.getByLabel( 'Email address' ).fill( 'nadia.brooks@example.com' );
	await page.getByLabel( 'Preferred day' ).selectOption( 'tuesday' );
	await page.getByLabel( 'Preferred time of day' ).selectOption( 'morning' );
	await page.getByLabel( 'Reason for your visit' ).selectOption( 'talk' );
	await page.getByLabel( 'You may use these details' ).check();
	await page.evaluate( () => document.activeElement.blur() );
	await scrollTo( page, '#appointment', 73 );
	await page.screenshot( { path: file( '03-appointment.png' ) } );
}

async function mobile() {
	const options = { viewport: { width: 390, height: 800 }, deviceScaleFactor: 2, isMobile: true };
	const shots = await Promise.all(
		[ null, '#nervous-patients .wh-steps', '#prices' ].map( async ( selector ) => {
			const page = await open( options );
			if ( selector ) {
				await scrollTo( page, selector, selector === '#prices' ? -44 : 24 );
			}
			return ( await page.screenshot() ).toString( 'base64' );
		} )
	);
	const board = await browser.newPage( { viewport: { width: 1600, height: 1100 }, deviceScaleFactor: 1.5 } );
	await board.setContent( `<style>
		body { margin: 0; height: 1100px; display: flex; gap: 72px; align-items: center; justify-content: center; background: #ddbba6; }
		div { width: 410px; height: 840px; box-sizing: border-box; padding: 10px; border-radius: 44px; background: #12363b; }
		img { display: block; width: 390px; height: 820px; object-fit: cover; object-position: top; border-radius: 34px; }
	</style>${ shots.map( ( shot ) => `<div><img src="data:image/png;base64,${ shot }"></div>` ).join( '' ) }` );
	await board.evaluate( () => Promise.all( [ ...document.images ].map( ( image ) => image.decode() ) ) );
	await board.screenshot( { path: file( '04-mobile.png' ) } );
}

async function editor() {
	const page = await open( { viewport: { width: 1600, height: 1000 }, deviceScaleFactor: 1.25 }, '/wp-login.php' );
	await page.locator( '#user_login' ).fill( 'admin' );
	await page.locator( '#user_pass' ).fill( 'password' );
	await page.locator( '#wp-submit' ).click();
	await page.waitForURL( /wp-admin/ );
	const [ home ] = await ( await page.request.get( `${ URL }/wp-json/wp/v2/pages?slug=home` ) ).json();
	await page.goto( `${ URL }/wp-admin/post.php?post=${ home.id }&action=edit` );
	await page.waitForFunction( () => window.wp?.data?.select( 'core/block-editor' )?.getBlockCount() > 0 );
	await page.evaluate( () => {
		const preferences = window.wp.data.dispatch( 'core/preferences' );
		preferences.set( 'core/edit-post', 'welcomeGuide', false );
		preferences.set( 'core', 'enableChoosePatternModal', false );
		preferences.set( 'core/edit-post', 'fullscreenMode', true );
	} );
	const canvas = page.frameLocator( 'iframe[name="editor-canvas"]' );
	const price = canvas.locator( '.wh-service__price' ).first();
	await price.waitFor();
	await price.click();
	await page.mouse.move( 5, 995 );
	await canvas.locator( '.wh-services' ).evaluate( ( section ) => section.scrollIntoView( { block: 'start', behavior: 'instant' } ) );
	await page.waitForTimeout( 1500 );
	await page.screenshot( { path: file( '05-editor.png' ) } );
}

try {
	await Promise.all( [ cover(), servicesAndPrices(), appointment(), mobile(), editor() ] );
} finally {
	await browser.close();
}

for ( const name of [ '01-cover', '02-services-prices', '03-appointment', '04-mobile', '05-editor' ] ) {
	const path = file( `${ name }.png` );
	const png = readFileSync( path );
	const width = png.readUInt32BE( 16 );
	const height = png.readUInt32BE( 20 );
	const size = statSync( path ).size;
	const fits = width <= 4000 && height <= 4000 && size <= 10 * 1024 * 1024;
	console.log( `${ relative( ROOT, path ) }: ${ width }x${ height } px, ${ Math.round( size / 1024 ) } KB ${ fits ? 'ok' : 'TOO LARGE' }` );
}
