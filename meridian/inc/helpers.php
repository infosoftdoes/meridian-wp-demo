<?php
/**
 * Render helpers shared by every Meridian block.
 *
 * @package meridian
 */

defined( 'ABSPATH' ) || exit;

/**
 * Heading tag for a hero: h1 first per request, h2 after. Always h1 in the editor.
 */
function meridian_hero_heading_tag( bool $is_preview = false ): string {
	static $used = false;
	if ( $is_preview ) {
		return 'h1';
	}
	if ( ! $used ) {
		$used = true;
		return 'h1';
	}
	return 'h2';
}

/**
 * Editor-only placeholder. Prints nothing on the front end.
 */
function meridian_placeholder( string $message, bool $is_preview ): string {
	if ( ! $is_preview ) {
		return '';
	}
	return '<div class="meridian-placeholder">' . esc_html( $message ) . '</div>';
}

/**
 * Anchor from an ACF link array. Empty when there is no URL.
 */
function meridian_link( ?array $link, string $class ): string {
	if ( empty( $link['url'] ) ) {
		return '';
	}
	$title  = '' !== trim( (string) ( $link['title'] ?? '' ) ) ? $link['title'] : $link['url'];
	$target = ( $link['target'] ?? '' ) === '_blank' ? ' target="_blank" rel="noopener"' : '';
	return sprintf(
		'<a class="%s" href="%s"%s>%s</a>',
		esc_attr( $class ),
		esc_url( $link['url'] ),
		$target,
		esc_html( $title )
	);
}

/**
 * Responsive <img> for an attachment ID. Empty when there is no usable image.
 */
function meridian_image( ?int $attachment_id, string $size, string $class, string $alt_fallback = '' ): string {
	if ( empty( $attachment_id ) ) {
		return '';
	}
	$src = wp_get_attachment_image_url( $attachment_id, $size );
	if ( ! $src ) {
		return '';
	}
	$alt = (string) get_post_meta( $attachment_id, '_wp_attachment_image_alt', true );
	if ( '' === $alt ) {
		$alt = $alt_fallback;
	}
	return wp_get_attachment_image(
		$attachment_id,
		$size,
		false,
		array(
			'class' => $class,
			'alt'   => $alt,
		)
	);
}

/**
 * Icon slug => label, from assets/icons/*.svg.
 *
 * @return array<string,string>
 */
function meridian_icon_choices(): array {
	$choices = array();
	foreach ( (array) glob( get_theme_file_path( 'assets/icons/*.svg' ) ) as $file ) {
		$slug             = basename( $file, '.svg' );
		$choices[ $slug ] = ucfirst( $slug );
	}
	return $choices;
}

/**
 * Inline SVG for a theme icon slug. Empty for an unknown slug.
 */
function meridian_icon( string $slug ): string {
	if ( ! isset( meridian_icon_choices()[ $slug ] ) ) {
		return '';
	}
	$svg = file_get_contents( get_theme_file_path( 'assets/icons/' . $slug . '.svg' ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	return false === $svg ? '' : str_replace( '<svg', '<svg aria-hidden="true" focusable="false"', $svg );
}
