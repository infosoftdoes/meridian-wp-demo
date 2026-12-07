<?php
/**
 * FAQPage structured data, collected from FAQ blocks while the template renders.
 *
 * In a block theme the template renders before wp_head (template-canvas.php), so every
 * FAQ block has called add() by the time the head prints.
 *
 * @package meridian
 */

defined( 'ABSPATH' ) || exit;

final class Meridian_Faq_Schema {

	/** @var array<int,array{question:string,answer:string}> */
	private static array $items = array();

	/** True once Rank Math's JSON-LD filter has run and taken our node. */
	private static bool $handed_to_rank_math = false;

	public static function boot(): void {
		add_filter( 'rank_math/json_ld', array( __CLASS__, 'filter_rank_math' ), 100 );
		add_action( 'wp_head', array( __CLASS__, 'print_fallback' ), 99 );
	}

	/** Record one question. Answer is the rendered answer HTML. */
	public static function add( string $question, string $answer_html ): void {
		foreach ( self::$items as $item ) {
			if ( $item['question'] === $question && $item['answer'] === $answer_html ) {
				return; // Same block rendered twice in one request (excerpt pass, Query Loop).
			}
		}
		self::$items[] = array(
			'question' => $question,
			'answer'   => $answer_html,
		);
	}

	/** @return array<int,array{question:string,answer:string}> */
	public static function items(): array {
		return self::$items;
	}

	/** Plain text for schema: block ends become spaces, tags stripped, entities decoded, whitespace collapsed. */
	private static function plain( string $html ): string {
		$html = preg_replace( '#</?(?:p|br|ul|ol|li|blockquote|div|h[1-6]|tr|td)\b[^>]*>#i', ' ', $html );
		$text = html_entity_decode( wp_strip_all_tags( (string) $html ), ENT_QUOTES | ENT_HTML5, 'UTF-8' );
		return trim( (string) preg_replace( '/\s+/u', ' ', $text ) );
	}

	/** FAQPage node, or null when no FAQ block rendered. */
	public static function node(): ?array {
		$entities = array();
		foreach ( self::$items as $item ) {
			$entities[] = array(
				'@type'          => 'Question',
				'name'           => self::plain( $item['question'] ),
				'acceptedAnswer' => array(
					'@type' => 'Answer',
					'text'  => self::plain( $item['answer'] ),
				),
			);
		}
		if ( ! $entities ) {
			return null;
		}
		return array(
			'@type'      => 'FAQPage',
			'mainEntity' => $entities,
		);
	}

	/** Rank Math: add our node to its graph. */
	public static function filter_rank_math( $data ) {
		$node = self::node();
		if ( null === $node || ! is_array( $data ) ) {
			return $data;
		}
		$data['FAQPage']           = $node;
		self::$handed_to_rank_math = true;
		return $data;
	}

	/** No Rank Math graph took the node: print our own single script. */
	public static function print_fallback(): void {
		$node = self::node();
		if ( null === $node || self::$handed_to_rank_math ) {
			return;
		}
		$json = wp_json_encode(
			array( '@context' => 'https://schema.org' ) + $node,
			JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG
		);
		echo '<script type="application/ld+json">' . $json . "</script>\n"; // phpcs:ignore WordPress.Security.EscapeOutput
	}
}

Meridian_Faq_Schema::boot();
