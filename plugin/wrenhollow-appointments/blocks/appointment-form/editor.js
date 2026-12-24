/**
 * The block in the editor: the real form as a preview, with its texts in the sidebar.
 * Written without a build step, so it can be changed directly.
 */
( function ( wp ) {
	const { createElement: el } = wp.element;
	const { InspectorControls, useBlockProps } = wp.blockEditor;
	const { Disabled, PanelBody, TextareaControl, TextControl } = wp.components;
	const { __ } = wp.i18n;
	const ServerSideRender = wp.serverSideRender;

	wp.blocks.registerBlockType( 'wrenhollow/appointment-form', {
		edit( { attributes, setAttributes, name } ) {
			const control = ( Component, key, label ) =>
				el( Component, {
					key,
					label,
					value: attributes[ key ],
					onChange: ( value ) => setAttributes( { [ key ]: value } ),
				} );

			return el(
				'div',
				useBlockProps(),
				el(
					InspectorControls,
					null,
					el(
						PanelBody,
						{ title: __( 'Form texts', 'wrenhollow-appointments' ) },
						control( TextareaControl, 'medicalNotice', __( 'Note about medical details', 'wrenhollow-appointments' ) ),
						control( TextControl, 'buttonLabel', __( 'Button', 'wrenhollow-appointments' ) ),
						control( TextControl, 'successTitle', __( 'Thank-you heading', 'wrenhollow-appointments' ) ),
						control( TextareaControl, 'successText', __( 'Thank-you text', 'wrenhollow-appointments' ) )
					)
				),
				el( Disabled, null, el( ServerSideRender, { block: name, attributes } ) )
			);
		},
		save: () => null,
	} );
} )( window.wp );
