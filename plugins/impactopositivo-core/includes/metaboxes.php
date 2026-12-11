<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Detecta si hay un plugin SEO activo para no duplicar la caja SEO nativa.
 */
function ip_core_has_external_seo_plugin() {
	return defined( 'WPSEO_VERSION' )
		|| defined( 'RANK_MATH_VERSION' )
		|| defined( 'THE_SEO_FRAMEWORK_VERSION' );
}

/**
 * Carga la Biblioteca de Medios de WordPress y un selector simple de archivos
 * para que el equipo pueda subir PDFs e imágenes con un clic sin pegar URLs manualmente.
 */
function ip_core_enqueue_admin_media( $hook ) {
	$allowed_hooks = [ 'post.php', 'post-new.php', 'toplevel_page_ip-settings' ];
	if ( ! in_array( $hook, $allowed_hooks, true ) ) {
		return;
	}
	wp_enqueue_media();
}
add_action( 'admin_enqueue_scripts', 'ip_core_enqueue_admin_media' );

function ip_core_admin_media_picker_script() {
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $screen ) {
		return;
	}
	$allowed_bases = [ 'post', 'toplevel_page_ip-settings' ];
	if ( ! in_array( $screen->base, $allowed_bases, true ) ) {
		return;
	}
	?>
	<script>
	(function ($) {
		if (typeof wp === 'undefined' || !wp.media) return;
		$(document).on('click', '.ip-media-pick', function (e) {
			e.preventDefault();
			var btn    = $(this);
			var target = $('#' + btn.data('target'));
			var mode   = btn.data('mode') || 'replace';
			var type   = btn.data('type') || '';
			var frame  = wp.media({
				title: btn.data('title') || 'Seleccionar o subir archivo',
				button: { text: 'Usar este archivo' },
				multiple: false,
				library: type ? { type: type } : undefined
			});
			frame.on('select', function () {
				var att = frame.state().get('selection').first().toJSON();
				if (!att || !att.url || !target.length) return;
				if (mode === 'append-line') {
					var cur = target.val().trim();
					target.val(cur ? (cur + '\n' + att.url) : att.url);
				} else if (mode === 'append-titled') {
					var curT  = target.val().trim();
					var title = att.title || 'Documento';
					var line  = title + ' | ' + att.url;
					target.val(curT ? (curT + '\n' + line) : line);
				} else {
					target.val(att.url);
				}
			});
			frame.open();
		});
	})(jQuery);
	</script>
	<?php
}
add_action( 'admin_footer', 'ip_core_admin_media_picker_script' );

/**
 * Catálogo oficial de los 17 Objetivos de Desarrollo Sostenible (Agenda 2030 ONU).
 */
function ip_core_get_ods_catalog() {
	return [
		1  => 'Fin de la pobreza',
		2  => 'Hambre cero',
		3  => 'Salud y bienestar',
		4  => 'Educación de calidad',
		5  => 'Igualdad de género',
		6  => 'Agua limpia y saneamiento',
		7  => 'Energía asequible y no contaminante',
		8  => 'Trabajo decente y crecimiento económico',
		9  => 'Industria, innovación e infraestructura',
		10 => 'Reducción de las desigualdades',
		11 => 'Ciudades y comunidades sostenibles',
		12 => 'Producción y consumo responsables',
		13 => 'Acción por el clima',
		14 => 'Vida submarina',
		15 => 'Vida de ecosistemas terrestres',
		16 => 'Paz, justicia e instituciones sólidas',
		17 => 'Alianzas para lograr los objetivos',
	];
}

/**
 * Registro de Metaboxes nativos (sin dependencias de pago).
 */
function ip_core_add_meta_boxes() {
	add_meta_box(
		'ip_proyecto_meta',
		__( 'Ficha Técnica, Impacto, ODS, Mapa y Financiamiento', 'impactopositivo' ),
		'ip_core_render_proyecto_metabox',
		'proyecto',
		'normal',
		'high'
	);

	add_meta_box(
		'ip_apadrinamiento_meta',
		__( 'Datos Protegidos y Salvaguarda NNA', 'impactopositivo' ),
		'ip_core_render_apadrinamiento_metabox',
		'apadrinamiento',
		'normal',
		'high'
	);

	add_meta_box(
		'ip_campana_meta',
		__( 'Configuración de Campaña de Recaudación', 'impactopositivo' ),
		'ip_core_render_campana_metabox',
		'campana',
		'normal',
		'high'
	);

	add_meta_box(
		'ip_biblioteca_meta',
		__( 'Metadatos Bibliográficos, Formatos y Venta (Libros Propios)', 'impactopositivo' ),
		'ip_core_render_biblioteca_metabox',
		'recurso_biblioteca',
		'normal',
		'high'
	);

	add_meta_box(
		'ip_transparencia_meta',
		__( 'Detalles del Documento de Transparencia', 'impactopositivo' ),
		'ip_core_render_transparencia_metabox',
		'documento_transp',
		'normal',
		'high'
	);

	add_meta_box(
		'ip_miembro_meta',
		__( 'Perfil de Gobernanza y Equipo', 'impactopositivo' ),
		'ip_core_render_miembro_metabox',
		'miembro_equipo',
		'normal',
		'high'
	);

	add_meta_box(
		'ip_aliado_meta',
		__( 'Datos de la Organización Aliada', 'impactopositivo' ),
		'ip_core_render_aliado_metabox',
		'aliado',
		'normal',
		'high'
	);

	if ( ! ip_core_has_external_seo_plugin() ) {
		$seo_screens = [ 'post', 'page', 'proyecto', 'apadrinamiento', 'recurso_biblioteca', 'campana' ];
		foreach ( $seo_screens as $screen ) {
			add_meta_box(
				'ip_seo_meta',
				__( 'SEO y Vista Previa Social (Impacto Positivo)', 'impactopositivo' ),
				'ip_core_render_seo_metabox',
				$screen,
				'normal',
				'default'
			);
		}
	}
}
add_action( 'add_meta_boxes', 'ip_core_add_meta_boxes' );

/**
 * Metabox: Proyecto.
 */
function ip_core_render_proyecto_metabox( $post ) {
	wp_nonce_field( 'ip_save_meta_action', 'ip_meta_nonce' );

	$fields = [
		'ubicacion'     => get_post_meta( $post->ID, '_ip_ubicacion', true ),
		'lat'           => get_post_meta( $post->ID, '_ip_lat', true ),
		'lng'           => get_post_meta( $post->ID, '_ip_lng', true ),
		'tipo'          => get_post_meta( $post->ID, '_ip_tipo_financiamiento', true ) ?: 'crowdfunding',
		'estado'        => get_post_meta( $post->ID, '_ip_estado_proyecto', true ) ?: 'recaudacion',
		'fecha_inicio'  => get_post_meta( $post->ID, '_ip_fecha_inicio', true ),
		'fecha_fin'     => get_post_meta( $post->ID, '_ip_fecha_fin', true ),
		'objetivo'      => get_post_meta( $post->ID, '_ip_objetivo', true ),
		'alcance'       => get_post_meta( $post->ID, '_ip_alcance', true ),
		'avances'       => get_post_meta( $post->ID, '_ip_avances', true ),
		'meta_usd'      => get_post_meta( $post->ID, '_ip_meta_usd', true ),
		'recaudado_usd' => get_post_meta( $post->ID, '_ip_recaudado_usd', true ),
		'pct_directo'   => get_post_meta( $post->ID, '_ip_pct_directo', true ),
		'aliado'        => get_post_meta( $post->ID, '_ip_aliado', true ),
		'ods'           => get_post_meta( $post->ID, '_ip_ods', true ),
		'indicadores'   => get_post_meta( $post->ID, '_ip_indicadores', true ),
		'ficha_pdf'     => get_post_meta( $post->ID, '_ip_ficha_tecnica_pdf', true ),
		'test_texto'    => get_post_meta( $post->ID, '_ip_testimonio_texto', true ),
		'test_autor'    => get_post_meta( $post->ID, '_ip_testimonio_autor', true ),
		'test_ok'       => get_post_meta( $post->ID, '_ip_testimonio_consentimiento', true ),
		'galeria'       => get_post_meta( $post->ID, '_ip_galeria_urls', true ),
		'informes'      => get_post_meta( $post->ID, '_ip_informes_urls', true ),
		'destacado'     => get_post_meta( $post->ID, '_ip_destacado_portada', true ),
		'orden_portada' => get_post_meta( $post->ID, '_ip_orden_portada', true ),
	];

	$selected_ods = array_filter( array_map( 'absint', explode( ',', (string) $fields['ods'] ) ) );
	$ods_catalog  = ip_core_get_ods_catalog();
	?>
	<style>
		.ip-meta-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; }
		.ip-meta-grid .full { grid-column: 1 / -1; }
		.ip-meta-field label { display: block; font-weight: 600; margin-bottom: 4px; }
		.ip-meta-field input[type="text"], .ip-meta-field input[type="number"], .ip-meta-field input[type="date"], .ip-meta-field input[type="url"], .ip-meta-field select, .ip-meta-field textarea { width: 100%; }
		.ip-meta-hint { color: #50575e; font-size: 12px; margin-top: 3px; }
		.ip-meta-row-flex { display: flex; gap: 8px; align-items: center; }
		.ip-meta-row-flex input { flex: 1; }
		.ip-ods-checks { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 6px; padding: 10px; background: #f6f7f7; border: 1px solid #dcdcde; border-radius: 4px; }
		.ip-ods-checks label { font-weight: 400; font-size: 12px; display: flex; gap: 6px; align-items: flex-start; margin: 0; }
		.ip-meta-divider { grid-column: 1 / -1; border-top: 1px solid #e2e4e7; padding-top: 12px; margin-top: 4px; font-weight: 700; color: #1d2327; }
	</style>
	<div class="ip-meta-grid">
		<div class="ip-meta-field">
			<label for="ip_ubicacion"><?php esc_html_e( 'Ubicación visible (cantón / provincia)', 'impactopositivo' ); ?></label>
			<input type="text" id="ip_ubicacion" name="ip_ubicacion" value="<?php echo esc_attr( $fields['ubicacion'] ); ?>" placeholder="Ej. Guayaquil, Guayas">
		</div>
		<div class="ip-meta-field">
			<label for="ip_alcance"><?php esc_html_e( 'Alcance / población participante (opcional)', 'impactopositivo' ); ?></label>
			<input type="text" id="ip_alcance" name="ip_alcance" value="<?php echo esc_attr( $fields['alcance'] ); ?>" placeholder="Ej. 180 familias (dato verificado)">
		</div>
		<div class="ip-meta-field">
			<label for="ip_lat"><?php esc_html_e( 'Latitud (para el mapa interactivo, opcional)', 'impactopositivo' ); ?></label>
			<input type="text" id="ip_lat" name="ip_lat" value="<?php echo esc_attr( $fields['lat'] ); ?>" placeholder="-2.1125">
			<p class="ip-meta-hint"><?php esc_html_e( 'Si se deja vacío, el proyecto se muestra con normalidad sin pin en el mapa.', 'impactopositivo' ); ?></p>
		</div>
		<div class="ip-meta-field">
			<label for="ip_lng"><?php esc_html_e( 'Longitud (para el mapa interactivo, opcional)', 'impactopositivo' ); ?></label>
			<input type="text" id="ip_lng" name="ip_lng" value="<?php echo esc_attr( $fields['lng'] ); ?>" placeholder="-79.9920">
		</div>
		<div class="ip-meta-field">
			<label for="ip_tipo_financiamiento"><?php esc_html_e( 'Modalidad de financiamiento', 'impactopositivo' ); ?></label>
			<select id="ip_tipo_financiamiento" name="ip_tipo_financiamiento">
				<option value="crowdfunding" <?php selected( $fields['tipo'], 'crowdfunding' ); ?>><?php esc_html_e( 'Recaudación comunitaria (Crowdfunding)', 'impactopositivo' ); ?></option>
				<option value="institucional" <?php selected( $fields['tipo'], 'institucional' ); ?>><?php esc_html_e( 'Fondos propios / institucionales', 'impactopositivo' ); ?></option>
				<option value="cooperacion" <?php selected( $fields['tipo'], 'cooperacion' ); ?>><?php esc_html_e( 'Cooperación externa / alianzas', 'impactopositivo' ); ?></option>
				<option value="mixto" <?php selected( $fields['tipo'], 'mixto' ); ?>><?php esc_html_e( 'Financiamiento mixto', 'impactopositivo' ); ?></option>
			</select>
		</div>
		<div class="ip-meta-field">
			<label for="ip_estado_proyecto"><?php esc_html_e( 'Estado del proyecto', 'impactopositivo' ); ?></label>
			<select id="ip_estado_proyecto" name="ip_estado_proyecto">
				<option value="planificacion" <?php selected( $fields['estado'], 'planificacion' ); ?>><?php esc_html_e( 'En planificación', 'impactopositivo' ); ?></option>
				<option value="recaudacion" <?php selected( $fields['estado'], 'recaudacion' ); ?>><?php esc_html_e( 'En recaudación', 'impactopositivo' ); ?></option>
				<option value="ejecucion" <?php selected( $fields['estado'], 'ejecucion' ); ?>><?php esc_html_e( 'En ejecución', 'impactopositivo' ); ?></option>
				<option value="ejecutado" <?php selected( $fields['estado'], 'ejecutado' ); ?>><?php esc_html_e( 'Ejecutado', 'impactopositivo' ); ?></option>
				<option value="pausado" <?php selected( $fields['estado'], 'pausado' ); ?>><?php esc_html_e( 'Pausado', 'impactopositivo' ); ?></option>
			</select>
		</div>
		<div class="ip-meta-field">
			<label for="ip_fecha_inicio"><?php esc_html_e( 'Fecha de inicio', 'impactopositivo' ); ?></label>
			<input type="date" id="ip_fecha_inicio" name="ip_fecha_inicio" value="<?php echo esc_attr( $fields['fecha_inicio'] ); ?>">
		</div>
		<div class="ip-meta-field">
			<label for="ip_fecha_fin"><?php esc_html_e( 'Fecha de cierre / estimada', 'impactopositivo' ); ?></label>
			<input type="date" id="ip_fecha_fin" name="ip_fecha_fin" value="<?php echo esc_attr( $fields['fecha_fin'] ); ?>">
		</div>
		<div class="ip-meta-field">
			<label for="ip_meta_usd"><?php esc_html_e( 'Meta financiera USD (opcional)', 'impactopositivo' ); ?></label>
			<input type="number" step="0.01" min="0" id="ip_meta_usd" name="ip_meta_usd" value="<?php echo esc_attr( $fields['meta_usd'] ); ?>">
		</div>
		<div class="ip-meta-field">
			<label for="ip_recaudado_usd"><?php esc_html_e( 'Monto recaudado USD (opcional)', 'impactopositivo' ); ?></label>
			<input type="number" step="0.01" min="0" id="ip_recaudado_usd" name="ip_recaudado_usd" value="<?php echo esc_attr( $fields['recaudado_usd'] ); ?>">
		</div>
		<div class="ip-meta-field">
			<label for="ip_pct_directo"><?php esc_html_e( '% asignado a ejecución directa en territorio (opcional)', 'impactopositivo' ); ?></label>
			<input type="number" step="1" min="0" max="100" id="ip_pct_directo" name="ip_pct_directo" value="<?php echo esc_attr( $fields['pct_directo'] ); ?>" placeholder="Ej. 88">
			<p class="ip-meta-hint"><?php esc_html_e( 'Se oculta en el sitio si se deja vacío.', 'impactopositivo' ); ?></p>
		</div>
		<div class="ip-meta-field">
			<label for="ip_aliado"><?php esc_html_e( 'Entidad aliada / fuente de financiamiento (opcional)', 'impactopositivo' ); ?></label>
			<input type="text" id="ip_aliado" name="ip_aliado" value="<?php echo esc_attr( $fields['aliado'] ); ?>">
		</div>

		<div class="ip-meta-field full">
			<label for="ip_objetivo"><?php esc_html_e( 'Objetivo general del proyecto', 'impactopositivo' ); ?></label>
			<textarea id="ip_objetivo" name="ip_objetivo" rows="3"><?php echo esc_textarea( $fields['objetivo'] ); ?></textarea>
		</div>

		<div class="ip-meta-divider"><?php esc_html_e( 'Agenda 2030 (ODS), Indicadores y Nota Conceptual (opcional — solo visible si se completa)', 'impactopositivo' ); ?></div>

		<div class="ip-meta-field full">
			<label><?php esc_html_e( 'Objetivos de Desarrollo Sostenible (ODS) vinculados', 'impactopositivo' ); ?></label>
			<div class="ip-ods-checks">
				<?php foreach ( $ods_catalog as $num => $ods_name ) : ?>
					<label>
						<input type="checkbox" name="ip_ods_list[]" value="<?php echo esc_attr( (string) $num ); ?>" <?php checked( in_array( $num, $selected_ods, true ) ); ?>>
						<span><strong>ODS <?php echo esc_html( (string) $num ); ?>:</strong> <?php echo esc_html( $ods_name ); ?></span>
					</label>
				<?php endforeach; ?>
			</div>
		</div>

		<div class="ip-meta-field full">
			<label for="ip_indicadores"><?php esc_html_e( 'Indicadores verificables de resultado (una línea por dato: Valor | Indicador | Fuente/Año)', 'impactopositivo' ); ?></label>
			<textarea id="ip_indicadores" name="ip_indicadores" rows="3" placeholder="180 | Familias participantes | Informe técnico 2026&#10;12 | Talleres comunitarios ejecutados | Registro de campo"><?php echo esc_textarea( $fields['indicadores'] ); ?></textarea>
		</div>

		<div class="ip-meta-field full">
			<label for="ip_ficha_tecnica_pdf"><?php esc_html_e( 'Nota conceptual / ficha técnica descargable (PDF para cooperación)', 'impactopositivo' ); ?></label>
			<div class="ip-meta-row-flex">
				<input type="url" id="ip_ficha_tecnica_pdf" name="ip_ficha_tecnica_pdf" value="<?php echo esc_url( $fields['ficha_pdf'] ); ?>" placeholder="https://...">
				<button type="button" class="button ip-media-pick" data-target="ip_ficha_tecnica_pdf" data-type="application/pdf"><?php esc_html_e( 'Subir / elegir PDF', 'impactopositivo' ); ?></button>
			</div>
		</div>

		<div class="ip-meta-field full">
			<label for="ip_avances"><?php esc_html_e( 'Avances e hitos (una línea por hito: Fecha | Descripción)', 'impactopositivo' ); ?></label>
			<textarea id="ip_avances" name="ip_avances" rows="4" placeholder="2026-02 | Diagnóstico participativo con la comunidad&#10;2026-04 | Entrega inicial de materiales"><?php echo esc_textarea( $fields['avances'] ); ?></textarea>
		</div>

		<div class="ip-meta-divider"><?php esc_html_e( 'Testimonio comunitario verificado (opcional — solo se publica si se marca consentimiento)', 'impactopositivo' ); ?></div>

		<div class="ip-meta-field full">
			<label for="ip_testimonio_texto"><?php esc_html_e( 'Cita o testimonio de participante o líder comunitario', 'impactopositivo' ); ?></label>
			<textarea id="ip_testimonio_texto" name="ip_testimonio_texto" rows="2"><?php echo esc_textarea( $fields['test_texto'] ); ?></textarea>
		</div>
		<div class="ip-meta-field">
			<label for="ip_testimonio_autor"><?php esc_html_e( 'Autoría / rol comunitario', 'impactopositivo' ); ?></label>
			<input type="text" id="ip_testimonio_autor" name="ip_testimonio_autor" value="<?php echo esc_attr( $fields['test_autor'] ); ?>" placeholder="Ej. Líder comunitaria, Guayas">
		</div>
		<div class="ip-meta-field" style="display:flex;align-items:flex-end;">
			<label style="font-weight:400;">
				<input type="checkbox" name="ip_testimonio_consentimiento" value="1" <?php checked( $fields['test_ok'], '1' ); ?>>
				<?php esc_html_e( 'Cuenta con consentimiento informado para publicación.', 'impactopositivo' ); ?>
			</label>
		</div>

		<div class="ip-meta-divider"><?php esc_html_e( 'Galería, informes y visibilidad en portada', 'impactopositivo' ); ?></div>

		<div class="ip-meta-field full">
			<label for="ip_galeria_urls"><?php esc_html_e( 'Galería de imágenes (una URL por línea)', 'impactopositivo' ); ?></label>
			<textarea id="ip_galeria_urls" name="ip_galeria_urls" rows="3" placeholder="https://..."><?php echo esc_textarea( $fields['galeria'] ); ?></textarea>
			<p class="ip-meta-hint">
				<button type="button" class="button button-small ip-media-pick" data-target="ip_galeria_urls" data-mode="append-line" data-type="image"><?php esc_html_e( '+ Añadir imagen desde Medios', 'impactopositivo' ); ?></button>
			</p>
		</div>
		<div class="ip-meta-field full">
			<label for="ip_informes_urls"><?php esc_html_e( 'Informes y anexos PDF (una línea por archivo: Título | URL)', 'impactopositivo' ); ?></label>
			<textarea id="ip_informes_urls" name="ip_informes_urls" rows="3" placeholder="Informe de avance Q1 | https://..."><?php echo esc_textarea( $fields['informes'] ); ?></textarea>
			<p class="ip-meta-hint">
				<button type="button" class="button button-small ip-media-pick" data-target="ip_informes_urls" data-mode="append-titled" data-type="application/pdf"><?php esc_html_e( '+ Añadir PDF desde Medios', 'impactopositivo' ); ?></button>
			</p>
		</div>
		<div class="ip-meta-field">
			<label>
				<input type="checkbox" name="ip_destacado_portada" value="1" <?php checked( $fields['destacado'], '1' ); ?>>
				<?php esc_html_e( 'Destacar este proyecto en la portada', 'impactopositivo' ); ?>
			</label>
		</div>
		<div class="ip-meta-field">
			<label for="ip_orden_portada"><?php esc_html_e( 'Orden en portada (menor número aparece primero)', 'impactopositivo' ); ?></label>
			<input type="number" id="ip_orden_portada" name="ip_orden_portada" value="<?php echo esc_attr( $fields['orden_portada'] ?: '10' ); ?>">
		</div>
	</div>
	<?php
}

/**
 * Metabox: Apadrinamiento NNA con criterios de privacidad y salvaguarda.
 */
function ip_core_render_apadrinamiento_metabox( $post ) {
	wp_nonce_field( 'ip_save_meta_action', 'ip_meta_nonce' );
	$codigo = get_post_meta( $post->ID, '_ip_nna_codigo', true );
	$rango  = get_post_meta( $post->ID, '_ip_nna_rango_edad', true );
	$estado = get_post_meta( $post->ID, '_ip_nna_estado', true ) ?: 'disponible';
	$monto  = get_post_meta( $post->ID, '_ip_nna_monto_mensual', true ) ?: '30';
	$aval   = get_post_meta( $post->ID, '_ip_nna_consentimiento_verificado', true );
	?>
	<div style="background:#fff8e5;border:1px solid #f0c36d;padding:10px 12px;margin-bottom:12px;">
		<strong><?php esc_html_e( 'Regla obligatoria de salvaguarda NNA:', 'impactopositivo' ); ?></strong>
		<?php esc_html_e( 'Nunca ingreses apellidos, nombres reales completos, cédula, escuela, dirección exacta ni fotografías identificables sin autorización documentada de representantes legales conforme a la política de salvaguarda y LOPDP.', 'impactopositivo' ); ?>
	</div>
	<p>
		<label for="ip_nna_codigo"><strong><?php esc_html_e( 'Código o alias protegido', 'impactopositivo' ); ?></strong></label><br>
		<input type="text" id="ip_nna_codigo" name="ip_nna_codigo" class="regular-text" value="<?php echo esc_attr( $codigo ); ?>" placeholder="Ej. Programa Escolar #04">
	</p>
	<p>
		<label for="ip_nna_rango_edad"><strong><?php esc_html_e( 'Etapa educativa / rango etario general', 'impactopositivo' ); ?></strong></label><br>
		<input type="text" id="ip_nna_rango_edad" name="ip_nna_rango_edad" class="regular-text" value="<?php echo esc_attr( $rango ); ?>" placeholder="Ej. Educación básica (8–10 años)">
	</p>
	<p>
		<label for="ip_nna_estado"><strong><?php esc_html_e( 'Estado', 'impactopositivo' ); ?></strong></label><br>
		<select id="ip_nna_estado" name="ip_nna_estado">
			<option value="disponible" <?php selected( $estado, 'disponible' ); ?>><?php esc_html_e( 'Disponible para acompañamiento', 'impactopositivo' ); ?></option>
			<option value="apadrinado" <?php selected( $estado, 'apadrinado' ); ?>><?php esc_html_e( 'Acompañamiento activo', 'impactopositivo' ); ?></option>
			<option value="inactivo" <?php selected( $estado, 'inactivo' ); ?>><?php esc_html_e( 'Inactivo / oculto', 'impactopositivo' ); ?></option>
		</select>
	</p>
	<p>
		<label for="ip_nna_monto_mensual"><strong><?php esc_html_e( 'Aporte mensual sugerido (USD)', 'impactopositivo' ); ?></strong></label><br>
		<input type="number" min="5" step="1" id="ip_nna_monto_mensual" name="ip_nna_monto_mensual" value="<?php echo esc_attr( $monto ); ?>">
	</p>
	<p>
		<label>
			<input type="checkbox" name="ip_nna_consentimiento_verificado" value="1" <?php checked( $aval, '1' ); ?>>
			<?php esc_html_e( 'Confirmo que este perfil cumple el protocolo interno de privacidad y salvaguarda NNA.', 'impactopositivo' ); ?>
		</label>
	</p>
	<?php
}

/**
 * Metabox: Campaña (con landing dedicada en single-campana.php).
 */
function ip_core_render_campana_metabox( $post ) {
	wp_nonce_field( 'ip_save_meta_action', 'ip_meta_nonce' );
	$meta_usd  = get_post_meta( $post->ID, '_ip_meta_usd', true );
	$recaudado = get_post_meta( $post->ID, '_ip_recaudado_usd', true );
	$montos    = get_post_meta( $post->ID, '_ip_campana_montos', true ) ?: '15,30,60,100';
	$modalidad = get_post_meta( $post->ID, '_ip_campana_modalidad', true ) ?: 'ambas';
	$estado    = get_post_meta( $post->ID, '_ip_campana_estado', true ) ?: 'activa';
	$fecha_fin = get_post_meta( $post->ID, '_ip_fecha_fin', true );
	$impacto   = get_post_meta( $post->ID, '_ip_campana_impacto', true );
	$cta_label = get_post_meta( $post->ID, '_ip_campana_cta', true );
	?>
	<p><label><strong><?php esc_html_e( 'Estado de visibilidad', 'impactopositivo' ); ?></strong></label><br>
		<select name="ip_campana_estado">
			<option value="activa" <?php selected( $estado, 'activa' ); ?>><?php esc_html_e( 'Activa (visible en Donar)', 'impactopositivo' ); ?></option>
			<option value="pausada" <?php selected( $estado, 'pausada' ); ?>><?php esc_html_e( 'Pausada (oculta)', 'impactopositivo' ); ?></option>
			<option value="finalizada" <?php selected( $estado, 'finalizada' ); ?>><?php esc_html_e( 'Finalizada', 'impactopositivo' ); ?></option>
		</select>
	</p>
	<p><label><strong><?php esc_html_e( 'Modalidad de aporte permitida', 'impactopositivo' ); ?></strong></label><br>
		<select name="ip_campana_modalidad">
			<option value="ambas" <?php selected( $modalidad, 'ambas' ); ?>><?php esc_html_e( 'Único y mensual', 'impactopositivo' ); ?></option>
			<option value="once" <?php selected( $modalidad, 'once' ); ?>><?php esc_html_e( 'Solo aporte único', 'impactopositivo' ); ?></option>
			<option value="monthly" <?php selected( $modalidad, 'monthly' ); ?>><?php esc_html_e( 'Solo aporte mensual', 'impactopositivo' ); ?></option>
		</select>
	</p>
	<p><label><strong><?php esc_html_e( 'Montos sugeridos (separados por coma)', 'impactopositivo' ); ?></strong></label><br>
		<input type="text" name="ip_campana_montos" class="regular-text" value="<?php echo esc_attr( $montos ); ?>">
	</p>
	<p><label><strong><?php esc_html_e( 'Meta USD / Recaudado USD / Fecha cierre', 'impactopositivo' ); ?></strong></label><br>
		<input type="number" step="0.01" name="ip_meta_usd" value="<?php echo esc_attr( $meta_usd ); ?>" placeholder="Meta USD">
		<input type="number" step="0.01" name="ip_recaudado_usd" value="<?php echo esc_attr( $recaudado ); ?>" placeholder="Recaudado USD">
		<input type="date" name="ip_fecha_fin" value="<?php echo esc_attr( $fecha_fin ); ?>">
	</p>
	<p><label for="ip_campana_impacto"><strong><?php esc_html_e( 'Equivalencias de impacto por monto (opcional, una línea: Monto | Descripción)', 'impactopositivo' ); ?></strong></label><br>
		<textarea id="ip_campana_impacto" name="ip_campana_impacto" rows="3" class="large-text" placeholder="15 | Materiales didácticos para 1 estudiante&#10;30 | Acompañamiento mensual integral"><?php echo esc_textarea( $impacto ); ?></textarea>
	</p>
	<p><label for="ip_campana_cta"><strong><?php esc_html_e( 'Texto personalizado del botón de donación (opcional)', 'impactopositivo' ); ?></strong></label><br>
		<input type="text" id="ip_campana_cta" name="ip_campana_cta" class="regular-text" value="<?php echo esc_attr( $cta_label ); ?>" placeholder="Ej. Apoyar esta campaña">
	</p>
	<?php
}

/**
 * Metabox: Biblioteca y Libros Propios.
 */
function ip_core_render_biblioteca_metabox( $post ) {
	wp_nonce_field( 'ip_save_meta_action', 'ip_meta_nonce' );
	$tipo     = get_post_meta( $post->ID, '_ip_recurso_tipo', true ) ?: 'recurso_abierto';
	$autor    = get_post_meta( $post->ID, '_ip_recurso_autor', true );
	$idioma   = get_post_meta( $post->ID, '_ip_recurso_idioma', true ) ?: 'es';
	$anio     = get_post_meta( $post->ID, '_ip_recurso_anio', true );
	$pdf_url  = get_post_meta( $post->ID, '_ip_recurso_pdf_url', true );
	$epub_url = get_post_meta( $post->ID, '_ip_recurso_epub_url', true );
	$mobi_url = get_post_meta( $post->ID, '_ip_recurso_mobi_url', true );
	$precio   = get_post_meta( $post->ID, '_ip_recurso_precio', true );
	$moneda   = get_post_meta( $post->ID, '_ip_recurso_moneda', true ) ?: 'USD';
	$pago_loc = get_post_meta( $post->ID, '_ip_recurso_checkout_local', true );
	$pago_int = get_post_meta( $post->ID, '_ip_recurso_checkout_intl', true );
	?>
	<style>
		.ip-meta-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; }
		.ip-meta-grid .full { grid-column: 1 / -1; }
		.ip-meta-field label { display: block; font-weight: 600; margin-bottom: 4px; }
		.ip-meta-field input[type="text"], .ip-meta-field input[type="number"], .ip-meta-field input[type="url"], .ip-meta-field select { width: 100%; }
		.ip-meta-row-flex { display: flex; gap: 8px; align-items: center; }
		.ip-meta-row-flex input { flex: 1; }
	</style>
	<div class="ip-meta-grid">
		<div class="ip-meta-field">
			<label for="ip_recurso_tipo"><?php esc_html_e( 'Sección de Biblioteca', 'impactopositivo' ); ?></label>
			<select id="ip_recurso_tipo" name="ip_recurso_tipo">
				<option value="recurso_abierto" <?php selected( $tipo, 'recurso_abierto' ); ?>><?php esc_html_e( 'Material bibliográfico abierto (descarga gratuita)', 'impactopositivo' ); ?></option>
				<option value="libro_propio" <?php selected( $tipo, 'libro_propio' ); ?>><?php esc_html_e( 'Libro propio de la asociación (con precio)', 'impactopositivo' ); ?></option>
			</select>
		</div>
		<div class="ip-meta-field">
			<label for="ip_recurso_autor"><?php esc_html_e( 'Autoría / institución', 'impactopositivo' ); ?></label>
			<input type="text" id="ip_recurso_autor" name="ip_recurso_autor" value="<?php echo esc_attr( $autor ); ?>">
		</div>
		<div class="ip-meta-field">
			<label for="ip_recurso_idioma"><?php esc_html_e( 'Idioma del recurso', 'impactopositivo' ); ?></label>
			<select id="ip_recurso_idioma" name="ip_recurso_idioma">
				<option value="es" <?php selected( $idioma, 'es' ); ?>>Español</option>
				<option value="en" <?php selected( $idioma, 'en' ); ?>>English</option>
				<option value="bilingue" <?php selected( $idioma, 'bilingue' ); ?>>Bilingüe (ES / EN)</option>
			</select>
		</div>
		<div class="ip-meta-field">
			<label for="ip_recurso_anio"><?php esc_html_e( 'Año de publicación', 'impactopositivo' ); ?></label>
			<input type="number" id="ip_recurso_anio" name="ip_recurso_anio" value="<?php echo esc_attr( $anio ); ?>" placeholder="2026">
		</div>
		<div class="ip-meta-field full">
			<label for="ip_recurso_pdf_url"><?php esc_html_e( 'Archivo formato PDF', 'impactopositivo' ); ?></label>
			<div class="ip-meta-row-flex">
				<input type="url" id="ip_recurso_pdf_url" name="ip_recurso_pdf_url" value="<?php echo esc_url( $pdf_url ); ?>" placeholder="https://...">
				<button type="button" class="button ip-media-pick" data-target="ip_recurso_pdf_url" data-type="application/pdf"><?php esc_html_e( 'Subir / elegir PDF', 'impactopositivo' ); ?></button>
			</div>
		</div>
		<div class="ip-meta-field">
			<label for="ip_recurso_epub_url"><?php esc_html_e( 'Archivo formato EPUB (opcional)', 'impactopositivo' ); ?></label>
			<div class="ip-meta-row-flex">
				<input type="url" id="ip_recurso_epub_url" name="ip_recurso_epub_url" value="<?php echo esc_url( $epub_url ); ?>">
				<button type="button" class="button ip-media-pick" data-target="ip_recurso_epub_url"><?php esc_html_e( 'Subir', 'impactopositivo' ); ?></button>
			</div>
		</div>
		<div class="ip-meta-field">
			<label for="ip_recurso_mobi_url"><?php esc_html_e( 'Archivo formato MOBI (opcional)', 'impactopositivo' ); ?></label>
			<div class="ip-meta-row-flex">
				<input type="url" id="ip_recurso_mobi_url" name="ip_recurso_mobi_url" value="<?php echo esc_url( $mobi_url ); ?>">
				<button type="button" class="button ip-media-pick" data-target="ip_recurso_mobi_url"><?php esc_html_e( 'Subir', 'impactopositivo' ); ?></button>
			</div>
		</div>
		<div class="ip-meta-field">
			<label for="ip_recurso_precio"><?php esc_html_e( 'Precio (solo para Libros propios)', 'impactopositivo' ); ?></label>
			<input type="number" step="0.01" min="0" id="ip_recurso_precio" name="ip_recurso_precio" value="<?php echo esc_attr( $precio ); ?>">
		</div>
		<div class="ip-meta-field">
			<label for="ip_recurso_moneda"><?php esc_html_e( 'Moneda', 'impactopositivo' ); ?></label>
			<select id="ip_recurso_moneda" name="ip_recurso_moneda">
				<option value="USD" <?php selected( $moneda, 'USD' ); ?>>USD ($)</option>
				<option value="EUR" <?php selected( $moneda, 'EUR' ); ?>>EUR (€)</option>
			</select>
		</div>
		<div class="ip-meta-field">
			<label for="ip_recurso_checkout_local"><?php esc_html_e( 'Enlace pasarela local Ecuador (opcional)', 'impactopositivo' ); ?></label>
			<input type="url" id="ip_recurso_checkout_local" name="ip_recurso_checkout_local" value="<?php echo esc_url( $pago_loc ); ?>">
		</div>
		<div class="ip-meta-field">
			<label for="ip_recurso_checkout_intl"><?php esc_html_e( 'Enlace pasarela internacional (opcional)', 'impactopositivo' ); ?></label>
			<input type="url" id="ip_recurso_checkout_intl" name="ip_recurso_checkout_intl" value="<?php echo esc_url( $pago_int ); ?>">
		</div>
	</div>
	<?php
}

/**
 * Metabox: Documento de Transparencia.
 */
function ip_core_render_transparencia_metabox( $post ) {
	wp_nonce_field( 'ip_save_meta_action', 'ip_meta_nonce' );
	$anio    = get_post_meta( $post->ID, '_ip_doc_anio', true ) ?: gmdate( 'Y' );
	$url     = get_post_meta( $post->ID, '_ip_doc_url', true );
	$formato = get_post_meta( $post->ID, '_ip_doc_formato', true ) ?: 'PDF';
	?>
	<p><label><strong><?php esc_html_e( 'Año fiscal / publicación', 'impactopositivo' ); ?></strong></label><br>
		<input type="number" name="ip_doc_anio" value="<?php echo esc_attr( $anio ); ?>" min="2000" max="2100">
	</p>
	<p><label for="ip_doc_url"><strong><?php esc_html_e( 'Archivo descargable (PDF o enlace externo)', 'impactopositivo' ); ?></strong></label><br>
		<span style="display:flex;gap:8px;align-items:center;max-width:720px;">
			<input type="url" id="ip_doc_url" name="ip_doc_url" class="large-text" value="<?php echo esc_url( $url ); ?>" placeholder="https://...">
			<button type="button" class="button ip-media-pick" data-target="ip_doc_url" data-type="application/pdf"><?php esc_html_e( 'Subir / elegir PDF', 'impactopositivo' ); ?></button>
		</span>
	</p>
	<p><label><strong><?php esc_html_e( 'Formato / peso informativo', 'impactopositivo' ); ?></strong></label><br>
		<input type="text" name="ip_doc_formato" class="regular-text" value="<?php echo esc_attr( $formato ); ?>" placeholder="PDF · 1.4 MB">
	</p>
	<?php
}

/**
 * Metabox: Equipo y Gobernanza.
 */
function ip_core_render_miembro_metabox( $post ) {
	wp_nonce_field( 'ip_save_meta_action', 'ip_meta_nonce' );
	$cargo    = get_post_meta( $post->ID, '_ip_miembro_cargo', true );
	$grupo    = get_post_meta( $post->ID, '_ip_miembro_grupo', true ) ?: 'directorio';
	$linkedin = get_post_meta( $post->ID, '_ip_miembro_linkedin', true );
	?>
	<p class="description" style="margin-bottom:12px;">
		<?php esc_html_e( 'Usa el título superior para el nombre completo, la Imagen destacada para la fotografía y el extracto para una reseña breve (2–3 líneas). El bloque de gobernanza aparece en Nosotros automáticamente en cuanto publiques al menos una persona.', 'impactopositivo' ); ?>
	</p>
	<p>
		<label for="ip_miembro_cargo"><strong><?php esc_html_e( 'Cargo o rol institucional', 'impactopositivo' ); ?></strong></label><br>
		<input type="text" id="ip_miembro_cargo" name="ip_miembro_cargo" class="regular-text" value="<?php echo esc_attr( $cargo ); ?>" placeholder="Ej. Presidenta del Directorio / Coordinación de Proyectos">
	</p>
	<p>
		<label for="ip_miembro_grupo"><strong><?php esc_html_e( 'Instancia organizativa', 'impactopositivo' ); ?></strong></label><br>
		<select id="ip_miembro_grupo" name="ip_miembro_grupo">
			<option value="directorio" <?php selected( $grupo, 'directorio' ); ?>><?php esc_html_e( 'Directorio / Junta Directiva', 'impactopositivo' ); ?></option>
			<option value="equipo" <?php selected( $grupo, 'equipo' ); ?>><?php esc_html_e( 'Equipo técnico y operativo', 'impactopositivo' ); ?></option>
			<option value="consejo" <?php selected( $grupo, 'consejo' ); ?>><?php esc_html_e( 'Consejo asesor', 'impactopositivo' ); ?></option>
		</select>
	</p>
	<p>
		<label for="ip_miembro_linkedin"><strong><?php esc_html_e( 'Perfil profesional / LinkedIn (opcional)', 'impactopositivo' ); ?></strong></label><br>
		<input type="url" id="ip_miembro_linkedin" name="ip_miembro_linkedin" class="large-text" value="<?php echo esc_url( $linkedin ); ?>" placeholder="https://www.linkedin.com/in/...">
	</p>
	<?php
}

/**
 * Metabox: Aliados y Cooperación.
 */
function ip_core_render_aliado_metabox( $post ) {
	wp_nonce_field( 'ip_save_meta_action', 'ip_meta_nonce' );
	$tipo = get_post_meta( $post->ID, '_ip_aliado_tipo', true ) ?: 'cooperacion';
	$url  = get_post_meta( $post->ID, '_ip_aliado_url', true );
	?>
	<p class="description" style="margin-bottom:12px;">
		<?php esc_html_e( 'Sube el logotipo de la organización como Imagen destacada (PNG o SVG/WebP con fondo transparente). La franja de aliados aparecerá automáticamente en la portada y en Nosotros en cuanto publiques al menos una organización aliada.', 'impactopositivo' ); ?>
	</p>
	<p>
		<label for="ip_aliado_tipo"><strong><?php esc_html_e( 'Tipo de alianza', 'impactopositivo' ); ?></strong></label><br>
		<select id="ip_aliado_tipo" name="ip_aliado_tipo">
			<option value="cooperacion" <?php selected( $tipo, 'cooperacion' ); ?>><?php esc_html_e( 'Cooperación internacional / Embajada', 'impactopositivo' ); ?></option>
			<option value="corporativo" <?php selected( $tipo, 'corporativo' ); ?>><?php esc_html_e( 'Aliado corporativo', 'impactopositivo' ); ?></option>
			<option value="academico" <?php selected( $tipo, 'academico' ); ?>><?php esc_html_e( 'Academia / Universidad', 'impactopositivo' ); ?></option>
			<option value="comunitario" <?php selected( $tipo, 'comunitario' ); ?>><?php esc_html_e( 'Red u organización comunitaria', 'impactopositivo' ); ?></option>
			<option value="institucional" <?php selected( $tipo, 'institucional' ); ?>><?php esc_html_e( 'Entidad pública / institucional', 'impactopositivo' ); ?></option>
		</select>
	</p>
	<p>
		<label for="ip_aliado_url"><strong><?php esc_html_e( 'Sitio web de la organización (opcional)', 'impactopositivo' ); ?></strong></label><br>
		<input type="url" id="ip_aliado_url" name="ip_aliado_url" class="large-text" value="<?php echo esc_url( $url ); ?>" placeholder="https://...">
	</p>
	<?php
}

/**
 * Metabox: SEO nativo (fallback si no hay plugin SEO instalado).
 */
function ip_core_render_seo_metabox( $post ) {
	wp_nonce_field( 'ip_save_meta_action', 'ip_meta_nonce' );
	$seo_title = get_post_meta( $post->ID, '_ip_seo_title', true );
	$seo_desc  = get_post_meta( $post->ID, '_ip_seo_description', true );
	$og_image  = get_post_meta( $post->ID, '_ip_seo_og_image', true );
	$noindex   = get_post_meta( $post->ID, '_ip_seo_noindex', true );
	?>
	<p><label><strong><?php esc_html_e( 'Título SEO (opcional; si se deja vacío usa el título + marca)', 'impactopositivo' ); ?></strong></label><br>
		<input type="text" name="ip_seo_title" class="large-text" maxlength="70" value="<?php echo esc_attr( $seo_title ); ?>">
	</p>
	<p><label><strong><?php esc_html_e( 'Metadescripción (recomendado 120–160 caracteres)', 'impactopositivo' ); ?></strong></label><br>
		<textarea name="ip_seo_description" rows="2" class="large-text" maxlength="165"><?php echo esc_textarea( $seo_desc ); ?></textarea>
	</p>
	<p><label for="ip_seo_og_image"><strong><?php esc_html_e( 'Imagen OpenGraph personalizada (opcional; por defecto usa imagen destacada)', 'impactopositivo' ); ?></strong></label><br>
		<span style="display:flex;gap:8px;align-items:center;max-width:720px;">
			<input type="url" id="ip_seo_og_image" name="ip_seo_og_image" class="large-text" value="<?php echo esc_url( $og_image ); ?>">
			<button type="button" class="button ip-media-pick" data-target="ip_seo_og_image" data-type="image"><?php esc_html_e( 'Elegir imagen', 'impactopositivo' ); ?></button>
		</span>
	</p>
	<p><label><input type="checkbox" name="ip_seo_noindex" value="1" <?php checked( $noindex, '1' ); ?>> <?php esc_html_e( 'Solicitar noindex en motores de búsqueda para esta página', 'impactopositivo' ); ?></label></p>
	<?php
}

/**
 * Guardado centralizado y sanitizado de todos los metaboxes.
 */
function ip_core_save_post_meta( $post_id ) {
	if ( ! isset( $_POST['ip_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['ip_meta_nonce'] ) ), 'ip_save_meta_action' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$text_map = [
		'ip_ubicacion'           => '_ip_ubicacion',
		'ip_alcance'             => '_ip_alcance',
		'ip_tipo_financiamiento' => '_ip_tipo_financiamiento',
		'ip_estado_proyecto'     => '_ip_estado_proyecto',
		'ip_fecha_inicio'        => '_ip_fecha_inicio',
		'ip_fecha_fin'           => '_ip_fecha_fin',
		'ip_aliado'              => '_ip_aliado',
		'ip_testimonio_autor'    => '_ip_testimonio_autor',
		'ip_nna_codigo'          => '_ip_nna_codigo',
		'ip_nna_rango_edad'      => '_ip_nna_rango_edad',
		'ip_nna_estado'          => '_ip_nna_estado',
		'ip_campana_montos'      => '_ip_campana_montos',
		'ip_campana_modalidad'   => '_ip_campana_modalidad',
		'ip_campana_estado'      => '_ip_campana_estado',
		'ip_campana_cta'         => '_ip_campana_cta',
		'ip_recurso_tipo'        => '_ip_recurso_tipo',
		'ip_recurso_autor'       => '_ip_recurso_autor',
		'ip_recurso_idioma'      => '_ip_recurso_idioma',
		'ip_recurso_moneda'      => '_ip_recurso_moneda',
		'ip_doc_formato'         => '_ip_doc_formato',
		'ip_miembro_cargo'       => '_ip_miembro_cargo',
		'ip_miembro_grupo'       => '_ip_miembro_grupo',
		'ip_aliado_tipo'         => '_ip_aliado_tipo',
		'ip_seo_title'           => '_ip_seo_title',
	];
	foreach ( $text_map as $post_key => $meta_key ) {
		if ( isset( $_POST[ $post_key ] ) ) {
			update_post_meta( $post_id, $meta_key, sanitize_text_field( wp_unslash( $_POST[ $post_key ] ) ) );
		}
	}

	$textarea_map = [
		'ip_objetivo'         => '_ip_objetivo',
		'ip_indicadores'      => '_ip_indicadores',
		'ip_avances'          => '_ip_avances',
		'ip_testimonio_texto' => '_ip_testimonio_texto',
		'ip_galeria_urls'     => '_ip_galeria_urls',
		'ip_informes_urls'    => '_ip_informes_urls',
		'ip_campana_impacto'  => '_ip_campana_impacto',
		'ip_seo_description'  => '_ip_seo_description',
	];
	foreach ( $textarea_map as $post_key => $meta_key ) {
		if ( isset( $_POST[ $post_key ] ) ) {
			update_post_meta( $post_id, $meta_key, sanitize_textarea_field( wp_unslash( $_POST[ $post_key ] ) ) );
		}
	}

	$url_map = [
		'ip_ficha_tecnica_pdf'      => '_ip_ficha_tecnica_pdf',
		'ip_recurso_pdf_url'        => '_ip_recurso_pdf_url',
		'ip_recurso_epub_url'       => '_ip_recurso_epub_url',
		'ip_recurso_mobi_url'       => '_ip_recurso_mobi_url',
		'ip_recurso_checkout_local' => '_ip_recurso_checkout_local',
		'ip_recurso_checkout_intl'  => '_ip_recurso_checkout_intl',
		'ip_doc_url'                => '_ip_doc_url',
		'ip_miembro_linkedin'       => '_ip_miembro_linkedin',
		'ip_aliado_url'             => '_ip_aliado_url',
		'ip_seo_og_image'           => '_ip_seo_og_image',
	];
	foreach ( $url_map as $post_key => $meta_key ) {
		if ( isset( $_POST[ $post_key ] ) ) {
			update_post_meta( $post_id, $meta_key, esc_url_raw( wp_unslash( $_POST[ $post_key ] ) ) );
		}
	}

	// Números validados (permite borrar campos numéricos opcionales).
	$num_map = [
		'ip_meta_usd'          => '_ip_meta_usd',
		'ip_recaudado_usd'     => '_ip_recaudado_usd',
		'ip_pct_directo'       => '_ip_pct_directo',
		'ip_orden_portada'     => '_ip_orden_portada',
		'ip_nna_monto_mensual' => '_ip_nna_monto_mensual',
		'ip_recurso_anio'      => '_ip_recurso_anio',
		'ip_recurso_precio'    => '_ip_recurso_precio',
		'ip_doc_anio'          => '_ip_doc_anio',
	];
	foreach ( $num_map as $post_key => $meta_key ) {
		if ( isset( $_POST[ $post_key ] ) ) {
			$raw_num = trim( (string) wp_unslash( $_POST[ $post_key ] ) );
			if ( '' === $raw_num ) {
				delete_post_meta( $post_id, $meta_key );
			} else {
				$val = floatval( $raw_num );
				if ( '_ip_pct_directo' === $meta_key ) {
					$val = max( 0, min( 100, (int) round( $val ) ) );
				}
				update_post_meta( $post_id, $meta_key, $val );
			}
		}
	}

	if ( isset( $_POST['ip_lat'] ) && isset( $_POST['ip_lng'] ) ) {
		$lat = trim( sanitize_text_field( wp_unslash( $_POST['ip_lat'] ) ) );
		$lng = trim( sanitize_text_field( wp_unslash( $_POST['ip_lng'] ) ) );
		if ( '' !== $lat && '' !== $lng && is_numeric( $lat ) && is_numeric( $lng ) ) {
			$lat_f = floatval( $lat );
			$lng_f = floatval( $lng );
			if ( $lat_f >= -90 && $lat_f <= 90 && $lng_f >= -180 && $lng_f <= 180 ) {
				update_post_meta( $post_id, '_ip_lat', $lat_f );
				update_post_meta( $post_id, '_ip_lng', $lng_f );
			}
		} else {
			delete_post_meta( $post_id, '_ip_lat' );
			delete_post_meta( $post_id, '_ip_lng' );
		}
	}

	// Checkboxes y listas según tipo de post.
	$post_type = get_post_type( $post_id );
	if ( 'proyecto' === $post_type ) {
		update_post_meta( $post_id, '_ip_destacado_portada', isset( $_POST['ip_destacado_portada'] ) ? '1' : '0' );
		update_post_meta( $post_id, '_ip_testimonio_consentimiento', isset( $_POST['ip_testimonio_consentimiento'] ) ? '1' : '0' );

		$ods_raw = isset( $_POST['ip_ods_list'] ) && is_array( $_POST['ip_ods_list'] )
			? array_map( 'absint', wp_unslash( $_POST['ip_ods_list'] ) )
			: [];
		$ods_clean = array_values( array_unique( array_filter( $ods_raw, function ( $n ) {
			return $n >= 1 && $n <= 17;
		} ) ) );
		sort( $ods_clean );
		update_post_meta( $post_id, '_ip_ods', implode( ',', $ods_clean ) );
	}
	if ( 'apadrinamiento' === $post_type ) {
		update_post_meta( $post_id, '_ip_nna_consentimiento_verificado', isset( $_POST['ip_nna_consentimiento_verificado'] ) ? '1' : '0' );
	}
	if ( ! ip_core_has_external_seo_plugin() ) {
		update_post_meta( $post_id, '_ip_seo_noindex', isset( $_POST['ip_seo_noindex'] ) ? '1' : '0' );
	}
}
add_action( 'save_post', 'ip_core_save_post_meta' );

/**
 * Campos extra en la taxonomía `linea_accion` (subtítulo evocativo, acento, orden, ODS).
 */
function ip_core_linea_edit_fields( $term ) {
	$kicker = get_term_meta( $term->term_id, '_ip_linea_kicker', true );
	$accent = get_term_meta( $term->term_id, '_ip_linea_accent', true ) ?: '#158C9B';
	$order  = get_term_meta( $term->term_id, '_ip_linea_order', true ) ?: 10;
	$ods    = get_term_meta( $term->term_id, '_ip_linea_ods', true );
	?>
	<tr class="form-field">
		<th scope="row"><label for="ip_linea_kicker"><?php esc_html_e( 'Frase editorial / subtítulo corto', 'impactopositivo' ); ?></label></th>
		<td><input type="text" name="ip_linea_kicker" id="ip_linea_kicker" value="<?php echo esc_attr( $kicker ); ?>"></td>
	</tr>
	<tr class="form-field">
		<th scope="row"><label for="ip_linea_accent"><?php esc_html_e( 'Color de acento (paleta oficial)', 'impactopositivo' ); ?></label></th>
		<td><input type="text" name="ip_linea_accent" id="ip_linea_accent" value="<?php echo esc_attr( $accent ); ?>" placeholder="#158C9B"></td>
	</tr>
	<tr class="form-field">
		<th scope="row"><label for="ip_linea_order"><?php esc_html_e( 'Orden de visualización (1 a 8)', 'impactopositivo' ); ?></label></th>
		<td><input type="number" name="ip_linea_order" id="ip_linea_order" value="<?php echo esc_attr( $order ); ?>"></td>
	</tr>
	<tr class="form-field">
		<th scope="row"><label for="ip_linea_ods"><?php esc_html_e( 'ODS relacionados (números del 1 al 17 separados por coma)', 'impactopositivo' ); ?></label></th>
		<td>
			<input type="text" name="ip_linea_ods" id="ip_linea_ods" value="<?php echo esc_attr( $ods ); ?>" placeholder="Ej. 1, 4, 10">
			<p class="description"><?php esc_html_e( 'Alineación con la Agenda 2030 de Naciones Unidas. Se muestra automáticamente en la página de la línea de acción.', 'impactopositivo' ); ?></p>
		</td>
	</tr>
	<?php
}
add_action( 'linea_accion_edit_form_fields', 'ip_core_linea_edit_fields' );

function ip_core_save_linea_meta( $term_id ) {
	if ( ! current_user_can( 'manage_categories' ) ) {
		return;
	}
	if ( isset( $_POST['ip_linea_kicker'] ) ) {
		update_term_meta( $term_id, '_ip_linea_kicker', sanitize_text_field( wp_unslash( $_POST['ip_linea_kicker'] ) ) );
	}
	if ( isset( $_POST['ip_linea_accent'] ) ) {
		update_term_meta( $term_id, '_ip_linea_accent', sanitize_hex_color( wp_unslash( $_POST['ip_linea_accent'] ) ) ?: '#158C9B' );
	}
	if ( isset( $_POST['ip_linea_order'] ) ) {
		update_term_meta( $term_id, '_ip_linea_order', absint( wp_unslash( $_POST['ip_linea_order'] ) ) );
	}
	if ( isset( $_POST['ip_linea_ods'] ) ) {
		$nums = array_filter( array_map( 'absint', explode( ',', sanitize_text_field( wp_unslash( $_POST['ip_linea_ods'] ) ) ) ), function ( $n ) {
			return $n >= 1 && $n <= 17;
		} );
		$nums = array_values( array_unique( $nums ) );
		sort( $nums );
		update_term_meta( $term_id, '_ip_linea_ods', implode( ',', $nums ) );
	}
}
add_action( 'edited_linea_accion', 'ip_core_save_linea_meta' );
