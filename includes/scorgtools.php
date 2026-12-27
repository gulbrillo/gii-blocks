<?php
/**
 * Finds the next ops for the "GII ScorgTools" block.
 *
 * SC Org Tools has no event API, but it creates a Discord event for every op. Those are read with
 * the bot that the Discord login already uses (token and server ID from its settings).
 *
 * Visitors never wait for Discord: known ops are shown right away and refreshed after the page
 * was sent. If a lookup fails, the last good result stays.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/** Every page gets the script, as the theme switches pages without a reload. */
add_action( 'wp_enqueue_scripts', function () {
    wp_enqueue_script( 'gii-blocks-scorgtools', GIIB_DIR_URL . 'assets/js/scorgtools.js', array(), GIIB_VERSION, true );
} );

/** Discord ID of the "sc-org-tools" bot, from the invite link on scorgtools.com. */
const GIIB_SCORG_BOT = '1386751269544136794';

/** Whether an event was made by the bot of SC Org Tools. Names don't count, anyone can pick those. */
function giib_scorg_is_ours( $item ) {
    $creator = isset( $item['creator_id'] ) ? $item['creator_id'] : ( isset( $item['creator']['id'] ) ? $item['creator']['id'] : '' );
    return GIIB_SCORG_BOT === (string) $creator;
}

/**
 * The parts of Discord's event list the page needs. Other people's events are skipped.
 * Location, lead and channel are left out on purpose: the page is public.
 */
function giib_scorg_parse( $list ) {
    $events = array();
    foreach ( $list as $item ) {
        if ( ! is_array( $item ) || ! giib_scorg_is_ours( $item ) ) {
            continue;
        }
        $start = isset( $item['scheduled_start_time'] ) ? strtotime( (string) $item['scheduled_start_time'] ) : 0;
        // 1 is scheduled, 2 is running. The others are over or cancelled.
        if ( ! $start || empty( $item['id'] ) || ! ctype_digit( (string) $item['id'] ) || empty( $item['name'] ) || ! in_array( (int) $item['status'], array( 1, 2 ), true ) ) {
            continue;
        }
        // SC Org Tools writes "**Event Type:** Activity" into the description.
        // The rest of the description is private, so only these names get through.
        $type     = isset( $item['description'] ) && preg_match( '~Event Type:[* \t]*(Activity|Mission|Operation|Casual Play|Training|Meeting)\b~i', (string) $item['description'], $m ) ? $m[1] : '';
        // Until when it's listed. External events always have an end, others get an hour. This stays on the server.
        $end      = isset( $item['scheduled_end_time'] ) ? strtotime( (string) $item['scheduled_end_time'] ) : 0;
        $events[] = array(
            'title' => (string) $item['name'],
            'type'  => $type,
            'start' => $start,
            'until' => $end > $start ? min( $end, $start + DAY_IN_SECONDS ) : $start + HOUR_IN_SECONDS,
            'live'  => 2 === (int) $item['status'],
            'count' => isset( $item['user_count'] ) ? (int) $item['user_count'] : 0,
        );
    }
    usort( $events, function ( $a, $b ) {
        return $a['start'] - $b['start'];
    } );
    return $events;
}

function giib_scorg_cached() {
    $cached = json_decode( (string) get_option( 'giib_scorgtools_events', '' ), true );
    return is_array( $cached ) ? $cached : array();
}

/** Asks Discord for the events and stores them. */
function giib_scorg_refresh() {
    delete_option( 'giib_scorgtools_feed' ); // Version 1.4.0 kept a private calendar link here.

    $settings = defined( 'DSL_SETTINGS' ) ? get_option( DSL_SETTINGS ) : array();
    $token    = isset( $settings['dsl_bot_token'] ) ? $settings['dsl_bot_token'] : '';
    $guild    = isset( $settings['dsl_guilds_id'] ) ? trim( strtok( $settings['dsl_guilds_id'] . ',', ',' ) ) : '';
    $old      = giib_scorg_cached();
    $list     = null;
    $status   = 0;

    if ( $token && ctype_digit( $guild ) ) {
        $response = wp_remote_get( 'https://discord.com/api/v10/guilds/' . $guild . '/scheduled-events?with_user_count=true', array(
            'timeout' => 8,
            'headers' => array( 'Authorization' => 'Bot ' . $token ),
        ) );
        $status   = (int) wp_remote_retrieve_response_code( $response );
        $list     = 200 === $status ? json_decode( wp_remote_retrieve_body( $response ), true ) : null;
    }

    $failed = ! is_array( $list );
    $data   = array(
        'found'   => $failed ? 0 : count( $list ),
        'ours'    => $failed ? 0 : count( array_filter( $list, 'giib_scorg_is_ours' ) ),
        'events'  => $failed ? ( isset( $old['events'] ) ? $old['events'] : array() ) : giib_scorg_parse( $list ),
        'failed'  => $failed,
        'status'  => $status,
        'expires' => time() + 10 * MINUTE_IN_SECONDS,
    );
    // JSON keeps emoji in titles safe on databases without utf8mb4.
    update_option( 'giib_scorgtools_events', wp_json_encode( $data ), false );
    return $data;
}

/** Refreshes the ops once the visitor has received the page. */
function giib_scorg_refresh_later() {
    static $queued = false;
    if ( $queued ) {
        return;
    }
    $queued = true;
    register_shutdown_function( function () {
        if ( get_transient( 'giib_scorg_lock' ) ) {
            return;
        }
        set_transient( 'giib_scorg_lock', 1, MINUTE_IN_SECONDS );
        if ( function_exists( 'fastcgi_finish_request' ) ) {
            fastcgi_finish_request();
        } elseif ( function_exists( 'litespeed_finish_request' ) ) {
            litespeed_finish_request();
        }
        giib_scorg_refresh();
        delete_transient( 'giib_scorg_lock' );
    } );
}

/** Whether this is the preview in the block editor. */
function giib_scorg_is_editor() {
    $route = isset( $GLOBALS['wp']->query_vars['rest_route'] ) ? $GLOBALS['wp']->query_vars['rest_route'] : '';
    return 0 === strpos( $route, '/wp/v2/block-renderer/' );
}

/** @return array events (running and coming ones), info and problem (both for the editor, problem can be empty). */
function giib_scorg_events( $attributes ) {
    $data = giib_scorg_cached();
    if ( empty( $data['expires'] ) || $data['expires'] < time() ) {
        // The editor waits, so it shows if everything works.
        if ( giib_scorg_is_editor() ) {
            $data = giib_scorg_refresh();
        } else {
            giib_scorg_refresh_later();
        }
    }

    $all    = isset( $data['events'] ) ? $data['events'] : array();
    $hide   = array_filter( array_map( 'trim', explode( ',', $attributes['eventsHide'] ) ), 'strlen' );
    $events = array_filter( $all, function ( $event ) use ( $hide ) {
        foreach ( $hide as $word ) {
            if ( false !== stripos( $event['title'], $word ) ) {
                return false;
            }
        }
        $until = isset( $event['until'] ) ? $event['until'] : $event['start'] + HOUR_IN_SECONDS;
        return $event['live'] || $until > time();
    } );
    // Nobody has to press "Start" on Discord.
    $events = array_map( function ( $event ) {
        $event['live'] = $event['live'] || $event['start'] <= time();
        return $event;
    }, $events );
    $shown  = array_slice( array_values( $events ), 0, max( 1, (int) $attributes['eventsCount'] ) );

    $problem = '';
    if ( ! empty( $data['failed'] ) ) {
        /* translators: %d: error number from Discord, 0 if there was no answer */
        $problem = sprintf( __( "Couldn't get events from Discord (error %d). Check the bot in the Discord login settings.", 'gii-blocks' ), $data['status'] );
    }
    $ours = isset( $data['ours'] ) ? $data['ours'] : count( $all );
    /* translators: 1: number of events, 2: number of events, 3: number of events */
    $info = sprintf( __( 'Our bot sees %1$d Discord events. %2$d are from SC Org Tools, %3$d of them are shown here. If any are missing, give the bot "View Channel" on their channels.', 'gii-blocks' ), isset( $data['found'] ) ? $data['found'] : 0, $ours, count( $shown ) );
    return array(
        'events'  => $shown,
        'info'    => $info,
        'problem' => $problem,
    );
}
