<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registro de Tipos de Contenido Personalizados (CPTs).
 */
function ip_core_register_post_types() {
	register_post_type( 'proyecto', [
		'labels' => [
			'name'          => __( 'Proyectos', 'impactopositivo' ),
			'singular_name' => __( 'Proyecto', 'impactopositivo' ),
			'add_new_item'  => __( 'Añadir nuevo proyecto', 'impactopositivo' ),
			'edit_item'     => __( 'Editar proyecto', 'impactopositivo' ),
			'all_items'     => __( 'Todos los proyectos', 'impactopositivo' ),
		],
		'public'       => true,
		'has_archive'  => 'proyectos',
		'rewrite'      => [ 'slug' => 'proyectos', 'with_front' => false ],
		'menu_icon'    => 'dashicons-portfolio',
		'show_in_rest' => true,
		'supports'     => [ 'title', 'editor', 'excerpt', 'thumbnail', 'revisions' ],
	] );

	register_post_type( 'apadrinamiento', [
		'labels' => [
			'name'          => __( 'Apadrinamiento NNA', 'impactopositivo' ),
			'singular_name' => __( 'Perfil de Apadrinamiento', 'impactopositivo' ),
			'add_new_item'  => __( 'Añadir perfil protegido', 'impactopositivo' ),
			'edit_item'     => __( 'Editar perfil protegido', 'impactopositivo' ),
		],
		'public'       => true,
		'has_archive'  => 'apadrinamiento',
		'rewrite'      => [ 'slug' => 'apadrinamiento', 'with_front' => false ],
		'menu_icon'    => 'dashicons-heart',
		'show_in_rest' => true,
		'supports'     => [ 'title', 'editor', 'excerpt', 'thumbnail', 'revisions' ],
	] );

	register_post_type( 'campana', [
		'labels' => [
			'name'          => __( 'Campañas', 'impactopositivo' ),
			'singular_name' => __( 'Campaña', 'impactopositivo' ),
			'add_new_item'  => __( 'Añadir nueva campaña', 'impactopositivo' ),
			'edit_item'     => __( 'Editar campaña', 'impactopositivo' ),
		],
		'public'       => true,
		'has_archive'  => false,
		'rewrite'      => [ 'slug' => 'campanas', 'with_front' => false ],
		'menu_icon'    => 'dashicons-megaphone',
		'show_in_rest' => true,
		'supports'     => [ 'title', 'editor', 'excerpt', 'thumbnail', 'revisions' ],
	] );

	register_post_type( 'recurso_biblioteca', [
		'labels' => [
			'name'          => __( 'Biblioteca y Libros', 'impactopositivo' ),
			'singular_name' => __( 'Recurso / Libro', 'impactopositivo' ),
			'add_new_item'  => __( 'Añadir recurso o libro', 'impactopositivo' ),
			'edit_item'     => __( 'Editar recurso o libro', 'impactopositivo' ),
		],
		'public'       => true,
		'has_archive'  => false,
		'rewrite'      => [ 'slug' => 'biblioteca-recurso', 'with_front' => false ],
		'menu_icon'    => 'dashicons-book-alt',
		'show_in_rest' => true,
		'supports'     => [ 'title', 'editor', 'excerpt', 'thumbnail' ],
	] );

	register_post_type( 'documento_transp', [
		'labels' => [
			'name'          => __( 'Documentos de Transparencia', 'impactopositivo' ),
			'singular_name' => __( 'Documento', 'impactopositivo' ),
			'add_new_item'  => __( 'Añadir informe o documento', 'impactopositivo' ),
			'edit_item'     => __( 'Editar documento', 'impactopositivo' ),
		],
		'public'              => true,
		'publicly_queryable'  => false,
		'exclude_from_search' => false,
		'show_ui'             => true,
		'has_archive'         => false,
		'menu_icon'           => 'dashicons-media-document',
		'show_in_rest'        => true,
		'supports'            => [ 'title', 'excerpt' ],
	] );

	// Gobernanza y Equipo (oculto en la web hasta que se publiquen personas reales).
	register_post_type( 'miembro_equipo', [
		'labels' => [
			'name'          => __( 'Equipo y Gobernanza', 'impactopositivo' ),
			'singular_name' => __( 'Integrante', 'impactopositivo' ),
			'add_new_item'  => __( 'Añadir integrante', 'impactopositivo' ),
			'edit_item'     => __( 'Editar integrante', 'impactopositivo' ),
		],
		'public'              => false,
		'publicly_queryable'  => false,
		'exclude_from_search' => true,
		'show_ui'             => true,
		'has_archive'         => false,
		'menu_icon'           => 'dashicons-groups',
		'show_in_rest'        => true,
		'supports'            => [ 'title', 'excerpt', 'thumbnail', 'page-attributes' ],
	] );

	// Aliados, Cooperación y Embajadas (oculto en la web hasta que se publiquen aliados reales).
	register_post_type( 'aliado', [
		'labels' => [
			'name'          => __( 'Aliados y Cooperación', 'impactopositivo' ),
			'singular_name' => __( 'Aliado', 'impactopositivo' ),
			'add_new_item'  => __( 'Añadir aliado o entidad', 'impactopositivo' ),
			'edit_item'     => __( 'Editar aliado', 'impactopositivo' ),
		],
		'public'              => false,
		'publicly_queryable'  => false,
		'exclude_from_search' => true,
		'show_ui'             => true,
		'has_archive'         => false,
		'menu_icon'           => 'dashicons-networking',
		'show_in_rest'        => true,
		'supports'            => [ 'title', 'thumbnail', 'page-attributes' ],
	] );
}
add_action( 'init', 'ip_core_register_post_types' );

/**
 * Registro de Taxonomías.
 */
function ip_core_register_taxonomies() {
	register_taxonomy( 'linea_accion', [ 'proyecto', 'post', 'apadrinamiento', 'recurso_biblioteca', 'campana' ], [
		'labels' => [
			'name'          => __( 'Líneas de Acción', 'impactopositivo' ),
			'singular_name' => __( 'Línea de Acción', 'impactopositivo' ),
			'add_new_item'  => __( 'Añadir línea de acción', 'impactopositivo' ),
			'edit_item'     => __( 'Editar línea de acción', 'impactopositivo' ),
		],
		'hierarchical'      => true,
		'public'            => true,
		'show_admin_column' => true,
		'show_in_rest'      => true,
		'rewrite'           => [ 'slug' => 'lineas-de-accion', 'with_front' => false ],
	] );

	register_taxonomy( 'categoria_transparencia', [ 'documento_transp' ], [
		'labels' => [
			'name'          => __( 'Categorías de Transparencia', 'impactopositivo' ),
			'singular_name' => __( 'Categoría', 'impactopositivo' ),
		],
		'hierarchical'      => true,
		'public'            => false,
		'show_ui'           => true,
		'show_admin_column' => true,
		'show_in_rest'      => true,
	] );

	register_taxonomy( 'tema_biblioteca', [ 'recurso_biblioteca' ], [
		'labels' => [
			'name'          => __( 'Temas de Biblioteca', 'impactopositivo' ),
			'singular_name' => __( 'Tema', 'impactopositivo' ),
		],
		'hierarchical'      => true,
		'public'            => true,
		'show_admin_column' => true,
		'show_in_rest'      => true,
		'rewrite'           => [ 'slug' => 'temas-biblioteca', 'with_front' => false ],
	] );
}
add_action( 'init', 'ip_core_register_taxonomies' );

/**
 * Compatibilidad automática con Polylang (versión gratuita):
 * habilita traducción para todos los CPTs y taxonomías del proyecto.
 */
function ip_core_polylang_post_types( $post_types, $is_settings ) {
	$custom = [ 'proyecto', 'apadrinamiento', 'campana', 'recurso_biblioteca', 'documento_transp', 'miembro_equipo', 'aliado' ];
	foreach ( $custom as $pt ) {
		$post_types[ $pt ] = $pt;
	}
	return $post_types;
}
add_filter( 'pll_get_post_types', 'ip_core_polylang_post_types', 10, 2 );

function ip_core_polylang_taxonomies( $taxonomies, $is_settings ) {
	$custom = [ 'linea_accion', 'categoria_transparencia', 'tema_biblioteca' ];
	foreach ( $custom as $tax ) {
		$taxonomies[ $tax ] = $tax;
	}
	return $taxonomies;
}
add_filter( 'pll_get_taxonomies', 'ip_core_polylang_taxonomies', 10, 2 );

/**
 * Sincroniza campos no lingüísticos entre traducciones de Polylang
 * para que el equipo no duplique cifras, coordenadas, URLs, ODS ni estados.
 */
function ip_core_polylang_copy_metas( $metas ) {
	return array_merge( $metas, [
		'_ip_tipo_financiamiento',
		'_ip_estado_proyecto',
		'_ip_meta_usd',
		'_ip_recaudado_usd',
		'_ip_lat',
		'_ip_lng',
		'_ip_fecha_inicio',
		'_ip_fecha_fin',
		'_ip_galeria_urls',
		'_ip_destacado_portada',
		'_ip_orden_portada',
		'_ip_ods',
		'_ip_pct_directo',
		'_ip_ficha_tecnica_pdf',
		'_ip_testimonio_consentimiento',
		'_ip_nna_estado',
		'_ip_nna_monto_mensual',
		'_ip_nna_consentimiento_verificado',
		'_ip_campana_estado',
		'_ip_campana_modalidad',
		'_ip_campana_montos',
		'_ip_recurso_tipo',
		'_ip_recurso_anio',
		'_ip_recurso_pdf_url',
		'_ip_recurso_epub_url',
		'_ip_recurso_mobi_url',
		'_ip_recurso_precio',
		'_ip_recurso_moneda',
		'_ip_recurso_checkout_local',
		'_ip_recurso_checkout_intl',
		'_ip_doc_anio',
		'_ip_doc_url',
		'_ip_doc_formato',
		'_ip_miembro_grupo',
		'_ip_miembro_linkedin',
		'_ip_aliado_tipo',
		'_ip_aliado_url',
		'_ip_seo_og_image',
		'_ip_seo_noindex',
	] );
}
add_filter( 'pll_copy_post_metas', 'ip_core_polylang_copy_metas' );

/**
 * Sincroniza acento, orden y ODS entre términos traducidos de `linea_accion`.
 */
function ip_core_polylang_copy_term_metas( $metas ) {
	return array_merge( $metas, [
		'_ip_linea_accent',
		'_ip_linea_order',
		'_ip_linea_ods',
	] );
}
add_filter( 'pll_copy_term_metas', 'ip_core_polylang_copy_term_metas' );
