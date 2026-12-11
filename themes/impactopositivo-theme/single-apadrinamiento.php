<?php
get_header();
$priv_url = ip_get_page_url( 'privacidad', 'page-privacidad.php' );
?>
<main id="contenido-principal">
<?php if ( have_posts() ) : while ( have_posts() ) : the_post();
	$pid    = get_the_ID();
	$codigo = get_post_meta( $pid, '_ip_nna_codigo', true ) ?: get_the_title();
	$rango  = get_post_meta( $pid, '_ip_nna_rango_edad', true );
	$estado = get_post_meta( $pid, '_ip_nna_estado', true ) ?: 'disponible';
	$monto  = floatval( get_post_meta( $pid, '_ip_nna_monto_mensual', true ) ) ?: 30;
	?>
	<section class="ip-section">
		<div class="ip-container" style="max-width:780px;">
			<?php
			ip_render_breadcrumbs( [
				[ 'label' => ip_t( 'Inicio' ), 'url' => ip_home_url() ],
				[ 'label' => ip_t( 'Apadrinamiento NNA' ), 'url' => ip_archive_url( 'apadrinamiento', 'apadrinamiento' ) ],
				[ 'label' => $codigo ],
			] );
			?>
			<span class="ip-kicker"><?php ip_te( 'Perfil protegido · Salvaguarda NNA' ); ?></span>
			<h1><?php echo esc_html( $codigo ); ?></h1>
			<?php if ( $rango ) : ?>
				<p style="color:var(--ip-muted-text);"><?php echo esc_html( $rango ); ?></p>
			<?php endif; ?>
			<div style="margin:24px 0;"><?php the_content(); ?></div>

			<?php if ( 'disponible' === $estado ) : ?>
				<button type="button" class="ip-btn ip-btn--gold"
				        data-ip-donate="1"
				        data-dest-type="apadrinamiento"
				        data-dest-id="<?php echo (int) $pid; ?>"
				        data-freq="monthly"
				        data-amount="<?php echo (int) $monto; ?>"
				        data-title="<?php echo esc_attr( ip_t( 'Apadrinamiento:' ) . ' ' . $codigo ); ?>">
					<?php echo esc_html( sprintf( ip_t( 'Iniciar acompañamiento ($%d / mes)' ), (int) $monto ) ); ?>
				</button>
			<?php else : ?>
				<div class="ip-notice">
					<?php ip_te( 'Este cupo cuenta actualmente con acompañamiento activo.' ); ?>
				</div>
			<?php endif; ?>

			<p style="font-size:13.5px;color:var(--ip-muted-text);margin-top:20px;">
				<?php ip_te( 'Este perfil cumple los estándares internos de protección de datos y salvaguarda infantil.' ); ?>
				<a href="<?php echo esc_url( $priv_url ); ?>#salvaguarda-nna" class="ip-link-inline"><?php ip_te( 'Leer política de salvaguarda NNA →' ); ?></a>
			</p>

			<?php if ( function_exists( 'ip_render_share_bar' ) ) { ip_render_share_bar( $codigo, get_permalink() ); } ?>
		</div>
	</section>
<?php endwhile; endif; ?>
</main>
<?php get_footer(); ?>
