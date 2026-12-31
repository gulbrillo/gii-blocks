<?php
/**
 * Output of the "GII Section Header" block.
 *
 * The theme compiles page content as a Vue template. v-pre keeps it from running any of the texts.
 *
 * @var array $attributes
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

if ( ! $attributes['title'] && ! $attributes['text'] ) {
    return;
}
?>
<v-container class="gii-org-container gii-section-container">
<div v-pre <?php echo get_block_wrapper_attributes( array( 'class' => 'gii-section' ) ); ?>>
<?php if ( $attributes['title'] ) : ?><div class="gii-section__bar"><h2 class="gii-section__title"><?php echo wp_kses( $attributes['title'], array() ); ?></h2></div><?php endif; ?>
<?php if ( $attributes['text'] ) : ?><p class="gii-section__text"><?php echo wp_kses_post( $attributes['text'] ); ?></p><?php endif; ?>
</div>
</v-container>
