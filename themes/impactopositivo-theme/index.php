<?php
get_header();
?>
<main id="contenido-principal" class="ip-section">
	<div class="ip-container">
		<?php if ( have_posts() ) : ?>
			<div class="ip-cards-grid">
				<?php while ( have_posts() ) : the_post(); ?>
					<article class="ip-card">
						<div class="ip-card__body">
							<time class="ip-meta-line" datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
							<h2 class="ip-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
							<p class="ip-card__excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 24 ) ); ?></p>
							<a href="<?php the_permalink(); ?>" class="ip-link-inline"><?php esc_html_e( 'Leer más →', 'impactopositivo' ); ?></a>
						</div>
					</article>
				<?php endwhile; ?>
			</div>
			<?php the_posts_pagination(); ?>
		<?php else : ?>
			<div class="ip-notice">
				<h1><?php esc_html_e( 'No se encontró contenido disponible', 'impactopositivo' ); ?></h1>
				<p><?php esc_html_e( 'Vuelve al inicio o explora nuestros proyectos y líneas de acción.', 'impactopositivo' ); ?></p>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="ip-btn ip-btn--navy"><?php esc_html_e( 'Ir al inicio', 'impactopositivo' ); ?></a>
			</div>
		<?php endif; ?>
	</div>
</main>
<?php
get_footer();
