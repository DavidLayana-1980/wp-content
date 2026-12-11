<?php
get_header();
$term         = get_queried_object();
$kicker       = $term && isset( $term->term_id ) ? get_term_meta( $term->term_id, '_ip_linea_kicker', true ) : '';
$term_ods     = $term && isset( $term->term_id ) ? get_term_meta( $term->term_id, '_ip_linea_ods', true ) : '';
$paged        = max( 1, (int) get_query_var( 'paged' ) );
$projects_url = ip_archive_url( 'proyecto', 'proyectos' );
$contacto_url = ip_get_page_url( 'contacto', 'page-contacto.php' );
?>

<main id="contenido-principal">
	<section class="ip-page-hero">
		<div class="ip-container">
			<?php
			ip_render_breadcrumbs( [
				[ 'label' => ip_t( 'Inicio' ), 'url' => ip_home_url() ],
				[ 'label' => ip_t( 'Proyectos' ), 'url' => $projects_url ],
				[ 'label' => $term->name ?? '' ],
			] );
			?>
			<span class="ip-kicker ip-kicker--on-dark">
				<?php echo esc_html( $kicker ?: ip_t( 'Línea de Acción' ) ); ?>
			</span>
			<h1><?php echo esc_html( $term->name ?? '' ); ?></h1>
			<?php if ( ! empty( $term->description ) ) : ?>
				<p class="ip-page-hero__lead"><?php echo esc_html( $term->description ); ?></p>
			<?php endif; ?>
			<?php if ( $term_ods && function_exists( 'ip_render_ods_badges' ) ) : ?>
				<div style="margin-top:16px;">
					<?php ip_render_ods_badges( $term_ods, true ); ?>
				</div>
			<?php endif; ?>
			<div style="margin-top:20px;display:flex;flex-wrap:wrap;gap:12px;">
				<button type="button" class="ip-btn ip-btn--gold"
				        data-ip-donate="1"
				        data-dest-type="linea"
				        data-dest-id="<?php echo (int) ( $term->term_id ?? 0 ); ?>"
				        data-title="<?php echo esc_attr( $term->name ?? '' ); ?>">
					<?php ip_te( 'Apoyar esta línea de acción' ); ?>
				</button>
				<a href="<?php echo esc_url( add_query_arg( 'motivo', 'alianza', $contacto_url ) ); ?>" class="ip-btn ip-btn--outline-light">
					<?php ip_te( 'Proponer una alianza en esta línea' ); ?>
				</a>
			</div>
		</div>
	</section>

	<section class="ip-section">
		<div class="ip-container">
			<div class="ip-section-head">
				<h2 style="margin:0;"><?php ip_te( 'Proyectos vinculados a esta línea' ); ?></h2>
				<a href="<?php echo esc_url( add_query_arg( 'linea', $term->slug ?? '', $projects_url ) ); ?>" class="ip-link-inline">
					<?php ip_te( 'Abrir en catálogo con filtros →' ); ?>
				</a>
			</div>

			<?php
			$proyectos_linea = new WP_Query( [
				'post_type'      => 'proyecto',
				'posts_per_page' => 6,
				'paged'          => $paged,
				'tax_query'      => [
					[
						'taxonomy' => 'linea_accion',
						'field'    => 'term_id',
						'terms'    => $term->term_id ?? 0,
					],
				],
			] );
			if ( $proyectos_linea->have_posts() ) : ?>
				<div class="ip-cards-grid">
					<?php while ( $proyectos_linea->have_posts() ) : $proyectos_linea->the_post();
						$pid       = get_the_ID();
						$tipo      = get_post_meta( $pid, '_ip_tipo_financiamiento', true ) ?: 'crowdfunding';
						$estado    = get_post_meta( $pid, '_ip_estado_proyecto', true ) ?: 'recaudacion';
						$meta      = floatval( get_post_meta( $pid, '_ip_meta_usd', true ) );
						$recaudado = floatval( get_post_meta( $pid, '_ip_recaudado_usd', true ) );
						$ubicacion = get_post_meta( $pid, '_ip_ubicacion', true ) ?: 'Ecuador';
						$pct       = $meta > 0 ? min( 100, (int) round( ( $recaudado / $meta ) * 100 ) ) : 0;
						?>
						<article class="ip-card">
							<div class="ip-card__media">
								<?php if ( has_post_thumbnail() ) : ?>
									<?php the_post_thumbnail( 'medium_large', [ 'loading' => 'lazy' ] ); ?>
								<?php else : ?>
									<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/demo/proyecto-huertos.jpg' ); ?>" alt="<?php the_title_attribute(); ?>" width="800" height="500" loading="lazy">
								<?php endif; ?>
							</div>
							<div class="ip-card__body">
								<div class="ip-meta-line"><?php echo esc_html( ip_project_status_label( $estado ) ); ?> · <?php echo esc_html( $ubicacion ); ?></div>
								<h3 class="ip-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
								<p class="ip-card__excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 22 ) ); ?></p>
								<?php if ( 'crowdfunding' === $tipo && $meta > 0 ) : ?>
									<div class="ip-progress" role="progressbar" aria-valuenow="<?php echo (int) $pct; ?>" aria-valuemin="0" aria-valuemax="100">
										<div class="ip-progress__fill" style="width:<?php echo (int) $pct; ?>%;"></div>
									</div>
									<div class="ip-progress__stats ip-tabular">
										<span><strong>$<?php echo esc_html( number_format( $recaudado, 0 ) ); ?></strong> / $<?php echo esc_html( number_format( $meta, 0 ) ); ?></span>
										<span><?php echo (int) $pct; ?>%</span>
									</div>
								<?php endif; ?>
								<a href="<?php the_permalink(); ?>" class="ip-btn ip-btn--outline ip-btn--full"><?php ip_te( 'Ver ficha completa' ); ?></a>
							</div>
						</article>
					<?php endwhile; ?>
				</div>
				<?php
				echo '<nav class="navigation pagination"><div class="nav-links">' . wp_kses_post( paginate_links( [ 'total' => $proyectos_linea->max_num_pages, 'current' => $paged ] ) ) . '</div></nav>';
				wp_reset_postdata();
			else : ?>
				<div class="ip-notice">
					<p style="margin-bottom:14px;"><?php echo esc_html( sprintf( ip_t( 'Actualmente estamos estructurando nuevas iniciativas en %s. Puedes respaldar el fondo de esta línea o proponer un proyecto conjunto con tu organización.' ), $term->name ?? '' ) ); ?></p>
					<button type="button" class="ip-btn ip-btn--gold"
					        data-ip-donate="1"
					        data-dest-type="linea"
					        data-dest-id="<?php echo (int) ( $term->term_id ?? 0 ); ?>"
					        data-title="<?php echo esc_attr( $term->name ?? '' ); ?>">
						<?php ip_te( 'Apoyar esta línea de acción' ); ?>
					</button>
				</div>
			<?php endif; ?>
		</div>
	</section>

	<?php
	$posts_linea = new WP_Query( [
		'post_type'      => 'post',
		'posts_per_page' => 3,
		'tax_query'      => [
			[
				'taxonomy' => 'linea_accion',
				'field'    => 'term_id',
				'terms'    => $term->term_id ?? 0,
			],
		],
	] );
	if ( $posts_linea->have_posts() ) : ?>
		<section class="ip-section ip-section--white">
			<div class="ip-container">
				<h2 style="margin-bottom:24px;"><?php ip_te( 'Publicaciones y recursos relacionados' ); ?></h2>
				<div class="ip-cards-grid">
					<?php while ( $posts_linea->have_posts() ) : $posts_linea->the_post(); ?>
						<article class="ip-card">
							<div class="ip-card__body">
								<time class="ip-meta-line" datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
								<h3 class="ip-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
								<p class="ip-card__excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 20 ) ); ?></p>
								<a href="<?php the_permalink(); ?>" class="ip-link-inline"><?php ip_te( 'Leer publicación →' ); ?></a>
							</div>
						</article>
					<?php endwhile; ?>
				</div>
			</div>
		</section>
	<?php endif;
	wp_reset_postdata(); ?>
</main>

<?php get_footer(); ?>
