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
 * Whether a Hero in this post prints the page's h1: a meridian/hero block, at any depth, with a
 * non-empty heading. An empty Hero prints nothing on the front end, so the Page title keeps the h1.
 */
function meridian_has_hero_heading( WP_Post $post ): bool {
	return has_block( 'meridian/hero', $post ) && meridian_blocks_have_hero_heading( parse_blocks( $post->post_content ) );
}

/**
 * Recursive part of meridian_has_hero_heading(). Block data is keyed by field name
 * (`heading`) or, in older ACF storage, by field key (`field_meridian_hero_heading`).
 */
function meridian_blocks_have_hero_heading( array $blocks ): bool {
	foreach ( $blocks as $block ) {
		if ( 'meridian/hero' === ( $block['blockName'] ?? '' ) ) {
			$data    = (array) ( $block['attrs']['data'] ?? array() );
			$heading = $data['heading'] ?? ( $data['field_meridian_hero_heading'] ?? '' );
			if ( is_string( $heading ) && '' !== trim( $heading ) ) {
				return true;
			}
		}
		if ( ! empty( $block['innerBlocks'] ) && meridian_blocks_have_hero_heading( $block['innerBlocks'] ) ) {
			return true;
		}
	}
	return false;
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
	if ( false === $svg ) {
		return '';
	}
	// Decorative: hidden from assistive tech exactly once, whatever the file itself carries.
	$svg = preg_replace( '/\s(?:aria-hidden|focusable)="[^"]*"/', '', $svg, -1 );
	return (string) preg_replace( '/<svg\b/', '<svg aria-hidden="true" focusable="false"', (string) $svg, 1 );
}

/**
 * Link target for a page-starter pattern: the seeded page with this seed key in the current
 * language (then English), else home_url( $path ). Always absolute, so starter links work under a
 * sub-directory install such as Playground's scoped URL.
 */
function meridian_starter_url( string $key, string $path ): string {
	$langs = array( 'en' );
	if ( function_exists( 'pll_current_language' ) && pll_current_language() ) {
		array_unshift( $langs, (string) pll_current_language() );
	}
	foreach ( array_unique( $langs ) as $lang ) {
		$ids = get_posts(
			array(
				'post_type'   => 'page',
				'post_status' => 'publish',
				'numberposts' => 1,
				'fields'      => 'ids',
				'lang'        => '',
				'meta_key'    => '_meridian_seed_key', // phpcs:ignore
				'meta_value'  => $key . ':' . $lang, // phpcs:ignore
			)
		);
		if ( $ids ) {
			return (string) get_permalink( (int) $ids[0] );
		}
	}
	return home_url( $path );
}

/** meridian_starter_url() as the inside of a JSON string, for block attributes in pattern markup. */
function meridian_starter_url_json( string $key, string $path ): string {
	return substr( (string) wp_json_encode( esc_url_raw( meridian_starter_url( $key, $path ) ) ), 1, -1 );
}
