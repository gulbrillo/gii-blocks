/**
 * The strip with the next ops in the "GII ScorgTools" block: drag it with the mouse and fade the
 * sides that have more. Touch and trackpads scroll it without help.
 *
 * The theme swaps pages without a reload, so new strips are looked for all the time.
 */
( function () {
    var known = new WeakSet();
    var drag = null;
    var dragged = false;

    function fade( strip ) {
        var most = Math.min( 120, strip.clientWidth * 0.2 );
        var left = Math.max( 0, strip.scrollLeft );
        var right = Math.max( 0, strip.scrollWidth - strip.clientWidth - left );
        strip.style.setProperty( '--fade-left', Math.min( most, left ) + 'px' );
        strip.style.setProperty( '--fade-right', Math.min( most, right ) + 'px' );
        strip.classList.toggle( 'is-scrollable', left + right > 1 );
    }

    var resized = new ResizeObserver( function ( entries ) {
        entries.forEach( function ( entry ) {
            fade( entry.target );
        } );
    } );

    function find() {
        document.querySelectorAll( '.gii-scorg__strip' ).forEach( function ( strip ) {
            if ( known.has( strip ) ) {
                return;
            }
            known.add( strip );
            resized.observe( strip );
            strip.addEventListener( 'scroll', function () {
                fade( strip );
            }, { passive: true } );
            strip.addEventListener( 'pointerdown', start );
            // Links and pictures would start the browser's own drag and drop.
            strip.addEventListener( 'dragstart', function ( event ) {
                event.preventDefault();
            } );
            strip.addEventListener( 'click', function ( event ) {
                if ( dragged ) {
                    event.preventDefault();
                    event.stopPropagation();
                }
            }, true );
        } );
    }

    function start( event ) {
        var strip = event.currentTarget;
        if ( 'mouse' !== event.pointerType || event.button || ! strip.classList.contains( 'is-scrollable' ) ) {
            return;
        }
        strip.scrollTo( { left: strip.scrollLeft, behavior: 'instant' } ); // Stops a glide.
        drag = { strip: strip, x: event.clientX, from: strip.scrollLeft, lastX: event.clientX, lastTime: event.timeStamp, speed: 0 };
        dragged = false;
    }

    function move( event ) {
        if ( ! drag ) {
            return;
        }
        if ( ! ( event.buttons & 1 ) ) {
            end( event );
            return;
        }
        var way = event.clientX - drag.x;
        if ( ! dragged && Math.abs( way ) < 5 ) {
            return; // Still a click.
        }
        dragged = true;
        drag.strip.classList.add( 'is-dragging' );
        drag.strip.scrollLeft = drag.from - way;
        var time = event.timeStamp - drag.lastTime;
        if ( time > 0 ) {
            drag.speed = ( event.clientX - drag.lastX ) / time;
            drag.lastX = event.clientX;
            drag.lastTime = event.timeStamp;
        }
    }

    function end( event ) {
        if ( ! drag ) {
            return;
        }
        var strip = drag.strip;
        var speed = event.timeStamp - drag.lastTime < 80 ? drag.speed : 0;
        drag = null;
        strip.classList.remove( 'is-dragging' );
        if ( dragged && Math.abs( speed ) > 0.2 && ! matchMedia( '(prefers-reduced-motion: reduce)' ).matches ) {
            strip.scrollBy( { left: -speed * 250, behavior: 'smooth' } );
        }
        // The click comes right after this and must not open the op.
        setTimeout( function () {
            dragged = false;
        } );
    }

    window.addEventListener( 'pointermove', move );
    window.addEventListener( 'pointerup', end );
    window.addEventListener( 'pointercancel', end );
    new MutationObserver( find ).observe( document.documentElement, { childList: true, subtree: true } );
    find();
}() );
