<?php
/**
 * Contact field group. The Form choices are filled at load by inc/fluent-forms.php.
 *
 * @package meridian
 */

defined( 'ABSPATH' ) || exit;

return array(
	'key'      => 'group_meridian_contact',
	'title'    => 'Contact',
	'fields'   => array(
		array(
			'key'      => 'field_meridian_contact_heading',
			'label'    => 'Heading',
			'name'     => 'heading',
			'type'     => 'text',
			'required' => 1,
		),
		array(
			'key'   => 'field_meridian_contact_intro',
			'label' => 'Intro',
			'name'  => 'intro',
			'type'  => 'textarea',
			'rows'  => 3,
		),
		array(
			'key'           => 'field_meridian_contact_form',
			'label'         => 'Form',
			'name'          => 'form',
			'type'          => 'select',
			'choices'       => array(),
			'allow_null'    => 1,
			'return_format' => 'value',
			'instructions'  => 'Forms are created and edited under Fluent Forms.',
		),
		array(
			'key'           => 'field_meridian_contact_show_details',
			'label'         => 'Show firm details',
			'name'          => 'show_details',
			'type'          => 'true_false',
			'default_value' => 1,
			'ui'            => 1,
			'message'       => '',
			'instructions'  => 'Address, phone and email from the site details.',
		),
	),
	'location' => array(
		array(
			array(
				'param'    => 'block',
				'operator' => '==',
				'value'    => 'meridian/contact',
			),
		),
	),
);
