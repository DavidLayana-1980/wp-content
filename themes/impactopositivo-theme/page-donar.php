<?php
/* Template Name: Cómo Apoyar y Donar */
get_header();

$lineas       = ip_get_action_lines();
$bank_info    = ip_opt( 'donate_bank_info', '' );
$fee_note     = ip_opt( 'donate_fee_note', '' );
$local_gw     = ip_opt( 'gateway_local_provider', 'pendiente' );
$intl_gw      = ip_opt( 'gateway_intl_provider', 'pendiente' );
$contacto_url = ip_get_page_url( 'contacto', 'page-contacto.php' );
$spon_url     = get_post_type_archive_link( 'apadrinamiento' ) ?: home_url( '/apadrinamiento/' );
$projects_url = get_post_type_archive_link( 'proyecto' ) ?: home_url( '/proyectos/' );

$campanas = new WP_Query( [
	'post_type'      => 'campana',
	'posts_per_page' => 6,
	'meta_query'     => [
		[
			'key'   => '_ip_campana_estado',
			'value' => 'activa',
		],
	],
] );
?>

<main id="contenido-principal">
	<section class="ip-page-hero">
		<div class="ip-container">
			<?php
			ip_render_breadcrumbs( [
				[ 'label' => __( 'Inicio', 'impactopositivo' ), 'url' => home_url( '/' ) ],
				[ 'label' => __( 'Cómo apoyar y donar', 'impactopositivo' ) ],
			] );
			?>
			<span class="ip-kicker ip-kicker--on-dark"><?php esc_html_e( 'Aportes desde Ecuador y el exterior', 'impactopositivo' ); ?></span>
			<h1><?php esc_html_e( 'Cómo apoyar a Asociación Impacto Positivo', 'impactopositivo' ); ?></h1>
			<p class="ip-page-hero__lead">
				<?php esc_html_e( 'Elige la modalidad de apoyo que mejor se adapte a tu interés: aporte general, una de nuestras ocho líneas de acción, un proyecto o campaña específica, o el programa de acompañamiento NNA.', 'impactopositivo' ); ?>
			</p>
		</div>
	</section>

	<!-- 4 modalidades flexibles de aporte -->
	<section class="ip-section">
		<div class="ip-container">
			<span class="ip-kicker"><?php esc_html_e( 'Destinos flexibles', 'impactopositivo' ); ?></span>
			<h2 style="margin-bottom:24px;"><?php esc_html_e( 'Elige a dónde destinar tu aporte', 'impactopositivo' ); ?></h2>

			<div class="ip-lines-grid">
				<article class="ip-line-card">
					<span class="ip-line-card__kicker">01</span>
					<h3 class="ip-line-card__title"><?php esc_html_e( 'Donación general a la organización', 'impactopositivo' ); ?></h3>
					<p class="ip-line-card__desc"><?php esc_html_e( 'Fortalece la sostenibilidad operativa y permite asignar recursos donde existen mayores necesidades comunitarias.', 'impactopositivo' ); ?></p>
					<button type="button" class="ip-btn ip-btn--gold ip-btn--full" data-ip-donate="1" data-dest-type="general" data-title="<?php esc_attr_e( 'Donación general a la organización', 'impactopositivo' ); ?>">
						<?php esc_html_e( 'Aportar al fondo general', 'impactopositivo' ); ?>
					</button>
				</article>

				<article class="ip-line-card">
					<span class="ip-line-card__kicker">02</span>
					<h3 class="ip-line-card__title"><?php esc_html_e( 'Donación a una línea de acción', 'impactopositivo' ); ?></h3>
					<p class="ip-line-card__desc"><?php esc_html_e( 'Respalda cualquiera de las ocho líneas de trabajo orientativas de Impacto Positivo.', 'impactopositivo' ); ?></p>
					<button type="button" class="ip-btn ip-btn--outline ip-btn--full" data-ip-donate="1" data-dest-type="linea" data-title="<?php esc_attr_e( 'Aporte a Línea de Acción', 'impactopositivo' ); ?>">
						<?php esc_html_e( 'Elegir línea de acción', 'impactopositivo' ); ?>
					</button>
				</article>

				<article class="ip-line-card">
					<span class="ip-line-card__kicker">03</span>
					<h3 class="ip-line-card__title"><?php esc_html_e( 'Proyecto o campaña específica', 'impactopositivo' ); ?></h3>
					<p class="ip-line-card__desc"><?php esc_html_e( 'Aporta a una iniciativa concreta en recaudación comunitaria y sigue su avance en la ficha del proyecto.', 'impactopositivo' ); ?></p>
					<a href="<?php echo esc_url( $projects_url ); ?>" class="ip-btn ip-btn--outline ip-btn--full">
						<?php esc_html_e( 'Explorar proyectos', 'impactopositivo' ); ?>
					</a>
				</article>

				<article class="ip-line-card">
					<span class="ip-line-card__kicker">04</span>
					<h3 class="ip-line-card__title"><?php esc_html_e( 'Programa de apadrinamiento', 'impactopositivo' ); ?></h3>
					<p class="ip-line-card__desc"><?php esc_html_e( 'Acompañamiento mensual bajo estándares estrictos de privacidad y salvaguarda de niños, niñas y adolescentes.', 'impactopositivo' ); ?></p>
					<a href="<?php echo esc_url( $spon_url ); ?>" class="ip-btn ip-btn--outline ip-btn--full">
						<?php esc_html_e( 'Ver programa NNA', 'impactopositivo' ); ?>
					</a>
				</article>
			</div>
		</div>
	</section>

	<!-- Campañas editables desde WordPress -->
	<?php if ( $campanas->have_posts() ) : ?>
		<section class="ip-section ip-section--white">
			<div class="ip-container">
				<span class="ip-kicker"><?php esc_html_e( 'Campañas activas', 'impactopositivo' ); ?></span>
				<h2 style="margin-bottom:24px;"><?php esc_html_e( 'Campañas en curso', 'impactopositivo' ); ?></h2>
				<div class="ip-cards-grid">
					<?php while ( $campanas->have_posts() ) : $campanas->the_post();
						$cid       = get_the_ID();
						$meta      = floatval( get_post_meta( $cid, '_ip_meta_usd', true ) );
						$recaudado = floatval( get_post_meta( $cid, '_ip_recaudado_usd', true ) );
						$pct       = $meta > 0 ? min( 100, (int) round( ( $recaudado / $meta ) * 100 ) ) : 0;
						?>
						<article class="ip-card">
							<div class="ip-card__body">
								<h3 class="ip-card__title"><?php the_title(); ?></h3>
								<p class="ip-card__excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 24 ) ); ?></p>
								<?php if ( $meta > 0 ) : ?>
									<div class="ip-progress" role="progressbar" aria-valuenow="<?php echo (int) $pct; ?>" aria-valuemin="0" aria-valuemax="100">
										<div class="ip-progress__fill" style="width:<?php echo (int) $pct; ?>%;"></div>
									</div>
									<div class="ip-progress__stats ip-tabular">
										<span><strong>$<?php echo esc_html( number_format( $recaudado, 0 ) ); ?></strong> / $<?php echo esc_html( number_format( $meta, 0 ) ); ?></span>
										<span><?php echo (int) $pct; ?>%</span>
									</div>
								<?php endif; ?>
								<button type="button" class="ip-btn ip-btn--gold ip-btn--full" data-ip-donate="1" data-dest-type="campana" data-dest-id="<?php echo (int) $cid; ?>" data-title="<?php the_title_attribute(); ?>">
									<?php esc_html_e( 'Apoyar esta campaña', 'impactopositivo' ); ?>
								</button>
							</div>
						</article>
					<?php endwhile; wp_reset_postdata(); ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<!-- Opciones por tipo de donante: Personas, Empresas y Cooperación Internacional -->
	<section class="ip-section ip-section--white">
		<div class="ip-container">
			<span class="ip-kicker"><?php esc_html_e( 'Modalidades de colaboración', 'impactopositivo' ); ?></span>
			<h2 style="margin-bottom:24px;"><?php esc_html_e( 'Personas donantes, empresas y cooperación internacional', 'impactopositivo' ); ?></h2>

			<div class="ip-steps-grid">
				<article class="ip-step-card">
					<div class="ip-step-card__num"><?php esc_html_e( 'Personas donantes (Ecuador y exterior)', 'impactopositivo' ); ?></div>
					<h3><?php esc_html_e( 'Aportes únicos o recurrentes', 'impactopositivo' ); ?></h3>
					<p style="font-size:14px;color:var(--ip-muted-text);">
						<?php esc_html_e( 'Transferencia bancaria directa en Ecuador y pasarelas locales o internacionales (en preparación según definición de proveedores de la asociación).', 'impactopositivo' ); ?>
					</p>
					<button type="button" class="ip-btn ip-btn--gold" data-ip-donate="1" data-dest-type="general" data-title="<?php esc_attr_e( 'Donación Individual', 'impactopositivo' ); ?>">
						<?php esc_html_e( 'Registrar mi aporte', 'impactopositivo' ); ?>
					</button>
				</article>

				<article class="ip-step-card">
					<div class="ip-step-card__num"><?php esc_html_e( 'Empresas y responsabilidad social', 'impactopositivo' ); ?></div>
					<h3><?php esc_html_e( 'Alianzas y patrocinio técnico o financiero', 'impactopositivo' ); ?></h3>
					<p style="font-size:14px;color:var(--ip-muted-text);">
						<?php esc_html_e( 'Cofinanciamiento de proyectos, aportes en especie, voluntariado corporativo o respaldo a una de las ocho líneas de acción.', 'impactopositivo' ); ?>
					</p>
					<a href="<?php echo esc_url( $contacto_url ); ?>" class="ip-btn ip-btn--outline">
						<?php esc_html_e( 'Contactar para alianzas', 'impactopositivo' ); ?>
					</a>
				</article>

				<article class="ip-step-card">
					<div class="ip-step-card__num"><?php esc_html_e( 'Cooperación internacional y fundaciones', 'impactopositivo' ); ?></div>
					<h3><?php esc_html_e( 'Subvenciones y proyectos en territorio', 'impactopositivo' ); ?></h3>
					<p style="font-size:14px;color:var(--ip-muted-text);">
						<?php esc_html_e( 'Documentación institucional, informes técnicos y coordinación bilingüe (ES/EN) para convocatorias y acuerdos de cooperación.', 'impactopositivo' ); ?>
					</p>
					<a href="<?php echo esc_url( $contacto_url ); ?>" class="ip-btn ip-btn--outline">
						<?php esc_html_e( 'Solicitar dossier institucional', 'impactopositivo' ); ?>
					</a>
				</article>
			</div>

			<div class="ip-notice" style="margin-top:28px;">
				<h3 style="font-size:18px;margin-bottom:8px;"><?php esc_html_e( 'Transparencia sobre medios de pago y comisiones', 'impactopositivo' ); ?></h3>
				<p style="margin-bottom:8px;"><strong><?php esc_html_e( 'Cuenta bancaria institucional:', 'impactopositivo' ); ?></strong> <?php echo esc_html( $bank_info ); ?></p>
				<p style="margin-bottom:8px;">
					<strong><?php esc_html_e( 'Estado de pasarelas en línea:', 'impactopositivo' ); ?></strong>
					<?php printf( esc_html__( 'Local Ecuador: %1$s · Internacional: %2$s', 'impactopositivo' ), esc_html( ucfirst( $local_gw ) ), esc_html( ucfirst( $intl_gw ) ) ); ?>
				</p>
				<p style="margin:0;color:var(--ip-muted-text);"><?php echo esc_html( $fee_note ); ?></p>
			</div>
		</div>
	</section>
</main>

<?php get_footer(); ?>
