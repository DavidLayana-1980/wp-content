<?php
/* Template Name: Biblioteca y Libros Propios */
get_header();

$q_search  = isset( $_GET['q'] ) ? sanitize_text_field( wp_unslash( $_GET['q'] ) ) : '';
$q_linea   = isset( $_GET['linea'] ) ? sanitize_title( wp_unslash( $_GET['linea'] ) ) : '';
$q_formato = isset( $_GET['formato'] ) ? sanitize_key( wp_unslash( $_GET['formato'] ) ) : '';
$q_idioma  = isset( $_GET['idioma'] ) ? sanitize_key( wp_unslash( $_GET['idioma'] ) ) : '';
$page_url  = get_permalink();
$lineas    = ip_get_action_lines();

$open_args = [
	'post_type'      => 'recurso_biblioteca',
	'posts_per_page' => 12,
	's'              => $q_search,
	'meta_query'     => [
		[
			'key'   => '_ip_recurso_tipo',
			'value' => 'recurso_abierto',
		],
	],
];

if ( $q_linea ) {
	$open_args['tax_query'] = [
		[
			'taxonomy' => 'linea_accion',
			'field'    => 'slug',
			'terms'    => $q_linea,
		],
	];
}
if ( $q_idioma ) {
	$open_args['meta_query'][] = [
		'key'   => '_ip_recurso_idioma',
		'value' => $q_idioma,
	];
}
if ( in_array( $q_formato, [ 'pdf', 'epub', 'mobi' ], true ) ) {
	$open_args['meta_query'][] = [
		'key'     => '_ip_recurso_' . $q_formato . '_url',
		'value'   => '',
		'compare' => '!=',
	];
}

$open_query  = new WP_Query( $open_args );
$books_query = new WP_Query( [
	'post_type'      => 'recurso_biblioteca',
	'posts_per_page' => 12,
	'meta_query'     => [
		[
			'key'   => '_ip_recurso_tipo',
			'value' => 'libro_propio',
		],
	],
] );
?>

<main id="contenido-principal">
	<section class="ip-page-hero">
		<div class="ip-container">
			<?php
			ip_render_breadcrumbs( [
				[ 'label' => __( 'Inicio', 'impactopositivo' ), 'url' => home_url( '/' ) ],
				[ 'label' => __( 'Biblioteca', 'impactopositivo' ) ],
			] );
			?>
			<span class="ip-kicker ip-kicker--on-dark"><?php esc_html_e( 'Conocimiento compartido', 'impactopositivo' ); ?></span>
			<h1><?php esc_html_e( 'Biblioteca comunitaria y publicaciones', 'impactopositivo' ); ?></h1>
			<p class="ip-page-hero__lead">
				<?php esc_html_e( 'Material bibliográfico abierto en formatos PDF, EPUB y MOBI para comunidades, profesionales del desarrollo y organizaciones aliadas, junto a una sección independiente para libros propios de la asociación.', 'impactopositivo' ); ?>
			</p>
		</div>
	</section>

	<!-- Sección 1: Biblioteca abierta -->
	<section class="ip-section">
		<div class="ip-container">
			<span class="ip-kicker"><?php esc_html_e( 'Acceso abierto (PDF · EPUB · MOBI)', 'impactopositivo' ); ?></span>
			<h2 style="margin-bottom:20px;"><?php esc_html_e( 'Material bibliográfico de libre consulta', 'impactopositivo' ); ?></h2>

			<form method="get" action="<?php echo esc_url( $page_url ); ?>" class="ip-filter-form" aria-label="<?php esc_attr_e( 'Buscar y filtrar biblioteca', 'impactopositivo' ); ?>">
				<div class="ip-field">
					<label for="bib-q"><?php esc_html_e( 'Buscar por título o palabra clave', 'impactopositivo' ); ?></label>
					<input type="search" id="bib-q" name="q" value="<?php echo esc_attr( $q_search ); ?>" placeholder="<?php esc_attr_e( 'Ej. agroecología, derechos…', 'impactopositivo' ); ?>">
				</div>
				<div class="ip-field">
					<label for="bib-linea"><?php esc_html_e( 'Línea / tema', 'impactopositivo' ); ?></label>
					<select id="bib-linea" name="linea">
						<option value=""><?php esc_html_e( 'Todas las líneas', 'impactopositivo' ); ?></option>
						<?php foreach ( $lineas as $l ) : ?>
							<option value="<?php echo esc_attr( $l->slug ); ?>" <?php selected( $q_linea, $l->slug ); ?>><?php echo esc_html( $l->name ); ?></option>
						<?php endforeach; ?>
					</select>
				</div>
				<div class="ip-field">
					<label for="bib-formato"><?php esc_html_e( 'Formato', 'impactopositivo' ); ?></label>
					<select id="bib-formato" name="formato">
						<option value=""><?php esc_html_e( 'Todos (PDF, EPUB, MOBI)', 'impactopositivo' ); ?></option>
						<option value="pdf" <?php selected( $q_formato, 'pdf' ); ?>>PDF</option>
						<option value="epub" <?php selected( $q_formato, 'epub' ); ?>>EPUB</option>
						<option value="mobi" <?php selected( $q_formato, 'mobi' ); ?>>MOBI</option>
					</select>
				</div>
				<div class="ip-field">
					<label for="bib-idioma"><?php esc_html_e( 'Idioma', 'impactopositivo' ); ?></label>
					<select id="bib-idioma" name="idioma">
						<option value=""><?php esc_html_e( 'Todos', 'impactopositivo' ); ?></option>
						<option value="es" <?php selected( $q_idioma, 'es' ); ?>>Español</option>
						<option value="en" <?php selected( $q_idioma, 'en' ); ?>>English</option>
						<option value="bilingue" <?php selected( $q_idioma, 'bilingue' ); ?>>Bilingüe</option>
					</select>
				</div>
				<div style="grid-column:1 / -1;display:flex;gap:10px;">
					<button type="submit" class="ip-btn ip-btn--navy"><?php esc_html_e( 'Buscar recursos', 'impactopositivo' ); ?></button>
					<?php if ( $q_search || $q_linea || $q_formato || $q_idioma ) : ?>
						<a href="<?php echo esc_url( $page_url ); ?>" class="ip-btn ip-btn--outline"><?php esc_html_e( 'Limpiar filtros', 'impactopositivo' ); ?></a>
					<?php endif; ?>
				</div>
			</form>

			<?php if ( $open_query->have_posts() ) : ?>
				<div class="ip-cards-grid">
					<?php while ( $open_query->have_posts() ) : $open_query->the_post();
						$rid    = get_the_ID();
						$autor  = get_post_meta( $rid, '_ip_recurso_autor', true );
						$idioma = strtoupper( (string) get_post_meta( $rid, '_ip_recurso_idioma', true ) ?: 'ES' );
						$anio   = get_post_meta( $rid, '_ip_recurso_anio', true );
						$pdf    = get_post_meta( $rid, '_ip_recurso_pdf_url', true );
						$epub   = get_post_meta( $rid, '_ip_recurso_epub_url', true );
						$mobi   = get_post_meta( $rid, '_ip_recurso_mobi_url', true );
						?>
						<article class="ip-card">
							<?php if ( has_post_thumbnail() ) : ?>
								<div class="ip-card__media"><?php the_post_thumbnail( 'medium_large', [ 'loading' => 'lazy' ] ); ?></div>
							<?php endif; ?>
							<div class="ip-card__body">
								<div class="ip-meta-line">
									<?php echo esc_html( $idioma ); ?><?php echo $anio ? ' · ' . esc_html( $anio ) : ''; ?><?php echo $autor ? ' · ' . esc_html( $autor ) : ''; ?>
								</div>
								<h3 class="ip-card__title"><?php the_title(); ?></h3>
								<p class="ip-card__excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 24 ) ); ?></p>
								<div style="display:flex;flex-wrap:wrap;gap:8px;margin-top:auto;">
									<?php if ( $pdf ) : ?>
										<a href="<?php echo esc_url( $pdf ); ?>" target="_blank" rel="noopener noreferrer" class="ip-btn ip-btn--navy">PDF</a>
									<?php endif; ?>
									<?php if ( $epub ) : ?>
										<a href="<?php echo esc_url( $epub ); ?>" target="_blank" rel="noopener noreferrer" class="ip-btn ip-btn--outline">EPUB</a>
									<?php endif; ?>
									<?php if ( $mobi ) : ?>
										<a href="<?php echo esc_url( $mobi ); ?>" target="_blank" rel="noopener noreferrer" class="ip-btn ip-btn--outline">MOBI</a>
									<?php endif; ?>
								</div>
							</div>
						</article>
					<?php endwhile; wp_reset_postdata(); ?>
				</div>
			<?php else : ?>
				<div class="ip-notice">
					<?php esc_html_e( 'Aún no se han cargado materiales en la Biblioteca desde WordPress (Biblioteca y Libros → Añadir recurso). Cada recurso admite enlaces directos a PDF, EPUB y MOBI alojados en WordPress o en almacenamiento externo/CDN.', 'impactopositivo' ); ?>
				</div>
			<?php endif; ?>
		</div>
	</section>

	<!-- Sección 2: Libros propios de la asociación -->
	<section class="ip-section ip-section--white" id="libros-propios">
		<div class="ip-container">
			<span class="ip-kicker"><?php esc_html_e( 'Fondo editorial propio', 'impactopositivo' ); ?></span>
			<h2 style="margin-bottom:10px;"><?php esc_html_e( 'Libros propios de la asociación', 'impactopositivo' ); ?></h2>
			<p style="max-width:68ch;color:var(--ip-muted-text);margin-bottom:24px;">
				<?php esc_html_e( 'Publicaciones elaboradas por la organización. Las opciones de compra en línea se activan individualmente al configurar las cuentas oficiales de pasarela local (Ecuador) e internacional.', 'impactopositivo' ); ?>
			</p>

			<?php if ( $books_query->have_posts() ) : ?>
				<div class="ip-cards-grid">
					<?php while ( $books_query->have_posts() ) : $books_query->the_post();
						$bid    = get_the_ID();
						$autor  = get_post_meta( $bid, '_ip_recurso_autor', true );
						$precio = get_post_meta( $bid, '_ip_recurso_precio', true );
						$moneda = get_post_meta( $bid, '_ip_recurso_moneda', true ) ?: 'USD';
						$p_loc  = get_post_meta( $bid, '_ip_recurso_checkout_local', true );
						$p_int  = get_post_meta( $bid, '_ip_recurso_checkout_intl', true );
						?>
						<article class="ip-card">
							<?php if ( has_post_thumbnail() ) : ?>
								<div class="ip-card__media"><?php the_post_thumbnail( 'medium_large', [ 'loading' => 'lazy' ] ); ?></div>
							<?php endif; ?>
							<div class="ip-card__body">
								<?php if ( $autor ) : ?>
									<div class="ip-meta-line"><?php echo esc_html( $autor ); ?></div>
								<?php endif; ?>
								<h3 class="ip-card__title"><?php the_title(); ?></h3>
								<p class="ip-card__excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 24 ) ); ?></p>

								<?php if ( '' !== $precio ) : ?>
									<div class="ip-tabular" style="font-size:20px;font-weight:700;margin-bottom:8px;">
										<?php echo esc_html( $moneda . ' ' . number_format( (float) $precio, 2 ) ); ?>
									</div>
								<?php endif; ?>

								<div style="display:flex;flex-wrap:wrap;gap:8px;margin-top:auto;">
									<?php if ( $p_loc ) : ?>
										<a href="<?php echo esc_url( $p_loc ); ?>" target="_blank" rel="noopener noreferrer" class="ip-btn ip-btn--gold">
											<?php esc_html_e( 'Comprar (Ecuador)', 'impactopositivo' ); ?>
										</a>
									<?php endif; ?>
									<?php if ( $p_int ) : ?>
										<a href="<?php echo esc_url( $p_int ); ?>" target="_blank" rel="noopener noreferrer" class="ip-btn ip-btn--navy">
											<?php esc_html_e( 'Compra internacional', 'impactopositivo' ); ?>
										</a>
									<?php endif; ?>
									<?php if ( ! $p_loc && ! $p_int ) : ?>
										<span style="font-size:13px;color:var(--ip-muted-text);"><?php esc_html_e( 'Pasarela de compra pendiente de activación institucional.', 'impactopositivo' ); ?></span>
									<?php endif; ?>
								</div>
							</div>
						</article>
					<?php endwhile; wp_reset_postdata(); ?>
				</div>
			<?php else : ?>
				<div class="ip-notice">
					<?php esc_html_e( 'Los libros propios publicados con el tipo «Libro propio de la asociación» aparecerán en esta sección separada con su precio, moneda y enlaces de compra cuando la organización active sus pasarelas.', 'impactopositivo' ); ?>
				</div>
			<?php endif; ?>
		</div>
	</section>
</main>

<?php get_footer(); ?>
