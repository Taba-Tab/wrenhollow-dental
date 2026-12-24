/**
 * Starts a local WordPress site with WordPress Playground. No Docker, PHP or MySQL needed.
 *
 *   node scripts/site.mjs                 start the site on http://127.0.0.1:9400
 *   node scripts/site.mjs --reset         delete the local site first and rebuild it from content/
 *   node scripts/site.mjs --port=9500     use another port
 *
 * Content and settings are kept in .site/wp-content, so they survive a restart.
 * The tests import startSite() to get their own throwaway sites.
 */
import { spawn, spawnSync } from 'node:child_process';
import { cpSync, existsSync, mkdirSync, rmSync, writeFileSync } from 'node:fs';
import { tmpdir } from 'node:os';
import { join, resolve } from 'node:path';
import { fileURLToPath } from 'node:url';

export const ROOT = resolve( fileURLToPath( new URL( '..', import.meta.url ) ) );
export const WP_VERSION = '7.2';
export const PHP_VERSION = '8.3';

const CLI = join( ROOT, 'node_modules/@wp-playground/cli/wp-playground.js' );
const WP = '/wordpress';

/**
 * @param {object}  options
 * @param {number}  options.port        Port to listen on.
 * @param {string}  [options.contentDir] Host folder for wp-content. Omit it for a throwaway site.
 * @param {boolean} [options.fromZips]  Install the zip files from dist/ instead of mounting the source.
 * @param {boolean} [options.plugin]    Activate the plugin (default true).
 * @param {boolean} [options.demo]      Import the demo content (default true).
 * @param {boolean} [options.requests]  Also add invented appointment requests (default true).
 * @param {boolean} [options.helper]    Mount the test helper (never used outside tests).
 * @param {boolean} [options.quiet]     Hide the server output.
 */
export async function startSite( {
	port,
	contentDir,
	fromZips = false,
	plugin = true,
	demo = true,
	requests = true,
	helper = false,
	quiet = true,
} ) {
	const work = join( tmpdir(), `wrenhollow-site-${ port }-${ process.pid }` );
	mkdirSync( work, { recursive: true } );

	const mounts = [];
	const before = [];
	const steps = [];

	if ( contentDir ) {
		mkdirSync( contentDir, { recursive: true } );
		before.push( [ contentDir, `${ WP }/wp-content` ] );
	}

	if ( fromZips ) {
		for ( const name of [ 'wrenhollow.zip', 'wrenhollow-appointments.zip' ] ) {
			cpSync( join( ROOT, 'dist', name ), join( work, name ) );
		}
		steps.push(
			{
				step: 'installTheme',
				themeData: { resource: 'bundled', path: 'wrenhollow.zip' },
				options: { activate: true },
			},
			{
				step: 'installPlugin',
				pluginData: { resource: 'bundled', path: 'wrenhollow-appointments.zip' },
				options: { activate: plugin },
			}
		);
	} else {
		mounts.push(
			[ join( ROOT, 'theme/wrenhollow' ), `${ WP }/wp-content/themes/wrenhollow` ],
			[
				join( ROOT, 'plugin/wrenhollow-appointments' ),
				`${ WP }/wp-content/plugins/wrenhollow-appointments`,
			]
		);
		steps.push( { step: 'activateTheme', themeFolderName: 'wrenhollow' } );
		if ( plugin ) {
			steps.push( {
				step: 'activatePlugin',
				pluginPath: 'wrenhollow-appointments/wrenhollow-appointments.php',
			} );
		}
	}

	if ( helper ) {
		mounts.push( [ join( ROOT, 'tests/helper' ), `${ WP }/wp-content/mu-plugins` ] );
	}

	if ( demo ) {
		mounts.push( [ join( ROOT, 'content' ), '/demo-content' ] );
		const files = [ 'import.php', ...( requests ? [ 'demo-requests.php' ] : [] ) ];
		steps.push( {
			step: 'runPHP',
			code:
				`<?php require '${ WP }/wp-load.php';` +
				files.map( ( file ) => ` require '/demo-content/${ file }';` ).join( '' ),
		} );
	}

	writeFileSync(
		join( work, 'blueprint.json' ),
		JSON.stringify( { preferredVersions: { wp: WP_VERSION, php: PHP_VERSION }, steps } )
	);

	const args = [
		CLI,
		'server',
		`--port=${ port }`,
		`--wp=${ WP_VERSION }`,
		`--php=${ PHP_VERSION }`,
		`--blueprint=${ join( work, 'blueprint.json' ) }`,
		'--blueprint-may-read-adjacent-files',
		...[ 'WP_DEBUG', 'WP_DEBUG_LOG', 'AUTOMATIC_UPDATER_DISABLED' ].flatMap( ( name ) => [ '--define-bool', name, 'true' ] ),
		...[ 'WP_DEBUG_DISPLAY' ].flatMap( ( name ) => [ '--define-bool', name, 'false' ] ),
		...before.flatMap( ( [ host, vfs ] ) => [ '--mount-dir-before-install', host, vfs ] ),
		...mounts.flatMap( ( [ host, vfs ] ) => [ '--mount-dir', host, vfs ] ),
	];

	const child = spawn( process.execPath, args, { stdio: [ 'ignore', 'pipe', 'pipe' ] } );
	let output = '';
	for ( const stream of [ child.stdout, child.stderr ] ) {
		stream.on( 'data', ( chunk ) => {
			output += chunk;
			if ( ! quiet ) {
				process.stdout.write( chunk );
			}
		} );
	}

	const url = `http://127.0.0.1:${ port }`;
	const stop = async () => {
		if ( child.exitCode === null ) {
			const closed = new Promise( ( done ) => child.once( 'exit', done ) );
			// Playground starts worker threads and helpers; on Windows the whole tree has to be ended.
			if ( process.platform === 'win32' ) {
				spawnSync( 'taskkill', [ '/pid', String( child.pid ), '/T', '/F' ] );
			} else {
				child.kill( 'SIGTERM' );
			}
			await closed;
		}
		rmSync( work, { recursive: true, force: true } );
	};

	for ( const started = Date.now(); ; ) {
		if ( child.exitCode !== null ) {
			throw new Error( `WordPress did not start:\n${ output }` );
		}
		if ( Date.now() - started > 180000 ) {
			await stop();
			throw new Error( `WordPress did not answer within 3 minutes:\n${ output }` );
		}
		// The CLI prints this line once the blueprint has finished.
		if ( /Ready!|is running on/i.test( output ) ) {
			break;
		}
		await new Promise( ( done ) => setTimeout( done, 250 ) );
	}

	return { url, stop, output: () => output, child };
}

if ( process.argv[ 1 ] && resolve( process.argv[ 1 ] ) === fileURLToPath( import.meta.url ) ) {
	const flags = process.argv.slice( 2 );
	const port = Number( flags.find( ( flag ) => flag.startsWith( '--port=' ) )?.slice( 7 ) || 9400 );
	const contentDir = join( ROOT, '.site/wp-content' );

	if ( flags.includes( '--reset' ) && existsSync( contentDir ) ) {
		rmSync( contentDir, { recursive: true, force: true } );
		console.log( 'Deleted the old local site. Building a new one from content/ ...' );
	}

	const site = await startSite( { port, contentDir, quiet: false } );
	console.log( `\nSite:  ${ site.url }\nAdmin: ${ site.url }/wp-admin/ (user "admin", password "password", local only)` );
	console.log( 'Press Ctrl+C to stop.' );
	process.on( 'SIGINT', async () => {
		await site.stop();
		process.exit( 0 );
	} );
}
