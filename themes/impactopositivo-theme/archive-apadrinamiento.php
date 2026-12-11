<?php
get_header();
$priv_url = ip_get_page_url( 'privacidad', 'page-privacidad.php' );
?>

<main id="contenido-principal">
	<section class="ip-page-hero">
		<div class="ip-container">
			<?php
			ip_render_breadcrumbs( [
				[ 'label' => __( 'Inicio', 'impactopositivo' ), 'url' => home_url( '/' ) ],
				[ 'label' => __( 'Apadrinamiento NNA', 'impactopositivo' ) ],
			] );
			?>
			<span class="ip-kicker ip-kicker--on-dark"><?php esc_html_e( 'Programa de acompañamiento y protección', 'impactopositivo' ); ?></span>
			<h1><?php esc_html_e( 'Programa de Apadrinamiento NNA', 'impactopositivo' ); ?></h1>
			<p class="ip-page-hero__lead">
				<?php esc_html_e( 'Acompañamiento integral bajo estándares de salvaguarda de la niñez y adolescencia: nunca publicamos nombres completos, ubicaciones precisas ni fotografías identificables.', 'impactopositivo' ); ?>
			</p>
		</div>
	</section>

	<section class="ip-section">
		<div class="ip-container">
			<div class="ip-notice" style="margin-bottom:28px;">
				<strong><?php esc_html_e( 'Criterios de privacidad y salvaguarda NNA:', 'impactopositivo' ); ?></strong>
				<?php esc_html_e( 'Todos los perfiles utilizan códigos o alias protegidos y cuentan con revisión interna conforme a la Ley Orgánica de Protección de Datos Personales (LOPDP). ', 'impactopositivo' ); ?>
				<a href="<?php echo esc_url( $priv_url ); ?>#salvaguarda-nna" class="ip-link-inline"><?php esc_html_e( 'Leer borrador de política de salvaguarda →', 'impactopositivo' ); ?></a>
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
									<?php echo 'apadrinado' === $estado ? esc_html__( 'Acompañamiento activo', 'impactopositivo' ) : esc_html__( 'Disponible para acompañamiento', 'impactopositivo' ); ?>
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
									        data-title="<?php echo esc_attr( 'Apadrinamiento: ' . $codigo ); ?>">
										<?php printf( esc_html__( 'Acompañar ($%d / mes)', 'impactopositivo' ), (int) $monto ); ?>
									</button>
								<?php endif; ?>
							</div>
						</article>
					<?php endwhile; ?>
				</div>
				<?php the_posts_pagination(); ?>
			<?php else : ?>
				<div class="ip-notice">
					<p style="margin-bottom:14px;"><?php esc_html_e( 'Aún no se han publicado cupos de acompañamiento desde WordPress (Apadrinamiento NNA → Añadir perfil protegido). También puedes aportar al fondo general de niñez y educación.', 'impactopositivo' ); ?></p>
					<button type="button" class="ip-btn ip-btn--gold" data-ip-donate="1" data-dest-type="apadrinamiento" data-freq="monthly" data-title="<?php esc_attr_e( 'Programa de Apadrinamiento NNA', 'impactopositivo' ); ?>">
						<?php esc_html_e( 'Consultar o aportar al programa', 'impactopositivo' ); ?>
					</button>
				</div>
			<?php endif; ?>
		</div>
	</section>
</main>

<?php get_footer(); ?>
