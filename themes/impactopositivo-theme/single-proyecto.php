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
	$pct_directo  = (int) get_post_meta( $pid, '_ip_pct_directo', true );
	$aliado       = get_post_meta( $pid, '_ip_aliado', true );
	$ubicacion    = get_post_meta( $pid, '_ip_ubicacion', true ) ?: 'Ecuador';
	$alcance      = get_post_meta( $pid, '_ip_alcance', true );
	$fecha_inicio = get_post_meta( $pid, '_ip_fecha_inicio', true );
	$fecha_fin    = get_post_meta( $pid, '_ip_fecha_fin', true );
	$objetivo     = get_post_meta( $pid, '_ip_objetivo', true );
	$ods_raw      = trim( (string) get_post_meta( $pid, '_ip_ods', true ) );
	$ind_raw      = trim( (string) get_post_meta( $pid, '_ip_indicadores', true ) );
	$ficha_pdf    = trim( (string) get_post_meta( $pid, '_ip_ficha_tecnica_pdf', true ) );
	$test_texto   = trim( (string) get_post_meta( $pid, '_ip_testimonio_texto', true ) );
	$test_autor   = trim( (string) get_post_meta( $pid, '_ip_testimonio_autor', true ) );
	$test_ok      = get_post_meta( $pid, '_ip_testimonio_consentimiento', true );
	$avances_raw  = get_post_meta( $pid, '_ip_avances', true );
	$galeria_raw  = get_post_meta( $pid, '_ip_galeria_urls', true );
	$informes_raw = get_post_meta( $pid, '_ip_informes_urls', true );
	$pct          = $meta > 0 ? min( 100, (int) round( ( $recaudado / $meta ) * 100 ) ) : 0;
	$faltante     = max( 0, $meta - $recaudado );
	$terms        = get_the_terms( $pid, 'linea_accion' );

	// Si el proyecto no define ODS específicos, heredar los ODS configurados en su primera línea de acción.
	if ( '' === $ods_raw && $terms && ! is_wp_error( $terms ) && isset( $terms[0]->term_id ) ) {
		$ods_raw = trim( (string) get_term_meta( $terms[0]->term_id, '_ip_linea_ods', true ) );
	}

	$indicadores = [];
	if ( '' !== $ind_raw ) {
		foreach ( preg_split( '/\r\n|\r|\n/', $ind_raw ) as $line ) {
			$parts = array_map( 'trim', explode( '|', $line, 3 ) );
			if ( count( $parts ) >= 2 && '' !== $parts[0] && '' !== $parts[1] ) {
				$indicadores[] = [
					'val'    => $parts[0],
					'label'  => $parts[1],
					'source' => $parts[2] ?? '',
				];
			}
		}
	}
	?>
	<section class="ip-section">
		<div class="ip-container">
			<?php
			ip_render_breadcrumbs( [
				[ 'label' => ip_t( 'Inicio' ), 'url' => ip_home_url() ],
				[ 'label' => ip_t( 'Proyectos' ), 'url' => ip_archive_url( 'proyecto', 'proyectos' ) ],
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
					<p style="font-size:14px;color:var(--ip-muted-text);margin-bottom:14px;">
						<?php echo esc_html( $ubicacion ); ?>
						<?php if ( $fecha_inicio ) : ?>
							· <?php ip_te( 'Inicio:' ); ?> <?php echo esc_html( $fecha_inicio ); ?>
						<?php endif; ?>
						<?php if ( $fecha_fin ) : ?>
							· <?php ip_te( 'Cierre:' ); ?> <?php echo esc_html( $fecha_fin ); ?>
						<?php endif; ?>
						<?php if ( $alcance ) : ?>
							· <?php echo esc_html( $alcance ); ?>
						<?php endif; ?>
					</p>

					<?php if ( '' !== $ods_raw && function_exists( 'ip_render_ods_badges' ) ) : ?>
						<div style="margin-bottom:22px;">
							<?php ip_render_ods_badges( $ods_raw, false ); ?>
						</div>
					<?php endif; ?>

					<?php if ( has_post_thumbnail() ) : ?>
						<div style="border-radius:10px;overflow:hidden;margin-bottom:28px;border:1px solid var(--ip-sand);">
							<?php the_post_thumbnail( 'large', [ 'style' => 'width:100%;height:auto;display:block;' ] ); ?>
						</div>
					<?php endif; ?>

					<?php if ( $objetivo ) : ?>
						<div class="ip-notice" style="margin-bottom:24px;">
							<h2 style="font-size:20px;margin-bottom:8px;"><?php ip_te( 'Objetivo del proyecto' ); ?></h2>
							<p style="margin:0;"><?php echo esc_html( $objetivo ); ?></p>
						</div>
					<?php endif; ?>

					<?php if ( ! empty( $indicadores ) ) : ?>
						<section style="margin-bottom:28px;">
							<h2 style="font-size:20px;margin-bottom:12px;"><?php ip_te( 'Indicadores verificables de resultado' ); ?></h2>
							<div class="ip-kpi-strip" style="grid-template-columns:repeat(auto-fit,minmax(min(100%,180px),1fr));">
								<?php foreach ( $indicadores as $ind ) : ?>
									<div class="ip-kpi-card">
										<div class="ip-kpi-card__val ip-tabular"><?php echo esc_html( $ind['val'] ); ?></div>
										<p class="ip-kpi-card__label"><?php echo esc_html( $ind['label'] ); ?></p>
										<?php if ( '' !== $ind['source'] ) : ?>
											<div style="font-size:12px;color:var(--ip-muted-text);margin-top:6px;"><?php echo esc_html( $ind['source'] ); ?></div>
										<?php endif; ?>
									</div>
								<?php endforeach; ?>
							</div>
						</section>
					<?php endif; ?>

					<div style="max-width:68ch;">
						<?php the_content(); ?>
					</div>

					<?php if ( '' !== $test_texto && '1' === $test_ok ) : ?>
						<blockquote class="ip-notice" style="margin:32px 0;border-left:4px solid var(--ip-teal);font-style:italic;">
							<p style="margin:0 0 8px;font-size:16px;color:var(--ip-navy);">“<?php echo esc_html( $test_texto ); ?>”</p>
							<?php if ( '' !== $test_autor ) : ?>
								<footer style="font-style:normal;font-size:13.5px;color:var(--ip-muted-text);font-weight:600;">— <?php echo esc_html( $test_autor ); ?></footer>
							<?php endif; ?>
						</blockquote>
					<?php endif; ?>

					<?php
					$avances = array_filter( array_map( 'trim', explode( "\n", (string) $avances_raw ) ) );
					if ( ! empty( $avances ) ) : ?>
						<section style="margin-top:36px;">
							<h2><?php ip_te( 'Avances e hitos registrados' ); ?></h2>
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
							<h2><?php ip_te( 'Galería fotográfica' ); ?></h2>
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
							<h2><?php ip_te( 'Informes y documentos asociados' ); ?></h2>
							<ul style="list-style:none;padding:0;margin:0;display:grid;gap:10px;">
								<?php foreach ( $informes as $inf ) :
									$parts = array_map( 'trim', explode( '|', $inf, 2 ) );
									$label = count( $parts ) === 2 ? $parts[0] : ip_t( 'Descargar documento PDF' );
									$url   = count( $parts ) === 2 ? $parts[1] : $parts[0];
									?>
									<li class="ip-notice" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;">
										<span><?php echo esc_html( $label ); ?></span>
										<a href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener noreferrer" class="ip-btn ip-btn--outline">
											<?php ip_te( 'Descargar' ); ?>
										</a>
									</li>
								<?php endforeach; ?>
							</ul>
						</section>
					<?php endif; ?>

					<?php if ( function_exists( 'ip_render_share_bar' ) ) { ip_render_share_bar( get_the_title(), get_permalink() ); } ?>
				</article>

				<aside class="ip-aside-box" aria-label="<?php ip_ta( 'Resumen de financiamiento y apoyo' ); ?>">
					<span class="ip-kicker"><?php echo esc_html( ip_project_modality_label( $tipo ) ); ?></span>
					<p style="font-size:13.5px;color:var(--ip-muted-text);margin-bottom:16px;">
						<strong><?php ip_te( 'Estado:' ); ?></strong> <?php echo esc_html( ip_project_status_label( $estado ) ); ?>
					</p>

					<?php if ( 'crowdfunding' === $tipo && $meta > 0 ) : ?>
						<div class="ip-tabular" style="font-size:30px;font-weight:700;line-height:1.1;margin-bottom:4px;">
							$<?php echo esc_html( number_format( $recaudado, 0 ) ); ?>
						</div>
						<p class="ip-tabular" style="font-size:13.5px;color:var(--ip-muted-text);margin-bottom:12px;">
							<?php echo esc_html( sprintf( ip_t( 'recaudados de $%1$s (%2$d%%)' ), number_format( $meta, 0 ), (int) $pct ) ); ?>
						</p>
						<div class="ip-progress" role="progressbar" aria-valuenow="<?php echo (int) $pct; ?>" aria-valuemin="0" aria-valuemax="100" style="margin-bottom:12px;">
							<div class="ip-progress__fill" style="width:<?php echo (int) $pct; ?>%;"></div>
						</div>
						<p class="ip-tabular" style="font-size:13.5px;margin-bottom:18px;">
							<?php echo esc_html( sprintf( ip_t( 'Restan $%s para alcanzar la meta estimada.' ), number_format( $faltante, 0 ) ) ); ?>
						</p>
						<button type="button" class="ip-btn ip-btn--gold ip-btn--full"
						        data-ip-donate="1"
						        data-dest-type="proyecto"
						        data-dest-id="<?php echo (int) $pid; ?>"
						        data-title="<?php the_title_attribute(); ?>">
							<?php ip_te( 'Aportar a este proyecto' ); ?>
						</button>
					<?php else : ?>
						<?php if ( $aliado ) : ?>
							<p style="font-size:14px;margin-bottom:16px;">
								<strong><?php ip_te( 'Fuente / aliado:' ); ?></strong><br>
								<?php echo esc_html( $aliado ); ?>
							</p>
						<?php endif; ?>
						<button type="button" class="ip-btn ip-btn--gold ip-btn--full"
						        data-ip-donate="1"
						        data-dest-type="proyecto"
						        data-dest-id="<?php echo (int) $pid; ?>"
						        data-title="<?php the_title_attribute(); ?>">
							<?php ip_te( 'Respaldar esta iniciativa' ); ?>
						</button>
					<?php endif; ?>

					<?php if ( $pct_directo > 0 && $pct_directo <= 100 ) : ?>
						<div style="margin-top:16px;padding-top:14px;border-top:1px solid var(--ip-sand);">
							<div style="display:flex;justify-content:space-between;font-size:13px;margin-bottom:6px;">
								<span><?php ip_te( 'Ejecución directa en territorio' ); ?></span>
								<strong class="ip-tabular"><?php echo (int) $pct_directo; ?>%</strong>
							</div>
							<div class="ip-progress" role="progressbar" aria-valuenow="<?php echo (int) $pct_directo; ?>" aria-valuemin="0" aria-valuemax="100">
								<div class="ip-progress__fill" style="width:<?php echo (int) $pct_directo; ?>%;"></div>
							</div>
						</div>
					<?php endif; ?>

					<?php if ( '' !== $ficha_pdf ) : ?>
						<div style="margin-top:14px;">
							<a href="<?php echo esc_url( $ficha_pdf ); ?>" target="_blank" rel="noopener noreferrer" class="ip-btn ip-btn--outline ip-btn--full">
								<?php ip_te( 'Descargar nota conceptual (PDF)' ); ?>
							</a>
						</div>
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
