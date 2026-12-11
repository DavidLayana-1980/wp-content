<?php
get_header();

$order_raw = ip_opt( 'home_sections_order', 'hero,impacto,lineas,proyectos,transparencia,apadrinamiento,aliados,noticias,cierre' );
$sections  = array_values( array_filter( array_map( 'trim', explode( ',', $order_raw ) ) ) );

// Garantizar que instalaciones previas incorporen los nuevos bloques condicionales (solo se muestran si tienen datos reales).
if ( ! in_array( 'impacto', $sections, true ) ) {
	$hero_idx = array_search( 'hero', $sections, true );
	array_splice( $sections, false === $hero_idx ? 0 : $hero_idx + 1, 0, [ 'impacto' ] );
}
if ( ! in_array( 'aliados', $sections, true ) ) {
	$cierre_idx = array_search( 'cierre', $sections, true );
	array_splice( $sections, false === $cierre_idx ? count( $sections ) : $cierre_idx, 0, [ 'aliados' ] );
}

$projects_url = ip_archive_url( 'proyecto', 'proyectos' );
$spon_url     = ip_archive_url( 'apadrinamiento', 'apadrinamiento' );
$blog_url     = ip_blog_url();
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
							<?php echo esc_html( ip_opt( 'hero_cta_primary', ip_t( 'Explorar proyectos' ) ) ); ?>
						</a>
						<a href="<?php echo esc_url( $donar_url ); ?>" class="ip-btn ip-btn--outline">
							<?php echo esc_html( ip_opt( 'hero_cta_secondary', ip_t( 'Cómo apoyar' ) ) ); ?>
						</a>
					</div>

					<div class="ip-hero__facts">
						<div><strong>8</strong><?php ip_te( 'Líneas de acción orientativas' ); ?></div>
						<div><strong>ES / EN</strong><?php ip_te( 'Aportes desde Ecuador y el exterior' ); ?></div>
						<div><strong><?php ip_te( 'Abierta' ); ?></strong><?php ip_te( 'Rendición de cuentas y biblioteca' ); ?></div>
					</div>
				</div>

				<div class="ip-hero__media">
					<img src="<?php echo esc_url( $hero_img ); ?>"
					     alt="<?php ip_ta( 'Trabajo colaborativo comunitario en Ecuador — Asociación Impacto Positivo' ); ?>"
					     width="1200" height="900" fetchpriority="high" decoding="async">
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( 'impacto' === $sec && '1' === ip_opt( 'show_impacto', '1' ) ) :
		$impact_stats = [];
		for ( $i = 1; $i <= 4; $i++ ) {
			$val   = trim( (string) ip_opt( 'impact_stat_' . $i . '_val', '' ) );
			$label = trim( (string) ip_opt( 'impact_stat_' . $i . '_label', '' ) );
			if ( '' !== $val && '' !== $label ) {
				$impact_stats[] = [ 'val' => $val, 'label' => $label ];
			}
		}
		if ( ! empty( $impact_stats ) ) :
			$impact_year   = trim( (string) ip_opt( 'impact_year', '' ) );
			$impact_source = trim( (string) ip_opt( 'impact_source_note', '' ) );
			?>
			<section class="ip-section ip-section--white" id="impacto-verificado" style="border-top:1px solid var(--ip-border);border-bottom:1px solid var(--ip-border);padding-block:48px;">
				<div class="ip-container">
					<div class="ip-section-head" style="margin-bottom:24px;">
						<div>
							<span class="ip-kicker">
								<?php
								ip_te( 'Impacto verificado en territorio' );
								if ( '' !== $impact_year ) {
									echo ' · ' . esc_html( $impact_year );
								}
								?>
							</span>
							<h2 style="margin:0;"><?php ip_te( 'Resultados que respaldan nuestra labor' ); ?></h2>
						</div>
						<a href="<?php echo esc_url( $transp_url ); ?>" class="ip-link-inline">
							<?php ip_te( 'Ver informes y rendición de cuentas →' ); ?>
						</a>
					</div>

					<div class="ip-kpi-strip">
						<?php foreach ( $impact_stats as $st ) : ?>
							<div class="ip-kpi-card">
								<div class="ip-kpi-card__val ip-tabular"><?php echo esc_html( $st['val'] ); ?></div>
								<p class="ip-kpi-card__label"><?php echo esc_html( $st['label'] ); ?></p>
							</div>
						<?php endforeach; ?>
					</div>

					<?php if ( '' !== $impact_source ) : ?>
						<p style="font-size:13px;color:var(--ip-muted-text);margin:14px 0 0;"><?php echo esc_html( $impact_source ); ?></p>
					<?php endif; ?>
				</div>
			</section>
		<?php endif;
	endif; ?>

	<?php if ( 'lineas' === $sec && '1' === ip_opt( 'show_lineas', '1' ) ) :
		$lineas = ip_get_action_lines();
		?>
		<section class="ip-section ip-section--white" id="lineas-de-accion">
			<div class="ip-container">
				<div class="ip-section-head">
					<div>
						<span class="ip-kicker"><?php ip_te( 'Marco de trabajo orientativo' ); ?></span>
						<h2 style="margin:0;"><?php ip_te( 'Ocho líneas de acción' ); ?></h2>
					</div>
					<a href="<?php echo esc_url( $projects_url ); ?>" class="ip-link-inline">
						<?php ip_te( 'Explorar catálogo filtrable →' ); ?>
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
								<?php ip_te( 'Ver iniciativas →' ); ?>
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
						<span class="ip-kicker"><?php ip_te( 'Acción en territorio' ); ?></span>
						<h2 style="margin:0;"><?php ip_te( 'Proyectos destacados' ); ?></h2>
					</div>
					<a href="<?php echo esc_url( $projects_url ); ?>" class="ip-link-inline">
						<?php ip_te( 'Ver catálogo completo con filtros →' ); ?>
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
											<?php ip_te( 'Ver ficha del proyecto' ); ?>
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
										<div class="ip-progress" role="progressbar" aria-valuenow="<?php echo (int) $pct; ?>" aria-valuemin="0" aria-valuemax="100" aria-label="<?php ip_ta( 'Avance de recaudación' ); ?>">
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
											<?php ip_te( 'Apoyar este proyecto' ); ?>
										</button>
									<?php else : ?>
										<a href="<?php echo esc_url( $d['url'] ); ?>" class="ip-btn ip-btn--outline ip-btn--full">
											<?php ip_te( 'Explorar catálogo de proyectos' ); ?>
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
						<span class="ip-kicker"><?php ip_te( 'Transparencia y rendición de cuentas' ); ?></span>
						<h2 style="margin:0;"><?php ip_te( 'Cómo funciona tu apoyo en Impacto Positivo' ); ?></h2>
					</div>
					<a href="<?php echo esc_url( $transp_url ); ?>" class="ip-link-inline">
						<?php ip_te( 'Ir al portal de Transparencia →' ); ?>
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

	<?php if ( 'apadrinamiento' === $sec && '1' === ip_opt( 'show_apadrinamiento', '1' ) ) :
		$spon_active = new WP_Query( [
			'post_type'      => 'apadrinamiento',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'meta_query'     => [
				'relation' => 'OR',
				[ 'key' => '_ip_nna_estado', 'compare' => 'NOT EXISTS' ],
				[ 'key' => '_ip_nna_estado', 'value' => 'inactivo', 'compare' => '!=' ],
			],
		] );
		if ( $spon_active->have_posts() ) : ?>
			<section class="ip-section ip-section--dark">
				<div class="ip-container" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,300px),1fr));gap:36px;align-items:center;">
					<div>
						<span class="ip-kicker ip-kicker--on-dark"><?php ip_te( 'Programa de Apadrinamiento NNA' ); ?></span>
						<h2><?php ip_te( 'Acompañamiento integral con estricta salvaguarda de identidad' ); ?></h2>
						<p style="color:rgba(246,244,239,0.9);margin-bottom:24px;">
							<?php ip_te( 'El programa de apadrinamiento prioriza la protección de datos y la dignidad de niños, niñas y adolescentes: no se publican datos sensibles ni perfiles identificables.' ); ?>
						</p>
						<a href="<?php echo esc_url( $spon_url ); ?>" class="ip-btn ip-btn--gold">
							<?php ip_te( 'Conocer el programa y criterios de salvaguarda' ); ?>
						</a>
					</div>
					<div style="border:1px solid rgba(246,244,239,0.2);border-radius:8px;padding:28px;background:rgba(255,255,255,0.05);">
						<h3 style="margin-bottom:10px;"><?php ip_te( 'Compromiso de protección NNA' ); ?></h3>
						<p style="font-size:14px;color:rgba(246,244,239,0.88);margin:0;">
							<?php ip_te( 'Utilizamos códigos o alias protegidos, reportes periódicos de avance programático y cumplimiento de la Ley Orgánica de Protección de Datos Personales del Ecuador (LOPDP).' ); ?>
						</p>
					</div>
				</div>
			</section>
		<?php endif;
		wp_reset_postdata();
	endif; ?>

	<?php if ( 'aliados' === $sec && '1' === ip_opt( 'show_aliados', '1' ) ) :
		$aliados = new WP_Query( [
			'post_type'      => 'aliado',
			'posts_per_page' => 12,
			'orderby'        => 'menu_order title',
			'order'          => 'ASC',
		] );
		if ( $aliados->have_posts() ) : ?>
			<section class="ip-section ip-section--white" id="aliados">
				<div class="ip-container">
					<div class="ip-section-head" style="margin-bottom:28px;">
						<div>
							<span class="ip-kicker"><?php ip_te( 'Red de colaboración' ); ?></span>
							<h2 style="margin:0;"><?php ip_te( 'Organizaciones aliadas y cooperación' ); ?></h2>
						</div>
						<a href="<?php echo esc_url( add_query_arg( 'motivo', 'alianza', $contacto_url ) ); ?>" class="ip-link-inline">
							<?php ip_te( 'Proponer una alianza →' ); ?>
						</a>
					</div>
					<div class="ip-allies-grid">
						<?php while ( $aliados->have_posts() ) : $aliados->the_post();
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
		<?php endif;
		wp_reset_postdata();
	endif; ?>

	<?php if ( 'noticias' === $sec && '1' === ip_opt( 'show_noticias', '1' ) ) :
		$blog = new WP_Query( [ 'post_type' => 'post', 'posts_per_page' => 3 ] );
		if ( $blog->have_posts() ) : ?>
			<section class="ip-section">
				<div class="ip-container">
					<div class="ip-section-head">
						<div>
							<span class="ip-kicker"><?php ip_te( 'Bitácora y novedades' ); ?></span>
							<h2 style="margin:0;"><?php ip_te( 'Noticias y crónicas desde el territorio' ); ?></h2>
						</div>
						<a href="<?php echo esc_url( $blog_url ); ?>" class="ip-link-inline">
							<?php ip_te( 'Ver todas las publicaciones →' ); ?>
						</a>
					</div>

					<div class="ip-cards-grid">
						<?php while ( $blog->have_posts() ) : $blog->the_post(); ?>
							<article class="ip-card">
								<div class="ip-card__body">
									<time class="ip-meta-line" datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
									<h3 class="ip-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
									<p class="ip-card__excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 22 ) ); ?></p>
									<a href="<?php the_permalink(); ?>" class="ip-link-inline"><?php ip_te( 'Leer publicación →' ); ?></a>
								</div>
							</article>
						<?php endwhile; ?>
					</div>
				</div>
			</section>
		<?php endif;
		wp_reset_postdata();
	endif; ?>

	<?php if ( 'cierre' === $sec && '1' === ip_opt( 'show_cierre', '1' ) ) : ?>
		<section class="ip-section ip-section--white">
			<div class="ip-container" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:24px;">
				<div style="max-width:62ch;">
					<span class="ip-kicker"><?php ip_te( 'Alianzas, voluntariado y aportes' ); ?></span>
					<h2 style="margin-bottom:10px;"><?php ip_te( 'Súmate como persona donante, entidad aliada o voluntariado' ); ?></h2>
					<p style="margin:0;color:var(--ip-muted-text);">
						<?php ip_te( 'Trabajamos con personas donantes en Ecuador y el exterior, empresas y cooperación internacional.' ); ?>
					</p>
				</div>
				<div style="display:flex;flex-wrap:wrap;gap:12px;">
					<a href="<?php echo esc_url( $donar_url ); ?>" class="ip-btn ip-btn--gold"><?php ip_te( 'Cómo apoyar' ); ?></a>
					<a href="<?php echo esc_url( add_query_arg( 'motivo', 'alianza', $contacto_url ) ); ?>" class="ip-btn ip-btn--outline"><?php ip_te( 'Proponer una alianza' ); ?></a>
				</div>
			</div>
		</section>
	<?php endif; ?>

<?php endforeach; ?>
</main>

<?php get_footer(); ?>
