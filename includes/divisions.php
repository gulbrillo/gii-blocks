<?php
/**
 * Shared parts of the "GII Divisions" block and its "GII Division" cards.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/** Every page gets the script, as the theme switches pages without a reload. */
add_action( 'wp_enqueue_scripts', function () {
    wp_enqueue_script( 'gii-blocks-divisions', GIIB_DIR_URL . 'assets/js/divisions.js', array(), GIIB_VERSION, true );
} );

/** The editor draws the cards itself, so it needs the emblems. */
add_action( 'enqueue_block_editor_assets', function () {
    $emblems = array();
    foreach ( array_keys( giib_org_signs() ) as $key ) {
        $emblems[ $key ] = array(
            'emblem' => giib_org_emblem( $key ),
            'sign'   => giib_division_sign( $key ),
            'image'  => giib_division_image( $key ),
        );
    }
    wp_add_inline_script( 'gii-blocks-script', 'window.giibDivisions = ' . wp_json_encode( $emblems ) . ';', 'before' );
} );

/** Only the sign of an emblem, for the large one behind the text. */
function giib_division_sign( $key ) {
    $signs = giib_org_signs();
    return isset( $signs[ $key ] ) ? '<svg viewBox="30 18 208 192" aria-hidden="true">' . $signs[ $key ] . '</svg>' : '';
}

/** Address of the picture a division has until someone picks another one. */
function giib_division_image( $key ) {
    return isset( giib_org_signs()[ $key ] ) ? GIIB_DIR_URL . 'assets/images/divisions-' . $key . '.webp' : '';
}

/** What a division is called in links: "Science & Xenology" is #science-xenology. */
function giib_division_anchor( $name ) {
    return sanitize_title( html_entity_decode( wp_strip_all_tags( $name ), ENT_QUOTES, 'UTF-8' ) );
}
