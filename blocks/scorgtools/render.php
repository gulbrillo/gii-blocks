<?php
/**
 * Renders the "GII ScorgTools" block. The theme compiles this as a Vue template,
 * so everything with text from elsewhere sits inside v-pre.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$giib_icons = array(
    'events' => 'M19 19H5V8H19M16 1V3H8V1H6V3H5C3.9 3 3 3.9 3 5V19C3 20.11 3.9 21 5 21H19C20.11 21 21 20.11 21 19V5C21 3.9 20.11 3 19 3H18V1M10.88 12H7.27L10.19 14.11L9.08 17.56L12 15.43L14.92 17.56L13.8 14.12L16.72 12H13.12L12 8.56L10.88 12Z',
    'crew'   => 'M12,5.5A3.5,3.5 0 0,1 15.5,9A3.5,3.5 0 0,1 12,12.5A3.5,3.5 0 0,1 8.5,9A3.5,3.5 0 0,1 12,5.5M5,8C5.56,8 6.08,8.15 6.53,8.42C6.38,9.85 6.8,11.27 7.66,12.38C7.16,13.34 6.16,14 5,14A3,3 0 0,1 2,11A3,3 0 0,1 5,8M19,8A3,3 0 0,1 22,11A3,3 0 0,1 19,14C17.84,14 16.84,13.34 16.34,12.38C17.2,11.27 17.62,9.85 17.47,8.42C17.92,8.15 18.44,8 19,8M5.5,18.25C5.5,16.18 8.41,14.5 12,14.5C15.59,14.5 18.5,16.18 18.5,18.25V20H5.5V18.25M0,20V18.5C0,17.11 1.89,15.94 4.45,15.6C3.86,16.28 3.5,17.22 3.5,18.25V20H0M24,20H20.5V18.25C20.5,17.22 20.14,16.28 19.55,15.6C22.11,15.94 24,17.11 24,18.5V20Z',
    'certs'  => 'M4,3C2.89,3 2,3.89 2,5V15A2,2 0 0,0 4,17H12V22L15,19L18,22V17H20A2,2 0 0,0 22,15V8L22,6V5A2,2 0 0,0 20,3H16V3H4M12,5L15,7L18,5V8.5L21,10L18,11.5V15L15,13L12,15V11.5L9,10L12,8.5V5M4,5H9V7H4V5M4,9H7V11H4V9M4,13H9V15H4V13Z',
    'rank'   => 'M16.59,9.42L12,4.83L7.41,9.42L6,8L12,2L18,8L16.59,9.42M16.59,15.42L12,10.83L7.41,15.42L6,14L12,8L18,14L16.59,15.42M16.59,21.42L12,16.83L7.41,21.42L6,20L12,14L18,20L16.59,21.42Z',
);
$giib_images = GIIB_DIR_URL . 'assets/images/';
$giib_ops    = giib_scorg_events( $attributes );
$giib_steps  = array_values( array_filter( $attributes['steps'], function ( $step ) use ( $giib_icons ) {
    return ! empty( $step['title'] ) && isset( $step['key'], $giib_icons[ $step['key'] ] );
} ) );
$giib_id     = wp_unique_id( 'gii-scorg-' );
?>
<v-container class="gii-org-container">
<section <?php echo get_block_wrapper_attributes( array( 'class' => 'gii-scorg' ) ); ?>>

<div class="gii-scorg__hero">
<div v-pre class="gii-scorg__sky" aria-hidden="true"><i></i><i></i><i></i><i></i><i></i><i></i><i></i></div>
<div class="gii-scorg__intro">
<div v-pre class="gii-scorg__label">SC Org Tools //</div>
<?php if ( $attributes['title'] ) : ?><h2 v-pre class="gii-scorg__heading"><?php echo esc_html( $attributes['title'] ); ?></h2><?php endif; ?>
<?php if ( $attributes['subtitle'] ) : ?><p v-pre class="gii-scorg__lead"><?php echo esc_html( $attributes['subtitle'] ); ?></p><?php endif; ?>
<div class="gii-scorg__buttons">
<?php if ( $attributes['buttonText'] && $attributes['buttonUrl'] ) : ?>
<a v-pre class="gii-scorg__button gii-scorg__button--main" href="<?php echo esc_url( $attributes['buttonUrl'] ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $attributes['buttonText'] ); ?><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M8.59,16.58L13.17,12L8.59,7.41L10,6L16,12L10,18L8.59,16.58Z"/></svg></a>
<?php endif; ?>
</div>
<?php if ( $attributes['note'] ) : ?><div v-pre class="gii-scorg__note"><?php echo esc_html( $attributes['note'] ); ?></div><?php endif; ?>
</div>
<div v-pre class="gii-scorg__logo">
<span class="gii-scorg__orbit" aria-hidden="true"></span><span class="gii-scorg__orbit gii-scorg__orbit--far" aria-hidden="true"></span>
<img src="<?php echo esc_url( $giib_images . 'scorgtools-logo.webp' ); ?>" alt="SC Org Tools" width="640" height="441">
</div>
</div>

<?php if ( giib_scorg_is_editor() ) : ?>
<p v-pre class="gii-scorg__<?php echo $giib_ops['problem'] ? 'error' : 'info'; ?>"><?php echo esc_html( ( $giib_ops['problem'] ? $giib_ops['problem'] : $giib_ops['info'] ) . ' ' . __( 'Visitors don\'t see this note.', 'gii-blocks' ) ); ?></p>
<?php endif; ?>

<?php if ( $giib_ops['events'] ) : ?>
<div class="gii-scorg__ops">
<?php if ( $attributes['eventsTitle'] ) : ?><h3 v-pre class="gii-scorg__title"><?php echo esc_html( $attributes['eventsTitle'] ); ?></h3><?php endif; ?>
<ul class="gii-scorg__strip<?php echo count( $giib_ops['events'] ) > 4 ? ' gii-scorg__strip--long' : ''; ?>">
<?php
foreach ( $giib_ops['events'] as $giib_op ) :
    $giib_start = (int) $giib_op['start'];
    // v-text shows the visitor's own time. The text inside is for the editor, where Vue doesn't run.
    $giib_time  = "\$moment.unix($giib_start)";
    ?>
<li><a class="gii-scorg__op<?php echo $giib_op['live'] ? ' gii-scorg__op--live' : ''; ?>" href="<?php echo esc_url( $attributes['buttonUrl'] ); ?>" target="_blank" rel="noopener">
<span class="gii-scorg__date"><b v-text="<?php echo $giib_time; ?>.format('D')"><?php echo esc_html( wp_date( 'j', $giib_start ) ); ?></b><span v-text="<?php echo $giib_time; ?>.format('MMM')"><?php echo esc_html( wp_date( 'M', $giib_start ) ); ?></span></span>
<span class="gii-scorg__what">
<span v-pre class="gii-scorg__name"><?php echo esc_html( $giib_op['title'] ); ?></span>
<span class="gii-scorg__when"><?php if ( $giib_op['count'] ) : ?><span v-pre class="gii-scorg__going" role="img" aria-label="<?php /* translators: %s: number of people */ echo esc_attr( sprintf( __( 'Group size: %s', 'gii-blocks' ), number_format_i18n( $giib_op['count'] ) ) ); ?>"><svg viewBox="0 5.5 24 14.5" aria-hidden="true"><path d="<?php echo esc_attr( $giib_icons['crew'] ); ?>"/></svg><?php echo esc_html( number_format_i18n( $giib_op['count'] ) ); ?></span><?php endif; ?><?php if ( $giib_op['live'] ) : ?><b v-pre><?php esc_html_e( 'On now', 'gii-blocks' ); ?></b><?php else : ?><span v-text="<?php echo $giib_time; ?>.format('ddd LT')"><?php echo esc_html( wp_date( 'D g:i A', $giib_start ) ); ?></span><?php endif; ?><?php if ( $giib_op['type'] ) : ?><span v-pre class="gii-scorg__type"><?php echo esc_html( $giib_op['type'] ); ?></span><?php endif; ?></span>
</span>
</a></li>
<?php endforeach; ?>
</ul>
</div>
<?php endif; ?>

<?php if ( $giib_steps ) : ?>
<div v-pre class="gii-scorg__tour" role="radiogroup" aria-label="<?php esc_attr_e( 'What SC Org Tools does', 'gii-blocks' ); ?>">
<?php foreach ( $giib_steps as $giib_i => $giib_step ) : ?>
<input type="radio" class="gii-scorg__radio" name="<?php echo esc_attr( $giib_id ); ?>" id="<?php echo esc_attr( $giib_id . '-' . $giib_i ); ?>"<?php echo $giib_i ? '' : ' checked'; ?>>
<?php endforeach; ?>
<div class="gii-scorg__line">
<?php foreach ( $giib_steps as $giib_i => $giib_step ) : ?>
<label for="<?php echo esc_attr( $giib_id . '-' . $giib_i ); ?>"><span class="gii-scorg__icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="<?php echo esc_attr( $giib_icons[ $giib_step['key'] ] ); ?>"/></svg></span><span class="gii-scorg__step"><?php echo esc_html( $giib_step['title'] ); ?></span></label>
<?php endforeach; ?>
</div>
<div class="gii-scorg__panels">
<?php foreach ( $giib_steps as $giib_step ) : ?>
<article class="gii-scorg__panel">
<svg class="gii-scorg__emblem" viewBox="0 0 24 24" aria-hidden="true"><path d="<?php echo esc_attr( $giib_icons[ $giib_step['key'] ] ); ?>"/></svg>
<div class="gii-scorg__screen gii-scorg__screen--<?php echo esc_attr( $giib_step['key'] ); ?>"><?php if ( 'rank' === $giib_step['key'] ) : ?><img class="gii-scorg__medal" src="<?php echo esc_url( $giib_images . 'rank-shipmaster.webp' ); ?>" alt="" decoding="async"><?php endif; ?><img src="<?php echo esc_url( $giib_images . 'scorgtools-' . $giib_step['key'] . '.webp' ); ?>" alt="" decoding="async"></div>
<div class="gii-scorg__text">
<h3><?php echo esc_html( $giib_step['title'] ); ?></h3>
<?php if ( ! empty( $giib_step['subtitle'] ) ) : ?><p class="gii-scorg__sub"><?php echo esc_html( $giib_step['subtitle'] ); ?></p><?php endif; ?>
<?php if ( ! empty( $giib_step['text'] ) ) : ?><p><?php echo esc_html( $giib_step['text'] ); ?></p><?php endif; ?>
<?php if ( 'rank' === $giib_step['key'] ) : ?>
<div class="gii-scorg__badges"><?php foreach ( array( 'initiate', 'junior', 'officer', 'senior', 'specialist' ) as $giib_rank ) : ?><img src="<?php echo esc_url( $giib_images . 'rank-' . $giib_rank . '.webp' ); ?>" alt="" decoding="async"><?php endforeach; ?></div>
<?php elseif ( ! empty( $giib_step['tags'] ) ) : ?>
<div class="gii-scorg__tags"><?php foreach ( array_filter( array_map( 'trim', explode( ',', $giib_step['tags'] ) ) ) as $giib_tag ) : ?><span><?php echo esc_html( $giib_tag ); ?></span><?php endforeach; ?></div>
<?php endif; ?>
</div>
</article>
<?php endforeach; ?>
</div>
</div>
<?php endif; ?>

</section>
</v-container>
