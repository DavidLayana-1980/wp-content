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
				[ 'label' => ip_t( 'Inicio' ), 'url' => ip_home_url() ],
				[ 'label' => ip_t( 'Contacto' ) ],
			] );
			?>
			<span class="ip-kicker ip-kicker--on-dark"><?php ip_te( 'Canales institucionales' ); ?></span>
			<h1><?php ip_te( 'Contacto, alianzas y voluntariado' ); ?></h1>
			<p class="ip-page-hero__lead">
				<?php ip_te( 'Escríbenos para consultas generales, propuestas de cooperación, alianzas comunitarias o información sobre donaciones.' ); ?>
			</p>
		</div>
	</section>

	<section class="ip-section">
		<div class="ip-container ip-project-layout">
			<form id="ip-contact-form" class="ip-card" style="padding:28px;gap:14px;" novalidate>
				<h2 style="margin-bottom:4px;"><?php ip_te( 'Envíanos un mensaje' ); ?></h2>
				<div class="ip-sr-only" aria-hidden="true">
					<label for="c-hp"><?php ip_te( 'No completar' ); ?></label>
					<input type="text" id="c-hp" name="website_hp" tabindex="-1" autocomplete="off">
				</div>

				<div class="ip-field">
					<label for="c-type"><?php ip_te( 'Motivo de contacto' ); ?></label>
					<select id="c-type" name="inquiry_type">
						<option value="general"><?php ip_te( 'Consulta general' ); ?></option>
						<option value="donacion"><?php ip_te( 'Información sobre donaciones / certificados' ); ?></option>
						<option value="alianza"><?php ip_te( 'Alianza empresarial o cooperación internacional' ); ?></option>
						<option value="voluntariado"><?php ip_te( 'Voluntariado y profesionales aliados' ); ?></option>
						<option value="comunidad"><?php ip_te( 'Organización local / comunidad' ); ?></option>
					</select>
				</div>

				<div class="ip-field">
					<label for="c-name"><?php ip_te( 'Nombre completo' ); ?></label>
					<input type="text" id="c-name" name="sender_name" required autocomplete="name">
				</div>

				<div class="ip-field">
					<label for="c-email"><?php ip_te( 'Correo electrónico' ); ?></label>
					<input type="email" id="c-email" name="sender_email" required autocomplete="email">
				</div>

				<div class="ip-field">
					<label for="c-org"><?php ip_te( 'Organización o institución (opcional)' ); ?></label>
					<input type="text" id="c-org" name="organization" autocomplete="organization">
				</div>

				<div class="ip-field">
					<label for="c-msg"><?php ip_te( 'Mensaje' ); ?></label>
					<textarea id="c-msg" name="message" rows="5" required></textarea>
				</div>

				<div id="ip-contact-feedback" class="ip-feedback" role="status" aria-live="polite"></div>

				<button type="submit" class="ip-btn ip-btn--navy"><?php ip_te( 'Enviar mensaje' ); ?></button>
			</form>

			<aside class="ip-aside-box">
				<span class="ip-kicker"><?php ip_te( 'Datos oficiales' ); ?></span>
				<h2 style="font-size:22px;margin-bottom:14px;"><?php echo esc_html( ip_opt( 'org_name', 'Asociación Impacto Positivo' ) ); ?></h2>
				<p style="font-size:14.5px;margin-bottom:10px;"><strong><?php ip_te( 'Ubicación:' ); ?></strong><br><?php echo esc_html( $city ); ?></p>
				<?php if ( $address ) : ?>
					<p style="font-size:14.5px;margin-bottom:10px;"><strong><?php ip_te( 'Dirección:' ); ?></strong><br><?php echo esc_html( $address ); ?></p>
				<?php endif; ?>
				<p style="font-size:14.5px;margin-bottom:10px;">
					<strong><?php ip_te( 'Correo oficial:' ); ?></strong><br>
					<?php echo $email ? '<a class="ip-link-inline" href="mailto:' . esc_attr( $email ) . '">' . esc_html( $email ) . '</a>' : esc_html( ip_t( '[Pendiente de configurar en WordPress → Impacto Positivo]' ) ); ?>
				</p>
				<?php if ( $phone ) : ?>
					<p style="font-size:14.5px;margin-bottom:0;"><strong><?php ip_te( 'Teléfono:' ); ?></strong><br><?php echo esc_html( $phone ); ?></p>
				<?php endif; ?>
			</aside>
		</div>
	</section>
</main>

<?php get_footer(); ?>
