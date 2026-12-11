<?php
get_header();
?>
<main id="contenido-principal">
<?php if ( have_posts() ) : while ( have_posts() ) : the_post();
	$terms = get_the_terms( get_the_ID(), 'linea_accion' );
	?>
	<article class="ip-section">
		<div class="ip-container" style="max-width:780px;">
			<?php
			ip_render_breadcrumbs( [
				[ 'label' => __( 'Inicio', 'impactopositivo' ), 'url' => home_url( '/' ) ],
				[ 'label' => __( 'Noticias', 'impactopositivo' ), 'url' => get_option( 'page_for_posts' ) ? get_permalink( get_option( 'page_for_posts' ) ) : home_url( '/blog/' ) ],
				[ 'label' => get_the_title() ],
			] );
			?>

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
			<p style="font-size:13.5px;color:var(--ip-muted-text);padding-bottom:18px;border-bottom:1px solid var(--ip-sand);margin-bottom:28px;">
				<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
				· <?php echo esc_html( ip_opt( 'org_name', 'Asociación Impacto Positivo' ) ); ?>
			</p>

			<?php if ( has_post_thumbnail() ) : ?>
				<div style="border-radius:10px;overflow:hidden;margin-bottom:28px;border:1px solid var(--ip-sand);">
					<?php the_post_thumbnail( 'large', [ 'style' => 'width:100%;height:auto;display:block;' ] ); ?>
				</div>
			<?php endif; ?>

			<div style="font-family:var(--ip-font-serif);font-size:18px;line-height:1.8;">
				<?php the_content(); ?>
			</div>

			<div class="ip-section--dark" style="margin-top:44px;padding:28px;border-radius:10px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:16px;">
				<div>
					<span class="ip-kicker ip-kicker--on-dark"><?php esc_html_e( 'Impulsa este trabajo', 'impactopositivo' ); ?></span>
					<h2 style="font-size:22px;margin:0;"><?php esc_html_e( '¿Deseas respaldar nuestros proyectos en territorio?', 'impactopositivo' ); ?></h2>
				</div>
				<a href="<?php echo esc_url( ip_get_page_url( 'donar', 'page-donar.php' ) ); ?>" class="ip-btn ip-btn--gold">
					<?php esc_html_e( 'Cómo apoyar', 'impactopositivo' ); ?>
				</a>
			</div>
		</div>
	</article>
<?php endwhile; endif; ?>
</main>
<?php get_footer(); ?>
