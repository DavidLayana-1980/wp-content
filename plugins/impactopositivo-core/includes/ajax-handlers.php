<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Límite de tasa simple por IP (transients WP) para proteger formularios públicos contra spam.
 */
function ip_core_check_rate_limit( $bucket, $max_attempts = 8, $window_seconds = 600 ) {
	$ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'unknown';
	$key = 'ip_rl_' . sanitize_key( $bucket ) . '_' . md5( $ip );
	$cnt = (int) get_transient( $key );
	if ( $cnt >= $max_attempts ) {
		return false;
	}
	set_transient( $key, $cnt + 1, $window_seconds );
	return true;
}

/**
 * Verificación opcional de Cloudflare Turnstile (activa solo cuando el equipo configura las llaves).
 */
function ip_core_verify_turnstile_if_enabled() {
	$site_key   = trim( (string) ip_core_get_option( 'turnstile_site_key', '' ) );
	$secret_key = trim( (string) ip_core_get_option( 'turnstile_secret_key', '' ) );
	if ( '' === $site_key || '' === $secret_key ) {
		return true;
	}
	$token = sanitize_text_field( wp_unslash( $_POST['cf-turnstile-response'] ?? '' ) );
	if ( '' === $token ) {
		return false;
	}
	$resp = wp_remote_post( 'https://challenges.cloudflare.com/turnstile/v0/siteverify', [
		'timeout' => 8,
		'body'    => [
			'secret'   => $secret_key,
			'response' => $token,
		],
	] );
	if ( is_wp_error( $resp ) ) {
		return true; // No bloquear donantes si el servicio externo no responde.
	}
	$body = json_decode( wp_remote_retrieve_body( $resp ), true );
	return ! empty( $body['success'] );
}

/**
 * Handler AJAX seguro para registro de donación / compromiso de aporte.
 * Incluye validación CSRF, rate limiting, Turnstile opcional, consentimiento LOPDP,
 * código de referencia único, captura UTM y correos bilingües automáticos.
 */
function ip_core_handle_donation_ajax() {
	check_ajax_referer( 'ip_donation_nonce', 'nonce' );

	$lang = sanitize_key( wp_unslash( $_POST['lang'] ?? 'es' ) );
	$lang = ( 'en' === $lang ) ? 'en' : 'es';

	if ( ! empty( $_POST['website_hp'] ) ) {
		wp_send_json_error( ip_core_translate( 'Solicitud rechazada.', $lang ), 400 );
	}

	if ( ! ip_core_check_rate_limit( 'donation', 8, 600 ) ) {
		wp_send_json_error( ip_core_translate( 'Has realizado varias solicitudes en pocos minutos. Por favor intenta nuevamente más tarde.', $lang ), 429 );
	}

	if ( ! ip_core_verify_turnstile_if_enabled() ) {
		wp_send_json_error( ip_core_translate( 'No pudimos completar la verificación de seguridad. Intenta nuevamente.', $lang ), 400 );
	}

	$lopdp_consent = ! empty( $_POST['lopdp_consent'] ) ? 1 : 0;
	if ( ! $lopdp_consent ) {
		wp_send_json_error( ip_core_translate( 'Por favor confirma tu consentimiento de privacidad para registrar tu aporte.', $lang ), 400 );
	}

	$allowed_dest   = [ 'general', 'linea', 'proyecto', 'campana', 'apadrinamiento' ];
	$allowed_freq   = [ 'once', 'monthly' ];
	$allowed_method = [ 'transferencia', 'transferencia_swift', 'pasarela_local', 'pasarela_internacional' ];

	$dest_type   = sanitize_key( wp_unslash( $_POST['destination_type'] ?? 'general' ) );
	$dest_id     = absint( $_POST['destination_id'] ?? 0 );
	$dest_label  = sanitize_text_field( wp_unslash( $_POST['destination_label'] ?? '' ) );
	$frequency   = sanitize_key( wp_unslash( $_POST['frequency'] ?? 'once' ) );
	$donor_name  = sanitize_text_field( wp_unslash( $_POST['donor_name'] ?? '' ) );
	$donor_email = sanitize_email( wp_unslash( $_POST['donor_email'] ?? '' ) );
	$country     = sanitize_text_field( wp_unslash( $_POST['donor_country'] ?? '' ) );
	$amount      = floatval( wp_unslash( $_POST['amount_usd'] ?? 0 ) );
	$method      = sanitize_key( wp_unslash( $_POST['payment_method'] ?? 'transferencia' ) );
	$newsletter  = ! empty( $_POST['newsletter_optin'] ) ? 1 : 0;
	$utm_source  = sanitize_text_field( wp_unslash( $_POST['utm_source'] ?? '' ) );
	$utm_medium  = sanitize_text_field( wp_unslash( $_POST['utm_medium'] ?? '' ) );
	$utm_camp    = sanitize_text_field( wp_unslash( $_POST['utm_campaign'] ?? '' ) );
	$referrer    = esc_url_raw( wp_unslash( $_POST['referrer_url'] ?? '' ) );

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

	if ( '' === $dest_label ) {
		$dest_label = ip_core_translate( 'Donación general', $lang );
	}

	$currency = ip_core_get_option( 'donate_currency', 'USD' );

	global $wpdb;
	$table = $wpdb->prefix . 'ip_donations';

	$inserted = $wpdb->insert(
		$table,
		[
			'reference_code'    => '',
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
			'currency'          => $currency,
			'payment_method'    => $method,
			'status'            => 'registrada_pendiente',
			'lopdp_consent'     => $lopdp_consent,
			'newsletter_optin'  => $newsletter,
			'utm_source'        => $utm_source,
			'utm_medium'        => $utm_medium,
			'utm_campaign'      => $utm_camp,
			'referrer_url'      => $referrer,
		],
		[ '%s', '%s', '%s', '%s', '%d', '%s', '%s', '%s', '%s', '%s', '%f', '%s', '%s', '%s', '%d', '%d', '%s', '%s', '%s', '%s' ]
	);

	if ( false === $inserted ) {
		wp_send_json_error( ip_core_translate( 'No pudimos registrar tu solicitud en este momento. Intenta nuevamente más tarde.', $lang ), 500 );
	}

	$insert_id = (int) $wpdb->insert_id;
	$ref_code  = sprintf( 'IP-%s-%05d', gmdate( 'Y' ), $insert_id );
	$wpdb->update( $table, [ 'reference_code' => $ref_code ], [ 'id' => $insert_id ], [ '%s' ], [ '%d' ] );

	// URL de pasarela configurada (enriquecida con monto, frecuencia y referencia).
	$redirect_url = '';
	if ( 'pasarela_local' === $method ) {
		$redirect_url = trim( (string) ip_core_get_option( 'gateway_local_url', '' ) );
	} elseif ( 'pasarela_internacional' === $method ) {
		$redirect_url = trim( (string) ip_core_get_option( 'gateway_intl_url', '' ) );
	}
	if ( '' !== $redirect_url ) {
		$redirect_url = add_query_arg( [
			'amount'    => number_format( $amount, 2, '.', '' ),
			'currency'  => $currency,
			'frequency' => $frequency,
			'reference' => $ref_code,
		], $redirect_url );
	}

	$org_name     = ip_core_get_option( 'org_name', 'Asociación Impacto Positivo' );
	$bank_info    = trim( (string) ip_core_get_option( 'donate_bank_info', '' ) );
	$swift_info   = trim( (string) ip_core_get_option( 'swift_bank_info', '' ) );
	$whatsapp_raw = trim( (string) ip_core_get_option( 'donate_whatsapp_receipt', '' ) );
	$notify_email = trim( (string) ip_core_get_option( 'donate_notify_email', '' ) ) ?: trim( (string) ip_core_get_option( 'contact_email', '' ) );

	$freq_label = ( 'monthly' === $frequency )
		? ip_core_translate( 'Aporte mensual', $lang )
		: ip_core_translate( 'Aporte único', $lang );

	// 1. Correo automático bilingüe de confirmación al donante.
	$donor_subject = ( 'en' === $lang )
		? sprintf( '[%s] Contribution reference %s', $org_name, $ref_code )
		: sprintf( '[%s] Referencia de aporte %s', $org_name, $ref_code );

	$payment_instructions = '';
	if ( 'transferencia_swift' === $method && '' !== $swift_info ) {
		$payment_instructions = "\n" . ( 'en' === $lang ? "International wire (SWIFT) details:\n" : "Datos para transferencia internacional (SWIFT):\n" ) . $swift_info . "\n";
	} elseif ( 'transferencia' === $method && '' !== $bank_info ) {
		$payment_instructions = "\n" . ( 'en' === $lang ? "Bank transfer details:\n" : "Datos para transferencia bancaria:\n" ) . $bank_info . "\n";
	} elseif ( '' !== $redirect_url ) {
		$payment_instructions = "\n" . ( 'en' === $lang ? 'Payment link: ' : 'Enlace de pago: ' ) . $redirect_url . "\n";
	}

	if ( 'en' === $lang ) {
		$donor_body = "Hello {$donor_name},\n\n"
			. "Thank you for supporting {$org_name}.\n\n"
			. "Reference code: {$ref_code}\n"
			. "Designation: {$dest_label}\n"
			. "Amount: \${$amount} {$currency} ({$freq_label})\n"
			. $payment_instructions
			. "\nPlease include your reference code ({$ref_code}) when sharing your transfer receipt so our team can confirm and acknowledge your contribution.\n\n"
			. "With gratitude,\n{$org_name}";
	} else {
		$donor_body = "Hola {$donor_name},\n\n"
			. "Muchas gracias por respaldar a {$org_name}.\n\n"
			. "Código de referencia: {$ref_code}\n"
			. "Destino: {$dest_label}\n"
			. "Monto: \${$amount} {$currency} ({$freq_label})\n"
			. $payment_instructions
			. "\nPor favor indica tu código de referencia ({$ref_code}) al enviar tu comprobante para que nuestro equipo pueda confirmar tu aporte.\n\n"
			. "Con gratitud,\n{$org_name}";
	}

	$donor_headers = [];
	if ( is_email( $notify_email ) ) {
		$donor_headers[] = 'Reply-To: ' . $org_name . ' <' . $notify_email . '>';
	}
	wp_mail( $donor_email, $donor_subject, $donor_body, $donor_headers );

	// 2. Alerta interna al equipo de la ONG.
	if ( is_email( $notify_email ) ) {
		$admin_subject = sprintf( '[Impacto Positivo] Nuevo aporte %s — $%s %s (%s)', $ref_code, number_format( $amount, 2 ), $currency, $freq_label );
		$admin_body    = "Referencia: {$ref_code}\n"
			. "Nombre: {$donor_name}\n"
			. "Correo: {$donor_email}\n"
			. "País: {$country}\n"
			. "Destino: {$dest_label} ({$dest_type} #{$dest_id})\n"
			. "Monto: \${$amount} {$currency} — {$freq_label}\n"
			. "Medio: {$method}\n"
			. "Idioma: {$lang}\n"
			. "Acepta boletín: " . ( $newsletter ? 'Sí' : 'No' ) . "\n"
			. ( $utm_source ? "UTM: {$utm_source} / {$utm_medium} / {$utm_camp}\n" : '' )
			. "\nGestionar en el panel: " . admin_url( 'admin.php?page=ip-donations' );
		wp_mail( $notify_email, $admin_subject, $admin_body, [ 'Reply-To: ' . $donor_name . ' <' . $donor_email . '>' ] );
	}

	$whatsapp_url = '';
	if ( '' !== $whatsapp_raw ) {
		$wa_text = ( 'en' === $lang )
			? sprintf( 'Hello, I am sharing my contribution receipt for reference %s ($%s %s).', $ref_code, number_format( $amount, 2 ), $currency )
			: sprintf( 'Hola, comparto el comprobante de mi aporte con referencia %s ($%s %s).', $ref_code, number_format( $amount, 2 ), $currency );
		if ( 0 === strpos( $whatsapp_raw, 'http' ) ) {
			$whatsapp_url = add_query_arg( 'text', rawurlencode( $wa_text ), $whatsapp_raw );
		} else {
			$digits = preg_replace( '/\D+/', '', $whatsapp_raw );
			if ( $digits ) {
				$whatsapp_url = 'https://wa.me/' . $digits . '?text=' . rawurlencode( $wa_text );
			}
		}
	}

	$message = '' !== $redirect_url
		? ip_core_translate( 'Tu aporte quedó registrado con código de referencia. Ahora puedes continuar en el enlace seguro de pago.', $lang )
		: ip_core_translate( 'Tu aporte quedó registrado correctamente. Enviamos el resumen y tu código de referencia a tu correo electrónico.', $lang );

	wp_send_json_success( [
		'reference_id'   => $insert_id,
		'reference_code' => $ref_code,
		'message'        => $message,
		'bank_info'      => ( 'transferencia_swift' === $method && '' !== $swift_info ) ? $swift_info : $bank_info,
		'whatsapp_url'   => esc_url_raw( $whatsapp_url ),
		'redirect_url'   => esc_url_raw( $redirect_url ),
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

	if ( ! ip_core_check_rate_limit( 'contact', 8, 600 ) ) {
		wp_send_json_error( ip_core_translate( 'Has realizado varias solicitudes en pocos minutos. Por favor intenta nuevamente más tarde.', $lang ), 429 );
	}

	if ( ! ip_core_verify_turnstile_if_enabled() ) {
		wp_send_json_error( ip_core_translate( 'No pudimos completar la verificación de seguridad. Intenta nuevamente.', $lang ), 400 );
	}

	$lopdp_consent = ! empty( $_POST['lopdp_consent'] ) ? 1 : 0;
	if ( ! $lopdp_consent ) {
		wp_send_json_error( ip_core_translate( 'Por favor confirma tu consentimiento de privacidad para enviar tu mensaje.', $lang ), 400 );
	}

	$inquiry    = sanitize_key( wp_unslash( $_POST['inquiry_type'] ?? 'general' ) );
	$name       = sanitize_text_field( wp_unslash( $_POST['sender_name'] ?? '' ) );
	$email      = sanitize_email( wp_unslash( $_POST['sender_email'] ?? '' ) );
	$org        = sanitize_text_field( wp_unslash( $_POST['organization'] ?? '' ) );
	$msg        = sanitize_textarea_field( wp_unslash( $_POST['message'] ?? '' ) );
	$utm_source = sanitize_text_field( wp_unslash( $_POST['utm_source'] ?? '' ) );

	if ( strlen( $name ) < 2 || ! is_email( $email ) || strlen( $msg ) < 10 ) {
		wp_send_json_error( ip_core_translate( 'Completa tu nombre, un correo válido y un mensaje de al menos 10 caracteres.', $lang ), 400 );
	}

	global $wpdb;
	$table = $wpdb->prefix . 'ip_contact_messages';
	$wpdb->insert(
		$table,
		[
			'created_at'    => current_time( 'mysql' ),
			'lang'          => $lang,
			'inquiry_type'  => $inquiry,
			'sender_name'   => $name,
			'sender_email'  => $email,
			'organization'  => $org,
			'message'       => $msg,
			'lopdp_consent' => $lopdp_consent,
			'status'        => 'nuevo',
			'utm_source'    => $utm_source,
		],
		[ '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%d', '%s', '%s' ]
	);

	// Enrutar cooperación/alianzas al correo de cooperación si fue configurado.
	$dest_email = '';
	if ( 'alianza' === $inquiry ) {
		$dest_email = trim( (string) ip_core_get_option( 'coop_email', '' ) );
	}
	if ( ! is_email( $dest_email ) ) {
		$dest_email = trim( (string) ip_core_get_option( 'contact_email', '' ) );
	}

	if ( is_email( $dest_email ) ) {
		wp_mail(
			$dest_email,
			sprintf( '[Impacto Positivo] Nuevo contacto (%s) de %s', $inquiry, $name ),
			"Nombre: {$name}\nCorreo: {$email}\nOrganización: {$org}\nTipo: {$inquiry}\nIdioma: {$lang}\n\nMensaje:\n{$msg}\n\nPanel: " . admin_url( 'admin.php?page=ip-messages' ),
			[ 'Reply-To: ' . $name . ' <' . $email . '>' ]
		);
	}

	wp_send_json_success( [
		'message' => ip_core_translate( 'Gracias por escribirnos. Tu mensaje ha sido recibido por el equipo de Asociación Impacto Positivo.', $lang ),
	] );
}
add_action( 'wp_ajax_ip_submit_contact', 'ip_core_handle_contact_ajax' );
add_action( 'wp_ajax_nopriv_ip_submit_contact', 'ip_core_handle_contact_ajax' );
