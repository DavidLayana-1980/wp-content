<?php
get_header();
$term   = get_queried_object();
$kicker = $term && isset( $term->term_id ) ? get_term_meta( $term->term_id, '_ip_linea_kicker', true ) : '';
$paged  = max( 1, (int) get_query_var( 'paged' ) );
?>

<main id="contenido-principal">
	<section class="ip-page-hero">
		<div class="ip-container">
			<?php
			ip_render_breadcrumbs( [
				[ 'label' => __( 'Inicio', 'impactopositivo' ), 'url' => home_url( '/' ) ],
				[ 'label' => __( 'Proyectos', 'impactopositivo' ), 'url' => get_post_type_archive_link( 'proyecto' ) ],
				[ 'label' => $term->name ?? '' ],
			] );
			?>
			<span class="ip-kicker ip-kicker--on-dark">
				<?php echo esc_html( $kicker ?: __( 'Línea de Acción', 'impactopositivo' ) ); ?>
			</span>
			<h1><?php echo esc_html( $term->name ?? '' ); ?></h1>
			<?php if ( ! empty( $term->description ) ) : ?>
				<p class="ip-page-hero__lead"><?php echo esc_html( $term->description ); ?></p>
			<?php endif; ?>
			<div style="margin-top:20px;">
				<button type="button" class="ip-btn ip-btn--gold"
				        data-ip-donate="1"
				        data-dest-type="linea"
				        data-dest-id="<?php echo (int) ( $term->term_id ?? 0 ); ?>"
				        data-title="<?php echo esc_attr( $term->name ?? '' ); ?>">
					<?php esc_html_e( 'Apoyar esta línea de acción', 'impactopositivo' ); ?>
				</button>
			</div>
		</div>
	</section>

	<section class="ip-section">
		<div class="ip-container">
			<div class="ip-section-head">
				<h2 style="margin:0;"><?php esc_html_e( 'Proyectos vinculados a esta línea', 'impactopositivo' ); ?></h2>
				<a href="<?php echo esc_url( add_query_arg( 'linea', $term->slug ?? '', get_post_type_archive_link( 'proyecto' ) ?: home_url( '/proyectos/' ) ) ); ?>" class="ip-link-inline">
					<?php esc_html_e( 'Abrir en catálogo con filtros →', 'impactopositivo' ); ?>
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
								<a href="<?php the_permalink(); ?>" class="ip-btn ip-btn--outline ip-btn--full"><?php esc_html_e( 'Ver ficha completa', 'impactopositivo' ); ?></a>
							</div>
						</article>
					<?php endwhile; ?>
				</div>
				<?php
				echo '<nav class="navigation pagination"><div class="nav-links">' . wp_kses_post( paginate_links( [ 'total' => $proyectos_linea->max_num_pages, 'current' => $paged ] ) ) . '</div></nav>';
				wp_reset_postdata();
			else : ?>
				<div class="ip-notice">
					<?php printf( esc_html__( 'Aún no hay proyectos públicos cargados en %s. Esta categoría es orientativa y se actualizará conforme la organización publique sus iniciativas.', 'impactopositivo' ), esc_html( $term->name ?? '' ) ); ?>
				</div>
			<?php endif; ?>
		</div>
	</section>

	<section class="ip-section ip-section--white">
		<div class="ip-container">
			<h2 style="margin-bottom:24px;"><?php esc_html_e( 'Publicaciones y recursos relacionados', 'impactopositivo' ); ?></h2>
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
				<div class="ip-cards-grid">
					<?php while ( $posts_linea->have_posts() ) : $posts_linea->the_post(); ?>
						<article class="ip-card">
							<div class="ip-card__body">
								<time class="ip-meta-line" datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
								<h3 class="ip-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
								<p class="ip-card__excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 20 ) ); ?></p>
								<a href="<?php the_permalink(); ?>" class="ip-link-inline"><?php esc_html_e( 'Leer publicación →', 'impactopositivo' ); ?></a>
							</div>
						</article>
					<?php endwhile; ?>
				</div>
				<?php wp_reset_postdata();
			else : ?>
				<p style="color:var(--ip-muted-text);"><?php esc_html_e( 'Aún no hay publicaciones etiquetadas en esta línea de acción.', 'impactopositivo' ); ?></p>
			<?php endif; ?>
		</div>
	</section>
</main>

<?php get_footer(); ?>
