<?php
get_header();
?>
<main id="contenido-principal">
	<section class="ip-page-hero">
		<div class="ip-container">
			<?php
			ip_render_breadcrumbs( [
				[ 'label' => __( 'Inicio', 'impactopositivo' ), 'url' => home_url( '/' ) ],
				[ 'label' => __( 'Noticias y Crónicas', 'impactopositivo' ) ],
			] );
			?>
			<span class="ip-kicker ip-kicker--on-dark"><?php esc_html_e( 'Bitácora de territorio', 'impactopositivo' ); ?></span>
			<h1><?php esc_html_e( 'Noticias, avances y crónicas', 'impactopositivo' ); ?></h1>
			<p class="ip-page-hero__lead">
				<?php esc_html_e( 'Relatos de trabajo en territorio, aprendizajes comunitarios y actualizaciones de nuestros proyectos.', 'impactopositivo' ); ?>
			</p>
		</div>
	</section>

	<section class="ip-section">
		<div class="ip-container">
			<?php if ( have_posts() ) : ?>
				<div class="ip-cards-grid">
					<?php while ( have_posts() ) : the_post();
						$terms    = get_the_terms( get_the_ID(), 'linea_accion' );
						$line_txt = ( $terms && ! is_wp_error( $terms ) ) ? implode( ' · ', wp_list_pluck( $terms, 'name' ) ) : '';
						?>
						<article class="ip-card">
							<?php if ( has_post_thumbnail() ) : ?>
								<a href="<?php the_permalink(); ?>" class="ip-card__media">
									<?php the_post_thumbnail( 'medium_large', [ 'loading' => 'lazy' ] ); ?>
								</a>
							<?php endif; ?>
							<div class="ip-card__body">
								<time class="ip-meta-line" datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
									<?php echo esc_html( get_the_date() ); ?><?php echo $line_txt ? ' · ' . esc_html( $line_txt ) : ''; ?>
								</time>
								<h2 class="ip-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
								<p class="ip-card__excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 24 ) ); ?></p>
								<a href="<?php the_permalink(); ?>" class="ip-link-inline"><?php esc_html_e( 'Leer publicación completa →', 'impactopositivo' ); ?></a>
							</div>
						</article>
					<?php endwhile; ?>
				</div>
				<?php the_posts_pagination(); ?>
			<?php else : ?>
				<div class="ip-notice"><?php esc_html_e( 'Aún no hay entradas publicadas en la bitácora.', 'impactopositivo' ); ?></div>
			<?php endif; ?>
		</div>
	</section>
</main>
<?php get_footer(); ?>
