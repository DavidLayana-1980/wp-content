<?php
get_header();
?>
<main id="contenido-principal">
<?php if ( have_posts() ) : while ( have_posts() ) : the_post();
	$pid          = get_the_ID();
	$tipo         = get_post_meta( $pid, '_ip_tipo_financiamiento', true ) ?: 'crowdfunding';
	$estado       = get_post_meta( $pid, '_ip_estado_proyecto', true ) ?: 'recaudacion';
	$meta         = floatval( get_post_meta( $pid, '_ip_meta_usd', true ) );
	$recaudado    = floatval( get_post_meta( $pid, '_ip_recaudado_usd', true ) );
	$aliado       = get_post_meta( $pid, '_ip_aliado', true );
	$ubicacion    = get_post_meta( $pid, '_ip_ubicacion', true ) ?: 'Ecuador';
	$alcance      = get_post_meta( $pid, '_ip_alcance', true );
	$fecha_inicio = get_post_meta( $pid, '_ip_fecha_inicio', true );
	$fecha_fin    = get_post_meta( $pid, '_ip_fecha_fin', true );
	$objetivo     = get_post_meta( $pid, '_ip_objetivo', true );
	$avances_raw  = get_post_meta( $pid, '_ip_avances', true );
	$galeria_raw  = get_post_meta( $pid, '_ip_galeria_urls', true );
	$informes_raw = get_post_meta( $pid, '_ip_informes_urls', true );
	$pct          = $meta > 0 ? min( 100, (int) round( ( $recaudado / $meta ) * 100 ) ) : 0;
	$faltante     = max( 0, $meta - $recaudado );
	$terms        = get_the_terms( $pid, 'linea_accion' );
	?>
	<section class="ip-section">
		<div class="ip-container">
			<?php
			ip_render_breadcrumbs( [
				[ 'label' => __( 'Inicio', 'impactopositivo' ), 'url' => home_url( '/' ) ],
				[ 'label' => __( 'Proyectos', 'impactopositivo' ), 'url' => get_post_type_archive_link( 'proyecto' ) ],
				[ 'label' => get_the_title() ],
			] );
			?>

			<div class="ip-project-layout">
				<article>
					<?php if ( $terms && ! is_wp_error( $terms ) ) : ?>
						<div class="ip-meta-line" style="margin-bottom:8px;">
							<?php
							$links = [];
							foreach ( $terms as $t ) {
								$links[] = '<a href="' . esc_url( get_term_link( $t ) ) . '">' . esc_html( $t->name ) . '</a>';
							}
							echo wp_kses_post( implode( ' · ', $links ) );
							?>
						</div>
					<?php endif; ?>

					<h1><?php the_title(); ?></h1>
					<p style="font-size:14px;color:var(--ip-muted-text);margin-bottom:24px;">
						<?php echo esc_html( $ubicacion ); ?>
						<?php if ( $fecha_inicio ) : ?>
							· <?php esc_html_e( 'Inicio:', 'impactopositivo' ); ?> <?php echo esc_html( $fecha_inicio ); ?>
						<?php endif; ?>
						<?php if ( $fecha_fin ) : ?>
							· <?php esc_html_e( 'Cierre:', 'impactopositivo' ); ?> <?php echo esc_html( $fecha_fin ); ?>
						<?php endif; ?>
						<?php if ( $alcance ) : ?>
							· <?php echo esc_html( $alcance ); ?>
						<?php endif; ?>
					</p>

					<?php if ( has_post_thumbnail() ) : ?>
						<div style="border-radius:10px;overflow:hidden;margin-bottom:28px;border:1px solid var(--ip-sand);">
							<?php the_post_thumbnail( 'large', [ 'style' => 'width:100%;height:auto;display:block;' ] ); ?>
						</div>
					<?php endif; ?>

					<?php if ( $objetivo ) : ?>
						<div class="ip-notice" style="margin-bottom:24px;">
							<h2 style="font-size:20px;margin-bottom:8px;"><?php esc_html_e( 'Objetivo del proyecto', 'impactopositivo' ); ?></h2>
							<p style="margin:0;"><?php echo esc_html( $objetivo ); ?></p>
						</div>
					<?php endif; ?>

					<div style="max-width:68ch;">
						<?php the_content(); ?>
					</div>

					<?php
					$avances = array_filter( array_map( 'trim', explode( "\n", (string) $avances_raw ) ) );
					if ( ! empty( $avances ) ) : ?>
						<section style="margin-top:36px;">
							<h2><?php esc_html_e( 'Avances e hitos registrados', 'impactopositivo' ); ?></h2>
							<ul style="list-style:none;padding:0;margin:0;display:grid;gap:12px;">
								<?php foreach ( $avances as $line ) :
									$parts = array_map( 'trim', explode( '|', $line, 2 ) );
									?>
									<li class="ip-notice">
										<?php if ( count( $parts ) === 2 ) : ?>
											<strong class="ip-tabular" style="color:var(--ip-teal-text);"><?php echo esc_html( $parts[0] ); ?></strong> — <?php echo esc_html( $parts[1] ); ?>
										<?php else : ?>
											<?php echo esc_html( $line ); ?>
										<?php endif; ?>
									</li>
								<?php endforeach; ?>
							</ul>
						</section>
					<?php endif; ?>

					<?php
					$galeria = array_filter( array_map( 'trim', explode( "\n", (string) $galeria_raw ) ) );
					if ( ! empty( $galeria ) ) : ?>
						<section style="margin-top:36px;">
							<h2><?php esc_html_e( 'Galería fotográfica', 'impactopositivo' ); ?></h2>
							<div class="ip-cards-grid">
								<?php foreach ( $galeria as $img_url ) : ?>
									<figure style="margin:0;border:1px solid var(--ip-sand);border-radius:8px;overflow:hidden;background:var(--ip-white);">
										<img src="<?php echo esc_url( $img_url ); ?>" alt="<?php the_title_attribute(); ?>" loading="lazy" style="width:100%;aspect-ratio:4/3;object-fit:cover;display:block;">
									</figure>
								<?php endforeach; ?>
							</div>
						</section>
					<?php endif; ?>

					<?php
					$informes = array_filter( array_map( 'trim', explode( "\n", (string) $informes_raw ) ) );
					if ( ! empty( $informes ) ) : ?>
						<section style="margin-top:36px;">
							<h2><?php esc_html_e( 'Informes y documentos asociados', 'impactopositivo' ); ?></h2>
							<ul style="list-style:none;padding:0;margin:0;display:grid;gap:10px;">
								<?php foreach ( $informes as $inf ) :
									$parts = array_map( 'trim', explode( '|', $inf, 2 ) );
									$label = count( $parts ) === 2 ? $parts[0] : __( 'Descargar documento PDF', 'impactopositivo' );
									$url   = count( $parts ) === 2 ? $parts[1] : $parts[0];
									?>
									<li class="ip-notice" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;">
										<span><?php echo esc_html( $label ); ?></span>
										<a href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener noreferrer" class="ip-btn ip-btn--outline">
											<?php esc_html_e( 'Descargar', 'impactopositivo' ); ?>
										</a>
									</li>
								<?php endforeach; ?>
							</ul>
						</section>
					<?php endif; ?>
				</article>

				<aside class="ip-aside-box" aria-label="<?php esc_attr_e( 'Resumen de financiamiento y apoyo', 'impactopositivo' ); ?>">
					<span class="ip-kicker"><?php echo esc_html( ip_project_modality_label( $tipo ) ); ?></span>
					<p style="font-size:13.5px;color:var(--ip-muted-text);margin-bottom:16px;">
						<strong><?php esc_html_e( 'Estado:', 'impactopositivo' ); ?></strong> <?php echo esc_html( ip_project_status_label( $estado ) ); ?>
					</p>

					<?php if ( 'crowdfunding' === $tipo && $meta > 0 ) : ?>
						<div class="ip-tabular" style="font-size:30px;font-weight:700;line-height:1.1;margin-bottom:4px;">
							$<?php echo esc_html( number_format( $recaudado, 0 ) ); ?>
						</div>
						<p class="ip-tabular" style="font-size:13.5px;color:var(--ip-muted-text);margin-bottom:12px;">
							<?php printf( esc_html__( 'recaudados de $%1$s (%2$d%%)', 'impactopositivo' ), esc_html( number_format( $meta, 0 ) ), (int) $pct ); ?>
						</p>
						<div class="ip-progress" role="progressbar" aria-valuenow="<?php echo (int) $pct; ?>" aria-valuemin="0" aria-valuemax="100" style="margin-bottom:12px;">
							<div class="ip-progress__fill" style="width:<?php echo (int) $pct; ?>%;"></div>
						</div>
						<p class="ip-tabular" style="font-size:13.5px;margin-bottom:18px;">
							<?php printf( esc_html__( 'Restan $%s para alcanzar la meta estimada.', 'impactopositivo' ), esc_html( number_format( $faltante, 0 ) ) ); ?>
						</p>
						<button type="button" class="ip-btn ip-btn--gold ip-btn--full"
						        data-ip-donate="1"
						        data-dest-type="proyecto"
						        data-dest-id="<?php echo (int) $pid; ?>"
						        data-title="<?php the_title_attribute(); ?>">
							<?php esc_html_e( 'Aportar a este proyecto', 'impactopositivo' ); ?>
						</button>
					<?php else : ?>
						<?php if ( $aliado ) : ?>
							<p style="font-size:14px;margin-bottom:16px;">
								<strong><?php esc_html_e( 'Fuente / aliado:', 'impactopositivo' ); ?></strong><br>
								<?php echo esc_html( $aliado ); ?>
							</p>
						<?php endif; ?>
						<button type="button" class="ip-btn ip-btn--gold ip-btn--full"
						        data-ip-donate="1"
						        data-dest-type="proyecto"
						        data-dest-id="<?php echo (int) $pid; ?>"
						        data-title="<?php the_title_attribute(); ?>">
							<?php esc_html_e( 'Respaldar esta iniciativa', 'impactopositivo' ); ?>
						</button>
					<?php endif; ?>

					<p style="font-size:12.5px;color:var(--ip-muted-text);margin:14px 0 0;">
						<?php echo esc_html( ip_opt( 'donate_fee_note', '' ) ); ?>
					</p>
				</aside>
			</div>
		</div>
	</section>
<?php endwhile; endif; ?>
</main>
<?php get_footer(); ?>
