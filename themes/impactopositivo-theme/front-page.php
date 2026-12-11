<?php
get_header();

$order_raw = ip_opt( 'home_sections_order', 'hero,lineas,proyectos,transparencia,apadrinamiento,noticias,cierre' );
$sections  = array_map( 'trim', explode( ',', $order_raw ) );

$projects_url = get_post_type_archive_link( 'proyecto' ) ?: home_url( '/proyectos/' );
$spon_url     = get_post_type_archive_link( 'apadrinamiento' ) ?: home_url( '/apadrinamiento/' );
$blog_url     = get_option( 'page_for_posts' ) ? get_permalink( get_option( 'page_for_posts' ) ) : home_url( '/blog/' );
$transp_url   = ip_get_page_url( 'transparencia', 'page-transparencia.php' );
$donar_url    = ip_get_page_url( 'donar', 'page-donar.php' );
$contacto_url = ip_get_page_url( 'contacto', 'page-contacto.php' );
$hero_img     = ip_opt( 'hero_image_url', '' ) ?: ( get_template_directory_uri() . '/assets/img/demo/hero-comunidad.jpg' );
?>

<main id="contenido-principal">
<?php foreach ( $sections as $sec ) : ?>

	<?php if ( 'hero' === $sec && '1' === ip_opt( 'show_hero', '1' ) ) : ?>
		<section class="ip-hero">
			<div class="ip-container ip-hero__grid">
				<div>
					<span class="ip-kicker"><?php echo esc_html( ip_opt( 'hero_kicker', 'Asociación Impacto Positivo · Ecuador' ) ); ?></span>
					<h1><?php echo esc_html( ip_opt( 'hero_title', 'Impulsamos iniciativas comunitarias con propósito, cercanía y rendición de cuentas.' ) ); ?></h1>
					<p class="ip-hero__lead"><?php echo esc_html( ip_opt( 'hero_subtitle', '' ) ); ?></p>

					<div class="ip-hero__ctas">
						<a href="<?php echo esc_url( $projects_url ); ?>" class="ip-btn ip-btn--gold">
							<?php echo esc_html( ip_opt( 'hero_cta_primary', __( 'Explorar proyectos', 'impactopositivo' ) ) ); ?>
						</a>
						<a href="<?php echo esc_url( $donar_url ); ?>" class="ip-btn ip-btn--outline">
							<?php echo esc_html( ip_opt( 'hero_cta_secondary', __( 'Cómo apoyar', 'impactopositivo' ) ) ); ?>
						</a>
					</div>

					<div class="ip-hero__facts">
						<div><strong>8</strong><?php esc_html_e( 'Líneas de acción orientativas', 'impactopositivo' ); ?></div>
						<div><strong>ES / EN</strong><?php esc_html_e( 'Aportes desde Ecuador y el exterior', 'impactopositivo' ); ?></div>
						<div><strong><?php esc_html_e( 'Abierta', 'impactopositivo' ); ?></strong><?php esc_html_e( 'Rendición de cuentas y biblioteca', 'impactopositivo' ); ?></div>
					</div>
				</div>

				<div class="ip-hero__media">
					<img src="<?php echo esc_url( $hero_img ); ?>"
					     alt="<?php esc_attr_e( 'Trabajo colaborativo comunitario en Ecuador — Asociación Impacto Positivo', 'impactopositivo' ); ?>"
					     width="1200" height="900" fetchpriority="high" decoding="async">
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( 'lineas' === $sec && '1' === ip_opt( 'show_lineas', '1' ) ) :
		$lineas = ip_get_action_lines();
		?>
		<section class="ip-section ip-section--white" id="lineas-de-accion">
			<div class="ip-container">
				<div class="ip-section-head">
					<div>
						<span class="ip-kicker"><?php esc_html_e( 'Marco de trabajo orientativo', 'impactopositivo' ); ?></span>
						<h2 style="margin:0;"><?php esc_html_e( 'Ocho líneas de acción', 'impactopositivo' ); ?></h2>
					</div>
					<a href="<?php echo esc_url( $projects_url ); ?>" class="ip-link-inline">
						<?php esc_html_e( 'Explorar catálogo filtrable →', 'impactopositivo' ); ?>
					</a>
				</div>

				<div class="ip-lines-grid">
					<?php foreach ( $lineas as $linea ) :
						$term_url = $linea->term_id ? get_term_link( $linea ) : $projects_url;
						$kicker   = $linea->term_id ? get_term_meta( $linea->term_id, '_ip_linea_kicker', true ) : ( $linea->kicker ?? '' );
						?>
						<article class="ip-line-card">
							<?php if ( $kicker ) : ?>
								<span class="ip-line-card__kicker"><?php echo esc_html( $kicker ); ?></span>
							<?php endif; ?>
							<h3 class="ip-line-card__title">
								<a href="<?php echo esc_url( is_wp_error( $term_url ) ? $projects_url : $term_url ); ?>">
									<?php echo esc_html( $linea->name ); ?>
								</a>
							</h3>
							<p class="ip-line-card__desc"><?php echo esc_html( $linea->description ); ?></p>
							<a class="ip-line-card__link" href="<?php echo esc_url( is_wp_error( $term_url ) ? $projects_url : $term_url ); ?>">
								<?php esc_html_e( 'Ver iniciativas →', 'impactopositivo' ); ?>
							</a>
						</article>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( 'proyectos' === $sec && '1' === ip_opt( 'show_proyectos', '1' ) ) : ?>
		<section class="ip-section" id="proyectos-destacados">
			<div class="ip-container">
				<div class="ip-section-head">
					<div>
						<span class="ip-kicker"><?php esc_html_e( 'Acción en territorio', 'impactopositivo' ); ?></span>
						<h2 style="margin:0;"><?php esc_html_e( 'Proyectos destacados', 'impactopositivo' ); ?></h2>
					</div>
					<a href="<?php echo esc_url( $projects_url ); ?>" class="ip-link-inline">
						<?php esc_html_e( 'Ver catálogo completo con filtros →', 'impactopositivo' ); ?>
					</a>
				</div>

				<div class="ip-cards-grid">
					<?php
					$featured = new WP_Query( [
						'post_type'      => 'proyecto',
						'posts_per_page' => 6,
						'meta_query'     => [
							[
								'key'   => '_ip_destacado_portada',
								'value' => '1',
							],
						],
						'meta_key'       => '_ip_orden_portada',
						'orderby'        => 'meta_value_num date',
						'order'          => 'ASC',
					] );

					if ( ! $featured->have_posts() ) {
						$featured = new WP_Query( [
							'post_type'      => 'proyecto',
							'posts_per_page' => 6,
						] );
					}

					if ( $featured->have_posts() ) :
						while ( $featured->have_posts() ) : $featured->the_post();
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
										<?php echo esc_html( ip_project_status_label( $estado ) ); ?> · <?php echo esc_html( $ubicacion ); ?>
									</div>
									<?php if ( $line_txt ) : ?>
										<div style="font-size:12.5px;color:var(--ip-muted-text);"><?php echo esc_html( $line_txt ); ?></div>
									<?php endif; ?>
									<h3 class="ip-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
									<p class="ip-card__excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 20 ) ); ?></p>

									<?php if ( 'crowdfunding' === $tipo && $meta > 0 ) : ?>
										<div class="ip-progress" role="progressbar" aria-valuenow="<?php echo (int) $pct; ?>" aria-valuemin="0" aria-valuemax="100" aria-label="<?php esc_attr_e( 'Avance de recaudación', 'impactopositivo' ); ?>">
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
											<?php esc_html_e( 'Apoyar este proyecto', 'impactopositivo' ); ?>
										</button>
									<?php else : ?>
										<a href="<?php the_permalink(); ?>" class="ip-btn ip-btn--outline ip-btn--full">
											<?php esc_html_e( 'Ver ficha del proyecto', 'impactopositivo' ); ?>
										</a>
									<?php endif; ?>
								</div>
							</article>
						<?php endwhile;
						wp_reset_postdata();
					else :
						foreach ( ip_get_demo_projects() as $d ) :
							$pct = $d['meta'] > 0 ? min( 100, (int) round( ( $d['recaudado'] / $d['meta'] ) * 100 ) ) : 0;
							?>
							<article class="ip-card">
								<div class="ip-card__media">
									<img src="<?php echo esc_url( $d['img'] ); ?>" alt="<?php echo esc_attr( $d['titulo'] ); ?>" width="800" height="500" loading="lazy">
								</div>
								<div class="ip-card__body">
									<div class="ip-meta-line">
										<?php echo esc_html( ip_project_status_label( $d['estado'] ) ); ?> · <?php echo esc_html( $d['ubicacion'] ); ?>
									</div>
									<div style="font-size:12.5px;color:var(--ip-muted-text);"><?php echo esc_html( implode( ' · ', $d['tags'] ) ); ?></div>
									<h3 class="ip-card__title"><a href="<?php echo esc_url( $d['url'] ); ?>"><?php echo esc_html( $d['titulo'] ); ?></a></h3>
									<p class="ip-card__excerpt"><?php echo esc_html( $d['extracto'] ); ?></p>

									<?php if ( 'crowdfunding' === $d['modalidad'] && $d['meta'] > 0 ) : ?>
										<div class="ip-progress" role="progressbar" aria-valuenow="<?php echo (int) $pct; ?>" aria-valuemin="0" aria-valuemax="100" aria-label="<?php esc_attr_e( 'Avance demostrativo de recaudación', 'impactopositivo' ); ?>">
											<div class="ip-progress__fill" style="width:<?php echo (int) $pct; ?>%;"></div>
										</div>
										<div class="ip-progress__stats ip-tabular">
											<span><strong>$<?php echo esc_html( number_format( $d['recaudado'], 0 ) ); ?></strong> / $<?php echo esc_html( number_format( $d['meta'], 0 ) ); ?></span>
											<span><?php echo (int) $pct; ?>%</span>
										</div>
										<button type="button" class="ip-btn ip-btn--gold ip-btn--full"
										        data-ip-donate="1"
										        data-dest-type="proyecto"
										        data-dest-id="0"
										        data-title="<?php echo esc_attr( $d['titulo'] ); ?>">
											<?php esc_html_e( 'Apoyar este proyecto', 'impactopositivo' ); ?>
										</button>
									<?php else : ?>
										<a href="<?php echo esc_url( $d['url'] ); ?>" class="ip-btn ip-btn--outline ip-btn--full">
											<?php esc_html_e( 'Explorar catálogo de proyectos', 'impactopositivo' ); ?>
										</a>
									<?php endif; ?>
								</div>
							</article>
						<?php endforeach;
					endif;
					?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( 'transparencia' === $sec && '1' === ip_opt( 'show_transparencia', '1' ) ) : ?>
		<section class="ip-section ip-section--white">
			<div class="ip-container">
				<div class="ip-section-head">
					<div>
						<span class="ip-kicker"><?php esc_html_e( 'Transparencia y rendición de cuentas', 'impactopositivo' ); ?></span>
						<h2 style="margin:0;"><?php esc_html_e( 'Cómo funciona tu apoyo en Impacto Positivo', 'impactopositivo' ); ?></h2>
					</div>
					<a href="<?php echo esc_url( $transp_url ); ?>" class="ip-link-inline">
						<?php esc_html_e( 'Ir al portal de Transparencia →', 'impactopositivo' ); ?>
					</a>
				</div>

				<div class="ip-steps-grid">
					<div class="ip-step-card">
						<div class="ip-step-card__num ip-tabular">01</div>
						<h3><?php echo esc_html( ip_opt( 'step_1_title', 'Elige cómo aportar' ) ); ?></h3>
						<p style="font-size:14.5px;color:var(--ip-muted-text);margin:0;"><?php echo esc_html( ip_opt( 'step_1_desc', '' ) ); ?></p>
					</div>
					<div class="ip-step-card">
						<div class="ip-step-card__num ip-tabular">02</div>
						<h3><?php echo esc_html( ip_opt( 'step_2_title', 'Proceso claro y verificable' ) ); ?></h3>
						<p style="font-size:14.5px;color:var(--ip-muted-text);margin:0;"><?php echo esc_html( ip_opt( 'step_2_desc', '' ) ); ?></p>
					</div>
					<div class="ip-step-card">
						<div class="ip-step-card__num ip-tabular">03</div>
						<h3><?php echo esc_html( ip_opt( 'step_3_title', 'Seguimiento y rendición de cuentas' ) ); ?></h3>
						<p style="font-size:14.5px;color:var(--ip-muted-text);margin:0;"><?php echo esc_html( ip_opt( 'step_3_desc', '' ) ); ?></p>
					</div>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( 'apadrinamiento' === $sec && '1' === ip_opt( 'show_apadrinamiento', '1' ) ) : ?>
		<section class="ip-section ip-section--dark">
			<div class="ip-container" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,300px),1fr));gap:36px;align-items:center;">
				<div>
					<span class="ip-kicker ip-kicker--on-dark"><?php esc_html_e( 'Programa de Apadrinamiento NNA', 'impactopositivo' ); ?></span>
					<h2><?php esc_html_e( 'Acompañamiento integral con estricta salvaguarda de identidad', 'impactopositivo' ); ?></h2>
					<p style="color:rgba(246,244,239,0.9);margin-bottom:24px;">
						<?php esc_html_e( 'El programa de apadrinamiento prioriza la protección de datos y la dignidad de niños, niñas y adolescentes: no se publican datos sensibles ni perfiles identificables. Este bloque puede activarse u ocultarse desde el panel de WordPress.', 'impactopositivo' ); ?>
					</p>
					<a href="<?php echo esc_url( $spon_url ); ?>" class="ip-btn ip-btn--gold">
						<?php esc_html_e( 'Conocer el programa y criterios de salvaguarda', 'impactopositivo' ); ?>
					</a>
				</div>
				<div style="border:1px solid rgba(246,244,239,0.2);border-radius:8px;padding:28px;background:rgba(255,255,255,0.05);">
					<h3 style="margin-bottom:10px;"><?php esc_html_e( 'Compromiso de protección NNA', 'impactopositivo' ); ?></h3>
					<p style="font-size:14px;color:rgba(246,244,239,0.88);margin:0;">
						<?php esc_html_e( 'Utilizamos códigos o alias protegidos, reportes periódicos de avance programático y cumplimiento de la Ley Orgánica de Protección de Datos Personales del Ecuador (LOPDP).', 'impactopositivo' ); ?>
					</p>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( 'noticias' === $sec && '1' === ip_opt( 'show_noticias', '1' ) ) : ?>
		<section class="ip-section">
			<div class="ip-container">
				<div class="ip-section-head">
					<div>
						<span class="ip-kicker"><?php esc_html_e( 'Bitácora y novedades', 'impactopositivo' ); ?></span>
						<h2 style="margin:0;"><?php esc_html_e( 'Noticias y crónicas desde el territorio', 'impactopositivo' ); ?></h2>
					</div>
					<a href="<?php echo esc_url( $blog_url ); ?>" class="ip-link-inline">
						<?php esc_html_e( 'Ver todas las publicaciones →', 'impactopositivo' ); ?>
					</a>
				</div>

				<div class="ip-cards-grid">
					<?php
					$blog = new WP_Query( [ 'post_type' => 'post', 'posts_per_page' => 3 ] );
					if ( $blog->have_posts() ) :
						while ( $blog->have_posts() ) : $blog->the_post(); ?>
							<article class="ip-card">
								<div class="ip-card__body">
									<time class="ip-meta-line" datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
									<h3 class="ip-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
									<p class="ip-card__excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 22 ) ); ?></p>
									<a href="<?php the_permalink(); ?>" class="ip-link-inline"><?php esc_html_e( 'Leer publicación →', 'impactopositivo' ); ?></a>
								</div>
							</article>
						<?php endwhile;
						wp_reset_postdata();
					else : ?>
						<div class="ip-notice" style="grid-column:1 / -1;">
							<?php esc_html_e( 'Las noticias y crónicas publicadas en WordPress (Entradas → Añadir nueva) aparecerán aquí automáticamente.', 'impactopositivo' ); ?>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( 'cierre' === $sec && '1' === ip_opt( 'show_cierre', '1' ) ) : ?>
		<section class="ip-section ip-section--white">
			<div class="ip-container" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:24px;">
				<div style="max-width:62ch;">
					<span class="ip-kicker"><?php esc_html_e( 'Alianzas, voluntariado y aportes', 'impactopositivo' ); ?></span>
					<h2 style="margin-bottom:10px;"><?php esc_html_e( 'Súmate como persona donante, entidad aliada o voluntariado', 'impactopositivo' ); ?></h2>
					<p style="margin:0;color:var(--ip-muted-text);">
						<?php esc_html_e( 'Trabajamos con personas donantes en Ecuador y el exterior, empresas y cooperación internacional.', 'impactopositivo' ); ?>
					</p>
				</div>
				<div style="display:flex;flex-wrap:wrap;gap:12px;">
					<a href="<?php echo esc_url( $donar_url ); ?>" class="ip-btn ip-btn--gold"><?php esc_html_e( 'Cómo apoyar', 'impactopositivo' ); ?></a>
					<a href="<?php echo esc_url( $contacto_url ); ?>" class="ip-btn ip-btn--outline"><?php esc_html_e( 'Proponer una alianza', 'impactopositivo' ); ?></a>
				</div>
			</div>
		</section>
	<?php endif; ?>

<?php endforeach; ?>
</main>

<?php get_footer(); ?>
