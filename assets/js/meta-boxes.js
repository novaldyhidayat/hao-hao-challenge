/**
 * Vanilla admin repeater + WordPress media picker.
 * No build step, no dependencies beyond wp.media (WordPress core).
 */
( function () {
	'use strict';

	function onReady( fn ) {
		if ( document.readyState !== 'loading' ) { fn(); }
		else { document.addEventListener( 'DOMContentLoaded', fn ); }
	}

	// ---- Repeater: add / remove ------------------------------------------
	function nextIndex( container ) {
		var rows = container.querySelectorAll( ':scope > .nvd-repeater__row' );
		var max = -1;
		rows.forEach( function ( row ) {
			// Determine current highest numeric index from child input names.
			var inputs = row.querySelectorAll( '[name]' );
			inputs.forEach( function ( input ) {
				var m = input.name.match( /\[(\d+)\](?![\s\S]*\[\d+\])/g );
				if ( m && m.length ) {
					var last = m[ m.length - 1 ].match( /\d+/ );
					if ( last ) { max = Math.max( max, parseInt( last[ 0 ], 10 ) ); }
				}
			} );
		} );
		return max + 1;
	}

	function addRow( repeater ) {
		var rowsContainer = repeater.querySelector( '.nvd-repeater__rows' );
		var template = repeater.querySelector( '.nvd-repeater__template' );
		if ( ! rowsContainer || ! template ) { return; }

		var html = template.innerHTML;
		var nestedToken = '__NESTED_INDEX__';

		// Scope token replacement to this repeater level.
		var isNested = repeater.classList.contains( 'nvd-repeater--nested' );
		var token = isNested ? nestedToken : '__INDEX__';
		var index = nextIndex( rowsContainer );
		html = html.split( token ).join( index );

		var wrapper = document.createElement( 'div' );
		wrapper.innerHTML = html.trim();
		var node = wrapper.firstElementChild;
		if ( node ) { rowsContainer.appendChild( node ); }
	}

	document.addEventListener( 'click', function ( event ) {
		var addBtn = event.target.closest( '.nvd-repeater__add' );
		if ( addBtn ) {
			event.preventDefault();
			var repeater = addBtn.closest( '.nvd-repeater' );
			if ( repeater ) { addRow( repeater ); }
			return;
		}
		var removeBtn = event.target.closest( '.nvd-repeater__remove' );
		if ( removeBtn ) {
			event.preventDefault();
			var row = removeBtn.closest( '.nvd-repeater__row' );
			if ( row && row.parentNode ) { row.parentNode.removeChild( row ); }
		}
	} );

	// ---- Media picker -----------------------------------------------------
	var mediaFrame = null;

	document.addEventListener( 'click', function ( event ) {
		var selectBtn = event.target.closest( '.nvd-image-select' );
		var removeBtn = event.target.closest( '.nvd-image-remove' );

		if ( removeBtn ) {
			event.preventDefault();
			var fieldR = removeBtn.closest( '.nvd-image-field' );
			if ( fieldR ) {
				var inputR = fieldR.querySelector( '.nvd-image-id' );
				var previewR = fieldR.querySelector( '.nvd-image-preview' );
				if ( inputR ) { inputR.value = ''; }
				if ( previewR ) { previewR.innerHTML = ''; }
			}
			return;
		}

		if ( ! selectBtn ) { return; }
		event.preventDefault();

		if ( ! window.wp || ! window.wp.media ) { return; }

		var field = selectBtn.closest( '.nvd-image-field' );
		if ( ! field ) { return; }
		var input = field.querySelector( '.nvd-image-id' );
		var preview = field.querySelector( '.nvd-image-preview' );

		mediaFrame = window.wp.media( {
			title: 'Select image',
			button: { text: 'Use this image' },
			multiple: false,
			library: { type: 'image' }
		} );

		mediaFrame.on( 'select', function () {
			var attachment = mediaFrame.state().get( 'selection' ).first().toJSON();
			if ( input ) { input.value = attachment.id; }
			if ( preview ) {
				var url = ( attachment.sizes && attachment.sizes.thumbnail && attachment.sizes.thumbnail.url ) || attachment.url;
				preview.innerHTML = '<img src="' + url + '" alt="" />';
			}
		} );

		mediaFrame.open();
	} );

	onReady( function () {} );
}() );
