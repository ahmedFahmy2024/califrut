/**
 * Behaviour for the Califrut blocks. Every block is complete without this file;
 * it adds filtering, selection, the current month and inline form validation.
 */
( function () {
	'use strict';

	const MONTHS = [ 'Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec' ];
	const now = new Date().getMonth();
	const inSeason = ( el, month ) => ( el.dataset.months || '' )[ month ] !== '-';

	/* Current month, from the visitor's own date. */
	document.querySelectorAll( '[data-cf-calendar] [data-month]' ).forEach( ( cell ) => {
		if ( Number( cell.dataset.month ) !== now ) {
			return;
		}
		cell.classList.add( cell.tagName === 'TH' ? 'is-current' : 'cal-cell--now' );
		const label = document.createElement( 'span' );
		label.className = 'sr-only';
		label.textContent = ' (current month)';
		cell.append( label );
	} );

	document.querySelectorAll( '.product-card[data-months]' ).forEach( ( card ) => {
		if ( inSeason( card, now ) ) {
			card.querySelector( '.product-badge' ).classList.add( 'product-badge--now' );
			card.querySelector( '.product-badge-label' ).textContent = card.dataset.months[ now ] === 'E' ? 'Extended harvest now · main' : 'In harvest now ·';
		}
	} );

	/* Harvest calendar: pills, filters and the in-season quote link. */
	document.querySelectorAll( '.calendar-shell' ).forEach( ( calendar ) => {
		const rows = [ ...calendar.querySelectorAll( 'tbody tr' ) ];
		const items = [ ...rows, ...calendar.querySelectorAll( '.cal-mobile-card' ) ];
		const current = rows.filter( ( row ) => inSeason( row, now ) );

		const pills = calendar.querySelector( '[data-cf-pills]' );
		const addPill = ( text, extra ) => {
			const pill = document.createElement( 'span' );
			pill.className = 'season-pill' + ( extra || '' );
			pill.textContent = text;
			pills.append( pill );
		};
		addPill( 'In harvest, ' + MONTHS[ now ], ' season-pill--lime' );
		current.forEach( ( row ) => addPill( row.dataset.name ) );
		pills.hidden = current.length === 0;

		const ranges = { ws: [ 11, 0, 1, 2, 3, 4 ], sa: [ 5, 6, 7, 8, 9, 10 ], now: [ now ] };
		const filters = calendar.querySelector( '[data-cf-filters]' );
		const buttons = filters.querySelectorAll( 'button' );
		filters.hidden = false;
		filters.querySelector( '[data-filter="now"]' ).textContent = 'In harvest now (' + MONTHS[ now ] + ')';
		filters.addEventListener( 'click', ( event ) => {
			const button = event.target.closest( 'button' );
			if ( ! button ) {
				return;
			}
			buttons.forEach( ( b ) => b.setAttribute( 'aria-pressed', String( b === button ) ) );
			const range = ranges[ button.dataset.filter ];
			items.forEach( ( item ) => {
				item.hidden = Boolean( range ) && ! range.some( ( month ) => inSeason( item, month ) );
			} );
		} );

		const slugs = current.map( ( row ) => row.dataset.slug );
		if ( slugs.length ) {
			const url = new URL( calendar.dataset.quoteUrl );
			url.searchParams.set( 'product', slugs[ 0 ] );
			if ( slugs.length > 1 ) {
				url.searchParams.set( 'extra', slugs.slice( 1 ).join( ',' ) );
			}
			calendar.querySelector( '[data-cf-season-cta]' ).href = url;
		}
	} );

	/* Packaging selector. */
	document.querySelectorAll( '[data-cf-packs]' ).forEach( ( board ) => {
		const options = board.querySelectorAll( '.pack-option' );
		options.forEach( ( option ) => option.addEventListener( 'click', () => {
			options.forEach( ( o ) => {
				const active = o === option;
				o.setAttribute( 'aria-pressed', String( active ) );
				document.getElementById( o.getAttribute( 'aria-controls' ) ).hidden = ! active;
			} );
		} ) );
	} );

	/* Forms and sizes: the chosen form goes into the quote link. */
	document.querySelectorAll( '[data-cf-cuts]' ).forEach( ( wrap ) => {
		const cards = wrap.querySelectorAll( '.cut-card' );
		const link = wrap.querySelector( '[data-cf-cut-link]' );
		cards.forEach( ( card ) => card.addEventListener( 'click', () => {
			cards.forEach( ( c ) => c.setAttribute( 'aria-pressed', String( c === card ) ) );
			wrap.querySelector( '[data-cf-cut-name]' ).textContent = card.querySelector( '.cut-name' ).textContent;
			link.href = card.dataset.url;
		} ) );
	} );

	/* Confirmation: move focus so it is announced and visible. */
	const done = document.querySelector( '[data-cf-done]' );
	if ( done ) {
		done.focus();
	}

	/* Quote form. */
	const form = document.querySelector( '[data-cf-quote]' );
	if ( ! form ) {
		return;
	}
	const { products, messages } = JSON.parse( form.querySelector( '[data-cf-quote-data]' ).textContent );
	const field = ( key ) => form.elements[ 'cf_' + key ];
	const status = form.querySelector( '[data-cf-status]' );
	const pretty = ( text ) => text.replace( /(\d)-(\d)/g, '$1–$2' ).replace( /(\d) x (?=\d)/g, '$1 × ' );

	form.noValidate = true; // The browser's own bubbles are replaced by inline messages.

	const fill = ( select, placeholder, labels, value ) => {
		select.replaceChildren( new Option( placeholder, '' ), ...labels.map( ( label ) => new Option( pretty( label ), label ) ) );
		select.value = labels.includes( value ) ? value : '';
	};

	const syncProduct = ( useDefaults ) => {
		const product = products[ field( 'product' ).value ];
		const cut = field( 'cut' );
		const pack = field( 'pack' );
		cut.disabled = pack.disabled = ! product;
		if ( ! product ) {
			fill( cut, 'Choose a product first', [], '' );
			fill( pack, 'Choose a product first', [], '' );
			return;
		}
		const withCode = ( code ) => ( product.packs.find( ( p ) => p.codes.includes( code ) ) || {} ).label;
		const labels = product.packs.map( ( p ) => p.label );
		// Keep the pack the buyer already chose when the new fruit offers it too.
		const keep = labels.includes( pack.value ) ? pack.value : withCode( form.dataset.pack ) || withCode( '10kg' );
		fill( cut, 'Choose a form or cut', product.cuts, useDefaults ? product.cuts[ 0 ] : cut.value );
		fill( pack, 'Choose packaging', labels, useDefaults ? keep : pack.value );
	};

	const setError = ( key, message ) => {
		const control = field( key );
		const error = document.getElementById( 'cf-' + key + '-error' );
		const ids = ( control.getAttribute( 'aria-describedby' ) || '' ).split( ' ' ).filter( ( id ) => id && id !== error.id );
		if ( message ) {
			ids.push( error.id );
			control.setAttribute( 'aria-invalid', 'true' );
		} else {
			control.removeAttribute( 'aria-invalid' );
		}
		if ( ids.length ) {
			control.setAttribute( 'aria-describedby', ids.join( ' ' ) );
		} else {
			control.removeAttribute( 'aria-describedby' );
		}
		error.textContent = message;
		error.hidden = ! message;
		control.closest( '.field' ).classList.toggle( 'field--error', Boolean( message ) );
	};

	const check = ( key ) => {
		const control = field( key );
		const value = control.value.trim();
		let ok = value.length > 0;
		if ( [ 'country', 'company', 'name' ].includes( key ) ) {
			ok = value.length > 1;
		} else if ( key === 'email' ) {
			ok = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test( value );
		}
		ok = ok || control.disabled; // Cut and packaging wait for a product.
		setError( key, ok ? '' : messages[ key ] );
		return ok;
	};
	const required = [ 'product', 'cut', 'pack', 'quantity', 'country', 'company', 'name', 'email' ];

	syncProduct( false );
	field( 'product' ).addEventListener( 'change', () => {
		syncProduct( true );
		[ 'product', 'cut', 'pack' ].forEach( ( key ) => field( key ).hasAttribute( 'aria-invalid' ) && check( key ) );
	} );

	// Once a field has an error, clear it as soon as it is fixed.
	required.forEach( ( key ) => field( key ).addEventListener( 'input', () => {
		if ( field( key ).hasAttribute( 'aria-invalid' ) ) {
			check( key );
		}
	} ) );

	form.addEventListener( 'submit', ( event ) => {
		const bad = required.filter( ( key ) => ! check( key ) );
		if ( bad.length ) {
			event.preventDefault();
			status.textContent = messages.form;
			status.hidden = false;
			field( bad[ 0 ] ).focus();
			return;
		}
		status.hidden = true;
		const button = form.querySelector( '[type="submit"]' );
		button.setAttribute( 'aria-disabled', 'true' );
		button.textContent = 'Sending…';
	} );

	// A page restored from the back button must be usable again, not stuck on "Sending…".
	window.addEventListener( 'pageshow', ( event ) => {
		if ( event.persisted ) {
			const button = form.querySelector( '[type="submit"]' );
			button.removeAttribute( 'aria-disabled' );
			button.textContent = 'Submit quote request';
		}
	} );

	const firstError = form.querySelector( '[aria-invalid="true"]' );
	if ( firstError ) {
		firstError.focus();
	} else if ( ! status.hidden ) {
		status.focus();
	}

	/* Extra fruits. */
	const extras = form.querySelector( '[data-cf-extras]' );
	const list = extras.querySelector( '[data-cf-extra-list]' );
	const add = extras.querySelector( '[data-add-extra]' );
	const max = Number( extras.dataset.max );
	let count = list.children.length;
	const refresh = () => {
		add.hidden = list.children.length >= max;
	};
	add.addEventListener( 'click', () => {
		count += 1;
		const holder = document.createElement( 'div' );
		holder.innerHTML = extras.querySelector( 'template' ).innerHTML.replaceAll( '__N__', String( count ) );
		const row = holder.firstElementChild;
		list.append( row );
		row.querySelector( 'select' ).focus();
		refresh();
	} );
	list.addEventListener( 'click', ( event ) => {
		const button = event.target.closest( '[data-remove-extra]' );
		if ( button ) {
			button.closest( '.extra-fruit-row' ).remove();
			refresh();
			add.focus();
		}
	} );
	refresh();
}() );
