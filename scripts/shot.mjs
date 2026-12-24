/**
 * Takes review screenshots at several widths at the same time.
 *   node scripts/shot.mjs <url> <folder> 375 768 1440
 */
import { chromium } from '@playwright/test';
const [ url, folder, ...widths ] = process.argv.slice( 2 );
const browser = await chromium.launch( { channel: 'chrome' } );
await Promise.all(
	widths.map( async ( width ) => {
		const page = await browser.newPage( { viewport: { width: +width, height: 900 }, reducedMotion: 'reduce' } );
		page.on( 'console', ( message ) => message.type() === 'error' && console.log( width, message.text() ) );
		page.on( 'pageerror', ( error ) => console.log( width, String( error ) ) );
		await page.goto( url );
		await page.evaluate( () => document.fonts.ready );
		const size = await page.evaluate( () => [ document.documentElement.scrollWidth, document.documentElement.scrollHeight ] );
		console.log( `${ width }px: scroll width ${ size[ 0 ] }, height ${ size[ 1 ] }` );
		await page.screenshot( { path: `${ folder }/w${ width }.png`, fullPage: true } );
	} )
);
await browser.close();
