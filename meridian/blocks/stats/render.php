<?php
/**
 * Stats strip render template.
 *
 * @var array $block
 * @var bool  $is_preview
 */

defined( 'ABSPATH' ) || exit;

$stats = array();
foreach ( (array) get_field( 'stats' ) as $row ) {
	if ( '' !== trim( (string) ( $row['figure'] ?? '' ) ) ) {
		$stats[] = $row;
	}
}
$stats = array_slice( $stats, 0, 4 );
if ( ! $stats ) {
	echo meridian_placeholder( 'Stats strip: add two to four figures in the sidebar.', $is_preview ); // phpcs:ignore WordPress.Security.EscapeOutput
	return;
}

$anchor = ! empty( $block['anchor'] ) ? ' id="' . esc_attr( $block['anchor'] ) . '"' : '';
?>
<section<?php echo $anchor; // phpcs:ignore ?> class="meridian-stats meridian-section alignfull">
	<div class="meridian-section__inner">
		<dl class="meridian-stats__list" style="--stats: <?php echo (int) count( $stats ); ?>">
			<?php foreach ( $stats as $stat ) : ?>
				<div class="meridian-stat">
					<dt class="meridian-stat__figure"><?php echo esc_html( $stat['figure'] ); ?></dt>
					<?php if ( '' !== trim( (string) ( $stat['label'] ?? '' ) ) ) : ?>
						<dd class="meridian-stat__label"><?php echo esc_html( $stat['label'] ); ?></dd>
					<?php endif; ?>
				</div>
			<?php endforeach; ?>
		</dl>
	</div>
</section>
