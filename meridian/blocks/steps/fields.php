<?php
/**
 * Process steps field group.
 *
 * @package meridian
 */

defined( 'ABSPATH' ) || exit;

return array(
	'key'      => 'group_meridian_steps',
	'title'    => 'Process steps',
	'fields'   => array(
		array(
			'key'   => 'field_meridian_steps_heading',
			'label' => 'Heading',
			'name'  => 'heading',
			'type'  => 'text',
		),
		array(
			'key'   => 'field_meridian_steps_intro',
			'label' => 'Intro',
			'name'  => 'intro',
			'type'  => 'textarea',
			'rows'  => 3,
		),
		array(
			'key'          => 'field_meridian_steps_steps',
			'label'        => 'Steps',
			'name'         => 'steps',
			'type'         => 'repeater',
			'layout'       => 'block',
			'min'          => 2,
			'button_label' => 'Add step',
			'sub_fields'   => array(
				array(
					'key'      => 'field_meridian_steps_steps_title',
					'label'    => 'Title',
					'name'     => 'title',
					'type'     => 'text',
					'required' => 1,
				),
				array(
					'key'   => 'field_meridian_steps_steps_text',
					'label' => 'Text',
					'name'  => 'text',
					'type'  => 'textarea',
					'rows'  => 3,
				),
			),
		),
	),
	'location' => array(
		array(
			array(
				'param'    => 'block',
				'operator' => '==',
				'value'    => 'meridian/steps',
			),
		),
	),
);
