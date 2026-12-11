<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="ip-skip-link" href="#contenido-principal">
	<?php ip_te( 'Saltar al contenido principal' ); ?>
</a>

<?php
$lineas       = ip_get_action_lines();
$langs        = ip_get_language_switcher_items();
$org_name     = ip_opt( 'org_name', 'Asociación Impacto Positivo' );
$logo_light   = get_template_directory_uri() . '/assets/img/brand/logo-ip-light.png';
$home_url     = ip_home_url();
$projects_url = ip_archive_url( 'proyecto', 'proyectos' );
$spon_url     = ip_archive_url( 'apadrinamiento', 'apadrinamiento' );
$blog_url     = ip_blog_url();
$nosotros_url = ip_get_page_url( 'nosotros', 'page-nosotros.php' );
$transp_url   = ip_get_page_url( 'transparencia', 'page-transparencia.php' );
$biblio_url   = ip_get_page_url( 'biblioteca', 'page-biblioteca.php' );
$donar_url    = ip_get_page_url( 'donar', 'page-donar.php' );
$contacto_url = ip_get_page_url( 'contacto', 'page-contacto.php' );
?>

<header class="ip-header">
	<div class="ip-container ip-header__inner">
		<a href="<?php echo esc_url( $home_url ); ?>" class="ip-brand" aria-label="<?php echo esc_attr( $org_name . ' — ' . ip_t( 'Inicio' ) ); ?>">
			<?php if ( has_custom_logo() ) : ?>
				<?php the_custom_logo(); ?>
			<?php else : ?>
				<img src="<?php echo esc_url( $logo_light ); ?>" alt="<?php echo esc_attr( $org_name ); ?>" class="ip-brand__logo" width="160" height="44">
			<?php endif; ?>
		</a>

		<nav class="ip-nav-desktop" aria-label="<?php ip_ta( 'Navegación principal' ); ?>">
			<?php if ( has_nav_menu( 'primary' ) ) : ?>
				<?php
				wp_nav_menu( [
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'ip-nav-list',
					'depth'          => 2,
				] );
				?>
			<?php else : ?>
				<ul class="ip-nav-list">
					<li><a href="<?php echo esc_url( $nosotros_url ); ?>"><?php ip_te( 'Nosotros' ); ?></a></li>
					<li class="ip-has-mega">
						<button type="button" class="ip-nav-trigger" aria-expanded="false" aria-controls="ip-mega-lineas">
							<?php ip_te( 'Líneas de Acción' ); ?>
							<span aria-hidden="true">▾</span>
						</button>
						<ul id="ip-mega-lineas" class="ip-mega-menu">
							<?php foreach ( $lineas as $linea ) :
								$term_url = $linea->term_id ? get_term_link( $linea ) : $projects_url;
								$kicker   = $linea->term_id ? get_term_meta( $linea->term_id, '_ip_linea_kicker', true ) : ( $linea->kicker ?? '' );
								?>
								<li>
									<a href="<?php echo esc_url( is_wp_error( $term_url ) ? $projects_url : $term_url ); ?>">
										<?php if ( $kicker ) : ?>
											<span class="ip-mega-menu__kicker"><?php echo esc_html( $kicker ); ?></span>
										<?php endif; ?>
										<span class="ip-mega-menu__title"><?php echo esc_html( $linea->name ); ?></span>
									</a>
								</li>
							<?php endforeach; ?>
						</ul>
					</li>
					<li><a href="<?php echo esc_url( $projects_url ); ?>"><?php ip_te( 'Proyectos' ); ?></a></li>
					<li><a href="<?php echo esc_url( $biblio_url ); ?>"><?php ip_te( 'Biblioteca' ); ?></a></li>
					<li><a href="<?php echo esc_url( $transp_url ); ?>"><?php ip_te( 'Transparencia' ); ?></a></li>
					<li><a href="<?php echo esc_url( $blog_url ); ?>"><?php ip_te( 'Noticias' ); ?></a></li>
				</ul>
			<?php endif; ?>
		</nav>

		<div class="ip-header__actions">
			<div class="ip-lang-switcher" role="navigation" aria-label="<?php ip_ta( 'Selector de idioma' ); ?>">
				<?php foreach ( $langs as $code => $lang_item ) : ?>
					<a href="<?php echo esc_url( $lang_item['url'] ); ?>"
					   lang="<?php echo esc_attr( $lang_item['slug'] ); ?>"
					   hreflang="<?php echo esc_attr( $lang_item['slug'] ); ?>"
					   aria-current="<?php echo ! empty( $lang_item['current_lang'] ) ? 'true' : 'false'; ?>">
						<?php echo esc_html( strtoupper( $lang_item['slug'] ) ); ?>
					</a>
				<?php endforeach; ?>
			</div>

			<a href="<?php echo esc_url( $donar_url ); ?>" class="ip-btn ip-btn--gold">
				<?php ip_te( 'Donar' ); ?>
			</a>

			<button type="button" id="ip-mobile-menu-toggle" class="ip-menu-toggle" aria-expanded="false" aria-controls="ip-mobile-drawer" aria-label="<?php ip_ta( 'Abrir menú de navegación' ); ?>">
				<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
			</button>
		</div>
	</div>
	<div class="ip-stripe" aria-hidden="true"><span></span><span></span><span></span><span></span></div>
</header>

<!-- Menú móvil accesible -->
<div id="ip-mobile-drawer" class="ip-mobile-drawer" aria-hidden="true">
	<div class="ip-mobile-drawer__panel" role="dialog" aria-modal="true" aria-label="<?php ip_ta( 'Menú de navegación móvil' ); ?>">
		<div class="ip-mobile-drawer__top">
			<img src="<?php echo esc_url( $logo_light ); ?>" alt="<?php echo esc_attr( $org_name ); ?>" style="height:34px;width:auto;" width="124" height="34">
			<button type="button" id="ip-mobile-menu-close" class="ip-modal__close" aria-label="<?php ip_ta( 'Cerrar menú' ); ?>">×</button>
		</div>

		<ul class="ip-mobile-nav">
			<li><a href="<?php echo esc_url( $home_url ); ?>"><?php ip_te( 'Inicio' ); ?></a></li>
			<li><a href="<?php echo esc_url( $nosotros_url ); ?>"><?php ip_te( 'Nosotros' ); ?></a></li>
			<li>
				<button type="button" class="ip-mobile-accordion-btn" aria-expanded="false" aria-controls="ip-mobile-lineas">
					<span><?php ip_te( 'Líneas de Acción (8)' ); ?></span>
					<span aria-hidden="true">+</span>
				</button>
				<ul id="ip-mobile-lineas" class="ip-mobile-sub">
					<?php foreach ( $lineas as $linea ) :
						$term_url = $linea->term_id ? get_term_link( $linea ) : $projects_url;
						?>
						<li><a href="<?php echo esc_url( is_wp_error( $term_url ) ? $projects_url : $term_url ); ?>"><?php echo esc_html( $linea->name ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			</li>
			<li><a href="<?php echo esc_url( $projects_url ); ?>"><?php ip_te( 'Proyectos' ); ?></a></li>
			<li><a href="<?php echo esc_url( $spon_url ); ?>"><?php ip_te( 'Apadrinamiento NNA' ); ?></a></li>
			<li><a href="<?php echo esc_url( $biblio_url ); ?>"><?php ip_te( 'Biblioteca y Libros' ); ?></a></li>
			<li><a href="<?php echo esc_url( $transp_url ); ?>"><?php ip_te( 'Transparencia' ); ?></a></li>
			<li><a href="<?php echo esc_url( $blog_url ); ?>"><?php ip_te( 'Noticias' ); ?></a></li>
			<li><a href="<?php echo esc_url( $contacto_url ); ?>"><?php ip_te( 'Contacto' ); ?></a></li>
		</ul>

		<a href="<?php echo esc_url( $donar_url ); ?>" class="ip-btn ip-btn--gold ip-btn--full">
			<?php ip_te( 'Cómo apoyar / Donar' ); ?>
		</a>
	</div>
</div>
