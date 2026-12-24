/**
 * Creates installable zip files in dist/. Needs no extra packages.
 * A zip file is a list of compressed files followed by a table of contents.
 */
import { mkdirSync, readFileSync, readdirSync, writeFileSync } from 'node:fs';
import { join, relative } from 'node:path';
import { crc32, deflateRawSync } from 'node:zlib';
import { ROOT } from './site.mjs';

const DOS_DATE = ( ( 2026 - 1980 ) << 9 ) | ( 12 << 5 ) | 23;

function zip( folder, target ) {
	const parent = join( folder, '..' );
	const files = readdirSync( folder, { recursive: true, withFileTypes: true } )
		.filter( ( entry ) => entry.isFile() )
		.map( ( entry ) => join( entry.parentPath, entry.name ) )
		.sort();

	const parts = [];
	const table = [];
	let offset = 0;

	for ( const file of files ) {
		const name = Buffer.from( relative( parent, file ).replaceAll( '\\', '/' ) );
		const data = readFileSync( file );
		const packed = deflateRawSync( data, { level: 9 } );

		// The same 26 bytes describe the file in both places.
		const info = Buffer.alloc( 26 );
		info.writeUInt16LE( 20, 0 ); // Version needed.
		info.writeUInt16LE( 0x0800, 2 ); // File names are UTF-8.
		info.writeUInt16LE( 8, 4 ); // Compression method "deflate".
		info.writeUInt16LE( DOS_DATE, 8 );
		info.writeUInt32LE( crc32( data ), 10 );
		info.writeUInt32LE( packed.length, 14 );
		info.writeUInt32LE( data.length, 18 );
		info.writeUInt16LE( name.length, 22 );

		parts.push( Buffer.from( 'PK\x03\x04', 'latin1' ), info, name, packed );

		const rest = Buffer.alloc( 14 );
		rest.writeUInt32LE( 0o100644 * 0x10000, 6 ); // Normal file permissions.
		rest.writeUInt32LE( offset, 10 );
		table.push( Buffer.from( 'PK\x01\x02\x14\x03', 'latin1' ), info, rest, name );
		offset += 30 + name.length + packed.length;
	}

	const directory = Buffer.concat( table );
	const end = Buffer.alloc( 22 );
	end.write( 'PK\x05\x06', 'latin1' );
	end.writeUInt16LE( files.length, 8 );
	end.writeUInt16LE( files.length, 10 );
	end.writeUInt32LE( directory.length, 12 );
	end.writeUInt32LE( offset, 16 );

	const result = Buffer.concat( [ ...parts, directory, end ] );
	writeFileSync( target, result );
	console.log( `${ relative( ROOT, target ) }: ${ files.length } files, ${ ( result.length / 1024 ).toFixed( 0 ) } KB` );
}

mkdirSync( join( ROOT, 'dist' ), { recursive: true } );
zip( join( ROOT, 'theme/wrenhollow' ), join( ROOT, 'dist/wrenhollow.zip' ) );
zip( join( ROOT, 'plugin/wrenhollow-appointments' ), join( ROOT, 'dist/wrenhollow-appointments.zip' ) );
