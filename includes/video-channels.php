<?php
/**
 * Finds the latest video of YouTube and Twitch channels for the "GII Video Channels" block.
 *
 * No API keys are needed: YouTube has a public feed per channel, and Twitch lists recent
 * recordings as structured data (JSON-LD) on the public channel page.
 *
 * Results are kept in the options table. Visitors never wait for YouTube or Twitch: old results
 * are shown right away and refreshed after the page was sent. If a lookup fails, the last good
 * result stays.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Turns a channel entry of the block into platform, id/handle, link and cache key.
 *
 * @return array|null Null if the address is not a YouTube or Twitch channel.
 */
function giib_video_parse_channel( $channel ) {
    $url = isset( $channel['url'] ) ? trim( (string) $channel['url'] ) : '';
    $id  = isset( $channel['channelId'] ) ? (string) $channel['channelId'] : '';

    if ( preg_match( '~^(?:https?://)?(?:www\.|m\.)?twitch\.tv/([A-Za-z0-9_]{3,25})(?:[/?#]|$)~i', $url, $m ) ) {
        $login = strtolower( $m[1] );
        return array(
            'platform' => 'twitch',
            'login'    => $login,
            'url'      => 'https://www.twitch.tv/' . $login,
            'key'      => 'giib_video_' . md5( 'twitch:' . $login ),
        );
    }

    if ( ! preg_match( '~^(?:(?:https?://)?(?:www\.|m\.)?youtube\.com/)?(channel/UC[\w-]{22}|UC[\w-]{22}|@[^/?#\s]+|(?:c|user)/[^/?#\s]+)(?:[/?#]|$)~iu', $url, $m ) ) {
        return null;
    }
    $path = $m[1];
    if ( preg_match( '~^(?:channel/)?(UC[\w-]{22})$~', $path, $m ) ) {
        $id   = $m[1];
        $path = 'channel/' . $id;
    }
    return array(
        'platform' => 'youtube',
        'id'       => preg_match( '~^UC[\w-]{22}$~', $id ) ? $id : '',
        'url'      => 'https://www.youtube.com/' . $path,
        'key'      => 'giib_video_' . md5( 'youtube:' . strtolower( $path ) . ':' . $id ),
    );
}

/** Downloads a page. Returns an empty string if that fails. */
function giib_video_get( $url, $args = array() ) {
    $response = wp_remote_get( $url, array_merge( array( 'timeout' => 8 ), $args ) );
    if ( is_wp_error( $response ) || 200 !== wp_remote_retrieve_response_code( $response ) ) {
        return '';
    }
    return wp_remote_retrieve_body( $response );
}

/** Whether a picture exists. Both services redirect or answer 404 if it doesn't. */
function giib_video_image_exists( $url ) {
    $response = wp_remote_head( $url, array( 'timeout' => 5, 'redirection' => 0 ) );
    return ! is_wp_error( $response ) && 200 === wp_remote_retrieve_response_code( $response );
}

/** Newest videos of a YouTube channel: latest of any kind, and latest that is not a Short. */
function giib_video_fetch_youtube( $source, $old ) {
    $id = $source['id'] ? $source['id'] : ( isset( $old['id'] ) ? $old['id'] : '' );
    if ( ! $id ) {
        // The cookie answers YouTube's consent page, which European servers get instead of the channel.
        $html = giib_video_get( $source['url'], array( 'headers' => array( 'Cookie' => 'SOCS=CAI' ) ) );
        if ( ! preg_match( '~"externalId":"(UC[\w-]{22})"~', $html, $m ) ) {
            return null;
        }
        $id = $m[1];
    }

    $body = giib_video_get( 'https://www.youtube.com/feeds/videos.xml?channel_id=' . $id );
    if ( ! $body || ! function_exists( 'simplexml_load_string' ) ) {
        return null;
    }
    $previous = libxml_use_internal_errors( true );
    $xml      = simplexml_load_string( $body, 'SimpleXMLElement', LIBXML_NONET );
    libxml_clear_errors();
    libxml_use_internal_errors( $previous );
    if ( ! $xml ) {
        return null;
    }

    $data = array( 'id' => $id, 'name' => (string) $xml->title, 'latest' => null, 'video' => null );
    foreach ( $xml->entry as $entry ) {
        $video_id = (string) $entry->children( 'http://www.youtube.com/xml/schemas/2015' )->videoId;
        $link     = (string) $entry->link['href'];
        if ( ! preg_match( '~^[\w-]{11}$~', $video_id ) ) {
            continue;
        }
        $is_short = false !== strpos( $link, '/shorts/' );
        if ( $data['latest'] && $is_short ) {
            continue;
        }
        $image = 'https://i.ytimg.com/vi/' . $video_id . '/hq720.jpg';
        $video = array(
            'title' => (string) $entry->title,
            'url'   => $is_short ? 'https://www.youtube.com/shorts/' . $video_id : 'https://www.youtube.com/watch?v=' . $video_id,
            // hqdefault.jpg always exists; its black bars are cropped by the card.
            'image' => giib_video_image_exists( $image ) ? $image : 'https://i.ytimg.com/vi/' . $video_id . '/hqdefault.jpg',
            'date'  => (int) strtotime( (string) $entry->published ),
        );
        if ( ! $data['latest'] ) {
            $data['latest'] = $video;
        }
        if ( ! $is_short ) {
            $data['video'] = $video;
            break;
        }
    }
    return $data;
}

/** Newest recording of a Twitch channel, and whether it is live right now. */
function giib_video_fetch_twitch( $source ) {
    $html = giib_video_get( $source['url'] );
    if ( ! $html ) {
        return null;
    }

    $data = array( 'name' => '', 'latest' => null, 'video' => null, 'live' => false );
    preg_match_all( '~<script[^>]*application/ld\+json[^>]*>(.*?)</script>~s', $html, $scripts );
    foreach ( $scripts[1] as $json ) {
        $json = json_decode( $json, true );
        if ( ! is_array( $json ) ) {
            continue;
        }
        foreach ( isset( $json['@graph'] ) ? (array) $json['@graph'] : array() as $node ) {
            foreach ( isset( $node['itemListElement'] ) ? (array) $node['itemListElement'] : array() as $item ) {
                // Clips are listed as well; only full recordings have a /videos/ address.
                if ( ! isset( $item['url'], $item['name'], $item['uploadDate'] ) || ! preg_match( '~^https://www\.twitch\.tv/videos/\d+$~', (string) $item['url'] ) ) {
                    continue;
                }
                $date = (int) strtotime( $item['uploadDate'] );
                if ( $data['video'] && $data['video']['date'] >= $date ) {
                    continue;
                }
                $images        = isset( $item['thumbnailUrl'] ) ? (array) $item['thumbnailUrl'] : array();
                $data['video'] = array(
                    'title' => (string) $item['name'],
                    'url'   => $item['url'],
                    'image' => (string) end( $images ),
                    'date'  => $date,
                );
            }
        }
    }
    $data['latest'] = $data['video'];

    $data['live'] = giib_video_image_exists( giib_video_live_image( $source['login'] ) );
    return $data;
}

/** Twitch's preview picture of a running stream; it only exists while the channel is live. */
function giib_video_live_image( $login ) {
    return 'https://static-cdn.jtvnw.net/previews-ttv/live_user_' . $login . '-640x360.jpg';
}

function giib_video_cached( $source ) {
    $cached = json_decode( (string) get_option( $source['key'], '' ), true );
    return is_array( $cached ) ? $cached : array();
}

/** Looks a channel up and stores the result. */
function giib_video_refresh( $source ) {
    $old  = giib_video_cached( $source );
    $data = 'twitch' === $source['platform'] ? giib_video_fetch_twitch( $source ) : giib_video_fetch_youtube( $source, $old );

    if ( null === $data ) {
        $data            = $old;
        $data['live']    = false;
        $data['expires'] = time() + 10 * MINUTE_IN_SECONDS;
    } else {
        // An empty answer doesn't replace a video that is already known.
        foreach ( array( 'latest', 'video' ) as $field ) {
            if ( ! $data[ $field ] && ! empty( $old[ $field ] ) ) {
                $data[ $field ] = $old[ $field ];
            }
        }
        $data['checked'] = time();
        $data['expires'] = time() + ( 'twitch' === $source['platform'] ? 5 : 30 ) * MINUTE_IN_SECONDS;
    }

    // JSON keeps emoji in titles safe on databases without utf8mb4.
    update_option( $source['key'], wp_json_encode( $data ), false );
    return $data;
}

/** Refreshes channels once the visitor has received the page. */
function giib_video_refresh_later( $source ) {
    static $queue = null;
    if ( null === $queue ) {
        $queue = array();
        register_shutdown_function( function () use ( &$queue ) {
            if ( get_transient( 'giib_video_lock' ) ) {
                return;
            }
            set_transient( 'giib_video_lock', 1, MINUTE_IN_SECONDS );
            if ( function_exists( 'fastcgi_finish_request' ) ) {
                fastcgi_finish_request();
            } elseif ( function_exists( 'litespeed_finish_request' ) ) {
                litespeed_finish_request();
            }
            foreach ( $queue as $item ) {
                giib_video_refresh( $item );
            }
            delete_transient( 'giib_video_lock' );
        } );
    }
    $queue[ $source['key'] ] = $source;
}

/** Cached data of a channel. The block editor waits for a first result, visitors don't. */
function giib_video_channel_data( $source ) {
    $data = giib_video_cached( $source );
    if ( isset( $data['expires'] ) && $data['expires'] > time() ) {
        return $data;
    }

    $route = isset( $GLOBALS['wp']->query_vars['rest_route'] ) ? $GLOBALS['wp']->query_vars['rest_route'] : '';
    if ( ! $data && 0 === strpos( $route, '/wp/v2/block-renderer/' ) ) {
        return giib_video_refresh( $source );
    }
    giib_video_refresh_later( $source );
    return $data;
}

/** Everything the block needs to draw its cards. */
function giib_video_cards( $attributes ) {
    $cards = array();
    foreach ( $attributes['channels'] as $channel ) {
        $source = is_array( $channel ) ? giib_video_parse_channel( $channel ) : null;
        if ( ! $source ) {
            continue;
        }
        $data  = giib_video_channel_data( $source );
        $field = $attributes['skipShorts'] ? 'video' : 'latest';
        $video = ! empty( $data[ $field ] ) ? $data[ $field ] : array();
        // Without recent visits the last check may be old, so don't claim "live" from it.
        $live  = ! empty( $data['live'] ) && $data['checked'] > time() - 15 * MINUTE_IN_SECONDS;

        $name = ! empty( $channel['name'] ) ? $channel['name'] : '';
        if ( ! $name ) {
            $name = ! empty( $data['name'] ) ? $data['name'] : preg_replace( '~^.*/@?~', '', $source['url'] );
        }

        $card = array(
            'platform' => $source['platform'],
            'name'     => $name,
            'tags'     => array_filter( array_map( 'trim', explode( ',', isset( $channel['tags'] ) ? $channel['tags'] : '' ) ) ),
            'live'     => $live,
            'title'    => $video ? $video['title'] : __( 'Open channel', 'gii-blocks' ),
            'url'      => $video ? $video['url'] : $source['url'],
            'image'    => $video ? $video['image'] : '',
            'date'     => $video ? $video['date'] : 0,
        );
        if ( $live ) {
            $card['title'] = __( 'Live on Twitch now', 'gii-blocks' );
            $card['url']   = $source['url'];
            $card['image'] = add_query_arg( 't', floor( time() / 300 ), giib_video_live_image( $source['login'] ) );
            $card['date']  = time();
        }
        $cards[] = $card;
    }

    if ( 'newest' === $attributes['order'] ) {
        usort( $cards, function ( $a, $b ) {
            return $b['date'] - $a['date'];
        } );
    }
    return $cards;
}
