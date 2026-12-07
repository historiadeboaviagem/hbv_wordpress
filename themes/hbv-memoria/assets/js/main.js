/**
 * História de Boa Viagem — Memória
 * JavaScript sem dependências: menu responsivo, tema claro/escuro, barra inferior do celular,
 * filtro de listas, copiar link e voltar ao topo.
 */
( function () {
	'use strict';

	var doc = document;

	/* ---------- Menu principal ---------- */
	var toggle = doc.querySelector( '.hbv-nav-toggle' );
	var nav = doc.getElementById( 'hbv-primary-nav' );

	if ( toggle && nav ) {
		toggle.addEventListener( 'click', function () {
			var open = nav.classList.toggle( 'is-open' );
			toggle.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
		} );
	}

	// Botão para abrir submenus (toque e teclado).
	doc.querySelectorAll( '.hbv-menu li.menu-item-has-children' ).forEach( function ( item ) {
		var link = item.querySelector( ':scope > a' );
		if ( ! link ) { return; }
		var btn = doc.createElement( 'button' );
		btn.type = 'button';
		btn.className = 'hbv-subtoggle';
		btn.setAttribute( 'aria-expanded', 'false' );
		btn.setAttribute( 'aria-label', 'Abrir submenu de ' + link.textContent.trim() );
		link.insertAdjacentElement( 'afterend', btn );
		btn.addEventListener( 'click', function () {
			var open = item.classList.toggle( 'is-open' );
			btn.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
		} );
	} );

	// Esc fecha submenus abertos.
	doc.addEventListener( 'keydown', function ( e ) {
		if ( e.key !== 'Escape' ) { return; }
		doc.querySelectorAll( '.hbv-menu li.is-open' ).forEach( function ( li ) {
			li.classList.remove( 'is-open' );
			var b = li.querySelector( ':scope > .hbv-subtoggle' );
			if ( b ) { b.setAttribute( 'aria-expanded', 'false' ); }
		} );
	} );

	/* ---------- Tema claro, escuro ou automático ---------- */
	// O atributo data-theme é aplicado antes da pintura por um script curto no <head> (functions.php).
	var root = doc.documentElement;
	var themeButtons = doc.querySelectorAll( '[data-hbv-theme]' );

	function currentTheme() {
		var t = root.getAttribute( 'data-theme' );
		return t === 'light' || t === 'dark' ? t : 'auto';
	}

	function paintTheme() {
		var current = currentTheme();
		themeButtons.forEach( function ( b ) {
			b.setAttribute( 'aria-pressed', b.getAttribute( 'data-hbv-theme' ) === current ? 'true' : 'false' );
		} );
	}

	function setTheme( choice ) {
		if ( choice === 'light' || choice === 'dark' ) {
			root.setAttribute( 'data-theme', choice );
		} else {
			root.removeAttribute( 'data-theme' );
		}
		try {
			if ( choice === 'light' || choice === 'dark' ) {
				window.localStorage.setItem( 'hbv-theme', choice );
			} else {
				window.localStorage.removeItem( 'hbv-theme' );
			}
		} catch ( e ) { /* navegação privada ou armazenamento bloqueado: vale só nesta página */ }
		paintTheme();
	}

	if ( themeButtons.length ) {
		doc.querySelectorAll( '.hbv-theme' ).forEach( function ( group ) { group.hidden = false; } );
		themeButtons.forEach( function ( b ) {
			b.addEventListener( 'click', function () { setTheme( b.getAttribute( 'data-hbv-theme' ) ); } );
		} );
		paintTheme();
	}

	/* ---------- Barra inferior do celular e painel "Menu" ---------- */
	var sheet = doc.getElementById( 'hbv-sheet' );
	var sheetBackdrop = doc.getElementById( 'hbv-sheet-backdrop' );
	var sheetBtn = doc.querySelector( '.hbv-tabbar [aria-controls="hbv-sheet"]' );

	function reduceMotion() {
		return window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
	}

	if ( sheet && sheetBtn ) {
		var getFocusable = function () {
			return Array.prototype.slice.call( sheet.querySelectorAll( 'a[href], button:not([disabled]), input:not([disabled]), [tabindex]:not([tabindex="-1"])' ) )
				.filter( function ( el ) { return el.offsetParent !== null; } );
		};
		var closeSheet = function ( returnFocus ) {
			sheet.hidden = true;
			if ( sheetBackdrop ) { sheetBackdrop.hidden = true; }
			doc.body.style.overflow = '';
			sheetBtn.setAttribute( 'aria-expanded', 'false' );
			if ( returnFocus ) { sheetBtn.focus(); }
		};

		sheetBtn.addEventListener( 'click', function () {
			var open = sheet.hidden;
			sheet.hidden = ! open;
			if ( sheetBackdrop ) { sheetBackdrop.hidden = ! open; }
			doc.body.style.overflow = open ? 'hidden' : '';
			sheetBtn.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
			if ( open ) {
				var closeControl = sheet.querySelector( '[data-hbv-sheet-close]' );
				if ( closeControl ) { closeControl.focus(); }
			}
		} );

		sheet.addEventListener( 'keydown', function ( e ) {
			if ( e.key !== 'Tab' || sheet.hidden ) { return; }
			var focusable = getFocusable();
			if ( ! focusable.length ) { return; }
			var first = focusable[ 0 ];
			var last = focusable[ focusable.length - 1 ];
			if ( e.shiftKey && doc.activeElement === first ) {
				e.preventDefault();
				last.focus();
			} else if ( ! e.shiftKey && doc.activeElement === last ) {
				e.preventDefault();
				first.focus();
			}
		} );

		if ( sheetBackdrop ) {
			sheetBackdrop.addEventListener( 'click', function () { closeSheet( false ); } );
		}
		sheet.querySelectorAll( '[data-hbv-sheet-close]' ).forEach( function ( closeBtn ) {
			closeBtn.addEventListener( 'click', function () { closeSheet( true ); } );
		} );

		// Acordeões de subseções dentro do painel mobile.
		sheet.querySelectorAll( '.hbv-sheet__toggle' ).forEach( function ( btn ) {
			btn.addEventListener( 'click', function () {
				var target = doc.getElementById( btn.getAttribute( 'aria-controls' ) );
				if ( ! target ) { return; }
				var open = target.hidden;
				target.hidden = ! open;
				btn.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
			} );
		} );

		// Fecha ao tocar fora, ao escolher um link e com Esc.
		doc.addEventListener( 'click', function ( e ) {
			if ( sheet.hidden ) { return; }
			if ( sheet.contains( e.target ) || sheetBtn.contains( e.target ) ) {
				if ( e.target.closest && e.target.closest( 'a' ) && sheet.contains( e.target ) ) { closeSheet( false ); }
				return;
			}
			closeSheet( false );
		} );
		doc.addEventListener( 'keydown', function ( e ) {
			if ( e.key === 'Escape' && ! sheet.hidden ) { closeSheet( true ); }
		} );
	}

	// "Buscar" na barra inferior: leva ao topo e põe o foco no campo de busca (sem script, abre a busca).
	doc.querySelectorAll( '[data-hbv-focus-search]' ).forEach( function ( link ) {
		link.addEventListener( 'click', function ( e ) {
			var header = doc.querySelector( '.hbv-header' );
			if ( header ) { header.classList.add( 'is-search-open' ); }
			var field = doc.querySelector( '.hbv-hero input[type="search"], .hbv-header input[type="search"]' );
			if ( ! field ) { return; }
			e.preventDefault();
			window.scrollTo( { top: 0, behavior: reduceMotion() ? 'auto' : 'smooth' } );
			field.focus( { preventScroll: true } );
		} );
	} );

	/* ---------- Filtro de listas (biografias, logradouros) ---------- */
	function normalize( s ) {
		return ( s || '' ).toString().toLowerCase().normalize( 'NFD' ).replace( /[̀-ͯ]/g, '' );
	}

	doc.querySelectorAll( '[data-hbv-filter]' ).forEach( function ( input ) {
		var scope = doc.querySelector( input.getAttribute( 'data-hbv-filter' ) );
		if ( ! scope ) { return; }
		var items = scope.querySelectorAll( '[data-hbv-item]' );
		var groups = scope.querySelectorAll( '[data-hbv-group]' );
		var counter = doc.getElementById( input.id + '-count' );

		var emptyBox = doc.createElement( 'div' );
		emptyBox.className = 'hbv-empty';
		emptyBox.hidden = true;
		emptyBox.innerHTML = '<p>Nenhum registro encontrado para este filtro.</p><button type="button" class="hbv-btn hbv-btn--ghost">Limpar filtro</button>';
		scope.insertAdjacentElement( 'afterend', emptyBox );
		emptyBox.querySelector( 'button' ).addEventListener( 'click', function () {
			input.value = '';
			input.dispatchEvent( new Event( 'input' ) );
			input.focus();
		} );

		input.addEventListener( 'input', function () {
			var q = normalize( input.value.trim() );
			var shown = 0;
			items.forEach( function ( li ) {
				var hit = q === '' || normalize( li.textContent ).indexOf( q ) !== -1;
				li.hidden = ! hit;
				if ( hit ) { shown++; }
			} );
			groups.forEach( function ( g ) {
				g.hidden = g.querySelectorAll( '[data-hbv-item]:not([hidden])' ).length === 0;
			} );
			emptyBox.hidden = ! ( q !== '' && shown === 0 );
			if ( counter ) {
				counter.textContent = q === '' ? '' : shown + ( shown === 1 ? ' resultado' : ' resultados' );
			}
		} );
	} );

	/* ---------- Copiar link ---------- */
	var liveRegion = null;
	doc.querySelectorAll( '[data-hbv-copy]' ).forEach( function ( btn ) {
		btn.addEventListener( 'click', function () {
			var url = btn.getAttribute( 'data-hbv-copy' );
			var label = btn.textContent;
			var done = function () {
				btn.textContent = 'Link copiado';
				if ( ! liveRegion ) {
					liveRegion = doc.createElement( 'span' );
					liveRegion.className = 'screen-reader-text';
					liveRegion.setAttribute( 'aria-live', 'polite' );
					doc.body.appendChild( liveRegion );
				}
				liveRegion.textContent = '';
				setTimeout( function () { liveRegion.textContent = 'Link copiado para a área de transferência.'; }, 30 );
				setTimeout( function () { btn.textContent = label; }, 2000 );
			};
			if ( navigator.clipboard && navigator.clipboard.writeText ) {
				navigator.clipboard.writeText( url ).then( done, function () { window.prompt( 'Copie o link:', url ); } );
			} else {
				window.prompt( 'Copie o link:', url );
			}
		} );
	} );

	/* ---------- Sumário automático em artigos históricos longos ---------- */
	var articleProse = doc.querySelector( 'article div.hbv-prose' );
	if ( articleProse && ( doc.body.classList.contains( 'single' ) || doc.body.classList.contains( 'page' ) ) ) {
		var headings = Array.prototype.slice.call( articleProse.querySelectorAll( 'h2, h3' ) ).filter( function ( h ) {
			// Os grupos de "Citados neste texto" e os títulos de janelas (botão Citar) não são seções do artigo.
			return h.textContent.trim().length > 0 && ! h.matches( '.hbv-citados h3' ) && ! h.closest( 'dialog' );
		} );
		if ( headings.length >= 3 ) {
			var words = ( articleProse.textContent || '' ).trim().split( /\s+/ ).filter( Boolean ).length;
			var mins = Math.max( 1, Math.round( words / 200 ) );
			var toc = doc.createElement( 'details' );
			toc.className = 'hbv-toc';
			toc.open = window.innerWidth >= 1024;
			var summary = doc.createElement( 'summary' );
			summary.textContent = 'Neste artigo (' + mins + ' min de leitura)';
			var list = doc.createElement( 'ol' );
			headings.forEach( function ( h, idx ) {
				if ( ! h.id ) {
					h.id = 'secao-' + ( idx + 1 );
				}
				var li = doc.createElement( 'li' );
				if ( h.tagName === 'H3' ) { li.className = 'hbv-toc__sub'; }
				var a = doc.createElement( 'a' );
				a.href = '#' + h.id;
				a.textContent = h.textContent.trim();
				li.appendChild( a );
				list.appendChild( li );
			} );
			toc.appendChild( summary );
			toc.appendChild( list );
			articleProse.insertAdjacentElement( 'beforebegin', toc );
		}
	}

	/* ---------- Voltar ao topo ---------- */
	var top = doc.querySelector( '.hbv-totop' );
	if ( top ) {
		var onScroll = function () { top.hidden = window.scrollY < 600; };
		window.addEventListener( 'scroll', onScroll, { passive: true } );
		onScroll();
		top.addEventListener( 'click', function () {
			window.scrollTo( { top: 0, behavior: reduceMotion() ? 'auto' : 'smooth' } );
		} );
	}
}() );
