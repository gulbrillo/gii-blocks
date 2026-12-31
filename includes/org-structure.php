<?php
/**
 * Collects the people for the "GII Org Structure" block from the member accounts.
 *
 * Only shows what the public member list shows as well: handle, picture, rank and roles.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/** Levels from top to bottom: key => heading and the theme's rank value. */
function giib_org_tiers() {
    return array(
        'director'    => array( __( 'Director', 'gii-blocks' ), 'director' ),
        'fleetmaster' => array( __( 'Deputy', 'gii-blocks' ), 'fleetmaster' ),
        'shipmaster'  => array( __( 'Leadership', 'gii-blocks' ), 'shipmaster' ),
        'manager'     => array( __( 'Captains', 'gii-blocks' ), 'manager' ),
        // Coaches are the staff. Team roles can't tell: people keep them after leaving a team.
        'staff'       => array( __( 'Staff', 'gii-blocks' ), 'lead' ),
    );
}

/** Teams, each with the theme's role values that belong to it. */
function giib_org_teams() {
    return array(
        'moderation' => array( __( 'Moderation', 'gii-blocks' ), array( 'staff' ) ),
        'relations'  => array( __( 'Member Relations', 'gii-blocks' ), array( 'mr_senior', 'mr_junior' ) ),
        'events'     => array( __( 'Events', 'gii-blocks' ), array( 'event_senior', 'event_junior' ) ),
        'tech'       => array( __( 'Tech Support', 'gii-blocks' ), array( 'tech_senior', 'tech_junior' ) ),
        'content'    => array( __( 'Content', 'gii-blocks' ), array( 'content_senior', 'content_junior' ) ),
        'diplomacy'  => array( __( 'Diplomacy', 'gii-blocks' ), array( 'diplomat' ) ),
        'herald'     => array( __( 'Herald', 'gii-blocks' ), array( 'herald' ) ),
    );
}

/** White signs of the divisions, drawn for a 268 x 268 emblem. */
function giib_org_signs() {
    return array(
        'security'    => '<g stroke="#fff" stroke-width="22"><path d="M58 40L200 182M210 40L68 182"/></g><g stroke="#fff" stroke-width="10"><path d="M56 160L90 194M212 160L178 194M72 178L46 204M196 178L222 204"/></g><path d="M134 34C98 34 72 60 72 96V128L104 184H164L196 128V96C196 60 170 34 134 34Z" fill="#fff" stroke="#15244c" stroke-width="8"/><path d="M92 94H176V112L156 134H112L92 112Z" fill="#fff" stroke="#15244c" stroke-width="8" stroke-linejoin="round"/>',
        'industry'    => '<path fill="#fff" transform="translate(52 24) scale(.532)" d="M299,121H278.73A128.17,128.17,0,0,0,265.5,89.06L279.56,75a8.72,8.72,0,0,0,1.57-2.06,9.11,9.11,0,0,0-1.55-10.74l-33.9-34a9,9,0,0,0-12.8,0l-14,14.09A127.17,127.17,0,0,0,187,29V9a9,9,0,0,0-9-9H130a9,9,0,0,0-9,9V29.27A128,128,0,0,0,89.07,42.5L74.93,28.41a9,9,0,0,0-12.76,0l-34,33.92a8.47,8.47,0,0,0-1.57,2,9,9,0,0,0,1.54,10.71L42.24,89.17A127.17,127.17,0,0,0,29,121H9a9,9,0,0,0-9,9V178a9,9,0,0,0,9,9H29.27A128,128,0,0,0,42.5,218.93L28.44,233a8.62,8.62,0,0,0-1.56,2.05,9.09,9.09,0,0,0,1.54,10.74l33.91,34a8.47,8.47,0,0,0,2,1.57,9,9,0,0,0,10.71-1.54l14.08-14.13A127.17,127.17,0,0,0,121,279V299a9,9,0,0,0,9,9H178a9,9,0,0,0,9-9V278.73a128,128,0,0,0,31.93-13.23L233,279.56a8.92,8.92,0,0,0,2.06,1.57,9.11,9.11,0,0,0,10.73-1.55l34-33.92a8.52,8.52,0,0,0,1.57-2.06,9,9,0,0,0-1.55-10.69l-14.13-14.08A127.55,127.55,0,0,0,279,187H299a9,9,0,0,0,9-9V130a9,9,0,0,0-9-9ZM154.12,238.36A84.35,84.35,0,1,1,238.47,154,84.44,84.44,0,0,1,154.12,238.36Z M190,109H163v17.8a9.21,9.21,0,0,1-7.69,9.22,9,9,0,0,1-10.31-9V109H118a9,9,0,0,0-9,9V190a9,9,0,0,0,9,9H190a9,9,0,0,0,9-9V118A9,9,0,0,0,190,109Z"/>',
        'commerce'    => '<g stroke="#fff"><path stroke-width="22" d="M66 40L98 72M202 40L170 72M66 176L98 144M202 176L170 144"/><path fill="none" stroke-width="22" d="M110 54H158L188 84V132L158 162H110L80 132V84Z"/></g><circle fill="#fff" cx="134" cy="108" r="17"/>',
        'science'     => '<path fill="#fff" transform="translate(52 24) scale(.532)" d="M85.49,269.8A149.55,149.55,0,0,1,95.7,250.5h93.42c-9.06-12.77-20.09-25.61-32.38-38.6H125.2c4.91-5.53,10.19-11.07,15.46-16.61q-6.89-7-13.92-14-6.72-6.72-13.44-13.5c-40.22,42-75.1,86.6-75.09,140.6h173.7c0-12.89-4.25-25.73-10.94-38.6Z M269.8-.41H96.1c0,12.86,3.86,25.6,10.63,38.61H222.51A151.47,151.47,0,0,1,212.3,57.5H118.77c8.8,12.34,19.82,25.12,32.57,38.6h31.45c-9,10.12-18.81,20.26-28.84,30.46-41.27-41.7-77.15-82-77.15-127H38.2c0,65.9,51.94,117.83,102.16,168,46.71,46.72,90.85,90.85,90.84,140.77h38.6c0-60-43-108.36-88.57-154.42C226.8,107.92,269.79,59.54,269.8-.41Z"/>',
        'competition' => '<path fill="#fff" d="M76 30L86 33L48 204L36 204ZM86 44L117 59L111 87L80 72ZM123 61L154 62L148 90L117 89ZM160 61L191 51L185 79L154 89ZM197 49L228 46L222 74L191 77ZM79 78L110 93L105 121L74 106ZM116 95L147 96L142 124L111 123ZM153 95L184 85L179 113L148 123ZM190 83L221 80L216 108L185 111ZM72 112L103 127L98 155L67 140ZM109 129L140 130L135 158L104 157ZM146 129L177 119L172 147L141 157ZM183 117L214 114L209 142L178 145Z"/>',
    );
}

/**
 * Emblem of a division as SVG, in the style of the emblems in the GII design: white sign, red peak
 * and the three stripes.
 */
function giib_org_emblem( $key ) {
    $signs = giib_org_signs();
    if ( ! isset( $signs[ $key ] ) ) {
        return '';
    }
    return '<svg viewBox="0 0 268 268" aria-hidden="true"><path fill="#15244c" d="M0 0H268V268H0Z"/><path fill="#ed2224" d="M108 176H160L186 214L268 246V268H0V246L82 214Z"/>' . $signs[ $key ] . '<path fill="#0d72b9" d="M0 205H268V227H0Z"/><path fill="#2bbde0" d="M0 234H268V246H0Z"/><path fill="#15244c" d="M0 227H268V234H0ZM0 246H268V250H0Z"/></svg>';
}

/** Address of an RSI profile picture. Empty for members who still have RSI's default one. */
function giib_org_image( $image ) {
    if ( '' === $image || false !== strpos( $image, 'avatar_default' ) ) {
        return '';
    }
    // Uploads are saved as a path, everything else as a full address.
    return preg_match( '#^https?://#', $image ) ? $image : 'https://robertsspaceindustries.com/' . ltrim( $image, '/' );
}

/**
 * People per level.
 *
 * @return array Level => list of id, name, image and teams. Empty levels are left out.
 */
function giib_org_people( $attributes ) {
    global $wpdb;

    $ranks = array();
    foreach ( giib_org_tiers() as $tier => $info ) {
        $ranks[ $info[1] ] = $tier;
    }
    $teams = giib_org_teams();

    // phpcs:ignore WordPress.DB.PreparedSQL
    $ids = array_map( 'intval', $wpdb->get_col( $wpdb->prepare( "SELECT DISTINCT user_id FROM {$wpdb->usermeta} WHERE meta_key = '_profile_rank' AND meta_value IN (" . implode( ',', array_fill( 0, count( $ranks ), '%s' ) ) . ')', array_keys( $ranks ) ) ) );
    update_meta_cache( 'user', $ids );

    $hidden = array_filter( array_map( 'trim', explode( ',', strtolower( $attributes['hidden'] ) ) ) );
    $people = array_fill_keys( array_keys( giib_org_tiers() ), array() );
    foreach ( $ids as $id ) {
        $name = (string) get_user_meta( $id, '_rsi_handle', true );
        if ( '' === $name || 'member' !== get_user_meta( $id, '_gii_status', true ) || in_array( strtolower( $name ), $hidden, true ) ) {
            continue;
        }

        $tier  = $ranks[ get_user_meta( $id, '_profile_rank', true ) ];
        $roles = (array) get_user_meta( $id, '_profile_roles', true );
        $names = array();
        foreach ( $teams as $team ) {
            if ( array_intersect( $team[1], $roles ) ) {
                $names[] = $team[0];
            }
        }

        $people[ $tier ][] = array(
            'id'    => $id,
            'name'  => $name,
            'image' => giib_org_image( (string) get_user_meta( $id, '_rsi_image', true ) ),
            'teams' => $names,
        );
    }

    foreach ( $people as $tier => $list ) {
        if ( ! $list || ! in_array( $tier, $attributes['tiers'], true ) ) {
            unset( $people[ $tier ] );
            continue;
        }
        usort( $people[ $tier ], function ( $a, $b ) {
            return strcasecmp( $a['name'], $b['name'] );
        } );
    }
    return $people;
}

/**
 * Members the Discord bot reported activity for, and the rest.
 *
 * @return array active and reserve. active is 0 if there is no activity data.
 */
function giib_org_numbers( $months ) {
    global $wpdb;

    $months = max( 1, min( 12, (int) $months ) );
    $key    = 'giib_org_activity_' . $months;
    $cached = get_transient( $key );
    if ( is_array( $cached ) ) {
        return $cached;
    }

    $members = "FROM {$wpdb->usermeta} m WHERE m.meta_key = '_gii_status' AND m.meta_value = 'member'";
    $since   = gmdate( 'Y-m-d', strtotime( "-$months months" ) );
    $errors  = $wpdb->suppress_errors(); // The activity table belongs to the theme and may be missing.
    // phpcs:disable WordPress.DB.PreparedSQL
    $total  = (int) $wpdb->get_var( "SELECT COUNT(DISTINCT m.user_id) $members" );
    $active = (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(DISTINCT m.user_id) $members AND m.user_id IN (SELECT user_id FROM {$wpdb->prefix}gii_user_activity WHERE date >= %s AND seconds > 0)", $since ) );
    // phpcs:enable
    $wpdb->suppress_errors( $errors );

    $numbers = array( 'active' => $active, 'reserve' => $total - $active );
    set_transient( $key, $numbers, HOUR_IN_SECONDS );
    return $numbers;
}
