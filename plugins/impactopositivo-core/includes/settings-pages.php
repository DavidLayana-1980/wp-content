<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Valores predeterminados editables desde el panel de Impacto Positivo.
 * Todo campo opcional vacío permanece oculto en el sitio público hasta que el equipo ingrese información real.
 */
function ip_core_get_default_options() {
	return [
		// Identidad y contacto.
		'org_name'            => 'Asociación Impacto Positivo',
		'org_country'         => 'Ecuador',
		'org_city'            => 'Ecuador',
		'contact_email'       => '',
		'contact_phone'       => '',
		'contact_address'     => '',
		'safeguarding_email'  => '',
		'footer_summary'      => 'Organización sin fines de lucro orientada a impulsar procesos participativos de desarrollo social, bienestar y sostenibilidad junto con comunidades en Ecuador.',

		// Marco legal y gobernanza (ocultos en frontend mientras estén vacíos).
		'legal_registry'      => '',
		'legal_ruc'           => '',
		'legal_agreement'     => '',
		'legal_founded_year'  => '',
		'legal_rep'           => '',
		'legal_tax_note'      => '',

		// Redes sociales (ocultas mientras estén vacías).
		'social_linkedin'     => '',
		'social_youtube'      => '',
		'social_instagram'    => '',
		'social_facebook'     => '',
		'social_x'            => '',

		// Portada: orden, visibilidad y textos principales.
		'home_sections_order' => 'hero,impacto,lineas,proyectos,transparencia,apadrinamiento,aliados,noticias,cierre',
		'show_hero'           => '1',
		'show_impacto'        => '1',
		'show_lineas'         => '1',
		'show_proyectos'      => '1',
		'show_transparencia'  => '1',
		'show_apadrinamiento' => '1',
		'show_aliados'        => '1',
		'show_noticias'       => '1',
		'show_cierre'         => '1',
		'hero_kicker'         => 'Asociación Impacto Positivo · Ecuador',
		'hero_title'          => 'Impulsamos iniciativas comunitarias con propósito, cercanía y rendición de cuentas.',
		'hero_subtitle'       => 'Articulamos proyectos participativos en ocho líneas de acción junto con comunidades, profesionales aliados y donantes en Ecuador y el exterior.',
		'hero_image_url'      => '',
		'hero_cta_primary'    => 'Explorar proyectos',
		'hero_cta_secondary'  => 'Cómo apoyar',
		'step_1_title'        => 'Elige cómo aportar',
		'step_1_desc'         => 'Puedes respaldar la labor general de la asociación, una línea de acción específica, un proyecto o el programa de acompañamiento.',
		'step_2_title'        => 'Proceso claro y verificable',
		'step_2_desc'         => 'Informamos previamente los medios de aporte disponibles, sus posibles costos bancarios o de procesamiento y el comprobante correspondiente.',
		'step_3_title'        => 'Seguimiento y rendición de cuentas',
		'step_3_desc'         => 'Publicamos avances de ejecución, crónicas de campo e informes descargables en nuestra sección de Transparencia.',

		// Cifras de impacto verificadas (la franja de portada se oculta automáticamente hasta llenar al menos un dato).
		'impact_year'         => '',
		'impact_stat_1_val'   => '',
		'impact_stat_1_label' => '',
		'impact_stat_2_val'   => '',
		'impact_stat_2_label' => '',
		'impact_stat_3_val'   => '',
		'impact_stat_3_label' => '',
		'impact_stat_4_val'   => '',
		'impact_stat_4_label' => '',
		'impact_source_note'  => '',

		// Nosotros.
		'nosotros_intro'      => 'Asociación Impacto Positivo trabaja desde un enfoque participativo y de derechos, articulando capacidades locales y alianzas técnicas para fortalecer el bienestar integral en territorio.',
		'mision_draft'        => 'Promover el desarrollo integral, la inclusión y la resiliencia de comunidades en Ecuador mediante proyectos participativos de educación, salud, economía solidaria, sostenibilidad ambiental, derechos, liderazgo comunitario, deporte e igualdad de género, con gestión ética y transparente.',
		'vision_draft'        => 'Ser una organización de referencia por su trabajo colaborativo con comunidades, su rigor técnico y su rendición de cuentas abierta, contribuyendo a territorios más justos, saludables, diversos y sostenibles.',
		'valores_draft'       => "Dignidad y Derechos | Reconocemos a cada persona como titular de derechos y protagonista de su propio desarrollo.\nTransparencia y Rendición de Cuentas | Informamos con claridad sobre nuestra gestión, alcances, aprendizajes y uso de recursos.\nParticipación y Corresponsabilidad | Construimos soluciones junto con las organizaciones locales y sus liderazgos.\nInclusión e Igualdad | Promovemos entornos libres de discriminación, respetuosos de la diversidad y con enfoque de género.\nSostenibilidad | Impulsamos procesos duraderos que cuidan los medios de vida y los ecosistemas locales.",

		// Donaciones y pasarelas.
		'donate_amounts'          => '15,30,60,100',
		'donate_currency'         => 'USD',
		'donate_bank_info'        => '',
		'donate_fee_note'         => 'Las transferencias y medios de pago en línea pueden aplicar comisiones bancarias o de procesamiento según el método elegido y el país de origen.',
		'donate_impact_anchors'   => '',
		'donate_whatsapp_receipt' => '',
		'donate_notify_email'     => '',
		'gateway_local_provider'  => 'pendiente',
		'gateway_local_url'       => '',
		'gateway_intl_provider'   => 'pendiente',
		'gateway_intl_url'        => '',

		// Cooperación internacional, dossier y debida diligencia (ocultos mientras estén vacíos).
		'coop_email'              => '',
		'dossier_pdf_es'          => '',
		'dossier_pdf_en'          => '',
		'swift_bank_info'         => '',
		'fiscal_sponsor_note'     => '',

		// Almacenamiento externo y seguridad antispam opcional.
		'cdn_provider_label'      => 'Cloudflare R2 / Internet Archive / Biblioteca local WP',
		'cdn_base_url'            => '',
		'turnstile_site_key'      => '',
		'turnstile_secret_key'    => '',
	];
}

/**
 * Lista blanca explícita de opciones textuales traducibles en Polylang.
 * Nunca se traducen claves técnicas (orden de bloques, montos, URLs, correos o llaves).
 */
function ip_core_get_translatable_option_keys() {
	return [
		'org_name', 'org_city', 'legal_registry', 'legal_agreement', 'legal_tax_note', 'footer_summary',
		'hero_kicker', 'hero_title', 'hero_subtitle', 'hero_cta_primary', 'hero_cta_secondary',
		'step_1_title', 'step_1_desc', 'step_2_title', 'step_2_desc', 'step_3_title', 'step_3_desc',
		'impact_stat_1_label', 'impact_stat_2_label', 'impact_stat_3_label', 'impact_stat_4_label', 'impact_source_note',
		'nosotros_intro', 'mision_draft', 'vision_draft', 'valores_draft',
		'donate_bank_info', 'donate_fee_note', 'donate_impact_anchors',
		'swift_bank_info', 'fiscal_sponsor_note',
	];
}

/**
 * Obtiene una opción institucional respetando el idioma activo en Polylang.
 *
 * @param string $key     Clave de la opción.
 * @param string $default Valor alternativo si está vacío.
 * @return mixed
 */
function ip_core_get_option( $key, $default = '' ) {
	$defaults = ip_core_get_default_options();
	$saved    = get_option( 'ip_site_options', [] );
	$val      = isset( $saved[ $key ] ) && '' !== $saved[ $key ] ? $saved[ $key ] : ( $defaults[ $key ] ?? $default );

	if ( ! is_string( $val ) || '' === $val ) {
		return $val;
	}

	if ( in_array( $key, ip_core_get_translatable_option_keys(), true ) ) {
		$active_lang = function_exists( 'ip_core_current_lang' ) ? ip_core_current_lang() : 'es';

		if ( function_exists( 'pll__' ) ) {
			$translated = pll__( $val );
			if ( is_string( $translated ) && '' !== $translated && $translated !== $val ) {
				return $translated;
			}
		}

		if ( 'en' === $active_lang && function_exists( 'ip_core_get_default_options_en' ) ) {
			$defaults_en = ip_core_get_default_options_en();
			if ( isset( $defaults_en[ $key ] ) && isset( $defaults[ $key ] ) && $val === $defaults[ $key ] ) {
				return $defaults_en[ $key ];
			}
		}
	}

	return $val;
}

/**
 * Registra las cadenas configurables en Polylang para traducir ES/EN desde el panel.
 */
function ip_core_register_polylang_strings() {
	if ( ! function_exists( 'pll_register_string' ) ) {
		return;
	}
	$translatable = ip_core_get_translatable_option_keys();
	$saved        = get_option( 'ip_site_options', [] );
	$defaults     = ip_core_get_default_options();
	foreach ( $translatable as $key ) {
		$val = ( isset( $saved[ $key ] ) && '' !== $saved[ $key ] ) ? $saved[ $key ] : ( $defaults[ $key ] ?? '' );
		if ( '' !== $val ) {
			pll_register_string( 'ip_' . $key, $val, 'Impacto Positivo', strlen( $val ) > 90 );
		}
	}
}
add_action( 'init', 'ip_core_register_polylang_strings', 20 );

/**
 * Menú de administración «Impacto Positivo» en WordPress.
 */
function ip_core_register_admin_menu() {
	add_menu_page(
		__( 'Impacto Positivo', 'impactopositivo' ),
		__( 'Impacto Positivo', 'impactopositivo' ),
		'manage_options',
		'ip-settings',
		'ip_core_render_settings_page',
		'dashicons-admin-site-alt3',
		25
	);
}
add_action( 'admin_menu', 'ip_core_register_admin_menu' );

function ip_core_register_settings() {
	register_setting( 'ip_settings_group', 'ip_site_options', 'ip_core_sanitize_options' );
}
add_action( 'admin_init', 'ip_core_register_settings' );

/**
 * Sanitiza todas las opciones guardadas desde el panel.
 *
 * @param array $input Datos crudos del formulario.
 * @return array
 */
function ip_core_sanitize_options( $input ) {
	if ( ! is_array( $input ) ) {
		$input = [];
	}
	$defaults      = ip_core_get_default_options();
	$url_keys      = [ 'hero_image_url', 'gateway_local_url', 'gateway_intl_url', 'dossier_pdf_es', 'dossier_pdf_en', 'cdn_base_url' ];
	$email_keys    = [ 'contact_email', 'safeguarding_email', 'donate_notify_email', 'coop_email' ];
	$textarea_keys = [
		'footer_summary', 'hero_subtitle', 'step_1_desc', 'step_2_desc', 'step_3_desc',
		'nosotros_intro', 'mision_draft', 'vision_draft', 'valores_draft',
		'legal_tax_note', 'donate_bank_info', 'donate_fee_note', 'donate_impact_anchors',
		'swift_bank_info', 'fiscal_sponsor_note', 'impact_source_note',
	];

	$clean = [];
	foreach ( $defaults as $key => $default ) {
		if ( str_starts_with( $key, 'show_' ) ) {
			$clean[ $key ] = ! empty( $input[ $key ] ) ? '1' : '0';
		} elseif ( str_starts_with( $key, 'social_' ) || in_array( $key, $url_keys, true ) ) {
			$clean[ $key ] = isset( $input[ $key ] ) ? esc_url_raw( $input[ $key ] ) : '';
		} elseif ( in_array( $key, $email_keys, true ) ) {
			$clean[ $key ] = isset( $input[ $key ] ) ? sanitize_email( $input[ $key ] ) : '';
		} elseif ( in_array( $key, $textarea_keys, true ) ) {
			$clean[ $key ] = isset( $input[ $key ] ) ? sanitize_textarea_field( $input[ $key ] ) : '';
		} else {
			$clean[ $key ] = isset( $input[ $key ] ) ? sanitize_text_field( $input[ $key ] ) : '';
		}
	}
	return $clean;
}

/**
 * Renderiza el panel de configuración organizado por pestañas intuitivas para el equipo no técnico.
 */
function ip_core_render_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$opts = wp_parse_args( get_option( 'ip_site_options', [] ), ip_core_get_default_options() );
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Panel de Configuración — Asociación Impacto Positivo', 'impactopositivo' ); ?></h1>
		<p class="description" style="max-width:860px;">
			<?php esc_html_e( 'Administra desde aquí la portada, cifras de impacto, identidad legal, contacto, donaciones, cooperación internacional y seguridad sin editar código. Cualquier campo opcional que dejes vacío permanecerá oculto en el sitio público y se activará automáticamente al guardarlo.', 'impactopositivo' ); ?>
		</p>

		<style>
			.ip-admin-tabs { margin-top: 16px; }
			.ip-tab-panel { display: none; background: #fff; border: 1px solid #c3c4c7; border-top: 0; padding: 18px 22px; }
			.ip-tab-panel.is-active { display: block; }
			.ip-admin-note { background: #f0f6fc; border-left: 4px solid #2271b1; padding: 10px 14px; margin: 0 0 16px; max-width: 820px; }
			.ip-stat-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; max-width: 760px; }
			.ip-stat-card { background: #f6f7f7; border: 1px solid #dcdcde; padding: 12px; border-radius: 4px; }
			.ip-stat-card input { width: 100%; margin-top: 4px; }
			.ip-media-row { display: flex; gap: 8px; align-items: center; max-width: 720px; }
			.ip-media-row input { flex: 1; }
		</style>

		<div class="nav-tab-wrapper ip-admin-tabs" role="tablist">
			<a href="#tab-portada" class="nav-tab nav-tab-active" data-tab="tab-portada"><?php esc_html_e( '1. Portada e Impacto', 'impactopositivo' ); ?></a>
			<a href="#tab-nosotros" class="nav-tab" data-tab="tab-nosotros"><?php esc_html_e( '2. Nosotros y Marco Legal', 'impactopositivo' ); ?></a>
			<a href="#tab-contacto" class="nav-tab" data-tab="tab-contacto"><?php esc_html_e( '3. Contacto y Redes', 'impactopositivo' ); ?></a>
			<a href="#tab-donaciones" class="nav-tab" data-tab="tab-donaciones"><?php esc_html_e( '4. Donaciones y Pasarelas', 'impactopositivo' ); ?></a>
			<a href="#tab-cooperacion" class="nav-tab" data-tab="tab-cooperacion"><?php esc_html_e( '5. Cooperación y Dossier', 'impactopositivo' ); ?></a>
			<a href="#tab-seguridad" class="nav-tab" data-tab="tab-seguridad"><?php esc_html_e( '6. Archivos y Seguridad', 'impactopositivo' ); ?></a>
		</div>

		<form method="post" action="options.php">
			<?php settings_fields( 'ip_settings_group' ); ?>

			<!-- TAB 1: PORTADA E IMPACTO -->
			<div id="tab-portada" class="ip-tab-panel is-active">
				<h2><?php esc_html_e( 'Portada: orden, visibilidad y textos principales', 'impactopositivo' ); ?></h2>
				<table class="form-table" role="presentation">
					<tr>
						<th><label for="home_sections_order"><?php esc_html_e( 'Orden de secciones', 'impactopositivo' ); ?></label></th>
						<td>
							<input type="text" class="large-text" id="home_sections_order" name="ip_site_options[home_sections_order]" value="<?php echo esc_attr( $opts['home_sections_order'] ); ?>">
							<p class="description">Claves válidas separadas por coma: <code>hero,impacto,lineas,proyectos,transparencia,apadrinamiento,aliados,noticias,cierre</code></p>
						</td>
					</tr>
					<tr>
						<th><?php esc_html_e( 'Bloques activos en portada', 'impactopositivo' ); ?></th>
						<td>
							<?php
							$toggles = [
								'show_hero'           => 'Hero institucional',
								'show_impacto'        => 'Franja de cifras verificadas de impacto (solo visible si se llenan datos abajo)',
								'show_lineas'         => 'Bloque de 8 líneas de acción',
								'show_proyectos'      => 'Proyectos destacados',
								'show_transparencia'  => 'Cómo funciona el apoyo + Transparencia',
								'show_apadrinamiento' => 'Programa de Apadrinamiento NNA (solo visible cuando haya cupos publicados)',
								'show_aliados'        => 'Franja de aliados y cooperación (solo visible cuando haya aliados publicados)',
								'show_noticias'       => 'Noticias y crónicas (solo visible cuando haya entradas publicadas)',
								'show_cierre'         => 'Cierre de alianzas / voluntariado / donación',
							];
							foreach ( $toggles as $k => $label ) : ?>
								<label style="display:block;margin-bottom:6px;">
									<input type="checkbox" name="ip_site_options[<?php echo esc_attr( $k ); ?>]" value="1" <?php checked( $opts[ $k ], '1' ); ?>>
									<?php echo esc_html( $label ); ?>
								</label>
							<?php endforeach; ?>
						</td>
					</tr>
					<tr><th><label for="hero_kicker">Sobretítulo Hero</label></th><td><input type="text" class="regular-text" id="hero_kicker" name="ip_site_options[hero_kicker]" value="<?php echo esc_attr( $opts['hero_kicker'] ); ?>"></td></tr>
					<tr><th><label for="hero_title">Titular Hero</label></th><td><input type="text" class="large-text" id="hero_title" name="ip_site_options[hero_title]" value="<?php echo esc_attr( $opts['hero_title'] ); ?>"></td></tr>
					<tr><th><label for="hero_subtitle">Subtítulo Hero</label></th><td><textarea class="large-text" rows="3" id="hero_subtitle" name="ip_site_options[hero_subtitle]"><?php echo esc_textarea( $opts['hero_subtitle'] ); ?></textarea></td></tr>
					<tr>
						<th><label for="hero_image_url">Fotografía principal Hero</label></th>
						<td>
							<div class="ip-media-row">
								<input type="url" id="hero_image_url" name="ip_site_options[hero_image_url]" value="<?php echo esc_url( $opts['hero_image_url'] ); ?>" placeholder="Dejar vacío para usar la fotografía base del tema">
								<button type="button" class="button ip-media-pick" data-target="hero_image_url" data-type="image"><?php esc_html_e( 'Elegir imagen', 'impactopositivo' ); ?></button>
							</div>
						</td>
					</tr>
					<tr><th><label for="hero_cta_primary">Botón principal Hero</label></th><td><input type="text" class="regular-text" id="hero_cta_primary" name="ip_site_options[hero_cta_primary]" value="<?php echo esc_attr( $opts['hero_cta_primary'] ); ?>"></td></tr>
					<tr><th><label for="hero_cta_secondary">Botón secundario Hero</label></th><td><input type="text" class="regular-text" id="hero_cta_secondary" name="ip_site_options[hero_cta_secondary]" value="<?php echo esc_attr( $opts['hero_cta_secondary'] ); ?>"></td></tr>
				</table>

				<hr>
				<h2><?php esc_html_e( 'Cifras verificadas de impacto (opcional)', 'impactopositivo' ); ?></h2>
				<div class="ip-admin-note">
					<?php esc_html_e( 'Esta franja permanece oculta en la portada hasta que ingreses al menos un indicador real y verificable (valor + etiqueta).', 'impactopositivo' ); ?>
				</div>
				<table class="form-table" role="presentation">
					<tr>
						<th><label for="impact_year"><?php esc_html_e( 'Período o año de referencia', 'impactopositivo' ); ?></label></th>
						<td><input type="text" class="regular-text" id="impact_year" name="ip_site_options[impact_year]" value="<?php echo esc_attr( $opts['impact_year'] ); ?>" placeholder="Ej. 2025–2026"></td>
					</tr>
					<tr>
						<th><?php esc_html_e( 'Indicadores clave (hasta 4)', 'impactopositivo' ); ?></th>
						<td>
							<div class="ip-stat-grid">
								<?php for ( $i = 1; $i <= 4; $i++ ) : ?>
									<div class="ip-stat-card">
										<strong><?php echo esc_html( sprintf( 'Indicador %d', $i ) ); ?></strong>
										<input type="text" name="ip_site_options[impact_stat_<?php echo (int) $i; ?>_val]" value="<?php echo esc_attr( $opts[ 'impact_stat_' . $i . '_val' ] ); ?>" placeholder="Ej. 1,240 o 8">
										<input type="text" name="ip_site_options[impact_stat_<?php echo (int) $i; ?>_label]" value="<?php echo esc_attr( $opts[ 'impact_stat_' . $i . '_label' ] ); ?>" placeholder="Ej. Personas acompañadas en territorio">
									</div>
								<?php endfor; ?>
							</div>
						</td>
					</tr>
					<tr>
						<th><label for="impact_source_note"><?php esc_html_e( 'Nota metodológica / fuente (opcional)', 'impactopositivo' ); ?></label></th>
						<td><textarea class="large-text" rows="2" id="impact_source_note" name="ip_site_options[impact_source_note]" placeholder="Ej. Datos consolidados del informe anual de gestión 2026."><?php echo esc_textarea( $opts['impact_source_note'] ); ?></textarea></td>
					</tr>
				</table>
			</div>

			<!-- TAB 2: NOSOTROS Y MARCO LEGAL -->
			<div id="tab-nosotros" class="ip-tab-panel">
				<h2><?php esc_html_e( 'Propósito, Misión, Visión y Valores', 'impactopositivo' ); ?></h2>
				<table class="form-table" role="presentation">
					<tr><th><label for="nosotros_intro">Introducción institucional</label></th><td><textarea class="large-text" rows="3" id="nosotros_intro" name="ip_site_options[nosotros_intro]"><?php echo esc_textarea( $opts['nosotros_intro'] ); ?></textarea></td></tr>
					<tr><th><label for="mision_draft">Misión</label></th><td><textarea class="large-text" rows="3" id="mision_draft" name="ip_site_options[mision_draft]"><?php echo esc_textarea( $opts['mision_draft'] ); ?></textarea></td></tr>
					<tr><th><label for="vision_draft">Visión</label></th><td><textarea class="large-text" rows="3" id="vision_draft" name="ip_site_options[vision_draft]"><?php echo esc_textarea( $opts['vision_draft'] ); ?></textarea></td></tr>
					<tr><th><label for="valores_draft">Principios y valores (una línea: Título | Descripción)</label></th><td><textarea class="large-text" rows="6" id="valores_draft" name="ip_site_options[valores_draft]"><?php echo esc_textarea( $opts['valores_draft'] ); ?></textarea></td></tr>
				</table>

				<hr>
				<h2><?php esc_html_e( 'Ficha de Personería Jurídica y Cumplimiento (para Transparencia y Privacidad)', 'impactopositivo' ); ?></h2>
				<div class="ip-admin-note">
					<?php esc_html_e( 'Cada dato que completes aparecerá automáticamente en la ficha de identidad legal en Transparencia y en la política de privacidad (LOPDP). Los campos vacíos se omiten limpiamente.', 'impactopositivo' ); ?>
				</div>
				<table class="form-table" role="presentation">
					<tr><th><label for="legal_ruc">RUC institucional</label></th><td><input type="text" class="regular-text" id="legal_ruc" name="ip_site_options[legal_ruc]" value="<?php echo esc_attr( $opts['legal_ruc'] ); ?>" placeholder="Ej. 0990000000001"></td></tr>
					<tr><th><label for="legal_agreement">Acuerdo Ministerial / Registro SUIOS</label></th><td><input type="text" class="large-text" id="legal_agreement" name="ip_site_options[legal_agreement]" value="<?php echo esc_attr( $opts['legal_agreement'] ); ?>" placeholder="Ej. Acuerdo Ministerial Nro. ... · Registro SUIOS ..."></td></tr>
					<tr><th><label for="legal_registry">Registro legal adicional (opcional)</label></th><td><input type="text" class="large-text" id="legal_registry" name="ip_site_options[legal_registry]" value="<?php echo esc_attr( $opts['legal_registry'] ); ?>"></td></tr>
					<tr><th><label for="legal_founded_year">Año de constitución</label></th><td><input type="text" class="small-text" id="legal_founded_year" name="ip_site_options[legal_founded_year]" value="<?php echo esc_attr( $opts['legal_founded_year'] ); ?>" placeholder="2024"></td></tr>
					<tr><th><label for="legal_rep">Representación legal</label></th><td><input type="text" class="regular-text" id="legal_rep" name="ip_site_options[legal_rep]" value="<?php echo esc_attr( $opts['legal_rep'] ); ?>"></td></tr>
					<tr><th><label for="legal_tax_note">Nota sobre certificados de donación / régimen tributario</label></th><td><textarea class="large-text" rows="2" id="legal_tax_note" name="ip_site_options[legal_tax_note]" placeholder="Ej. Emitimos comprobante de recepción de donación a solicitud de personas naturales y empresas."><?php echo esc_textarea( $opts['legal_tax_note'] ); ?></textarea></td></tr>
				</table>
			</div>

			<!-- TAB 3: CONTACTO Y REDES -->
			<div id="tab-contacto" class="ip-tab-panel">
				<h2><?php esc_html_e( 'Identidad, Contacto Oficial y Redes Sociales', 'impactopositivo' ); ?></h2>
				<table class="form-table" role="presentation">
					<tr><th><label for="org_name">Nombre de la organización</label></th><td><input type="text" class="regular-text" id="org_name" name="ip_site_options[org_name]" value="<?php echo esc_attr( $opts['org_name'] ); ?>"></td></tr>
					<tr><th><label for="org_city">Ciudad / País</label></th><td><input type="text" class="regular-text" id="org_city" name="ip_site_options[org_city]" value="<?php echo esc_attr( $opts['org_city'] ); ?>"></td></tr>
					<tr><th><label for="contact_email">Correo oficial</label></th><td><input type="email" class="regular-text" id="contact_email" name="ip_site_options[contact_email]" value="<?php echo esc_attr( $opts['contact_email'] ); ?>" placeholder="contacto@impactopositivoecuador.com"></td></tr>
					<tr><th><label for="safeguarding_email">Correo de privacidad y salvaguarda (opcional)</label></th><td><input type="email" class="regular-text" id="safeguarding_email" name="ip_site_options[safeguarding_email]" value="<?php echo esc_attr( $opts['safeguarding_email'] ); ?>" placeholder="proteccion@impactopositivoecuador.com"></td></tr>
					<tr><th><label for="contact_phone">Teléfono / WhatsApp institucional (opcional)</label></th><td><input type="text" class="regular-text" id="contact_phone" name="ip_site_options[contact_phone]" value="<?php echo esc_attr( $opts['contact_phone'] ); ?>"></td></tr>
					<tr><th><label for="contact_address">Domicilio / dirección física (opcional)</label></th><td><input type="text" class="large-text" id="contact_address" name="ip_site_options[contact_address]" value="<?php echo esc_attr( $opts['contact_address'] ); ?>"></td></tr>
					<tr><th><label for="footer_summary">Descripción breve en pie de página</label></th><td><textarea class="large-text" rows="2" id="footer_summary" name="ip_site_options[footer_summary]"><?php echo esc_textarea( $opts['footer_summary'] ); ?></textarea></td></tr>
					<tr><th><label for="social_linkedin">LinkedIn (URL completa)</label></th><td><input type="url" class="large-text" id="social_linkedin" name="ip_site_options[social_linkedin]" value="<?php echo esc_url( $opts['social_linkedin'] ); ?>"></td></tr>
					<tr><th><label for="social_youtube">YouTube (URL completa)</label></th><td><input type="url" class="large-text" id="social_youtube" name="ip_site_options[social_youtube]" value="<?php echo esc_url( $opts['social_youtube'] ); ?>"></td></tr>
					<tr><th><label for="social_instagram">Instagram (URL completa)</label></th><td><input type="url" class="large-text" id="social_instagram" name="ip_site_options[social_instagram]" value="<?php echo esc_url( $opts['social_instagram'] ); ?>"></td></tr>
					<tr><th><label for="social_facebook">Facebook (URL completa)</label></th><td><input type="url" class="large-text" id="social_facebook" name="ip_site_options[social_facebook]" value="<?php echo esc_url( $opts['social_facebook'] ); ?>"></td></tr>
					<tr><th><label for="social_x">X / Twitter (opcional)</label></th><td><input type="url" class="large-text" id="social_x" name="ip_site_options[social_x]" value="<?php echo esc_url( $opts['social_x'] ); ?>"></td></tr>
				</table>
			</div>

			<!-- TAB 4: DONACIONES Y PASARELAS -->
			<div id="tab-donaciones" class="ip-tab-panel">
				<h2><?php esc_html_e( 'Donaciones, Comprobantes y Pasarelas de Pago', 'impactopositivo' ); ?></h2>
				<div class="ip-admin-note">
					<?php esc_html_e( 'Las opciones de pasarela en línea solo aparecen al público cuando ingresas una URL activa. Los montos y cuentas vacíos se omiten automáticamente.', 'impactopositivo' ); ?>
				</div>
				<table class="form-table" role="presentation">
					<tr><th><label for="donate_amounts">Montos sugeridos (USD, separados por coma)</label></th><td><input type="text" class="regular-text" id="donate_amounts" name="ip_site_options[donate_amounts]" value="<?php echo esc_attr( $opts['donate_amounts'] ); ?>"></td></tr>
					<tr>
						<th><label for="donate_impact_anchors">Equivalencias de impacto por monto (opcional)</label></th>
						<td>
							<textarea class="large-text" rows="4" id="donate_impact_anchors" name="ip_site_options[donate_impact_anchors]" placeholder="15 | Materiales didácticos para un taller comunitario&#10;30 | Acompañamiento mensual de un estudiante&#10;60 | Insumos para una jornada de salud preventiva"><?php echo esc_textarea( $opts['donate_impact_anchors'] ); ?></textarea>
							<p class="description"><?php esc_html_e( 'Formato: Monto | Descripción (una por línea). Al seleccionar un monto en el modal, el donante verá automáticamente su impacto equivalente.', 'impactopositivo' ); ?></p>
						</td>
					</tr>
					<tr><th><label for="donate_bank_info">Datos para transferencia bancaria Ecuador</label></th><td><textarea class="large-text" rows="4" id="donate_bank_info" name="ip_site_options[donate_bank_info]" placeholder="Banco: ...&#10;Tipo y número de cuenta: ...&#10;Titular: Asociación Impacto Positivo&#10;RUC: ..."><?php echo esc_textarea( $opts['donate_bank_info'] ); ?></textarea></td></tr>
					<tr><th><label for="donate_fee_note">Nota informativa sobre comisiones y transparencia</label></th><td><textarea class="large-text" rows="2" id="donate_fee_note" name="ip_site_options[donate_fee_note]"><?php echo esc_textarea( $opts['donate_fee_note'] ); ?></textarea></td></tr>
					<tr>
						<th><label for="donate_whatsapp_receipt">WhatsApp para recepción de comprobantes (opcional)</label></th>
						<td>
							<input type="text" class="regular-text" id="donate_whatsapp_receipt" name="ip_site_options[donate_whatsapp_receipt]" value="<?php echo esc_attr( $opts['donate_whatsapp_receipt'] ); ?>" placeholder="+593990000000 o https://wa.me/593...">
							<p class="description"><?php esc_html_e( 'Si se completa, tras registrar una donación se mostrará un botón directo para enviar el comprobante con el código de referencia.', 'impactopositivo' ); ?></p>
						</td>
					</tr>
					<tr>
						<th><label for="donate_notify_email">Correo de alertas internas de donaciones (opcional)</label></th>
						<td>
							<input type="email" class="regular-text" id="donate_notify_email" name="ip_site_options[donate_notify_email]" value="<?php echo esc_attr( $opts['donate_notify_email'] ); ?>" placeholder="Si se deja vacío usa el Correo oficial">
						</td>
					</tr>
					<tr>
						<th><label for="gateway_local_provider">Pasarela local Ecuador</label></th>
						<td>
							<select id="gateway_local_provider" name="ip_site_options[gateway_local_provider]">
								<option value="pendiente" <?php selected( $opts['gateway_local_provider'], 'pendiente' ); ?>>Inactiva (oculta en el sitio)</option>
								<option value="payphone" <?php selected( $opts['gateway_local_provider'], 'payphone' ); ?>>PayPhone</option>
								<option value="datafast" <?php selected( $opts['gateway_local_provider'], 'datafast' ); ?>>Datafast</option>
								<option value="kushki" <?php selected( $opts['gateway_local_provider'], 'kushki' ); ?>>Kushki</option>
								<option value="placetopay" <?php selected( $opts['gateway_local_provider'], 'placetopay' ); ?>>PlacetoPay</option>
							</select>
							<input type="url" class="regular-text" name="ip_site_options[gateway_local_url]" value="<?php echo esc_url( $opts['gateway_local_url'] ); ?>" placeholder="URL activa de checkout / enlace de pago">
						</td>
					</tr>
					<tr>
						<th><label for="gateway_intl_provider">Pasarela internacional</label></th>
						<td>
							<select id="gateway_intl_provider" name="ip_site_options[gateway_intl_provider]">
								<option value="pendiente" <?php selected( $opts['gateway_intl_provider'], 'pendiente' ); ?>>Inactiva (oculta en el sitio)</option>
								<option value="paypal" <?php selected( $opts['gateway_intl_provider'], 'paypal' ); ?>>PayPal</option>
								<option value="stripe" <?php selected( $opts['gateway_intl_provider'], 'stripe' ); ?>>Stripe (vía aliado fiscal)</option>
								<option value="wise" <?php selected( $opts['gateway_intl_provider'], 'wise' ); ?>>Transferencia internacional / Wise</option>
							</select>
							<input type="url" class="regular-text" name="ip_site_options[gateway_intl_url]" value="<?php echo esc_url( $opts['gateway_intl_url'] ); ?>" placeholder="URL activa de donación internacional">
						</td>
					</tr>
				</table>
			</div>

			<!-- TAB 5: COOPERACIÓN Y DOSSIER -->
			<div id="tab-cooperacion" class="ip-tab-panel">
				<h2><?php esc_html_e( 'Cooperación Internacional, Embajadas y Debida Diligencia', 'impactopositivo' ); ?></h2>
				<div class="ip-admin-note">
					<?php esc_html_e( 'El bloque de cooperación internacional y descarga de Dossier Institucional se activa automáticamente en Donar y Transparencia en cuanto subas al menos un archivo o completes los datos.', 'impactopositivo' ); ?>
				</div>
				<table class="form-table" role="presentation">
					<tr>
						<th><label for="coop_email">Correo de cooperación y alianzas (opcional)</label></th>
						<td><input type="email" class="regular-text" id="coop_email" name="ip_site_options[coop_email]" value="<?php echo esc_attr( $opts['coop_email'] ); ?>" placeholder="alianzas@impactopositivoecuador.com"></td>
					</tr>
					<tr>
						<th><label for="dossier_pdf_es">Dossier institucional PDF (Español)</label></th>
						<td>
							<div class="ip-media-row">
								<input type="url" id="dossier_pdf_es" name="ip_site_options[dossier_pdf_es]" value="<?php echo esc_url( $opts['dossier_pdf_es'] ); ?>" placeholder="https://...">
								<button type="button" class="button ip-media-pick" data-target="dossier_pdf_es" data-type="application/pdf"><?php esc_html_e( 'Subir / elegir PDF', 'impactopositivo' ); ?></button>
							</div>
						</td>
					</tr>
					<tr>
						<th><label for="dossier_pdf_en">Institutional Profile / Capability Statement PDF (English)</label></th>
						<td>
							<div class="ip-media-row">
								<input type="url" id="dossier_pdf_en" name="ip_site_options[dossier_pdf_en]" value="<?php echo esc_url( $opts['dossier_pdf_en'] ); ?>" placeholder="https://...">
								<button type="button" class="button ip-media-pick" data-target="dossier_pdf_en" data-type="application/pdf"><?php esc_html_e( 'Subir / elegir PDF', 'impactopositivo' ); ?></button>
							</div>
						</td>
					</tr>
					<tr>
						<th><label for="swift_bank_info">Datos para transferencias internacionales (SWIFT / IBAN)</label></th>
						<td><textarea class="large-text" rows="4" id="swift_bank_info" name="ip_site_options[swift_bank_info]" placeholder="Bank: ...&#10;SWIFT/BIC: ...&#10;Account: ...&#10;Beneficiary: Asociación Impacto Positivo"><?php echo esc_textarea( $opts['swift_bank_info'] ); ?></textarea></td>
					</tr>
					<tr>
						<th><label for="fiscal_sponsor_note">Patrocinio fiscal internacional / 501(c)(3) / equivalencia (opcional)</label></th>
						<td><textarea class="large-text" rows="2" id="fiscal_sponsor_note" name="ip_site_options[fiscal_sponsor_note]" placeholder="Ej. Canal habilitado para donantes en EE. UU. o Europa mediante patrocinio fiscal aliado."><?php echo esc_textarea( $opts['fiscal_sponsor_note'] ); ?></textarea></td>
					</tr>
				</table>
			</div>

			<!-- TAB 6: ALMACENAMIENTO Y SEGURIDAD -->
			<div id="tab-seguridad" class="ip-tab-panel">
				<h2><?php esc_html_e( 'Almacenamiento Externo (CDN) y Protección Antispam', 'impactopositivo' ); ?></h2>
				<table class="form-table" role="presentation">
					<tr>
						<th><label for="cdn_base_url">URL base de Almacenamiento Externo / CDN (opcional)</label></th>
						<td>
							<input type="url" class="large-text" id="cdn_base_url" name="ip_site_options[cdn_base_url]" value="<?php echo esc_url( $opts['cdn_base_url'] ); ?>" placeholder="https://archivos.impactopositivoecuador.com">
							<p class="description"><?php esc_html_e( 'Compatible con Cloudflare R2, Internet Archive o Backblaze B2.', 'impactopositivo' ); ?></p>
						</td>
					</tr>
					<tr>
						<th><label for="turnstile_site_key">Cloudflare Turnstile — Site Key (opcional)</label></th>
						<td>
							<input type="text" class="regular-text" id="turnstile_site_key" name="ip_site_options[turnstile_site_key]" value="<?php echo esc_attr( $opts['turnstile_site_key'] ); ?>">
							<p class="description"><?php esc_html_e( 'Protección antispam gratuita y respetuosa de la privacidad. Si se dejan ambas llaves vacías, el sitio usa la protección antispam integrada sin captcha.', 'impactopositivo' ); ?></p>
						</td>
					</tr>
					<tr>
						<th><label for="turnstile_secret_key">Cloudflare Turnstile — Secret Key (opcional)</label></th>
						<td><input type="password" class="regular-text" id="turnstile_secret_key" name="ip_site_options[turnstile_secret_key]" value="<?php echo esc_attr( $opts['turnstile_secret_key'] ); ?>" autocomplete="off"></td>
					</tr>
				</table>
			</div>

			<?php submit_button( __( 'Guardar configuración de Impacto Positivo', 'impactopositivo' ) ); ?>
		</form>
	</div>

	<script>
	(function () {
		var tabs   = document.querySelectorAll('.ip-admin-tabs .nav-tab');
		var panels = document.querySelectorAll('.ip-tab-panel');
		function activate(id) {
			tabs.forEach(function (t) { t.classList.toggle('nav-tab-active', t.getAttribute('data-tab') === id); });
			panels.forEach(function (p) { p.classList.toggle('is-active', p.id === id); });
		}
		tabs.forEach(function (t) {
			t.addEventListener('click', function (e) {
				e.preventDefault();
				var id = t.getAttribute('data-tab');
				activate(id);
				try { sessionStorage.setItem('ip_admin_active_tab', id); } catch (err) {}
			});
		});
		try {
			var saved = sessionStorage.getItem('ip_admin_active_tab');
			if (saved && document.getElementById(saved)) activate(saved);
		} catch (err) {}
	})();
	</script>
	<?php
}
