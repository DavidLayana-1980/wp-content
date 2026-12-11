<?php
$lineas       = ip_get_action_lines();
$org_name     = ip_opt( 'org_name', 'Asociación Impacto Positivo' );
$org_city     = ip_opt( 'org_city', 'Ecuador' );
$contact_mail = ip_opt( 'contact_email', '' );
$footer_desc  = ip_opt( 'footer_summary', '' );
$logo_dark    = get_template_directory_uri() . '/assets/img/brand/logo-ip-dark.png';
$projects_url = get_post_type_archive_link( 'proyecto' ) ?: home_url( '/proyectos/' );
$spon_url     = get_post_type_archive_link( 'apadrinamiento' ) ?: home_url( '/apadrinamiento/' );
$transp_url   = ip_get_page_url( 'transparencia', 'page-transparencia.php' );
$biblio_url   = ip_get_page_url( 'biblioteca', 'page-biblioteca.php' );
$donar_url    = ip_get_page_url( 'donar', 'page-donar.php' );
$contacto_url = ip_get_page_url( 'contacto', 'page-contacto.php' );
$priv_url     = ip_get_page_url( 'privacidad', 'page-privacidad.php' );

$socials = [
	'linkedin'  => [ 'label' => 'LinkedIn',  'url' => ip_opt( 'social_linkedin', '' ),  'path' => 'M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6zM2 9h4v12H2zM4 2a2 2 0 1 0 0 4 2 2 0 0 0 0-4z' ],
	'youtube'   => [ 'label' => 'YouTube',   'url' => ip_opt( 'social_youtube', '' ),   'path' => 'M22.54 6.42a2.78 2.78 0 0 0-1.94-2C18.88 4 12 4 12 4s-6.88 0-8.6.46a2.78 2.78 0 0 0-1.94 2A29 29 0 0 0 1 11.75a29 29 0 0 0 .46 5.33A2.78 2.78 0 0 0 3.4 19c1.72.46 8.6.46 8.6.46s6.88 0 8.6-.46a2.78 2.78 0 0 0 1.94-2 29 29 0 0 0 .46-5.25 29 29 0 0 0-.46-5.33zM9.75 15.02V8.48l5.75 3.27z' ],
	'instagram' => [ 'label' => 'Instagram', 'url' => ip_opt( 'social_instagram', '' ), 'path' => 'M7.5 2h9A5.5 5.5 0 0 1 22 7.5v9a5.5 5.5 0 0 1-5.5 5.5h-9A5.5 5.5 0 0 1 2 16.5v-9A5.5 5.5 0 0 1 7.5 2zm4.5 5a5 5 0 1 0 0 10 5 5 0 0 0 0-10zm6-1a1 1 0 1 0 0 2 1 1 0 0 0 0-2z' ],
	'facebook'  => [ 'label' => 'Facebook',  'url' => ip_opt( 'social_facebook', '' ),  'path' => 'M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z' ],
	'x'         => [ 'label' => 'X',         'url' => ip_opt( 'social_x', '' ),         'path' => 'M4 4l16 16M20 4L4 20' ],
];

$amounts_raw = ip_opt( 'donate_amounts', '15,30,60,100' );
$amounts     = array_values( array_filter( array_map( 'intval', explode( ',', $amounts_raw ) ) ) );
if ( empty( $amounts ) ) {
	$amounts = [ 15, 30, 60 ];
}
?>

<footer class="ip-footer">
	<div class="ip-stripe" aria-hidden="true"><span></span><span></span><span></span><span></span></div>

	<div class="ip-container ip-footer__grid">
		<div>
			<img src="<?php echo esc_url( $logo_dark ); ?>" alt="<?php echo esc_attr( $org_name ); ?>" style="height:44px;width:auto;margin-bottom:14px;" width="160" height="44" loading="lazy">
			<p style="font-size:13.5px;line-height:1.65;color:rgba(246,244,239,0.88);margin:0;">
				<?php echo esc_html( $footer_desc ); ?>
			</p>

			<?php
			$active_socials = array_filter( $socials, fn( $s ) => ! empty( $s['url'] ) );
			if ( ! empty( $active_socials ) ) : ?>
				<div class="ip-socials" aria-label="<?php esc_attr_e( 'Redes sociales oficiales', 'impactopositivo' ); ?>">
					<?php foreach ( $active_socials as $s ) : ?>
						<a href="<?php echo esc_url( $s['url'] ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr( $s['label'] ); ?>">
							<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="<?php echo esc_attr( $s['path'] ); ?>"/></svg>
						</a>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>

		<div>
			<h2 class="ip-footer__heading"><?php esc_html_e( 'Ocho Líneas de Acción', 'impactopositivo' ); ?></h2>
			<ul class="ip-footer__list ip-footer__list--2col">
				<?php foreach ( $lineas as $linea ) :
					$term_url = $linea->term_id ? get_term_link( $linea ) : $projects_url;
					?>
					<li><a href="<?php echo esc_url( is_wp_error( $term_url ) ? $projects_url : $term_url ); ?>"><?php echo esc_html( $linea->name ); ?></a></li>
				<?php endforeach; ?>
			</ul>
		</div>

		<div>
			<h2 class="ip-footer__heading"><?php esc_html_e( 'Participa', 'impactopositivo' ); ?></h2>
			<?php if ( has_nav_menu( 'footer' ) ) : ?>
				<?php wp_nav_menu( [ 'theme_location' => 'footer', 'container' => false, 'menu_class' => 'ip-footer__list', 'depth' => 1 ] ); ?>
			<?php else : ?>
				<ul class="ip-footer__list">
					<li><a href="<?php echo esc_url( $projects_url ); ?>"><?php esc_html_e( 'Catálogo de proyectos', 'impactopositivo' ); ?></a></li>
					<li><a href="<?php echo esc_url( $spon_url ); ?>"><?php esc_html_e( 'Apadrinamiento NNA', 'impactopositivo' ); ?></a></li>
					<li><a href="<?php echo esc_url( $biblio_url ); ?>"><?php esc_html_e( 'Biblioteca y libros', 'impactopositivo' ); ?></a></li>
					<li><a href="<?php echo esc_url( $transp_url ); ?>"><?php esc_html_e( 'Transparencia', 'impactopositivo' ); ?></a></li>
					<li><a href="<?php echo esc_url( $donar_url ); ?>"><?php esc_html_e( 'Cómo apoyar / Donar', 'impactopositivo' ); ?></a></li>
				</ul>
			<?php endif; ?>
		</div>

		<div>
			<h2 class="ip-footer__heading"><?php esc_html_e( 'Contacto y Legal', 'impactopositivo' ); ?></h2>
			<ul class="ip-footer__list">
				<li><?php echo esc_html( $org_city ); ?></li>
				<?php if ( $contact_mail ) : ?>
					<li><a href="mailto:<?php echo esc_attr( $contact_mail ); ?>"><?php echo esc_html( $contact_mail ); ?></a></li>
				<?php else : ?>
					<li><?php esc_html_e( 'Correo institucional configurable en WordPress', 'impactopositivo' ); ?></li>
				<?php endif; ?>
				<li><a href="<?php echo esc_url( $contacto_url ); ?>"><?php esc_html_e( 'Formulario de contacto y alianzas', 'impactopositivo' ); ?></a></li>
				<li><a href="<?php echo esc_url( $priv_url ); ?>"><?php esc_html_e( 'Privacidad, LOPDP y Salvaguarda NNA', 'impactopositivo' ); ?></a></li>
			</ul>
		</div>
	</div>

	<div class="ip-footer__bottom">
		<div class="ip-container ip-footer__bottom-inner">
			<span>© <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php echo esc_html( $org_name ); ?></span>
			<?php if ( has_nav_menu( 'legal' ) ) : ?>
				<?php wp_nav_menu( [ 'theme_location' => 'legal', 'container' => false, 'depth' => 1 ] ); ?>
			<?php endif; ?>
		</div>
	</div>
</footer>

<!-- Modal accesible de Donación flexible (General / Línea / Proyecto-Campaña / Apadrinamiento) -->
<div id="ip-donate-modal" class="ip-modal-backdrop" aria-hidden="true">
	<div class="ip-modal" role="dialog" aria-modal="true" aria-labelledby="ip-modal-title">
		<div class="ip-stripe" aria-hidden="true"><span></span><span></span><span></span><span></span></div>
		<form id="ip-donation-form" class="ip-modal__body" novalidate>
			<input type="hidden" id="ip-dest-id" name="destination_id" value="0">
			<input type="hidden" id="ip-dest-label" name="destination_label" value="Donación general">
			<input type="hidden" id="ip-freq-val" name="frequency" value="once">
			<div class="ip-sr-only" aria-hidden="true">
				<label for="ip-website-hp">No completar</label>
				<input type="text" id="ip-website-hp" name="website_hp" tabindex="-1" autocomplete="off">
			</div>

			<div class="ip-modal__header">
				<div>
					<span class="ip-kicker"><?php esc_html_e( 'Apoya a Asociación Impacto Positivo', 'impactopositivo' ); ?></span>
					<h2 id="ip-modal-title" style="font-size:22px;margin:0;"><?php esc_html_e( 'Donación general', 'impactopositivo' ); ?></h2>
				</div>
				<button type="button" id="ip-donate-close" class="ip-modal__close" aria-label="<?php esc_attr_e( 'Cerrar ventana de donación', 'impactopositivo' ); ?>">×</button>
			</div>

			<div class="ip-field" style="margin-bottom:14px;">
				<label for="ip-dest-type"><?php esc_html_e( 'Destino de tu aporte', 'impactopositivo' ); ?></label>
				<select id="ip-dest-type" name="destination_type">
					<option value="general"><?php esc_html_e( 'Donación general a la organización', 'impactopositivo' ); ?></option>
					<option value="linea"><?php esc_html_e( 'Donación a una línea de acción', 'impactopositivo' ); ?></option>
					<option value="proyecto"><?php esc_html_e( 'Donación a un proyecto o campaña', 'impactopositivo' ); ?></option>
					<option value="apadrinamiento"><?php esc_html_e( 'Programa de apadrinamiento NNA', 'impactopositivo' ); ?></option>
				</select>
			</div>

			<fieldset style="border:0;padding:0;margin:0 0 14px;">
				<legend style="font-size:13px;font-weight:600;margin-bottom:8px;"><?php esc_html_e( 'Selecciona o ingresa un monto (USD)', 'impactopositivo' ); ?></legend>
				<div class="ip-amount-grid">
					<?php foreach ( array_slice( $amounts, 0, 3 ) as $amt ) : ?>
						<button type="button" class="ip-btn <?php echo 30 === $amt ? 'ip-btn--gold' : 'ip-btn--outline'; ?> ip-amt-btn ip-tabular" data-amount="<?php echo (int) $amt; ?>" aria-pressed="<?php echo 30 === $amt ? 'true' : 'false'; ?>">
							$<?php echo (int) $amt; ?>
						</button>
					<?php endforeach; ?>
					<div>
						<label for="ip-custom-amount" class="ip-sr-only"><?php esc_html_e( 'Otro monto en USD', 'impactopositivo' ); ?></label>
						<input type="number" id="ip-custom-amount" min="1" step="1" placeholder="<?php esc_attr_e( 'Otro', 'impactopositivo' ); ?>" style="width:100%;min-height:44px;padding:8px;border:1.5px solid var(--ip-navy);border-radius:4px;text-align:center;font-weight:600;">
					</div>
				</div>
			</fieldset>

			<div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-bottom:14px;">
				<button type="button" class="ip-btn ip-btn--navy ip-freq-btn" data-freq="once" aria-pressed="true"><?php esc_html_e( 'Aporte único', 'impactopositivo' ); ?></button>
				<button type="button" class="ip-btn ip-btn--outline ip-freq-btn" data-freq="monthly" aria-pressed="false"><?php esc_html_e( 'Aporte mensual', 'impactopositivo' ); ?></button>
			</div>

			<div style="display:grid;gap:12px;margin-bottom:14px;">
				<div class="ip-field">
					<label for="ip-donor-name"><?php esc_html_e( 'Nombre completo', 'impactopositivo' ); ?></label>
					<input type="text" id="ip-donor-name" name="donor_name" required autocomplete="name">
				</div>
				<div class="ip-field">
					<label for="ip-donor-email"><?php esc_html_e( 'Correo electrónico (para confirmación y seguimiento)', 'impactopositivo' ); ?></label>
					<input type="email" id="ip-donor-email" name="donor_email" required autocomplete="email">
				</div>
				<div class="ip-field">
					<label for="ip-payment-method"><?php esc_html_e( 'Medio de aporte', 'impactopositivo' ); ?></label>
					<select id="ip-payment-method" name="payment_method">
						<option value="transferencia"><?php esc_html_e( 'Transferencia bancaria (Ecuador)', 'impactopositivo' ); ?></option>
						<option value="pasarela_local"><?php esc_html_e( 'Pasarela local Ecuador (configurable por la ONG)', 'impactopositivo' ); ?></option>
						<option value="pasarela_internacional"><?php esc_html_e( 'Pasarela internacional (donantes del exterior)', 'impactopositivo' ); ?></option>
					</select>
				</div>
			</div>

			<div class="ip-notice" style="margin-bottom:14px;font-size:13px;">
				<strong><?php esc_html_e( 'Información sobre transferencias y costos:', 'impactopositivo' ); ?></strong><br>
				<?php echo esc_html( ip_opt( 'donate_bank_info', '' ) ); ?><br>
				<span style="color:var(--ip-muted-text);"><?php echo esc_html( ip_opt( 'donate_fee_note', '' ) ); ?></span>
			</div>

			<div id="ip-donation-feedback" class="ip-feedback" role="status" aria-live="polite"></div>

			<button type="submit" id="ip-submit-donation" class="ip-btn ip-btn--gold ip-btn--full">
				<?php esc_html_e( 'Registrar y continuar con mi aporte', 'impactopositivo' ); ?>
			</button>
		</form>
	</div>
</div>

<?php wp_footer(); ?>
</body>
</html>
