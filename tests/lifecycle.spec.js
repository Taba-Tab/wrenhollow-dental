import { expect, test } from '@playwright/test';
import { wp } from './helpers.js';

test.describe.configure( { mode: 'serial' } );

test( 'the site still works when the plugin is switched off', async ( { page, request } ) => {
	await wp( request, 'plugin', { value: 0 } );
	const response = await page.goto( '/' );
	expect( response.status() ).toBe( 200 );
	await expect( page.locator( '.wh-form-fallback' ) ).toContainText( '(619) 555-0167' );
	await expect( page.locator( '.wh-services' ) ).toBeVisible();
	await wp( request, 'plugin', { value: 1 } );
	await page.reload();
	await expect( page.locator( '.wrenhollow-form form' ) ).toBeVisible();
} );

test( 'uninstalling keeps the data unless the owner chose to delete it', async ( { request } ) => {
	const before = await wp( request );
	expect( before.count ).toBeGreaterThan( 0 );

	// WordPress only deletes plugins that are switched off.
	await wp( request, 'plugin', { value: 0 } );
	expect( ( await wp( request, 'uninstall', { value: 0 } ) ).count ).toBe( before.count );

	const deleted = await wp( request, 'uninstall', { value: 1 } );
	expect( deleted ).toMatchObject( { count: 0, settings: false, can: false } );

	// Activating again restores the capabilities.
	expect( ( await wp( request, 'plugin', { value: 1 } ) ).can ).toBe( true );
} );

test( 'WP_DEBUG logged no notices, warnings or errors', async ( { request } ) => {
	expect( ( await wp( request ) ).log ).toBe( '' );
} );
