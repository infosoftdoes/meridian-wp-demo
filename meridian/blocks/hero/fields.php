<?php
/**
 * Hero field group.
 *
 * @package meridian
 */

defined( 'ABSPATH' ) || exit;

return array(
	'key'      => 'group_meridian_hero',
	'title'    => 'Hero',
	'fields'   => array(
		array(
			'key'   => 'field_meridian_hero_eyebrow',
			'label' => 'Eyebrow',
			'name'  => 'eyebrow',
			'type'  => 'text',
		),
		array(
			'key'      => 'field_meridian_hero_heading',
			'label'    => 'Heading',
			'name'     => 'heading',
			'type'     => 'text',
			'required' => 1,
		),
		array(
			'key'   => 'field_meridian_hero_intro',
			'label' => 'Intro',
			'name'  => 'intro',
			'type'  => 'textarea',
			'rows'  => 3,
		),
		array(
			'key'           => 'field_meridian_hero_primary',
			'label'         => 'Primary button',
			'name'          => 'primary',
			'type'          => 'link',
			'return_format' => 'array',
		),
		array(
			'key'           => 'field_meridian_hero_secondary',
			'label'         => 'Secondary button',
			'name'          => 'secondary',
			'type'          => 'link',
			'return_format' => 'array',
		),
		array(
			'key'           => 'field_meridian_hero_background',
			'label'         => 'Background image',
			'name'          => 'background',
			'type'          => 'image',
			'return_format' => 'id',
			'preview_size'  => 'medium',
			'library'       => 'all',
		),
		array(
			'key'           => 'field_meridian_hero_style',
			'label'         => 'Style',
			'name'          => 'style',
			'type'          => 'select',
			'choices'       => array(
				'dark'  => 'Dark',
				'light' => 'Light',
			),
			'default_value' => 'dark',
			'return_format' => 'value',
		),
	),
	'location' => array(
		array(
			array(
				'param'    => 'block',
				'operator' => '==',
				'value'    => 'meridian/hero',
			),
		),
	),
);
