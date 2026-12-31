<?php
/**
 * Output of the "GII Org Structure" block.
 *
 * The theme compiles page content as a Vue template, which the profile links and the Join button
 * need. All texts sit inside v-pre, so nothing in them can run as code.
 *
 * @var array $attributes
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$giib_people  = giib_org_people( $attributes );
$giib_titles  = giib_org_tiers();
$giib_numbers = $attributes['showNumbers'] ? giib_org_numbers( $attributes['activeMonths'] ) : array( 'active' => 0 );

$giib_divisions = $attributes['showDivisions'] ? array_filter( $attributes['divisions'], function ( $division ) {
    return ! empty( $division['name'] ) && isset( $division['emblem'] ) && giib_org_emblem( $division['emblem'] );
} ) : array();

// Opening and closing tag. Own pages open without a reload, and no link means no link.
$giib_url  = $attributes['divisionsUrl'];
$giib_link = array( 'span', 'span' );
if ( preg_match( '~^/(?!/)[\w/#?=&%.-]*$~', $giib_url ) ) {
    $giib_link = array( 'router-link to="' . esc_attr( $giib_url ) . '"', 'router-link' );
} elseif ( $giib_url ) {
    $giib_link = array( 'a v-pre href="' . esc_url( $giib_url ) . '"', 'a' );
}
?>
<v-container class="gii-org-container">
<section <?php echo get_block_wrapper_attributes( array( 'class' => 'gii-org' ) ); ?>>
<div class="gii-org__inner">
<div class="gii-org__head">
<div class="gii-org__intro">
<?php if ( $attributes['title'] ) : ?><h2 v-pre class="gii-org__heading"><?php echo esc_html( $attributes['title'] ); ?></h2><?php endif; ?>
<?php if ( $attributes['subtitle'] ) : ?><p v-pre class="gii-org__subtitle"><?php echo esc_html( $attributes['subtitle'] ); ?></p><?php endif; ?>
</div>
<?php if ( $giib_divisions ) : ?>
<div class="gii-org__divisions">
<?php if ( $attributes['divisionsTitle'] ) : ?><h3 v-pre class="gii-org__label"><?php echo esc_html( $attributes['divisionsTitle'] ); ?></h3><?php endif; ?>
<?php if ( $attributes['divisionsText'] ) : ?><p v-pre class="gii-org__divisions-text"><?php echo esc_html( $attributes['divisionsText'] ); ?></p><?php endif; ?>
<ul>
<?php foreach ( $giib_divisions as $giib_division ) : ?>
<li><<?php echo $giib_link[0]; ?> class="gii-org__division gii-org__division--<?php echo esc_attr( $giib_division['emblem'] ); ?>">
<img v-pre class="gii-org__scene" src="<?php echo esc_url( GIIB_DIR_URL . 'assets/images/division-' . $giib_division['emblem'] . '.webp' ); ?>" alt="" loading="lazy" decoding="async">
<span v-pre class="gii-org__sign"><?php echo giib_org_emblem( $giib_division['emblem'] ); ?></span>
<span v-pre class="gii-org__division-text"><span class="gii-org__division-name"><?php echo esc_html( $giib_division['name'] ); ?></span><?php if ( ! empty( $giib_division['slogan'] ) ) : ?><span class="gii-org__slogan"><?php echo esc_html( $giib_division['slogan'] ); ?></span><?php endif; ?></span>
</<?php echo $giib_link[1]; ?>></li>
<?php endforeach; ?>
</ul>
</div>
<?php endif; ?>
<div class="gii-org__facts">
<?php if ( $giib_numbers['active'] ) : ?>
<div v-pre class="gii-org__numbers" title="<?php echo esc_attr( sprintf( _n( 'Active on Discord in the last month', 'Active on Discord in the last %d months', $attributes['activeMonths'], 'gii-blocks' ), $attributes['activeMonths'] ) ); ?>"><span><strong><?php echo esc_html( number_format_i18n( $giib_numbers['active'] ) ); ?></strong> <?php echo esc_html( _n( 'active member', 'active members', $giib_numbers['active'], 'gii-blocks' ) ); ?></span><span><strong><?php echo esc_html( number_format_i18n( $giib_numbers['reserve'] ) ); ?></strong> <?php echo esc_html( _n( 'reservist', 'reservists', $giib_numbers['reserve'], 'gii-blocks' ) ); ?></span></div>
<?php endif; ?>
</div>
<div class="gii-org__buttons">
<?php if ( $attributes['joinText'] ) : ?>
<button v-if="!loggedIn" type="button" class="gii-org__join" @click="emit('showJoin')"><span v-pre><?php echo esc_html( $attributes['joinText'] ); ?></span></button>
<?php endif; ?>
<?php if ( $attributes['buttonText'] && $attributes['buttonUrl'] ) : ?>
<a v-pre class="gii-org__contact" href="<?php echo esc_url( $attributes['buttonUrl'] ); ?>" target="_blank" rel="noopener"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M22,24L16.75,19L17.38,21H4.5A2.5,2.5 0 0,1 2,18.5V3.5A2.5,2.5 0 0,1 4.5,1H19.5A2.5,2.5 0 0,1 22,3.5V24M12,6.8C9.32,6.8 7.44,7.95 7.44,7.95C8.47,7.03 10.27,6.5 10.27,6.5L10.1,6.33C8.41,6.36 6.88,7.53 6.88,7.53C5.16,11.12 5.27,14.22 5.27,14.22C6.67,16.03 8.75,15.9 8.75,15.9L9.46,15C8.21,14.73 7.42,13.62 7.42,13.62C7.42,13.62 9.3,14.9 12,14.9C14.7,14.9 16.58,13.62 16.58,13.62C16.58,13.62 15.79,14.73 14.54,15L15.25,15.9C15.25,15.9 17.33,16.03 18.73,14.22C18.73,14.22 18.84,11.12 17.12,7.53C17.12,7.53 15.59,6.36 13.9,6.33L13.73,6.5C13.73,6.5 15.53,7.03 16.56,7.95C16.56,7.95 14.68,6.8 12,6.8M9.93,10.59C10.58,10.59 11.11,11.16 11.1,11.86C11.1,12.55 10.58,13.13 9.93,13.13C9.29,13.13 8.77,12.55 8.77,11.86C8.77,11.16 9.28,10.59 9.93,10.59M14.1,10.59C14.75,10.59 15.27,11.16 15.27,11.86C15.27,12.55 14.75,13.13 14.1,13.13C13.46,13.13 12.94,12.55 12.94,11.86C12.94,11.16 13.45,10.59 14.1,10.59Z"/></svg><?php echo esc_html( $attributes['buttonText'] ); ?></a>
<?php endif; ?>
</div>
</div>
<?php if ( $attributes['teamText'] && $giib_people ) : // Director, Deputy and three made-up faces, so nobody else on the team is singled out. ?>
<details class="gii-org__team-panel"<?php echo $attributes['teamOpen'] ? ' open' : ''; ?>>
<summary v-pre class="gii-org__toggle"><span class="gii-org__toggle-text"><?php echo esc_html( $attributes['teamText'] ); ?></span><span class="gii-org__faces" aria-hidden="true"><?php foreach ( array_merge( $giib_people['director'] ?? array(), $giib_people['fleetmaster'] ?? array() ) as $giib_person ) : ?><?php $giib_initial = strtoupper( substr( $giib_person['name'], 0, 1 ) ); ?><span class="gii-org__face"><?php if ( $giib_person['image'] ) : ?><img src="<?php echo esc_url( $giib_person['image'] ); ?>" alt="" loading="lazy" decoding="async" data-initial="<?php echo esc_attr( $giib_initial ); ?>" onerror="this.replaceWith(this.dataset.initial)"><?php else : ?><?php echo esc_html( $giib_initial ); ?><?php endif; ?></span><?php endforeach; ?><span class="gii-org__face gii-org__face--empty gii-org__face--helmet"><svg viewBox="0 0 40 40"><path d="M5,40C5,32 11,28.5 20,28.5S35,32 35,40Z"/><circle cx="20" cy="17.5" r="10.5"/><rect x="12" y="13.5" width="16" height="8" rx="4" fill="#121d38" fill-opacity="0.75"/></svg></span><span class="gii-org__face gii-org__face--empty gii-org__face--hair"><svg viewBox="0 0 40 40"><path d="M9.5,18a10.5,10.5 0 0 1 21,0V31H9.5Z" opacity="0.5"/><path d="M5,40C5,32 11,28.5 20,28.5S35,32 35,40Z"/><circle cx="20" cy="19" r="7.5"/></svg></span><span class="gii-org__face gii-org__face--empty gii-org__face--headset"><svg viewBox="0 0 40 40"><path d="M5,40C5,32 11,28.5 20,28.5S35,32 35,40Z"/><circle cx="20" cy="18" r="8"/><path d="M9.5,18a10.5,10.5 0 0 1 21,0" fill="none" stroke="currentColor" stroke-width="2"/><rect x="7.5" y="15" width="4.5" height="8" rx="2"/><rect x="28" y="15" width="4.5" height="8" rx="2"/></svg></span></span><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7.41,8.58L12,13.17L16.59,8.58L18,10L12,16L6,10L7.41,8.58Z"/></svg></summary>
<?php endif; ?>
<div class="gii-org__tiers">
<?php
foreach ( $giib_people as $giib_tier => $giib_list ) :
    $giib_style   = in_array( $giib_tier, array( 'director', 'fleetmaster' ), true ) ? 'command' : ( 'staff' === $giib_tier ? 'row' : 'portrait' );
    $giib_badge   = GIIB_DIR_URL . 'assets/images/rank-' . $giib_titles[ $giib_tier ][1] . '.webp';
    $giib_emblem  = 'staff' === $giib_tier ? '' : $giib_badge;
    $giib_partner = array( 'director' => 'fleetmaster', 'fleetmaster' => 'director', 'manager' => 'staff', 'staff' => 'manager' );
    $giib_half    = isset( $giib_partner[ $giib_tier ], $giib_people[ $giib_partner[ $giib_tier ] ] );
    ?>
<div class="gii-org__tier gii-org__tier--<?php echo esc_attr( $giib_style . ( $giib_half ? ' gii-org__tier--half' : '' ) ); ?>">
<?php if ( 'command' !== $giib_style ) : ?>
<h3 v-pre class="gii-org__label"><img src="<?php echo esc_url( $giib_badge ); ?>" alt=""><?php echo esc_html( $giib_titles[ $giib_tier ][0] ); ?></h3>
<?php endif; ?>
<ul class="gii-org__people">
<?php foreach ( $giib_list as $giib_person ) : ?>
<li><router-link to="/members/<?php echo (int) $giib_person['id']; ?>" class="gii-org__person gii-org__person--<?php echo esc_attr( $giib_style ); ?>">
<?php $giib_initial = strtoupper( substr( $giib_person['name'], 0, 1 ) ); // Also replaces pictures that are gone from RSI. ?>
<span v-pre class="gii-org__photo"><?php if ( $giib_person['image'] ) : ?><img src="<?php echo esc_url( $giib_person['image'] ); ?>" alt="" loading="lazy" decoding="async" data-initial="<?php echo esc_attr( $giib_initial ); ?>" onerror="this.replaceWith(this.dataset.initial)"><?php else : ?><?php echo esc_html( $giib_initial ); ?><?php endif; ?></span>
<?php if ( $giib_emblem ) : ?><img v-pre class="gii-org__emblem" src="<?php echo esc_url( $giib_emblem ); ?>" alt=""><?php endif; ?>
<span v-pre class="gii-org__text">
<?php if ( 'command' === $giib_style ) : ?><span class="gii-org__rank"><?php echo esc_html( $giib_titles[ $giib_tier ][0] ); ?> //</span><?php endif; ?>
<span class="gii-org__name"><?php echo esc_html( $giib_person['name'] ); ?></span>
<?php if ( $giib_person['teams'] ) : ?><span class="gii-org__teams"><?php if ( 'command' === $giib_style ) : ?><?php foreach ( $giib_person['teams'] as $giib_team ) : ?><span class="gii-org__team"><?php echo esc_html( $giib_team ); ?></span><?php endforeach; ?><?php else : ?><?php echo esc_html( implode( ', ', $giib_person['teams'] ) ); ?><?php endif; ?></span><?php endif; ?>
</span>
<?php if ( 'command' === $giib_style ) : ?><span v-pre class="gii-org__corner"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M8.59,16.58L13.17,12L8.59,7.41L10,6L16,12L10,18L8.59,16.58Z"/></svg></span><?php endif; ?>
</router-link></li>
<?php endforeach; ?>
</ul>
</div>
<?php endforeach; ?>
</div>
<?php if ( $attributes['teamText'] && $giib_people ) : ?>
</details>
<?php endif; ?>
</div>
</section>
</v-container>
