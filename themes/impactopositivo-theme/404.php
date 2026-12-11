<?php
get_header();
?>
<main id="contenido-principal" class="ip-section">
	<div class="ip-container" style="max-width:680px;">
		<span class="ip-kicker">Error 404</span>
		<h1><?php esc_html_e( 'No encontramos la página solicitada', 'impactopositivo' ); ?></h1>
		<p style="color:var(--ip-muted-text);margin-bottom:24px;">
			<?php esc_html_e( 'Es posible que el enlace haya cambiado o que el contenido se encuentre en otra sección. Puedes volver al inicio o explorar el catálogo de proyectos.', 'impactopositivo' ); ?>
		</p>
		<div style="display:flex;flex-wrap:wrap;gap:12px;">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="ip-btn ip-btn--navy"><?php esc_html_e( 'Volver al inicio', 'impactopositivo' ); ?></a>
			<a href="<?php echo esc_url( get_post_type_archive_link( 'proyecto' ) ?: home_url( '/proyectos/' ) ); ?>" class="ip-btn ip-btn--outline"><?php esc_html_e( 'Ver proyectos', 'impactopositivo' ); ?></a>
		</div>
	</div>
</main>
<?php
get_footer();
