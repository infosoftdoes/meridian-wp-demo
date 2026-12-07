<?php
/**
 * Text and image field group.
 *
 * @package meridian
 */

defined( 'ABSPATH' ) || exit;

return array(
	'key'      => 'group_meridian_text-image',
	'title'    => 'Text and image',
	'fields'   => array(
		array(
			'key'      => 'field_meridian_text-image_heading',
			'label'    => 'Heading',
			'name'     => 'heading',
			'type'     => 'text',
			'required' => 1,
		),
		array(
			'key'          => 'field_meridian_text-image_body',
			'label'        => 'Body',
			'name'         => 'body',
			'type'         => 'wysiwyg',
			'tabs'         => 'visual',
			'toolbar'      => 'basic',
			'media_upload' => 0,
		),
		array(
			'key'           => 'field_meridian_text-image_image',
			'label'         => 'Image',
			'name'          => 'image',
			'type'          => 'image',
			'return_format' => 'id',
			'preview_size'  => 'medium',
			'library'       => 'all',
		),
		array(
			'key'           => 'field_meridian_text-image_image_side',
			'label'         => 'Image side',
			'name'          => 'image_side',
			'type'          => 'select',
			'choices'       => array(
				'right' => 'Right',
				'left'  => 'Left',
			),
			'default_value' => 'right',
			'return_format' => 'value',
		),
		array(
			'key'           => 'field_meridian_text-image_button',
			'label'         => 'Button',
			'name'          => 'button',
			'type'          => 'link',
			'return_format' => 'array',
		),
	),
	'location' => array(
		array(
			array(
				'param'    => 'block',
				'operator' => '==',
				'value'    => 'meridian/text-image',
			),
		),
	),
);
