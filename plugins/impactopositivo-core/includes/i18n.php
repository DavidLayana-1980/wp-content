<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Arquitectura bilingüe centralizada ES / EN compatible con Polylang (gratuito).
 *
 * - Registra automáticamente las cadenas de interfaz en Polylang
 *   (Idiomas → Traducciones de cadenas, grupo «Impacto Positivo UI»).
 * - Si el equipo edita cualquier cadena en Polylang, esa traducción tiene prioridad.
 * - Si todavía no se ha editado en Polylang y el idioma activo es inglés (`en`),
 *   aplica automáticamente el diccionario base ES → EN para evitar textos duros en español.
 * - Si Polylang está desactivado, cae de forma segura a gettext nativo de WordPress.
 */

/**
 * Idioma activo actual ('es' o 'en').
 */
function ip_core_current_lang() {
	if ( function_exists( 'pll_current_language' ) ) {
		$lang = pll_current_language( 'slug' );
		if ( is_string( $lang ) && '' !== $lang ) {
			return $lang;
		}
		if ( function_exists( 'pll_default_language' ) ) {
			$default = pll_default_language( 'slug' );
			if ( is_string( $default ) && '' !== $default ) {
				return $default;
			}
		}
	}

	// Respaldo seguro si Polylang aún no está activo: detectar prefijo /en/ en la URL.
	if ( isset( $_SERVER['REQUEST_URI'] ) ) {
		$req_uri = sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) );
		if ( preg_match( '#^/en(/|$|\?)#i', $req_uri ) ) {
			return 'en';
		}
	}

	return 'es';
}

/**
 * Diccionario maestro ES → EN para interfaz, formularios, borradores base y mensajes AJAX.
 * Clave = cadena canónica en español; valor = traducción base al inglés.
 */
function ip_core_get_ui_strings() {
	return [
		// Navegación, accesibilidad y cabecera
		'Saltar al contenido principal'                                         => 'Skip to main content',
		'Inicio'                                                                => 'Home',
		'Navegación principal'                                                  => 'Primary navigation',
		'Nosotros'                                                              => 'About Us',
		'Líneas de Acción'                                                      => 'Action Areas',
		'Línea de Acción'                                                       => 'Action Area',
		'Líneas de Acción (8)'                                                  => 'Action Areas (8)',
		'Ocho Líneas de Acción'                                                 => 'Eight Action Areas',
		'Ocho líneas de acción'                                                 => 'Eight action areas',
		'Proyectos'                                                             => 'Projects',
		'Biblioteca'                                                            => 'Library',
		'Biblioteca y Libros'                                                   => 'Library & Books',
		'Biblioteca y libros'                                                   => 'Library & books',
		'Transparencia'                                                         => 'Transparency',
		'Noticias'                                                              => 'News',
		'Noticias y Crónicas'                                                   => 'News & Field Notes',
		'Contacto'                                                              => 'Contact',
		'Donar'                                                                 => 'Donate',
		'Cómo apoyar'                                                           => 'How to Support',
		'Cómo apoyar / Donar'                                                   => 'How to Support / Donate',
		'Cómo apoyar y donar'                                                   => 'How to Support & Donate',
		'Selector de idioma'                                                    => 'Language switcher',
		'Abrir menú de navegación'                                              => 'Open navigation menu',
		'Menú de navegación móvil'                                              => 'Mobile navigation menu',
		'Cerrar menú'                                                           => 'Close menu',
		'Ruta de navegación'                                                    => 'Breadcrumb',
		'No completar'                                                          => 'Leave blank',

		// Pie de página y modal de donación
		'Redes sociales oficiales'                                              => 'Official social media',
		'Participa'                                                             => 'Get Involved',
		'Catálogo de proyectos'                                                 => 'Project Catalog',
		'Apadrinamiento NNA'                                                    => 'Child Sponsorship',
		'Contacto y Legal'                                                      => 'Contact & Legal',
		'Correo institucional configurable en WordPress'                        => 'Official email configurable in WordPress',
		'Formulario de contacto y alianzas'                                     => 'Contact & partnerships form',
		'Privacidad, LOPDP y Salvaguarda NNA'                                   => 'Privacy, Data Protection & Child Safeguarding',
		'Apoya a Asociación Impacto Positivo'                                   => 'Support Asociación Impacto Positivo',
		'Apoyar a Impacto Positivo'                                             => 'Support Impacto Positivo',
		'Donación general'                                                      => 'General donation',
		'Cerrar ventana de donación'                                            => 'Close donation dialog',
		'Destino de tu aporte'                                                  => 'Donation designation',
		'Donación general a la organización'                                    => 'General organizational support',
		'Donación a una línea de acción'                                        => 'Support a specific action area',
		'Donación a un proyecto o campaña'                                      => 'Support a specific project or campaign',
		'Programa de apadrinamiento NNA'                                        => 'Child sponsorship program',
		'Selecciona o ingresa un monto (USD)'                                   => 'Select or enter an amount (USD)',
		'Otro monto en USD'                                                     => 'Custom amount in USD',
		'Otro'                                                                  => 'Other',
		'Aporte único'                                                          => 'One-time gift',
		'Aporte mensual'                                                        => 'Monthly gift',
		'Nombre completo'                                                       => 'Full name',
		'Correo electrónico (para confirmación y seguimiento)'                  => 'Email address (for confirmation and updates)',
		'Medio de aporte'                                                       => 'Payment method',
		'Transferencia bancaria (Ecuador)'                                      => 'Bank transfer (Ecuador)',
		'Pasarela local Ecuador (configurable por la ONG)'                      => 'Local Ecuador payment gateway (configurable by the NGO)',
		'Pasarela internacional (donantes del exterior)'                        => 'International payment gateway (donors abroad)',
		'Información sobre transferencias y costos:'                            => 'Bank transfer and processing fee notice:',
		'Registrar y continuar con mi aporte'                                   => 'Register and continue with my donation',

		// Mensajes JS y AJAX
		'Registrando solicitud…'                                                => 'Submitting request…',
		'Enviar mensaje'                                                        => 'Send message',
		'No se pudo conectar con el servidor. Intenta nuevamente.'              => 'Unable to reach the server. Please try again.',
		'Continuar en pasarela de pago'                                         => 'Continue to payment gateway',
		'Solicitud rechazada.'                                                  => 'Request rejected.',
		'Por favor ingresa tu nombre completo y un correo electrónico válido.'  => 'Please enter your full name and a valid email address.',
		'Ingresa un monto válido entre $1 y $100,000 USD.'                      => 'Please enter a valid amount between $1 and $100,000 USD.',
		'No pudimos registrar tu solicitud en este momento. Intenta nuevamente más tarde.' => 'We could not record your request right now. Please try again later.',
		'Tu intención de aporte quedó registrada. Ahora puedes continuar en la pasarela segura configurada.' => 'Your donation pledge has been recorded. You may now proceed to the configured payment gateway.',
		'Tu intención de aporte quedó registrada correctamente. Sigue las instrucciones de transferencia bancaria o aguarda la confirmación de nuestro equipo cuando la pasarela en línea sea activada.' => 'Your donation pledge has been recorded. Please follow the bank transfer instructions or wait for confirmation from our team once online payment is enabled.',
		'Completa tu nombre, un correo válido y un mensaje de al menos 10 caracteres.' => 'Please enter your name, a valid email, and a message of at least 10 characters.',
		'Gracias por escribirnos. Tu mensaje ha sido recibido por el equipo de Asociación Impacto Positivo.' => 'Thank you for reaching out. Your message has been received by the Asociación Impacto Positivo team.',

		// Portada (front-page.php)
		'Explorar proyectos'                                                    => 'Explore projects',
		'Líneas de acción orientativas'                                         => 'Guiding action areas',
		'Aportes desde Ecuador y el exterior'                                   => 'Donations from Ecuador and abroad',
		'Abierta'                                                               => 'Open',
		'Rendición de cuentas y biblioteca'                                     => 'Accountability and open library',
		'Trabajo colaborativo comunitario en Ecuador — Asociación Impacto Positivo' => 'Community collaborative work in Ecuador — Asociación Impacto Positivo',
		'Marco de trabajo orientativo'                                          => 'Guiding framework',
		'Explorar catálogo filtrable →'                                         => 'Explore filterable catalog →',
		'Ver iniciativas →'                                                     => 'Explore initiatives →',
		'Acción en territorio'                                                  => 'Field initiatives',
		'Proyectos destacados'                                                  => 'Featured projects',
		'Ver catálogo completo con filtros →'                                   => 'View full filterable catalog →',
		'Avance de recaudación'                                                 => 'Fundraising progress',
		'Avance demostrativo de recaudación'                                    => 'Sample fundraising progress',
		'Apoyar este proyecto'                                                  => 'Support this project',
		'Ver ficha del proyecto'                                                => 'View project details',
		'Ver ficha del proyecto →'                                              => 'View project details →',
		'Explorar catálogo de proyectos'                                        => 'Explore project catalog',
		'Explorar proyectos →'                                                  => 'Explore projects →',
		'Transparencia y rendición de cuentas'                                  => 'Transparency & accountability',
		'Cómo funciona tu apoyo en Impacto Positivo'                            => 'How your support works at Impacto Positivo',
		'Ir al portal de Transparencia →'                                       => 'Go to Transparency portal →',
		'Programa de Apadrinamiento NNA'                                        => 'Child Sponsorship Program',
		'Acompañamiento integral con estricta salvaguarda de identidad'         => 'Comprehensive support with strict identity safeguarding',
		'El programa de apadrinamiento prioriza la protección de datos y la dignidad de niños, niñas y adolescentes: no se publican datos sensibles ni perfiles identificables. Este bloque puede activarse u ocultarse desde el panel de WordPress.' => 'Our sponsorship program prioritizes child data protection and dignity: no sensitive details or identifiable profiles are ever published. This section can be enabled or hidden from WordPress.',
		'Conocer el programa y criterios de salvaguarda'                        => 'Learn about the program & safeguarding standards',
		'Compromiso de protección NNA'                                          => 'Child Safeguarding Commitment',
		'Utilizamos códigos o alias protegidos, reportes periódicos de avance programático y cumplimiento de la Ley Orgánica de Protección de Datos Personales del Ecuador (LOPDP).' => 'We use protected codes or aliases, regular programmatic updates, and adhere to Ecuador’s Organic Law on Personal Data Protection (LOPDP).',
		'Bitácora y novedades'                                                  => 'Field notes & updates',
		'Noticias y crónicas desde el territorio'                               => 'News and stories from the field',
		'Ver todas las publicaciones →'                                         => 'View all articles →',
		'Leer publicación →'                                                    => 'Read article →',
		'Leer publicación completa →'                                           => 'Read full article →',
		'Leer más →'                                                            => 'Read more →',
		'Las noticias y crónicas publicadas en WordPress (Entradas → Añadir nueva) aparecerán aquí automáticamente.' => 'News and field stories published in WordPress (Posts → Add New) will automatically appear here.',
		'Alianzas, voluntariado y aportes'                                      => 'Partnerships, volunteering & giving',
		'Súmate como persona donante, entidad aliada o voluntariado'            => 'Join us as a donor, partner organization, or volunteer',
		'Trabajamos con personas donantes en Ecuador y el exterior, empresas y cooperación internacional.' => 'We collaborate with individual donors in Ecuador and abroad, companies, and international cooperation partners.',
		'Proponer una alianza'                                                  => 'Propose a partnership',

		// Estados y modalidades de proyectos
		'En planificación'                                                      => 'Planning',
		'En recaudación'                                                        => 'Fundraising',
		'En ejecución'                                                          => 'In progress',
		'Ejecutado'                                                             => 'Completed',
		'Pausado'                                                               => 'Paused',
		'Recaudación comunitaria'                                               => 'Community fundraising',
		'Fondos propios'                                                        => 'Own funds',
		'Cooperación externa'                                                   => 'External cooperation',
		'Financiamiento mixto'                                                  => 'Blended funding',
		'Proyecto institucional'                                                => 'Institutional project',

		// Catálogo, ficha de proyecto y taxonomía
		'Portafolio de territorio'                                              => 'Field portfolio',
		'Filtra las iniciativas por cualquiera de las ocho líneas de acción, estado de ejecución o modalidad de financiamiento.' => 'Filter initiatives by any of our eight action areas, implementation status, or funding modality.',
		'Filtrar proyectos'                                                     => 'Filter projects',
		'Línea de acción'                                                       => 'Action area',
		'Todas las líneas (8)'                                                  => 'All action areas (8)',
		'Todas las líneas'                                                      => 'All action areas',
		'Estado'                                                                => 'Status',
		'Estado:'                                                               => 'Status:',
		'Todos los estados'                                                     => 'All statuses',
		'Modalidad'                                                             => 'Modality',
		'Todas las modalidades'                                                 => 'All modalities',
		'Filtrar'                                                               => 'Filter',
		'Limpiar'                                                               => 'Reset',
		'Limpiar filtros'                                                       => 'Clear filters',
		'Ver ficha completa'                                                    => 'View full profile',
		'Paginación de proyectos'                                               => 'Projects pagination',
		'A continuación se muestran proyectos de demostración. En cuanto el equipo publique proyectos reales en WordPress (Proyectos → Añadir nuevo), reemplazarán automáticamente esta muestra.' => 'Sample demonstration projects are displayed below. As soon as real projects are published in WordPress (Projects → Add New), they will automatically replace this sample.',
		'No hay proyectos publicados con la combinación de filtros seleccionada.' => 'No published projects match the selected filter combination.',
		'Mostrar todos los proyectos'                                           => 'Show all projects',
		'Inicio:'                                                               => 'Start:',
		'Cierre:'                                                               => 'End:',
		'Objetivo del proyecto'                                                 => 'Project objective',
		'Avances e hitos registrados'                                           => 'Recorded milestones & progress',
		'Galería fotográfica'                                                   => 'Photo gallery',
		'Informes y documentos asociados'                                       => 'Related reports & documents',
		'Descargar documento PDF'                                               => 'Download PDF document',
		'Descargar'                                                             => 'Download',
		'Resumen de financiamiento y apoyo'                                     => 'Funding & support summary',
		'recaudados de $%1$s (%2$d%%)'                                          => 'raised of $%1$s (%2$d%%)',
		'Restan $%s para alcanzar la meta estimada.'                            => '$%s remaining to reach the estimated goal.',
		'Aportar a este proyecto'                                               => 'Contribute to this project',
		'Fuente / aliado:'                                                      => 'Funding source / partner:',
		'Respaldar esta iniciativa'                                             => 'Support this initiative',
		'Apoyar esta línea de acción'                                           => 'Support this action area',
		'Proyectos vinculados a esta línea'                                     => 'Projects linked to this action area',
		'Abrir en catálogo con filtros →'                                       => 'Open in filterable catalog →',
		'Aún no hay proyectos públicos cargados en %s. Esta categoría es orientativa y se actualizará conforme la organización publique sus iniciativas.' => 'There are no public projects listed under %s yet. This guiding category will update as the organization publishes its initiatives.',
		'Publicaciones y recursos relacionados'                                 => 'Related articles and resources',
		'Aún no hay publicaciones etiquetadas en esta línea de acción.'         => 'No articles have been tagged under this action area yet.',

		// Nosotros y Mapa (page-nosotros.php)
		'Identidad institucional'                                               => 'Institutional identity',
		'Nota de revisión institucional:'                                       => 'Institutional review note:',
		'La misión, visión y valores que se muestran a continuación son borradores editables coherentes con las ocho líneas de acción, pendientes de aprobación formal de la organización desde WordPress → Impacto Positivo.' => 'The mission, vision, and values below are editable drafts aligned with the eight action areas, pending formal approval by the organization in WordPress → Impacto Positivo.',
		'Borrador editable'                                                     => 'Editable draft',
		'Misión (propuesta)'                                                    => 'Mission (draft)',
		'Visión (propuesta)'                                                    => 'Vision (draft)',
		'Principios orientadores (borrador editable)'                           => 'Guiding principles (editable draft)',
		'Valores propuestos'                                                    => 'Proposed values',
		'Presencia en territorio'                                               => 'Territorial presence',
		'Mapa interactivo de proyectos'                                         => 'Interactive project map',
		'Mostrando ubicaciones demostrativas. Al ingresar latitud y longitud en cualquier proyecto en WordPress, el mapa se actualizará automáticamente y enlazará cada marcador a su ficha.' => 'Showing sample locations. When latitude and longitude are added to any project in WordPress, the map updates automatically and links each marker to its project page.',
		'Selecciona cualquier proyecto del listado o haz clic en un marcador del mapa para ver su detalle y acceder a la ficha completa.' => 'Select any project from the list or click a map marker to view details and open the full project profile.',
		'Listado de proyectos georreferenciados'                                => 'List of geolocated projects',
		'Mapa interactivo de proyectos de Asociación Impacto Positivo'          => 'Interactive project map of Asociación Impacto Positivo',

		// Apadrinamiento NNA
		'Programa de acompañamiento y protección'                               => 'Support & safeguarding program',
		'Acompañamiento integral bajo estándares de salvaguarda de la niñez y adolescencia: nunca publicamos nombres completos, ubicaciones precisas ni fotografías identificables.' => 'Comprehensive support under child and adolescent safeguarding standards: we never publish full names, exact locations, or identifiable photographs.',
		'Criterios de privacidad y salvaguarda NNA:'                            => 'Child privacy & safeguarding standards:',
		'Todos los perfiles utilizan códigos o alias protegidos y cuentan con revisión interna conforme a la Ley Orgánica de Protección de Datos Personales (LOPDP). ' => 'All profiles use protected codes or aliases and undergo internal review under Ecuador’s Organic Law on Personal Data Protection (LOPDP). ',
		'Leer borrador de política de salvaguarda →'                            => 'Read draft safeguarding policy →',
		'Acompañamiento activo'                                                 => 'Active sponsorship',
		'Disponible para acompañamiento'                                        => 'Available for sponsorship',
		'Apadrinamiento:'                                                       => 'Sponsorship:',
		'Acompañar ($%d / mes)'                                                 => 'Sponsor ($%d / month)',
		'Iniciar acompañamiento ($%d / mes)'                                    => 'Start sponsorship ($%d / month)',
		'Perfil protegido · Salvaguarda NNA'                                    => 'Protected profile · Child Safeguarding',
		'Aún no se han publicado cupos de acompañamiento desde WordPress (Apadrinamiento NNA → Añadir perfil protegido). También puedes aportar al fondo general de niñez y educación.' => 'No protected sponsorship slots have been published in WordPress yet (Child Sponsorship → Add protected profile). You can also contribute to the general childhood and education fund.',
		'Consultar o aportar al programa'                                       => 'Inquire or support the program',

		// Cómo apoyar / Donar (page-donar.php)
		'Cómo apoyar a Asociación Impacto Positivo'                             => 'How to support Asociación Impacto Positivo',
		'Elige la modalidad de apoyo que mejor se adapte a tu interés: aporte general, una de nuestras ocho líneas de acción, un proyecto o campaña específica, o el programa de acompañamiento NNA.' => 'Choose the giving option that best matches your goals: general support, one of our eight action areas, a specific project or campaign, or the child sponsorship program.',
		'Destinos flexibles'                                                    => 'Flexible giving options',
		'Elige a dónde destinar tu aporte'                                      => 'Choose where to direct your contribution',
		'Fortalece la sostenibilidad operativa y permite asignar recursos donde existen mayores necesidades comunitarias.' => 'Strengthens operational sustainability and allows allocating resources to the highest community needs.',
		'Aportar al fondo general'                                              => 'Give to the general fund',
		'Respalda cualquiera de las ocho líneas de trabajo orientativas de Impacto Positivo.' => 'Support any of Impacto Positivo’s eight guiding action areas.',
		'Aporte a Línea de Acción'                                              => 'Action Area Donation',
		'Elegir línea de acción'                                                => 'Choose an action area',
		'Proyecto o campaña específica'                                         => 'Specific project or campaign',
		'Aporta a una iniciativa concreta en recaudación comunitaria y sigue su avance en la ficha del proyecto.' => 'Support a specific community fundraising initiative and follow its progress on the project page.',
		'Programa de apadrinamiento'                                            => 'Sponsorship program',
		'Acompañamiento mensual bajo estándares estrictos de privacidad y salvaguarda de niños, niñas y adolescentes.' => 'Monthly support under strict privacy and safeguarding standards for children and adolescents.',
		'Ver programa NNA'                                                      => 'View child program',
		'Campañas activas'                                                      => 'Active campaigns',
		'Campañas en curso'                                                     => 'Ongoing campaigns',
		'Apoyar esta campaña'                                                   => 'Support this campaign',
		'Modalidades de colaboración'                                           => 'Ways to partner',
		'Personas donantes, empresas y cooperación internacional'               => 'Individual donors, companies, and international cooperation',
		'Personas donantes (Ecuador y exterior)'                                => 'Individual donors (Ecuador & abroad)',
		'Aportes únicos o recurrentes'                                          => 'One-time or recurring gifts',
		'Transferencia bancaria directa en Ecuador y pasarelas locales o internacionales (en preparación según definición de proveedores de la asociación).' => 'Direct bank transfer in Ecuador and local or international gateways (being configured as the association finalizes providers).',
		'Donación Individual'                                                   => 'Individual Donation',
		'Registrar mi aporte'                                                   => 'Register my donation',
		'Empresas y responsabilidad social'                                     => 'Companies & corporate social responsibility',
		'Alianzas y patrocinio técnico o financiero'                            => 'Technical or financial partnerships & sponsorships',
		'Cofinanciamiento de proyectos, aportes en especie, voluntariado corporativo o respaldo a una de las ocho líneas de acción.' => 'Project co-funding, in-kind contributions, corporate volunteering, or support for one of the eight action areas.',
		'Contactar para alianzas'                                               => 'Contact for partnerships',
		'Cooperación internacional y fundaciones'                               => 'International cooperation & foundations',
		'Subvenciones y proyectos en territorio'                                => 'Grants and field programs',
		'Documentación institucional, informes técnicos y coordinación bilingüe (ES/EN) para convocatorias y acuerdos de cooperación.' => 'Institutional documentation, technical reports, and bilingual (ES/EN) coordination for grants and cooperation agreements.',
		'Solicitar dossier institucional'                                       => 'Request institutional dossier',
		'Transparencia sobre medios de pago y comisiones'                       => 'Transparency on payment methods and fees',
		'Cuenta bancaria institucional:'                                        => 'Institutional bank account:',
		'Estado de pasarelas en línea:'                                         => 'Online payment gateway status:',
		'Local Ecuador: %1$s · Internacional: %2$s'                             => 'Local Ecuador: %1$s · International: %2$s',
		'Pendiente'                                                             => 'Pending',

		// Biblioteca y Libros (page-biblioteca.php)
		'Conocimiento compartido'                                               => 'Shared knowledge',
		'Biblioteca comunitaria y publicaciones'                                => 'Community library and publications',
		'Material bibliográfico abierto en formatos PDF, EPUB y MOBI para comunidades, profesionales del desarrollo y organizaciones aliadas, junto a una sección independiente para libros propios de la asociación.' => 'Open-access reading materials in PDF, EPUB, and MOBI formats for communities, practitioners, and partner organizations, alongside a dedicated section for books published by the association.',
		'Acceso abierto (PDF · EPUB · MOBI)'                                    => 'Open access (PDF · EPUB · MOBI)',
		'Material bibliográfico de libre consulta'                              => 'Open-access bibliographic resources',
		'Buscar y filtrar biblioteca'                                           => 'Search and filter library',
		'Buscar por título o palabra clave'                                     => 'Search by title or keyword',
		'Ej. agroecología, derechos…'                                           => 'E.g. agroecology, rights…',
		'Línea / tema'                                                          => 'Action area / topic',
		'Formato'                                                               => 'Format',
		'Todos (PDF, EPUB, MOBI)'                                               => 'All (PDF, EPUB, MOBI)',
		'Idioma'                                                                => 'Language',
		'Todos'                                                                 => 'All',
		'Bilingüe'                                                              => 'Bilingual',
		'Buscar recursos'                                                       => 'Search resources',
		'Aún no se han cargado materiales en la Biblioteca desde WordPress (Biblioteca y Libros → Añadir recurso). Cada recurso admite enlaces directos a PDF, EPUB y MOBI alojados en WordPress o en almacenamiento externo/CDN.' => 'No resources have been uploaded to the Library in WordPress yet (Library & Books → Add Resource). Each item supports direct links to PDF, EPUB, and MOBI files hosted in WordPress or external storage/CDN.',
		'Fondo editorial propio'                                                => 'In-house publishing',
		'Libros propios de la asociación'                                       => 'Books published by the association',
		'Publicaciones elaboradas por la organización. Las opciones de compra en línea se activan individualmente al configurar las cuentas oficiales de pasarela local (Ecuador) e internacional.' => 'Publications produced by the organization. Online purchase buttons activate individually once official local (Ecuador) and international payment accounts are configured.',
		'Comprar (Ecuador)'                                                     => 'Buy (Ecuador)',
		'Compra internacional'                                                  => 'International purchase',
		'Pasarela de compra pendiente de activación institucional.'             => 'Online checkout pending institutional activation.',
		'Los libros propios publicados con el tipo «Libro propio de la asociación» aparecerán en esta sección separada con su precio, moneda y enlaces de compra cuando la organización active sus pasarelas.' => 'Books published under the «Association Book» type will appear in this dedicated section with price, currency, and checkout links once payment gateways are enabled.',

		// Transparencia (page-transparencia.php)
		'Rendición de cuentas abierta'                                          => 'Open accountability',
		'Transparencia y gobernanza'                                            => 'Transparency and governance',
		'Repositorio organizado por año y categoría para consultar informes anuales, estados financieros, estatutos, auditorías y políticas de salvaguarda.' => 'Repository organized by year and category for annual reports, financial statements, bylaws, audits, and safeguarding policies.',
		'Datos legales y gobernanza:'                                           => 'Legal registration & governance:',
		'Filtrar documentos de transparencia'                                   => 'Filter transparency documents',
		'Año fiscal'                                                            => 'Fiscal year',
		'Ej. 2026'                                                              => 'E.g. 2026',
		'Categoría'                                                             => 'Category',
		'Todas las categorías'                                                  => 'All categories',
		'Filtrar documentos'                                                    => 'Filter documents',
		'Ver todos'                                                             => 'View all',
		'Descargar documento'                                                   => 'Download document',
		'Aún no se han cargado informes descargables. El equipo puede subirlos desde WordPress → Documentos de Transparencia → Añadir informe (admitiendo enlaces de la Biblioteca de Medios o de CDN/almacenamiento externo).' => 'No downloadable reports have been uploaded yet. The team can add them in WordPress → Transparency Documents → Add New (supporting Media Library or external storage/CDN links).',

		// Contacto (page-contacto.php)
		'Canales institucionales'                                               => 'Institutional channels',
		'Contacto, alianzas y voluntariado'                                     => 'Contact, partnerships & volunteering',
		'Escríbenos para consultas generales, propuestas de cooperación, alianzas comunitarias o información sobre donaciones.' => 'Write to us for general inquiries, cooperation proposals, community partnerships, or donation information.',
		'Envíanos un mensaje'                                                   => 'Send us a message',
		'Motivo de contacto'                                                    => 'Inquiry type',
		'Consulta general'                                                      => 'General inquiry',
		'Información sobre donaciones / certificados'                           => 'Donations / receipts information',
		'Alianza empresarial o cooperación internacional'                       => 'Corporate partnership or international cooperation',
		'Voluntariado y profesionales aliados'                                  => 'Volunteering & allied professionals',
		'Organización local / comunidad'                                        => 'Local organization / community',
		'Correo electrónico'                                                    => 'Email address',
		'Organización o institución (opcional)'                                 => 'Organization or institution (optional)',
		'Mensaje'                                                               => 'Message',
		'Datos oficiales'                                                       => 'Official contact details',
		'Ubicación:'                                                            => 'Location:',
		'Dirección:'                                                            => 'Address:',
		'Correo oficial:'                                                       => 'Official email:',
		'[Pendiente de configurar en WordPress → Impacto Positivo]'             => '[Pending configuration in WordPress → Impacto Positivo]',
		'Teléfono:'                                                             => 'Phone:',

		// Privacidad y Salvaguarda (page-privacidad.php)
		'Privacidad y Salvaguarda'                                              => 'Privacy & Safeguarding',
		'Marco legal y protección de derechos'                                  => 'Legal framework & rights protection',
		'Política de Privacidad, Protección de Datos y Salvaguarda NNA'         => 'Privacy, Data Protection & Child Safeguarding Policy',
		'BORRADOR PENDIENTE DE REVISIÓN LEGAL E INSTITUCIONAL:'                 => 'DRAFT PENDING LEGAL AND INSTITUTIONAL REVIEW:',
		'Este texto sirve como estructura base editable desde WordPress. Debe ser validado y completado con los datos legales reales de Asociación Impacto Positivo antes de la publicación definitiva.' => 'This text serves as an editable baseline structure in WordPress. It must be reviewed and completed with Asociación Impacto Positivo’s official legal information prior to final publication.',
		'1. Protección de Datos Personales (LOPDP Ecuador)'                     => '1. Personal Data Protection (Ecuador LOPDP)',
		'Asociación Impacto Positivo [completar RUC y domicilio legal] trata los datos personales proporcionados voluntariamente a través de los formularios de contacto y registro de donaciones conforme a la Ley Orgánica de Protección de Datos Personales del Ecuador (LOPDP).' => 'Asociación Impacto Positivo [complete tax ID/RUC and legal address] processes personal data voluntarily submitted through contact and donation forms in accordance with Ecuador’s Organic Law on Personal Data Protection (LOPDP).',
		'Finalidad:'                                                            => 'Purpose:',
		'responder consultas, gestionar donaciones y enviar reportes de seguimiento cuando la persona titular lo autorice.' => 'responding to inquiries, processing donations, and sending follow-up reports when authorized by the data subject.',
		'Derechos ARCO+:'                                                       => 'Data Subject Rights (ARCO+):',
		'acceso, rectificación, actualización, eliminación, oposición y portabilidad mediante solicitud al correo oficial [configurar correo oficial].' => 'access, rectification, update, deletion, objection, and portability by writing to our official email [configure official email].',
		'Seguridad:'                                                            => 'Security:',
		'no vendemos ni cedemos bases de datos a terceros con fines comerciales.' => 'we never sell or share donor or contact databases with third parties for commercial purposes.',
		'2. Política de Salvaguarda de Niños, Niñas y Adolescentes (NNA)'       => '2. Child and Adolescent Safeguarding Policy',
		'El interés superior del niño, niña y adolescente guía toda comunicación, registro y actividad de Asociación Impacto Positivo:' => 'The best interests of the child guide every communication, record, and activity of Asociación Impacto Positivo:',
		'Prohibición de exposición identificable:'                              => 'Prohibition of identifiable exposure:',
		'en el programa de apadrinamiento y en publicaciones digitales no se difunden apellidos, documentos de identidad, direcciones exactas, centros educativos ni historiales clínicos o familiares sensibles.' => 'neither the sponsorship program nor digital publications disclose surnames, ID numbers, exact addresses, schools, or sensitive medical or family records.',
		'Alias y códigos protegidos:'                                           => 'Protected aliases and codes:',
		'los cupos de acompañamiento se presentan mediante códigos internos y descripciones programáticas generales.' => 'sponsorship slots are presented exclusively through internal codes and general programmatic descriptions.',
		'Consentimiento informado y revocable:'                                 => 'Informed and revocable consent:',
		'todo material audiovisual de territorio requiere consentimiento previo, documentado y revocable de representantes legales y asentimiento del NNA.' => 'all field audiovisual material requires prior, documented, revocable consent from legal guardians and child assent.',
		'Canal de reporte seguro:'                                              => 'Confidential reporting channel:',
		'[definir responsable de salvaguarda y correo/canal confidencial antes del lanzamiento]' => '[designate safeguarding officer and confidential reporting channel prior to launch]',

		// Blog, entradas, búsqueda, índice y 404
		'Bitácora de territorio'                                                => 'Field journal',
		'Noticias, avances y crónicas'                                          => 'News, progress updates & stories',
		'Relatos de trabajo en territorio, aprendizajes comunitarios y actualizaciones de nuestros proyectos.' => 'Field stories, community learnings, and updates from our ongoing projects.',
		'Aún no hay entradas publicadas en la bitácora.'                        => 'No articles have been published in the journal yet.',
		'Impulsa este trabajo'                                                  => 'Support this work',
		'¿Deseas respaldar nuestros proyectos en territorio?'                   => 'Would you like to support our community projects?',
		'No se encontró contenido disponible'                                   => 'No content available',
		'Vuelve al inicio o explora nuestros proyectos y líneas de acción.'     => 'Return to the home page or explore our projects and action areas.',
		'Ir al inicio'                                                          => 'Go to home',
		'Búsqueda'                                                              => 'Search',
		'Resultados para: %s'                                                   => 'Search results for: %s',
		'Abrir contenido →'                                                     => 'Open content →',
		'No se encontraron coincidencias. Prueba con otros términos.'           => 'No matching results found. Please try different keywords.',
		'Error 404'                                                             => 'Error 404',
		'No encontramos la página solicitada'                                   => 'We could not find the requested page',
		'Es posible que el enlace haya cambiado o que el contenido se encuentre en otra sección. Puedes volver al inicio o explorar el catálogo de proyectos.' => 'The link may have changed or the content may have moved. You can return to the home page or browse our project catalog.',
		'Volver al inicio'                                                      => 'Back to home',
		'Ver proyectos'                                                         => 'View projects',
	];
}

/**
 * Traducciones base EN para los valores por defecto del panel Impacto Positivo.
 * Solo actúan cuando el idioma activo es `en` y aún no se ha guardado una traducción
 * personalizada en Idiomas → Traducciones de cadenas.
 */
function ip_core_get_default_options_en() {
	return [
		'org_name'           => 'Asociación Impacto Positivo',
		'org_country'        => 'Ecuador',
		'org_city'           => 'Ecuador (city pending confirmation)',
		'legal_registry'     => '[Pending completion: Tax ID / Ministerial Agreement / Legal Registration]',
		'footer_summary'     => 'Non-profit organization dedicated to fostering participatory social development, community well-being, and sustainability alongside communities in Ecuador. [Editable draft]',
		'hero_kicker'        => 'Asociación Impacto Positivo · Ecuador',
		'hero_title'         => 'We advance community-led initiatives with purpose, closeness, and accountability.',
		'hero_subtitle'      => 'We coordinate participatory projects across eight action areas together with local communities, allied professionals, and donors in Ecuador and abroad. [Editable draft text in WordPress]',
		'hero_cta_primary'   => 'Explore projects',
		'hero_cta_secondary' => 'How to support',
		'step_1_title'       => 'Choose how to contribute',
		'step_1_desc'        => 'Support the association’s general work, a specific action area, an active project, or our child sponsorship program.',
		'step_2_title'       => 'Clear and verifiable process',
		'step_2_desc'        => 'We transparently disclose available donation methods, potential bank or gateway fees, and corresponding receipts.',
		'step_3_title'       => 'Follow-up and accountability',
		'step_3_desc'        => 'We publish implementation progress, field stories, and downloadable reports in our Transparency portal.',
		'nosotros_intro'     => '[Editable draft] Asociación Impacto Positivo works from a participatory, rights-based approach, strengthening local capacities and technical partnerships for comprehensive community well-being.',
		'mision_draft'       => '[DRAFT PENDING APPROVAL] To promote holistic development, inclusion, and resilience for communities in Ecuador through participatory projects in education, health, solidarity economy, environmental sustainability, human rights, community leadership, sports, and gender equality, with ethical and transparent management.',
		'vision_draft'       => '[DRAFT PENDING APPROVAL] To be a benchmark organization recognized for collaborative community work, technical rigor, and open accountability, contributing to fairer, healthier, more diverse, and sustainable territories.',
		'valores_draft'      => "Dignity and Human Rights | We recognize every person as a rights-holder and protagonist of their own development.\nTransparency and Accountability | We communicate clearly about our management, scope, learnings, and stewardship of resources.\nParticipation and Co-responsibility | We build solutions alongside local organizations and community leaders.\nInclusion and Equality | We foster discrimination-free environments that respect diversity and advance gender equality.\nSustainability | We drive lasting processes that care for local livelihoods and ecosystems.",
		'donate_bank_info'   => '[Pending organizational confirmation: Bank name, account type and number, account holder, and confirmation email]',
		'donate_fee_note'    => 'Bank transfers and payment gateways may apply processing or intermediary fees depending on the selected method and country of origin. Exact terms will be confirmed once each provider is active.',
	];
}

/**
 * Registra las cadenas de interfaz en Polylang para que puedan editarse desde el panel.
 */
function ip_core_register_polylang_ui_strings() {
	if ( ! function_exists( 'pll_register_string' ) ) {
		return;
	}
	$strings = ip_core_get_ui_strings();
	foreach ( $strings as $es_text => $en_text ) {
		$key = 'ip_ui_' . substr( md5( $es_text ), 0, 10 );
		pll_register_string( $key, $es_text, 'Impacto Positivo UI', strlen( $es_text ) > 90 );
	}
}
add_action( 'init', 'ip_core_register_polylang_ui_strings', 25 );

/**
 * Traduce una cadena de interfaz respetando Polylang (prioridad #1)
 * con respaldo automático al diccionario EN (prioridad #2) y gettext nativo (prioridad #3).
 *
 * @param string      $es_text Cadena original en español.
 * @param string|null $lang    Opcional: forzar idioma ('es' o 'en'), útil en llamadas AJAX.
 * @return string
 */
function ip_core_translate( $es_text, $lang = null ) {
	if ( ! is_string( $es_text ) || '' === $es_text ) {
		return (string) $es_text;
	}

	$active_lang = $lang ? sanitize_key( $lang ) : ip_core_current_lang();

	// 1. Si Polylang está activo, consultar primero la traducción editable en Polylang.
	if ( $lang && function_exists( 'pll_translate_string' ) ) {
		$translated = pll_translate_string( $es_text, $active_lang );
		if ( is_string( $translated ) && '' !== $translated && $translated !== $es_text ) {
			return $translated;
		}
	} elseif ( function_exists( 'pll__' ) ) {
		$translated = pll__( $es_text );
		if ( is_string( $translated ) && '' !== $translated && $translated !== $es_text ) {
			return $translated;
		}
	}

	// 2. Si el idioma activo es inglés y Polylang aún no tiene traducción personalizada, usar diccionario base EN.
	if ( 'en' === $active_lang ) {
		static $ui_map = null;
		if ( null === $ui_map ) {
			$ui_map = ip_core_get_ui_strings();
		}
		if ( isset( $ui_map[ $es_text ] ) ) {
			return $ui_map[ $es_text ];
		}
	}

	// 3. Respaldo nativo de WordPress gettext.
	return __( $es_text, 'impactopositivo' );
}
