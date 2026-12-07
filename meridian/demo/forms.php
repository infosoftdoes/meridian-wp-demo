<?php
/**
 * Demo Fluent Forms: "Contact (EN)" and "Contacto (ES)". Idempotent: looked up by title.
 *
 * Fluent Forms has no public create-form function. Its own activation handler and form
 * importer both insert straight into fluentform_forms and fluentform_form_meta, so this
 * does the same rather than pushing a request through its REST layer.
 *
 * @package meridian
 */

defined( 'ABSPATH' ) || exit;

/** Copy for each language. Spanish is formal ("usted"); no English text may remain on that form. */
function meridian_form_copy( string $lang ): array {
	if ( 'es' === $lang ) {
		return array(
			'name'          => 'Nombre',
			'name_ph'       => 'Su nombre completo',
			'email'         => 'Correo electrónico',
			'email_ph'      => 'nombre@empresa.com',
			'company'       => 'Empresa (opcional)',
			'company_ph'    => 'Nombre de su empresa',
			'message'       => 'Mensaje',
			'message_ph'    => 'Cuéntenos en qué podemos ayudarle',
			'consent'       => 'Acepto que Meridian Advisory use estos datos para responder a mi consulta.',
			'submit'        => 'Enviar mensaje',
			'required'      => 'Este campo es obligatorio.',
			'invalid_email' => 'Introduzca un correo electrónico válido.',
			'consent_req'   => 'Debe aceptar para poder enviar el formulario.',
			'confirmation'  => 'Gracias. Un miembro de nuestro equipo le responderá en un día hábil.',
		);
	}
	return array(
		'name'          => 'Name',
		'name_ph'       => 'Your full name',
		'email'         => 'Email',
		'email_ph'      => 'name@company.com',
		'company'       => 'Company (optional)',
		'company_ph'    => 'Your company name',
		'message'       => 'Message',
		'message_ph'    => 'Tell us how we can help',
		'consent'       => 'I agree that Meridian Advisory may use these details to reply to my inquiry.',
		'submit'        => 'Send message',
		'required'      => 'This field is required.',
		'invalid_email' => 'Enter a valid email address.',
		'consent_req'   => 'You must agree before sending the form.',
		'confirmation'  => 'Thank you. A member of our team will reply within one business day.',
	);
}

/** One validation rule set. Per-field messages, so the form never falls back to Fluent's English globals. */
function meridian_form_rules( string $required_message, bool $required ): array {
	return array(
		'required' => array(
			'value'          => $required,
			'message'        => $required_message,
			'global'         => false,
			'global_message' => $required_message,
		),
	);
}

/** The five fields in Fluent Forms' builder format. */
function meridian_form_fields( string $lang ): array {
	$c   = meridian_form_copy( $lang );
	$now = (string) time();

	$text = function ( string $name, string $label, string $placeholder, bool $required, string $type = 'text' ) use ( $c ) {
		$is_email = 'email' === $type;
		$rules    = meridian_form_rules( $c['required'], $required );
		if ( $is_email ) {
			$rules['email'] = array(
				'value'          => true,
				'message'        => $c['invalid_email'],
				'global'         => false,
				'global_message' => $c['invalid_email'],
			);
		}
		return array(
			'element'        => $is_email ? 'input_email' : 'input_text',
			'attributes'     => array(
				'type'        => $type,
				'name'        => $name,
				'value'       => '',
				'class'       => '',
				'placeholder' => $placeholder,
			),
			'settings'       => array(
				'container_class'   => '',
				'label'             => $label,
				'label_placement'   => '',
				'admin_field_label' => $label,
				'help_message'      => '',
				'validation_rules'  => $rules,
				'conditional_logics' => array(),
			),
			'editor_options' => array(
				'title'      => $is_email ? 'Email Address' : 'Simple Text',
				'icon_class' => $is_email ? 'ff-edit-email' : 'ff-edit-text',
				'template'   => 'inputText',
			),
		);
	};

	$fields   = array();
	$fields[] = $text( 'name', $c['name'], $c['name_ph'], true );
	$fields[] = $text( 'email', $c['email'], $c['email_ph'], true, 'email' );
	$fields[] = $text( 'company', $c['company'], $c['company_ph'], false );
	$fields[] = array(
		'element'        => 'textarea',
		'attributes'     => array(
			'name'        => 'message',
			'value'       => '',
			'id'          => '',
			'class'       => '',
			'placeholder' => $c['message_ph'],
			'rows'        => 5,
			'cols'        => 2,
		),
		'settings'       => array(
			'container_class'    => '',
			'label'              => $c['message'],
			'admin_field_label'  => $c['message'],
			'label_placement'    => '',
			'help_message'       => '',
			'validation_rules'   => meridian_form_rules( $c['required'], true ),
			'conditional_logics' => array(),
		),
		'editor_options' => array(
			'title'      => 'Text Area',
			'icon_class' => 'ff-edit-textarea',
			'template'   => 'inputTextarea',
		),
	);
	$fields[] = array(
		'element'        => 'terms_and_condition',
		'attributes'     => array(
			'type'  => 'checkbox',
			'name'  => 'consent',
			'value' => false,
			'class' => '',
		),
		'settings'       => array(
			'tnc_html'           => $c['consent'],
			'has_checkbox'       => true,
			'admin_field_label'  => $c['consent'],
			'container_class'    => '',
			'validation_rules'   => meridian_form_rules( $c['consent_req'], true ),
			'conditional_logics' => array(),
		),
		'editor_options' => array(
			'title'      => 'Terms & Conditions',
			'icon_class' => 'ff-edit-terms-condition',
			'template'   => 'termsCheckbox',
		),
	);
	foreach ( $fields as $i => &$field ) {
		$field['index']      = $i;
		$field['uniqElKey']  = 'el_' . $now . $i;
	}
	unset( $field );

	return array(
		'fields'       => $fields,
		'submitButton' => array(
			'uniqElKey'      => 'el_' . $now . 'btn',
			'element'        => 'button',
			'attributes'     => array(
				'type'  => 'submit',
				'class' => '',
			),
			'settings'       => array(
				'align'            => 'left',
				'button_style'     => 'default',
				'container_class'  => '',
				'help_message'     => '',
				'background_color' => '',
				'button_size'      => 'md',
				'color'            => '',
				'button_ui'        => array(
					'type'    => 'default',
					'text'    => $c['submit'],
					'img_url' => '',
				),
			),
			'editor_options' => array( 'title' => 'Submit Button' ),
		),
	);
}

/**
 * Create the form when no form has this title; return its ID either way. 0 when Fluent Forms is absent.
 *
 * @param string $title Form title, the lookup key.
 * @param string $lang  'en' or 'es': picks the copy.
 */
function meridian_seed_form( string $title, string $lang ): int {
	global $wpdb;
	$forms = $wpdb->prefix . 'fluentform_forms';
	$metas = $wpdb->prefix . 'fluentform_form_meta';
	if ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $forms ) ) !== $forms ) { // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		return 0;
	}
	$existing = (int) $wpdb->get_var( $wpdb->prepare( "SELECT id FROM {$forms} WHERE title = %s ORDER BY id ASC LIMIT 1", $title ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL
	if ( $existing ) {
		return $existing;
	}

	$c   = meridian_form_copy( $lang );
	$now = current_time( 'mysql' );
	$wpdb->insert( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$forms,
		array(
			'title'       => $title,
			'type'        => 'form',
			'status'      => 'published',
			'created_by'  => get_current_user_id(),
			'created_at'  => $now,
			'updated_at'  => $now,
			'form_fields' => wp_json_encode( meridian_form_fields( $lang ) ),
		)
	);
	$id = (int) $wpdb->insert_id;

	// Same-page confirmation. Admin email notifications are simply not created (Fluent Forms sends none without a "notifications" meta).
	$settings = array(
		'confirmation'                 => array(
			'redirectTo'           => 'samePage',
			'messageToShow'        => $c['confirmation'],
			'customPage'           => null,
			'samePageFormBehavior' => 'hide_form',
			'customUrl'            => null,
		),
		'restrictions'                 => array(
			'limitNumberOfEntries' => array( 'enabled' => false ),
			'scheduleForm'         => array( 'enabled' => false ),
			'requireLogin'         => array( 'enabled' => false ),
			'denyEmptySubmission'  => array( 'enabled' => false ),
		),
		'layout'                       => array(
			'labelPlacement'        => 'top',
			'helpMessagePlacement'  => 'with_label',
			'errorMessagePlacement' => 'inline',
			'cssClassName'          => '',
			'asteriskPlacement'     => 'asterisk-right',
		),
		'delete_entry_on_submission'   => 'no',
	);
	foreach ( array(
		'formSettings'        => $settings,
		'_primary_email_field' => 'email',
	) as $key => $value ) {
		$wpdb->insert( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			$metas,
			array(
				'form_id'  => $id,
				'meta_key' => $key,
				'value'    => is_array( $value ) ? wp_json_encode( $value ) : $value,
			)
		);
	}
	return $id;
}

/**
 * Seed both contact forms.
 *
 * @return array{en:int, es:int}
 */
function meridian_seed_forms(): array {
	return array(
		'en' => meridian_seed_form( 'Contact (EN)', 'en' ),
		'es' => meridian_seed_form( 'Contacto (ES)', 'es' ),
	);
}

/**
 * Delete the two sample forms Fluent Forms creates on activation ("Contact Form Demo" and
 * "Subscription Form"), so the Forms screen and the Contact block's dropdown list only Meridian's.
 */
function meridian_seed_remove_default_forms(): void {
	global $wpdb;
	$forms = $wpdb->prefix . 'fluentform_forms';
	if ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $forms ) ) !== $forms ) { // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		return;
	}
	$ids = $wpdb->get_col( "SELECT id FROM {$forms} WHERE title IN ('Contact Form Demo', 'Subscription Form')" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL
	foreach ( $ids as $id ) {
		foreach ( array( 'fluentform_forms' => 'id', 'fluentform_form_meta' => 'form_id', 'fluentform_submissions' => 'form_id' ) as $table => $column ) {
			$wpdb->delete( $wpdb->prefix . $table, array( $column => (int) $id ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		}
	}
}
