<?php
/**
 * Site footer: tagline, firm details, footer menu, copyright. All text comes from the site details.
 *
 * @var array    $attributes
 * @var string   $content
 * @var WP_Block $block
 */

defined( 'ABSPATH' ) || exit;

$home = function_exists( 'pll_home_url' ) ? pll_home_url() : home_url( '/' );
$menu = wp_nav_menu(
	array(
		'theme_location' => 'footer',
		'container'      => false,
		'menu_class'     => 'meridian-footer__list',
		'depth'          => 1,
		'fallback_cb'    => false,
		'echo'           => false,
	)
);
$phone = meridian_site_detail( 'phone' );
$email = meridian_site_detail( 'email' );
?>
<div class="meridian-footer">
	<div class="meridian-footer__inner">
		<div class="meridian-footer__brand">
			<a class="meridian-brand" href="<?php echo esc_url( $home ); ?>"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></a>
			<p class="meridian-footer__tagline"><?php echo esc_html( meridian_site_detail( 'tagline' ) ); ?></p>
		</div>
		<dl class="meridian-footer__details">
			<div>
				<dt><?php echo esc_html( meridian_detail_label( 'address' ) ); ?></dt>
				<dd><?php echo esc_html( meridian_site_detail( 'address' ) ); ?></dd>
			</div>
			<div>
				<dt><?php echo esc_html( meridian_detail_label( 'phone' ) ); ?></dt>
				<dd><a href="<?php echo esc_url( meridian_tel_href( $phone ), array( 'tel' ) ); ?>"><?php echo esc_html( $phone ); ?></a></dd>
			</div>
			<div>
				<dt><?php echo esc_html( meridian_detail_label( 'email' ) ); ?></dt>
				<dd><a href="<?php echo esc_url( 'mailto:' . $email, array( 'mailto' ) ); ?>"><?php echo esc_html( $email ); ?></a></dd>
			</div>
		</dl>
		<?php if ( $menu ) : ?>
			<nav class="meridian-footer__nav" aria-label="<?php echo esc_attr( meridian_ui( 'Footer navigation' ) ); ?>"><?php echo $menu; // phpcs:ignore WordPress.Security.EscapeOutput ?></nav>
		<?php endif; ?>
	</div>
	<p class="meridian-footer__legal"><?php echo esc_html( '© ' . gmdate( 'Y' ) . ' ' . meridian_site_detail( 'copyright' ) ); ?></p>
</div>
