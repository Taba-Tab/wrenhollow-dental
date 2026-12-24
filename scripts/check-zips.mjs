/** Installs both zip files on a fresh WordPress and checks that the site and the form work. */
import { chromium } from '@playwright/test';
import { startSite } from './site.mjs';

const site = await startSite( { port: 9470, fromZips: true, helper: true } );
const browser = await chromium.launch( { channel: 'chrome' } );
const results = [];
const check = ( name, passed ) => results.push( [ passed ? 'ok' : 'FAILED', name ] );

try {
	const page = await browser.newPage( { reducedMotion: 'reduce' } );
	const errors = [];
	page.on( 'console', ( message ) => message.type() === 'error' && errors.push( message.text() ) );
	const state = async () => ( await page.request.get( `${ site.url }/?wrenhollow_test=state` ) ).json();

	await page.goto( site.url );
	check( 'the theme is active', ( await page.locator( '.wh-hero h1' ).count() ) === 1 );
	check( 'illustrations load', await page.locator( '.wh-hero img' ).last().evaluate( ( image ) => image.naturalWidth > 0 ) );
	check( 'fonts load', await page.evaluate( () => document.fonts.ready.then( () => document.fonts.check( '20px Literata' ) ) ) );

	await page.getByLabel( 'Your name' ).fill( 'Nadia Brooks' );
	await page.getByLabel( 'Phone number' ).fill( '(619) 555-0143' );
	await page.getByLabel( 'Email address' ).fill( 'nadia.brooks@example.com' );
	await page.getByLabel( 'Preferred day' ).selectOption( 'tuesday' );
	await page.getByLabel( 'Preferred time of day' ).selectOption( 'morning' );
	await page.getByLabel( 'Reason for your visit' ).selectOption( 'first-visit' );
	await page.getByLabel( 'You may use these details' ).check();
	await page.getByRole( 'button', { name: 'Send my request' } ).click();
	await page.locator( '.wrenhollow-form__success' ).waitFor();

	const { count, latest, log, wp, php } = await state();
	check( 'the request is stored as new', count === 6 && latest.meta._wrenhollow_status === 'new' );
	check( 'no PHP notices or warnings', log === '' );
	check( 'no browser console errors', errors.length === 0 );
	console.log( `Fresh WordPress ${ wp } with PHP ${ php }, installed from dist/*.zip` );
} finally {
	await browser.close();
	await site.stop();
}

results.forEach( ( result ) => console.log( ...result ) );
process.exit( results.some( ( [ status ] ) => status === 'FAILED' ) ? 1 : 0 );
