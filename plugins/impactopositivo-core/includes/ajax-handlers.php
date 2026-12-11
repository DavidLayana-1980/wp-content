<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Handler AJAX seguro para registro de intención de donación.
 * Valida nonce CSRF, honeypot anti-spam, tipos de destino y sanitiza cada campo.
 */
function ip_core_handle_donation_ajax() {
	check_ajax_referer( 'ip_donation_nonce', 'nonce' );

	$lang = sanitize_key( wp_unslash( $_POST['lang'] ?? 'es' ) );
	$lang = ( 'en' === $lang ) ? 'en' : 'es';

	// Honeypot anti-bots.
	if ( ! empty( $_POST['website_hp'] ) ) {
		wp_send_json_error( ip_core_translate( 'Solicitud rechazada.', $lang ), 400 );
	}

	$allowed_dest   = [ 'general', 'linea', 'proyecto', 'campana', 'apadrinamiento' ];
	$allowed_freq   = [ 'once', 'monthly' ];
	$allowed_method = [ 'transferencia', 'pasarela_local', 'pasarela_internacional' ];

	$dest_type   = sanitize_key( wp_unslash( $_POST['destination_type'] ?? 'general' ) );
	$dest_id     = absint( $_POST['destination_id'] ?? 0 );
	$dest_label  = sanitize_text_field( wp_unslash( $_POST['destination_label'] ?? '' ) );
	$frequency   = sanitize_key( wp_unslash( $_POST['frequency'] ?? 'once' ) );
	$donor_name  = sanitize_text_field( wp_unslash( $_POST['donor_name'] ?? '' ) );
	$donor_email = sanitize_email( wp_unslash( $_POST['donor_email'] ?? '' ) );
	$country     = sanitize_text_field( wp_unslash( $_POST['donor_country'] ?? '' ) );
	$amount      = floatval( wp_unslash( $_POST['amount_usd'] ?? 0 ) );
	$method      = sanitize_key( wp_unslash( $_POST['payment_method'] ?? 'transferencia' ) );

	if ( ! in_array( $dest_type, $allowed_dest, true ) ) {
		$dest_type = 'general';
	}
	if ( ! in_array( $frequency, $allowed_freq, true ) ) {
		$frequency = 'once';
	}
	if ( ! in_array( $method, $allowed_method, true ) ) {
		$method = 'transferencia';
	}

	if ( strlen( $donor_name ) < 2 || ! is_email( $donor_email ) ) {
		wp_send_json_error( ip_core_translate( 'Por favor ingresa tu nombre completo y un correo electrónico válido.', $lang ), 400 );
	}

	if ( $amount < 1 || $amount > 100000 ) {
		wp_send_json_error( ip_core_translate( 'Ingresa un monto válido entre $1 y $100,000 USD.', $lang ), 400 );
	}

	global $wpdb;
	$table = $wpdb->prefix . 'ip_donations';

	$inserted = $wpdb->insert(
		$table,
		[
			'created_at'        => current_time( 'mysql' ),
			'lang'              => $lang,
			'destination_type'  => $dest_type,
			'destination_id'    => $dest_id,
			'destination_label' => $dest_label,
			'frequency'         => $frequency,
			'donor_name'        => $donor_name,
			'donor_email'       => $donor_email,
			'donor_country'     => $country,
			'amount_usd'        => $amount,
			'currency'          => ip_core_get_option( 'donate_currency', 'USD' ),
			'payment_method'    => $method,
			'status'            => 'registrada_pendiente',
		],
		[ '%s', '%s', '%s', '%d', '%s', '%s', '%s', '%s', '%s', '%f', '%s', '%s', '%s' ]
	);

	if ( false === $inserted ) {
		wp_send_json_error( ip_core_translate( 'No pudimos registrar tu solicitud en este momento. Intenta nuevamente más tarde.', $lang ), 500 );
	}

	$redirect_url = '';
	if ( 'pasarela_local' === $method ) {
		$redirect_url = ip_core_get_option( 'gateway_local_url', '' );
	} elseif ( 'pasarela_internacional' === $method ) {
		$redirect_url = ip_core_get_option( 'gateway_intl_url', '' );
	}

	$message = '' !== $redirect_url
		? ip_core_translate( 'Tu intención de aporte quedó registrada. Ahora puedes continuar en la pasarela segura configurada.', $lang )
		: ip_core_translate( 'Tu intención de aporte quedó registrada correctamente. Sigue las instrucciones de transferencia bancaria o aguarda la confirmación de nuestro equipo cuando la pasarela en línea sea activada.', $lang );

	wp_send_json_success( [
		'reference_id' => (int) $wpdb->insert_id,
		'message'      => $message,
		'redirect_url' => esc_url_raw( $redirect_url ),
	] );
}
add_action( 'wp_ajax_ip_submit_donation', 'ip_core_handle_donation_ajax' );
add_action( 'wp_ajax_nopriv_ip_submit_donation', 'ip_core_handle_donation_ajax' );

/**
 * Handler AJAX seguro para el formulario de Contacto y Alianzas.
 */
function ip_core_handle_contact_ajax() {
	check_ajax_referer( 'ip_contact_nonce', 'nonce' );

	$lang = sanitize_key( wp_unslash( $_POST['lang'] ?? 'es' ) );
	$lang = ( 'en' === $lang ) ? 'en' : 'es';

	if ( ! empty( $_POST['website_hp'] ) ) {
		wp_send_json_error( ip_core_translate( 'Solicitud rechazada.', $lang ), 400 );
	}

	$inquiry = sanitize_key( wp_unslash( $_POST['inquiry_type'] ?? 'general' ) );
	$name    = sanitize_text_field( wp_unslash( $_POST['sender_name'] ?? '' ) );
	$email   = sanitize_email( wp_unslash( $_POST['sender_email'] ?? '' ) );
	$org     = sanitize_text_field( wp_unslash( $_POST['organization'] ?? '' ) );
	$msg     = sanitize_textarea_field( wp_unslash( $_POST['message'] ?? '' ) );

	if ( strlen( $name ) < 2 || ! is_email( $email ) || strlen( $msg ) < 10 ) {
		wp_send_json_error( ip_core_translate( 'Completa tu nombre, un correo válido y un mensaje de al menos 10 caracteres.', $lang ), 400 );
	}

	global $wpdb;
	$table = $wpdb->prefix . 'ip_contact_messages';
	$wpdb->insert(
		$table,
		[
			'created_at'   => current_time( 'mysql' ),
			'lang'         => $lang,
			'inquiry_type' => $inquiry,
			'sender_name'  => $name,
			'sender_email' => $email,
			'organization' => $org,
			'message'      => $msg,
		],
		[ '%s', '%s', '%s', '%s', '%s', '%s', '%s' ]
	);

	$dest_email = ip_core_get_option( 'contact_email', '' );
	if ( is_email( $dest_email ) ) {
		wp_mail(
			$dest_email,
			sprintf( '[Impacto Positivo] Nuevo contacto (%s) de %s', $inquiry, $name ),
			"Nombre: {$name}\nCorreo: {$email}\nOrganización: {$org}\nTipo: {$inquiry}\nIdioma: {$lang}\n\nMensaje:\n{$msg}",
			[ 'Reply-To: ' . $name . ' <' . $email . '>' ]
		);
	}

	wp_send_json_success( [
		'message' => ip_core_translate( 'Gracias por escribirnos. Tu mensaje ha sido recibido por el equipo de Asociación Impacto Positivo.', $lang ),
	] );
}
add_action( 'wp_ajax_ip_submit_contact', 'ip_core_handle_contact_ajax' );
add_action( 'wp_ajax_nopriv_ip_submit_contact', 'ip_core_handle_contact_ajax' );
