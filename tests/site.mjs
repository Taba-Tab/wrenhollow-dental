/** Starts the throwaway test site. Leave it running to make repeated test runs fast. */
import { startSite } from '../scripts/site.mjs';

const site = await startSite( { port: 9480, helper: true, quiet: false } );
for ( const signal of [ 'SIGINT', 'SIGTERM' ] ) {
	process.on( signal, async () => {
		await site.stop();
		process.exit( 0 );
	} );
}
