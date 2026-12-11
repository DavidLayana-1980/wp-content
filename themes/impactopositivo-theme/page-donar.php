<?php
/* Template Name: Cómo Apoyar y Donar */
get_header();

$lineas       = ip_get_action_lines();
$bank_info    = ip_opt( 'donate_bank_info', '' );
$fee_note     = ip_opt( 'donate_fee_note', '' );
$local_gw     = ip_opt( 'gateway_local_provider', 'pendiente' );
$intl_gw      = ip_opt( 'gateway_intl_provider', 'pendiente' );
$local_gw_lbl = 'pendiente' === $local_gw ? ip_t( 'Pendiente' ) : ucfirst( $local_gw );
$intl_gw_lbl  = 'pendiente' === $intl_gw ? ip_t( 'Pendiente' ) : ucfirst( $intl_gw );
$contacto_url = ip_get_page_url( 'contacto', 'page-contacto.php' );
$spon_url     = ip_archive_url( 'apadrinamiento', 'apadrinamiento' );
$projects_url = ip_archive_url( 'proyecto', 'proyectos' );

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
				[ 'label' => ip_t( 'Inicio' ), 'url' => ip_home_url() ],
				[ 'label' => ip_t( 'Cómo apoyar y donar' ) ],
			] );
			?>
			<span class="ip-kicker ip-kicker--on-dark"><?php ip_te( 'Aportes desde Ecuador y el exterior' ); ?></span>
			<h1><?php ip_te( 'Cómo apoyar a Asociación Impacto Positivo' ); ?></h1>
			<p class="ip-page-hero__lead">
				<?php ip_te( 'Elige la modalidad de apoyo que mejor se adapte a tu interés: aporte general, una de nuestras ocho líneas de acción, un proyecto o campaña específica, o el programa de acompañamiento NNA.' ); ?>
			</p>
		</div>
	</section>

	<!-- 4 modalidades flexibles de aporte -->
	<section class="ip-section">
		<div class="ip-container">
			<span class="ip-kicker"><?php ip_te( 'Destinos flexibles' ); ?></span>
			<h2 style="margin-bottom:24px;"><?php ip_te( 'Elige a dónde destinar tu aporte' ); ?></h2>

			<div class="ip-lines-grid">
				<article class="ip-line-card">
					<span class="ip-line-card__kicker">01</span>
					<h3 class="ip-line-card__title"><?php ip_te( 'Donación general a la organización' ); ?></h3>
					<p class="ip-line-card__desc"><?php ip_te( 'Fortalece la sostenibilidad operativa y permite asignar recursos donde existen mayores necesidades comunitarias.' ); ?></p>
					<button type="button" class="ip-btn ip-btn--gold ip-btn--full" data-ip-donate="1" data-dest-type="general" data-title="<?php ip_ta( 'Donación general a la organización' ); ?>">
						<?php ip_te( 'Aportar al fondo general' ); ?>
					</button>
				</article>

				<article class="ip-line-card">
					<span class="ip-line-card__kicker">02</span>
					<h3 class="ip-line-card__title"><?php ip_te( 'Donación a una línea de acción' ); ?></h3>
					<p class="ip-line-card__desc"><?php ip_te( 'Respalda cualquiera de las ocho líneas de trabajo orientativas de Impacto Positivo.' ); ?></p>
					<button type="button" class="ip-btn ip-btn--outline ip-btn--full" data-ip-donate="1" data-dest-type="linea" data-title="<?php ip_ta( 'Aporte a Línea de Acción' ); ?>">
						<?php ip_te( 'Elegir línea de acción' ); ?>
					</button>
				</article>

				<article class="ip-line-card">
					<span class="ip-line-card__kicker">03</span>
					<h3 class="ip-line-card__title"><?php ip_te( 'Proyecto o campaña específica' ); ?></h3>
					<p class="ip-line-card__desc"><?php ip_te( 'Aporta a una iniciativa concreta en recaudación comunitaria y sigue su avance en la ficha del proyecto.' ); ?></p>
					<a href="<?php echo esc_url( $projects_url ); ?>" class="ip-btn ip-btn--outline ip-btn--full">
						<?php ip_te( 'Explorar proyectos' ); ?>
					</a>
				</article>

				<article class="ip-line-card">
					<span class="ip-line-card__kicker">04</span>
					<h3 class="ip-line-card__title"><?php ip_te( 'Programa de apadrinamiento' ); ?></h3>
					<p class="ip-line-card__desc"><?php ip_te( 'Acompañamiento mensual bajo estándares estrictos de privacidad y salvaguarda de niños, niñas y adolescentes.' ); ?></p>
					<a href="<?php echo esc_url( $spon_url ); ?>" class="ip-btn ip-btn--outline ip-btn--full">
						<?php ip_te( 'Ver programa NNA' ); ?>
					</a>
				</article>
			</div>
		</div>
	</section>

	<!-- Campañas editables desde WordPress -->
	<?php if ( $campanas->have_posts() ) : ?>
		<section class="ip-section ip-section--white">
			<div class="ip-container">
				<span class="ip-kicker"><?php ip_te( 'Campañas activas' ); ?></span>
				<h2 style="margin-bottom:24px;"><?php ip_te( 'Campañas en curso' ); ?></h2>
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
									<?php ip_te( 'Apoyar esta campaña' ); ?>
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
			<span class="ip-kicker"><?php ip_te( 'Modalidades de colaboración' ); ?></span>
			<h2 style="margin-bottom:24px;"><?php ip_te( 'Personas donantes, empresas y cooperación internacional' ); ?></h2>

			<div class="ip-steps-grid">
				<article class="ip-step-card">
					<div class="ip-step-card__num"><?php ip_te( 'Personas donantes (Ecuador y exterior)' ); ?></div>
					<h3><?php ip_te( 'Aportes únicos o recurrentes' ); ?></h3>
					<p style="font-size:14px;color:var(--ip-muted-text);">
						<?php ip_te( 'Transferencia bancaria directa en Ecuador y pasarelas locales o internacionales (en preparación según definición de proveedores de la asociación).' ); ?>
					</p>
					<button type="button" class="ip-btn ip-btn--gold" data-ip-donate="1" data-dest-type="general" data-title="<?php ip_ta( 'Donación Individual' ); ?>">
						<?php ip_te( 'Registrar mi aporte' ); ?>
					</button>
				</article>

				<article class="ip-step-card">
					<div class="ip-step-card__num"><?php ip_te( 'Empresas y responsabilidad social' ); ?></div>
					<h3><?php ip_te( 'Alianzas y patrocinio técnico o financiero' ); ?></h3>
					<p style="font-size:14px;color:var(--ip-muted-text);">
						<?php ip_te( 'Cofinanciamiento de proyectos, aportes en especie, voluntariado corporativo o respaldo a una de las ocho líneas de acción.' ); ?>
					</p>
					<a href="<?php echo esc_url( $contacto_url ); ?>" class="ip-btn ip-btn--outline">
						<?php ip_te( 'Contactar para alianzas' ); ?>
					</a>
				</article>

				<article class="ip-step-card">
					<div class="ip-step-card__num"><?php ip_te( 'Cooperación internacional y fundaciones' ); ?></div>
					<h3><?php ip_te( 'Subvenciones y proyectos en territorio' ); ?></h3>
					<p style="font-size:14px;color:var(--ip-muted-text);">
						<?php ip_te( 'Documentación institucional, informes técnicos y coordinación bilingüe (ES/EN) para convocatorias y acuerdos de cooperación.' ); ?>
					</p>
					<a href="<?php echo esc_url( $contacto_url ); ?>" class="ip-btn ip-btn--outline">
						<?php ip_te( 'Solicitar dossier institucional' ); ?>
					</a>
				</article>
			</div>

			<div class="ip-notice" style="margin-top:28px;">
				<h3 style="font-size:18px;margin-bottom:8px;"><?php ip_te( 'Transparencia sobre medios de pago y comisiones' ); ?></h3>
				<p style="margin-bottom:8px;"><strong><?php ip_te( 'Cuenta bancaria institucional:' ); ?></strong> <?php echo esc_html( $bank_info ); ?></p>
				<p style="margin-bottom:8px;">
					<strong><?php ip_te( 'Estado de pasarelas en línea:' ); ?></strong>
					<?php echo esc_html( sprintf( ip_t( 'Local Ecuador: %1$s · Internacional: %2$s' ), $local_gw_lbl, $intl_gw_lbl ) ); ?>
				</p>
				<p style="margin:0;color:var(--ip-muted-text);"><?php echo esc_html( $fee_note ); ?></p>
			</div>
		</div>
	</section>
</main>

<?php get_footer(); ?>
