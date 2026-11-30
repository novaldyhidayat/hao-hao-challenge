/**
 * Vanilla admin repeater + WordPress media picker.
 * No build step, no dependencies beyond wp.media (WordPress core).
 *
 * Repeater supports: add / edit / delete / REORDER (move up/down).
 * Reordering renumbers input names + data-name attributes after every move,
 * including NESTED repeaters (e.g. pricing feature lists), preserving values
 * and association. Keyboard-accessible (real <button>s + Alt+Arrow shortcut).
 */
( function () {
	'use strict';

	function onReady( fn ) {
		if ( document.readyState !== 'loading' ) { fn(); }
		else { document.addEventListener( 'DOMContentLoaded', fn ); }
	}

	// ---------- Pure helpers (no DOM) -------------------------------------
	function escapeRegExp( s ) {
		return s.replace( /[.*+?^${}()|[\]\\]/g, '\\$&' );
	}

	// Mirror WordPress sanitize_html_class for id rebuilding.
	function sanitizeClassJS( s ) {
		return s.replace( /[^A-Za-z0-9_-]/g, '_' ).replace( /_+/g, '_' ).replace( /^_+|_+$/g, '' );
	}

	function rebuildIdsAndLabels( scope ) {
		scope.querySelectorAll( '[name][id]' ).forEach( function ( el ) {
			var newId = sanitizeClassJS( el.name );
			if ( newId ) { el.id = newId; }
		} );
		scope.querySelectorAll( 'label[for]' ).forEach( function ( label ) {
			var holder = label.parentNode;
			var inp = holder && holder.querySelector ? holder.querySelector( '[id]' ) : null;
			if ( inp && inp.id ) { label.setAttribute( 'for', inp.id ); }
		} );
	}

	/**
	 * Rewrite "<base>[<number>]" -> "<base>[<index>]" in a name string.
	 * Pure; safe for nested names. Exposed for testing.
	 */
	function replaceIndexSegment( name, base, index ) {
		var re = new RegExp( escapeRegExp( base ) + '\\[\\d+\\]', 'g' );
		return name.replace( re, base + '[' + index + ']' );
	}

	function directChildRows( rowsContainer ) {
		var out = [];
		for ( var i = 0; i < rowsContainer.children.length; i++ ) {
			var el = rowsContainer.children[ i ];
			if ( el.classList && el.classList.contains( 'nvd-repeater__row' ) ) { out.push( el ); }
		}
		return out;
	}

	/** Pure mirror of the PHP repeater limit rule. */
	function canAddRow( count, limit ) {
		var max = parseInt( limit, 10 );
		return ! isNaN( max ) && max > 0 ? count < max : true;
	}

	function nextIndex( container ) {
		var rows = directChildRows( container );
		var max = -1;
		rows.forEach( function ( row ) {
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

	// ---------- Renumbering (this level + nested) -------------------------
	function renumberRepeater( rowsContainer ) {
		var base = rowsContainer.getAttribute( 'data-name' );
		if ( ! base ) { return; }

		var rows = directChildRows( rowsContainer );

		rows.forEach( function ( row, i ) {

			row.querySelectorAll( '[name]' ).forEach( function ( el ) {
				el.name = replaceIndexSegment( el.name, base, i );
			} );
			row.querySelectorAll( '[data-name]' ).forEach( function ( el ) {
				el.setAttribute( 'data-name', replaceIndexSegment( el.getAttribute( 'data-name' ), base, i ) );
			} );

			// Recurse into nested repeaters inside this row.
			row.querySelectorAll( '.nvd-repeater__rows' ).forEach( function ( nested ) {
				renumberRepeater( nested );
			} );

			// Rebuild accessibility ids + label associations after renumbering.
			rebuildIdsAndLabels( row );
		} );

		updateControls( rowsContainer );
	}

	function updateControls( rowsContainer ) {
		var rows = directChildRows( rowsContainer );
		rows.forEach( function ( row, i ) {
			// Only direct-level controls belonging to this row (not nested rows).
			var up = row.querySelector( ':scope > .nvd-repeater__move-up' );
			var down = row.querySelector( ':scope > .nvd-repeater__move-down' );
			if ( up ) { up.disabled = ( i === 0 ); }
			if ( down ) { down.disabled = ( i === rows.length - 1 ); }
		} );

		var repeater = rowsContainer.closest ? rowsContainer.closest( '.nvd-repeater' ) : null;
		if ( ! repeater ) { return; }
		var add = repeater.querySelector( ':scope > .nvd-repeater__add' );
		if ( add ) { add.disabled = ! canAddRow( rows.length, repeater.getAttribute( 'data-limit' ) ); }
	}

	function snapshotValues( row ) {
		var data = {};
		row.querySelectorAll( '[name]' ).forEach( function ( el, idx ) {
			data[ idx ] = ( el.type === 'checkbox' ) ? el.checked : el.value;
		} );
		return data;
	}

	function restoreValues( row, data ) {
		row.querySelectorAll( '[name]' ).forEach( function ( el, idx ) {
			if ( ! ( idx in data ) ) { return; }
			if ( el.type === 'checkbox' ) { el.checked = !! data[ idx ]; }
			else { el.value = data[ idx ]; }
		} );
	}

	// ---------- Reordering -------------------------------------------------
	function moveRow( row, dir ) {
		var rowsContainer = row.parentNode;
		if ( ! rowsContainer ) { return; }
		var rows = directChildRows( rowsContainer );
		var i = rows.indexOf( row );
		if ( i < 0 ) { return; }

		var target = i + dir;
		if ( target < 0 || target >= rows.length ) { return; }

		// Preserve user-entered values across the move.
		var movingValues = snapshotValues( row );
		var sibling = rows[ target ];
		var siblingValues = snapshotValues( sibling );

		if ( dir < 0 ) { rowsContainer.insertBefore( row, sibling ); }
		else { rowsContainer.insertBefore( sibling, row ); }

		// Renumber names + data-name across this level and nested repeaters.
		renumberRepeater( rowsContainer );

		// Re-apply preserved values after renumbering.
		restoreValues( row, movingValues );
		restoreValues( sibling, siblingValues );

		// Focus the matching control in the moved row (keyboard continuity).
		var btn = row.querySelector( dir < 0 ? '.nvd-repeater__move-up' : '.nvd-repeater__move-down' );
		if ( btn ) { btn.focus(); }
		updateControls( rowsContainer );
	}

	// ---------- Repeater: add / remove / reorder ---------------------------
	function addRow( repeater ) {
		var rowsContainer = repeater.querySelector( '.nvd-repeater__rows' );
		var template = repeater.querySelector( '.nvd-repeater__template' );
		if ( ! rowsContainer || ! template ) { return; }

		var html = template.innerHTML;
		var nestedToken = '__NESTED_INDEX__';
		var isNested = repeater.classList.contains( 'nvd-repeater--nested' );
		var token = isNested ? nestedToken : '__INDEX__';
		var index = nextIndex( rowsContainer );
		html = html.split( token ).join( index );

		var wrapper = document.createElement( 'div' );
		wrapper.innerHTML = html.trim();
		var node = wrapper.firstElementChild;
		if ( node ) { rowsContainer.appendChild( node ); }
		renumberRepeater( rowsContainer );
	}

	function removeRow( btn ) {
		var row = btn.closest( '.nvd-repeater__row' );
		if ( ! row || ! row.parentNode ) { return; }
		var rowsContainer = row.parentNode;
		var rows = directChildRows( rowsContainer );
		var i = rows.indexOf( row );
		row.parentNode.removeChild( row );
		renumberRepeater( rowsContainer );
		// Move focus to a neighbouring control for keyboard users.
		var remaining = directChildRows( rowsContainer );
		var focusRow = remaining[ Math.min( i, remaining.length - 1 ) ];
		if ( focusRow ) {
			var f = focusRow.querySelector( '.nvd-repeater__move-up, .nvd-repeater__remove' );
			if ( f ) { f.focus(); }
		}
	}

	document.addEventListener( 'click', function ( event ) {
		var addBtn = event.target.closest( '.nvd-repeater__add' );
		if ( addBtn ) { event.preventDefault(); var rep = addBtn.closest( '.nvd-repeater' ); if ( rep ) { addRow( rep ); } return; }

		var removeBtn = event.target.closest( '.nvd-repeater__remove' );
		if ( removeBtn ) { event.preventDefault(); removeRow( removeBtn ); return; }

		var upBtn = event.target.closest( '.nvd-repeater__move-up' );
		if ( upBtn ) { event.preventDefault(); var rU = upBtn.closest( '.nvd-repeater__row' ); if ( rU ) { moveRow( rU, -1 ); } return; }

		var downBtn = event.target.closest( '.nvd-repeater__move-down' );
		if ( downBtn ) { event.preventDefault(); var rD = downBtn.closest( '.nvd-repeater__row' ); if ( rD ) { moveRow( rD, 1 ); } return; }
	} );

	// Keyboard shortcut: Alt + ArrowUp / Alt + ArrowDown on any field reorders row.
	document.addEventListener( 'keydown', function ( event ) {
		if ( ! event.altKey ) { return; }
		if ( event.key !== 'ArrowUp' && event.key !== 'ArrowDown' ) { return; }
		var row = event.target && event.target.closest ? event.target.closest( '.nvd-repeater__row' ) : null;
		if ( ! row ) { return; }
		event.preventDefault();
		moveRow( row, event.key === 'ArrowUp' ? -1 : 1 );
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

	// Init control states on load.
	onReady( function () {
		document.querySelectorAll( '.nvd-repeater__rows' ).forEach( function ( c ) { updateControls( c ); } );
	} );

	// Expose pure helper for testing (no DOM needed). Harmless.
	window.nvdRepeaterRenumber = { replaceIndexSegment: replaceIndexSegment, escapeRegExp: escapeRegExp, canAddRow: canAddRow };
}() );
