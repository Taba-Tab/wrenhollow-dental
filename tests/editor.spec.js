import { expect, test } from '@playwright/test';
import { ADMIN_STATE } from './helpers.js';

test.describe.configure( { mode: 'serial' } );
test.use( { storageState: ADMIN_STATE, viewport: { width: 1440, height: 900 } } );

/** Opens the home page in the block editor without the welcome guide. */
async function openEditor( page ) {
	const [ home ] = await ( await page.request.get( '/wp-json/wp/v2/pages?slug=home' ) ).json();
	await page.goto( `/wp-admin/post.php?post=${ home.id }&action=edit` );
	await page.waitForFunction( () => window.wp?.data?.select( 'core/block-editor' )?.getBlockCount() > 0 );
	await page.evaluate( () => {
		window.wp.data.dispatch( 'core/preferences' ).set( 'core/edit-post', 'welcomeGuide', false );
		window.wp.data.dispatch( 'core/preferences' ).set( 'core', 'enableChoosePatternModal', false );
	} );
	return page.frameLocator( 'iframe[name="editor-canvas"]' );
}

test( 'every block and pattern is valid in the editor, and presets are limited', async ( { page } ) => {
	await openEditor( page );
	const result = await page.evaluate( async () => {
		const invalid = [];
		const walk = ( blocks, source ) =>
			blocks.forEach( ( block ) => {
				if ( ! block.isValid || block.name === 'core/missing' ) {
					invalid.push( `${ source }: ${ block.name } ${ block.originalContent?.slice( 0, 120 ) }` );
				}
				walk( block.innerBlocks, source );
			} );
		walk( window.wp.data.select( 'core/block-editor' ).getBlocks(), 'page' );

		const patterns = await window.wp.apiFetch( { path: '/wp/v2/block-patterns/patterns' } );
		const ours = patterns.filter( ( pattern ) => pattern.name.startsWith( 'wrenhollow/' ) );
		ours.forEach( ( pattern ) => walk( window.wp.blocks.parse( pattern.content ), pattern.name ) );

		const settings = window.wp.data.select( 'core/block-editor' ).getSettings();
		return {
			invalid,
			names: ours.map( ( pattern ) => pattern.name ).sort(),
			colors: settings.colors.map( ( color ) => color.name ),
			customColors: ! settings.disableCustomColors,
			customFontSizes: ! settings.disableCustomFontSizes,
		};
	} );
	expect( result.invalid ).toEqual( [] );
	expect( result.names ).toEqual( expect.arrayContaining( [ 'appointment', 'hero', 'landing-page', 'nervous-patients', 'practical-facts', 'prices', 'questions', 'services', 'team' ].map( ( name ) => `wrenhollow/${ name }` ) ) );
	expect( result.colors ).toHaveLength( 6 );
	expect( result.customColors ).toBe( false );
	expect( result.customFontSizes ).toBe( false );
} );

test( 'a text and a price changed in the editor appear on the public page', async ( { page } ) => {
	const canvas = await openEditor( page );
	const replaceText = async ( locator, text ) => {
		await locator.click();
		await page.keyboard.press( 'ControlOrMeta+a' );
		await page.keyboard.type( text );
	};
	const save = async () => {
		await page.getByRole( 'button', { name: 'Save', exact: true } ).click();
		await page.waitForFunction( () => {
			const editor = window.wp.data.select( 'core/editor' );
			return ! editor.isEditedPostDirty() && ! editor.isSavingPost();
		} );
	};

	// The form, the phone number and the hours are visible in the editor too.
	await expect( canvas.getByLabel( 'Preferred day' ) ).toBeAttached();
	await expect( canvas.locator( '.wh-appointment__details' ) ).toContainText( 'Monday to Thursday' );

	await replaceText( canvas.locator( '.wh-service__price' ).first(), 'from $139' );
	await replaceText( canvas.locator( '.wh-services h2' ), 'Care for the whole family' );
	await save();

	const publicPage = await page.context().newPage();
	await publicPage.goto( '/' );
	await expect( publicPage.locator( '.wh-service__price' ).first() ).toHaveText( 'from $139' );
	await expect( publicPage.locator( 'section#services h2' ) ).toHaveText( 'Care for the whole family' );

	await replaceText( canvas.locator( '.wh-service__price' ).first(), 'from $125' );
	await replaceText( canvas.locator( '.wh-services h2' ), 'What we can do for you' );
	await save();
	await publicPage.reload();
	await expect( publicPage.locator( '.wh-service__price' ).first() ).toHaveText( 'from $125' );
} );

test( 'new hours and a new phone number appear everywhere', async ( { page } ) => {
	const url = '/wp-admin/options-general.php?page=wrenhollow-clinic';
	const phone = page.getByLabel( 'Phone number' );
	const friday = page.locator( '[name="wrenhollow_clinic[hours][friday][closes]"]' );
	const saveWith = async ( number, time ) => {
		await page.goto( url );
		await phone.fill( number );
		await friday.fill( time );
		await page.getByRole( 'button', { name: 'Save Changes' } ).click();
		await expect( page.locator( '.notice-success, .updated' ).first() ).toBeVisible();
	};

	await saveWith( '(619) 555-0199', '13:00' );
	await page.goto( '/' );
	await expect( page.locator( 'a[href="tel:+16195550199"]' ) ).toHaveCount( 3 );
	await expect( page.locator( 'a[href="tel:+16195550167"]' ) ).toHaveCount( 0 );
	await expect( page.getByText( /Friday: 8:00\sAM to 1:00\sPM/ ) ).toHaveCount( 2 );
	expect( await page.locator( 'script[type="application/ld+json"]' ).textContent() ).toContain( '"closes":"13:00"' );

	await saveWith( '(619) 555-0167', '14:00' );
} );
