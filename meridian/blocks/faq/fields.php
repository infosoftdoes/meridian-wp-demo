<?php
/**
 * FAQ field group.
 *
 * @package meridian
 */

defined( 'ABSPATH' ) || exit;

return array(
	'key'      => 'group_meridian_faq',
	'title'    => 'FAQ',
	'fields'   => array(
		array(
			'key'   => 'field_meridian_faq_heading',
			'label' => 'Heading',
			'name'  => 'heading',
			'type'  => 'text',
		),
		array(
			'key'   => 'field_meridian_faq_intro',
			'label' => 'Intro',
			'name'  => 'intro',
			'type'  => 'textarea',
			'rows'  => 3,
		),
		array(
			'key'          => 'field_meridian_faq_items',
			'label'        => 'Questions',
			'name'         => 'items',
			'type'         => 'repeater',
			'layout'       => 'block',
			'min'          => 1,
			'button_label' => 'Add question',
			'sub_fields'   => array(
				array(
					'key'      => 'field_meridian_faq_items_question',
					'label'    => 'Question',
					'name'     => 'question',
					'type'     => 'text',
					'required' => 1,
				),
				array(
					'key'          => 'field_meridian_faq_items_answer',
					'label'        => 'Answer',
					'name'         => 'answer',
					'type'         => 'wysiwyg',
					'tabs'         => 'visual',
					'toolbar'      => 'basic',
					'media_upload' => 0,
				),
			),
		),
	),
	'location' => array(
		array(
			array(
				'param'    => 'block',
				'operator' => '==',
				'value'    => 'meridian/faq',
			),
		),
	),
);
