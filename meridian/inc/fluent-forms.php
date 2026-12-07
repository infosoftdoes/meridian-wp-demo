<?php
/**
 * Fluent Forms glue: the list of forms an editor can pick from.
 *
 * @package meridian
 */

defined( 'ABSPATH' ) || exit;

/**
 * Published Fluent Forms, form ID => title. Empty when Fluent Forms is not installed.
 *
 * Read from the plugin's own table: Fluent Forms has no public listing function.
 *
 * @return array<int,string>
 */
function meridian_fluent_form_choices(): array {
	global $wpdb;
	$table = $wpdb->prefix . 'fluentform_forms';
	if ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $table ) ) !== $table ) { // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		return array();
	}
	$choices = array();
	foreach ( (array) $wpdb->get_results( "SELECT id, title FROM {$table} WHERE status = 'published' ORDER BY title ASC" ) as $row ) { // phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL
		$choices[ (int) $row->id ] = (string) $row->title;
	}
	return $choices;
}

/** Fill the Contact block's Form dropdown from the live list. */
add_filter(
	'acf/load_field/key=field_meridian_contact_form',
	function ( array $field ): array {
		$field['choices'] = meridian_fluent_form_choices();
		return $field;
	}
);

/**
 * Fluent Forms' own front-end messages that our forms can show, key => English source.
 * No es_ES language pack is installed for Fluent Forms, so on /es/ these would stay English;
 * they are registered with Polylang (group Meridian) and swapped in through Fluent's filter.
 */
function meridian_fluent_message_sources(): array {
	return array(
		'javascript_handler_failed' => 'The form could not be sent because a script did not load. Reload the page and try again.',
		'file_upload_in_progress'   => 'A file is still uploading. Please wait.',
	);
}

/** Spanish for meridian_fluent_message_sources(); the seed stores it in Polylang's string table. */
function meridian_fluent_message_es(): array {
	return array(
		'javascript_handler_failed' => 'No se pudo enviar el formulario porque un script no se cargó. Vuelva a cargar la página e inténtelo de nuevo.',
		'file_upload_in_progress'   => 'Todavía se está subiendo un archivo. Espere, por favor.',
	);
}

add_action(
	'init',
	function () {
		if ( function_exists( 'pll_register_string' ) ) {
			foreach ( meridian_fluent_message_sources() as $key => $source ) {
				pll_register_string( 'fluent_' . $key, $source, 'Meridian', true );
			}
		}
	}
);

/** Fluent's submission messages in the page's language. */
add_filter(
	'fluentform/form_submission_messages',
	function ( $messages ) {
		if ( ! is_array( $messages ) ) {
			return $messages;
		}
		foreach ( meridian_fluent_message_sources() as $key => $source ) {
			if ( isset( $messages[ $key ] ) ) {
				$messages[ $key ] = meridian_ui( $source );
			}
		}
		return $messages;
	}
);
