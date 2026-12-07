<?php
/**
 * Card grid field group.
 *
 * @package meridian
 */

defined( 'ABSPATH' ) || exit;

return array(
	'key'      => 'group_meridian_card-grid',
	'title'    => 'Card grid',
	'fields'   => array(
		array(
			'key'   => 'field_meridian_card-grid_heading',
			'label' => 'Heading',
			'name'  => 'heading',
			'type'  => 'text',
		),
		array(
			'key'   => 'field_meridian_card-grid_intro',
			'label' => 'Intro',
			'name'  => 'intro',
			'type'  => 'textarea',
			'rows'  => 3,
		),
		array(
			'key'          => 'field_meridian_card-grid_cards',
			'label'        => 'Cards',
			'name'         => 'cards',
			'type'         => 'repeater',
			'layout'       => 'block',
			'min'          => 1,
			'button_label' => 'Add card',
			'sub_fields'   => array(
				array(
					'key'           => 'field_meridian_card-grid_cards_icon',
					'label'         => 'Icon',
					'name'          => 'icon',
					'type'          => 'select',
					'choices'       => array( '' => 'None' ) + meridian_icon_choices(),
					'default_value' => '',
					'return_format' => 'value',
				),
				array(
					'key'           => 'field_meridian_card-grid_cards_image',
					'label'         => 'Image',
					'name'          => 'image',
					'type'          => 'image',
					'return_format' => 'id',
					'preview_size'  => 'medium',
					'library'       => 'all',
				),
				array(
					'key'      => 'field_meridian_card-grid_cards_title',
					'label'    => 'Title',
					'name'     => 'title',
					'type'     => 'text',
					'required' => 1,
				),
				array(
					'key'   => 'field_meridian_card-grid_cards_text',
					'label' => 'Text',
					'name'  => 'text',
					'type'  => 'textarea',
					'rows'  => 3,
				),
				array(
					'key'           => 'field_meridian_card-grid_cards_link',
					'label'         => 'Link',
					'name'          => 'link',
					'type'          => 'link',
					'return_format' => 'array',
				),
			),
		),
	),
	'location' => array(
		array(
			array(
				'param'    => 'block',
				'operator' => '==',
				'value'    => 'meridian/card-grid',
			),
		),
	),
);
