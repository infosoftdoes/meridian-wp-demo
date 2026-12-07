<?php
/**
 * Theme supports, menus, block category, SCF admin hidden.
 *
 * @package meridian
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'after_setup_theme',
	function () {
		load_theme_textdomain( 'meridian', get_theme_file_path( 'languages' ) );
		add_theme_support( 'editor-styles' );
		add_editor_style( 'assets/base.css' );
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'post-thumbnails' );
		register_nav_menus(
			array(
				'primary' => __( 'Primary menu', 'meridian' ),
				'footer'  => __( 'Footer menu', 'meridian' ),
			)
		);
	}
);

add_filter(
	'block_categories_all',
	function ( array $categories ): array {
		array_unshift(
			$categories,
			array(
				'slug'  => 'meridian-sections',
				'title' => __( 'Meridian sections', 'meridian' ),
			)
		);
		return $categories;
	}
);

add_action(
	'init',
	function () {
		register_block_pattern_category(
			'meridian-pages',
			array( 'label' => __( 'Page starters', 'meridian' ) )
		);
	}
);

// Editors never see the field-group builder; groups live in code.
add_filter( 'acf/settings/show_admin', '__return_false' );

add_action(
	'wp_enqueue_scripts',
	function () {
		wp_enqueue_style( 'meridian-base', get_theme_file_uri( 'assets/base.css' ), array(), MERIDIAN_VERSION );
	}
);
