<?php
get_header();
?>
<main id="contenido-principal">
<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
	<section class="ip-page-hero">
		<div class="ip-container">
			<?php
			ip_render_breadcrumbs( [
				[ 'label' => __( 'Inicio', 'impactopositivo' ), 'url' => home_url( '/' ) ],
				[ 'label' => get_the_title() ],
			] );
			?>
			<h1><?php the_title(); ?></h1>
		</div>
	</section>

	<article class="ip-section">
		<div class="ip-container" style="max-width:780px;">
			<?php the_content(); ?>
		</div>
	</article>
<?php endwhile; endif; ?>
</main>
<?php
get_footer();
