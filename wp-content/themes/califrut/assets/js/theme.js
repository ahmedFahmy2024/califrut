/* Mobile menu: the toggle, Escape to close, and closing after a same-page link. */
( function () {
	'use strict';

	const button = document.querySelector( '.menu-toggle' );
	const menu = document.getElementById( 'site-menu' );
	if ( ! button || ! menu ) {
		return;
	}
	const setOpen = ( open ) => {
		button.setAttribute( 'aria-expanded', String( open ) );
		menu.classList.toggle( 'is-open', open );
	};
	button.addEventListener( 'click', () => setOpen( button.getAttribute( 'aria-expanded' ) !== 'true' ) );
	document.addEventListener( 'keydown', ( event ) => {
		if ( event.key === 'Escape' && menu.classList.contains( 'is-open' ) ) {
			setOpen( false );
			button.focus();
		}
	} );
	menu.addEventListener( 'click', ( event ) => {
		if ( event.target.closest( 'a' ) ) {
			setOpen( false );
		}
	} );
}() );
