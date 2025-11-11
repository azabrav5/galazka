<?php

return array(
	'front-header' =>
	array(
		'navigation'  =>
		array(
			'props' =>
			array(
				'showTopBar' => false,
				'sticky'     => true,
				'overlap'    => true,
			),
			'style' =>
			array(
				'padding' =>
				array(
					'top' =>
					array(
						'value' => 20,
					),
				),
			),
		),
		'logo'        =>
		array(
			'props' =>
			array(
				'layoutType' => 'text',
			),
		),
		'header-menu' =>
		array(
			'props' =>
			array(
				'hoverEffect' =>
				array(
					'type'  => 'bordered-active-item bordered-active-item--bottom',
					'group' =>
					array(
						'border' =>
						array(
							'transition' => 'effect-borders-grow grow-from-left',
						),
					),
				),
			),
		),
		'hero'        =>
		array(
			'props'             =>
			array(
				'heroSection' =>
				array(
					'layout' => 'textOnly',
				),
			),
			'style'             =>
			array(
				'descendants' =>
				array(
					'outer' =>
					array(
						'padding'    =>
						array(
							'top'    =>
							array(
								'value' => 200,
							),
							'bottom' =>
							array(
								'value' => 200,
							),
						),
						'background' =>
						array(
							'overlay' =>
							array(
								'enabled' => false,
							),
							'type'    => 'image',
							'image'   =>
							array(
								'attachment' => 'fixed',
								'size'       => 'cover',
							),
						),
					),
				),
			),
			'full_height'       => false,
			'hero_column_width' => 100,
		),
		'buttons'     =>
		array(
			'value' =>
			array(
				0 =>
				array(
					'label' => 'get in control',
				),
				1 =>
				array(
					'label' => 'contact us',
				),
			),
		),
	),
	'header'       =>
	array(
		'navigation'  =>
		array(
			'props' =>
			array(
				'showTopBar' => false,
				'sticky'     => true,
				'overlap'    => true,
			),
			'style' =>
			array(
				'padding' =>
				array(
					'top' =>
					array(
						'value' => 20,
					),
				),
			),
		),
		'header-menu' =>
		array(
			'props' =>
			array(
				'hoverEffect' =>
				array(
					'type'  => 'bordered-active-item bordered-active-item--bottom',
					'group' =>
					array(
						'border' =>
						array(
							'transition' => 'effect-borders-grow grow-from-left',
						),
					),
				),
			),
		),
		'logo'        =>
		array(
			'props' =>
			array(
				'layoutType' => 'text',
			),
		),
		'hero'        =>
		array(
			'style' =>
			array(
				'descendants' =>
				array(
					'outer' =>
					array(
						'padding' =>
						array(
							'top'    =>
							array(
								'value' => 120,
							),
							'bottom' =>
							array(
								'value' => 150,
							),
						),
					),
				),
			),
		),
	),
);
