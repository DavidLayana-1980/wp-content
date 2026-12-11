<?php
get_header();

$selected_linea = isset( $_GET['linea'] ) ? sanitize_title( wp_unslash( $_GET['linea'] ) ) : '';
$selected_est   = isset( $_GET['estado'] ) ? sanitize_key( wp_unslash( $_GET['estado'] ) ) : '';
$selected_mod   = isset( $_GET['modalidad'] ) ? sanitize_key( wp_unslash( $_GET['modalidad'] ) ) : '';
$paged          = max( 1, (int) get_query_var( 'paged' ) );

$args = [
	'post_type'      => 'proyecto',
	'posts_per_page' => 9,
	'paged'          => $paged,
];

if ( $selected_linea ) {
	$args['tax_query'] = [
		[
			'taxonomy' => 'linea_accion',
			'field'    => 'slug',
			'terms'    => $selected_linea,
		],
	];
}

$meta_query = [];
if ( $selected_est ) {
	$meta_query[] = [
		'key'   => '_ip_estado_proyecto',
		'value' => $selected_est,
	];
}
if ( $selected_mod ) {
	$meta_query[] = [
		'key'   => '_ip_tipo_financiamiento',
		'value' => $selected_mod,
	];
}
if ( ! empty( $meta_query ) ) {
	$args['meta_query'] = $meta_query;
}

$projects_query = new WP_Query( $args );
$lineas         = ip_get_action_lines();
$archive_url    = ip_archive_url( 'proyecto', 'proyectos' );
?>

<main id="contenido-principal">
	<section class="ip-page-hero">
		<div class="ip-container">
			<?php
			ip_render_breadcrumbs( [
				[ 'label' => ip_t( 'Inicio' ), 'url' => ip_home_url() ],
				[ 'label' => ip_t( 'Proyectos' ) ],
			] );
			?>
			<span class="ip-kicker ip-kicker--on-dark"><?php ip_te( 'Portafolio de territorio' ); ?></span>
			<h1><?php ip_te( 'Catálogo de proyectos' ); ?></h1>
			<p class="ip-page-hero__lead">
				<?php ip_te( 'Filtra las iniciativas por cualquiera de las ocho líneas de acción, estado de ejecución o modalidad de financiamiento.' ); ?>
			</p>
		</div>
	</section>

	<section class="ip-section">
		<div class="ip-container">
			<form method="get" action="<?php echo esc_url( $archive_url ); ?>" class="ip-filter-form" aria-label="<?php ip_ta( 'Filtrar proyectos' ); ?>">
				<div class="ip-field">
					<label for="f-linea"><?php ip_te( 'Línea de acción' ); ?></label>
					<select id="f-linea" name="linea">
						<option value=""><?php ip_te( 'Todas las líneas (8)' ); ?></option>
						<?php foreach ( $lineas as $l ) : ?>
							<option value="<?php echo esc_attr( $l->slug ); ?>" <?php selected( $selected_linea, $l->slug ); ?>>
								<?php echo esc_html( $l->name ); ?>
							</option>
						<?php endforeach; ?>
					</select>
				</div>

				<div class="ip-field">
					<label for="f-estado"><?php ip_te( 'Estado' ); ?></label>
					<select id="f-estado" name="estado">
						<option value=""><?php ip_te( 'Todos los estados' ); ?></option>
						<option value="planificacion" <?php selected( $selected_est, 'planificacion' ); ?>><?php ip_te( 'En planificación' ); ?></option>
						<option value="recaudacion" <?php selected( $selected_est, 'recaudacion' ); ?>><?php ip_te( 'En recaudación' ); ?></option>
						<option value="ejecucion" <?php selected( $selected_est, 'ejecucion' ); ?>><?php ip_te( 'En ejecución' ); ?></option>
						<option value="ejecutado" <?php selected( $selected_est, 'ejecutado' ); ?>><?php ip_te( 'Ejecutado' ); ?></option>
					</select>
				</div>

				<div class="ip-field">
					<label for="f-modalidad"><?php ip_te( 'Modalidad' ); ?></label>
					<select id="f-modalidad" name="modalidad">
						<option value=""><?php ip_te( 'Todas las modalidades' ); ?></option>
						<option value="crowdfunding" <?php selected( $selected_mod, 'crowdfunding' ); ?>><?php ip_te( 'Recaudación comunitaria' ); ?></option>
						<option value="institucional" <?php selected( $selected_mod, 'institucional' ); ?>><?php ip_te( 'Fondos propios' ); ?></option>
						<option value="cooperacion" <?php selected( $selected_mod, 'cooperacion' ); ?>><?php ip_te( 'Cooperación externa' ); ?></option>
						<option value="mixto" <?php selected( $selected_mod, 'mixto' ); ?>><?php ip_te( 'Financiamiento mixto' ); ?></option>
					</select>
				</div>

				<div style="display:flex;gap:8px;">
					<button type="submit" class="ip-btn ip-btn--navy" style="flex:1;"><?php ip_te( 'Filtrar' ); ?></button>
					<?php if ( $selected_linea || $selected_est || $selected_mod ) : ?>
						<a href="<?php echo esc_url( $archive_url ); ?>" class="ip-btn ip-btn--outline"><?php ip_te( 'Limpiar' ); ?></a>
					<?php endif; ?>
				</div>
			</form>

			<?php if ( $projects_query->have_posts() ) : ?>
				<div class="ip-cards-grid">
					<?php while ( $projects_query->have_posts() ) : $projects_query->the_post();
						$pid       = get_the_ID();
						$tipo      = get_post_meta( $pid, '_ip_tipo_financiamiento', true ) ?: 'crowdfunding';
						$estado    = get_post_meta( $pid, '_ip_estado_proyecto', true ) ?: 'recaudacion';
						$meta      = floatval( get_post_meta( $pid, '_ip_meta_usd', true ) );
						$recaudado = floatval( get_post_meta( $pid, '_ip_recaudado_usd', true ) );
						$ubicacion = get_post_meta( $pid, '_ip_ubicacion', true ) ?: 'Ecuador';
						$pct       = $meta > 0 ? min( 100, (int) round( ( $recaudado / $meta ) * 100 ) ) : 0;
						$terms     = get_the_terms( $pid, 'linea_accion' );
						$line_txt  = ( $terms && ! is_wp_error( $terms ) ) ? implode( ' · ', wp_list_pluck( $terms, 'name' ) ) : '';
						?>
						<article class="ip-card">
							<div class="ip-card__media">
								<?php if ( has_post_thumbnail() ) : ?>
									<?php the_post_thumbnail( 'medium_large', [ 'loading' => 'lazy', 'decoding' => 'async' ] ); ?>
								<?php else : ?>
									<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/demo/proyecto-huertos.jpg' ); ?>" alt="<?php the_title_attribute(); ?>" width="800" height="500" loading="lazy">
								<?php endif; ?>
							</div>
							<div class="ip-card__body">
								<div class="ip-meta-line">
									<?php echo esc_html( ip_project_modality_label( $tipo ) ); ?> · <?php echo esc_html( ip_project_status_label( $estado ) ); ?>
								</div>
								<div style="font-size:12.5px;color:var(--ip-muted-text);">
									<?php echo esc_html( $ubicacion ); ?><?php echo $line_txt ? ' · ' . esc_html( $line_txt ) : ''; ?>
								</div>
								<h2 class="ip-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
								<p class="ip-card__excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 22 ) ); ?></p>

								<?php if ( 'crowdfunding' === $tipo && $meta > 0 ) : ?>
									<div class="ip-progress" role="progressbar" aria-valuenow="<?php echo (int) $pct; ?>" aria-valuemin="0" aria-valuemax="100" aria-label="<?php ip_ta( 'Avance de recaudación' ); ?>">
										<div class="ip-progress__fill" style="width:<?php echo (int) $pct; ?>%;"></div>
									</div>
									<div class="ip-progress__stats ip-tabular">
										<span><strong>$<?php echo esc_html( number_format( $recaudado, 0 ) ); ?></strong> / $<?php echo esc_html( number_format( $meta, 0 ) ); ?></span>
										<span><?php echo (int) $pct; ?>%</span>
									</div>
									<button type="button" class="ip-btn ip-btn--gold ip-btn--full"
									        data-ip-donate="1"
									        data-dest-type="proyecto"
									        data-dest-id="<?php echo (int) $pid; ?>"
									        data-title="<?php the_title_attribute(); ?>">
										<?php ip_te( 'Apoyar este proyecto' ); ?>
									</button>
								<?php else : ?>
									<a href="<?php the_permalink(); ?>" class="ip-btn ip-btn--outline ip-btn--full">
										<?php ip_te( 'Ver ficha completa' ); ?>
									</a>
								<?php endif; ?>
							</div>
						</article>
					<?php endwhile; ?>
				</div>

				<?php
				echo '<nav class="navigation pagination" aria-label="' . esc_attr( ip_t( 'Paginación de proyectos' ) ) . '"><div class="nav-links">';
				echo wp_kses_post( paginate_links( [
					'total'   => $projects_query->max_num_pages,
					'current' => $paged,
				] ) );
				echo '</div></nav>';
				wp_reset_postdata();
				?>
			<?php elseif ( ! $selected_linea && ! $selected_est && ! $selected_mod ) : ?>
				<div class="ip-notice" style="margin-bottom:24px;">
					<?php ip_te( 'A continuación se muestran proyectos de demostración. En cuanto el equipo publique proyectos reales en WordPress (Proyectos → Añadir nuevo), reemplazarán automáticamente esta muestra.' ); ?>
				</div>
				<div class="ip-cards-grid">
					<?php foreach ( ip_get_demo_projects() as $d ) :
						$pct = $d['meta'] > 0 ? min( 100, (int) round( ( $d['recaudado'] / $d['meta'] ) * 100 ) ) : 0;
						?>
						<article class="ip-card">
							<div class="ip-card__media">
								<img src="<?php echo esc_url( $d['img'] ); ?>" alt="<?php echo esc_attr( $d['titulo'] ); ?>" width="800" height="500" loading="lazy">
							</div>
							<div class="ip-card__body">
								<div class="ip-meta-line"><?php echo esc_html( ip_project_modality_label( $d['modalidad'] ) ); ?> · <?php echo esc_html( ip_project_status_label( $d['estado'] ) ); ?></div>
								<div style="font-size:12.5px;color:var(--ip-muted-text);"><?php echo esc_html( $d['ubicacion'] ); ?></div>
								<h2 class="ip-card__title"><?php echo esc_html( $d['titulo'] ); ?></h2>
								<p class="ip-card__excerpt"><?php echo esc_html( $d['extracto'] ); ?></p>
								<?php if ( 'crowdfunding' === $d['modalidad'] && $d['meta'] > 0 ) : ?>
									<div class="ip-progress" role="progressbar" aria-valuenow="<?php echo (int) $pct; ?>" aria-valuemin="0" aria-valuemax="100">
										<div class="ip-progress__fill" style="width:<?php echo (int) $pct; ?>%;"></div>
									</div>
									<div class="ip-progress__stats ip-tabular">
										<span><strong>$<?php echo esc_html( number_format( $d['recaudado'], 0 ) ); ?></strong> / $<?php echo esc_html( number_format( $d['meta'], 0 ) ); ?></span>
										<span><?php echo (int) $pct; ?>%</span>
									</div>
									<button type="button" class="ip-btn ip-btn--gold ip-btn--full" data-ip-donate="1" data-dest-type="proyecto" data-dest-id="0" data-title="<?php echo esc_attr( $d['titulo'] ); ?>">
										<?php ip_te( 'Apoyar este proyecto' ); ?>
									</button>
								<?php endif; ?>
							</div>
						</article>
					<?php endforeach; ?>
				</div>
			<?php else : ?>
				<div class="ip-notice">
					<p style="margin-bottom:12px;"><?php ip_te( 'No hay proyectos publicados con la combinación de filtros seleccionada.' ); ?></p>
					<a href="<?php echo esc_url( $archive_url ); ?>" class="ip-btn ip-btn--outline"><?php ip_te( 'Mostrar todos los proyectos' ); ?></a>
				</div>
			<?php endif; ?>
		</div>
	</section>
</main>

<?php get_footer(); ?>
