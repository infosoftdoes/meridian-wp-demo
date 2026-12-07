<?php
/**
 * Rank Math sees Meridian block text.
 *
 * Rank Math analyses the post content in the block editor. Field blocks keep their text in block
 * attributes, so it would see an empty page, and its ACF module reads only the fields of the block
 * that is selected. assets/rank-math-content.js adds every Meridian block's text to the content
 * Rank Math analyses. Nothing changes on the front end.
 *
 * @package meridian
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'enqueue_block_editor_assets',
	function () {
		if ( ! defined( 'RANK_MATH_VERSION' ) ) {
			return;
		}
		wp_enqueue_script(
			'meridian-rank-math-content',
			get_theme_file_uri( 'assets/rank-math-content.js' ),
			array( 'wp-hooks', 'wp-data' ),
			MERIDIAN_VERSION,
			true
		);
	}
);
