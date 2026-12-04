/**
 * Show the values of the theme's block bindings sources in the editor.
 */
( function () {
	if ( ! window.wp || ! wp.blocks || ! wp.blocks.registerBlockBindingsSource ) {
		return;
	}

	wp.blocks.registerBlockBindingsSource( {
		name: 'hemingway-blocks/copyright',
		getValues: function ( args ) {
			var values = {};
			Object.keys( args.bindings ).forEach( function ( attribute ) {
				values[ attribute ] = window.hemingwayBlocksBindings ? window.hemingwayBlocksBindings.copyright : '';
			} );
			return values;
		},
	} );
} )();
