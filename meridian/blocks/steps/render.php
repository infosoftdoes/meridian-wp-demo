<?php
/**
 * Process steps render template.
 *
 * @var array $block
 * @var bool  $is_preview
 */

defined( 'ABSPATH' ) || exit;

$steps = array();
foreach ( (array) get_field( 'steps' ) as $row ) {
	if ( '' !== trim( (string) ( $row['title'] ?? '' ) ) ) {
		$steps[] = $row;
	}
}
if ( ! $steps ) {
	echo meridian_placeholder( 'Process steps: add at least two steps with a title in the sidebar.', $is_preview ); // phpcs:ignore WordPress.Security.EscapeOutput
	return;
}

$heading = trim( (string) get_field( 'heading' ) );
$intro   = trim( (string) get_field( 'intro' ) );
$anchor  = ! empty( $block['anchor'] ) ? ' id="' . esc_attr( $block['anchor'] ) . '"' : '';
?>
<section<?php echo $anchor; // phpcs:ignore ?> class="meridian-steps meridian-section alignfull">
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
		<ol class="meridian-steps__list" style="--steps: <?php echo (int) count( $steps ); ?>">
			<?php foreach ( $steps as $i => $step ) : ?>
				<?php $text = trim( (string) ( $step['text'] ?? '' ) ); ?>
				<li class="meridian-step">
					<span class="meridian-step__num"><?php echo esc_html( str_pad( (string) ( $i + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></span>
					<h3 class="meridian-step__title"><?php echo esc_html( $step['title'] ); ?></h3>
					<?php if ( '' !== $text ) : ?>
						<p class="meridian-step__text"><?php echo esc_html( $text ); ?></p>
					<?php endif; ?>
				</li>
			<?php endforeach; ?>
		</ol>
	</div>
</section>
