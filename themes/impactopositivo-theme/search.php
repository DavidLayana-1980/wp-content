<?php
get_header();
?>
<main id="contenido-principal">
	<section class="ip-page-hero">
		<div class="ip-container">
			<span class="ip-kicker ip-kicker--on-dark"><?php esc_html_e( 'Búsqueda', 'impactopositivo' ); ?></span>
			<h1><?php printf( esc_html__( 'Resultados para: %s', 'impactopositivo' ), esc_html( get_search_query() ) ); ?></h1>
		</div>
	</section>

	<section class="ip-section">
		<div class="ip-container">
			<?php if ( have_posts() ) : ?>
				<div class="ip-cards-grid">
					<?php while ( have_posts() ) : the_post(); ?>
						<article class="ip-card">
							<div class="ip-card__body">
								<div class="ip-meta-line"><?php echo esc_html( get_post_type_object( get_post_type() )->labels->singular_name ?? '' ); ?></div>
								<h2 class="ip-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
								<p class="ip-card__excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 22 ) ); ?></p>
								<a href="<?php the_permalink(); ?>" class="ip-link-inline"><?php esc_html_e( 'Abrir contenido →', 'impactopositivo' ); ?></a>
							</div>
						</article>
					<?php endwhile; ?>
				</div>
				<?php the_posts_pagination(); ?>
			<?php else : ?>
				<p><?php esc_html_e( 'No se encontraron coincidencias. Prueba con otros términos.', 'impactopositivo' ); ?></p>
			<?php endif; ?>
		</div>
	</section>
</main>
<?php
get_footer();
