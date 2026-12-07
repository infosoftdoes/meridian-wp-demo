<?php
/**
 * Hero render template.
 *
 * @var array $block
 * @var bool  $is_preview
 */

defined( 'ABSPATH' ) || exit;

$heading = trim( (string) get_field( 'heading' ) );
if ( '' === $heading ) {
	echo meridian_placeholder( 'Hero: fill in the fields in the sidebar.', $is_preview ); // phpcs:ignore WordPress.Security.EscapeOutput
	return;
}

$eyebrow = trim( (string) get_field( 'eyebrow' ) );
$intro   = trim( (string) get_field( 'intro' ) );
$style   = 'light' === get_field( 'style' ) ? 'light' : 'dark';
$bg_id   = (int) get_field( 'background' );
$bg      = $bg_id ? meridian_image( $bg_id, 'full', 'meridian-hero__bg' ) : '';
$tag     = meridian_hero_heading_tag( $is_preview );

$classes = 'meridian-hero meridian-hero--' . $style . ( $bg ? ' has-bg' : '' ) . ( mb_strlen( $heading ) > 70 ? ' meridian-hero--long' : '' ) . ' alignfull';
$anchor  = ! empty( $block['anchor'] ) ? ' id="' . esc_attr( $block['anchor'] ) . '"' : '';
?>
<section<?php echo $anchor; // phpcs:ignore ?> class="<?php echo esc_attr( $classes ); ?>">
	<?php echo $bg; // phpcs:ignore ?>
	<div class="meridian-hero__inner">
		<?php if ( '' !== $eyebrow ) : ?>
			<p class="meridian-hero__eyebrow"><?php echo esc_html( $eyebrow ); ?></p>
		<?php endif; ?>
		<<?php echo $tag; // phpcs:ignore ?> class="meridian-hero__heading"><?php echo esc_html( $heading ); ?></<?php echo $tag; // phpcs:ignore ?>>
		<?php if ( '' !== $intro ) : ?>
			<p class="meridian-hero__intro"><?php echo esc_html( $intro ); ?></p>
		<?php endif; ?>
		<?php
		$primary   = meridian_link( get_field( 'primary' ) ?: null, 'meridian-btn meridian-btn--solid' );
		$secondary = meridian_link( get_field( 'secondary' ) ?: null, 'meridian-btn meridian-btn--outline' );
		if ( $primary || $secondary ) :
			?>
			<div class="meridian-hero__actions"><?php echo $primary . $secondary; // phpcs:ignore ?></div>
		<?php endif; ?>
	</div>
</section>
