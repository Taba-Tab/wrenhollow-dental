/**
 * Shows the real phone number, address and hours in the editor instead of a placeholder.
 * The values are changed under Settings > Clinic details.
 */
( function ( blocks ) {
	const values = window.wrenhollowClinicDetails || {};

	blocks.registerBlockBindingsSource( {
		name: 'wrenhollow/clinic-details',
		getValues( { bindings } ) {
			const result = {};
			for ( const [ attribute, binding ] of Object.entries( bindings ) ) {
				result[ attribute ] = values[ binding.args.key ];
			}
			return result;
		},
		canUserEditValue: () => false,
	} );
} )( window.wp.blocks );
