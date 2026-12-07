<?php
/**
 * Testimonial field group.
 *
 * @package meridian
 */

defined( 'ABSPATH' ) || exit;

return array(
	'key'      => 'group_meridian_testimonial',
	'title'    => 'Testimonial',
	'fields'   => array(
		array(
			'key'      => 'field_meridian_testimonial_quote',
			'label'    => 'Quote',
			'name'     => 'quote',
			'type'     => 'textarea',
			'rows'     => 4,
			'required' => 1,
		),
		array(
			'key'   => 'field_meridian_testimonial_name',
			'label' => 'Name',
			'name'  => 'name',
			'type'  => 'text',
		),
		array(
			'key'   => 'field_meridian_testimonial_role',
			'label' => 'Role',
			'name'  => 'role',
			'type'  => 'text',
		),
		array(
			'key'   => 'field_meridian_testimonial_company',
			'label' => 'Company',
			'name'  => 'company',
			'type'  => 'text',
		),
		array(
			'key'           => 'field_meridian_testimonial_photo',
			'label'         => 'Photo',
			'name'          => 'photo',
			'type'          => 'image',
			'return_format' => 'id',
			'preview_size'  => 'thumbnail',
			'library'       => 'all',
		),
	),
	'location' => array(
		array(
			array(
				'param'    => 'block',
				'operator' => '==',
				'value'    => 'meridian/testimonial',
			),
		),
	),
);
