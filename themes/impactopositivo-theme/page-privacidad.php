<?php
/* Template Name: Privacidad, LOPDP y Salvaguarda NNA */
get_header();

$org_name       = ip_opt( 'org_name', 'Asociación Impacto Positivo' );
$legal_ruc      = trim( (string) ip_opt( 'legal_ruc', '' ) );
$address        = trim( (string) ip_opt( 'contact_address', '' ) );
$contact_email  = trim( (string) ip_opt( 'contact_email', '' ) );
$safeguard_mail = trim( (string) ip_opt( 'safeguarding_email', '' ) ) ?: $contact_email;
$contacto_url   = ip_get_page_url( 'contacto', 'page-contacto.php' );

$entity_details = [];
if ( '' !== $legal_ruc ) {
	$entity_details[] = 'RUC ' . $legal_ruc;
}
if ( '' !== $address ) {
	$entity_details[] = $address;
}
$entity_suffix = ! empty( $entity_details ) ? ' (' . implode( ' · ', $entity_details ) . ')' : '';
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
			<?php if ( have_posts() ) : while ( have_posts() ) : the_post();
				if ( trim( get_the_content() ) ) :
					the_content();
				else : ?>
					<h2><?php ip_te( '1. Protección de Datos Personales (LOPDP Ecuador)' ); ?></h2>
					<p>
						<?php
						echo esc_html(
							sprintf(
								ip_t( '%1$s%2$s trata los datos personales proporcionados voluntariamente a través de los formularios de contacto y registro de aportes conforme a la Ley Orgánica de Protección de Datos Personales del Ecuador (LOPDP).' ),
								$org_name,
								$entity_suffix
							)
						);
						?>
					</p>
					<ul>
						<li><strong><?php ip_te( 'Finalidad:' ); ?></strong> <?php ip_te( 'responder consultas, gestionar donaciones y enviar reportes de seguimiento cuando la persona titular lo autorice.' ); ?></li>
						<li>
							<strong><?php ip_te( 'Derechos ARCO+:' ); ?></strong>
							<?php ip_te( 'puedes ejercer tus derechos de acceso, rectificación, actualización, eliminación, oposición y portabilidad comunicándote con nuestro equipo a través de' ); ?>
							<?php if ( '' !== $contact_email ) : ?>
								<a href="mailto:<?php echo esc_attr( $contact_email ); ?>" class="ip-link-inline"><?php echo esc_html( $contact_email ); ?></a>.
							<?php else : ?>
								<a href="<?php echo esc_url( $contacto_url ); ?>" class="ip-link-inline"><?php ip_te( 'nuestro canal oficial de contacto' ); ?></a>.
							<?php endif; ?>
						</li>
						<li><strong><?php ip_te( 'Seguridad:' ); ?></strong> <?php ip_te( 'no vendemos ni cedemos bases de datos a terceros con fines comerciales.' ); ?></li>
					</ul>

					<h2 id="salvaguarda-nna" style="margin-top:36px;"><?php ip_te( '2. Política de Salvaguarda de Niños, Niñas y Adolescentes (NNA)' ); ?></h2>
					<p><?php ip_te( 'El interés superior del niño, niña y adolescente guía toda comunicación, registro y actividad de Asociación Impacto Positivo:' ); ?></p>
					<ul>
						<li><strong><?php ip_te( 'Prohibición de exposición identificable:' ); ?></strong> <?php ip_te( 'en el programa de apadrinamiento y en publicaciones digitales no se difunden apellidos, documentos de identidad, direcciones exactas, centros educativos ni historiales clínicos o familiares sensibles.' ); ?></li>
						<li><strong><?php ip_te( 'Alias y códigos protegidos:' ); ?></strong> <?php ip_te( 'los cupos de acompañamiento se presentan mediante códigos internos y descripciones programáticas generales.' ); ?></li>
						<li><strong><?php ip_te( 'Consentimiento informado y revocable:' ); ?></strong> <?php ip_te( 'todo material audiovisual de territorio requiere consentimiento previo, documentado y revocable de representantes legales y asentimiento del NNA.' ); ?></li>
						<li>
							<strong><?php ip_te( 'Canal de reporte confidencial:' ); ?></strong>
							<?php if ( '' !== $safeguard_mail ) : ?>
								<?php ip_te( 'cualquier alerta o consulta sobre salvaguarda puede dirigirse de manera confidencial a' ); ?>
								<a href="mailto:<?php echo esc_attr( $safeguard_mail ); ?>" class="ip-link-inline"><?php echo esc_html( $safeguard_mail ); ?></a>.
							<?php else : ?>
								<?php ip_te( 'cualquier alerta o consulta sobre salvaguarda puede dirigirse de manera confidencial a través de' ); ?>
								<a href="<?php echo esc_url( $contacto_url ); ?>" class="ip-link-inline"><?php ip_te( 'nuestro canal oficial de contacto' ); ?></a>.
							<?php endif; ?>
						</li>
					</ul>
				<?php endif;
			endwhile; endif; ?>
		</div>
	</article>
</main>

<?php get_footer(); ?>
