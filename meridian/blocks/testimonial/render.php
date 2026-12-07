<?php
/**
 * Testimonial render template.
 *
 * @var array $block
 * @var bool  $is_preview
 */

defined( 'ABSPATH' ) || exit;

$quote = trim( (string) get_field( 'quote' ) );
if ( '' === $quote ) {
	echo meridian_placeholder( 'Testimonial: fill in the fields in the sidebar.', $is_preview ); // phpcs:ignore WordPress.Security.EscapeOutput
	return;
}

$name    = trim( (string) get_field( 'name' ) );
$role    = trim( (string) get_field( 'role' ) );
$company = trim( (string) get_field( 'company' ) );
$photo   = meridian_image( (int) get_field( 'photo' ) ?: null, 'thumbnail', 'meridian-testimonial__photo', $name );

// Initials: first letters of up to two words of the name, uppercase. No name, no disc.
$initials = '';
if ( ! $photo && '' !== $name ) {
	foreach ( array_slice( preg_split( '/\s+/u', $name ) ?: array(), 0, 2 ) as $word ) {
		$initials .= mb_strtoupper( mb_substr( $word, 0, 1 ) );
	}
}

$byline = implode( ', ', array_filter( array( $role, $company ) ) );
$anchor = ! empty( $block['anchor'] ) ? ' id="' . esc_attr( $block['anchor'] ) . '"' : '';
?>
<section<?php echo $anchor; // phpcs:ignore ?> class="meridian-testimonial meridian-section alignfull">
	<figure class="meridian-section__inner meridian-testimonial__figure">
		<span class="meridian-testimonial__mark" aria-hidden="true">&ldquo;</span>
		<blockquote class="meridian-testimonial__quote"><?php echo esc_html( $quote ); ?></blockquote>
		<?php if ( $name || $byline ) : ?>
			<figcaption class="meridian-testimonial__who">
				<?php echo $photo; // phpcs:ignore ?>
				<?php if ( '' !== $initials ) : ?>
					<span class="meridian-testimonial__initials" aria-hidden="true"><?php echo esc_html( $initials ); ?></span>
				<?php endif; ?>
				<span class="meridian-testimonial__text">
					<?php if ( '' !== $name ) : ?>
						<span class="meridian-testimonial__name"><?php echo esc_html( $name ); ?></span>
					<?php endif; ?>
					<?php if ( '' !== $byline ) : ?>
						<span class="meridian-testimonial__byline"><?php echo esc_html( $byline ); ?></span>
					<?php endif; ?>
				</span>
			</figcaption>
		<?php endif; ?>
	</figure>
</section>
