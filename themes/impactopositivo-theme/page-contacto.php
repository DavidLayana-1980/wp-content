<?php
/* Template Name: Contacto y Alianzas */
get_header();

$email   = ip_opt( 'contact_email', '' );
$phone   = ip_opt( 'contact_phone', '' );
$address = ip_opt( 'contact_address', '' );
$city    = ip_opt( 'org_city', 'Ecuador' );
?>

<main id="contenido-principal">
	<section class="ip-page-hero">
		<div class="ip-container">
			<?php
			ip_render_breadcrumbs( [
				[ 'label' => __( 'Inicio', 'impactopositivo' ), 'url' => home_url( '/' ) ],
				[ 'label' => __( 'Contacto', 'impactopositivo' ) ],
			] );
			?>
			<span class="ip-kicker ip-kicker--on-dark"><?php esc_html_e( 'Canales institucionales', 'impactopositivo' ); ?></span>
			<h1><?php esc_html_e( 'Contacto, alianzas y voluntariado', 'impactopositivo' ); ?></h1>
			<p class="ip-page-hero__lead">
				<?php esc_html_e( 'Escríbenos para consultas generales, propuestas de cooperación, alianzas comunitarias o información sobre donaciones.', 'impactopositivo' ); ?>
			</p>
		</div>
	</section>

	<section class="ip-section">
		<div class="ip-container ip-project-layout">
			<form id="ip-contact-form" class="ip-card" style="padding:28px;gap:14px;" novalidate>
				<h2 style="margin-bottom:4px;"><?php esc_html_e( 'Envíanos un mensaje', 'impactopositivo' ); ?></h2>
				<div class="ip-sr-only" aria-hidden="true">
					<label for="c-hp">No completar</label>
					<input type="text" id="c-hp" name="website_hp" tabindex="-1" autocomplete="off">
				</div>

				<div class="ip-field">
					<label for="c-type"><?php esc_html_e( 'Motivo de contacto', 'impactopositivo' ); ?></label>
					<select id="c-type" name="inquiry_type">
						<option value="general"><?php esc_html_e( 'Consulta general', 'impactopositivo' ); ?></option>
						<option value="donacion"><?php esc_html_e( 'Información sobre donaciones / certificados', 'impactopositivo' ); ?></option>
						<option value="alianza"><?php esc_html_e( 'Alianza empresarial o cooperación internacional', 'impactopositivo' ); ?></option>
						<option value="voluntariado"><?php esc_html_e( 'Voluntariado y profesionales aliados', 'impactopositivo' ); ?></option>
						<option value="comunidad"><?php esc_html_e( 'Organización local / comunidad', 'impactopositivo' ); ?></option>
					</select>
				</div>

				<div class="ip-field">
					<label for="c-name"><?php esc_html_e( 'Nombre completo', 'impactopositivo' ); ?></label>
					<input type="text" id="c-name" name="sender_name" required autocomplete="name">
				</div>

				<div class="ip-field">
					<label for="c-email"><?php esc_html_e( 'Correo electrónico', 'impactopositivo' ); ?></label>
					<input type="email" id="c-email" name="sender_email" required autocomplete="email">
				</div>

				<div class="ip-field">
					<label for="c-org"><?php esc_html_e( 'Organización o institución (opcional)', 'impactopositivo' ); ?></label>
					<input type="text" id="c-org" name="organization" autocomplete="organization">
				</div>

				<div class="ip-field">
					<label for="c-msg"><?php esc_html_e( 'Mensaje', 'impactopositivo' ); ?></label>
					<textarea id="c-msg" name="message" rows="5" required></textarea>
				</div>

				<div id="ip-contact-feedback" class="ip-feedback" role="status" aria-live="polite"></div>

				<button type="submit" class="ip-btn ip-btn--navy"><?php esc_html_e( 'Enviar mensaje', 'impactopositivo' ); ?></button>
			</form>

			<aside class="ip-aside-box">
				<span class="ip-kicker"><?php esc_html_e( 'Datos oficiales', 'impactopositivo' ); ?></span>
				<h2 style="font-size:22px;margin-bottom:14px;"><?php echo esc_html( ip_opt( 'org_name', 'Asociación Impacto Positivo' ) ); ?></h2>
				<p style="font-size:14.5px;margin-bottom:10px;"><strong><?php esc_html_e( 'Ubicación:', 'impactopositivo' ); ?></strong><br><?php echo esc_html( $city ); ?></p>
				<?php if ( $address ) : ?>
					<p style="font-size:14.5px;margin-bottom:10px;"><strong><?php esc_html_e( 'Dirección:', 'impactopositivo' ); ?></strong><br><?php echo esc_html( $address ); ?></p>
				<?php endif; ?>
				<p style="font-size:14.5px;margin-bottom:10px;">
					<strong><?php esc_html_e( 'Correo oficial:', 'impactopositivo' ); ?></strong><br>
					<?php echo $email ? '<a class="ip-link-inline" href="mailto:' . esc_attr( $email ) . '">' . esc_html( $email ) . '</a>' : esc_html__( '[Pendiente de configurar en WordPress → Impacto Positivo]', 'impactopositivo' ); ?>
				</p>
				<?php if ( $phone ) : ?>
					<p style="font-size:14.5px;margin-bottom:0;"><strong><?php esc_html_e( 'Teléfono:', 'impactopositivo' ); ?></strong><br><?php echo esc_html( $phone ); ?></p>
				<?php endif; ?>
			</aside>
		</div>
	</section>
</main>

<?php get_footer(); ?>
