<?php
/**
 * Output of the "GII Video Channels" block.
 *
 * The theme compiles page content as a Vue template. v-pre switches that off for this block, so
 * a video title containing {{ }} is shown as plain text and never run as code.
 *
 * @var array $attributes
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$giib_cards = giib_video_cards( $attributes );
$giib_icons = array(
    'youtube' => 'M10,15L15.19,12L10,9V15M21.56,7.17C21.69,7.64 21.78,8.27 21.84,9.07C21.91,9.87 21.94,10.56 21.94,11.16L22,12C22,14.19 21.84,15.8 21.56,16.83C21.31,17.73 20.73,18.31 19.83,18.56C19.36,18.69 18.5,18.78 17.18,18.84C15.88,18.91 14.69,18.94 13.59,18.94L12,19C7.81,19 5.2,18.84 4.17,18.56C3.27,18.31 2.69,17.73 2.44,16.83C2.31,16.36 2.22,15.73 2.16,14.93C2.09,14.13 2.06,13.44 2.06,12.84L2,12C2,9.81 2.16,8.2 2.44,7.17C2.69,6.27 3.27,5.69 4.17,5.44C4.64,5.31 5.5,5.22 6.82,5.16C8.12,5.09 9.31,5.06 10.41,5.06L12,5C16.19,5 18.8,5.16 19.83,5.44C20.73,5.69 21.31,6.27 21.56,7.17Z',
    'twitch'  => 'M11.64 5.93H13.07V10.21H11.64M15.57 5.93H17V10.21H15.57M7 2L3.43 5.57V18.43H7.71V22L11.29 18.43H14.14L20.57 12V2M19.14 11.29L16.29 14.14H13.43L10.93 16.64V14.14H7.71V3.43H19.14Z',
);

$giib_wrapper = get_block_wrapper_attributes( array(
    'class' => 'gii-videos gii-videos--' . ( 'grid' === $attributes['layout'] ? 'grid' : 'row' ) . ( 'dark' === $attributes['background'] ? ' gii-videos--dark' : '' ),
    'style' => '--gii-videos-count:' . max( 1, count( $giib_cards ) ),
) );
?>
<section v-pre <?php echo $giib_wrapper; ?>>
<div class="gii-videos__inner">
<div class="gii-videos__head">
<div>
<?php if ( $attributes['title'] ) : ?><h2 class="gii-videos__heading"><?php echo esc_html( $attributes['title'] ); ?></h2><?php endif; ?>
<?php if ( $attributes['subtitle'] ) : ?><div class="gii-videos__subtitle"><?php echo esc_html( $attributes['subtitle'] ); ?></div><?php endif; ?>
</div>
<?php if ( $attributes['buttonText'] && $attributes['buttonUrl'] ) : ?>
<a class="gii-videos__all" href="<?php echo esc_url( $attributes['buttonUrl'] ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $attributes['buttonText'] ); ?></a>
<?php endif; ?>
</div>
<?php if ( $giib_cards ) : ?>
<ul class="gii-videos__list">
<?php foreach ( $giib_cards as $giib_card ) : ?>
<li class="gii-videos__item"><a class="gii-videos__card" href="<?php echo esc_url( $giib_card['url'] ); ?>" target="_blank" rel="noopener">
<span class="gii-videos__thumb">
<?php if ( $giib_card['image'] ) : ?><img src="<?php echo esc_url( $giib_card['image'] ); ?>" alt="" loading="lazy" decoding="async" width="640" height="360"><?php else : ?><svg class="gii-videos__placeholder" viewBox="0 0 24 24" aria-hidden="true"><path d="<?php echo esc_attr( $giib_icons[ $giib_card['platform'] ] ); ?>"/></svg><?php endif; ?>
<span class="gii-videos__channel gii-videos__channel--<?php echo esc_attr( $giib_card['platform'] ); ?>"><svg viewBox="0 0 24 24" role="img" aria-label="<?php echo 'twitch' === $giib_card['platform'] ? 'Twitch' : 'YouTube'; ?>"><path d="<?php echo esc_attr( $giib_icons[ $giib_card['platform'] ] ); ?>"/></svg><span><?php echo esc_html( $giib_card['name'] ); ?></span></span>
<?php if ( $giib_card['live'] ) : ?><span class="gii-videos__live"><?php esc_html_e( 'Live', 'gii-blocks' ); ?></span><?php endif; ?>
</span>
<span class="gii-videos__body">
<span class="gii-videos__title"><?php echo esc_html( $giib_card['title'] ); ?></span>
<span class="gii-videos__meta">
<?php if ( $giib_card['date'] && ! $giib_card['live'] ) : ?><time datetime="<?php echo esc_attr( gmdate( 'c', $giib_card['date'] ) ); ?>"><?php echo esc_html( wp_date( get_option( 'date_format' ), $giib_card['date'] ) ); ?></time><?php endif; ?>
<?php if ( $giib_card['tags'] ) : ?><span class="gii-videos__tags"><?php foreach ( $giib_card['tags'] as $giib_tag ) : ?><span class="gii-videos__tag"><?php echo esc_html( $giib_tag ); ?></span><?php endforeach; ?></span><?php endif; ?>
</span>
</span>
<span class="gii-videos__play"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M8,5.14V19.14L19,12.14L8,5.14Z"/></svg></span>
</a></li>
<?php endforeach; ?>
</ul>
<?php endif; ?>
</div>
</section>
