<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'IP_THEME_VERSION', '2.1.0' );

/**
 * Helpers bilingües seguros (Polylang + impactopositivo-core + fallback nativo WP).
 */
function ip_t( $text, $lang = null ) {
	if ( function_exists( 'ip_core_translate' ) ) {
		return ip_core_translate( $text, $lang );
	}
	if ( $lang && function_exists( 'pll_translate_string' ) ) {
		return pll_translate_string( $text, $lang );
	}
	if ( function_exists( 'pll__' ) ) {
		return pll__( $text );
	}
	return __( $text, 'impactopositivo' );
}

function ip_te( $text ) {
	echo esc_html( ip_t( $text ) );
}

function ip_ta( $text ) {
	echo esc_attr( ip_t( $text ) );
}

/**
 * URL de inicio consciente del idioma activo (Polylang).
 */
function ip_home_url( $path = '/' ) {
	if ( '/' === $path && function_exists( 'pll_home_url' ) ) {
		$pll_home = pll_home_url();
		if ( $pll_home ) {
			return $pll_home;
		}
	}
	return home_url( $path );
}

/**
 * URL del listado de noticias / blog consciente del idioma activo (Polylang).
 */
function ip_blog_url() {
	$posts_page_id = (int) get_option( 'page_for_posts' );
	if ( $posts_page_id > 0 ) {
		if ( function_exists( 'pll_get_post' ) ) {
			$translated = pll_get_post( $posts_page_id, ip_current_lang() );
			if ( $translated ) {
				$posts_page_id = $translated;
			}
		}
		$link = get_permalink( $posts_page_id );
		if ( $link ) {
			return $link;
		}
	}
	return trailingslashit( ip_home_url() ) . 'blog/';
}

/**
 * URL de archivo de CPT consciente del idioma activo.
 */
function ip_archive_url( $post_type, $fallback_slug ) {
	$link = get_post_type_archive_link( $post_type );
	if ( $link ) {
		return $link;
	}
	return trailingslashit( ip_home_url() ) . trim( $fallback_slug, '/' ) . '/';
}

/**
 * Configuración base del tema.
 */
function ip_theme_setup() {
	load_theme_textdomain( 'impactopositivo', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'html5', [
		'search-form',
		'comment-form',
		'comment-list',
		'gallery',
		'caption',
		'style',
		'script',
		'navigation-widgets',
	] );
	add_theme_support( 'custom-logo', [
		'height'      => 60,
		'width'       => 220,
		'flex-height' => true,
		'flex-width'  => true,
	] );

	register_nav_menus( [
		'primary' => __( 'Menú Principal (ES/EN)', 'impactopositivo' ),
		'footer'  => __( 'Menú Pie de Página', 'impactopositivo' ),
		'legal'   => __( 'Menú Legal y Transparencia', 'impactopositivo' ),
	] );
}
add_action( 'after_setup_theme', 'ip_theme_setup' );

/**
 * Encolado limpio de hojas de estilo autohospedadas, scripts y Leaflet condicional.
 */
function ip_theme_enqueue_assets() {
	$uri = get_template_directory_uri();

	wp_enqueue_style( 'ip-fonts', $uri . '/assets/css/fonts.css', [], IP_THEME_VERSION );
	wp_enqueue_style( 'ip-tokens', $uri . '/assets/css/tokens.css', [ 'ip-fonts' ], IP_THEME_VERSION );
	wp_enqueue_style( 'ip-main', $uri . '/assets/css/main.css', [ 'ip-tokens' ], IP_THEME_VERSION );

	wp_enqueue_script(
		'ip-main-js',
		$uri . '/assets/js/main.js',
		[],
		IP_THEME_VERSION,
		[ 'in_footer' => true, 'strategy' => 'defer' ]
	);

	$amounts_raw = ip_opt( 'donate_amounts', '15,30,60,100' );
	$amounts     = array_values( array_filter( array_map( 'intval', explode( ',', $amounts_raw ) ) ) );
	if ( empty( $amounts ) ) {
		$amounts = [ 15, 30, 60, 100 ];
	}

	wp_localize_script( 'ip-main-js', 'IP_CONFIG', [
		'ajaxUrl'          => admin_url( 'admin-ajax.php' ),
		'donationNonce'    => wp_create_nonce( 'ip_donation_nonce' ),
		'contactNonce'     => wp_create_nonce( 'ip_contact_nonce' ),
		'lang'             => ip_current_lang(),
		'suggestedAmounts' => $amounts,
		'strings'          => [
			'submitting'        => ip_t( 'Registrando solicitud…' ),
			'submitDonation'    => ip_t( 'Registrar y continuar con mi aporte' ),
			'submitContact'     => ip_t( 'Enviar mensaje' ),
			'networkError'      => ip_t( 'No se pudo conectar con el servidor. Intenta nuevamente.' ),
			'openGateway'       => ip_t( 'Continuar en pasarela de pago' ),
			'defaultModalTitle' => ip_t( 'Apoyar a Impacto Positivo' ),
			'defaultDestLabel'  => ip_t( 'Donación general' ),
			'mapProjectLink'    => ip_t( 'Ver ficha del proyecto' ),
		],
	] );

	// Cargar Leaflet exclusivamente en la plantilla que muestra el mapa interactivo, con defer.
	if ( is_page_template( 'page-nosotros.php' ) || is_page( 'nosotros' ) || is_page( 'about' ) || is_page( 'about-us' ) ) {
		wp_enqueue_style(
			'leaflet-css',
			'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css',
			[],
			'1.9.4'
		);
		wp_enqueue_script(
			'leaflet-js',
			'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js',
			[],
			'1.9.4',
			[ 'in_footer' => true, 'strategy' => 'defer' ]
		);
		wp_enqueue_script(
			'ip-map-js',
			$uri . '/assets/js/map.js',
			[ 'leaflet-js' ],
			IP_THEME_VERSION,
			[ 'in_footer' => true, 'strategy' => 'defer' ]
		);
	}
}
add_action( 'wp_enqueue_scripts', 'ip_theme_enqueue_assets' );

/**
 * Helper seguro de opciones (funciona incluso si impactopositivo-core aún no está activado).
 */
function ip_opt( $key, $fallback = '' ) {
	if ( function_exists( 'ip_core_get_option' ) ) {
		return ip_core_get_option( $key, $fallback );
	}
	return $fallback;
}

/**
 * Idioma activo (compatible con Polylang; nunca marca EN por error en español por locale de WordPress).
 */
function ip_current_lang() {
	if ( function_exists( 'ip_core_current_lang' ) ) {
		return ip_core_current_lang();
	}
	if ( function_exists( 'pll_current_language' ) ) {
		$lang = pll_current_language( 'slug' );
		if ( $lang ) {
			return $lang;
		}
	}
	return 'es';
}

/**
 * Selector de idioma ES | EN compatible con Polylang.
 */
function ip_get_language_switcher_items() {
	if ( function_exists( 'pll_the_languages' ) ) {
		$langs = pll_the_languages( [ 'raw' => 1, 'hide_if_empty' => 0 ] );
		if ( is_array( $langs ) && ! empty( $langs ) ) {
			return $langs;
		}
	}
	// Fallback visual claro mientras se activa Polylang en WordPress.
	$current = ip_current_lang();
	return [
		'es' => [
			'slug'         => 'es',
			'name'         => 'Español',
			'url'          => home_url( '/' ),
			'current_lang' => ( 'es' === $current ),
		],
		'en' => [
			'slug'         => 'en',
			'name'         => 'English',
			'url'          => home_url( '/en/' ),
			'current_lang' => ( 'en' === $current ),
		],
	];
}

/**
 * Obtiene las 8 líneas de acción ordenadas en el idioma activo
 * (desde taxonomía WP o respaldo orientativo ES/EN si aún no se traducen los términos).
 */
function ip_get_action_lines() {
	$lang  = ip_current_lang();
	$terms = get_terms( [
		'taxonomy'   => 'linea_accion',
		'hide_empty' => false,
	] );

	if ( ! is_wp_error( $terms ) && ! empty( $terms ) ) {
		usort( $terms, function ( $a, $b ) {
			$oa = (int) get_term_meta( $a->term_id, '_ip_linea_order', true ) ?: 99;
			$ob = (int) get_term_meta( $b->term_id, '_ip_linea_order', true ) ?: 99;
			return $oa <=> $ob;
		} );
		return $terms;
	}

	// Respaldo orientativo bilingüe (si el plugin no está activo o si aún faltan los términos en inglés en Polylang).
	$defaults = function_exists( 'ip_core_get_default_action_lines' ) ? ip_core_get_default_action_lines() : [];
	$items    = [];
	foreach ( $defaults as $slug => $d ) {
		$items[] = (object) [
			'term_id'     => 0,
			'slug'        => $slug,
			'name'        => ( 'en' === $lang && ! empty( $d['name_en'] ) ) ? $d['name_en'] : $d['name'],
			'description' => ( 'en' === $lang && ! empty( $d['description_en'] ) ) ? $d['description_en'] : $d['description'],
			'count'       => 0,
			'kicker'      => ( 'en' === $lang && ! empty( $d['kicker_en'] ) ) ? $d['kicker_en'] : $d['kicker'],
			'accent'      => $d['accent'],
		];
	}
	return $items;
}

/**
 * URL de página por plantilla o slug (con traducción automática en Polylang para ES y EN).
 */
function ip_get_page_url( $slug, $template = '' ) {
	$lang = ip_current_lang();

	if ( $template ) {
		// Buscar primero una página con esta plantilla en el idioma actual; si no existe, buscar en cualquier idioma y traducirla.
		$query_args = [
			'post_type'      => 'page',
			'post_status'    => 'publish',
			'meta_key'       => '_wp_page_template',
			'meta_value'     => $template,
			'posts_per_page' => 1,
			'fields'         => 'ids',
		];
		$page_ids = get_posts( $query_args );

		if ( empty( $page_ids ) && function_exists( 'pll_get_post' ) ) {
			$query_args['lang'] = '';
			$page_ids           = get_posts( $query_args );
		}

		if ( ! empty( $page_ids ) ) {
			$pid = (int) $page_ids[0];
			if ( function_exists( 'pll_get_post' ) ) {
				$translated = pll_get_post( $pid, $lang );
				if ( $translated ) {
					$pid = (int) $translated;
				}
			}
			$link = get_permalink( $pid );
			if ( $link ) {
				return $link;
			}
		}
	}

	$page = get_page_by_path( $slug );
	if ( $page ) {
		$pid = $page->ID;
		if ( function_exists( 'pll_get_post' ) ) {
			$translated = pll_get_post( $pid, $lang );
			if ( $translated ) {
				$pid = (int) $translated;
			}
		}
		$link = get_permalink( $pid );
		if ( $link ) {
			return $link;
		}
	}

	return trailingslashit( ip_home_url() ) . trim( $slug, '/' ) . '/';
}

/**
 * Metadatos SEO, OpenGraph, canónica, favicons y JSON-LD (fallback si no hay plugin SEO activo).
 */
function ip_output_head_meta_and_schema() {
	$uri = get_template_directory_uri();

	// Favicons oficiales generados del logo de Impacto Positivo.
	echo '<link rel="icon" type="image/png" sizes="32x32" href="' . esc_url( $uri . '/assets/img/brand/favicon-32x32.png' ) . '">' . "\n";
	echo '<link rel="icon" type="image/png" sizes="192x192" href="' . esc_url( $uri . '/assets/img/brand/favicon-192x192.png' ) . '">' . "\n";
	echo '<link rel="apple-touch-icon" sizes="180x180" href="' . esc_url( $uri . '/assets/img/brand/apple-touch-icon.png' ) . '">' . "\n";

	$has_seo_plugin = function_exists( 'ip_core_has_external_seo_plugin' ) && ip_core_has_external_seo_plugin();
	$org_name       = ip_opt( 'org_name', 'Asociación Impacto Positivo' );
	$default_desc   = ip_opt( 'footer_summary', 'Asociación Impacto Positivo de Ecuador: proyectos participativos, biblioteca abierta y rendición de cuentas.' );
	$og_image       = $uri . '/assets/img/brand/og-default.png';
	$canonical      = home_url( add_query_arg( [], $GLOBALS['wp']->request ?? '' ) );
	$title          = wp_get_document_title();
	$description    = $default_desc;

	if ( is_singular() ) {
		$pid       = get_the_ID();
		$canonical = get_permalink( $pid );
		$custom_t  = get_post_meta( $pid, '_ip_seo_title', true );
		$custom_d  = get_post_meta( $pid, '_ip_seo_description', true );
		$custom_og = get_post_meta( $pid, '_ip_seo_og_image', true );
		$noindex   = get_post_meta( $pid, '_ip_seo_noindex', true );

		if ( $custom_t ) {
			$title = $custom_t;
		}
		if ( $custom_d ) {
			$description = $custom_d;
		} elseif ( has_excerpt( $pid ) ) {
			$description = wp_strip_all_tags( get_the_excerpt( $pid ) );
		}
		if ( $custom_og ) {
			$og_image = $custom_og;
		} elseif ( has_post_thumbnail( $pid ) ) {
			$og_image = get_the_post_thumbnail_url( $pid, 'large' );
		}
		if ( ! $has_seo_plugin && '1' === $noindex ) {
			echo '<meta name="robots" content="noindex, follow">' . "\n";
		}
	} elseif ( is_tax( 'linea_accion' ) ) {
		$term = get_queried_object();
		if ( $term && ! is_wp_error( $term ) ) {
			$canonical = get_term_link( $term );
			if ( ! empty( $term->description ) ) {
				$description = wp_strip_all_tags( $term->description );
			}
		}
	}

	$description = wp_trim_words( $description, 28, '…' );
	$locale      = ( 'en' === ip_current_lang() ) ? 'en_US' : 'es_EC';

	if ( ! $has_seo_plugin ) {
		echo '<meta name="description" content="' . esc_attr( $description ) . '">' . "\n";
		echo '<link rel="canonical" href="' . esc_url( $canonical ) . '">' . "\n";
		echo '<meta property="og:type" content="' . ( is_singular( 'post' ) ? 'article' : 'website' ) . '">' . "\n";
		echo '<meta property="og:site_name" content="' . esc_attr( $org_name ) . '">' . "\n";
		echo '<meta property="og:locale" content="' . esc_attr( $locale ) . '">' . "\n";
		echo '<meta property="og:title" content="' . esc_attr( $title ) . '">' . "\n";
		echo '<meta property="og:description" content="' . esc_attr( $description ) . '">' . "\n";
		echo '<meta property="og:url" content="' . esc_url( $canonical ) . '">' . "\n";
		echo '<meta property="og:image" content="' . esc_url( $og_image ) . '">' . "\n";
		echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
		echo '<meta name="twitter:title" content="' . esc_attr( $title ) . '">' . "\n";
		echo '<meta name="twitter:description" content="' . esc_attr( $description ) . '">' . "\n";
		echo '<meta name="twitter:image" content="' . esc_url( $og_image ) . '">' . "\n";
	}

	// Datos estructurados JSON-LD (NGO + WebSite + Article).
	$same_as = array_values( array_filter( [
		ip_opt( 'social_linkedin', '' ),
		ip_opt( 'social_youtube', '' ),
		ip_opt( 'social_instagram', '' ),
		ip_opt( 'social_facebook', '' ),
		ip_opt( 'social_x', '' ),
	] ) );

	$site_home = ip_home_url();
	$graph     = [
		[
			'@type'       => 'NGO',
			'@id'         => home_url( '/#organization' ),
			'name'        => $org_name,
			'url'         => $site_home,
			'logo'        => $uri . '/assets/img/brand/logo-ip-square-marine.png',
			'description' => $default_desc,
			'sameAs'      => $same_as,
		],
		[
			'@type'       => 'WebSite',
			'@id'         => home_url( '/#website' ),
			'url'         => $site_home,
			'name'        => $org_name,
			'inLanguage'  => ( 'en' === ip_current_lang() ) ? 'en' : 'es-EC',
			'publisher'   => [ '@id' => home_url( '/#organization' ) ],
		],
	];

	if ( is_singular( 'post' ) ) {
		$graph[] = [
			'@type'            => 'Article',
			'headline'         => get_the_title(),
			'datePublished'    => get_the_date( 'c' ),
			'dateModified'     => get_the_modified_date( 'c' ),
			'image'            => $og_image,
			'publisher'        => [ '@id' => home_url( '/#organization' ) ],
			'mainEntityOfPage' => $canonical,
		];
	}

	$schema = [
		'@context' => 'https://schema.org',
		'@graph'   => $graph,
	];
	echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
}
add_action( 'wp_head', 'ip_output_head_meta_and_schema', 5 );

/**
 * Filtro del título SEO personalizado cuando no hay plugin SEO externo.
 */
function ip_filter_document_title( $title_parts ) {
	if ( is_singular() && ! ( function_exists( 'ip_core_has_external_seo_plugin' ) && ip_core_has_external_seo_plugin() ) ) {
		$custom = get_post_meta( get_the_ID(), '_ip_seo_title', true );
		if ( $custom ) {
			$title_parts['title'] = $custom;
		}
	}
	return $title_parts;
}
add_filter( 'document_title_parts', 'ip_filter_document_title' );

/**
 * Migas de pan semánticas con marcado BreadcrumbList.
 */
function ip_render_breadcrumbs( $trail = [] ) {
	if ( empty( $trail ) ) {
		return;
	}
	echo '<nav class="ip-breadcrumbs" aria-label="' . esc_attr( ip_t( 'Ruta de navegación' ) ) . '">';
	echo '<ol itemscope itemtype="https://schema.org/BreadcrumbList">';
	$pos   = 1;
	$total = count( $trail );
	foreach ( $trail as $item ) {
		$is_last = ( $pos === $total );
		echo '<li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">';
		if ( ! $is_last && ! empty( $item['url'] ) ) {
			echo '<a itemprop="item" href="' . esc_url( $item['url'] ) . '"><span itemprop="name">' . esc_html( $item['label'] ) . '</span></a>';
			echo '<span class="ip-crumb-sep" aria-hidden="true">/</span>';
		} else {
			echo '<span itemprop="name" aria-current="page">' . esc_html( $item['label'] ) . '</span>';
		}
		echo '<meta itemprop="position" content="' . (int) $pos . '">';
		echo '</li>';
		$pos++;
	}
	echo '</ol></nav>';
}

/**
 * Proyectos de demostración locales en ES y EN (conservados como muestra editable al migrar).
 */
function ip_get_demo_projects() {
	$demo_img     = get_template_directory_uri() . '/assets/img/demo/';
	$projects_url = ip_archive_url( 'proyecto', 'proyectos' );

	if ( 'en' === ip_current_lang() ) {
		return [
			[
				'id'        => 0,
				'titulo'    => 'School Gardens & Community Nutrition in Monte Sinaí',
				'ubicacion' => 'Guayaquil, Guayas',
				'lat'       => -2.1125,
				'lng'       => -79.9920,
				'lineas'    => [ 'medio-ambiente-resiliencia', 'educacion-desarrollo-capacidades', 'salud-bienestar' ],
				'tags'      => [ 'Environment and Community Resilience', 'Education and Capacity Building' ],
				'modalidad' => 'crowdfunding',
				'estado'    => 'recaudacion',
				'extracto'  => 'Implementation of 4 agroecological school gardens to strengthen healthy nutrition and environmental education. [Demo project]',
				'recaudado' => 1850,
				'meta'      => 2500,
				'aliado'    => '',
				'img'       => $demo_img . 'proyecto-huertos.jpg',
				'url'       => $projects_url,
			],
			[
				'id'        => 0,
				'titulo'    => 'Solidarity Textile Workshop for Women Heads of Household',
				'ubicacion' => 'Durán, Guayas',
				'lat'       => -2.1730,
				'lng'       => -79.8325,
				'lineas'    => [ 'desarrollo-economico-solidario', 'genero-diversidad' ],
				'tags'      => [ 'Economic Development and Solidarity Economy', 'Gender and Diversity' ],
				'modalidad' => 'crowdfunding',
				'estado'    => 'recaudacion',
				'extracto'  => 'Provision of industrial sewing machines and cooperative management training for women entrepreneurs. [Demo project]',
				'recaudado' => 2400,
				'meta'      => 4000,
				'aliado'    => '',
				'img'       => $demo_img . 'proyecto-textil.jpg',
				'url'       => $projects_url,
			],
			[
				'id'        => 0,
				'titulo'    => 'Preventive Children’s Vision & Dental Health Brigades',
				'ubicacion' => 'Posorja, Guayas',
				'lat'       => -2.7105,
				'lng'       => -80.2450,
				'lineas'    => [ 'salud-bienestar', 'derechos-inclusion-proteccion' ],
				'tags'      => [ 'Health and Well-being', 'Rights, Inclusion and Protection' ],
				'modalidad' => 'institucional',
				'estado'    => 'ejecutado',
				'extracto'  => 'Preventive care and corrective eyeglasses provided with volunteer health professionals in rural schools. [Demo project]',
				'recaudado' => 0,
				'meta'      => 0,
				'aliado'    => 'Institutional funds + professional volunteers [Demo]',
				'img'       => $demo_img . 'proyecto-salud.jpg',
				'url'       => $projects_url,
			],
		];
	}

	return [
		[
			'id'        => 0,
			'titulo'    => 'Huertos Escolares y Nutrición Comunitaria en Monte Sinaí',
			'ubicacion' => 'Guayaquil, Guayas',
			'lat'       => -2.1125,
			'lng'       => -79.9920,
			'lineas'    => [ 'medio-ambiente-resiliencia', 'educacion-desarrollo-capacidades', 'salud-bienestar' ],
			'tags'      => [ 'Medio ambiente y resiliencia comunitaria', 'Educación y desarrollo de capacidades' ],
			'modalidad' => 'crowdfunding',
			'estado'    => 'recaudacion',
			'extracto'  => 'Implementación de 4 huertos agroecológicos escolares para fortalecer la alimentación saludable y educación ambiental. [Proyecto de demostración]',
			'recaudado' => 1850,
			'meta'      => 2500,
			'aliado'    => '',
			'img'       => $demo_img . 'proyecto-huertos.jpg',
			'url'       => $projects_url,
		],
		[
			'id'        => 0,
			'titulo'    => 'Taller Textil Solidario para Mujeres Jefas de Hogar',
			'ubicacion' => 'Durán, Guayas',
			'lat'       => -2.1730,
			'lng'       => -79.8325,
			'lineas'    => [ 'desarrollo-economico-solidario', 'genero-diversidad' ],
			'tags'      => [ 'Desarrollo económico y economía solidaria', 'Género y diversidad' ],
			'modalidad' => 'crowdfunding',
			'estado'    => 'recaudacion',
			'extracto'  => 'Dotación de máquinas de coser industriales y capacitación en gestión cooperativa para mujeres emprendedoras. [Proyecto de demostración]',
			'recaudado' => 2400,
			'meta'      => 4000,
			'aliado'    => '',
			'img'       => $demo_img . 'proyecto-textil.jpg',
			'url'       => $projects_url,
		],
		[
			'id'        => 0,
			'titulo'    => 'Brigadas Preventivas de Salud Visual y Dental Infantil',
			'ubicacion' => 'Posorja, Guayas',
			'lat'       => -2.7105,
			'lng'       => -80.2450,
			'lineas'    => [ 'salud-bienestar', 'derechos-inclusion-proteccion' ],
			'tags'      => [ 'Salud y bienestar', 'Derechos, inclusión y protección' ],
			'modalidad' => 'institucional',
			'estado'    => 'ejecutado',
			'extracto'  => 'Atención preventiva y entrega de lentes correctivos con profesionales aliados en escuelas rurales. [Proyecto de demostración]',
			'recaudado' => 0,
			'meta'      => 0,
			'aliado'    => 'Fondos institucionales + voluntariado profesional [Demo]',
			'img'       => $demo_img . 'proyecto-salud.jpg',
			'url'       => $projects_url,
		],
	];
}

/**
 * Etiquetas legibles de estado y modalidad de proyecto (bilingües).
 */
function ip_project_status_label( $status ) {
	$map = [
		'planificacion' => ip_t( 'En planificación' ),
		'recaudacion'   => ip_t( 'En recaudación' ),
		'ejecucion'     => ip_t( 'En ejecución' ),
		'ejecutado'     => ip_t( 'Ejecutado' ),
		'pausado'       => ip_t( 'Pausado' ),
	];
	return $map[ $status ] ?? ip_t( 'En ejecución' );
}

function ip_project_modality_label( $mod ) {
	$map = [
		'crowdfunding'  => ip_t( 'Recaudación comunitaria' ),
		'institucional' => ip_t( 'Fondos propios' ),
		'cooperacion'   => ip_t( 'Cooperación externa' ),
		'mixto'         => ip_t( 'Financiamiento mixto' ),
	];
	return $map[ $mod ] ?? ip_t( 'Proyecto institucional' );
}
