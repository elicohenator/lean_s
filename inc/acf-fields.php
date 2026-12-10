<?php
/**
 * ACF field groups for update pages and theme settings.
 *
 * @package Hanagariya
 */

/**
 * Register local field groups once ACF is ready.
 */
function hanagariya_register_fields(): void {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	$colors  = hanagariya_color_choices();
	$opening = hanagariya_opening_layouts();

	acf_add_local_field_group(
		array(
			'key'                   => 'group_hanagariya_update',
			'title'                 => 'עדכון',
			'fields'                => array(
				array(
					'key'     => 'field_hanagariya_date',
					'label'   => 'תאריך',
					'name'    => 'date',
					'type'    => 'text',
					'wrapper' => array( 'width' => '50' ),
				),
				array(
					'key'          => 'field_hanagariya_headline',
					'label'        => 'כותרת',
					'name'         => 'headline',
					'type'         => 'textarea',
					'rows'         => 3,
					'new_lines'    => '',
					'instructions' => 'שורות נפרדות יופיעו זו מתחת לזו.',
					'wrapper'      => array( 'width' => '50' ),
				),
				array(
					'key'          => 'field_hanagariya_columns',
					'label'        => 'עמודות',
					'name'         => 'columns',
					'type'         => 'repeater',
					'layout'       => 'block',
					'button_label' => 'הוספת עמודה',
					'collapsed'    => 'field_hanagariya_column_title',
					'instructions' => 'הסדר כאן הוא הסדר בעמוד.',
					'sub_fields'   => array(
						array(
							'key'      => 'field_hanagariya_column_title',
							'label'    => 'כותרת',
							'name'     => 'title',
							'type'     => 'text',
							'required' => 1,
							'wrapper'  => array( 'width' => '25' ),
						),
						array(
							'key'            => 'field_hanagariya_column_color',
							'label'          => 'צבע',
							'name'           => 'color',
							'type'           => 'color_picker',
							'default_value'  => '#ff8000',
							'return_format'  => 'string',
							'enable_opacity' => 0,
							'wrapper'        => array( 'width' => '25' ),
						),
						array(
							'key'            => 'field_hanagariya_column_number_color',
							'label'          => 'צבע המספר',
							'name'           => 'number_color',
							'type'           => 'color_picker',
							'default_value'  => '#ffffff',
							'return_format'  => 'string',
							'enable_opacity' => 0,
							'wrapper'        => array( 'width' => '25' ),
						),
						array(
							'key'            => 'field_hanagariya_column_bg_color',
							'label'          => 'צבע רקע',
							'name'           => 'background_color',
							'type'           => 'color_picker',
							'return_format'  => 'string',
							'enable_opacity' => 0,
							'wrapper'        => array( 'width' => '25' ),
						),
						array(
							'key'          => 'field_hanagariya_opening',
							'label'        => 'פתיח',
							'name'         => 'opening',
							'type'         => 'flexible_content',
							'button_label' => 'הוספה לפתיח',
							'layouts'      => $opening,
							'instructions' => 'טקסט, ציטוט או תמונה שמופיעים מעל הפריטים.',
						),
						array(
							'key'          => 'field_hanagariya_items',
							'label'        => 'פריטים',
							'name'         => 'items',
							'type'         => 'repeater',
							'layout'       => 'block',
							'button_label' => 'הוספת פריט',
							'collapsed'    => 'field_hanagariya_item_title',
							'sub_fields'   => hanagariya_item_fields(),
						),
					),
				),
			),
			'location'              => array(
				array(
					array(
						'param'    => 'page_template',
						'operator' => '==',
						'value'    => 'page-templates/update.php',
					),
				),
			),
			'position'              => 'acf_after_title',
			'style'                 => 'seamless',
			'label_placement'       => 'top',
			'instruction_placement' => 'label',
			'active'                => true,
			'hide_on_screen'        => array( 'the_content' ),
		)
	);

	acf_add_local_field_group(
		array(
			'key'                   => 'group_hanagariya_settings',
			'title'                 => 'הגדרות האתר',
			'fields'                => array(
				array(
					'key'           => 'field_hanagariya_logo',
					'label'         => 'לוגו',
					'name'          => 'logo',
					'type'          => 'image',
					'return_format' => 'id',
					'preview_size'  => 'medium',
					'library'       => 'all',
					'mime_types'    => 'svg,jpg,jpeg,png,webp',
					'wrapper'       => array( 'width' => '50' ),
				),
				array(
					'key'           => 'field_hanagariya_logo_url',
					'label'         => 'קישור הלוגו',
					'name'          => 'logo_url',
					'type'          => 'url',
					'default_value' => 'https://www.hangaria.com',
					'wrapper'       => array( 'width' => '50' ),
				),
				array(
					'key'       => 'field_hanagariya_footer_text',
					'label'     => 'טקסט פוטר',
					'name'      => 'footer_text',
					'type'      => 'textarea',
					'rows'      => 4,
					'new_lines' => '',
				),
				array(
					'key'           => 'field_hanagariya_footer_color',
					'label'         => 'צבע הפוטר',
					'name'          => 'footer_color',
					'type'          => 'select',
					'choices'       => $colors,
					'default_value' => 'pink',
					'return_format' => 'value',
					'ui'            => 1,
					'wrapper'       => array( 'width' => '25' ),
				),
				array(
					'key'          => 'field_hanagariya_social',
					'label'        => 'רשתות',
					'name'         => 'social',
					'type'         => 'repeater',
					'layout'       => 'table',
					'button_label' => 'הוספת רשת',
					'sub_fields'   => array(
						array(
							'key'           => 'field_hanagariya_social_network',
							'label'         => 'רשת',
							'name'          => 'network',
							'type'          => 'select',
							'choices'       => array(
								'instagram' => 'Instagram',
								'facebook'  => 'Facebook',
								'youtube'   => 'YouTube',
								'tiktok'    => 'TikTok',
							),
							'return_format' => 'value',
							'ui'            => 1,
							'wrapper'       => array( 'width' => '50' ),
						),
						array(
							'key'     => 'field_hanagariya_social_url',
							'label'   => 'קישור',
							'name'    => 'url',
							'type'    => 'url',
							'wrapper' => array( 'width' => '50' ),
						),
					),
				),
			),
			'location'              => array(
				array(
					array(
						'param'    => 'options_page',
						'operator' => '==',
						'value'    => 'acf-theme-settings',
					),
				),
			),
			'position'              => 'normal',
			'style'                 => 'default',
			'label_placement'       => 'top',
			'instruction_placement' => 'label',
			'active'                => true,
		)
	);
}
add_action( 'acf/init', 'hanagariya_register_fields' );

/**
 * Fields for one project inside a column.
 *
 * @return array<int, array<string, mixed>>
 */
function hanagariya_item_fields(): array {
	return array(
		array(
			'key'      => 'field_hanagariya_item_title',
			'label'    => 'כותרת',
			'name'     => 'title',
			'type'     => 'text',
			'required' => 1,
			'wrapper'  => array( 'width' => '50' ),
		),
		array(
			'key'       => 'field_hanagariya_item_subtitle',
			'label'     => 'כותרת משנה',
			'name'      => 'subtitle',
			'type'      => 'textarea',
			'rows'      => 2,
			'new_lines' => '',
			'wrapper'   => array( 'width' => '50' ),
		),
		array(
			'key'       => 'field_hanagariya_item_body',
			'label'     => 'טקסט',
			'name'      => 'body',
			'type'      => 'textarea',
			'rows'      => 6,
			'new_lines' => '',
		),
		array(
			'key'           => 'field_hanagariya_item_image',
			'label'         => 'תמונה',
			'name'          => 'image',
			'type'          => 'image',
			'return_format' => 'id',
			'preview_size'  => 'medium',
			'library'       => 'all',
			'wrapper'       => array( 'width' => '50' ),
		),
		array(
			'key'     => 'field_hanagariya_item_credit',
			'label'   => 'קרדיט על התמונה',
			'name'    => 'credit',
			'type'    => 'text',
			'wrapper' => array( 'width' => '50' ),
		),
		array(
			'key'           => 'field_hanagariya_item_position',
			'label'         => 'מיקום התמונה',
			'name'          => 'image_position',
			'type'          => 'select',
			'choices'       => array(
				'before' => 'לפני הכותרת',
				'after'  => 'אחרי הטקסט',
			),
			'default_value' => 'before',
			'return_format' => 'value',
			'ui'            => 1,
			'wrapper'       => array( 'width' => '33' ),
		),
		array(
			'key'           => 'field_hanagariya_item_play',
			'label'         => 'כפתור נגינה',
			'name'          => 'show_play',
			'type'          => 'true_false',
			'ui'            => 1,
			'default_value' => 0,
			'wrapper'       => array( 'width' => '33' ),
		),
		array(
			'key'               => 'field_hanagariya_item_video',
			'label'             => 'קישור לסרטון',
			'name'              => 'video_url',
			'type'              => 'url',
			'wrapper'           => array( 'width' => '33' ),
			'conditional_logic' => array(
				array(
					array(
						'field'    => 'field_hanagariya_item_play',
						'operator' => '==',
						'value'    => '1',
					),
				),
			),
		),
	);
}

/**
 * Flexible layouts for a column opening.
 *
 * @return array<string, array<string, mixed>>
 */
function hanagariya_opening_layouts(): array {
	return array(
		'layout_hanagariya_text'  => array(
			'key'        => 'layout_hanagariya_text',
			'name'       => 'text',
			'label'      => 'טקסט',
			'display'    => 'block',
			'sub_fields' => array(
				array(
					'key'          => 'field_hanagariya_text_body',
					'label'        => 'טקסט',
					'name'         => 'body',
					'type'         => 'textarea',
					'rows'         => 4,
					'new_lines'    => '',
					'instructions' => 'עטפו מילים בתג b והן יופיעו בצבע העמודה.',
				),
			),
		),
		'layout_hanagariya_quote' => array(
			'key'        => 'layout_hanagariya_quote',
			'name'       => 'quote',
			'label'      => 'ציטוט',
			'display'    => 'block',
			'sub_fields' => array(
				array(
					'key'       => 'field_hanagariya_quote_text',
					'label'     => 'ציטוט',
					'name'      => 'quote',
					'type'      => 'textarea',
					'rows'      => 3,
					'new_lines' => '',
				),
				array(
					'key'     => 'field_hanagariya_quote_by',
					'label'   => 'מקור',
					'name'    => 'attribution',
					'type'    => 'text',
					'wrapper' => array( 'width' => '50' ),
				),
			),
		),
		'layout_hanagariya_image' => array(
			'key'        => 'layout_hanagariya_image',
			'name'       => 'image',
			'label'      => 'תמונה',
			'display'    => 'block',
			'sub_fields' => array(
				array(
					'key'           => 'field_hanagariya_open_image',
					'label'         => 'תמונה',
					'name'          => 'image',
					'type'          => 'image',
					'return_format' => 'id',
					'preview_size'  => 'medium',
					'library'       => 'all',
					'wrapper'       => array( 'width' => '50' ),
				),
				array(
					'key'     => 'field_hanagariya_open_credit',
					'label'   => 'קרדיט',
					'name'    => 'credit',
					'type'    => 'text',
					'wrapper' => array( 'width' => '50' ),
				),
				array(
					'key'           => 'field_hanagariya_open_play',
					'label'         => 'כפתור נגינה',
					'name'          => 'show_play',
					'type'          => 'true_false',
					'ui'            => 1,
					'default_value' => 0,
					'wrapper'       => array( 'width' => '25' ),
				),
				array(
					'key'               => 'field_hanagariya_open_video',
					'label'             => 'קישור לסרטון',
					'name'              => 'video_url',
					'type'              => 'url',
					'wrapper'           => array( 'width' => '50' ),
					'conditional_logic' => array(
						array(
							array(
								'field'    => 'field_hanagariya_open_play',
								'operator' => '==',
								'value'    => '1',
							),
						),
					),
				),
			),
		),
	);
}
