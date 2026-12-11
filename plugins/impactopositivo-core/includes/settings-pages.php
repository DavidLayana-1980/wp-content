<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Valores predeterminados editables desde WordPress.
 * Los textos institucionales marcados como [BORRADOR] quedan sujetos a validación.
 */
function ip_core_get_default_options() {
	return [
		// Identidad y contacto (sin datos inventados ni restos heredados).
		'org_name'            => 'Asociación Impacto Positivo',
		'org_country'         => 'Ecuador',
		'org_city'            => 'Ecuador (ciudad pendiente de confirmar)',
		'contact_email'       => '',
		'contact_phone'       => '',
		'contact_address'     => '',
		'legal_registry'      => '[Pendiente de completar: RUC / Acuerdo Ministerial / Registro legal]',
		'footer_summary'      => 'Organización sin fines de lucro orientada a impulsar procesos participativos de desarrollo social, bienestar y sostenibilidad junto con comunidades en Ecuador. [Borrador editable]',

		// Redes sociales (vacías hasta que la organización proporcione sus cuentas reales).
		'social_linkedin'     => '',
		'social_youtube'      => '',
		'social_instagram'    => '',
		'social_facebook'     => '',
		'social_x'            => '',

		// Portada: orden, visibilidad y textos editables.
		'home_sections_order' => 'hero,lineas,proyectos,transparencia,apadrinamiento,noticias,cierre',
		'show_hero'           => '1',
		'show_lineas'         => '1',
		'show_proyectos'      => '1',
		'show_transparencia'  => '1',
		'show_apadrinamiento' => '1',
		'show_noticias'       => '1',
		'show_cierre'         => '1',
		'hero_kicker'         => 'Asociación Impacto Positivo · Ecuador',
		'hero_title'          => 'Impulsamos iniciativas comunitarias con propósito, cercanía y rendición de cuentas.',
		'hero_subtitle'       => 'Articulamos proyectos participativos en ocho líneas de acción junto con comunidades, profesionales aliados y donantes en Ecuador y el exterior. [Texto borrador editable desde WordPress]',
		'hero_image_url'      => '',
		'hero_cta_primary'    => 'Explorar proyectos',
		'hero_cta_secondary'  => 'Cómo apoyar',
		'step_1_title'        => 'Elige cómo aportar',
		'step_1_desc'         => 'Puedes respaldar la labor general de la asociación, una línea de acción específica, un proyecto o el programa de acompañamiento.',
		'step_2_title'        => 'Proceso claro y verificable',
		'step_2_desc'         => 'Informamos previamente los medios de aporte disponibles, sus posibles costos bancarios o de pasarela y el comprobante correspondiente.',
		'step_3_title'        => 'Seguimiento y rendición de cuentas',
		'step_3_desc'         => 'Publicamos avances de ejecución, crónicas de campo e informes descargables en nuestra sección de Transparencia.',

		// Nosotros — Borradores editables coherentes con las 8 líneas (pendientes de validación).
		'nosotros_intro'      => '[Borrador editable] Asociación Impacto Positivo trabaja desde un enfoque participativo y de derechos, articulando capacidades locales y alianzas técnicas para fortalecer el bienestar integral en territorio.',
		'mision_draft'        => '[BORRADOR PENDIENTE DE VALIDACIÓN] Promover el desarrollo integral, la inclusión y la resiliencia de comunidades en Ecuador mediante proyectos participativos de educación, salud, economía solidaria, sostenibilidad ambiental, derechos, liderazgo comunitario, deporte e igualdad de género, con gestión ética y transparente.',
		'vision_draft'        => '[BORRADOR PENDIENTE DE VALIDACIÓN] Ser una organización de referencia por su trabajo colaborativo con comunidades, su rigor técnico y su rendición de cuentas abierta, contribuyendo a territorios más justos, saludables, diversos y sostenibles.',
		'valores_draft'       => "Dignidad y Derechos | Reconocemos a cada persona como titular de derechos y protagonista de su propio desarrollo.\nTransparencia y Rendición de Cuentas | Informamos con claridad sobre nuestra gestión, alcances, aprendizajes y uso de recursos.\nParticipación y Corresponsabilidad | Construimos soluciones junto con las organizaciones locales y sus liderazgos.\nInclusión e Igualdad | Promovemos entornos libres de discriminación, respetuosos de la diversidad y con enfoque de género.\nSostenibilidad | Impulsamos procesos duraderos que cuidan los medios de vida y los ecosistemas locales.",

		// Donaciones y pasarelas (sin afirmar 100% ni 0% comisiones).
		'donate_amounts'          => '15,30,60,100',
		'donate_currency'         => 'USD',
		'donate_bank_info'        => '[Pendiente de definir por la organización: Banco, tipo y número de cuenta institucional, titular y correo de comprobantes]',
		'donate_fee_note'         => 'Las transferencias y pasarelas de pago pueden aplicar comisiones bancarias o de procesamiento según el medio elegido y el país de origen. Los detalles exactos se confirmarán al activar cada proveedor.',
		'gateway_local_provider'  => 'pendiente',
		'gateway_local_url'       => '',
		'gateway_intl_provider'   => 'pendiente',
		'gateway_intl_url'        => '',

		// Almacenamiento externo / CDN gratuito o software libre.
		'cdn_provider_label'      => 'Cloudflare R2 / Internet Archive / Biblioteca local WP',
		'cdn_base_url'            => '',
	];
}

/**
 * Lista blanca explícita de opciones textuales traducibles en Polylang.
 * Nunca se traducen claves técnicas (orden de bloques, montos, URLs, correos o selectores).
 */
function ip_core_get_translatable_option_keys() {
	return [
		'org_name', 'org_city', 'legal_registry', 'footer_summary',
		'hero_kicker', 'hero_title', 'hero_subtitle', 'hero_cta_primary', 'hero_cta_secondary',
		'step_1_title', 'step_1_desc', 'step_2_title', 'step_2_desc', 'step_3_title', 'step_3_desc',
		'nosotros_intro', 'mision_draft', 'vision_draft', 'valores_draft',
		'donate_bank_info', 'donate_fee_note',
	];
}

function ip_core_get_option( $key, $default = '' ) {
	$defaults = ip_core_get_default_options();
	$saved    = get_option( 'ip_site_options', [] );
	$val      = isset( $saved[ $key ] ) && '' !== $saved[ $key ] ? $saved[ $key ] : ( $defaults[ $key ] ?? $default );

	if ( ! is_string( $val ) || '' === $val ) {
		return $val;
	}

	// Solo pasar por Polylang las opciones textuales declaradas como traducibles.
	if ( in_array( $key, ip_core_get_translatable_option_keys(), true ) ) {
		$active_lang = function_exists( 'ip_core_current_lang' ) ? ip_core_current_lang() : 'es';

		if ( function_exists( 'pll__' ) ) {
			$translated = pll__( $val );
			if ( is_string( $translated ) && '' !== $translated && $translated !== $val ) {
				return $translated;
			}
		}

		// Si estamos en inglés y el valor sigue siendo el borrador predeterminado sin traducción guardada en Polylang,
		// servir el borrador base en inglés para evitar textos duros en español en /en/.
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

function ip_core_sanitize_options( $input ) {
	$defaults = ip_core_get_default_options();
	$clean    = [];
	foreach ( $defaults as $key => $default ) {
		if ( str_starts_with( $key, 'show_' ) ) {
			$clean[ $key ] = ! empty( $input[ $key ] ) ? '1' : '0';
		} elseif ( str_starts_with( $key, 'social_' ) || str_ends_with( $key, '_url' ) ) {
			$clean[ $key ] = isset( $input[ $key ] ) ? esc_url_raw( $input[ $key ] ) : '';
		} elseif ( 'contact_email' === $key ) {
			$clean[ $key ] = isset( $input[ $key ] ) ? sanitize_email( $input[ $key ] ) : '';
		} elseif ( in_array( $key, [ 'footer_summary', 'hero_subtitle', 'step_1_desc', 'step_2_desc', 'step_3_desc', 'nosotros_intro', 'mision_draft', 'vision_draft', 'valores_draft', 'donate_bank_info', 'donate_fee_note' ], true ) ) {
			$clean[ $key ] = isset( $input[ $key ] ) ? sanitize_textarea_field( $input[ $key ] ) : '';
		} else {
			$clean[ $key ] = isset( $input[ $key ] ) ? sanitize_text_field( $input[ $key ] ) : '';
		}
	}
	return $clean;
}

function ip_core_render_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$opts = wp_parse_args( get_option( 'ip_site_options', [] ), ip_core_get_default_options() );
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Panel de Configuración — Asociación Impacto Positivo', 'impactopositivo' ); ?></h1>
		<p><?php esc_html_e( 'Administra desde aquí la portada, borradores institucionales, redes sociales, donaciones y almacenamiento externo sin editar código. Con Polylang activo, todos los textos aparecerán también en Idiomas → Traducciones de cadenas.', 'impactopositivo' ); ?></p>

		<form method="post" action="options.php">
			<?php settings_fields( 'ip_settings_group' ); ?>

			<h2>1. Portada: orden, visibilidad y textos principales</h2>
			<table class="form-table" role="presentation">
				<tr>
					<th><label for="home_sections_order">Orden de secciones</label></th>
					<td>
						<input type="text" class="large-text" id="home_sections_order" name="ip_site_options[home_sections_order]" value="<?php echo esc_attr( $opts['home_sections_order'] ); ?>">
						<p class="description">Claves válidas separadas por coma: <code>hero,lineas,proyectos,transparencia,apadrinamiento,noticias,cierre</code></p>
					</td>
				</tr>
				<tr>
					<th>Bloques visibles</th>
					<td>
						<?php
						$toggles = [
							'show_hero'           => 'Hero institucional',
							'show_lineas'         => 'Bloque de 8 líneas de acción',
							'show_proyectos'      => 'Proyectos destacados',
							'show_transparencia'  => 'Cómo funciona el apoyo + Transparencia',
							'show_apadrinamiento' => 'Programa de Apadrinamiento NNA (condicional)',
							'show_noticias'       => 'Noticias y crónicas',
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
				<tr><th><label for="hero_image_url">URL fotografía principal Hero</label></th><td><input type="url" class="large-text" id="hero_image_url" name="ip_site_options[hero_image_url]" value="<?php echo esc_url( $opts['hero_image_url'] ); ?>" placeholder="Dejar vacío para usar la imagen demostrativa local del tema"></td></tr>
				<tr><th><label for="hero_cta_primary">Botón principal Hero</label></th><td><input type="text" class="regular-text" id="hero_cta_primary" name="ip_site_options[hero_cta_primary]" value="<?php echo esc_attr( $opts['hero_cta_primary'] ); ?>"></td></tr>
				<tr><th><label for="hero_cta_secondary">Botón secundario Hero</label></th><td><input type="text" class="regular-text" id="hero_cta_secondary" name="ip_site_options[hero_cta_secondary]" value="<?php echo esc_attr( $opts['hero_cta_secondary'] ); ?>"></td></tr>
			</table>

			<h2>2. Nosotros: borradores editables de Misión, Visión y Valores</h2>
			<table class="form-table" role="presentation">
				<tr><th><label for="nosotros_intro">Introducción institucional</label></th><td><textarea class="large-text" rows="3" id="nosotros_intro" name="ip_site_options[nosotros_intro]"><?php echo esc_textarea( $opts['nosotros_intro'] ); ?></textarea></td></tr>
				<tr><th><label for="mision_draft">Misión (borrador)</label></th><td><textarea class="large-text" rows="3" id="mision_draft" name="ip_site_options[mision_draft]"><?php echo esc_textarea( $opts['mision_draft'] ); ?></textarea></td></tr>
				<tr><th><label for="vision_draft">Visión (borrador)</label></th><td><textarea class="large-text" rows="3" id="vision_draft" name="ip_site_options[vision_draft]"><?php echo esc_textarea( $opts['vision_draft'] ); ?></textarea></td></tr>
				<tr><th><label for="valores_draft">Valores (una línea: Título | Descripción)</label></th><td><textarea class="large-text" rows="6" id="valores_draft" name="ip_site_options[valores_draft]"><?php echo esc_textarea( $opts['valores_draft'] ); ?></textarea></td></tr>
			</table>

			<h2>3. Identidad, Contacto, Pie de Página y Redes Sociales</h2>
			<table class="form-table" role="presentation">
				<tr><th><label for="org_name">Nombre de la organización</label></th><td><input type="text" class="regular-text" id="org_name" name="ip_site_options[org_name]" value="<?php echo esc_attr( $opts['org_name'] ); ?>"></td></tr>
				<tr><th><label for="org_city">Ciudad / País</label></th><td><input type="text" class="regular-text" id="org_city" name="ip_site_options[org_city]" value="<?php echo esc_attr( $opts['org_city'] ); ?>"></td></tr>
				<tr><th><label for="contact_email">Correo oficial</label></th><td><input type="email" class="regular-text" id="contact_email" name="ip_site_options[contact_email]" value="<?php echo esc_attr( $opts['contact_email'] ); ?>" placeholder="pendiente@impactopositivo.org"></td></tr>
				<tr><th><label for="contact_phone">Teléfono / WhatsApp institucional (opcional)</label></th><td><input type="text" class="regular-text" id="contact_phone" name="ip_site_options[contact_phone]" value="<?php echo esc_attr( $opts['contact_phone'] ); ?>"></td></tr>
				<tr><th><label for="contact_address">Dirección física (opcional)</label></th><td><input type="text" class="large-text" id="contact_address" name="ip_site_options[contact_address]" value="<?php echo esc_attr( $opts['contact_address'] ); ?>"></td></tr>
				<tr><th><label for="legal_registry">Registro legal / RUC (para Transparencia)</label></th><td><input type="text" class="large-text" id="legal_registry" name="ip_site_options[legal_registry]" value="<?php echo esc_attr( $opts['legal_registry'] ); ?>"></td></tr>
				<tr><th><label for="footer_summary">Descripción breve en pie de página</label></th><td><textarea class="large-text" rows="2" id="footer_summary" name="ip_site_options[footer_summary]"><?php echo esc_textarea( $opts['footer_summary'] ); ?></textarea></td></tr>
				<tr><th><label for="social_linkedin">LinkedIn (URL completa)</label></th><td><input type="url" class="large-text" id="social_linkedin" name="ip_site_options[social_linkedin]" value="<?php echo esc_url( $opts['social_linkedin'] ); ?>"></td></tr>
				<tr><th><label for="social_youtube">YouTube (URL completa)</label></th><td><input type="url" class="large-text" id="social_youtube" name="ip_site_options[social_youtube]" value="<?php echo esc_url( $opts['social_youtube'] ); ?>"></td></tr>
				<tr><th><label for="social_instagram">Instagram (URL completa)</label></th><td><input type="url" class="large-text" id="social_instagram" name="ip_site_options[social_instagram]" value="<?php echo esc_url( $opts['social_instagram'] ); ?>"></td></tr>
				<tr><th><label for="social_facebook">Facebook (URL completa)</label></th><td><input type="url" class="large-text" id="social_facebook" name="ip_site_options[social_facebook]" value="<?php echo esc_url( $opts['social_facebook'] ); ?>"></td></tr>
				<tr><th><label for="social_x">X / Twitter (opcional)</label></th><td><input type="url" class="large-text" id="social_x" name="ip_site_options[social_x]" value="<?php echo esc_url( $opts['social_x'] ); ?>"></td></tr>
			</table>

			<h2>4. Donaciones, Pasarelas y Almacenamiento Externo / CDN</h2>
			<table class="form-table" role="presentation">
				<tr><th><label for="donate_amounts">Montos sugeridos (USD, separados por coma)</label></th><td><input type="text" class="regular-text" id="donate_amounts" name="ip_site_options[donate_amounts]" value="<?php echo esc_attr( $opts['donate_amounts'] ); ?>"></td></tr>
				<tr><th><label for="donate_bank_info">Datos para transferencia bancaria Ecuador</label></th><td><textarea class="large-text" rows="3" id="donate_bank_info" name="ip_site_options[donate_bank_info]"><?php echo esc_textarea( $opts['donate_bank_info'] ); ?></textarea></td></tr>
				<tr><th><label for="donate_fee_note">Nota informativa sobre comisiones y transparencia</label></th><td><textarea class="large-text" rows="2" id="donate_fee_note" name="ip_site_options[donate_fee_note]"><?php echo esc_textarea( $opts['donate_fee_note'] ); ?></textarea></td></tr>
				<tr>
					<th><label for="gateway_local_provider">Pasarela local Ecuador</label></th>
					<td>
						<select id="gateway_local_provider" name="ip_site_options[gateway_local_provider]">
							<option value="pendiente" <?php selected( $opts['gateway_local_provider'], 'pendiente' ); ?>>Pendiente de definir / activar</option>
							<option value="payphone" <?php selected( $opts['gateway_local_provider'], 'payphone' ); ?>>PayPhone</option>
							<option value="datafast" <?php selected( $opts['gateway_local_provider'], 'datafast' ); ?>>Datafast</option>
							<option value="kushki" <?php selected( $opts['gateway_local_provider'], 'kushki' ); ?>>Kushki</option>
							<option value="placetopay" <?php selected( $opts['gateway_local_provider'], 'placetopay' ); ?>>PlacetoPay</option>
						</select>
						<input type="url" class="regular-text" name="ip_site_options[gateway_local_url]" value="<?php echo esc_url( $opts['gateway_local_url'] ); ?>" placeholder="URL de enlace de pago o checkout (cuando esté activo)">
					</td>
				</tr>
				<tr>
					<th><label for="gateway_intl_provider">Pasarela internacional</label></th>
					<td>
						<select id="gateway_intl_provider" name="ip_site_options[gateway_intl_provider]">
							<option value="pendiente" <?php selected( $opts['gateway_intl_provider'], 'pendiente' ); ?>>Pendiente de definir / activar</option>
							<option value="paypal" <?php selected( $opts['gateway_intl_provider'], 'paypal' ); ?>>PayPal</option>
							<option value="stripe" <?php selected( $opts['gateway_intl_provider'], 'stripe' ); ?>>Stripe (vía aliado fiscal)</option>
							<option value="wise" <?php selected( $opts['gateway_intl_provider'], 'wise' ); ?>>Transferencia internacional / Wise</option>
						</select>
						<input type="url" class="regular-text" name="ip_site_options[gateway_intl_url]" value="<?php echo esc_url( $opts['gateway_intl_url'] ); ?>" placeholder="URL de enlace de donación internacional">
					</td>
				</tr>
				<tr>
					<th><label for="cdn_base_url">URL base de Almacenamiento Externo / CDN (opcional)</label></th>
					<td>
						<input type="url" class="large-text" id="cdn_base_url" name="ip_site_options[cdn_base_url]" value="<?php echo esc_url( $opts['cdn_base_url'] ); ?>" placeholder="https://archivos.impactopositivo.org">
						<p class="description">Compatible con Cloudflare R2 (10 GB gratuitos + salida sin costo), Internet Archive (software libre/abierto para biblioteca pública) o Backblaze B2 + Cloudflare.</p>
					</td>
				</tr>
			</table>

			<?php submit_button( __( 'Guardar configuración de Impacto Positivo', 'impactopositivo' ) ); ?>
		</form>
	</div>
	<?php
}
