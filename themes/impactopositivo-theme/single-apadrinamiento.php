<?php
get_header();
?>
<main id="contenido-principal">
<?php if ( have_posts() ) : while ( have_posts() ) : the_post();
	$pid    = get_the_ID();
	$codigo = get_post_meta( $pid, '_ip_nna_codigo', true ) ?: get_the_title();
	$rango  = get_post_meta( $pid, '_ip_nna_rango_edad', true );
	$monto  = floatval( get_post_meta( $pid, '_ip_nna_monto_mensual', true ) ) ?: 30;
	?>
	<section class="ip-section">
		<div class="ip-container" style="max-width:780px;">
			<?php
			ip_render_breadcrumbs( [
				[ 'label' => __( 'Inicio', 'impactopositivo' ), 'url' => home_url( '/' ) ],
				[ 'label' => __( 'Apadrinamiento NNA', 'impactopositivo' ), 'url' => get_post_type_archive_link( 'apadrinamiento' ) ],
				[ 'label' => $codigo ],
			] );
			?>
			<span class="ip-kicker"><?php esc_html_e( 'Perfil protegido · Salvaguarda NNA', 'impactopositivo' ); ?></span>
			<h1><?php echo esc_html( $codigo ); ?></h1>
			<?php if ( $rango ) : ?>
				<p style="color:var(--ip-muted-text);"><?php echo esc_html( $rango ); ?></p>
			<?php endif; ?>
			<div style="margin:24px 0;"><?php the_content(); ?></div>
			<button type="button" class="ip-btn ip-btn--gold"
			        data-ip-donate="1"
			        data-dest-type="apadrinamiento"
			        data-dest-id="<?php echo (int) $pid; ?>"
			        data-freq="monthly"
			        data-amount="<?php echo (int) $monto; ?>"
			        data-title="<?php echo esc_attr( 'Apadrinamiento: ' . $codigo ); ?>">
				<?php printf( esc_html__( 'Iniciar acompañamiento ($%d / mes)', 'impactopositivo' ), (int) $monto ); ?>
			</button>
		</div>
	</section>
<?php endwhile; endif; ?>
</main>
<?php get_footer(); ?>
