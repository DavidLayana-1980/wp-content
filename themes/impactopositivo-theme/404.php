<?php
get_header();
?>
<main id="contenido-principal" class="ip-section">
	<div class="ip-container" style="max-width:680px;">
		<span class="ip-kicker"><?php ip_te( 'Error 404' ); ?></span>
		<h1><?php ip_te( 'No encontramos la página solicitada' ); ?></h1>
		<p style="color:var(--ip-muted-text);margin-bottom:24px;">
			<?php ip_te( 'Es posible que el enlace haya cambiado o que el contenido se encuentre en otra sección. Puedes volver al inicio o explorar el catálogo de proyectos.' ); ?>
		</p>
		<div style="display:flex;flex-wrap:wrap;gap:12px;">
			<a href="<?php echo esc_url( ip_home_url() ); ?>" class="ip-btn ip-btn--navy"><?php ip_te( 'Volver al inicio' ); ?></a>
			<a href="<?php echo esc_url( ip_archive_url( 'proyecto', 'proyectos' ) ); ?>" class="ip-btn ip-btn--outline"><?php ip_te( 'Ver proyectos' ); ?></a>
		</div>
	</div>
</main>
<?php
get_footer();
