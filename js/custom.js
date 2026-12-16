/**
 * Column scroll, footer, credit width, and the play button.
 */
( function () {
	var strip = document.querySelector( '.strip' );
	var footer = document.getElementById( 'footer' );

	if ( ! strip || ! footer ) {
		return;
	}

	var cols = Array.prototype.slice.call( document.querySelectorAll( '.col' ) );
	var bg = footer.querySelector( '.bg' );
	var desktop = window.matchMedia( '(min-width: 900px)' );

	function sizeCredits() {
		Array.prototype.forEach.call( document.querySelectorAll( '.fig' ), function ( fig ) {
			var img = fig.querySelector( 'img' );
			var credit = fig.querySelector( '.credit' );
			if ( ! img || ! credit ) {
				return;
			}
			var height = img.getBoundingClientRect().height;
			if ( height ) {
				credit.style.width = height + 'px';
			}
		} );
	}

	function paintFooter() {
		if ( ! bg ) {
			return;
		}
		bg.textContent = '';
		if ( ! desktop.matches ) {
			bg.style.width = '';
			bg.style.transform = '';
			return;
		}
		bg.style.width = 'calc(var(--col) * ' + cols.length + ')';
		cols.forEach( function ( col ) {
			var span = document.createElement( 'span' );
			span.style.background = window.getComputedStyle( col ).backgroundColor;
			bg.appendChild( span );
		} );
	}

	function syncBg() {
		if ( ! bg ) {
			return;
		}
		if ( ! desktop.matches ) {
			bg.style.transform = '';
			return;
		}
		bg.style.transform = 'translateX(' + ( -strip.scrollLeft ) + 'px)';
	}

	function syncFooter() {
		if ( ! desktop.matches ) {
			footer.classList.remove( 'is-visible' );
			return;
		}
		var atEnd = cols.some( function ( col ) {
			return col.scrollHeight > col.clientHeight + 2 &&
				col.scrollTop + col.clientHeight >= col.scrollHeight - 4;
		} );
		footer.classList.toggle( 'is-visible', atEnd );
	}

	function toEmbed( url ) {
		var yt = url.match( /(?:youtube\.com\/(?:watch\?v=|shorts\/)|youtu\.be\/)([\w-]+)/ );
		if ( yt ) {
			return 'https://www.youtube-nocookie.com/embed/' + yt[1] + '?autoplay=1';
		}
		var vimeo = url.match( /vimeo\.com\/(\d+)/ );
		if ( vimeo ) {
			return 'https://player.vimeo.com/video/' + vimeo[1] + '?autoplay=1';
		}
		return url;
	}

	function openVideo( url ) {
		var existing = document.querySelector( '.video-overlay' );
		if ( existing ) {
			existing.remove();
		}
		var overlay = document.createElement( 'div' );
		overlay.className = 'video-overlay';
		var embed = toEmbed( url );
		var frame;
		if ( /\.(mp4|webm|ogg)(\?|$)/i.test( embed ) ) {
			frame = document.createElement( 'video' );
			frame.controls = true;
			frame.autoplay = true;
			frame.src = embed;
		} else {
			frame = document.createElement( 'iframe' );
			frame.src = embed;
			frame.setAttribute( 'allow', 'autoplay; fullscreen' );
			frame.setAttribute( 'allowfullscreen', '' );
			frame.title = 'video';
		}
		var close = document.createElement( 'button' );
		close.type = 'button';
		close.className = 'video-overlay__close';
		close.textContent = 'סגירה';
		close.addEventListener( 'click', function () {
			overlay.remove();
		} );
		overlay.appendChild( close );
		overlay.appendChild( frame );
		overlay.addEventListener( 'click', function ( event ) {
			if ( event.target === overlay ) {
				overlay.remove();
			}
		} );
		document.body.appendChild( overlay );
		close.focus();
	}

	paintFooter();
	strip.addEventListener( 'scroll', syncBg, { passive: true } );
	cols.forEach( function ( col ) {
		col.addEventListener( 'scroll', syncFooter, { passive: true } );
	} );
	window.addEventListener( 'resize', function () {
		paintFooter();
		sizeCredits();
		syncBg();
		syncFooter();
	} );
	if ( desktop.addEventListener ) {
		desktop.addEventListener( 'change', function () {
			paintFooter();
			syncBg();
			syncFooter();
		} );
	}

	footer.addEventListener( 'wheel', function ( event ) {
		if ( ! desktop.matches ) {
			return;
		}
		footer.style.pointerEvents = 'none';
		var el = document.elementFromPoint( event.clientX, event.clientY );
		footer.style.pointerEvents = '';
		var col = el && el.closest ? el.closest( '.col' ) : null;
		if ( col ) {
			col.scrollTop += event.deltaY;
			strip.scrollLeft += event.deltaX;
			event.preventDefault();
		}
	}, { passive: false } );

	document.addEventListener( 'click', function ( event ) {
		var button = event.target.closest ? event.target.closest( '.play' ) : null;
		if ( ! button || 'BUTTON' !== button.tagName ) {
			return;
		}
		var url = button.getAttribute( 'data-video' );
		if ( ! url ) {
			return;
		}
		event.preventDefault();
		openVideo( url );
	} );

	Array.prototype.forEach.call( document.querySelectorAll( '.fig img' ), function ( img ) {
		if ( img.complete ) {
			sizeCredits();
			return;
		}
		img.addEventListener( 'load', sizeCredits );
	} );

	syncBg();
	syncFooter();
	sizeCredits();
}() );
