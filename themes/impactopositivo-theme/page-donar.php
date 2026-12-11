<?php
/* Template Name: Cómo Apoyar y Donar */
get_header();

$bank_info      = trim( (string) ip_opt( 'donate_bank_info', '' ) );
$swift_info     = trim( (string) ip_opt( 'swift_bank_info', '' ) );
$fee_note       = trim( (string) ip_opt( 'donate_fee_note', '' ) );
$local_gw_url   = trim( (string) ip_opt( 'gateway_local_url', '' ) );
$local_gw_prov  = trim( (string) ip_opt( 'gateway_local_provider', 'pendiente' ) );
$intl_gw_url    = trim( (string) ip_opt( 'gateway_intl_url', '' ) );
$intl_gw_prov   = trim( (string) ip_opt( 'gateway_intl_provider', 'pendiente' ) );
$dossier_es     = trim( (string) ip_opt( 'dossier_pdf_es', '' ) );
$dossier_en     = trim( (string) ip_opt( 'dossier_pdf_en', '' ) );
$coop_email     = trim( (string) ip_opt( 'coop_email', '' ) );
$fiscal_note    = trim( (string) ip_opt( 'fiscal_sponsor_note', '' ) );
$legal_ruc      = trim( (string) ip_opt( 'legal_ruc', '' ) );
$legal_agree    = trim( (string) ip_opt( 'legal_agreement', '' ) );
$legal_tax_note = trim( (string) ip_opt( 'legal_tax_note', '' ) );

$active_lang     = function_exists( 'ip_lang' ) ? ip_lang() : 'es';
$primary_dossier = ( 'en' === $active_lang )
	? ( '' !== $dossier_en ? $dossier_en : $dossier_es )
	: ( '' !== $dossier_es ? $dossier_es : $dossier_en );

$has_coop_kit = '' !== $dossier_es || '' !== $dossier_en || '' !== $swift_info || '' !== $fiscal_note || '' !== $coop_email || '' !== $legal_ruc || '' !== $legal_agree;

$active_gateways = [];
if ( '' !== $local_gw_url ) {
	$active_gateways[] = 'pendiente' !== $local_gw_prov ? ucfirst( $local_gw_prov ) : ip_t( 'Pago en línea (Ecuador)' );
}
if ( '' !== $intl_gw_url ) {
	$active_gateways[] = 'pendiente' !== $intl_gw_prov ? ucfirst( $intl_gw_prov ) : ip_t( 'Pago en línea internacional' );
}

$contacto_url = ip_get_page_url( 'contacto', 'page-contacto.php' );
$spon_url     = ip_archive_url( 'apadrinamiento', 'apadrinamiento' );
$projects_url = ip_archive_url( 'proyecto', 'proyectos' );
$transp_url   = ip_get_page_url( 'transparencia', 'page-transparencia.php' );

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

	<!-- Campañas activas -->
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
								<h3 class="ip-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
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
								<div style="display:flex;gap:8px;flex-wrap:wrap;margin-top:auto;">
									<button type="button" class="ip-btn ip-btn--gold" style="flex:1;" data-ip-donate="1" data-dest-type="campana" data-dest-id="<?php echo (int) $cid; ?>" data-title="<?php the_title_attribute(); ?>">
										<?php ip_te( 'Apoyar esta campaña' ); ?>
									</button>
									<a href="<?php the_permalink(); ?>" class="ip-btn ip-btn--outline">
										<?php ip_te( 'Ver detalle' ); ?>
									</a>
								</div>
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
						<?php ip_te( 'Aportes mediante transferencia bancaria y canales seguros habilitados, con comprobante y código de seguimiento.' ); ?>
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
					<a href="<?php echo esc_url( add_query_arg( 'motivo', 'alianza', $contacto_url ) ); ?>" class="ip-btn ip-btn--outline">
						<?php ip_te( 'Contactar para alianzas' ); ?>
					</a>
				</article>

				<article class="ip-step-card">
					<div class="ip-step-card__num"><?php ip_te( 'Cooperación internacional y fundaciones' ); ?></div>
					<h3><?php ip_te( 'Subvenciones y proyectos en territorio' ); ?></h3>
					<p style="font-size:14px;color:var(--ip-muted-text);">
						<?php ip_te( 'Documentación institucional, informes técnicos y coordinación bilingüe (ES/EN) para convocatorias y acuerdos de cooperación.' ); ?>
					</p>
					<?php if ( '' !== $primary_dossier ) : ?>
						<a href="<?php echo esc_url( $primary_dossier ); ?>" target="_blank" rel="noopener noreferrer" class="ip-btn ip-btn--outline">
							<?php ip_te( 'Descargar dossier institucional (PDF)' ); ?>
						</a>
					<?php else : ?>
						<a href="<?php echo esc_url( add_query_arg( 'motivo', 'alianza', $contacto_url ) ); ?>" class="ip-btn ip-btn--outline">
							<?php ip_te( 'Solicitar dossier institucional' ); ?>
						</a>
					<?php endif; ?>
				</article>
			</div>

			<?php if ( '' !== $bank_info || ! empty( $active_gateways ) || '' !== $fee_note || '' !== $legal_tax_note ) : ?>
				<div class="ip-notice" style="margin-top:28px;">
					<h3 style="font-size:18px;margin-bottom:8px;"><?php ip_te( 'Transparencia sobre medios de pago y comisiones' ); ?></h3>
					<?php if ( '' !== $bank_info ) : ?>
						<p style="margin-bottom:8px;white-space:pre-line;"><strong><?php ip_te( 'Cuenta bancaria institucional:' ); ?></strong><br><?php echo esc_html( $bank_info ); ?></p>
					<?php endif; ?>
					<?php if ( ! empty( $active_gateways ) ) : ?>
						<p style="margin-bottom:8px;">
							<strong><?php ip_te( 'Canales en línea habilitados:' ); ?></strong>
							<?php echo esc_html( implode( ' · ', $active_gateways ) ); ?>
						</p>
					<?php endif; ?>
					<?php if ( '' !== $legal_tax_note ) : ?>
						<p style="margin-bottom:8px;"><?php echo esc_html( $legal_tax_note ); ?></p>
					<?php endif; ?>
					<?php if ( '' !== $fee_note ) : ?>
						<p style="margin:0;color:var(--ip-muted-text);"><?php echo esc_html( $fee_note ); ?></p>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</div>
	</section>

	<!-- Kit de Debida Diligencia y Cooperación Internacional (condicional: oculto hasta completar datos) -->
	<?php if ( $has_coop_kit ) : ?>
		<section id="cooperacion-internacional" class="ip-section">
			<div class="ip-container">
				<div class="ip-section-head">
					<div>
						<span class="ip-kicker"><?php ip_te( 'Cooperación internacional, embajadas y fundaciones' ); ?></span>
						<h2 style="margin:0;"><?php ip_te( 'Información institucional y debida diligencia' ); ?></h2>
					</div>
					<a href="<?php echo esc_url( $transp_url ); ?>" class="ip-link-inline">
						<?php ip_te( 'Ver repositorio de Transparencia →' ); ?>
					</a>
				</div>

				<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,290px),1fr));gap:20px;">
					<?php if ( '' !== $dossier_es || '' !== $dossier_en ) : ?>
						<article class="ip-card" style="padding:24px;">
							<h3 style="margin-bottom:10px;"><?php ip_te( 'Dossier institucional (PDF)' ); ?></h3>
							<p style="font-size:14px;color:var(--ip-muted-text);margin-bottom:16px;">
								<?php ip_te( 'Perfil organizacional, líneas de acción, capacidad técnica y marco de gobernanza para evaluadores y aliados.' ); ?>
							</p>
							<div style="display:flex;flex-wrap:wrap;gap:10px;">
								<?php if ( '' !== $dossier_es ) : ?>
									<a href="<?php echo esc_url( $dossier_es ); ?>" target="_blank" rel="noopener noreferrer" class="ip-btn ip-btn--navy">
										<?php ip_te( 'Dossier en Español (PDF)' ); ?>
									</a>
								<?php endif; ?>
								<?php if ( '' !== $dossier_en ) : ?>
									<a href="<?php echo esc_url( $dossier_en ); ?>" target="_blank" rel="noopener noreferrer" class="ip-btn ip-btn--outline">
										<?php ip_te( 'Institutional Profile (EN PDF)' ); ?>
									</a>
								<?php endif; ?>
							</div>
						</article>
					<?php endif; ?>

					<?php if ( '' !== $swift_info || '' !== $fiscal_note ) : ?>
						<article class="ip-card" style="padding:24px;">
							<h3 style="margin-bottom:10px;"><?php ip_te( 'Transferencias internacionales y patrocinio fiscal' ); ?></h3>
							<?php if ( '' !== $swift_info ) : ?>
								<p style="font-size:14px;white-space:pre-line;margin-bottom:12px;"><?php echo esc_html( $swift_info ); ?></p>
							<?php endif; ?>
							<?php if ( '' !== $fiscal_note ) : ?>
								<p style="font-size:13.5px;color:var(--ip-muted-text);margin:0;"><?php echo esc_html( $fiscal_note ); ?></p>
							<?php endif; ?>
						</article>
					<?php endif; ?>

					<?php if ( '' !== $legal_ruc || '' !== $legal_agree || '' !== $coop_email ) : ?>
						<article class="ip-card" style="padding:24px;">
							<h3 style="margin-bottom:10px;"><?php ip_te( 'Identificación jurídica y contacto directo' ); ?></h3>
							<?php if ( '' !== $legal_ruc ) : ?>
								<p style="font-size:14px;margin-bottom:8px;"><strong><?php ip_te( 'RUC:' ); ?></strong> <?php echo esc_html( $legal_ruc ); ?></p>
							<?php endif; ?>
							<?php if ( '' !== $legal_agree ) : ?>
								<p style="font-size:14px;margin-bottom:8px;"><strong><?php ip_te( 'Registro legal:' ); ?></strong> <?php echo esc_html( $legal_agree ); ?></p>
							<?php endif; ?>
							<?php if ( '' !== $coop_email ) : ?>
								<p style="font-size:14px;margin:0;">
									<strong><?php ip_te( 'Mesa de cooperación:' ); ?></strong><br>
									<a href="mailto:<?php echo esc_attr( $coop_email ); ?>" class="ip-link-inline"><?php echo esc_html( $coop_email ); ?></a>
								</p>
							<?php endif; ?>
						</article>
					<?php endif; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>
</main>

<?php get_footer(); ?>
