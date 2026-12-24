import { test } from '@playwright/test';
import { ADMIN_STATE, signIn } from './helpers.js';

test( 'sign in as administrator', async ( { page } ) => {
	await signIn( page, 'admin', 'password' );
	await page.context().storageState( { path: ADMIN_STATE } );
} );
