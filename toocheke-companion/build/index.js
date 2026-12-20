( function ( wp, config ) {
	const { registerBlockType } = wp.blocks;
	const { createElement: h, Fragment } = wp.element;
	const { InspectorControls, useBlockProps } = wp.blockEditor;
	const { PanelBody, SelectControl, TextControl, Placeholder, Disabled, Spinner } = wp.components;
	const { useSelect } = wp.data;
	const { __ } = wp.i18n;
	const ServerSideRender = ( wp.editor && wp.editor.ServerSideRender ) || wp.serverSideRender;
	const domain = 'toocheke-companion';
	const ui = { __nextHasNoMarginBottom: true, __next40pxDefaultSize: true };

	// Line icons on a 24px grid, in the same style as core block icons.
	const panel = '<rect x="3.5" y="4.5" width="17" height="15" rx="2"/>';
	const icons = {
		'all-series-block': '<rect x="3.5" y="7.5" width="12" height="13" rx="1.5"/><path d="M3.5 14h12M9.5 7.5V14M8 4.5h11a1.5 1.5 0 011.5 1.5v10.5"/>',
		'all-chapters-block': '<rect x="3.5" y="5" width="3.5" height="3.5" rx=".8"/><rect x="3.5" y="10.3" width="3.5" height="3.5" rx=".8"/><rect x="3.5" y="15.6" width="3.5" height="3.5" rx=".8"/><path d="M10 6.8h10.5M10 12h10.5M10 17.3h10.5"/>',
		'latest-chapters-block': '<path d="M4 7h9M4 12h13M4 17h9"/><path d="M19 3v6M16 6h6"/>',
		'first-comic-block': '<rect x="7" y="4.5" width="13.5" height="15" rx="2"/><path d="M7 12h13.5M13.7 4.5V12M3.5 5v14"/>',
		'latest-comic-block': '<g transform="matrix(-1 0 0 1 24 0)"><rect x="7" y="4.5" width="13.5" height="15" rx="2"/><path d="M7 12h13.5M13.7 4.5V12M3.5 5v14"/></g>',
		'latest-comics-block': '<rect x="3.5" y="6" width="5" height="12" rx="1.2"/><rect x="9.5" y="6" width="5" height="12" rx="1.2"/><rect x="15.5" y="6" width="5" height="12" rx="1.2"/>',
		'top-ten-comics-block': '<path d="M8 4.5h8v5a4 4 0 01-8 0z"/><path d="M8 6.5H4.5V8a3 3 0 003 3M16 6.5h3.5V8a3 3 0 01-3 3M12 13.5V17M8.5 20h7M10 17h4"/>',
		'scheduled-comics-block': '<rect x="3.5" y="5" width="17" height="15.5" rx="2"/><path d="M3.5 10h17M8 3v4M16 3v4"/><circle cx="12" cy="15.2" r="2.7"/><path d="M12 14v1.3l.9.5"/>',
		'comic-archive-block': '<rect x="3.5" y="4" width="17" height="4" rx="1"/><path d="M5 8v10.5A1.5 1.5 0 006.5 20h11a1.5 1.5 0 001.5-1.5V8M9.5 12h5"/>',
		'collection-archive-block': '<path d="M3.5 7.5A1.5 1.5 0 015 6h4l2 2h8a1.5 1.5 0 011.5 1.5V18a1.5 1.5 0 01-1.5 1.5H5A1.5 1.5 0 013.5 18z"/><path d="M3.5 11h17"/>',
		'chapter-archive-block': '<path d="M6 3.5h8l4.5 4.5v12a1 1 0 01-1 1h-11a1 1 0 01-1-1v-15a1 1 0 011-1z"/><path d="M14 3.5V8h4.5"/><path d="M9 13h6M9 16.5h6"/>',
		'tag-archive-block': '<path d="M3.5 12.2V5.5a2 2 0 012-2h6.7l8.3 8.3a1.5 1.5 0 010 2.1l-6.6 6.6a1.5 1.5 0 01-2.1 0z"/><circle cx="8.5" cy="8.5" r="1.2"/>',
		'location-archive-block': '<path d="M12 21s6.5-5.6 6.5-11a6.5 6.5 0 00-13 0c0 5.4 6.5 11 6.5 11z"/><circle cx="12" cy="10" r="2.3"/>',
		'character-archive-block': '<circle cx="12" cy="8.5" r="3.5"/><path d="M5 20c.8-3.6 3.7-5.5 7-5.5s6.2 1.9 7 5.5"/>',
		'characters-block': '<circle cx="9" cy="8.5" r="3"/><path d="M3.5 19.5c.6-3 2.9-4.7 5.5-4.7s4.9 1.7 5.5 4.7"/><circle cx="17" cy="9.5" r="2.4"/><path d="M16 14.9c2.4-.2 4.2 1.2 4.7 3.8"/>',
		'current-year-block': '<rect x="3.5" y="5" width="17" height="15.5" rx="2"/><path d="M3.5 10h17M8 3v4M16 3v4"/><path d="M7.5 14h2M11 14h2M14.5 14h2M7.5 17h2M11 17h2"/>',
		'like-button-block': '<path d="M12 20s-7.5-4.6-7.5-10.2A4.3 4.3 0 0112 7.6a4.3 4.3 0 017.5 2.2C19.5 15.4 12 20 12 20z"/>',
		'continue-reading-block': '<path d="M6.5 3.5h11v17L12 16.5l-5.5 4z"/><path d="M10.5 8v4.5l3.5-2.2z"/>',
		'all-manga-series-block': '<path d="M6.5 3.5H18a1.5 1.5 0 011.5 1.5v14a1.5 1.5 0 01-1.5 1.5H6.5a2 2 0 01-2-2v-13a2 2 0 012-2z"/><path d="M4.5 18.5a2 2 0 012-2h13"/><path d="M9 8h6"/>',
		'popular-manga-series-block': '<path d="M6.5 3.5H18a1.5 1.5 0 011.5 1.5v14a1.5 1.5 0 01-1.5 1.5H6.5a2 2 0 01-2-2v-13a2 2 0 012-2z"/><path d="M4.5 18.5a2 2 0 012-2h13"/><path d="M12.00 7.20L12.87 9.30L15.14 9.48L13.41 10.96L13.94 13.17L12.00 11.98L10.06 13.17L10.59 10.96L8.86 9.48L11.13 9.30z"/>',
		'popular-manga-volumes-block': '<rect x="4" y="9" width="5" height="11" rx="1.2"/><rect x="10.5" y="9" width="5" height="11" rx="1.2"/><path d="M18.00 3.00L18.79 4.91L20.85 5.07L19.28 6.42L19.76 8.43L18.00 7.35L16.24 8.43L16.72 6.42L15.15 5.07L17.21 4.91z"/>',
		'popular-manga-chapters-block': '<path d="M6 3.5h8l4.5 4.5v12a1 1 0 01-1 1h-11a1 1 0 01-1-1v-15a1 1 0 011-1z"/><path d="M14 3.5V8h4.5"/><path d="M12.00 11.00L12.79 12.91L14.85 13.07L13.28 14.42L13.76 16.43L12.00 15.35L10.24 16.43L10.72 14.42L9.15 13.07L11.21 12.91z"/>',
		'first-manga-series-block': '<path d="M9.5 3.5H18a1.5 1.5 0 011.5 1.5v14a1.5 1.5 0 01-1.5 1.5H9.5a2 2 0 01-2-2v-13a2 2 0 012-2z"/><path d="M7.5 18.5a2 2 0 012-2h10M3.5 5v14"/>',
		'latest-manga-series-block': '<g transform="matrix(-1 0 0 1 24 0)"><path d="M9.5 3.5H18a1.5 1.5 0 011.5 1.5v14a1.5 1.5 0 01-1.5 1.5H9.5a2 2 0 01-2-2v-13a2 2 0 012-2z"/><path d="M7.5 18.5a2 2 0 012-2h10M3.5 5v14"/></g>',
		'first-manga-volume-block': '<path d="M7 9l-2.5 3L7 15"/><rect x="10" y="5" width="4.5" height="15" rx="1.2"/><rect x="15.5" y="5" width="4.5" height="15" rx="1.2"/>',
		'latest-manga-volume-block': '<g transform="matrix(-1 0 0 1 24 0)"><path d="M7 9l-2.5 3L7 15"/><rect x="10" y="5" width="4.5" height="15" rx="1.2"/><rect x="15.5" y="5" width="4.5" height="15" rx="1.2"/></g>',
		'all-manga-volumes-block': '<rect x="3.5" y="5" width="4.5" height="15" rx="1.2"/><rect x="9.75" y="5" width="4.5" height="15" rx="1.2"/><rect x="15.8" y="5.5" width="4.5" height="14.5" rx="1.2" transform="rotate(8 18 12)"/>',
		'all-manga-chapters-block': '<path d="M12 6.5C10 5 7 4.5 3.5 5v12.5c3.5-.5 6.5 0 8.5 1.5 2-1.5 5-2 8.5-1.5V5C17 4.5 14 5 12 6.5zM12 6.5V19"/><path d="M6.5 9.3c1.3-.1 2.6.1 3.5.6M14 9.9c.9-.5 2.2-.7 3.5-.6"/>',
		'notify-signup-block': '<rect x="3.5" y="5.5" width="17" height="13" rx="2"/><path d="M4 7.5l8 5.8 8-5.8"/>',
		'notify-confirmed-block': '<rect x="3.5" y="5.5" width="17" height="13" rx="2"/><path d="M8.2 12.3l2.7 2.6 5-5.4"/>',
		'notify-unsubscribed-block': '<path d="M13.5 18.5h-8a2 2 0 01-2-2v-9a2 2 0 012-2h13a2 2 0 012 2v5.5"/><path d="M4 7.5l8 5.8 7.5-5.4"/><circle cx="17.5" cy="17.5" r="3.5"/><path d="M15 20l5-5"/>',
		'notify-manage-block': '<path d="M4 7h9M17 7h3M4 17h3M11 17h9"/><circle cx="15" cy="7" r="2"/><circle cx="9" cy="17" r="2"/>',
	};
	const icon = ( slug ) =>
		h( 'svg', {
			xmlns: 'http://www.w3.org/2000/svg',
			viewBox: '0 0 24 24',
			width: 24,
			height: 24,
			style: { fill: 'none', stroke: 'currentColor', strokeWidth: 1.5, strokeLinecap: 'round', strokeLinejoin: 'round' },
			'aria-hidden': true,
			focusable: false,
			dangerouslySetInnerHTML: { __html: icons[ slug ] || panel },
		} );

	// Dropdown of posts (stored as ID) or terms (stored as slug).
	function EntitySelect( { field, value, onChange } ) {
		const [ kind, name ] = field.control.split( ':' );
		const isPost = kind === 'post';
		const records = useSelect(
			( select ) => select( 'core' ).getEntityRecords( isPost ? 'postType' : 'taxonomy', name, { per_page: -1, _fields: 'id,slug,name,title' } ),
			[ kind, name ]
		);
		const options = [ { label: records ? __( '— Select —', domain ) : __( 'Loading…', domain ), value: '' } ];
		( records || [] ).forEach( ( r ) => options.push( { label: isPost ? r.title.rendered || '#' + r.id : r.name, value: String( isPost ? r.id : r.slug ) } ) );
		if ( value && records && ! options.some( ( o ) => o.value === String( value ) ) ) {
			options.push( { label: String( value ), value: String( value ) } );
		}
		return h( SelectControl, { ...ui, label: field.label, help: field.help, value: value ? String( value ) : '', options, onChange: ( v ) => onChange( isPost ? parseInt( v, 10 ) || undefined : v ) } );
	}

	function Field( { field, value, onChange } ) {
		const { control, label, help } = field;
		if ( control === 'select' ) {
			return h( SelectControl, { ...ui, label, help, value: value || '', onChange, options: field.options.map( ( o ) => ( { value: o[ 0 ], label: o[ 1 ] } ) ) } );
		}
		if ( control === 'string' ) {
			return h( TextControl, { ...ui, label, help, value: value || '', onChange } );
		}
		if ( control === 'number' ) {
			return h( TextControl, { ...ui, label, help, type: 'number', min: 1, value: value || '', onChange: ( v ) => onChange( parseInt( v, 10 ) || undefined ) } );
		}
		return h( EntitySelect, { field, value, onChange } );
	}

	Object.keys( config ).forEach( ( slug ) => {
		const name = 'toocheke-companion/' + slug;
		const { fields, note } = config[ slug ];
		const keys = Object.keys( fields );

		registerBlockType( name, {
			icon: icon( slug ),
			edit: ( { attributes, setAttributes } ) => {
				const controls = keys.map( ( k ) => h( Field, { key: k, field: fields[ k ], value: attributes[ k ], onChange: ( v ) => setAttributes( { [ k ]: v } ) } ) );
				const { title, description } = wp.blocks.getBlockType( name );
				const missing = keys.some( ( k ) => fields[ k ].required && ! attributes[ k ] );
				// Empty values are left out so the server applies its own defaults.
				const attrs = Object.fromEntries( Object.entries( attributes ).filter( ( [ , v ] ) => v !== undefined && v !== null && v !== '' ) );
				const empty = () => h( Placeholder, { icon: icon( slug ), label: title, instructions: __( 'Nothing to display yet.', domain ) + ( note ? ' ' + note : '' ) } );

				return h(
					Fragment,
					null,
					keys.length > 0 && h( InspectorControls, null, h( PanelBody, { title: __( 'Settings', domain ) }, controls ) ),
					h(
						'div',
						useBlockProps( { className: 'toocheke-block' } ),
						missing
							? h( Placeholder, { icon: icon( slug ), label: title, instructions: description }, controls )
							: h(
								Fragment,
								null,
								h( Disabled, null, ServerSideRender
									? h( ServerSideRender, { block: name, attributes: attrs, EmptyResponsePlaceholder: empty, LoadingResponsePlaceholder: () => h( Placeholder, { icon: icon( slug ), label: title }, h( Spinner ) ) } )
									: empty() ),
								note && h( 'p', { className: 'toocheke-block-note' }, note )
							)
					)
				);
			},
			save: () => null,
		} );
	} );
} )( window.wp, window.toochekeBlocks || {} );
