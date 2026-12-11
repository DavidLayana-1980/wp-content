<?php
/* Template Name: Transparencia y Rendición de Cuentas */
get_header();

$q_anio   = isset( $_GET['anio'] ) ? absint( $_GET['anio'] ) : 0;
$q_cat    = isset( $_GET['cat'] ) ? sanitize_title( wp_unslash( $_GET['cat'] ) ) : '';
$page_url = get_permalink();

$doc_args = [
	'post_type'      => 'documento_transp',
	'posts_per_page' => 24,
	'meta_key'       => '_ip_doc_anio',
	'orderby'        => 'meta_value_num date',
	'order'          => 'DESC',
];
if ( $q_anio ) {
	$doc_args['meta_query'] = [
		[
			'key'   => '_ip_doc_anio',
			'value' => $q_anio,
		],
	];
}
if ( $q_cat ) {
	$doc_args['tax_query'] = [
		[
			'taxonomy' => 'categoria_transparencia',
			'field'    => 'slug',
			'terms'    => $q_cat,
		],
	];
}

$docs_query = new WP_Query( $doc_args );
$cats       = get_terms( [ 'taxonomy' => 'categoria_transparencia', 'hide_empty' => false ] );
?>

<main id="contenido-principal">
	<section class="ip-page-hero">
		<div class="ip-container">
			<?php
			ip_render_breadcrumbs( [
				[ 'label' => ip_t( 'Inicio' ), 'url' => ip_home_url() ],
				[ 'label' => ip_t( 'Transparencia' ) ],
			] );
			?>
			<span class="ip-kicker ip-kicker--on-dark"><?php ip_te( 'Rendición de cuentas abierta' ); ?></span>
			<h1><?php ip_te( 'Transparencia y gobernanza' ); ?></h1>
			<p class="ip-page-hero__lead">
				<?php ip_te( 'Repositorio organizado por año y categoría para consultar informes anuales, estados financieros, estatutos, auditorías y políticas de salvaguarda.' ); ?>
			</p>
		</div>
	</section>

	<section class="ip-section">
		<div class="ip-container">
			<div class="ip-notice" style="margin-bottom:28px;">
				<strong><?php ip_te( 'Datos legales y gobernanza:' ); ?></strong>
				<?php echo esc_html( ip_opt( 'legal_registry', '' ) ); ?>
			</div>

			<form method="get" action="<?php echo esc_url( $page_url ); ?>" class="ip-filter-form" aria-label="<?php ip_ta( 'Filtrar documentos de transparencia' ); ?>">
				<div class="ip-field">
					<label for="tr-anio"><?php ip_te( 'Año fiscal' ); ?></label>
					<input type="number" id="tr-anio" name="anio" min="2015" max="2100" value="<?php echo $q_anio ? (int) $q_anio : ''; ?>" placeholder="<?php ip_ta( 'Ej. 2026' ); ?>">
				</div>
				<div class="ip-field">
					<label for="tr-cat"><?php ip_te( 'Categoría' ); ?></label>
					<select id="tr-cat" name="cat">
						<option value=""><?php ip_te( 'Todas las categorías' ); ?></option>
						<?php if ( ! is_wp_error( $cats ) ) : foreach ( $cats as $c ) : ?>
							<option value="<?php echo esc_attr( $c->slug ); ?>" <?php selected( $q_cat, $c->slug ); ?>><?php echo esc_html( $c->name ); ?></option>
						<?php endforeach; endif; ?>
					</select>
				</div>
				<div style="display:flex;gap:8px;grid-column:span 2;">
					<button type="submit" class="ip-btn ip-btn--navy"><?php ip_te( 'Filtrar documentos' ); ?></button>
					<?php if ( $q_anio || $q_cat ) : ?>
						<a href="<?php echo esc_url( $page_url ); ?>" class="ip-btn ip-btn--outline"><?php ip_te( 'Ver todos' ); ?></a>
					<?php endif; ?>
				</div>
			</form>

			<?php if ( $docs_query->have_posts() ) : ?>
				<div style="display:grid;gap:14px;">
					<?php while ( $docs_query->have_posts() ) : $docs_query->the_post();
						$did     = get_the_ID();
						$anio    = get_post_meta( $did, '_ip_doc_anio', true );
						$url     = get_post_meta( $did, '_ip_doc_url', true );
						$formato = get_post_meta( $did, '_ip_doc_formato', true ) ?: 'PDF';
						$d_cats  = get_the_terms( $did, 'categoria_transparencia' );
						$cat_txt = ( $d_cats && ! is_wp_error( $d_cats ) ) ? implode( ' · ', wp_list_pluck( $d_cats, 'name' ) ) : '';
						?>
						<article class="ip-card" style="padding:20px 24px;flex-direction:row;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:16px;">
							<div>
								<div class="ip-meta-line ip-tabular">
									<?php echo esc_html( $anio ); ?><?php echo $cat_txt ? ' · ' . esc_html( $cat_txt ) : ''; ?> · <?php echo esc_html( $formato ); ?>
								</div>
								<h2 style="font-size:20px;margin:4px 0 6px;"><?php the_title(); ?></h2>
								<?php if ( has_excerpt() ) : ?>
									<p style="margin:0;font-size:14px;color:var(--ip-muted-text);"><?php echo esc_html( get_the_excerpt() ); ?></p>
								<?php endif; ?>
							</div>
							<?php if ( $url ) : ?>
								<a href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener noreferrer" class="ip-btn ip-btn--outline">
									<?php ip_te( 'Descargar documento' ); ?>
								</a>
							<?php endif; ?>
						</article>
					<?php endwhile; wp_reset_postdata(); ?>
				</div>
			<?php else : ?>
				<div class="ip-notice">
					<?php ip_te( 'Aún no se han cargado informes descargables. El equipo puede subirlos desde WordPress → Documentos de Transparencia → Añadir informe (admitiendo enlaces de la Biblioteca de Medios o de CDN/almacenamiento externo).' ); ?>
				</div>
			<?php endif; ?>
		</div>
	</section>
</main>

<?php get_footer(); ?>
