<?php
/**
 * Site details: tagline, address, phone, email, copyright.
 *
 * Editors change them on the SCF options page "Site details" (or, with no options-page
 * support, under Settings). Every value is registered with Polylang so it can be translated.
 *
 * @package meridian
 */

defined( 'ABSPATH' ) || exit;

/** Key => [ label, English default ]. The defaults are also what shows before anyone saves. */
function meridian_site_detail_fields(): array {
	return array(
		'tagline'   => array( 'Tagline', 'Tax, risk and compliance advisory for mid-sized companies.' ),
		'address'   => array( 'Address', '200 Lakeview Plaza, Suite 1400, Chicago, IL 60601' ),
		'phone'     => array( 'Phone', '(312) 555-0142' ),
		'email'     => array( 'Email', 'hello@meridian-advisory.example' ),
		'copyright' => array( 'Copyright line', 'Meridian Advisory. All rights reserved.' ),
	);
}

/** True when SCF/ACF offers an options page API. */
function meridian_site_details_use_scf(): bool {
	return function_exists( 'acf_add_options_page' ) && function_exists( 'acf_add_local_field_group' );
}

/** The value an editor saved, or the English default. Never translated. */
function meridian_site_detail_source( string $key ): string {
	$fields = meridian_site_detail_fields();
	if ( ! isset( $fields[ $key ] ) ) {
		return '';
	}
	$value = meridian_site_details_use_scf()
		? get_field( $key, 'option' )
		: ( get_option( 'meridian_site_details', array() )[ $key ] ?? '' );
	$value = trim( (string) $value );
	return '' !== $value ? $value : $fields[ $key ][1];
}

/** Site detail for the current language. */
function meridian_site_detail( string $key ): string {
	$value = meridian_site_detail_source( $key );
	return function_exists( 'pll__' ) ? pll__( $value ) : $value;
}

/** tel: href for a display number. A bare US number gets +1. */
function meridian_tel_href( string $phone ): string {
	$plus   = str_starts_with( trim( $phone ), '+' ) ? '+' : '';
	$digits = preg_replace( '/\D/', '', $phone );
	if ( '' === $plus ) {
		if ( 10 === strlen( $digits ) ) {
			$digits = '1' . $digits;
		}
		$plus = '+';
	}
	return 'tel:' . $plus . $digits;
}

/** SCF options page and its field group. */
add_action(
	'acf/init',
	function () {
		if ( ! meridian_site_details_use_scf() ) {
			return;
		}
		acf_add_options_page(
			array(
				'page_title' => 'Site details',
				'menu_title' => 'Site details',
				'menu_slug'  => 'meridian-site-details',
				'capability' => 'edit_theme_options',
				'icon_url'   => 'dashicons-building',
				'position'   => 59,
				'redirect'   => false,
			)
		);
		$fields = array();
		foreach ( meridian_site_detail_fields() as $key => $def ) {
			$fields[] = array(
				'key'           => 'field_meridian_detail_' . $key,
				'label'         => $def[0],
				'name'          => $key,
				'type'          => 'text',
				'default_value' => $def[1],
				'instructions'  => 'Translate it under Languages, Translations (group Meridian).',
			);
		}
		acf_add_local_field_group(
			array(
				'key'      => 'group_meridian_site_details',
				'title'    => 'Site details',
				'fields'   => $fields,
				'location' => array( array( array( 'param' => 'options_page', 'operator' => '==', 'value' => 'meridian-site-details' ) ) ),
			)
		);
	}
);

/** Fallback with no options-page support: a Settings page on the core Settings API. */
add_action(
	'admin_init',
	function () {
		if ( meridian_site_details_use_scf() ) {
			return;
		}
		register_setting(
			'meridian_site_details',
			'meridian_site_details',
			array(
				'type'              => 'array',
				'sanitize_callback' => fn( $in ) => array_map( 'sanitize_text_field', (array) $in ),
			)
		);
		add_settings_section( 'meridian_site_details', 'Site details', '__return_false', 'meridian-site-details' );
		foreach ( meridian_site_detail_fields() as $key => $def ) {
			add_settings_field(
				$key,
				$def[0],
				function () use ( $key ) {
					printf( '<input type="text" class="regular-text" name="meridian_site_details[%1$s]" value="%2$s">', esc_attr( $key ), esc_attr( meridian_site_detail_source( $key ) ) );
				},
				'meridian-site-details',
				'meridian_site_details'
			);
		}
	}
);

add_action(
	'admin_menu',
	function () {
		if ( meridian_site_details_use_scf() ) {
			return;
		}
		add_options_page(
			'Site details',
			'Site details',
			'edit_theme_options',
			'meridian-site-details',
			function () {
				echo '<div class="wrap"><h1>Site details</h1><form method="post" action="options.php">';
				settings_fields( 'meridian_site_details' );
				do_settings_sections( 'meridian-site-details' );
				submit_button();
				echo '</form></div>';
			}
		);
	}
);

/** Register the current values with Polylang (admin requests only, as Polylang requires). */
add_action(
	'init',
	function () {
		if ( ! function_exists( 'pll_register_string' ) ) {
			return;
		}
		foreach ( array_keys( meridian_site_detail_fields() ) as $key ) {
			pll_register_string( $key, meridian_site_detail_source( $key ), 'Meridian' );
		}
	},
	20
);
