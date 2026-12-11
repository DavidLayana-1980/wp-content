<?php
/* Template Name: Nosotros y Mapa de Territorios */
get_header();

$intro   = ip_opt( 'nosotros_intro', '' );
$mision  = ip_opt( 'mision_draft', '' );
$vision  = ip_opt( 'vision_draft', '' );
$valores_raw = ip_opt( 'valores_draft', '' );
$valores = [];
foreach ( array_filter( array_map( 'trim', explode( "\n", (string) $valores_raw ) ) ) as $line ) {
	$parts = array_map( 'trim', explode( '|', $line, 2 ) );
	$valores[] = [
		'titulo' => $parts[0] ?? '',
		'desc'   => $parts[1] ?? '',
	];
}

// Alimentar el mapa automáticamente desde proyectos publicados que tengan lat/lng válidos.
$map_points = [];
$geo_query  = new WP_Query( [
	'post_type'      => 'proyecto',
	'posts_per_page' => 50,
	'meta_query'     => [
		[
			'key'     => '_ip_lat',
			'compare' => 'EXISTS',
		],
		[
			'key'     => '_ip_lng',
			'compare' => 'EXISTS',
		],
	],
] );

if ( $geo_query->have_posts() ) {
	while ( $geo_query->have_posts() ) {
		$geo_query->the_post();
		$pid = get_the_ID();
		$lat = get_post_meta( $pid, '_ip_lat', true );
		$lng = get_post_meta( $pid, '_ip_lng', true );
		if ( ! is_numeric( $lat ) || ! is_numeric( $lng ) ) {
			continue; // Los proyectos sin coordenadas válidas no rompen el mapa.
		}
		$terms    = get_the_terms( $pid, 'linea_accion' );
		$line_txt = ( $terms && ! is_wp_error( $terms ) ) ? implode( ' · ', wp_list_pluck( $terms, 'name' ) ) : '';
		$accent   = ( $terms && ! is_wp_error( $terms ) && isset( $terms[0]->term_id ) )
			? ( get_term_meta( $terms[0]->term_id, '_ip_linea_accent', true ) ?: '#158C9B' )
			: '#158C9B';

		$map_points[] = [
			'titulo'    => get_the_title(),
			'ubicacion' => get_post_meta( $pid, '_ip_ubicacion', true ) ?: 'Ecuador',
			'linea'     => $line_txt,
			'lat'       => (float) $lat,
			'lng'       => (float) $lng,
			'color'     => $accent,
			'url'       => get_permalink(),
			'linkLabel' => __( 'Ver ficha del proyecto →', 'impactopositivo' ),
		];
	}
	wp_reset_postdata();
}

// Si aún no hay proyectos con coordenadas en WP, usar los puntos demostrativos locales.
$using_demo_map = false;
if ( empty( $map_points ) ) {
	$using_demo_map = true;
	foreach ( ip_get_demo_projects() as $d ) {
		$map_points[] = [
			'titulo'    => $d['titulo'],
			'ubicacion' => $d['ubicacion'],
			'linea'     => implode( ' · ', $d['tags'] ),
			'lat'       => (float) $d['lat'],
			'lng'       => (float) $d['lng'],
			'color'     => '#158C9B',
			'url'       => $d['url'],
			'linkLabel' => __( 'Explorar proyectos →', 'impactopositivo' ),
		];
	}
}
?>

<main id="contenido-principal">
	<section class="ip-page-hero">
		<div class="ip-container">
			<?php
			ip_render_breadcrumbs( [
				[ 'label' => __( 'Inicio', 'impactopositivo' ), 'url' => home_url( '/' ) ],
				[ 'label' => __( 'Nosotros', 'impactopositivo' ) ],
			] );
			?>
			<span class="ip-kicker ip-kicker--on-dark"><?php esc_html_e( 'Identidad institucional', 'impactopositivo' ); ?></span>
			<h1><?php echo esc_html( ip_opt( 'org_name', 'Asociación Impacto Positivo' ) ); ?></h1>
			<p class="ip-page-hero__lead"><?php echo esc_html( $intro ); ?></p>
		</div>
	</section>

	<section class="ip-section">
		<div class="ip-container">
			<div class="ip-notice" style="margin-bottom:28px;">
				<strong><?php esc_html_e( 'Nota de revisión institucional:', 'impactopositivo' ); ?></strong>
				<?php esc_html_e( 'La misión, visión y valores que se muestran a continuación son borradores editables coherentes con las ocho líneas de acción, pendientes de aprobación formal de la organización desde WordPress → Impacto Positivo.', 'impactopositivo' ); ?>
			</div>

			<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,300px),1fr));gap:24px;margin-bottom:48px;">
				<article class="ip-card" style="padding:28px;">
					<span class="ip-kicker"><?php esc_html_e( 'Borrador editable', 'impactopositivo' ); ?></span>
					<h2><?php esc_html_e( 'Misión (propuesta)', 'impactopositivo' ); ?></h2>
					<p style="margin:0;color:var(--ip-muted-text);"><?php echo esc_html( $mision ); ?></p>
				</article>
				<article class="ip-card" style="padding:28px;">
					<span class="ip-kicker"><?php esc_html_e( 'Borrador editable', 'impactopositivo' ); ?></span>
					<h2><?php esc_html_e( 'Visión (propuesta)', 'impactopositivo' ); ?></h2>
					<p style="margin:0;color:var(--ip-muted-text);"><?php echo esc_html( $vision ); ?></p>
				</article>
			</div>

			<span class="ip-kicker"><?php esc_html_e( 'Principios orientadores (borrador editable)', 'impactopositivo' ); ?></span>
			<h2 style="margin-bottom:24px;"><?php esc_html_e( 'Valores propuestos', 'impactopositivo' ); ?></h2>
			<div class="ip-cards-grid">
				<?php foreach ( $valores as $v ) : ?>
					<article class="ip-card" style="padding:24px;">
						<h3 style="margin-bottom:8px;"><?php echo esc_html( $v['titulo'] ); ?></h3>
						<p style="margin:0;font-size:14px;color:var(--ip-muted-text);"><?php echo esc_html( $v['desc'] ); ?></p>
					</article>
				<?php endforeach; ?>
			</div>

			<?php if ( have_posts() ) : while ( have_posts() ) : the_post();
				if ( trim( get_the_content() ) ) : ?>
					<div style="margin-top:44px;max-width:74ch;"><?php the_content(); ?></div>
				<?php endif;
			endwhile; endif; ?>
		</div>
	</section>

	<section id="mapa-intervencion" class="ip-section ip-section--white">
		<div class="ip-container">
			<span class="ip-kicker"><?php esc_html_e( 'Presencia en territorio', 'impactopositivo' ); ?></span>
			<h2><?php esc_html_e( 'Mapa interactivo de proyectos', 'impactopositivo' ); ?></h2>
			<p style="max-width:68ch;color:var(--ip-muted-text);margin-bottom:24px;">
				<?php
				if ( $using_demo_map ) {
					esc_html_e( 'Mostrando ubicaciones demostrativas. Al ingresar latitud y longitud en cualquier proyecto en WordPress, el mapa se actualizará automáticamente y enlazará cada marcador a su ficha.', 'impactopositivo' );
				} else {
					esc_html_e( 'Selecciona cualquier proyecto del listado o haz clic en un marcador del mapa para ver su detalle y acceder a la ficha completa.', 'impactopositivo' );
				}
				?>
			</p>

			<div class="ip-map-layout">
				<div class="ip-map-list" role="region" aria-label="<?php esc_attr_e( 'Listado de proyectos georreferenciados', 'impactopositivo' ); ?>">
					<?php foreach ( $map_points as $idx => $p ) : ?>
						<button type="button" class="ip-map-item" data-point-index="<?php echo (int) $idx; ?>" aria-pressed="<?php echo 0 === $idx ? 'true' : 'false'; ?>">
							<span class="ip-meta-line"><?php echo esc_html( $p['linea'] ); ?></span>
							<strong style="display:block;font-size:16px;margin:4px 0;"><?php echo esc_html( $p['titulo'] ); ?></strong>
							<span style="font-size:13px;color:var(--ip-muted-text);"><?php echo esc_html( $p['ubicacion'] ); ?></span>
						</button>
					<?php endforeach; ?>
				</div>

				<div id="ip-territorio-map" role="region" aria-label="<?php esc_attr_e( 'Mapa interactivo de proyectos de Asociación Impacto Positivo', 'impactopositivo' ); ?>"></div>
			</div>

			<script type="application/json" id="ip-map-points-data"><?php echo wp_json_encode( $map_points, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ); ?></script>
		</div>
	</section>
</main>

<?php get_footer(); ?>
