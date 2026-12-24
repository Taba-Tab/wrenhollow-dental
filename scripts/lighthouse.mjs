/**
 * Measures the home page with Lighthouse (mobile) and saves the scores.
 *   node scripts/lighthouse.mjs [url] [runs]
 */
import { launch } from 'chrome-launcher';
import lighthouse from 'lighthouse';
import { mkdirSync, writeFileSync } from 'node:fs';
import { join } from 'node:path';
import { ROOT } from './site.mjs';

const [ url = 'http://127.0.0.1:9400/', runs = '3' ] = process.argv.slice( 2 );
const chrome = await launch( { chromeFlags: [ '--headless=new' ] } );
const results = [];

try {
	// One after another: parallel runs would slow each other down and distort the result.
	for ( let i = 0; i < Number( runs ); i++ ) {
		const { lhr } = await lighthouse( url, { port: chrome.port, logLevel: 'error' } );
		results.push( {
			scores: Object.fromEntries( Object.values( lhr.categories ).map( ( { id, score } ) => [ id, Math.round( score * 100 ) ] ) ),
			metrics: Object.fromEntries(
				[ 'first-contentful-paint', 'largest-contentful-paint', 'total-blocking-time', 'cumulative-layout-shift', 'server-response-time' ].map( ( id ) => [ id, lhr.audits[ id ]?.displayValue ] )
			),
			failed: Object.values( lhr.audits )
				.filter( ( { score, scoreDisplayMode } ) => score !== null && score < 0.9 && scoreDisplayMode !== 'informative' )
				.map( ( { id, displayValue = '' } ) => `${ id } ${ displayValue }`.trim() ),
		} );
	}
} finally {
	await chrome.kill();
}

results.sort( ( a, b ) => a.scores.performance - b.scores.performance );
const median = results[ Math.floor( results.length / 2 ) ];
mkdirSync( join( ROOT, 'docs' ), { recursive: true } );
writeFileSync( join( ROOT, 'docs/lighthouse.json' ), JSON.stringify( { url, runs: results.length, all: results.map( ( { scores } ) => scores ), median }, null, 2 ) + '\n' );
console.log( JSON.stringify( { all: results.map( ( { scores } ) => scores ), median }, null, 2 ) );
