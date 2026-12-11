<?php
/**
 * Plugin Name: Impacto Positivo Core
 * Plugin URI:  https://github.com/DavidLayana-1980/impactopositivo-theme
 * Description: Núcleo institucional versionado para Asociación Impacto Positivo (Ecuador): CPTs (proyectos, campañas, apadrinamiento, biblioteca, transparencia, gobernanza y aliados), las 8 líneas de acción con ODS, CRM de donaciones y mensajes con exportación CSV, panel administrable sin código, seguridad AJAX y compatibilidad completa con Polylang.
 * Version:     1.2.0
 * Author:      Asociación Impacto Positivo
 * Text Domain: impactopositivo
 * Domain Path: /languages
 * License:     GPL-2.0-or-later
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'IP_CORE_VERSION', '1.2.0' );
define( 'IP_CORE_DB_VERSION', '1.2.0' );
define( 'IP_CORE_DIR', plugin_dir_path( __FILE__ ) );
define( 'IP_CORE_URL', plugin_dir_url( __FILE__ ) );

require_once IP_CORE_DIR . 'includes/i18n.php';
require_once IP_CORE_DIR . 'includes/post-types.php';
require_once IP_CORE_DIR . 'includes/metaboxes.php';
require_once IP_CORE_DIR . 'includes/settings-pages.php';
require_once IP_CORE_DIR . 'includes/admin-submissions.php';
require_once IP_CORE_DIR . 'includes/ajax-handlers.php';

/**
 * Definición canónica de las 8 líneas de acción orientativas y su alineación con ODS (Agenda 2030).
 */
function ip_core_get_default_action_lines() {
	return [
		'educacion-desarrollo-capacidades' => [
			'name'           => 'Educación y desarrollo de capacidades',
			'name_en'        => 'Education and Capacity Building',
			'kicker'         => 'Saberes que abren caminos',
			'kicker_en'      => 'Knowledge that opens paths',
			'description'    => 'Apoyo escolar, formación, habilidades para el empleo y educación comunitaria.',
			'description_en' => 'School support, training, employability skills, and community education.',
			'accent'         => '#F7B91A',
			'ods'            => '4, 8',
			'order'          => 1,
		],
		'salud-bienestar' => [
			'name'           => 'Salud y bienestar',
			'name_en'        => 'Health and Well-being',
			'kicker'         => 'Cuidado integral en comunidad',
			'kicker_en'      => 'Comprehensive community care',
			'description'    => 'Prevención, promoción de la salud, nutrición y acceso a servicios con profesionales aliados.',
			'description_en' => 'Prevention, health promotion, nutrition, and access to services with allied professionals.',
			'accent'         => '#158C9B',
			'ods'            => '2, 3',
			'order'          => 2,
		],
		'desarrollo-economico-solidario' => [
			'name'           => 'Desarrollo económico y economía solidaria',
			'name_en'        => 'Economic Development and Solidarity Economy',
			'kicker'         => 'Autonomía y medios de vida dignos',
			'kicker_en'      => 'Autonomy and dignified livelihoods',
			'description'    => 'Emprendimientos, cooperativas, formación financiera y generación de ingresos.',
			'description_en' => 'Entrepreneurship, cooperatives, financial literacy, and sustainable income generation.',
			'accent'         => '#EE7424',
			'ods'            => '1, 8, 10',
			'order'          => 3,
		],
		'medio-ambiente-resiliencia' => [
			'name'           => 'Medio ambiente y resiliencia comunitaria',
			'name_en'        => 'Environment and Community Resilience',
			'kicker'         => 'Territorios vivos y sostenibles',
			'kicker_en'      => 'Living, resilient territories',
			'description'    => 'Educación ambiental, restauración, agricultura sostenible y preparación ante riesgos.',
			'description_en' => 'Environmental education, ecosystem restoration, sustainable agriculture, and disaster preparedness.',
			'accent'         => '#2F8F6F',
			'ods'            => '13, 15',
			'order'          => 4,
		],
		'derechos-inclusion-proteccion' => [
			'name'           => 'Derechos, inclusión y protección',
			'name_en'        => 'Rights, Inclusion and Protection',
			'kicker'         => 'Dignidad, voz y resguardo',
			'kicker_en'      => 'Dignity, voice and protection',
			'description'    => 'Promoción de derechos, prevención de violencia, participación e inclusión de grupos vulnerables.',
			'description_en' => 'Rights promotion, violence prevention, participation, and inclusion of vulnerable groups.',
			'accent'         => '#D12A6A',
			'ods'            => '10, 16',
			'order'          => 5,
		],
		'desarrollo-comunitario' => [
			'name'           => 'Desarrollo comunitario',
			'name_en'        => 'Community Development',
			'kicker'         => 'Tejido social y liderazgo local',
			'kicker_en'      => 'Social fabric and local leadership',
			'description'    => 'Fortalecimiento de organizaciones locales, liderazgo, participación y soluciones definidas junto con las comunidades.',
			'description_en' => 'Strengthening local organizations, leadership, civic participation, and community-defined solutions.',
			'accent'         => '#043850',
			'ods'            => '11, 17',
			'order'          => 6,
		],
		'deportes-recreacion' => [
			'name'           => 'Deportes y recreación',
			'name_en'        => 'Sports and Recreation',
			'kicker'         => 'Encuentro, juego y convivencia',
			'kicker_en'      => 'Play, community and coexistence',
			'description'    => 'Actividades deportivas, recreativas y culturales que promuevan bienestar, convivencia, participación y desarrollo integral.',
			'description_en' => 'Sports, recreational, and cultural activities promoting well-being, coexistence, participation, and holistic growth.',
			'accent'         => '#EE7424',
			'ods'            => '3, 10',
			'order'          => 7,
		],
		'genero-diversidad' => [
			'name'           => 'Género y diversidad',
			'name_en'        => 'Gender and Diversity',
			'kicker'         => 'Igualdad y respeto sin exclusión',
			'kicker_en'      => 'Equality and inclusion for all',
			'description'    => 'Igualdad de género, prevención de discriminación y violencia, y promoción de los derechos y la participación de personas diversas.',
			'description_en' => 'Gender equality, prevention of discrimination and violence, and promotion of rights and participation for diverse people.',
			'accent'         => '#5B3A8E',
			'ods'            => '5, 10',
			'order'          => 8,
		],
	];
}

/**
 * Crea o actualiza de forma idempotente las tablas de donaciones y mensajes.
 */
function ip_core_ensure_tables() {
	global $wpdb;

	require_once ABSPATH . 'wp-admin/includes/upgrade.php';
	$charset_collate = $wpdb->get_charset_collate();

	$donations_table = $wpdb->prefix . 'ip_donations';
	$sql_donations   = "CREATE TABLE {$donations_table} (
		id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
		reference_code varchar(32) NOT NULL DEFAULT '',
		created_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
		lang varchar(10) NOT NULL DEFAULT 'es',
		destination_type varchar(30) NOT NULL DEFAULT 'general',
		destination_id bigint(20) unsigned NOT NULL DEFAULT 0,
		destination_label varchar(255) NOT NULL DEFAULT '',
		frequency varchar(20) NOT NULL DEFAULT 'once',
		donor_name varchar(160) NOT NULL,
		donor_email varchar(190) NOT NULL,
		donor_country varchar(80) NOT NULL DEFAULT '',
		amount_usd decimal(12,2) NOT NULL DEFAULT 0.00,
		currency varchar(10) NOT NULL DEFAULT 'USD',
		payment_method varchar(40) NOT NULL DEFAULT 'transferencia',
		status varchar(30) NOT NULL DEFAULT 'registrada_pendiente',
		lopdp_consent tinyint(1) NOT NULL DEFAULT 0,
		newsletter_optin tinyint(1) NOT NULL DEFAULT 0,
		utm_source varchar(100) NOT NULL DEFAULT '',
		utm_medium varchar(100) NOT NULL DEFAULT '',
		utm_campaign varchar(150) NOT NULL DEFAULT '',
		referrer_url varchar(255) NOT NULL DEFAULT '',
		notes text NULL,
		PRIMARY KEY  (id),
		KEY ref_idx (reference_code),
		KEY destination_idx (destination_type, destination_id),
		KEY status_idx (status)
	) {$charset_collate};";
	dbDelta( $sql_donations );

	$contact_table = $wpdb->prefix . 'ip_contact_messages';
	$sql_contact   = "CREATE TABLE {$contact_table} (
		id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
		created_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
		lang varchar(10) NOT NULL DEFAULT 'es',
		inquiry_type varchar(40) NOT NULL DEFAULT 'general',
		sender_name varchar(160) NOT NULL,
		sender_email varchar(190) NOT NULL,
		organization varchar(190) NOT NULL DEFAULT '',
		message text NOT NULL,
		lopdp_consent tinyint(1) NOT NULL DEFAULT 0,
		status varchar(30) NOT NULL DEFAULT 'nuevo',
		utm_source varchar(100) NOT NULL DEFAULT '',
		PRIMARY KEY  (id),
		KEY status_idx (status)
	) {$charset_collate};";
	dbDelta( $sql_contact );

	update_option( 'ip_core_db_version', IP_CORE_DB_VERSION );
}

/**
 * Actualiza esquema automáticamente en despliegues Git sin requerir desactivar/reactivar el plugin.
 */
function ip_core_maybe_upgrade() {
	if ( get_option( 'ip_core_db_version', '' ) !== IP_CORE_DB_VERSION ) {
		ip_core_ensure_tables();
		// Completar ODS orientativos en las líneas existentes si aún no tienen el metadato.
		foreach ( ip_core_get_default_action_lines() as $slug => $data ) {
			$term = get_term_by( 'slug', $slug, 'linea_accion' );
			if ( $term && ! is_wp_error( $term ) ) {
				$existing_ods = get_term_meta( $term->term_id, '_ip_linea_ods', true );
				if ( '' === (string) $existing_ods && ! empty( $data['ods'] ) ) {
					update_term_meta( $term->term_id, '_ip_linea_ods', $data['ods'] );
				}
			}
		}
	}
}
add_action( 'init', 'ip_core_maybe_upgrade', 30 );

/**
 * Activación: crea tablas seguras, siembra las 8 líneas de acción y actualiza permalinks.
 */
function ip_core_activate() {
	ip_core_register_post_types();
	ip_core_register_taxonomies();
	ip_core_ensure_tables();

	foreach ( ip_core_get_default_action_lines() as $slug => $data ) {
		$existing = term_exists( $slug, 'linea_accion' );
		if ( ! $existing ) {
			$inserted = wp_insert_term(
				$data['name'],
				'linea_accion',
				[
					'slug'        => $slug,
					'description' => $data['description'],
				]
			);
			if ( ! is_wp_error( $inserted ) && isset( $inserted['term_id'] ) ) {
				update_term_meta( $inserted['term_id'], '_ip_linea_kicker', $data['kicker'] );
				update_term_meta( $inserted['term_id'], '_ip_linea_accent', $data['accent'] );
				update_term_meta( $inserted['term_id'], '_ip_linea_order', $data['order'] );
				update_term_meta( $inserted['term_id'], '_ip_linea_ods', $data['ods'] );
			}
		}
	}

	$transp_cats = [
		'informe-anual'         => 'Informes anuales',
		'estados-financieros'   => 'Estados financieros',
		'gobernanza-legal'      => 'Personería jurídica y estatutos',
		'auditorias'            => 'Auditorías y evaluaciones',
		'politicas-salvaguarda' => 'Políticas institucionales y salvaguarda',
	];
	foreach ( $transp_cats as $slug => $label ) {
		if ( ! term_exists( $slug, 'categoria_transparencia' ) ) {
			wp_insert_term( $label, 'categoria_transparencia', [ 'slug' => $slug ] );
		}
	}

	flush_rewrite_rules();
}
register_activation_hook( __FILE__, 'ip_core_activate' );

function ip_core_deactivate() {
	flush_rewrite_rules();
}
register_deactivation_hook( __FILE__, 'ip_core_deactivate' );
