<?php
/**
 * Output of one "GII Division" card. The block around it takes care of v-pre.
 *
 * @var array    $attributes
 * @var WP_Block $block
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$giib_name = wp_kses( $attributes['name'], array() );
if ( '' === trim( $giib_name ) ) {
    return;
}

$giib_image  = $attributes['image'] ? $attributes['image'] : giib_division_image( $attributes['emblem'] );
$giib_focus  = $attributes['focalPoint'] + array( 'x' => 0.5, 'y' => 0.5 );
$giib_roles  = array_values( array_filter( array_map( 'trim', $attributes['roles'] ) ) );
$giib_label  = isset( $block->context['gii-blocks/rolesLabel'] ) ? $block->context['gii-blocks/rolesLabel'] : '';
$giib_show   = isset( $block->context['gii-blocks/visibleRoles'] ) ? (int) $block->context['gii-blocks/visibleRoles'] : 3;
$giib_hidden = count( $giib_roles ) > $giib_show;
?>
<article <?php echo get_block_wrapper_attributes( array( 'class' => 'gii-div', 'id' => giib_division_anchor( $attributes['name'] ) ) ); ?>>
<div class="gii-div__sign" aria-hidden="true"><?php if ( $attributes['emblemImage'] ) : ?><img src="<?php echo esc_url( $attributes['emblemImage'] ); ?>" alt=""><?php else : ?><?php echo giib_division_sign( $attributes['emblem'] ); ?><?php endif; ?></div>
<div class="gii-div__picture"><?php if ( $giib_image ) : ?><img src="<?php echo esc_url( $giib_image ); ?>" alt="<?php echo esc_attr( $attributes['imageAlt'] ); ?>" style="object-position:<?php echo esc_attr( round( 100 * (float) $giib_focus['x'] ) . '% ' . round( 100 * (float) $giib_focus['y'] ) . '%' ); ?>" decoding="async"><?php endif; ?></div>
<div class="gii-div__body">
<h3 class="gii-div__name"><?php echo $giib_name; ?></h3>
<?php if ( $attributes['slogan'] ) : ?><p class="gii-div__slogan"><?php echo wp_kses( $attributes['slogan'], array() ); ?></p><?php endif; ?>
<?php if ( $attributes['text'] ) : ?><p class="gii-div__text"><?php echo wp_kses_post( $attributes['text'] ); ?></p><?php endif; ?>
<?php if ( $giib_roles ) : ?>
<div class="gii-div__roles">
<?php if ( $giib_label ) : ?><p class="gii-div__label"><?php echo esc_html( $giib_label ); ?></p><?php endif; ?>
<ul>
<?php foreach ( $giib_roles as $giib_index => $giib_role ) : ?>
<li<?php echo $giib_index >= $giib_show ? ' class="gii-div__extra"' : ''; ?>><?php echo esc_html( $giib_role ); ?></li>
<?php endforeach; ?>
<?php if ( $giib_hidden ) : ?><li class="gii-div__toggle"><button type="button" aria-expanded="false"><span><?php esc_html_e( 'More +', 'gii-blocks' ); ?></span><span><?php esc_html_e( 'Less −', 'gii-blocks' ); ?></span></button></li><?php endif; ?>
</ul>
</div>
<?php endif; ?>
</div>
</article>
