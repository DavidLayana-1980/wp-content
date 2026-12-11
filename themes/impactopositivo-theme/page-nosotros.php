<?php
/* Template Name: Nosotros y Mapa de Territorios */
get_header();

$intro       = ip_opt( 'nosotros_intro', '' );
$mision      = ip_opt( 'mision_draft', '' );
$vision      = ip_opt( 'vision_draft', '' );
$valores_raw = ip_opt( 'valores_draft', '' );
$valores     = [];
foreach ( array_filter( array_map( 'trim', explode( "\n", (string) $valores_raw ) ) ) as $line ) {
	$parts     = array_map( 'trim', explode( '|', $line, 2 ) );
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
			continue;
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
			'linkLabel' => ip_t( 'Ver ficha del proyecto →' ),
		];
	}
	wp_reset_postdata();
}

if ( empty( $map_points ) ) {
	foreach ( ip_get_demo_projects() as $d ) {
		$map_points[] = [
			'titulo'    => $d['titulo'],
			'ubicacion' => $d['ubicacion'],
			'linea'     => implode( ' · ', $d['tags'] ),
			'lat'       => (float) $d['lat'],
			'lng'       => (float) $d['lng'],
			'color'     => '#158C9B',
			'url'       => $d['url'],
			'linkLabel' => ip_t( 'Explorar proyectos →' ),
		];
	}
}

// Gobernanza y Equipo (bloque condicional: solo se muestra cuando hay perfiles publicados).
$team_groups = [
	'directorio' => [ 'title' => ip_t( 'Directorio' ), 'items' => [] ],
	'equipo'     => [ 'title' => ip_t( 'Equipo técnico y operativo' ), 'items' => [] ],
	'consejo'    => [ 'title' => ip_t( 'Consejo asesor' ), 'items' => [] ],
];
$team_query = new WP_Query( [
	'post_type'      => 'miembro_equipo',
	'posts_per_page' => 36,
	'orderby'        => 'menu_order title',
	'order'          => 'ASC',
] );
$has_team = false;
if ( $team_query->have_posts() ) {
	while ( $team_query->have_posts() ) {
		$team_query->the_post();
		$mid   = get_the_ID();
		$grupo = get_post_meta( $mid, '_ip_miembro_grupo', true ) ?: 'equipo';
		if ( ! isset( $team_groups[ $grupo ] ) ) {
			$grupo = 'equipo';
		}
		$team_groups[ $grupo ]['items'][] = [
			'name'     => get_the_title(),
			'role'     => get_post_meta( $mid, '_ip_miembro_cargo', true ),
			'bio'      => has_excerpt() ? get_the_excerpt() : wp_trim_words( wp_strip_all_tags( get_the_content() ), 28 ),
			'photo'    => get_the_post_thumbnail_url( $mid, 'medium' ),
			'linkedin' => get_post_meta( $mid, '_ip_miembro_linkedin', true ),
		];
		$has_team = true;
	}
	wp_reset_postdata();
}

// Aliados y cooperación (bloque condicional: solo se muestra cuando hay aliados publicados).
$aliados_query = new WP_Query( [
	'post_type'      => 'aliado',
	'posts_per_page' => 24,
	'orderby'        => 'menu_order title',
	'order'          => 'ASC',
] );
?>

<main id="contenido-principal">
	<section class="ip-page-hero">
		<div class="ip-container">
			<?php
			ip_render_breadcrumbs( [
				[ 'label' => ip_t( 'Inicio' ), 'url' => ip_home_url() ],
				[ 'label' => ip_t( 'Nosotros' ) ],
			] );
			?>
			<span class="ip-kicker ip-kicker--on-dark"><?php ip_te( 'Identidad institucional' ); ?></span>
			<h1><?php echo esc_html( ip_opt( 'org_name', 'Asociación Impacto Positivo' ) ); ?></h1>
			<p class="ip-page-hero__lead"><?php echo esc_html( $intro ); ?></p>
		</div>
	</section>

	<section class="ip-section">
		<div class="ip-container">
			<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,300px),1fr));gap:24px;margin-bottom:48px;">
				<article class="ip-card" style="padding:28px;">
					<h2><?php ip_te( 'Misión' ); ?></h2>
					<p style="margin:0;color:var(--ip-muted-text);"><?php echo esc_html( $mision ); ?></p>
				</article>
				<article class="ip-card" style="padding:28px;">
					<h2><?php ip_te( 'Visión' ); ?></h2>
					<p style="margin:0;color:var(--ip-muted-text);"><?php echo esc_html( $vision ); ?></p>
				</article>
			</div>

			<span class="ip-kicker"><?php ip_te( 'Principios orientadores' ); ?></span>
			<h2 style="margin-bottom:24px;"><?php ip_te( 'Nuestros valores' ); ?></h2>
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

	<?php if ( $has_team ) : ?>
		<section id="gobernanza" class="ip-section ip-section--white">
			<div class="ip-container">
				<span class="ip-kicker"><?php ip_te( 'Gobernanza y liderazgo' ); ?></span>
				<h2 style="margin-bottom:28px;"><?php ip_te( 'Quiénes integran Asociación Impacto Positivo' ); ?></h2>

				<?php foreach ( $team_groups as $group ) :
					if ( empty( $group['items'] ) ) {
						continue;
					}
					?>
					<h3 style="font-size:1.25rem;margin:28px 0 16px;"><?php echo esc_html( $group['title'] ); ?></h3>
					<div class="ip-team-grid">
						<?php foreach ( $group['items'] as $member ) : ?>
							<article class="ip-team-card">
								<?php if ( $member['photo'] ) : ?>
									<div class="ip-team-card__photo">
										<img src="<?php echo esc_url( $member['photo'] ); ?>" alt="<?php echo esc_attr( $member['name'] ); ?>" loading="lazy">
									</div>
								<?php endif; ?>
								<div class="ip-team-card__body">
									<h4 class="ip-team-card__name"><?php echo esc_html( $member['name'] ); ?></h4>
									<?php if ( $member['role'] ) : ?>
										<div class="ip-team-card__role"><?php echo esc_html( $member['role'] ); ?></div>
									<?php endif; ?>
									<?php if ( $member['bio'] ) : ?>
										<p class="ip-team-card__bio"><?php echo esc_html( $member['bio'] ); ?></p>
									<?php endif; ?>
									<?php if ( $member['linkedin'] ) : ?>
										<a href="<?php echo esc_url( $member['linkedin'] ); ?>" target="_blank" rel="noopener noreferrer" class="ip-link-inline" style="font-size:13px;">
											<?php ip_te( 'Ver perfil profesional →' ); ?>
										</a>
									<?php endif; ?>
								</div>
							</article>
						<?php endforeach; ?>
					</div>
				<?php endforeach; ?>
			</div>
		</section>
	<?php endif; ?>

	<section id="mapa-intervencion" class="ip-section <?php echo $has_team ? '' : 'ip-section--white'; ?>">
		<div class="ip-container">
			<span class="ip-kicker"><?php ip_te( 'Presencia en territorio' ); ?></span>
			<h2><?php ip_te( 'Mapa interactivo de proyectos' ); ?></h2>
			<p style="max-width:68ch;color:var(--ip-muted-text);margin-bottom:24px;">
				<?php ip_te( 'Selecciona cualquier proyecto del listado o haz clic en un marcador del mapa para ver su detalle y acceder a la ficha completa.' ); ?>
			</p>

			<div class="ip-map-layout">
				<div class="ip-map-list" role="region" aria-label="<?php ip_ta( 'Listado de proyectos georreferenciados' ); ?>">
					<?php foreach ( $map_points as $idx => $p ) : ?>
						<button type="button" class="ip-map-item" data-point-index="<?php echo (int) $idx; ?>" aria-pressed="<?php echo 0 === $idx ? 'true' : 'false'; ?>">
							<span class="ip-meta-line"><?php echo esc_html( $p['linea'] ); ?></span>
							<strong style="display:block;font-size:16px;margin:4px 0;"><?php echo esc_html( $p['titulo'] ); ?></strong>
							<span style="font-size:13px;color:var(--ip-muted-text);"><?php echo esc_html( $p['ubicacion'] ); ?></span>
						</button>
					<?php endforeach; ?>
				</div>

				<div id="ip-territorio-map" role="region" aria-label="<?php ip_ta( 'Mapa interactivo de proyectos de Asociación Impacto Positivo' ); ?>"></div>
			</div>

			<script type="application/json" id="ip-map-points-data"><?php echo wp_json_encode( $map_points, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ); ?></script>
		</div>
	</section>

	<?php if ( $aliados_query->have_posts() ) : ?>
		<section id="aliados-institucionales" class="ip-section ip-section--white">
			<div class="ip-container">
				<span class="ip-kicker"><?php ip_te( 'Red de colaboración' ); ?></span>
				<h2 style="margin-bottom:24px;"><?php ip_te( 'Organizaciones aliadas y cooperación' ); ?></h2>
				<div class="ip-allies-grid">
					<?php while ( $aliados_query->have_posts() ) : $aliados_query->the_post();
						$a_url = get_post_meta( get_the_ID(), '_ip_aliado_url', true );
						?>
						<div class="ip-ally-item">
							<?php if ( $a_url ) : ?><a href="<?php echo esc_url( $a_url ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php the_title_attribute(); ?>"><?php endif; ?>
							<?php if ( has_post_thumbnail() ) : ?>
								<?php the_post_thumbnail( 'medium', [ 'loading' => 'lazy', 'alt' => get_the_title() ] ); ?>
							<?php else : ?>
								<span class="ip-ally-item__name"><?php the_title(); ?></span>
							<?php endif; ?>
							<?php if ( $a_url ) : ?></a><?php endif; ?>
						</div>
					<?php endwhile; ?>
				</div>
			</div>
		</section>
		<?php wp_reset_postdata(); ?>
	<?php endif; ?>
</main>

<?php get_footer(); ?>
