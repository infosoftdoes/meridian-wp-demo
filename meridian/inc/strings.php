<?php
/**
 * Theme strings that Polylang translates.
 *
 * @package meridian
 */

defined( 'ABSPATH' ) || exit;

/** Contact block detail labels, key => English source. The seed supplies the Spanish. */
function meridian_detail_labels(): array {
	return array(
		'address' => 'Office',
		'phone'   => 'Phone',
		'email'   => 'Email',
	);
}

/** Header, footer and page-title UI text (sources), translated through Polylang. */
function meridian_ui_strings(): array {
	return array(
		'Menu',
		'Language',
		'Primary navigation',
		'Footer navigation',
		'Page not found',
		'The page you were looking for has moved or no longer exists.',
		'Back to the home page',
		'Search results',
	);
}

/** Translated UI text; the English source when Polylang is not active. */
function meridian_ui( string $source ): string {
	return function_exists( 'pll__' ) ? pll__( $source ) : $source;
}

/** Register the labels in the "Meridian" string group. */
function meridian_register_strings(): void {
	if ( ! function_exists( 'pll_register_string' ) ) {
		return;
	}
	foreach ( meridian_detail_labels() as $key => $label ) {
		pll_register_string( 'contact_detail_' . $key, $label, 'Meridian' );
	}
	foreach ( meridian_ui_strings() as $source ) {
		pll_register_string( 'ui_' . sanitize_key( $source ), $source, 'Meridian' );
	}
}
add_action( 'init', 'meridian_register_strings' );

/** Translated detail label; the English source when Polylang is not active. */
function meridian_detail_label( string $key ): string {
	$label = meridian_detail_labels()[ $key ] ?? '';
	return function_exists( 'pll__' ) ? pll__( $label ) : $label;
}
