import { defineConfig } from '@playwright/test';

// The tests start their own throwaway WordPress on this port, or reuse one started with "npm run test:site".
export const TEST_URL = 'http://127.0.0.1:9480';

export default defineConfig( {
	testDir: 'tests',
	outputDir: '.tmp/test-results',
	workers: 6,
	fullyParallel: true,
	timeout: 60000,
	expect: { timeout: 15000 },
	reporter: 'list',
	use: { baseURL: TEST_URL, channel: 'chrome', reducedMotion: 'reduce' },
	webServer: {
		command: 'node tests/site.mjs',
		url: `${ TEST_URL }/?wrenhollow_test=state`,
		reuseExistingServer: true,
		timeout: 180000,
	},
	projects: [
		{ name: 'setup', testMatch: 'login.setup.js' },
		{ name: 'public', testMatch: 'public.spec.js' },
		{ name: 'form', testMatch: 'form.spec.js', dependencies: [ 'setup' ] },
		{ name: 'editor', testMatch: 'editor.spec.js', dependencies: [ 'setup' ] },
		// Switches the plugin off and on, so it has to run alone at the end.
		{ name: 'lifecycle', testMatch: 'lifecycle.spec.js', dependencies: [ 'public', 'form', 'editor' ] },
	],
} );
