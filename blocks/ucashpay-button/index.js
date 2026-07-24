( function ( blocks, element, components ) {
	var el = element.createElement;

	blocks.registerBlockType( 'ucashpay/button', {
		edit: function ( props ) {
			var a = props.attributes;
			function set( name, value ) {
				var next = {};
				next[ name ] = value;
				props.setAttributes( next );
			}
			return el(
				'div',
				{ className: 'ucashpay-block' },
				el( components.TextControl, { label: 'Amount', value: a.amount, onChange: function ( v ) { set( 'amount', v ); } } ),
				el( components.TextControl, { label: 'Currency', value: a.currency, onChange: function ( v ) { set( 'currency', v ); } } ),
				el( components.TextControl, { label: 'Title', value: a.title, onChange: function ( v ) { set( 'title', v ); } } ),
				el( components.TextControl, { label: 'Button text', value: a.buttonText, onChange: function ( v ) { set( 'buttonText', v ); } } ),
				el( 'div', { className: 'ucashpay-button', style: { marginTop: '8px', display: 'inline-block' } }, a.buttonText || 'Pay with U.CASH' )
			);
		},
		save: function () {
			return null;
		},
	} );
} )( window.wp.blocks, window.wp.element, window.wp.components );
