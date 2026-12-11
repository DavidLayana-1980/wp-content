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
	<?php esc_html_e( 'Saltar al contenido principal', 'impactopositivo' ); ?>
</a>

<?php
$lineas      = ip_get_action_lines();
$langs       = ip_get_language_switcher_items();
$org_name    = ip_opt( 'org_name', 'Asociación Impacto Positivo' );
$logo_light  = get_template_directory_uri() . '/assets/img/brand/logo-ip-light.png';
$projects_url = get_post_type_archive_link( 'proyecto' ) ?: home_url( '/proyectos/' );
$spon_url     = get_post_type_archive_link( 'apadrinamiento' ) ?: home_url( '/apadrinamiento/' );
$blog_url     = get_option( 'page_for_posts' ) ? get_permalink( get_option( 'page_for_posts' ) ) : home_url( '/blog/' );
$nosotros_url = ip_get_page_url( 'nosotros', 'page-nosotros.php' );
$transp_url   = ip_get_page_url( 'transparencia', 'page-transparencia.php' );
$biblio_url   = ip_get_page_url( 'biblioteca', 'page-biblioteca.php' );
$donar_url    = ip_get_page_url( 'donar', 'page-donar.php' );
$contacto_url = ip_get_page_url( 'contacto', 'page-contacto.php' );
?>

<header class="ip-header">
	<div class="ip-container ip-header__inner">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="ip-brand" aria-label="<?php echo esc_attr( $org_name . ' — ' . __( 'Inicio', 'impactopositivo' ) ); ?>">
			<?php if ( has_custom_logo() ) : ?>
				<?php the_custom_logo(); ?>
			<?php else : ?>
				<img src="<?php echo esc_url( $logo_light ); ?>" alt="<?php echo esc_attr( $org_name ); ?>" class="ip-brand__logo" width="160" height="44">
			<?php endif; ?>
		</a>

		<nav class="ip-nav-desktop" aria-label="<?php esc_attr_e( 'Navegación principal', 'impactopositivo' ); ?>">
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
					<li><a href="<?php echo esc_url( $nosotros_url ); ?>"><?php esc_html_e( 'Nosotros', 'impactopositivo' ); ?></a></li>
					<li class="ip-has-mega">
						<button type="button" class="ip-nav-trigger" aria-expanded="false" aria-controls="ip-mega-lineas">
							<?php esc_html_e( 'Líneas de Acción', 'impactopositivo' ); ?>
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
					<li><a href="<?php echo esc_url( $projects_url ); ?>"><?php esc_html_e( 'Proyectos', 'impactopositivo' ); ?></a></li>
					<li><a href="<?php echo esc_url( $biblio_url ); ?>"><?php esc_html_e( 'Biblioteca', 'impactopositivo' ); ?></a></li>
					<li><a href="<?php echo esc_url( $transp_url ); ?>"><?php esc_html_e( 'Transparencia', 'impactopositivo' ); ?></a></li>
					<li><a href="<?php echo esc_url( $blog_url ); ?>"><?php esc_html_e( 'Noticias', 'impactopositivo' ); ?></a></li>
				</ul>
			<?php endif; ?>
		</nav>

		<div class="ip-header__actions">
			<div class="ip-lang-switcher" role="navigation" aria-label="<?php esc_attr_e( 'Selector de idioma', 'impactopositivo' ); ?>">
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
				<?php esc_html_e( 'Donar', 'impactopositivo' ); ?>
			</a>

			<button type="button" id="ip-mobile-menu-toggle" class="ip-menu-toggle" aria-expanded="false" aria-controls="ip-mobile-drawer" aria-label="<?php esc_attr_e( 'Abrir menú de navegación', 'impactopositivo' ); ?>">
				<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
			</button>
		</div>
	</div>
	<div class="ip-stripe" aria-hidden="true"><span></span><span></span><span></span><span></span></div>
</header>

<!-- Menú móvil accesible -->
<div id="ip-mobile-drawer" class="ip-mobile-drawer" aria-hidden="true">
	<div class="ip-mobile-drawer__panel" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Menú de navegación móvil', 'impactopositivo' ); ?>">
		<div class="ip-mobile-drawer__top">
			<img src="<?php echo esc_url( $logo_light ); ?>" alt="<?php echo esc_attr( $org_name ); ?>" style="height:34px;width:auto;" width="124" height="34">
			<button type="button" id="ip-mobile-menu-close" class="ip-modal__close" aria-label="<?php esc_attr_e( 'Cerrar menú', 'impactopositivo' ); ?>">×</button>
		</div>

		<ul class="ip-mobile-nav">
			<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Inicio', 'impactopositivo' ); ?></a></li>
			<li><a href="<?php echo esc_url( $nosotros_url ); ?>"><?php esc_html_e( 'Nosotros', 'impactopositivo' ); ?></a></li>
			<li>
				<button type="button" class="ip-mobile-accordion-btn" aria-expanded="false" aria-controls="ip-mobile-lineas">
					<span><?php esc_html_e( 'Líneas de Acción (8)', 'impactopositivo' ); ?></span>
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
			<li><a href="<?php echo esc_url( $projects_url ); ?>"><?php esc_html_e( 'Proyectos', 'impactopositivo' ); ?></a></li>
			<li><a href="<?php echo esc_url( $spon_url ); ?>"><?php esc_html_e( 'Apadrinamiento NNA', 'impactopositivo' ); ?></a></li>
			<li><a href="<?php echo esc_url( $biblio_url ); ?>"><?php esc_html_e( 'Biblioteca y Libros', 'impactopositivo' ); ?></a></li>
			<li><a href="<?php echo esc_url( $transp_url ); ?>"><?php esc_html_e( 'Transparencia', 'impactopositivo' ); ?></a></li>
			<li><a href="<?php echo esc_url( $blog_url ); ?>"><?php esc_html_e( 'Noticias', 'impactopositivo' ); ?></a></li>
			<li><a href="<?php echo esc_url( $contacto_url ); ?>"><?php esc_html_e( 'Contacto', 'impactopositivo' ); ?></a></li>
		</ul>

		<a href="<?php echo esc_url( $donar_url ); ?>" class="ip-btn ip-btn--gold ip-btn--full">
			<?php esc_html_e( 'Cómo apoyar / Donar', 'impactopositivo' ); ?>
		</a>
	</div>
</div>
