<?php
/**
 * Block registration, field groups, editor restrictions.
 *
 * @package meridian
 */

defined( 'ABSPATH' ) || exit;

/** True when the field engine (SCF or ACF Pro) is active. */
function meridian_fields_available(): bool {
	return function_exists( 'acf_add_local_field_group' ) && defined( 'ACF_PRO' );
}

/** Site chrome blocks: server-rendered, no fields, never offered in pages. */
function meridian_chrome_blocks(): array {
	return array( 'site-header', 'site-footer', 'page-title' );
}

/** Register every blocks/<slug>/block.json. Section blocks need the field engine; chrome blocks do not. */
function meridian_register_blocks(): void {
	foreach ( (array) glob( get_theme_file_path( 'blocks/*/block.json' ) ) as $json ) {
		if ( ! meridian_fields_available() && ! in_array( basename( dirname( $json ) ), meridian_chrome_blocks(), true ) ) {
			continue;
		}
		register_block_type( dirname( $json ) );
	}
}
add_action( 'init', 'meridian_register_blocks' );

/** Field groups load on acf/init so SCF is ready. */
function meridian_register_field_groups(): void {
	if ( ! meridian_fields_available() ) {
		return;
	}
	foreach ( (array) glob( get_theme_file_path( 'blocks/*/fields.php' ) ) as $file ) {
		$group = require $file;
		if ( is_array( $group ) ) {
			acf_add_local_field_group( $group );
		}
	}
}
add_action( 'acf/init', 'meridian_register_field_groups' );

/** Non-admins get no code editor. */
add_filter(
	'block_editor_settings_all',
	function ( array $settings ): array {
		if ( ! current_user_can( 'manage_options' ) ) {
			$settings['codeEditingEnabled'] = false;
		}
		return $settings;
	}
);

/** Pages: section blocks plus basic text. Other post types are untouched. */
add_filter(
	'allowed_block_types_all',
	function ( $allowed, $context ) {
		if ( empty( $context->post ) || 'page' !== $context->post->post_type ) {
			return $allowed;
		}
		$names = array( 'core/heading', 'core/paragraph', 'core/list', 'core/list-item', 'core/image' );
		foreach ( (array) glob( get_theme_file_path( 'blocks/*/block.json' ) ) as $json ) {
			$slug = basename( dirname( $json ) );
			if ( in_array( $slug, meridian_chrome_blocks(), true ) ) {
				continue;
			}
			$names[] = 'meridian/' . $slug;
		}
		return $names;
	},
	10,
	2
);
