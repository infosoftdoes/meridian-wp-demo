<?php
/**
 * Contact render template.
 *
 * @var array $block
 * @var bool  $is_preview
 */

defined( 'ABSPATH' ) || exit;

$heading = trim( (string) get_field( 'heading' ) );
if ( '' === $heading ) {
	echo meridian_placeholder( 'Contact: add a heading and choose a form in the sidebar.', $is_preview ); // phpcs:ignore WordPress.Security.EscapeOutput
	return;
}

$intro        = trim( (string) get_field( 'intro' ) );
$show_details = (bool) get_field( 'show_details' );
$anchor       = ! empty( $block['anchor'] ) ? ' id="' . esc_attr( $block['anchor'] ) . '"' : '';

// Raw value: a saved ID can outlive its form, so check it against the live list.
$form_id = (int) get_field( 'form', false, false );
$choices = meridian_fluent_form_choices();
$form    = '';
if ( $form_id && isset( $choices[ $form_id ] ) ) {
	if ( $is_preview ) {
		// The editor shows a label, not the live form, so Fluent Forms' scripts never load in the canvas.
		$form = '<div class="meridian-placeholder">' . esc_html( 'Form: ' . $choices[ $form_id ] . '. It shows on the live page.' ) . '</div>';
	} else {
		$form = do_shortcode( '[fluentform id="' . $form_id . '"]' );
	}
} elseif ( $is_preview ) {
	$message = $form_id
		? sprintf( 'Contact: form #%d no longer exists. Choose another form in the sidebar.', $form_id )
		: 'Contact: choose a form in the sidebar.';
	$form    = meridian_placeholder( $message, true );
}

// Firm details come from the site details options.
$details = array();
if ( $show_details && function_exists( 'meridian_site_detail' ) ) {
	foreach ( array_keys( meridian_detail_labels() ) as $key ) {
		$value = trim( (string) meridian_site_detail( $key ) );
		if ( '' !== $value ) {
			$details[ $key ] = array(
				'label' => meridian_detail_label( $key ),
				'value' => $value,
			);
		}
	}
}

$classes = 'meridian-contact meridian-section alignfull' . ( '' === $form ? ' is-no-form' : '' );
?>
<section<?php echo $anchor; // phpcs:ignore ?> class="<?php echo esc_attr( $classes ); ?>">
	<div class="meridian-section__inner meridian-contact__grid">
		<div class="meridian-contact__text">
			<h2 class="meridian-section__heading meridian-contact__heading"><?php echo esc_html( $heading ); ?></h2>
			<?php if ( '' !== $intro ) : ?>
				<p class="meridian-section__intro meridian-contact__intro"><?php echo esc_html( $intro ); ?></p>
			<?php endif; ?>
			<?php if ( $details ) : ?>
				<dl class="meridian-contact__details">
					<?php foreach ( $details as $key => $detail ) : ?>
						<div class="meridian-contact__detail">
							<dt><?php echo esc_html( $detail['label'] ); ?></dt>
							<dd>
								<?php if ( 'phone' === $key ) : ?>
									<a href="<?php echo esc_url( meridian_tel_href( $detail['value'] ), array( 'tel' ) ); ?>"><?php echo esc_html( $detail['value'] ); ?></a>
								<?php elseif ( 'email' === $key ) : ?>
									<a href="mailto:<?php echo esc_attr( $detail['value'] ); ?>"><?php echo esc_html( $detail['value'] ); ?></a>
								<?php else : ?>
									<?php echo esc_html( $detail['value'] ); ?>
								<?php endif; ?>
							</dd>
						</div>
					<?php endforeach; ?>
				</dl>
			<?php endif; ?>
		</div>
		<?php if ( '' !== $form ) : ?>
			<div class="meridian-contact__form"><?php echo $form; // phpcs:ignore ?></div>
		<?php endif; ?>
	</div>
</section>
