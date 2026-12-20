/* Harbourline Realty: saved homes, live property search with an island map, the listing gallery,
   mortgage calculator, viewing times and sharing. Works without a build step or outside libraries. */
( function () {
	'use strict';
	var d = document;
	var $ = function ( sel, root ) { return ( root || d ).querySelector( sel ); };
	var $$ = function ( sel, root ) { return Array.prototype.slice.call( ( root || d ).querySelectorAll( sel ) ); };
	var cw = window.cw || {};

	/* ---------- Saved homes (kept on this device) ---------- */
	var KEY = 'harb_saved_v1';
	var saved = {
		ids: function () {
			try { var v = JSON.parse( localStorage.getItem( KEY ) || '[]' ); return Array.isArray( v ) ? v.map( Number ).filter( Boolean ) : []; } catch ( e ) { return []; }
		},
		set: function ( ids ) {
			try { localStorage.setItem( KEY, JSON.stringify( ids ) ); } catch ( e ) {}
			d.dispatchEvent( new CustomEvent( 'harb:saved' ) );
		},
		has: function ( id ) { return saved.ids().indexOf( Number( id ) ) > -1; },
		toggle: function ( id ) {
			id = Number( id );
			var ids = saved.ids();
			var i = ids.indexOf( id );
			if ( i > -1 ) { ids.splice( i, 1 ); } else { ids.unshift( id ); }
			saved.set( ids );
			return i < 0;
		}
	};
	var paintSaved = function () {
		var ids = saved.ids();
		$$( '[data-harb-save]' ).forEach( function ( b ) {
			var on = ids.indexOf( Number( b.getAttribute( 'data-harb-save' ) ) ) > -1;
			b.setAttribute( 'aria-pressed', on ? 'true' : 'false' );
			b.classList.toggle( 'is-on', on );
			var label = $( '[data-harb-save-label]', b );
			if ( label ) { label.textContent = on ? 'Saved' : 'Save'; }
		} );
		$$( '[data-harb-saved-count]' ).forEach( function ( n ) {
			n.textContent = ids.length;
			n.hidden = ! ids.length;
		} );
	};
	d.addEventListener( 'click', function ( e ) {
		var b = e.target.closest( '[data-harb-save]' );
		if ( ! b ) { return; }
		e.preventDefault();
		var on = saved.toggle( b.getAttribute( 'data-harb-save' ) );
		if ( on ) {
			b.classList.remove( 'is-pop' );
			void b.offsetWidth;
			b.classList.add( 'is-pop' );
			var link = $( '.harb-saved-link' );
			if ( link ) { link.classList.remove( 'is-bump' ); void link.offsetWidth; link.classList.add( 'is-bump' ); }
		}
	} );
	d.addEventListener( 'harb:saved', paintSaved );
	window.addEventListener( 'storage', function ( e ) { if ( e.key === KEY ) { paintSaved(); renderSavedPage(); } } );

	/* The saved homes page. */
	var savedBox = $( '[data-harb-saved]' );
	var renderSavedPage = function () {
		if ( ! savedBox ) { return; }
		var grid = $( '[data-harb-saved-grid]', savedBox );
		var empty = $( '[data-harb-saved-empty]', savedBox );
		var ids = saved.ids();
		if ( ! ids.length ) { grid.innerHTML = ''; empty.hidden = false; return; }
		grid.classList.add( 'is-loading' );
		cw.get( 'saved', { ids: ids.join( ',' ) } ).then( function ( res ) {
			grid.classList.remove( 'is-loading' );
			grid.innerHTML = res.html || '';
			empty.hidden = !! ( res.ids && res.ids.length );
			// Forget homes that have been taken off the site.
			if ( res.ids && res.ids.length !== ids.length ) {
				var keep = ids.filter( function ( id ) { return res.ids.indexOf( id ) > -1; } );
				if ( keep.length !== ids.length ) { saved.set( keep ); }
			}
			$$( '.reveal', grid ).forEach( function ( el ) { el.classList.add( 'is-in' ); } );
			paintSaved();
		} );
	};
	if ( savedBox ) {
		d.addEventListener( 'harb:saved', function () {
			// Remove a card straight away when it is un-saved on this page.
			var ids = saved.ids();
			$$( '.harb-card', savedBox ).forEach( function ( c ) {
				if ( ids.indexOf( Number( c.getAttribute( 'data-id' ) ) ) < 0 ) {
					c.classList.add( 'is-leaving' );
					setTimeout( function () { c.remove(); if ( ! $( '.harb-card', savedBox ) ) { $( '[data-harb-saved-empty]', savedBox ).hidden = false; } }, 260 );
				}
			} );
		} );
		renderSavedPage();
	}
	paintSaved();

	/* ---------- Price menus that follow Buy / Rent ---------- */
	var fillPrices = function ( form, status ) {
		var steps = JSON.parse( form.getAttribute( 'data-steps' ) || '{}' );
		$$( 'select[data-harb-price]', form ).forEach( function ( sel ) {
			var first = sel.options[ 0 ].textContent;
			var keep = sel.value;
			var list = steps[ status || 'sale' ] || [];
			sel.innerHTML = '';
			sel.appendChild( new Option( first, '' ) );
			list.forEach( function ( s ) { sel.appendChild( new Option( s[ 1 ], s[ 0 ] ) ); } );
			sel.value = list.some( function ( s ) { return String( s[ 0 ] ) === keep; } ) ? keep : '';
			sel.disabled = form.hasAttribute( 'data-harb-filters' ) && ! status;
		} );
	};
	$$( '[data-harb-search]' ).forEach( function ( form ) {
		form.addEventListener( 'change', function ( e ) {
			if ( e.target.name === 'status' ) { fillPrices( form, e.target.value ); }
		} );
		// Send only the filters that were chosen, so the address stays short.
		form.addEventListener( 'submit', function () {
			$$( 'select', form ).forEach( function ( s ) { s.disabled = ! s.value; } );
			setTimeout( function () { $$( 'select', form ).forEach( function ( s ) { s.disabled = false; } ); }, 50 );
		} );
	} );

	/* ---------- The island map ---------- */
	var Map = function ( el ) {
		var self = this;
		this.el = el;
		this.stage = $( '.harb-map__stage', el );
		this.pop = $( '[data-harb-pop]', el );
		var data = JSON.parse( el.getAttribute( 'data-harb-map' ) );
		this.coast = data.coast;
		this.places = data.places;
		this.pins = data.pins;
		this.single = el.classList.contains( 'harb-map--single' );
		// Project longitude and latitude to a flat map; one degree of longitude is narrower than one of latitude here.
		var k = Math.cos( 18.1 * Math.PI / 180 );
		this.xy = function ( lng, lat ) { return [ ( lng + 78.45 ) * k * 1000, ( 18.6 - lat ) * 1000 ]; };
		this.full = { x: -20, y: -20, w: ( 78.45 - 76.12 ) * k * 1000 + 40, h: ( 18.6 - 17.66 ) * 1000 + 40 };
		this.view = Object.assign( {}, this.full );
		this.build();
		if ( this.single && this.pins[ 0 ] ) {
			var p = this.xy( this.pins[ 0 ].lng, this.pins[ 0 ].lat );
			this.view = { x: p[ 0 ] - 260, y: p[ 1 ] - 150, w: 520, h: 300 };
		}
		this.apply();
		$$( '[data-harb-zoom]', el ).forEach( function ( b ) {
			b.addEventListener( 'click', function () {
				var z = b.getAttribute( 'data-harb-zoom' );
				if ( z === 'reset' ) { self.view = Object.assign( {}, self.full ); self.apply( true ); return; }
				self.zoom( z === 'in' ? 0.6 : 1 / 0.6 );
			} );
		} );
		// Drag to move around.
		var drag = null;
		this.svg.addEventListener( 'pointerdown', function ( e ) {
			if ( e.target.closest( '.harb-pin' ) ) { return; }
			drag = { x: e.clientX, y: e.clientY, v: Object.assign( {}, self.view ), moved: false };
			self.svg.setPointerCapture( e.pointerId );
		} );
		this.svg.addEventListener( 'pointermove', function ( e ) {
			if ( ! drag ) { return; }
			var r = self.svg.getBoundingClientRect();
			var s = drag.v.w / r.width;
			var dx = ( e.clientX - drag.x ) * s, dy = ( e.clientY - drag.y ) * s;
			if ( Math.abs( dx ) + Math.abs( dy ) > 3 ) { drag.moved = true; self.hidePop(); }
			self.view.x = drag.v.x - dx;
			self.view.y = drag.v.y - dy;
			self.apply();
		} );
		var end = function () { drag = null; };
		this.svg.addEventListener( 'pointerup', end );
		this.svg.addEventListener( 'pointercancel', end );
		this.svg.addEventListener( 'click', function ( e ) { if ( ! e.target.closest( '.harb-pin' ) ) { self.hidePop(); } } );
		window.addEventListener( 'resize', function () { self.apply(); } );
	};
	Map.prototype.build = function () {
		var self = this, NS = 'http://www.w3.org/2000/svg';
		var svg = d.createElementNS( NS, 'svg' );
		svg.setAttribute( 'class', 'harb-map__svg' );
		svg.setAttribute( 'preserveAspectRatio', 'xMidYMid meet' );
		var pts = this.coast.map( function ( c ) { return self.xy( c[ 0 ], c[ 1 ] ); } );
		// A smooth outline through the coast points.
		var path = 'M' + pts[ 0 ].join( ',' );
		for ( var i = 0; i < pts.length; i++ ) {
			var p0 = pts[ ( i - 1 + pts.length ) % pts.length ], p1 = pts[ i ], p2 = pts[ ( i + 1 ) % pts.length ], p3 = pts[ ( i + 2 ) % pts.length ];
			path += ' C' + ( p1[ 0 ] + ( p2[ 0 ] - p0[ 0 ] ) / 6 ).toFixed( 1 ) + ',' + ( p1[ 1 ] + ( p2[ 1 ] - p0[ 1 ] ) / 6 ).toFixed( 1 ) + ' ' + ( p2[ 0 ] - ( p3[ 0 ] - p1[ 0 ] ) / 6 ).toFixed( 1 ) + ',' + ( p2[ 1 ] - ( p3[ 1 ] - p1[ 1 ] ) / 6 ).toFixed( 1 ) + ' ' + p2[ 0 ].toFixed( 1 ) + ',' + p2[ 1 ].toFixed( 1 );
		}
		svg.innerHTML = '<defs><pattern id="harb-waves" width="40" height="40" patternUnits="userSpaceOnUse"><path d="M0 20 Q10 14 20 20 T40 20" fill="none" stroke="rgba(15,42,63,.05)" stroke-width="2"/></pattern></defs>' +
			'<rect class="harb-map__sea" x="-2000" y="-2000" width="6000" height="5000"/><rect x="-2000" y="-2000" width="6000" height="5000" fill="url(#harb-waves)"/>' +
			'<path class="harb-map__shadow" d="' + path + 'Z" transform="translate(4 7)"/><path class="harb-map__land" d="' + path + 'Z"/>' +
			'<g class="harb-map__places"></g><g class="harb-map__pins"></g>';
		this.svg = svg;
		this.stage.appendChild( svg );
		var places = $( '.harb-map__places', svg );
		this.places.forEach( function ( pl ) {
			var p = self.xy( pl[ 1 ], pl[ 2 ] );
			var g = d.createElementNS( NS, 'g' );
			g.setAttribute( 'class', 'harb-place' );
			g.setAttribute( 'data-x', p[ 0 ] );
			g.setAttribute( 'data-y', p[ 1 ] );
			g.innerHTML = '<circle r="3.5"/><text x="8" y="4">' + pl[ 0 ] + '</text>';
			places.appendChild( g );
		} );
		this.pinLayer = $( '.harb-map__pins', svg );
	};
	Map.prototype.setPins = function ( pins ) {
		this.pins = pins;
		this.hidePop();
		this.drawPins();
	};
	/* Pins close together on screen become one numbered cluster; click it to zoom in. */
	Map.prototype.drawPins = function () {
		var self = this, NS = 'http://www.w3.org/2000/svg';
		var r = this.svg.getBoundingClientRect();
		var s = this.view.w / ( r.width || 600 ); // map units per screen pixel
		this.scale = s;
		var groups = [];
		this.pins.forEach( function ( pin ) {
			var p = self.xy( pin.lng, pin.lat );
			var g = null;
			for ( var i = 0; i < groups.length; i++ ) {
				if ( Math.abs( groups[ i ].x - p[ 0 ] ) / s < 70 && Math.abs( groups[ i ].y - p[ 1 ] ) / s < 30 ) { g = groups[ i ]; break; }
			}
			if ( g ) { g.items.push( pin ); g.x = ( g.x * ( g.items.length - 1 ) + p[ 0 ] ) / g.items.length; g.y = ( g.y * ( g.items.length - 1 ) + p[ 1 ] ) / g.items.length; } else { groups.push( { x: p[ 0 ], y: p[ 1 ], items: [ pin ] } ); }
		} );
		this.pinLayer.innerHTML = '';
		groups.forEach( function ( gr ) {
			var one = gr.items.length === 1;
			var label = one ? gr.items[ 0 ].price : gr.items.length + ' homes';
			var w = ( label.length * 7.4 + 22 ) * s, h = 26 * s;
			var g = d.createElementNS( NS, 'g' );
			g.setAttribute( 'class', 'harb-pin' + ( one ? '' : ' harb-pin--cluster' ) + ( one && gr.items[ 0 ].closed ? ' is-closed' : '' ) );
			g.setAttribute( 'transform', 'translate(' + gr.x + ' ' + gr.y + ')' );
			g.setAttribute( 'tabindex', '0' );
			g.setAttribute( 'role', 'button' );
			g.setAttribute( 'aria-label', one ? gr.items[ 0 ].title + ', ' + gr.items[ 0 ].price : gr.items.length + ' homes here, zoom in' );
			if ( one ) { g.setAttribute( 'data-pin', gr.items[ 0 ].id ); }
			g.innerHTML = '<path d="M' + ( -w / 2 ) + ' ' + ( -h - 7 * s ) + 'h' + w + 'v' + h + 'h' + ( -w / 2 + 6 * s ) + 'l' + ( -6 * s ) + ' ' + ( 7 * s ) + 'l' + ( -6 * s ) + ' ' + ( -7 * s ) + 'h' + ( -w / 2 + 6 * s ) + 'z"/><text x="0" y="' + ( -h / 2 - 7 * s + 4.5 * s ) + '" style="font-size:' + ( 13 * s ) + 'px">' + label + '</text>';
			var act = function ( e ) {
				e.stopPropagation();
				if ( one ) { self.showPop( gr.items[ 0 ], gr ); return; }
				var xs = gr.items.map( function ( p ) { return self.xy( p.lng, p.lat ); } );
				var minx = Math.min.apply( null, xs.map( function ( p ) { return p[ 0 ]; } ) ), maxx = Math.max.apply( null, xs.map( function ( p ) { return p[ 0 ]; } ) );
				var miny = Math.min.apply( null, xs.map( function ( p ) { return p[ 1 ]; } ) ), maxy = Math.max.apply( null, xs.map( function ( p ) { return p[ 1 ]; } ) );
				var w2 = Math.max( 90, ( maxx - minx ) * 2.4 ), ratio = self.view.h / self.view.w;
				self.view = { x: ( minx + maxx ) / 2 - w2 / 2, y: ( miny + maxy ) / 2 - w2 * ratio / 2, w: w2, h: w2 * ratio };
				self.apply( true );
			};
			g.addEventListener( 'click', act );
			g.addEventListener( 'keydown', function ( e ) { if ( e.key === 'Enter' || e.key === ' ' ) { e.preventDefault(); act( e ); } } );
			if ( one ) {
				g.addEventListener( 'mouseenter', function () { self.highlightCard( gr.items[ 0 ].id, true ); } );
				g.addEventListener( 'mouseleave', function () { self.highlightCard( gr.items[ 0 ].id, false ); } );
			}
			self.pinLayer.appendChild( g );
		} );
		// Keep place names readable at every zoom.
		$$( '.harb-place', this.svg ).forEach( function ( g ) {
			g.setAttribute( 'transform', 'translate(' + g.getAttribute( 'data-x' ) + ' ' + g.getAttribute( 'data-y' ) + ') scale(' + s + ')' );
		} );
	};
	Map.prototype.highlightCard = function ( id, on ) {
		var card = d.querySelector( '.harb-grid .harb-card[data-id="' + id + '"]' );
		if ( card ) { card.classList.toggle( 'is-hot', on ); }
	};
	Map.prototype.highlightPin = function ( id, on ) {
		var pin = $( '.harb-pin[data-pin="' + id + '"]', this.svg );
		if ( pin ) {
			pin.classList.toggle( 'is-hot', on );
			if ( on ) { pin.parentNode.appendChild( pin ); }
		}
	};
	Map.prototype.showPop = function ( pin ) {
		if ( this.single ) { return; }
		var pop = this.pop;
		pop.innerHTML = '<a href="' + pin.url + '" class="harb-pop">' + ( pin.img ? '<img src="' + pin.img + '" alt="">' : '' ) + '<span><strong>' + pin.price + '</strong><em>' + pin.title.replace( /</g, '&lt;' ) + '</em><small>' + ( pin.where || '' ).replace( /</g, '&lt;' ) + '</small></span></a><button type="button" class="harb-pop__close" aria-label="Close">×</button>';
		pop.hidden = false;
		$( '.harb-pop__close', pop ).addEventListener( 'click', this.hidePop.bind( this ) );
	};
	Map.prototype.hidePop = function () { if ( this.pop ) { this.pop.hidden = true; } };
	Map.prototype.zoom = function ( f ) {
		var cx = this.view.x + this.view.w / 2, cy = this.view.y + this.view.h / 2;
		var w = Math.min( this.full.w * 1.2, Math.max( 60, this.view.w * f ) );
		var h = w * this.view.h / this.view.w;
		this.view = { x: cx - w / 2, y: cy - h / 2, w: w, h: h };
		this.apply( true );
	};
	Map.prototype.apply = function ( animate ) {
		var self = this;
		var r = this.stage.getBoundingClientRect();
		if ( r.width && r.height ) {
			// Fit the view to the box's shape so the island never stretches.
			var want = r.height / r.width, cx = this.view.x + this.view.w / 2, cy = this.view.y + this.view.h / 2;
			if ( this.view.h / this.view.w < want ) { this.view.h = this.view.w * want; } else { this.view.w = this.view.h / want; }
			this.view.x = cx - this.view.w / 2;
			this.view.y = cy - this.view.h / 2;
		}
		var v = this.view;
		if ( animate && ! window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches && this.shown ) {
			var from = this.shown, t0 = performance.now();
			var step = function ( t ) {
				var k = Math.min( 1, ( t - t0 ) / 320 ), e = 1 - Math.pow( 1 - k, 3 );
				self.svg.setAttribute( 'viewBox', [ from.x + ( v.x - from.x ) * e, from.y + ( v.y - from.y ) * e, from.w + ( v.w - from.w ) * e, from.h + ( v.h - from.h ) * e ].join( ' ' ) );
				if ( k < 1 ) { requestAnimationFrame( step ); } else { self.drawPins(); }
			};
			requestAnimationFrame( step );
		} else {
			this.svg.setAttribute( 'viewBox', [ v.x, v.y, v.w, v.h ].join( ' ' ) );
			this.drawPins();
		}
		this.shown = Object.assign( {}, v );
	};
	var maps = $$( '[data-harb-map]' ).map( function ( el ) { return new Map( el ); } );

	/* ---------- Live property search ---------- */
	var listings = $( '[data-harb-listings]' );
	if ( listings ) {
		var form = $( '[data-harb-filters]', listings );
		var grid = $( '[data-harb-grid]', listings );
		var count = $( '[data-harb-count]', listings );
		var sort = $( '[data-harb-sort]', listings );
		var map = maps.filter( function ( m ) { return listings.contains( m.el ); } )[ 0 ];
		var params = function () {
			var p = {};
			new FormData( form ).forEach( function ( v, k ) {
				if ( k === 'features[]' ) { ( p.features = p.features || [] ).push( v ); } else if ( v !== '' ) { p[ k ] = v; }
			} );
			if ( p.features ) { p.features = p.features.join( ',' ); }
			if ( sort.value !== 'featured' ) { p.sort = sort.value; }
			return p;
		};
		var timer, req = 0;
		var run = function () {
			var p = params();
			var url = new URL( window.location.href );
			url.search = '';
			Object.keys( p ).forEach( function ( k ) { url.searchParams.set( k, p[ k ] ); } );
			history.replaceState( null, '', url.toString() );
			var n = $( '[data-harb-feat-count]', form );
			var nf = p.features ? p.features.split( ',' ).length : 0;
			n.textContent = nf;
			n.hidden = ! nf;
			grid.classList.add( 'is-loading' );
			var mine = ++req;
			cw.get( 'listings', p ).then( function ( res ) {
				if ( mine !== req ) { return; }
				grid.classList.remove( 'is-loading' );
				grid.innerHTML = res.html;
				count.textContent = res.label;
				$$( '.reveal', grid ).forEach( function ( el ) { el.classList.add( 'is-in' ); } );
				if ( map ) { map.setPins( res.pins ); }
				paintSaved();
			} ).catch( function () { grid.classList.remove( 'is-loading' ); } );
		};
		form.addEventListener( 'change', function ( e ) {
			if ( e.target.name === 'status' ) {
				fillPrices( form, e.target.value );
				var wrap = $( '[data-harb-price-wrap]', form );
				if ( e.target.value ) { wrap.removeAttribute( 'title' ); } else { wrap.setAttribute( 'title', 'Choose Buy or Rent to set a price' ); }
			}
			clearTimeout( timer );
			timer = setTimeout( run, 120 );
		} );
		form.addEventListener( 'submit', function ( e ) { e.preventDefault(); run(); } );
		sort.addEventListener( 'change', run );
		listings.addEventListener( 'click', function ( e ) {
			if ( ! e.target.closest( '[data-harb-reset]' ) ) { return; }
			form.reset();
			$$( 'input[name=status]', form ).forEach( function ( r ) { r.checked = r.value === ''; } );
			$$( 'select', form ).forEach( function ( s ) { s.value = ''; } );
			$$( 'input[type=checkbox]', form ).forEach( function ( c ) { c.checked = false; } );
			fillPrices( form, '' );
			sort.value = 'featured';
			run();
		} );
		// Close the "More" panel when clicking elsewhere.
		var more = $( '.harb-more', form );
		d.addEventListener( 'click', function ( e ) { if ( more.open && ! more.contains( e.target ) ) { more.open = false; } } );
		d.addEventListener( 'keydown', function ( e ) { if ( e.key === 'Escape' && more.open ) { more.open = false; $( 'summary', more ).focus(); } } );
		// Hovering a card lights up its pin.
		grid.addEventListener( 'mouseover', function ( e ) {
			var c = e.target.closest( '.harb-card' );
			if ( c && map ) { map.highlightPin( c.getAttribute( 'data-id' ), true ); }
		} );
		grid.addEventListener( 'mouseout', function ( e ) {
			var c = e.target.closest( '.harb-card' );
			if ( c && map && ! c.contains( e.relatedTarget ) ) { map.highlightPin( c.getAttribute( 'data-id' ), false ); }
		} );
		// On phones, switch between the list and the map.
		var viewBtn = $( '[data-harb-view]', listings );
		viewBtn.addEventListener( 'click', function () {
			var on = ! listings.classList.contains( 'is-map' );
			listings.classList.toggle( 'is-map', on );
			viewBtn.setAttribute( 'aria-pressed', on ? 'true' : 'false' );
			$( 'span', viewBtn ).textContent = on ? 'List' : 'Map';
			if ( map && on ) { map.apply(); }
		} );
	}

	/* ---------- Listing gallery ---------- */
	$$( '[data-harb-gallery]' ).forEach( function ( g ) {
		var slides = $$( '.harb-gallery__slide', g );
		var thumbs = $$( '[data-harb-thumb]', g );
		var n = $( '[data-harb-n]', g );
		var i = 0;
		var go = function ( to ) {
			i = ( to + slides.length ) % slides.length;
			slides.forEach( function ( s, k ) { s.classList.toggle( 'is-on', k === i ); } );
			thumbs.forEach( function ( t, k ) { t.classList.toggle( 'is-on', k === i ); if ( k === i ) { t.scrollIntoView( { block: 'nearest', inline: 'nearest' } ); } } );
			if ( n ) { n.textContent = i + 1; }
			var img = $( 'img', slides[ i ] );
			if ( img && img.loading === 'lazy' ) { img.loading = 'eager'; }
		};
		g.addEventListener( 'click', function ( e ) {
			var s = e.target.closest( '[data-harb-step]' );
			if ( s ) { e.stopPropagation(); go( i + Number( s.getAttribute( 'data-harb-step' ) ) ); return; }
			var t = e.target.closest( '[data-harb-thumb]' );
			if ( t ) { go( Number( t.getAttribute( 'data-harb-thumb' ) ) ); }
		}, true );
		g.setAttribute( 'tabindex', '-1' );
		g.addEventListener( 'keydown', function ( e ) {
			if ( e.key === 'ArrowRight' ) { go( i + 1 ); }
			if ( e.key === 'ArrowLeft' ) { go( i - 1 ); }
		} );
		// Swipe on touch screens.
		var x0 = null;
		var main = $( '.harb-gallery__main', g );
		main.addEventListener( 'touchstart', function ( e ) { x0 = e.touches[ 0 ].clientX; }, { passive: true } );
		main.addEventListener( 'touchend', function ( e ) {
			if ( x0 === null ) { return; }
			var dx = e.changedTouches[ 0 ].clientX - x0;
			if ( Math.abs( dx ) > 40 ) { go( i + ( dx < 0 ? 1 : -1 ) ); }
			x0 = null;
		} );
	} );

	/* ---------- Share a listing ---------- */
	d.addEventListener( 'click', function ( e ) {
		var b = e.target.closest( '[data-harb-share]' );
		if ( ! b ) { return; }
		var data = { title: d.title, url: window.location.href.split( '#' )[ 0 ] };
		var label = $( 'span', b );
		if ( navigator.share ) { navigator.share( data ).catch( function () {} ); return; }
		var done = function () { label.textContent = 'Link copied'; setTimeout( function () { label.textContent = 'Share'; }, 2200 ); };
		if ( navigator.clipboard ) { navigator.clipboard.writeText( data.url ).then( done, function () { window.prompt( 'Copy this link', data.url ); } ); } else { window.prompt( 'Copy this link', data.url ); }
	} );

	/* ---------- Mortgage calculator ---------- */
	$$( '[data-harb-calc]' ).forEach( function ( c ) {
		var sym = c.getAttribute( 'data-currency' ) || '$';
		var fmt = function ( v ) { return sym + Math.round( v ).toLocaleString( 'en-US' ); };
		var get = function ( n ) { return parseFloat( $( '[name=' + n + ']', c ).value ) || 0; };
		var out = function ( k, v ) { var o = $( '[data-out=' + k + ']', c ); if ( o ) { o.textContent = v; } };
		var ring = $( '[data-ring=loan]', c );
		var len = 2 * Math.PI * 50;
		var calc = function () {
			var price = Math.max( 0, get( 'price' ) ), dep = get( 'deposit' ), rate = get( 'rate' ), years = get( 'years' );
			var loan = price * ( 1 - dep / 100 ), r = rate / 100 / 12, n = years * 12;
			var m = r ? loan * r / ( 1 - Math.pow( 1 + r, -n ) ) : loan / n;
			var interest = m * n - loan;
			out( 'deposit', dep + '%' );
			out( 'rate', rate + '%' );
			out( 'monthly', isFinite( m ) ? fmt( m ) : '–' );
			out( 'loan', fmt( loan ) );
			out( 'interest', fmt( Math.max( 0, interest ) ) );
			out( 'depamt', fmt( price * dep / 100 ) );
			var share = loan + interest > 0 ? loan / ( loan + interest ) : 1;
			ring.style.strokeDasharray = ( share * len ).toFixed( 1 ) + ' ' + len.toFixed( 1 );
		};
		c.addEventListener( 'input', calc );
		calc();
	} );

	/* ---------- Viewing times ---------- */
	$$( '[data-harb-viewing]' ).forEach( function ( f ) {
		var date = $( '[data-harb-date]', f );
		var time = $( '[data-harb-time]', f );
		var pid = $( '[name=property]', f ).value;
		var field = date.closest( '.cw-f' );
		var err = field ? $( '.cw-f__error', field ) : null;
		date.addEventListener( 'change', function () {
			time.innerHTML = '<option value="">Loading times…</option>';
			time.disabled = true;
			if ( err ) { err.textContent = ''; field.classList.remove( 'has-error' ); }
			if ( ! date.value ) { time.innerHTML = '<option value="">Choose a day first</option>'; time.disabled = false; return; }
			cw.get( 'slots', { property: pid, date: date.value } ).then( function ( res ) {
				time.innerHTML = '';
				time.disabled = false;
				if ( res.note ) {
					time.appendChild( new Option( 'Choose another day', '' ) );
					if ( err ) { err.textContent = res.note; field.classList.add( 'has-error' ); }
					return;
				}
				var free = ( res.slots || [] ).filter( function ( s ) { return s.free; } );
				time.appendChild( new Option( free.length ? 'Choose a time' : 'Fully booked, try another day', '' ) );
				( res.slots || [] ).forEach( function ( s ) {
					var o = new Option( s.label + ( s.free ? '' : ' (booked)' ), s.time );
					o.disabled = ! s.free;
					time.appendChild( o );
				} );
			} ).catch( function () { time.disabled = false; time.innerHTML = '<option value="">Choose a day first</option>'; } );
		} );
	} );
	// After a viewing is booked, nothing else to do: the form shows the confirmation.
} )();
