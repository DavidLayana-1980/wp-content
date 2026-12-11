<?php
/**
 * Plantilla dedicada para campañas activas de recaudación (CPT: campana).
 */
get_header();
$donar_url = ip_get_page_url( 'donar', 'page-donar.php' );
?>

<main id="contenido-principal">
<?php if ( have_posts() ) : while ( have_posts() ) : the_post();
	$cid       = get_the_ID();
	$meta      = floatval( get_post_meta( $cid, '_ip_meta_usd', true ) );
	$recaudado = floatval( get_post_meta( $cid, '_ip_recaudado_usd', true ) );
	$pct       = $meta > 0 ? min( 100, (int) round( ( $recaudado / $meta ) * 100 ) ) : 0;
	$estado    = get_post_meta( $cid, '_ip_campana_estado', true ) ?: 'activa';
	$modalidad = get_post_meta( $cid, '_ip_campana_modalidad', true ) ?: 'ambas';
	$fecha_fin = get_post_meta( $cid, '_ip_fecha_fin', true );
	$cta_label = trim( (string) get_post_meta( $cid, '_ip_campana_cta', true ) ) ?: ip_t( 'Apoyar esta campaña' );
	$montos_s  = get_post_meta( $cid, '_ip_campana_montos', true ) ?: ip_opt( 'donate_amounts', '15,30,60,100' );
	$montos    = array_values( array_filter( array_map( 'floatval', explode( ',', $montos_s ) ), function ( $n ) {
		return $n > 0;
	} ) );
	$impacto_raw = trim( (string) get_post_meta( $cid, '_ip_campana_impacto', true ) );
	$impacto_rows = [];
	if ( '' !== $impacto_raw ) {
		foreach ( preg_split( '/\r\n|\r|\n/', $impacto_raw ) as $line ) {
			$parts = array_map( 'trim', explode( '|', $line, 2 ) );
			if ( count( $parts ) === 2 && '' !== $parts[0] && '' !== $parts[1] ) {
				$impacto_rows[] = [ 'amount' => $parts[0], 'desc' => $parts[1] ];
			}
		}
	}
	$default_freq = ( 'monthly' === $modalidad ) ? 'monthly' : 'once';
	$default_amt  = ! empty( $montos ) ? (int) $montos[ min( 1, count( $montos ) - 1 ) ] : 30;
	?>
	<section class="ip-page-hero">
		<div class="ip-container">
			<?php
			ip_render_breadcrumbs( [
				[ 'label' => ip_t( 'Inicio' ), 'url' => ip_home_url() ],
				[ 'label' => ip_t( 'Cómo apoyar' ), 'url' => $donar_url ],
				[ 'label' => get_the_title() ],
			] );
			?>
			<span class="ip-kicker ip-kicker--on-dark">
				<?php
				if ( 'finalizada' === $estado ) {
					ip_te( 'Campaña finalizada' );
				} else {
					ip_te( 'Campaña de recaudación activa' );
				}
				if ( $fecha_fin ) {
					echo ' · ' . esc_html( sprintf( ip_t( 'Cierre: %s' ), $fecha_fin ) );
				}
				?>
			</span>
			<h1><?php the_title(); ?></h1>
			<?php if ( has_excerpt() ) : ?>
				<p class="ip-page-hero__lead"><?php echo esc_html( get_the_excerpt() ); ?></p>
			<?php endif; ?>
		</div>
	</section>

	<section class="ip-section">
		<div class="ip-container" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,320px),1fr));gap:44px;align-items:start;">
			<div>
				<?php if ( has_post_thumbnail() ) : ?>
					<div style="border-radius:8px;overflow:hidden;margin-bottom:28px;">
						<?php the_post_thumbnail( 'large', [ 'style' => 'width:100%;height:auto;display:block;' ] ); ?>
					</div>
				<?php endif; ?>

				<div class="ip-entry-content">
					<?php the_content(); ?>
				</div>

				<?php if ( ! empty( $impacto_rows ) ) : ?>
					<div style="margin-top:32px;">
						<h2 style="margin-bottom:14px;"><?php ip_te( '¿Qué logra tu aporte en esta campaña?' ); ?></h2>
						<div class="ip-kpi-strip" style="grid-template-columns:repeat(auto-fit,minmax(min(100%,210px),1fr));">
							<?php foreach ( $impacto_rows as $row ) : ?>
								<div class="ip-kpi-card">
									<div class="ip-kpi-card__val ip-tabular">$<?php echo esc_html( ltrim( $row['amount'], '$' ) ); ?></div>
									<p class="ip-kpi-card__label"><?php echo esc_html( $row['desc'] ); ?></p>
								</div>
							<?php endforeach; ?>
						</div>
					</div>
				<?php endif; ?>

				<?php if ( function_exists( 'ip_render_share_bar' ) ) { ip_render_share_bar( get_the_title(), get_permalink() ); } ?>
			</div>

			<aside class="ip-card" style="padding:28px;position:sticky;top:96px;">
				<span class="ip-kicker"><?php ip_te( 'Respalda esta causa' ); ?></span>
				<h2 style="font-size:1.45rem;margin-bottom:14px;"><?php echo esc_html( $cta_label ); ?></h2>

				<?php if ( $meta > 0 ) : ?>
					<div class="ip-progress" role="progressbar" aria-valuenow="<?php echo (int) $pct; ?>" aria-valuemin="0" aria-valuemax="100" aria-label="<?php ip_ta( 'Avance de recaudación' ); ?>">
						<div class="ip-progress__fill" style="width:<?php echo (int) $pct; ?>%;"></div>
					</div>
					<div class="ip-progress__stats ip-tabular" style="margin-bottom:18px;">
						<span><strong>$<?php echo esc_html( number_format( $recaudado, 0 ) ); ?></strong> / $<?php echo esc_html( number_format( $meta, 0 ) ); ?> USD</span>
						<span><?php echo (int) $pct; ?>%</span>
					</div>
				<?php endif; ?>

				<?php if ( 'finalizada' !== $estado ) : ?>
					<?php if ( ! empty( $montos ) ) : ?>
						<p style="font-size:13.5px;color:var(--ip-muted-text);margin-bottom:10px;"><?php ip_te( 'Selecciona un monto sugerido (USD):' ); ?></p>
						<div class="ip-amount-grid" style="margin-bottom:16px;">
							<?php foreach ( $montos as $m ) : ?>
								<button type="button" class="ip-amount-btn"
								        data-ip-donate="1"
								        data-dest-type="campana"
								        data-dest-id="<?php echo (int) $cid; ?>"
								        data-freq="<?php echo esc_attr( $default_freq ); ?>"
								        data-amount="<?php echo esc_attr( (string) $m ); ?>"
								        data-title="<?php the_title_attribute(); ?>">
									$<?php echo esc_html( (string) $m ); ?>
								</button>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>

					<button type="button" class="ip-btn ip-btn--gold ip-btn--full"
					        data-ip-donate="1"
					        data-dest-type="campana"
					        data-dest-id="<?php echo (int) $cid; ?>"
					        data-freq="<?php echo esc_attr( $default_freq ); ?>"
					        data-amount="<?php echo (int) $default_amt; ?>"
					        data-title="<?php the_title_attribute(); ?>">
						<?php echo esc_html( $cta_label ); ?>
					</button>

					<?php if ( 'ambas' === $modalidad ) : ?>
						<button type="button" class="ip-btn ip-btn--outline ip-btn--full" style="margin-top:10px;"
						        data-ip-donate="1"
						        data-dest-type="campana"
						        data-dest-id="<?php echo (int) $cid; ?>"
						        data-freq="monthly"
						        data-amount="<?php echo (int) $default_amt; ?>"
						        data-title="<?php the_title_attribute(); ?>">
							<?php ip_te( 'Hacerlo aporte mensual' ); ?>
						</button>
					<?php endif; ?>
				<?php else : ?>
					<p style="font-size:14px;color:var(--ip-muted-text);margin-bottom:14px;">
						<?php ip_te( 'Esta campaña ha concluido su etapa de recaudación. Agradecemos a todas las personas y organizaciones que la hicieron posible.' ); ?>
					</p>
					<a href="<?php echo esc_url( $donar_url ); ?>" class="ip-btn ip-btn--outline ip-btn--full">
						<?php ip_te( 'Ver otras formas de apoyar' ); ?>
					</a>
				<?php endif; ?>

				<p style="font-size:12.5px;color:var(--ip-muted-text);margin:16px 0 0;border-top:1px solid var(--ip-border);padding-top:12px;">
					<?php ip_te( 'Al registrar tu aporte recibirás un código de referencia único y confirmación por correo electrónico.' ); ?>
				</p>
			</aside>
		</div>
	</section>
<?php endwhile; endif; ?>
</main>

<?php get_footer(); ?>
