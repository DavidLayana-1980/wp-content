<?php
get_header();
$priv_url = ip_get_page_url( 'privacidad', 'page-privacidad.php' );
?>

<main id="contenido-principal">
	<section class="ip-page-hero">
		<div class="ip-container">
			<?php
			ip_render_breadcrumbs( [
				[ 'label' => ip_t( 'Inicio' ), 'url' => ip_home_url() ],
				[ 'label' => ip_t( 'Apadrinamiento NNA' ) ],
			] );
			?>
			<span class="ip-kicker ip-kicker--on-dark"><?php ip_te( 'Programa de acompañamiento y protección' ); ?></span>
			<h1><?php ip_te( 'Programa de Apadrinamiento NNA' ); ?></h1>
			<p class="ip-page-hero__lead">
				<?php ip_te( 'Acompañamiento integral bajo estándares de salvaguarda de la niñez y adolescencia: nunca publicamos nombres completos, ubicaciones precisas ni fotografías identificables.' ); ?>
			</p>
		</div>
	</section>

	<section class="ip-section">
		<div class="ip-container">
			<div class="ip-notice" style="margin-bottom:28px;">
				<strong><?php ip_te( 'Criterios de privacidad y salvaguarda NNA:' ); ?></strong>
				<?php ip_te( 'Todos los perfiles utilizan códigos o alias protegidos y cuentan con revisión interna conforme a la Ley Orgánica de Protección de Datos Personales (LOPDP).' ); ?>
				<a href="<?php echo esc_url( $priv_url ); ?>#salvaguarda-nna" class="ip-link-inline"><?php ip_te( 'Leer política de salvaguarda NNA →' ); ?></a>
			</div>

			<?php if ( have_posts() ) : ?>
				<div class="ip-cards-grid">
					<?php while ( have_posts() ) : the_post();
						$pid    = get_the_ID();
						$codigo = get_post_meta( $pid, '_ip_nna_codigo', true ) ?: get_the_title();
						$rango  = get_post_meta( $pid, '_ip_nna_rango_edad', true );
						$estado = get_post_meta( $pid, '_ip_nna_estado', true ) ?: 'disponible';
						$monto  = floatval( get_post_meta( $pid, '_ip_nna_monto_mensual', true ) ) ?: 30;
						$terms  = get_the_terms( $pid, 'linea_accion' );
						if ( 'inactivo' === $estado ) {
							continue;
						}
						?>
						<article class="ip-card">
							<div class="ip-card__body">
								<div class="ip-meta-line">
									<?php echo esc_html( 'apadrinado' === $estado ? ip_t( 'Acompañamiento activo' ) : ip_t( 'Disponible para acompañamiento' ) ); ?>
									<?php echo $rango ? ' · ' . esc_html( $rango ) : ''; ?>
								</div>
								<h2 class="ip-card__title"><a href="<?php the_permalink(); ?>"><?php echo esc_html( $codigo ); ?></a></h2>
								<?php if ( $terms && ! is_wp_error( $terms ) ) : ?>
									<div style="font-size:12.5px;color:var(--ip-muted-text);"><?php echo esc_html( implode( ' · ', wp_list_pluck( $terms, 'name' ) ) ); ?></div>
								<?php endif; ?>
								<div class="ip-card__excerpt"><?php the_excerpt(); ?></div>

								<?php if ( 'disponible' === $estado ) : ?>
									<button type="button" class="ip-btn ip-btn--gold ip-btn--full"
									        data-ip-donate="1"
									        data-dest-type="apadrinamiento"
									        data-dest-id="<?php echo (int) $pid; ?>"
									        data-freq="monthly"
									        data-amount="<?php echo (int) $monto; ?>"
									        data-title="<?php echo esc_attr( ip_t( 'Apadrinamiento:' ) . ' ' . $codigo ); ?>">
										<?php echo esc_html( sprintf( ip_t( 'Acompañar ($%d / mes)' ), (int) $monto ) ); ?>
									</button>
								<?php endif; ?>
							</div>
						</article>
					<?php endwhile; ?>
				</div>
				<?php the_posts_pagination(); ?>
			<?php else : ?>
				<div class="ip-notice">
					<p style="margin-bottom:14px;"><?php ip_te( 'Actualmente los cupos de acompañamiento se coordinan directamente con nuestro equipo técnico. También puedes respaldar el fondo general de niñez y educación.' ); ?></p>
					<button type="button" class="ip-btn ip-btn--gold" data-ip-donate="1" data-dest-type="apadrinamiento" data-freq="monthly" data-title="<?php ip_ta( 'Programa de Apadrinamiento NNA' ); ?>">
						<?php ip_te( 'Consultar o aportar al programa' ); ?>
					</button>
				</div>
			<?php endif; ?>
		</div>
	</section>

	<section class="ip-section ip-section--white">
		<div class="ip-container">
			<span class="ip-kicker"><?php ip_te( 'Proceso transparente y seguro' ); ?></span>
			<h2 style="margin-bottom:28px;"><?php ip_te( 'Cómo funciona el acompañamiento mensual' ); ?></h2>
			<div class="ip-steps-grid" style="grid-template-columns:repeat(auto-fit,minmax(min(100%,220px),1fr));">
				<div class="ip-step-card">
					<div class="ip-step-card__num ip-tabular">01</div>
					<h3><?php ip_te( 'Eliges un cupo protegido' ); ?></h3>
					<p style="font-size:14.5px;color:var(--ip-muted-text);margin:0;"><?php ip_te( 'Seleccionas un código protegido o el fondo general de acompañamiento escolar y comunitario.' ); ?></p>
				</div>
				<div class="ip-step-card">
					<div class="ip-step-card__num ip-tabular">02</div>
					<h3><?php ip_te( 'Confirmación y referencia' ); ?></h3>
					<p style="font-size:14.5px;color:var(--ip-muted-text);margin:0;"><?php ip_te( 'Recibes un código de seguimiento único y el detalle transparente de cómo se canaliza el aporte.' ); ?></p>
				</div>
				<div class="ip-step-card">
					<div class="ip-step-card__num ip-tabular">03</div>
					<h3><?php ip_te( 'Acompañamiento en territorio' ); ?></h3>
					<p style="font-size:14.5px;color:var(--ip-muted-text);margin:0;"><?php ip_te( 'Los recursos fortalecen insumos escolares, acompañamiento educativo y actividades comunitarias seguras.' ); ?></p>
				</div>
				<div class="ip-step-card">
					<div class="ip-step-card__num ip-tabular">04</div>
					<h3><?php ip_te( 'Reportes periódicos' ); ?></h3>
					<p style="font-size:14.5px;color:var(--ip-muted-text);margin:0;"><?php ip_te( 'Compartimos informes programáticos de avance resguardando siempre la identidad y privacidad del NNA.' ); ?></p>
				</div>
			</div>
		</div>
	</section>

	<section class="ip-section">
		<div class="ip-container" style="max-width:820px;">
			<span class="ip-kicker"><?php ip_te( 'Preguntas frecuentes' ); ?></span>
			<h2 style="margin-bottom:20px;"><?php ip_te( 'Dudas habituales sobre el apadrinamiento' ); ?></h2>
			<div class="ip-faq">
				<details>
					<summary><?php ip_te( '¿Por qué no se muestran fotografías ni nombres completos?' ); ?></summary>
					<p><?php ip_te( 'Por principio ético y en cumplimiento de la LOPDP del Ecuador, protegemos la dignidad, seguridad e identidad de niñas, niños y adolescentes evitando cualquier exposición pública identificable.' ); ?></p>
				</details>
				<details>
					<summary><?php ip_te( '¿Cómo sé que mi aporte mensual llega al programa?' ); ?></summary>
					<p><?php ip_te( 'Cada aporte recibe un código de referencia y se integra en los reportes programáticos y balances publicados en nuestra sección de Transparencia.' ); ?></p>
				</details>
				<details>
					<summary><?php ip_te( '¿Puedo modificar o cancelar mi acompañamiento cuando lo necesite?' ); ?></summary>
					<p><?php ip_te( 'Sí. Puedes pausar, ajustar el monto o dar de baja tu compromiso mensual en cualquier momento escribiendo a nuestro canal oficial.' ); ?></p>
				</details>
			</div>
		</div>
	</section>
</main>

<?php get_footer(); ?>
