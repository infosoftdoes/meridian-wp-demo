<?php
/**
 * Page title: the h1 for every view that has no Hero with a heading. Such a Hero renders the h1 itself.
 *
 * Singular views use the post's title. The posts page, archives, search and 404 come
 * through index.html and 404.html, so they get their own title (and the posts page its excerpt).
 *
 * @var array    $attributes
 * @var string   $content
 * @var WP_Block $block
 */

defined( 'ABSPATH' ) || exit;

$title = '';
$lede  = '';
$link  = '';

if ( is_404() ) {
	$title = meridian_ui( 'Page not found' );
	$lede  = meridian_ui( 'The page you were looking for has moved or no longer exists.' );
	$home  = function_exists( 'pll_home_url' ) ? pll_home_url() : home_url( '/' );
	$link  = sprintf( '<a class="meridian-btn meridian-btn--solid" href="%s">%s</a>', esc_url( $home ), esc_html( meridian_ui( 'Back to the home page' ) ) );
} elseif ( is_home() && ! is_front_page() ) {
	// The posts page: its own title and excerpt, already in the current language.
	$page  = get_queried_object();
	$title = $page instanceof WP_Post ? get_the_title( $page ) : '';
	$lede  = $page instanceof WP_Post ? trim( $page->post_excerpt ) : '';
} elseif ( is_search() ) {
	$title = meridian_ui( 'Search results' );
} elseif ( is_archive() ) {
	add_filter( 'get_the_archive_title_prefix', '__return_empty_string' );
	$title = wp_strip_all_tags( get_the_archive_title() );
	remove_filter( 'get_the_archive_title_prefix', '__return_empty_string' );
} else {
	$post_id = (int) ( $block->context['postId'] ?? get_the_ID() );
	$post    = $post_id ? get_post( $post_id ) : null;
	if ( ! $post || meridian_has_hero_heading( $post ) ) {
		return;
	}
	$title = get_the_title( $post );
}

if ( '' === trim( $title ) ) {
	return;
}
printf( '<h1 class="meridian-page-title">%s</h1>', esc_html( $title ) );
if ( '' !== $lede || '' !== $link ) {
	printf(
		'<div class="meridian-page-title__lede">%s%s</div>',
		'' !== $lede ? '<p>' . esc_html( $lede ) . '</p>' : '',
		$link // phpcs:ignore WordPress.Security.EscapeOutput
	);
}
