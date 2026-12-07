/**
 * Adds the text of every Meridian field block to the content Rank Math analyses in the block
 * editor (its `rank_math_content` filter). Block data is flat (`cards_0_title`) or nested; both
 * are read. Headings become h2, item titles h3, links anchors, images <img> with their alt text.
 * Enqueued only in the block editor, only when Rank Math is active (inc/rank-math.php).
 */
( function ( wp ) {
	if ( ! wp || ! wp.hooks || ! wp.data ) {
		return;
	}

	var HEADINGS = { heading: 'h2' };
	var ITEM_TITLES = { title: 'h3', question: 'h3' };
	var TEXT = [ 'eyebrow', 'intro', 'text', 'body', 'answer', 'quote', 'name', 'role', 'company', 'figure', 'label' ];
	var IMAGES = [ 'image', 'background', 'photo' ];

	function esc( value ) {
		return String( value ).replace( /&/g, '&amp;' ).replace( /</g, '&lt;' ).replace( />/g, '&gt;' );
	}

	/** Field name without the field-key prefix or the repeater row prefix (`cards_0_title` -> `title`). */
	function fieldName( key ) {
		var name = key.replace( /^field_meridian_[a-z-]+_/, '' );
		var row = name.match( /_\d+_([a-z_]+)$/ );
		return row ? row[ 1 ] : name;
	}

	function image( id ) {
		var media = wp.data.select( 'core' ) && wp.data.select( 'core' ).getMedia ? wp.data.select( 'core' ).getMedia( Number( id ) ) : null;
		return media && media.source_url ? '<img src="' + esc( media.source_url ) + '" alt="' + esc( media.alt_text || '' ) + '">' : '';
	}

	function render( data ) {
		var html = '';
		Object.keys( data || {} ).forEach( function ( key ) {
			var value = data[ key ];
			if ( '_' === key.charAt( 0 ) || null === value || '' === value ) {
				return;
			}
			var name = fieldName( key );
			if ( Array.isArray( value ) ) {
				value.forEach( function ( row ) {
					html += 'object' === typeof row ? render( row ) : '';
				} );
				return;
			}
			if ( 'object' === typeof value ) {
				html += value.url ? '<p><a href="' + esc( value.url ) + '">' + esc( value.title || value.url ) + '</a></p>' : render( value );
				return;
			}
			if ( -1 !== IMAGES.indexOf( name ) ) {
				html += image( value );
				return;
			}
			if ( 'string' !== typeof value || 0 === value.indexOf( 'field_' ) ) {
				return;
			}
			if ( HEADINGS[ name ] || ITEM_TITLES[ name ] ) {
				var tag = HEADINGS[ name ] || ITEM_TITLES[ name ];
				html += '<' + tag + '>' + esc( value ) + '</' + tag + '>';
			} else if ( 'body' === name || 'answer' === name ) {
				html += value; // Rich text fields already hold HTML.
			} else if ( -1 !== TEXT.indexOf( name ) ) {
				html += '<p>' + esc( value ) + '</p>';
			}
		} );
		return html;
	}

	function meridianText( blocks ) {
		return ( blocks || [] ).map( function ( block ) {
			var own = 0 === block.name.indexOf( 'meridian/' ) && block.attributes && block.attributes.data ? render( block.attributes.data ) : '';
			return own + meridianText( block.innerBlocks );
		} ).join( '' );
	}

	wp.hooks.addFilter( 'rank_math_content', 'meridian/field-blocks', function ( content ) {
		var editor = wp.data.select( 'core/block-editor' );
		return editor ? content + meridianText( editor.getBlocks() ) : content;
	}, 12 );
} )( window.wp );
