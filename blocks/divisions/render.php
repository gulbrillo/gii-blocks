<?php
/**
 * Output of the "GII Divisions" block.
 *
 * The theme compiles page content as a Vue template. v-pre keeps it from running any of the texts.
 *
 * @var array    $attributes
 * @var string   $content The cards.
 * @var WP_Block $block
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$giib_links = array();
if ( $attributes['showNav'] ) {
    foreach ( $block->inner_blocks as $giib_inner ) {
        $giib_anchor = giib_division_anchor( $giib_inner->attributes['name'] );
        if ( $giib_anchor ) {
            $giib_links[ $giib_anchor ] = $giib_inner->attributes;
        }
    }
}
?>
<v-container class="gii-org-container">
<section v-pre <?php echo get_block_wrapper_attributes( array( 'class' => 'gii-divs' ) ); ?>>
<?php if ( $attributes['title'] || $attributes['text'] ) : ?>
<div class="gii-divs__head">
<?php if ( $attributes['title'] ) : ?><h2 class="gii-divs__title"><?php echo wp_kses( $attributes['title'], array() ); ?></h2><?php endif; ?>
<?php if ( $attributes['text'] ) : ?><p class="gii-divs__text"><?php echo wp_kses_post( $attributes['text'] ); ?></p><?php endif; ?>
</div>
<?php endif; ?>
<div class="gii-divs__body">
<?php if ( count( $giib_links ) > 1 ) : ?>
<nav class="gii-divs__nav" aria-label="<?php esc_attr_e( 'Divisions', 'gii-blocks' ); ?>">
<?php foreach ( $giib_links as $giib_anchor => $giib_division ) : ?>
<?php $giib_name = wp_kses( $giib_division['name'], array() ); ?>
<a href="#<?php echo esc_attr( $giib_anchor ); ?>" title="<?php echo esc_attr( $giib_name ); ?>" aria-label="<?php echo esc_attr( $giib_name ); ?>"><?php if ( $giib_division['emblemImage'] ) : ?><img src="<?php echo esc_url( $giib_division['emblemImage'] ); ?>" alt=""><?php else : ?><?php echo giib_org_emblem( $giib_division['emblem'] ); ?><?php endif; ?></a>
<?php endforeach; ?>
</nav>
<?php endif; ?>
<div class="gii-divs__list">
<?php echo $content; ?>
</div>
</div>
</section>
</v-container>
