/**
 * The "GII Divisions" block: jump to a division, mark the one on screen and open the other roles.
 *
 * The theme swaps pages without a reload, so everything is looked up when it's needed.
 */
( function () {
    var known = new WeakSet();
    var waiting = false;
    var chosen = null; // The card someone jumped to, until they scroll on their own.
    var timer;

    function card( link ) {
        return document.getElementById( decodeURIComponent( link.hash.slice( 1 ) ) );
    }

    function jump( target, behavior ) {
        var still = matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
        var tries = 10;
        var last = null;
        chosen = target;
        target.scrollIntoView( { behavior: still ? 'auto' : behavior, block: 'start' } );
        later();
        // The menu bar shrinks on the way and moves the page, so check where we ended up.
        clearInterval( timer );
        timer = setInterval( function () {
            var top = Math.round( target.getBoundingClientRect().top );
            if ( top === last && Math.abs( top - parseFloat( getComputedStyle( target ).scrollMarginTop ) ) > 2 ) {
                target.scrollIntoView( { behavior: 'auto', block: 'start' } );
            }
            last = top;
            if ( ! --tries || chosen !== target ) {
                clearInterval( timer );
            }
        }, 200 );
    }

    function release() {
        chosen = null;
        clearInterval( timer );
    }

    // The current card is the last one that starts above a line in the upper part of the window. Near
    // the end of the page the line moves down, as the last cards never get that far up.
    function mark() {
        waiting = false;
        var rest = document.documentElement.scrollHeight - window.innerHeight - window.scrollY;
        var line = Math.min( 400, window.innerHeight * 0.45 );
        if ( window.scrollY > 0 ) {
            line = Math.max( line, window.innerHeight * 0.8 - rest );
        }
        document.querySelectorAll( '.gii-divs__nav' ).forEach( function ( nav ) {
            var links = Array.from( nav.querySelectorAll( 'a' ) );
            var current = links[ 0 ];
            links.forEach( function ( link ) {
                var target = card( link );
                if ( target && target.getBoundingClientRect().top < line ) {
                    current = link;
                }
            } );
            current = links.find( function ( link ) {
                return chosen && card( link ) === chosen;
            } ) || current;
            links.forEach( function ( link ) {
                if ( link === current ) {
                    link.setAttribute( 'aria-current', 'true' );
                } else {
                    link.removeAttribute( 'aria-current' );
                }
            } );
        } );
    }

    function later() {
        if ( ! waiting ) {
            waiting = true;
            requestAnimationFrame( mark );
        }
    }

    // For links like /divisions/#industry. The theme scrolls to the top first.
    function open() {
        if ( location.hash ) {
            setTimeout( function () {
                var target = card( location );
                if ( target && target.closest( '.gii-divs' ) ) {
                    jump( target, 'auto' );
                }
            }, 600 );
        }
    }

    function find() {
        document.querySelectorAll( '.gii-divs' ).forEach( function ( block ) {
            if ( known.has( block ) ) {
                return;
            }
            known.add( block );
            later();
            open();
        } );
    }

    document.addEventListener( 'click', function ( event ) {
        var button = event.target.closest( '.gii-div__toggle button' );
        if ( button ) {
            var isOpen = button.closest( '.gii-div__roles' ).classList.toggle( 'is-open' );
            button.setAttribute( 'aria-expanded', isOpen );
            return;
        }
        var link = event.target.closest( '.gii-divs__nav a' );
        var target = link && card( link );
        if ( target && ! event.ctrlKey && ! event.metaKey && ! event.shiftKey ) {
            event.preventDefault();
            history.replaceState( history.state, '', link.hash );
            jump( target, 'smooth' );
        }
    } );

    [ 'wheel', 'touchmove', 'keydown', 'pointerdown' ].forEach( function ( type ) {
        window.addEventListener( type, release, { passive: true } );
    } );
    window.addEventListener( 'scroll', later, { passive: true } );
    window.addEventListener( 'resize', later );
    window.addEventListener( 'hashchange', open );
    new MutationObserver( find ).observe( document.documentElement, { childList: true, subtree: true } );
    find();
}() );
