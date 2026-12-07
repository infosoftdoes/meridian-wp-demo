<?php
/**
 * Text and image render template.
 *
 * @var array $block
 * @var bool  $is_preview
 */

defined( 'ABSPATH' ) || exit;

$heading = trim( (string) get_field( 'heading' ) );
if ( '' === $heading ) {
	echo meridian_placeholder( 'Text and image: fill in the fields in the sidebar.', $is_preview ); // phpcs:ignore WordPress.Security.EscapeOutput
	return;
}

// Raw field value, not the formatted one: the formatted value runs the_content-style
// filters, which can re-render blocks. wpautop + wp_kses_post is enough for TinyMCE output.
$body   = wp_kses_post( wpautop( (string) get_field( 'body', false, false ) ) );
$image  = meridian_image( (int) get_field( 'image' ) ?: null, 'large', 'meridian-text-image__img', $heading );
$left   = 'left' === get_field( 'image_side' );
$button = meridian_link( get_field( 'button' ) ?: null, 'meridian-btn meridian-btn--solid' );

$classes = 'meridian-text-image meridian-section alignfull' . ( $image ? '' : ' is-text-only' ) . ( $image && $left ? ' is-image-left' : '' );
$anchor  = ! empty( $block['anchor'] ) ? ' id="' . esc_attr( $block['anchor'] ) . '"' : '';

$media = $image ? '<div class="meridian-text-image__media">' . $image . '</div>' : '';
ob_start();
?>
<div class="meridian-text-image__text">
	<h2 class="meridian-text-image__heading"><?php echo esc_html( $heading ); ?></h2>
	<?php if ( '' !== trim( $body ) ) : ?>
		<div class="meridian-text-image__body"><?php echo $body; // phpcs:ignore ?></div>
	<?php endif; ?>
	<?php if ( $button ) : ?>
		<p class="meridian-text-image__actions"><?php echo $button; // phpcs:ignore ?></p>
	<?php endif; ?>
</div>
<?php
$text = ob_get_clean();
?>
<section<?php echo $anchor; // phpcs:ignore ?> class="<?php echo esc_attr( $classes ); ?>">
	<div class="meridian-section__inner meridian-text-image__grid">
		<?php echo $left ? $media . $text : $text . $media; // phpcs:ignore ?>
	</div>
</section>
