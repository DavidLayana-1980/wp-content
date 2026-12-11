<?php
/* Template Name: Privacidad, LOPDP y Salvaguarda NNA */
get_header();
?>

<main id="contenido-principal">
	<section class="ip-page-hero">
		<div class="ip-container">
			<?php
			ip_render_breadcrumbs( [
				[ 'label' => ip_t( 'Inicio' ), 'url' => ip_home_url() ],
				[ 'label' => ip_t( 'Privacidad y Salvaguarda' ) ],
			] );
			?>
			<span class="ip-kicker ip-kicker--on-dark"><?php ip_te( 'Marco legal y protección de derechos' ); ?></span>
			<h1><?php ip_te( 'Política de Privacidad, Protección de Datos y Salvaguarda NNA' ); ?></h1>
		</div>
	</section>

	<article class="ip-section">
		<div class="ip-container" style="max-width:780px;">
			<div class="ip-notice" style="margin-bottom:28px;">
				<strong><?php ip_te( 'BORRADOR PENDIENTE DE REVISIÓN LEGAL E INSTITUCIONAL:' ); ?></strong>
				<?php ip_te( 'Este texto sirve como estructura base editable desde WordPress. Debe ser validado y completado con los datos legales reales de Asociación Impacto Positivo antes de la publicación definitiva.' ); ?>
			</div>

			<?php if ( have_posts() ) : while ( have_posts() ) : the_post();
				if ( trim( get_the_content() ) ) :
					the_content();
				else : ?>
					<h2><?php ip_te( '1. Protección de Datos Personales (LOPDP Ecuador)' ); ?></h2>
					<p><?php ip_te( 'Asociación Impacto Positivo [completar RUC y domicilio legal] trata los datos personales proporcionados voluntariamente a través de los formularios de contacto y registro de donaciones conforme a la Ley Orgánica de Protección de Datos Personales del Ecuador (LOPDP).' ); ?></p>
					<ul>
						<li><strong><?php ip_te( 'Finalidad:' ); ?></strong> <?php ip_te( 'responder consultas, gestionar donaciones y enviar reportes de seguimiento cuando la persona titular lo autorice.' ); ?></li>
						<li><strong><?php ip_te( 'Derechos ARCO+:' ); ?></strong> <?php ip_te( 'acceso, rectificación, actualización, eliminación, oposición y portabilidad mediante solicitud al correo oficial [configurar correo oficial].' ); ?></li>
						<li><strong><?php ip_te( 'Seguridad:' ); ?></strong> <?php ip_te( 'no vendemos ni cedemos bases de datos a terceros con fines comerciales.' ); ?></li>
					</ul>

					<h2 id="salvaguarda-nna" style="margin-top:36px;"><?php ip_te( '2. Política de Salvaguarda de Niños, Niñas y Adolescentes (NNA)' ); ?></h2>
					<p><?php ip_te( 'El interés superior del niño, niña y adolescente guía toda comunicación, registro y actividad de Asociación Impacto Positivo:' ); ?></p>
					<ul>
						<li><strong><?php ip_te( 'Prohibición de exposición identificable:' ); ?></strong> <?php ip_te( 'en el programa de apadrinamiento y en publicaciones digitales no se difunden apellidos, documentos de identidad, direcciones exactas, centros educativos ni historiales clínicos o familiares sensibles.' ); ?></li>
						<li><strong><?php ip_te( 'Alias y códigos protegidos:' ); ?></strong> <?php ip_te( 'los cupos de acompañamiento se presentan mediante códigos internos y descripciones programáticas generales.' ); ?></li>
						<li><strong><?php ip_te( 'Consentimiento informado y revocable:' ); ?></strong> <?php ip_te( 'todo material audiovisual de territorio requiere consentimiento previo, documentado y revocable de representantes legales y asentimiento del NNA.' ); ?></li>
						<li><strong><?php ip_te( 'Canal de reporte seguro:' ); ?></strong> <em><?php ip_te( '[definir responsable de salvaguarda y correo/canal confidencial antes del lanzamiento]' ); ?></em>.</li>
					</ul>
				<?php endif;
			endwhile; endif; ?>
		</div>
	</article>
</main>

<?php get_footer(); ?>
