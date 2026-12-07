<?php
/**
 * Card grid render template.
 *
 * @var array $block
 * @var bool  $is_preview
 */

defined( 'ABSPATH' ) || exit;

$cards = array();
foreach ( (array) get_field( 'cards' ) as $row ) {
	if ( '' !== trim( (string) ( $row['title'] ?? '' ) ) ) {
		$cards[] = $row;
	}
}
if ( ! $cards ) {
	echo meridian_placeholder( 'Card grid: add at least one card with a title in the sidebar.', $is_preview ); // phpcs:ignore WordPress.Security.EscapeOutput
	return;
}

$count   = count( $cards );
$cols    = 0 === $count % 4 ? 4 : ( $count >= 3 ? 3 : $count );
$heading = trim( (string) get_field( 'heading' ) );
$intro   = trim( (string) get_field( 'intro' ) );
$anchor  = ! empty( $block['anchor'] ) ? ' id="' . esc_attr( $block['anchor'] ) . '"' : '';
?>
<section<?php echo $anchor; // phpcs:ignore ?> class="meridian-card-grid meridian-section alignfull">
	<div class="meridian-section__inner">
		<?php if ( '' !== $heading || '' !== $intro ) : ?>
			<div class="meridian-section__head">
				<?php if ( '' !== $heading ) : ?>
					<h2 class="meridian-section__heading"><?php echo esc_html( $heading ); ?></h2>
				<?php endif; ?>
				<?php if ( '' !== $intro ) : ?>
					<p class="meridian-section__intro"><?php echo esc_html( $intro ); ?></p>
				<?php endif; ?>
			</div>
		<?php endif; ?>
		<div class="meridian-card-grid__grid meridian-card-grid__grid--cols-<?php echo (int) $cols; ?>">
			<?php
			foreach ( $cards as $card ) :
				$icon  = meridian_icon( (string) ( $card['icon'] ?? '' ) );
				$image = meridian_image( (int) ( $card['image'] ?? 0 ) ?: null, 'medium_large', 'meridian-card__img' );
				$text  = trim( (string) ( $card['text'] ?? '' ) );
				$more  = ! empty( $card['link']['url'] )
					? meridian_link( $card['link'], 'meridian-card__more' )
					: '';
				?>
				<article class="meridian-card<?php echo $more ? ' has-link' : ''; ?>">
					<?php if ( $image ) : ?>
						<div class="meridian-card__media"><?php echo $image; // phpcs:ignore ?></div>
					<?php endif; ?>
					<div class="meridian-card__body">
						<?php if ( $icon ) : ?>
							<span class="meridian-card__icon"><?php echo $icon; // phpcs:ignore ?></span>
						<?php endif; ?>
						<h3 class="meridian-card__title"><?php echo esc_html( $card['title'] ); ?></h3>
						<?php if ( '' !== $text ) : ?>
							<p class="meridian-card__text"><?php echo esc_html( $text ); ?></p>
						<?php endif; ?>
						<?php echo $more; // phpcs:ignore ?>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
