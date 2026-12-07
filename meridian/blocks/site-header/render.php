<?php
/**
 * Site header: brand, primary menu, language switcher, mobile menu button.
 * The brand is a link, not a heading; the page's h1 belongs to the Hero or the page title.
 *
 * @var array    $attributes
 * @var string   $content
 * @var WP_Block $block
 */

defined( 'ABSPATH' ) || exit;

$home = function_exists( 'pll_home_url' ) ? pll_home_url() : home_url( '/' );
$menu = wp_nav_menu(
	array(
		'theme_location' => 'primary',
		'container'      => false,
		'menu_class'     => 'meridian-nav__list',
		'depth'          => 1,
		'fallback_cb'    => false,
		'echo'           => false,
	)
);

// Every language, current one first marked; the others link to this page's translation.
$langs = function_exists( 'pll_the_languages' ) ? (array) pll_the_languages( array( 'raw' => 1 ) ) : array();
?>
<div class="meridian-header">
	<div class="meridian-header__inner">
		<a class="meridian-brand" href="<?php echo esc_url( $home ); ?>"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></a>
		<button type="button" class="meridian-nav-toggle" aria-expanded="false" aria-controls="meridian-header-panel">
			<span class="meridian-nav-toggle__label"><?php echo esc_html( meridian_ui( 'Menu' ) ); ?></span>
			<span class="meridian-nav-toggle__bars" aria-hidden="true"></span>
		</button>
		<div class="meridian-header__panel" id="meridian-header-panel">
			<?php if ( $menu ) : ?>
				<nav class="meridian-nav" aria-label="<?php echo esc_attr( meridian_ui( 'Primary navigation' ) ); ?>"><?php echo $menu; // phpcs:ignore WordPress.Security.EscapeOutput ?></nav>
			<?php endif; ?>
			<?php if ( count( $langs ) > 1 ) : ?>
				<nav class="meridian-lang" aria-label="<?php echo esc_attr( meridian_ui( 'Language' ) ); ?>">
					<ul>
						<?php foreach ( $langs as $lang ) : ?>
							<li>
								<?php if ( ! empty( $lang['current_lang'] ) ) : ?>
									<span class="meridian-lang__current" aria-current="true"><?php echo esc_html( $lang['name'] ); ?></span>
								<?php else : ?>
									<a href="<?php echo esc_url( $lang['url'] ); ?>" lang="<?php echo esc_attr( $lang['slug'] ); ?>" hreflang="<?php echo esc_attr( $lang['slug'] ); ?>"><?php echo esc_html( $lang['name'] ); ?></a>
								<?php endif; ?>
							</li>
						<?php endforeach; ?>
					</ul>
				</nav>
			<?php endif; ?>
		</div>
	</div>
</div>
