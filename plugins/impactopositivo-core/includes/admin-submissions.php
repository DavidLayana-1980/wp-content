<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Submenús operativos en WordPress Admin para Donaciones y Mensajes de Contacto:
 * filtros, cambio de estado con un clic y exportación segura a CSV (Excel UTF-8).
 */
function ip_core_register_submissions_menus() {
	add_submenu_page(
		'ip-settings',
		__( 'Donaciones registradas', 'impactopositivo' ),
		__( 'Donaciones', 'impactopositivo' ),
		'manage_options',
		'ip-donations',
		'ip_core_render_donations_admin_page'
	);

	add_submenu_page(
		'ip-settings',
		__( 'Mensajes y Alianzas', 'impactopositivo' ),
		__( 'Mensajes y Alianzas', 'impactopositivo' ),
		'manage_options',
		'ip-messages',
		'ip_core_render_messages_admin_page'
	);
}
add_action( 'admin_menu', 'ip_core_register_submissions_menus', 20 );

/**
 * Neutraliza posible inyección de fórmulas en hojas de cálculo al exportar CSV.
 */
function ip_core_csv_safe_cell( $value ) {
	$str = (string) $value;
	if ( '' !== $str && in_array( $str[0], [ '=', '+', '-', '@', "\t", "\r" ], true ) ) {
		return "'" . $str;
	}
	return $str;
}

/**
 * Procesa acciones administrativas (cambio de estado y exportación CSV).
 */
function ip_core_handle_admin_submission_actions() {
	if ( ! is_admin() || ! current_user_can( 'manage_options' ) ) {
		return;
	}

	global $wpdb;

	// Cambio de estado de donación.
	if ( isset( $_POST['ip_update_donation_status'], $_POST['donation_id'], $_POST['new_status'] ) ) {
		check_admin_referer( 'ip_donation_admin_action' );
		$id      = absint( $_POST['donation_id'] );
		$status  = sanitize_key( wp_unslash( $_POST['new_status'] ) );
		$allowed = [ 'registrada_pendiente', 'confirmada', 'completada', 'archivada' ];
		if ( $id > 0 && in_array( $status, $allowed, true ) ) {
			$wpdb->update(
				$wpdb->prefix . 'ip_donations',
				[ 'status' => $status ],
				[ 'id' => $id ],
				[ '%s' ],
				[ '%d' ]
			);
		}
		wp_safe_redirect( add_query_arg( [ 'page' => 'ip-donations', 'updated' => '1' ], admin_url( 'admin.php' ) ) );
		exit;
	}

	// Cambio de estado de mensaje.
	if ( isset( $_POST['ip_update_message_status'], $_POST['message_id'], $_POST['new_status'] ) ) {
		check_admin_referer( 'ip_message_admin_action' );
		$id      = absint( $_POST['message_id'] );
		$status  = sanitize_key( wp_unslash( $_POST['new_status'] ) );
		$allowed = [ 'nuevo', 'leido', 'respondido', 'archivado' ];
		if ( $id > 0 && in_array( $status, $allowed, true ) ) {
			$wpdb->update(
				$wpdb->prefix . 'ip_contact_messages',
				[ 'status' => $status ],
				[ 'id' => $id ],
				[ '%s' ],
				[ '%d' ]
			);
		}
		wp_safe_redirect( add_query_arg( [ 'page' => 'ip-messages', 'updated' => '1' ], admin_url( 'admin.php' ) ) );
		exit;
	}

	// Exportación CSV de Donaciones.
	if ( isset( $_GET['page'], $_GET['ip_export'] ) && 'ip-donations' === $_GET['page'] && 'csv' === $_GET['ip_export'] ) {
		check_admin_referer( 'ip_export_donations_csv' );
		$table = $wpdb->prefix . 'ip_donations';
		$rows  = $wpdb->get_results( "SELECT * FROM {$table} ORDER BY id DESC LIMIT 5000", ARRAY_A );

		nocache_headers();
		header( 'Content-Type: text/csv; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename=donaciones-impacto-positivo-' . gmdate( 'Y-m-d' ) . '.csv' );
		echo "\xEF\xBB\xBF";
		$out = fopen( 'php://output', 'w' );
		fputcsv( $out, [ 'ID', 'Referencia', 'Fecha', 'Idioma', 'Estado', 'Tipo Destino', 'Destino', 'Frecuencia', 'Monto', 'Moneda', 'Medio', 'Nombre', 'Correo', 'País', 'Consentimiento LOPDP', 'Boletín', 'UTM Source', 'UTM Medium', 'UTM Campaign' ] );
		foreach ( $rows as $r ) {
			fputcsv( $out, array_map( 'ip_core_csv_safe_cell', [
				$r['id'], $r['reference_code'] ?? '', $r['created_at'], $r['lang'], $r['status'],
				$r['destination_type'], $r['destination_label'], $r['frequency'], $r['amount_usd'], $r['currency'],
				$r['payment_method'], $r['donor_name'], $r['donor_email'], $r['donor_country'],
				! empty( $r['lopdp_consent'] ) ? 'SI' : 'NO',
				! empty( $r['newsletter_optin'] ) ? 'SI' : 'NO',
				$r['utm_source'] ?? '', $r['utm_medium'] ?? '', $r['utm_campaign'] ?? '',
			] ) );
		}
		fclose( $out );
		exit;
	}

	// Exportación CSV de Mensajes.
	if ( isset( $_GET['page'], $_GET['ip_export'] ) && 'ip-messages' === $_GET['page'] && 'csv' === $_GET['ip_export'] ) {
		check_admin_referer( 'ip_export_messages_csv' );
		$table = $wpdb->prefix . 'ip_contact_messages';
		$rows  = $wpdb->get_results( "SELECT * FROM {$table} ORDER BY id DESC LIMIT 5000", ARRAY_A );

		nocache_headers();
		header( 'Content-Type: text/csv; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename=mensajes-impacto-positivo-' . gmdate( 'Y-m-d' ) . '.csv' );
		echo "\xEF\xBB\xBF";
		$out = fopen( 'php://output', 'w' );
		fputcsv( $out, [ 'ID', 'Fecha', 'Idioma', 'Estado', 'Motivo', 'Nombre', 'Correo', 'Organización', 'Mensaje', 'Consentimiento LOPDP', 'UTM Source' ] );
		foreach ( $rows as $r ) {
			fputcsv( $out, array_map( 'ip_core_csv_safe_cell', [
				$r['id'], $r['created_at'], $r['lang'], $r['status'] ?? 'nuevo', $r['inquiry_type'],
				$r['sender_name'], $r['sender_email'], $r['organization'], $r['message'],
				! empty( $r['lopdp_consent'] ) ? 'SI' : 'NO', $r['utm_source'] ?? '',
			] ) );
		}
		fclose( $out );
		exit;
	}
}
add_action( 'admin_init', 'ip_core_handle_admin_submission_actions' );

/**
 * Pantalla administrativa: Donaciones.
 */
function ip_core_render_donations_admin_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	global $wpdb;
	$table = $wpdb->prefix . 'ip_donations';

	$filter_status = isset( $_GET['status'] ) ? sanitize_key( wp_unslash( $_GET['status'] ) ) : '';
	$filter_freq   = isset( $_GET['freq'] ) ? sanitize_key( wp_unslash( $_GET['freq'] ) ) : '';

	$where  = 'WHERE 1=1';
	$params = [];
	if ( $filter_status ) {
		$where   .= ' AND status = %s';
		$params[] = $filter_status;
	}
	if ( $filter_freq ) {
		$where   .= ' AND frequency = %s';
		$params[] = $filter_freq;
	}

	$sql  = "SELECT * FROM {$table} {$where} ORDER BY id DESC LIMIT 200";
	$rows = ! empty( $params ) ? $wpdb->get_results( $wpdb->prepare( $sql, $params ) ) : $wpdb->get_results( $sql );

	$summary = $wpdb->get_row(
		"SELECT
			COUNT(*) AS total_count,
			SUM(CASE WHEN status IN ('confirmada','completada') THEN amount_usd ELSE 0 END) AS confirmed_usd,
			SUM(CASE WHEN frequency = 'monthly' THEN 1 ELSE 0 END) AS monthly_count,
			SUM(CASE WHEN status = 'registrada_pendiente' THEN 1 ELSE 0 END) AS pending_count
		 FROM {$table}"
	);

	$export_url = wp_nonce_url(
		add_query_arg( [ 'page' => 'ip-donations', 'ip_export' => 'csv' ], admin_url( 'admin.php' ) ),
		'ip_export_donations_csv'
	);

	$status_labels = [
		'registrada_pendiente' => 'Pendiente de confirmar',
		'confirmada'           => 'Confirmada',
		'completada'           => 'Completada / Contabilizada',
		'archivada'            => 'Archivada',
	];
	?>
	<div class="wrap">
		<h1 class="wp-heading-inline"><?php esc_html_e( 'Donaciones registradas — Asociación Impacto Positivo', 'impactopositivo' ); ?></h1>
		<a href="<?php echo esc_url( $export_url ); ?>" class="page-title-action"><?php esc_html_e( 'Exportar CSV (Excel)', 'impactopositivo' ); ?></a>
		<hr class="wp-header-end">

		<?php if ( ! empty( $_GET['updated'] ) ) : ?>
			<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Estado de donación actualizado.', 'impactopositivo' ); ?></p></div>
		<?php endif; ?>

		<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:12px;margin:16px 0 20px;">
			<div style="background:#fff;border:1px solid #dcdcde;border-radius:4px;padding:14px;">
				<div style="color:#646970;font-size:12px;">Registros totales</div>
				<strong style="font-size:24px;"><?php echo (int) ( $summary->total_count ?? 0 ); ?></strong>
			</div>
			<div style="background:#fff;border:1px solid #dcdcde;border-radius:4px;padding:14px;">
				<div style="color:#646970;font-size:12px;">Monto confirmado (USD)</div>
				<strong style="font-size:24px;color:#14532d;">$<?php echo esc_html( number_format( (float) ( $summary->confirmed_usd ?? 0 ), 2 ) ); ?></strong>
			</div>
			<div style="background:#fff;border:1px solid #dcdcde;border-radius:4px;padding:14px;">
				<div style="color:#646970;font-size:12px;">Aportes mensuales</div>
				<strong style="font-size:24px;"><?php echo (int) ( $summary->monthly_count ?? 0 ); ?></strong>
			</div>
			<div style="background:#fff;border:1px solid #dcdcde;border-radius:4px;padding:14px;">
				<div style="color:#646970;font-size:12px;">Pendientes de verificar</div>
				<strong style="font-size:24px;color:#9a3412;"><?php echo (int) ( $summary->pending_count ?? 0 ); ?></strong>
			</div>
		</div>

		<form method="get" style="margin-bottom:14px;display:flex;gap:8px;flex-wrap:wrap;align-items:center;">
			<input type="hidden" name="page" value="ip-donations">
			<select name="status">
				<option value="">Todos los estados</option>
				<?php foreach ( $status_labels as $k => $lbl ) : ?>
					<option value="<?php echo esc_attr( $k ); ?>" <?php selected( $filter_status, $k ); ?>><?php echo esc_html( $lbl ); ?></option>
				<?php endforeach; ?>
			</select>
			<select name="freq">
				<option value="">Todas las frecuencias</option>
				<option value="once" <?php selected( $filter_freq, 'once' ); ?>>Aporte único</option>
				<option value="monthly" <?php selected( $filter_freq, 'monthly' ); ?>>Aporte mensual</option>
			</select>
			<button type="submit" class="button">Filtrar</button>
			<?php if ( $filter_status || $filter_freq ) : ?>
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=ip-donations' ) ); ?>" class="button">Limpiar</a>
			<?php endif; ?>
		</form>

		<table class="widefat striped">
			<thead>
				<tr>
					<th>Referencia / Fecha</th>
					<th>Persona donante</th>
					<th>Destino</th>
					<th>Monto / Frecuencia</th>
					<th>Medio / Origen</th>
					<th>Estado</th>
				</tr>
			</thead>
			<tbody>
				<?php if ( empty( $rows ) ) : ?>
					<tr><td colspan="6">Aún no hay registros con los filtros seleccionados.</td></tr>
				<?php else : foreach ( $rows as $r ) : ?>
					<tr>
						<td>
							<strong><?php echo esc_html( $r->reference_code ?: ( '#' . $r->id ) ); ?></strong><br>
							<span style="font-size:12px;color:#646970;"><?php echo esc_html( $r->created_at ); ?> · <?php echo esc_html( strtoupper( $r->lang ) ); ?></span>
						</td>
						<td>
							<strong><?php echo esc_html( $r->donor_name ); ?></strong><br>
							<a href="mailto:<?php echo esc_attr( $r->donor_email ); ?>"><?php echo esc_html( $r->donor_email ); ?></a>
							<?php if ( ! empty( $r->donor_country ) ) : ?>
								<br><span style="font-size:12px;color:#646970;"><?php echo esc_html( $r->donor_country ); ?></span>
							<?php endif; ?>
							<?php if ( ! empty( $r->newsletter_optin ) ) : ?>
								<br><span style="font-size:11px;background:#e8f5e9;color:#14532d;padding:1px 6px;border-radius:3px;">Acepta boletín</span>
							<?php endif; ?>
						</td>
						<td>
							<strong><?php echo esc_html( $r->destination_label ?: $r->destination_type ); ?></strong><br>
							<span style="font-size:12px;color:#646970;"><?php echo esc_html( $r->destination_type ); ?></span>
						</td>
						<td>
							<strong>$<?php echo esc_html( number_format( (float) $r->amount_usd, 2 ) ); ?> <?php echo esc_html( $r->currency ); ?></strong><br>
							<span style="font-size:12px;"><?php echo 'monthly' === $r->frequency ? 'Mensual' : 'Único'; ?></span>
						</td>
						<td>
							<?php echo esc_html( $r->payment_method ); ?>
							<?php if ( ! empty( $r->utm_source ) ) : ?>
								<br><span style="font-size:11px;color:#646970;">UTM: <?php echo esc_html( $r->utm_source . ( $r->utm_campaign ? ' / ' . $r->utm_campaign : '' ) ); ?></span>
							<?php endif; ?>
						</td>
						<td>
							<form method="post" style="display:flex;gap:6px;align-items:center;">
								<?php wp_nonce_field( 'ip_donation_admin_action' ); ?>
								<input type="hidden" name="donation_id" value="<?php echo (int) $r->id; ?>">
								<select name="new_status" style="max-width:155px;">
									<?php foreach ( $status_labels as $k => $lbl ) : ?>
										<option value="<?php echo esc_attr( $k ); ?>" <?php selected( $r->status, $k ); ?>><?php echo esc_html( $lbl ); ?></option>
									<?php endforeach; ?>
								</select>
								<button type="submit" name="ip_update_donation_status" value="1" class="button button-small">Guardar</button>
							</form>
						</td>
					</tr>
				<?php endforeach; endif; ?>
			</tbody>
		</table>
	</div>
	<?php
}

/**
 * Pantalla administrativa: Mensajes y Alianzas.
 */
function ip_core_render_messages_admin_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	global $wpdb;
	$table = $wpdb->prefix . 'ip_contact_messages';

	$filter_type   = isset( $_GET['inquiry_type'] ) ? sanitize_key( wp_unslash( $_GET['inquiry_type'] ) ) : '';
	$filter_status = isset( $_GET['status'] ) ? sanitize_key( wp_unslash( $_GET['status'] ) ) : '';

	$where  = 'WHERE 1=1';
	$params = [];
	if ( $filter_type ) {
		$where   .= ' AND inquiry_type = %s';
		$params[] = $filter_type;
	}
	if ( $filter_status ) {
		$where   .= ' AND status = %s';
		$params[] = $filter_status;
	}

	$sql  = "SELECT * FROM {$table} {$where} ORDER BY id DESC LIMIT 200";
	$rows = ! empty( $params ) ? $wpdb->get_results( $wpdb->prepare( $sql, $params ) ) : $wpdb->get_results( $sql );

	$export_url = wp_nonce_url(
		add_query_arg( [ 'page' => 'ip-messages', 'ip_export' => 'csv' ], admin_url( 'admin.php' ) ),
		'ip_export_messages_csv'
	);

	$status_labels = [
		'nuevo'      => 'Nuevo',
		'leido'      => 'En revisión',
		'respondido' => 'Respondido',
		'archivado'  => 'Archivado',
	];
	?>
	<div class="wrap">
		<h1 class="wp-heading-inline"><?php esc_html_e( 'Mensajes, Cooperación y Alianzas', 'impactopositivo' ); ?></h1>
		<a href="<?php echo esc_url( $export_url ); ?>" class="page-title-action"><?php esc_html_e( 'Exportar CSV (Excel)', 'impactopositivo' ); ?></a>
		<hr class="wp-header-end">

		<?php if ( ! empty( $_GET['updated'] ) ) : ?>
			<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Estado del mensaje actualizado.', 'impactopositivo' ); ?></p></div>
		<?php endif; ?>

		<form method="get" style="margin:14px 0;display:flex;gap:8px;flex-wrap:wrap;align-items:center;">
			<input type="hidden" name="page" value="ip-messages">
			<select name="inquiry_type">
				<option value="">Todos los motivos</option>
				<option value="general" <?php selected( $filter_type, 'general' ); ?>>Consulta general</option>
				<option value="donacion" <?php selected( $filter_type, 'donacion' ); ?>>Donaciones / certificados</option>
				<option value="alianza" <?php selected( $filter_type, 'alianza' ); ?>>Alianza / cooperación</option>
				<option value="voluntariado" <?php selected( $filter_type, 'voluntariado' ); ?>>Voluntariado</option>
				<option value="comunidad" <?php selected( $filter_type, 'comunidad' ); ?>>Organización local</option>
			</select>
			<select name="status">
				<option value="">Todos los estados</option>
				<?php foreach ( $status_labels as $k => $lbl ) : ?>
					<option value="<?php echo esc_attr( $k ); ?>" <?php selected( $filter_status, $k ); ?>><?php echo esc_html( $lbl ); ?></option>
				<?php endforeach; ?>
			</select>
			<button type="submit" class="button">Filtrar</button>
			<?php if ( $filter_type || $filter_status ) : ?>
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=ip-messages' ) ); ?>" class="button">Limpiar</a>
			<?php endif; ?>
		</form>

		<table class="widefat striped">
			<thead>
				<tr>
					<th>Fecha / Motivo</th>
					<th>Remitente</th>
					<th>Mensaje</th>
					<th>Estado</th>
				</tr>
			</thead>
			<tbody>
				<?php if ( empty( $rows ) ) : ?>
					<tr><td colspan="4">Aún no hay mensajes registrados con los filtros seleccionados.</td></tr>
				<?php else : foreach ( $rows as $r ) :
					$cur_status = ! empty( $r->status ) ? $r->status : 'nuevo';
					?>
					<tr>
						<td style="width:160px;">
							<strong><?php echo esc_html( $r->inquiry_type ); ?></strong><br>
							<span style="font-size:12px;color:#646970;"><?php echo esc_html( $r->created_at ); ?> · <?php echo esc_html( strtoupper( $r->lang ) ); ?></span>
						</td>
						<td style="width:220px;">
							<strong><?php echo esc_html( $r->sender_name ); ?></strong><br>
							<a href="mailto:<?php echo esc_attr( $r->sender_email ); ?>"><?php echo esc_html( $r->sender_email ); ?></a>
							<?php if ( ! empty( $r->organization ) ) : ?>
								<br><span style="font-size:12px;color:#646970;"><?php echo esc_html( $r->organization ); ?></span>
							<?php endif; ?>
						</td>
						<td><?php echo nl2br( esc_html( $r->message ) ); ?></td>
						<td style="width:210px;">
							<form method="post" style="display:flex;gap:6px;align-items:center;">
								<?php wp_nonce_field( 'ip_message_admin_action' ); ?>
								<input type="hidden" name="message_id" value="<?php echo (int) $r->id; ?>">
								<select name="new_status" style="max-width:130px;">
									<?php foreach ( $status_labels as $k => $lbl ) : ?>
										<option value="<?php echo esc_attr( $k ); ?>" <?php selected( $cur_status, $k ); ?>><?php echo esc_html( $lbl ); ?></option>
									<?php endforeach; ?>
								</select>
								<button type="submit" name="ip_update_message_status" value="1" class="button button-small">Guardar</button>
							</form>
						</td>
					</tr>
				<?php endforeach; endif; ?>
			</tbody>
		</table>
	</div>
	<?php
}
