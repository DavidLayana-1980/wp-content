<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'IP_THEME_VERSION', '2.2.0' );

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
 * Parsea las equivalencias de impacto por monto configuradas en el panel (Monto | Descripción).
 */
function ip_get_impact_anchors() {
	$raw     = trim( (string) ip_opt( 'donate_impact_anchors', '' ) );
	$anchors = [];
	if ( '' === $raw ) {
		return $anchors;
	}
	foreach ( preg_split( '/\r\n|\r|\n/', $raw ) as $line ) {
		$parts = array_map( 'trim', explode( '|', $line, 2 ) );
		if ( count( $parts ) === 2 ) {
			$amt = (int) preg_replace( '/[^\d]/', '', $parts[0] );
			if ( $amt > 0 && '' !== $parts[1] ) {
				$anchors[ (string) $amt ] = $parts[1];
			}
		}
	}
	return $anchors;
}

/**
 * Encolado limpio de hojas de estilo autohospedadas, scripts, Turnstile opcional y Leaflet condicional.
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

	// Cloudflare Turnstile (solo si el equipo configuró ambas llaves en el panel).
	$turnstile_site   = trim( (string) ip_opt( 'turnstile_site_key', '' ) );
	$turnstile_secret = trim( (string) ip_opt( 'turnstile_secret_key', '' ) );
	if ( '' !== $turnstile_site && '' !== $turnstile_secret ) {
		wp_enqueue_script(
			'cf-turnstile',
			'https://challenges.cloudflare.com/turnstile/v0/api.js',
			[],
			null,
			[ 'in_footer' => true, 'strategy' => 'defer' ]
		);
	}

	$amounts_raw = ip_opt( 'donate_amounts', '15,30,60,100' );
	$amounts     = array_values( array_filter( array_map( 'intval', explode( ',', $amounts_raw ) ) ) );
	if ( empty( $amounts ) ) {
		$amounts = [ 15, 30, 60, 100 ];
	}

	// Líneas de acción y proyectos activos para poblar el sub-selector del modal de donación.
	$modal_lines = [];
	foreach ( ip_get_action_lines() as $ln ) {
		$modal_lines[] = [
			'id'    => (int) ( $ln->term_id ?? 0 ),
			'label' => (string) $ln->name,
		];
	}

	$modal_projects = [];
	$proj_posts     = get_posts( [
		'post_type'      => [ 'proyecto', 'campana' ],
		'post_status'    => 'publish',
		'posts_per_page' => 40,
		'orderby'        => 'title',
		'order'          => 'ASC',
	] );
	foreach ( $proj_posts as $pp ) {
		$modal_projects[] = [
			'id'    => (int) $pp->ID,
			'label' => get_the_title( $pp->ID ),
		];
	}

	wp_localize_script( 'ip-main-js', 'IP_CONFIG', [
		'ajaxUrl'          => admin_url( 'admin-ajax.php' ),
		'donationNonce'    => wp_create_nonce( 'ip_donation_nonce' ),
		'contactNonce'     => wp_create_nonce( 'ip_contact_nonce' ),
		'lang'             => ip_current_lang(),
		'suggestedAmounts' => $amounts,
		'actionLines'      => $modal_lines,
		'projects'         => $modal_projects,
		'impactAnchors'    => ip_get_impact_anchors(),
		'strings'          => [
			'submitting'        => ip_t( 'Registrando solicitud…' ),
			'submitDonation'    => ip_t( 'Registrar y continuar con mi aporte' ),
			'submitContact'     => ip_t( 'Enviar mensaje' ),
			'networkError'      => ip_t( 'No se pudo conectar con el servidor. Intenta nuevamente.' ),
			'openGateway'       => ip_t( 'Continuar en pasarela de pago' ),
			'defaultModalTitle' => ip_t( 'Apoyar a Impacto Positivo' ),
			'defaultDestLabel'  => ip_t( 'Donación general' ),
			'mapProjectLink'    => ip_t( 'Ver ficha del proyecto' ),
			'selectLine'        => ip_t( 'Selecciona una línea de acción' ),
			'selectProject'     => ip_t( 'Selecciona un proyecto o campaña' ),
			'refCodeLabel'      => ip_t( 'Código de referencia' ),
			'copyRef'           => ip_t( 'Copiar código' ),
			'copyBank'          => ip_t( 'Copiar datos bancarios' ),
			'copied'            => ip_t( 'Copiado' ),
			'sendWhatsapp'      => ip_t( 'Enviar comprobante por WhatsApp' ),
			'lopdpRequired'     => ip_t( 'Por favor confirma tu consentimiento de privacidad para continuar.' ),
			'linkCopied'        => ip_t( 'Enlace copiado' ),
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

function ip_lang() {
	return ip_current_lang();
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
 * Obtiene las 8 líneas de acción ordenadas en el idioma activo.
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
 * Renderiza etiquetas editoriales sobrias de los Objetivos de Desarrollo Sostenible (Agenda 2030).
 */
function ip_render_ods_badges( $ods_csv, $on_dark = false ) {
	$nums = array_values( array_unique( array_filter( array_map( 'absint', explode( ',', (string) $ods_csv ) ), function ( $n ) {
		return $n >= 1 && $n <= 17;
	} ) ) );
	if ( empty( $nums ) ) {
		return;
	}
	sort( $nums );

	$lang = ip_current_lang();
	$names_es = [
		1  => 'Fin de la pobreza',
		2  => 'Hambre cero',
		3  => 'Salud y bienestar',
		4  => 'Educación de calidad',
		5  => 'Igualdad de género',
		6  => 'Agua limpia y saneamiento',
		7  => 'Energía asequible',
		8  => 'Trabajo decente',
		9  => 'Innovación e infraestructura',
		10 => 'Reducción de desigualdades',
		11 => 'Comunidades sostenibles',
		12 => 'Consumo responsable',
		13 => 'Acción por el clima',
		14 => 'Vida submarina',
		15 => 'Ecosistemas terrestres',
		16 => 'Paz, justicia e instituciones',
		17 => 'Alianzas para los objetivos',
	];
	$names_en = [
		1  => 'No Poverty',
		2  => 'Zero Hunger',
		3  => 'Good Health & Well-Being',
		4  => 'Quality Education',
		5  => 'Gender Equality',
		6  => 'Clean Water & Sanitation',
		7  => 'Affordable Clean Energy',
		8  => 'Decent Work & Growth',
		9  => 'Industry & Innovation',
		10 => 'Reduced Inequalities',
		11 => 'Sustainable Communities',
		12 => 'Responsible Consumption',
		13 => 'Climate Action',
		14 => 'Life Below Water',
		15 => 'Life on Land',
		16 => 'Peace, Justice & Institutions',
		17 => 'Partnerships for the Goals',
	];
	$colors = [
		1 => '#E5243B', 2 => '#DDA63A', 3 => '#4C9F38', 4 => '#C5192D',
		5 => '#FF3A21', 6 => '#26BDE2', 7 => '#FCC30B', 8 => '#A21942',
		9 => '#FD6925', 10 => '#DD1367', 11 => '#FD9D24', 12 => '#BF8B2E',
		13 => '#3F7E44', 14 => '#0A97D9', 15 => '#56C02B', 16 => '#00689D',
		17 => '#19486A',
	];
	$prefix = ( 'en' === $lang ) ? 'SDG' : 'ODS';
	$names  = ( 'en' === $lang ) ? $names_en : $names_es;

	echo '<ul class="ip-ods-list" aria-label="' . esc_attr( ip_t( 'Objetivos de Desarrollo Sostenible (Agenda 2030)' ) ) . '">';
	foreach ( $nums as $n ) {
		$cls = $on_dark ? 'ip-ods-badge ip-ods-badge--dark' : 'ip-ods-badge';
		$col = $colors[ $n ] ?? '#158C9B';
		$lbl = $names[ $n ] ?? '';
		echo '<li class="' . esc_attr( $cls ) . '">';
		echo '<span class="ip-ods-dot" style="background:' . esc_attr( $col ) . ';" aria-hidden="true"></span>';
		echo '<span><strong>' . esc_html( $prefix . ' ' . $n ) . '</strong>' . ( $lbl ? ' · ' . esc_html( $lbl ) : '' ) . '</span>';
		echo '</li>';
	}
	echo '</ul>';
}

/**
 * Barra ligera de difusión sin scripts de terceros (WhatsApp, LinkedIn, Correo y Copiar enlace).
 */
function ip_render_share_bar( $title, $url ) {
	if ( ! $url ) {
		return;
	}
	$enc_url   = rawurlencode( $url );
	$enc_title = rawurlencode( $title );
	$wa_href   = 'https://wa.me/?text=' . rawurlencode( $title . ' — ' . $url );
	$li_href   = 'https://www.linkedin.com/sharing/share-offsite/?url=' . $enc_url;
	$mail_href = 'mailto:?subject=' . $enc_title . '&body=' . $enc_url;
	?>
	<div class="ip-share-bar" aria-label="<?php ip_ta( 'Compartir esta iniciativa' ); ?>">
		<span class="ip-share-bar__label"><?php ip_te( 'Compartir:' ); ?></span>
		<div class="ip-share-bar__links">
			<a href="<?php echo esc_url( $wa_href ); ?>" target="_blank" rel="noopener noreferrer" class="ip-share-btn">WhatsApp</a>
			<a href="<?php echo esc_url( $li_href ); ?>" target="_blank" rel="noopener noreferrer" class="ip-share-btn">LinkedIn</a>
			<a href="<?php echo esc_url( $mail_href ); ?>" class="ip-share-btn"><?php ip_te( 'Correo' ); ?></a>
			<button type="button" class="ip-share-btn ip-copy-link-btn" data-copy-url="<?php echo esc_url( $url ); ?>"><?php ip_te( 'Copiar enlace' ); ?></button>
		</div>
	</div>
	<?php
}

/**
 * Metadatos SEO, OpenGraph, canónica, favicons y JSON-LD enriquecido (NGO + DonateAction + WebSite + Article).
 */
function ip_output_head_meta_and_schema() {
	$uri = get_template_directory_uri();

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

	// Datos estructurados JSON-LD (NGO + DonateAction + WebSite + Article).
	$same_as = array_values( array_filter( [
		ip_opt( 'social_linkedin', '' ),
		ip_opt( 'social_youtube', '' ),
		ip_opt( 'social_instagram', '' ),
		ip_opt( 'social_facebook', '' ),
		ip_opt( 'social_x', '' ),
	] ) );

	$site_home = ip_home_url();
	$donar_url = ip_get_page_url( 'donar', 'page-donar.php' );
	$org_node  = [
		'@type'           => 'NGO',
		'@id'             => home_url( '/#organization' ),
		'name'            => $org_name,
		'url'             => $site_home,
		'logo'            => $uri . '/assets/img/brand/logo-ip-square-marine.png',
		'description'     => $default_desc,
		'sameAs'          => $same_as,
		'potentialAction' => [
			'@type'  => 'DonateAction',
			'target' => $donar_url,
		],
	];

	$legal_ruc     = trim( (string) ip_opt( 'legal_ruc', '' ) );
	$founded_year  = trim( (string) ip_opt( 'legal_founded_year', '' ) );
	$contact_email = trim( (string) ip_opt( 'contact_email', '' ) );
	if ( '' !== $legal_ruc ) {
		$org_node['taxID'] = $legal_ruc;
	}
	if ( '' !== $founded_year ) {
		$org_node['foundingDate'] = $founded_year;
	}
	if ( '' !== $contact_email ) {
		$org_node['email'] = $contact_email;
	}

	$graph = [
		$org_node,
		[
			'@type'      => 'WebSite',
			'@id'        => home_url( '/#website' ),
			'url'        => $site_home,
			'name'       => $org_name,
			'inLanguage' => ( 'en' === ip_current_lang() ) ? 'en' : 'es-EC',
			'publisher'  => [ '@id' => home_url( '/#organization' ) ],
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
 * Proyectos referenciales iniciales en ES y EN (se reemplazan automáticamente en cuanto el equipo publica proyectos).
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
				'extracto'  => 'Implementation of agroecological school gardens to strengthen healthy nutrition and environmental education.',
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
				'extracto'  => 'Provision of industrial sewing machines and cooperative management training for women entrepreneurs.',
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
				'extracto'  => 'Preventive care and corrective eyeglasses provided with volunteer health professionals in rural schools.',
				'recaudado' => 0,
				'meta'      => 0,
				'aliado'    => 'Institutional funds and allied volunteer professionals',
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
			'extracto'  => 'Implementación de huertos agroecológicos escolares para fortalecer la alimentación saludable y la educación ambiental.',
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
			'extracto'  => 'Dotación de máquinas de coser industriales y capacitación en gestión cooperativa para mujeres emprendedoras.',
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
			'extracto'  => 'Atención preventiva y entrega de lentes correctivos con profesionales aliados en escuelas rurales.',
			'recaudado' => 0,
			'meta'      => 0,
			'aliado'    => 'Fondos institucionales y voluntariado profesional',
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
