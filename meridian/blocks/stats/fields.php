<?php
/**
 * Stats strip field group.
 *
 * @package meridian
 */

defined( 'ABSPATH' ) || exit;

return array(
	'key'      => 'group_meridian_stats',
	'title'    => 'Stats strip',
	'fields'   => array(
		array(
			'key'          => 'field_meridian_stats_stats',
			'label'        => 'Figures',
			'name'         => 'stats',
			'type'         => 'repeater',
			'layout'       => 'block',
			'min'          => 2,
			'max'          => 4,
			'button_label' => 'Add figure',
			'sub_fields'   => array(
				array(
					'key'          => 'field_meridian_stats_stats_figure',
					'label'        => 'Figure',
					'name'         => 'figure',
					'type'         => 'text',
					'required'     => 1,
					'instructions' => 'For example 350+',
				),
				array(
					'key'   => 'field_meridian_stats_stats_label',
					'label' => 'Label',
					'name'  => 'label',
					'type'  => 'text',
				),
			),
		),
	),
	'location' => array(
		array(
			array(
				'param'    => 'block',
				'operator' => '==',
				'value'    => 'meridian/stats',
			),
		),
	),
);
