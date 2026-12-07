<?php
/**
 * FAQ render template.
 *
 * @var array $block
 * @var bool  $is_preview
 */

defined( 'ABSPATH' ) || exit;

$items = array();
// Unformatted rows are keyed by field key; accept the name too in case a version keys by name.
foreach ( (array) get_field( 'items', false, false ) as $row ) {
	$question = trim( (string) ( $row['field_meridian_faq_items_question'] ?? $row['question'] ?? '' ) );
	if ( '' === $question ) {
		continue;
	}
	// Raw value, not the formatted one (which runs content filters). wpautop + wp_kses_post covers TinyMCE output.
	$items[] = array(
		'question' => $question,
		'answer'   => wp_kses_post( wpautop( (string) ( $row['field_meridian_faq_items_answer'] ?? $row['answer'] ?? '' ) ) ),
	);
}
if ( ! $items ) {
	echo meridian_placeholder( 'FAQ: add at least one question in the sidebar.', $is_preview ); // phpcs:ignore WordPress.Security.EscapeOutput
	return;
}

// Structured data is a front-end concern; the editor preview must not feed it.
if ( ! $is_preview ) {
	foreach ( $items as $item ) {
		Meridian_Faq_Schema::add( $item['question'], $item['answer'] );
	}
}

$heading = trim( (string) get_field( 'heading' ) );
$intro   = trim( (string) get_field( 'intro' ) );
$anchor  = ! empty( $block['anchor'] ) ? ' id="' . esc_attr( $block['anchor'] ) . '"' : '';
?>
<section<?php echo $anchor; // phpcs:ignore ?> class="meridian-faq meridian-section alignfull">
	<div class="meridian-section__inner">
		<?php if ( '' !== $heading || '' !== $intro ) : ?>
			<div class="meridian-section__head">
				<?php if ( '' !== $heading ) : ?>
					<h2 class="meridian-section__heading meridian-faq__heading"><?php echo esc_html( $heading ); ?></h2>
				<?php endif; ?>
				<?php if ( '' !== $intro ) : ?>
					<p class="meridian-section__intro"><?php echo esc_html( $intro ); ?></p>
				<?php endif; ?>
			</div>
		<?php endif; ?>
		<div class="meridian-faq__list">
			<?php foreach ( $items as $item ) : ?>
				<details class="meridian-faq__item">
					<summary class="meridian-faq__question"><?php echo esc_html( $item['question'] ); ?></summary>
					<div class="meridian-faq__answer"><?php echo $item['answer']; // phpcs:ignore ?></div>
				</details>
			<?php endforeach; ?>
		</div>
	</div>
</section>
