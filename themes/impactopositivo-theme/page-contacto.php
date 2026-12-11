<?php
/* Template Name: Contacto y Alianzas */
get_header();

$email            = trim( (string) ip_opt( 'contact_email', '' ) );
$coop_email       = trim( (string) ip_opt( 'coop_email', '' ) );
$phone            = trim( (string) ip_opt( 'contact_phone', '' ) );
$address          = trim( (string) ip_opt( 'contact_address', '' ) );
$city             = ip_opt( 'org_city', 'Ecuador' );
$priv_url         = ip_get_page_url( 'privacidad', 'page-privacidad.php' );
$turnstile_site   = trim( (string) ip_opt( 'turnstile_site_key', '' ) );
$turnstile_secret = trim( (string) ip_opt( 'turnstile_secret_key', '' ) );

$motivo = isset( $_GET['motivo'] ) ? sanitize_key( wp_unslash( $_GET['motivo'] ) ) : 'general';
if ( ! in_array( $motivo, [ 'general', 'donacion', 'alianza', 'voluntariado', 'comunidad' ], true ) ) {
	$motivo = 'general';
}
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
						<option value="general" <?php selected( $motivo, 'general' ); ?>><?php ip_te( 'Consulta general' ); ?></option>
						<option value="donacion" <?php selected( $motivo, 'donacion' ); ?>><?php ip_te( 'Información sobre donaciones / certificados' ); ?></option>
						<option value="alianza" <?php selected( $motivo, 'alianza' ); ?>><?php ip_te( 'Alianza empresarial o cooperación internacional' ); ?></option>
						<option value="voluntariado" <?php selected( $motivo, 'voluntariado' ); ?>><?php ip_te( 'Voluntariado y profesionales aliados' ); ?></option>
						<option value="comunidad" <?php selected( $motivo, 'comunidad' ); ?>><?php ip_te( 'Organización local / comunidad' ); ?></option>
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

				<label class="ip-check-field">
					<input type="checkbox" id="c-lopdp" name="lopdp_consent" value="1" required>
					<span>
						<?php ip_te( 'Autorizo el tratamiento de mis datos para responder esta consulta conforme a la' ); ?>
						<a href="<?php echo esc_url( $priv_url ); ?>" target="_blank" rel="noopener noreferrer" class="ip-link-inline"><?php ip_te( 'Política de Privacidad (LOPDP)' ); ?></a>.
					</span>
				</label>

				<?php if ( '' !== $turnstile_site && '' !== $turnstile_secret ) : ?>
					<div class="cf-turnstile" data-sitekey="<?php echo esc_attr( $turnstile_site ); ?>"></div>
				<?php endif; ?>

				<div id="ip-contact-feedback" class="ip-feedback" role="status" aria-live="polite"></div>

				<button type="submit" class="ip-btn ip-btn--navy"><?php ip_te( 'Enviar mensaje' ); ?></button>
			</form>

			<aside class="ip-aside-box">
				<span class="ip-kicker"><?php ip_te( 'Datos oficiales' ); ?></span>
				<h2 style="font-size:22px;margin-bottom:14px;"><?php echo esc_html( ip_opt( 'org_name', 'Asociación Impacto Positivo' ) ); ?></h2>
				<p style="font-size:14.5px;margin-bottom:10px;"><strong><?php ip_te( 'Ubicación:' ); ?></strong><br><?php echo esc_html( $city ); ?></p>
				<?php if ( '' !== $address ) : ?>
					<p style="font-size:14.5px;margin-bottom:10px;"><strong><?php ip_te( 'Dirección:' ); ?></strong><br><?php echo esc_html( $address ); ?></p>
				<?php endif; ?>
				<?php if ( '' !== $email ) : ?>
					<p style="font-size:14.5px;margin-bottom:10px;">
						<strong><?php ip_te( 'Correo oficial:' ); ?></strong><br>
						<a class="ip-link-inline" href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo esc_html( $email ); ?></a>
					</p>
				<?php endif; ?>
				<?php if ( '' !== $coop_email && $coop_email !== $email ) : ?>
					<p style="font-size:14.5px;margin-bottom:10px;">
						<strong><?php ip_te( 'Cooperación y alianzas:' ); ?></strong><br>
						<a class="ip-link-inline" href="mailto:<?php echo esc_attr( $coop_email ); ?>"><?php echo esc_html( $coop_email ); ?></a>
					</p>
				<?php endif; ?>
				<?php if ( '' !== $phone ) : ?>
					<p style="font-size:14.5px;margin-bottom:0;"><strong><?php ip_te( 'Teléfono:' ); ?></strong><br><?php echo esc_html( $phone ); ?></p>
				<?php endif; ?>
			</aside>
		</div>
	</section>
</main>

<?php get_footer(); ?>
