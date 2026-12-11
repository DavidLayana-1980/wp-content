<?php
$lineas       = ip_get_action_lines();
$org_name     = ip_opt( 'org_name', 'Asociación Impacto Positivo' );
$org_city     = ip_opt( 'org_city', 'Ecuador' );
$contact_mail = trim( (string) ip_opt( 'contact_email', '' ) );
$footer_desc  = ip_opt( 'footer_summary', '' );
$logo_dark    = get_template_directory_uri() . '/assets/img/brand/logo-ip-dark.png';
$projects_url = ip_archive_url( 'proyecto', 'proyectos' );
$spon_url     = ip_archive_url( 'apadrinamiento', 'apadrinamiento' );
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

$bank_info        = trim( (string) ip_opt( 'donate_bank_info', '' ) );
$swift_info       = trim( (string) ip_opt( 'swift_bank_info', '' ) );
$fee_note         = trim( (string) ip_opt( 'donate_fee_note', '' ) );
$gw_local_url     = trim( (string) ip_opt( 'gateway_local_url', '' ) );
$gw_local_prov    = trim( (string) ip_opt( 'gateway_local_provider', 'pendiente' ) );
$gw_intl_url      = trim( (string) ip_opt( 'gateway_intl_url', '' ) );
$gw_intl_prov     = trim( (string) ip_opt( 'gateway_intl_provider', 'pendiente' ) );
$turnstile_site   = trim( (string) ip_opt( 'turnstile_site_key', '' ) );
$turnstile_secret = trim( (string) ip_opt( 'turnstile_secret_key', '' ) );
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
				<div class="ip-socials" aria-label="<?php ip_ta( 'Redes sociales oficiales' ); ?>">
					<?php foreach ( $active_socials as $s ) : ?>
						<a href="<?php echo esc_url( $s['url'] ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr( $s['label'] ); ?>">
							<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="<?php echo esc_attr( $s['path'] ); ?>"/></svg>
						</a>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>

		<div>
			<h2 class="ip-footer__heading"><?php ip_te( 'Ocho Líneas de Acción' ); ?></h2>
			<ul class="ip-footer__list ip-footer__list--2col">
				<?php foreach ( $lineas as $linea ) :
					$term_url = $linea->term_id ? get_term_link( $linea ) : $projects_url;
					?>
					<li><a href="<?php echo esc_url( is_wp_error( $term_url ) ? $projects_url : $term_url ); ?>"><?php echo esc_html( $linea->name ); ?></a></li>
				<?php endforeach; ?>
			</ul>
		</div>

		<div>
			<h2 class="ip-footer__heading"><?php ip_te( 'Participa' ); ?></h2>
			<?php if ( has_nav_menu( 'footer' ) ) : ?>
				<?php wp_nav_menu( [ 'theme_location' => 'footer', 'container' => false, 'menu_class' => 'ip-footer__list', 'depth' => 1 ] ); ?>
			<?php else : ?>
				<ul class="ip-footer__list">
					<li><a href="<?php echo esc_url( $projects_url ); ?>"><?php ip_te( 'Catálogo de proyectos' ); ?></a></li>
					<li><a href="<?php echo esc_url( $spon_url ); ?>"><?php ip_te( 'Apadrinamiento NNA' ); ?></a></li>
					<li><a href="<?php echo esc_url( $biblio_url ); ?>"><?php ip_te( 'Biblioteca y libros' ); ?></a></li>
					<li><a href="<?php echo esc_url( $transp_url ); ?>"><?php ip_te( 'Transparencia' ); ?></a></li>
					<li><a href="<?php echo esc_url( $donar_url ); ?>"><?php ip_te( 'Cómo apoyar / Donar' ); ?></a></li>
				</ul>
			<?php endif; ?>
		</div>

		<div>
			<h2 class="ip-footer__heading"><?php ip_te( 'Contacto y Legal' ); ?></h2>
			<ul class="ip-footer__list">
				<li><?php echo esc_html( $org_city ); ?></li>
				<?php if ( '' !== $contact_mail ) : ?>
					<li><a href="mailto:<?php echo esc_attr( $contact_mail ); ?>"><?php echo esc_html( $contact_mail ); ?></a></li>
				<?php endif; ?>
				<li><a href="<?php echo esc_url( $contacto_url ); ?>"><?php ip_te( 'Formulario de contacto y alianzas' ); ?></a></li>
				<li><a href="<?php echo esc_url( $priv_url ); ?>"><?php ip_te( 'Privacidad, LOPDP y Salvaguarda NNA' ); ?></a></li>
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
			<input type="hidden" id="ip-dest-label" name="destination_label" value="<?php ip_ta( 'Donación general' ); ?>">
			<input type="hidden" id="ip-freq-val" name="frequency" value="once">
			<div class="ip-sr-only" aria-hidden="true">
				<label for="ip-website-hp"><?php ip_te( 'No completar' ); ?></label>
				<input type="text" id="ip-website-hp" name="website_hp" tabindex="-1" autocomplete="off">
			</div>

			<div class="ip-modal__header">
				<div>
					<span class="ip-kicker"><?php ip_te( 'Apoya a Asociación Impacto Positivo' ); ?></span>
					<h2 id="ip-modal-title" style="font-size:22px;margin:0;"><?php ip_te( 'Donación general' ); ?></h2>
				</div>
				<button type="button" id="ip-donate-close" class="ip-modal__close" aria-label="<?php ip_ta( 'Cerrar ventana de donación' ); ?>">×</button>
			</div>

			<div class="ip-field" style="margin-bottom:14px;">
				<label for="ip-dest-type"><?php ip_te( 'Destino de tu aporte' ); ?></label>
				<select id="ip-dest-type" name="destination_type">
					<option value="general"><?php ip_te( 'Donación general a la organización' ); ?></option>
					<option value="linea"><?php ip_te( 'Donación a una línea de acción' ); ?></option>
					<option value="proyecto"><?php ip_te( 'Donación a un proyecto o campaña' ); ?></option>
					<option value="apadrinamiento"><?php ip_te( 'Programa de apadrinamiento NNA' ); ?></option>
				</select>
			</div>

			<div id="ip-dest-sub-wrap" class="ip-field" style="margin-bottom:14px;" hidden>
				<label id="ip-dest-sub-label" for="ip-dest-sub"><?php ip_te( 'Especificar destino' ); ?></label>
				<select id="ip-dest-sub"></select>
			</div>

			<fieldset style="border:0;padding:0;margin:0 0 14px;">
				<legend style="font-size:13px;font-weight:600;margin-bottom:8px;"><?php ip_te( 'Selecciona o ingresa un monto (USD)' ); ?></legend>
				<div class="ip-amount-grid">
					<?php foreach ( array_slice( $amounts, 0, 3 ) as $amt ) : ?>
						<button type="button" class="ip-btn <?php echo 30 === $amt ? 'ip-btn--gold' : 'ip-btn--outline'; ?> ip-amt-btn ip-tabular" data-amount="<?php echo (int) $amt; ?>" aria-pressed="<?php echo 30 === $amt ? 'true' : 'false'; ?>">
							$<?php echo (int) $amt; ?>
						</button>
					<?php endforeach; ?>
					<div>
						<label for="ip-custom-amount" class="ip-sr-only"><?php ip_te( 'Otro monto en USD' ); ?></label>
						<input type="number" id="ip-custom-amount" min="1" step="1" placeholder="<?php ip_ta( 'Otro' ); ?>" style="width:100%;min-height:44px;padding:8px;border:1.5px solid var(--ip-navy);border-radius:4px;text-align:center;font-weight:600;">
					</div>
				</div>
				<div id="ip-impact-hint" class="ip-impact-hint" hidden></div>
			</fieldset>

			<div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-bottom:14px;">
				<button type="button" class="ip-btn ip-btn--navy ip-freq-btn" data-freq="once" aria-pressed="true"><?php ip_te( 'Aporte único' ); ?></button>
				<button type="button" class="ip-btn ip-btn--outline ip-freq-btn" data-freq="monthly" aria-pressed="false"><?php ip_te( 'Aporte mensual' ); ?></button>
			</div>

			<div style="display:grid;gap:12px;margin-bottom:14px;">
				<div class="ip-field">
					<label for="ip-donor-name"><?php ip_te( 'Nombre completo' ); ?></label>
					<input type="text" id="ip-donor-name" name="donor_name" required autocomplete="name">
				</div>
				<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,190px),1fr));gap:12px;">
					<div class="ip-field">
						<label for="ip-donor-email"><?php ip_te( 'Correo electrónico' ); ?></label>
						<input type="email" id="ip-donor-email" name="donor_email" required autocomplete="email">
					</div>
					<div class="ip-field">
						<label for="ip-donor-country"><?php ip_te( 'País (opcional)' ); ?></label>
						<input type="text" id="ip-donor-country" name="donor_country" autocomplete="country-name" placeholder="<?php ip_ta( 'Ej. Ecuador' ); ?>">
					</div>
				</div>
				<div class="ip-field">
					<label for="ip-payment-method"><?php ip_te( 'Medio de aporte' ); ?></label>
					<select id="ip-payment-method" name="payment_method">
						<option value="transferencia"><?php ip_te( 'Transferencia bancaria (Ecuador)' ); ?></option>
						<?php if ( '' !== $swift_info ) : ?>
							<option value="transferencia_swift"><?php ip_te( 'Transferencia bancaria internacional (SWIFT)' ); ?></option>
						<?php endif; ?>
						<?php if ( '' !== $gw_local_url ) : ?>
							<option value="pasarela_local">
								<?php
								echo esc_html(
									'pendiente' !== $gw_local_prov
										? sprintf( ip_t( 'Pago en línea Ecuador (%s)' ), ucfirst( $gw_local_prov ) )
										: ip_t( 'Pago en línea (Ecuador)' )
								);
								?>
							</option>
						<?php endif; ?>
						<?php if ( '' !== $gw_intl_url ) : ?>
							<option value="pasarela_internacional">
								<?php
								echo esc_html(
									'pendiente' !== $gw_intl_prov
										? sprintf( ip_t( 'Pago en línea internacional (%s)' ), ucfirst( $gw_intl_prov ) )
										: ip_t( 'Pago en línea internacional' )
								);
								?>
							</option>
						<?php endif; ?>
					</select>
				</div>
			</div>

			<?php if ( '' !== $bank_info || '' !== $fee_note ) : ?>
				<div class="ip-notice" style="margin-bottom:14px;font-size:13px;">
					<?php if ( '' !== $bank_info ) : ?>
						<strong><?php ip_te( 'Datos para transferencia bancaria:' ); ?></strong><br>
						<span style="white-space:pre-line;"><?php echo esc_html( $bank_info ); ?></span>
						<?php if ( '' !== $fee_note ) : ?><br><br><?php endif; ?>
					<?php endif; ?>
					<?php if ( '' !== $fee_note ) : ?>
						<span style="color:var(--ip-muted-text);"><?php echo esc_html( $fee_note ); ?></span>
					<?php endif; ?>
				</div>
			<?php endif; ?>

			<div style="display:grid;gap:8px;margin-bottom:14px;">
				<label class="ip-check-field">
					<input type="checkbox" id="ip-donor-lopdp" name="lopdp_consent" value="1" required>
					<span>
						<?php ip_te( 'Autorizo el tratamiento de mis datos para gestionar este aporte conforme a la' ); ?>
						<a href="<?php echo esc_url( $priv_url ); ?>" target="_blank" rel="noopener noreferrer" class="ip-link-inline"><?php ip_te( 'Política de Privacidad (LOPDP)' ); ?></a>.
					</span>
				</label>
				<label class="ip-check-field">
					<input type="checkbox" id="ip-donor-news" name="newsletter_optin" value="1">
					<span><?php ip_te( 'Deseo recibir informes periódicos de impacto y novedades de la asociación (opcional).' ); ?></span>
				</label>
			</div>

			<?php if ( '' !== $turnstile_site && '' !== $turnstile_secret ) : ?>
				<div class="cf-turnstile" data-sitekey="<?php echo esc_attr( $turnstile_site ); ?>" style="margin-bottom:14px;"></div>
			<?php endif; ?>

			<div id="ip-donation-feedback" class="ip-feedback" role="status" aria-live="polite"></div>
			<div id="ip-donation-receipt" class="ip-copy-box" hidden></div>

			<button type="submit" id="ip-submit-donation" class="ip-btn ip-btn--gold ip-btn--full">
				<?php ip_te( 'Registrar y continuar con mi aporte' ); ?>
			</button>
		</form>
	</div>
</div>

<?php wp_footer(); ?>
</body>
</html>
