/* global jQuery, wp */
( function ( $ ) {
	'use strict';

	$( document ).on( 'click', '.mwm-term-gambar-upload', function ( event ) {
		event.preventDefault();

		var $field = $( this ).closest( '.mwm-term-gambar-field' );
		var frame  = wp.media( {
			title: 'Pilih Gambar',
			button: { text: 'Gunakan Gambar' },
			library: { type: 'image' },
			multiple: false
		} );

		frame.on( 'select', function () {
			var attachment = frame.state().get( 'selection' ).first().toJSON();
			var previewUrl = attachment.url;

			if ( attachment.sizes && attachment.sizes.medium ) {
				previewUrl = attachment.sizes.medium.url;
			}

			$field.find( '.mwm-term-gambar-input' ).val( attachment.url );
			$field.find( '.mwm-term-gambar-preview' ).html(
				$( '<img>' ).attr( 'src', previewUrl ).attr( 'alt', '' )
			);
			$field.find( '.mwm-term-gambar-remove' ).show();
			$field.find( '.mwm-term-gambar-button-text' ).text( 'Ganti Gambar' );
		} );

		frame.open();
	} );

	$( document ).on( 'click', '.mwm-term-gambar-remove', function ( event ) {
		event.preventDefault();

		var $field = $( this ).closest( '.mwm-term-gambar-field' );

		$field.find( '.mwm-term-gambar-input' ).val( '' );
		$field.find( '.mwm-term-gambar-preview' ).empty();
		$field.find( '.mwm-term-gambar-button-text' ).text( 'Pilih Gambar' );
		$( this ).hide();
	} );
}( jQuery ) );
