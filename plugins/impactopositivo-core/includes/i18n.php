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
 * Diccionario maestro ES → EN para interfaz, formularios y mensajes AJAX.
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
		'Formulario de contacto y alianzas'                                     => 'Contact & partnerships form',
		'Privacidad, LOPDP y Salvaguarda NNA'                                   => 'Privacy, Data Protection & Child Safeguarding',
		'Apoya a Asociación Impacto Positivo'                                   => 'Support Asociación Impacto Positivo',
		'Apoyar a Impacto Positivo'                                             => 'Support Impacto Positivo',
		'Donación general'                                                      => 'General donation',
		'Cerrar ventana de donación'                                            => 'Close donation dialog',
		'Destino de tu aporte'                                                  => 'Donation designation',
		'Especificar destino'                                                   => 'Select specific designation',
		'Selecciona una línea de acción'                                        => 'Select an action area',
		'Selecciona un proyecto o campaña'                                      => 'Select a project or campaign',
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
		'País (opcional)'                                                       => 'Country (optional)',
		'Ej. Ecuador'                                                           => 'E.g. Ecuador',
		'Medio de aporte'                                                       => 'Payment method',
		'Transferencia bancaria (Ecuador)'                                      => 'Bank transfer (Ecuador)',
		'Transferencia bancaria internacional (SWIFT)'                          => 'International bank transfer (SWIFT)',
		'Pago en línea (Ecuador)'                                               => 'Online payment (Ecuador)',
		'Pago en línea Ecuador (%s)'                                            => 'Online payment Ecuador (%s)',
		'Pago en línea internacional'                                           => 'International online payment',
		'Pago en línea internacional (%s)'                                      => 'International online payment (%s)',
		'Datos para transferencia bancaria:'                                    => 'Bank transfer details:',
		'Autorizo el tratamiento de mis datos para gestionar este aporte conforme a la' => 'I authorize the processing of my data to manage this contribution in accordance with the',
		'Política de Privacidad (LOPDP)'                                        => 'Privacy Policy (LOPDP)',
		'Deseo recibir informes periódicos de impacto y novedades de la asociación (opcional).' => 'I would like to receive periodic impact reports and updates from the association (optional).',
		'Registrar y continuar con mi aporte'                                   => 'Register and continue with my donation',
		'Código de referencia'                                                  => 'Reference code',
		'Copiar código'                                                         => 'Copy code',
		'Copiar datos bancarios'                                                => 'Copy bank details',
		'Copiado'                                                               => 'Copied',
		'Enviar comprobante por WhatsApp'                                       => 'Send receipt via WhatsApp',

		// Mensajes JS y AJAX
		'Registrando solicitud…'                                                => 'Submitting request…',
		'Enviar mensaje'                                                        => 'Send message',
		'No se pudo conectar con el servidor. Intenta nuevamente.'              => 'Unable to reach the server. Please try again.',
		'Continuar en pasarela de pago'                                         => 'Continue to payment gateway',
		'Solicitud rechazada.'                                                  => 'Request rejected.',
		'Has realizado varias solicitudes en pocos minutos. Por favor intenta nuevamente más tarde.' => 'Too many requests in a short period. Please try again later.',
		'No pudimos completar la verificación de seguridad. Intenta nuevamente.' => 'We could not complete the security verification. Please try again.',
		'Por favor confirma tu consentimiento de privacidad para continuar.'    => 'Please confirm your privacy consent to continue.',
		'Por favor confirma tu consentimiento de privacidad para registrar tu aporte.' => 'Please confirm your privacy consent to register your contribution.',
		'Por favor confirma tu consentimiento de privacidad para enviar tu mensaje.' => 'Please confirm your privacy consent to send your message.',
		'Por favor ingresa tu nombre completo y un correo electrónico válido.'  => 'Please enter your full name and a valid email address.',
		'Ingresa un monto válido entre $1 y $100,000 USD.'                      => 'Please enter a valid amount between $1 and $100,000 USD.',
		'No pudimos registrar tu solicitud en este momento. Intenta nuevamente más tarde.' => 'We could not record your request right now. Please try again later.',
		'Tu aporte quedó registrado con código de referencia. Ahora puedes continuar en el enlace seguro de pago.' => 'Your contribution has been registered with a reference code. You may now proceed to the secure payment link.',
		'Tu aporte quedó registrado correctamente. Enviamos el resumen y tu código de referencia a tu correo electrónico.' => 'Your contribution has been registered. We sent a summary and your reference code to your email address.',
		'Completa tu nombre, un correo válido y un mensaje de al menos 10 caracteres.' => 'Please enter your name, a valid email, and a message of at least 10 characters.',
		'Gracias por escribirnos. Tu mensaje ha sido recibido por el equipo de Asociación Impacto Positivo.' => 'Thank you for reaching out. Your message has been received by the Asociación Impacto Positivo team.',

		// Portada (front-page.php)
		'Explorar proyectos'                                                    => 'Explore projects',
		'Líneas de acción orientativas'                                         => 'Guiding action areas',
		'Aportes desde Ecuador y el exterior'                                   => 'Donations from Ecuador and abroad',
		'Abierta'                                                               => 'Open',
		'Rendición de cuentas y biblioteca'                                     => 'Accountability and open library',
		'Trabajo colaborativo comunitario en Ecuador — Asociación Impacto Positivo' => 'Community collaborative work in Ecuador — Asociación Impacto Positivo',
		'Impacto verificado en territorio'                                      => 'Verified impact in the field',
		'Resultados que respaldan nuestra labor'                                => 'Results that back our work',
		'Ver informes y rendición de cuentas →'                                 => 'View reports & accountability →',
		'Marco de trabajo orientativo'                                          => 'Guiding framework',
		'Explorar catálogo filtrable →'                                         => 'Explore filterable catalog →',
		'Ver iniciativas →'                                                     => 'Explore initiatives →',
		'Acción en territorio'                                                  => 'Field initiatives',
		'Proyectos destacados'                                                  => 'Featured projects',
		'Ver catálogo completo con filtros →'                                   => 'View full filterable catalog →',
		'Avance de recaudación'                                                 => 'Fundraising progress',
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
		'El programa de apadrinamiento prioriza la protección de datos y la dignidad de niños, niñas y adolescentes: no se publican datos sensibles ni perfiles identificables.' => 'Our sponsorship program prioritizes child data protection and dignity: no sensitive details or identifiable profiles are ever published.',
		'Conocer el programa y criterios de salvaguarda'                        => 'Learn about the program & safeguarding standards',
		'Compromiso de protección NNA'                                          => 'Child Safeguarding Commitment',
		'Utilizamos códigos o alias protegidos, reportes periódicos de avance programático y cumplimiento de la Ley Orgánica de Protección de Datos Personales del Ecuador (LOPDP).' => 'We use protected codes or aliases, regular programmatic updates, and adhere to Ecuador’s Organic Law on Personal Data Protection (LOPDP).',
		'Red de colaboración'                                                   => 'Collaboration network',
		'Organizaciones aliadas y cooperación'                                  => 'Partner organizations & cooperation',
		'Proponer una alianza →'                                                => 'Propose a partnership →',
		'Bitácora y novedades'                                                  => 'Field notes & updates',
		'Noticias y crónicas desde el territorio'                               => 'News and stories from the field',
		'Ver todas las publicaciones →'                                         => 'View all articles →',
		'Leer publicación →'                                                    => 'Read article →',
		'Leer publicación completa →'                                           => 'Read full article →',
		'Leer más →'                                                            => 'Read more →',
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

		// Catálogo, ficha de proyecto, ODS, compartir y taxonomía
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
		'No hay proyectos publicados con la combinación de filtros seleccionada.' => 'No published projects match the selected filter combination.',
		'Mostrar todos los proyectos'                                           => 'Show all projects',
		'Inicio:'                                                               => 'Start:',
		'Cierre:'                                                               => 'End:',
		'Cierre: %s'                                                            => 'Closes: %s',
		'Objetivo del proyecto'                                                 => 'Project objective',
		'Objetivos de Desarrollo Sostenible (Agenda 2030)'                      => 'Sustainable Development Goals (2030 Agenda)',
		'Indicadores verificables de resultado'                                 => 'Verifiable outcome indicators',
		'Ejecución directa en territorio'                                       => 'Direct field implementation',
		'Descargar nota conceptual (PDF)'                                       => 'Download concept note (PDF)',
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
		'Proponer una alianza en esta línea'                                    => 'Propose a partnership in this area',
		'Proyectos vinculados a esta línea'                                     => 'Projects linked to this action area',
		'Abrir en catálogo con filtros →'                                       => 'Open in filterable catalog →',
		'Actualmente estamos estructurando nuevas iniciativas en %s. Puedes respaldar el fondo de esta línea o proponer un proyecto conjunto con tu organización.' => 'We are currently structuring new initiatives in %s. You can support this action area’s fund or propose a joint project with your organization.',
		'Publicaciones y recursos relacionados'                                 => 'Related articles and resources',
		'Compartir esta iniciativa'                                             => 'Share this initiative',
		'Compartir:'                                                            => 'Share:',
		'Correo'                                                                => 'Email',
		'Copiar enlace'                                                         => 'Copy link',
		'Enlace copiado'                                                        => 'Link copied',

		// Campañas (single-campana.php)
		'Campaña de recaudación activa'                                         => 'Active fundraising campaign',
		'Campaña finalizada'                                                    => 'Completed campaign',
		'¿Qué logra tu aporte en esta campaña?'                                 => 'What your gift makes possible in this campaign',
		'Respalda esta causa'                                                   => 'Back this cause',
		'Selecciona un monto sugerido (USD):'                                   => 'Choose a suggested amount (USD):',
		'Hacerlo aporte mensual'                                                => 'Make it a monthly gift',
		'Esta campaña ha concluido su etapa de recaudación. Agradecemos a todas las personas y organizaciones que la hicieron posible.' => 'This campaign has completed its fundraising phase. We thank every individual and organization who made it possible.',
		'Ver otras formas de apoyar'                                            => 'Explore other ways to support',
		'Al registrar tu aporte recibirás un código de referencia único y confirmación por correo electrónico.' => 'Upon registering your gift, you will receive a unique reference code and email confirmation.',
		'Ver detalle'                                                           => 'View details',

		// Nosotros, Gobernanza y Mapa (page-nosotros.php)
		'Identidad institucional'                                               => 'Institutional identity',
		'Misión'                                                                => 'Mission',
		'Visión'                                                                => 'Vision',
		'Principios orientadores'                                               => 'Guiding principles',
		'Nuestros valores'                                                      => 'Our values',
		'Gobernanza y liderazgo'                                                => 'Governance & leadership',
		'Quiénes integran Asociación Impacto Positivo'                          => 'People behind Asociación Impacto Positivo',
		'Directorio'                                                            => 'Board of Directors',
		'Equipo técnico y operativo'                                            => 'Technical & operations team',
		'Consejo asesor'                                                        => 'Advisory Council',
		'Ver perfil profesional →'                                              => 'View professional profile →',
		'Presencia en territorio'                                               => 'Territorial presence',
		'Mapa interactivo de proyectos'                                         => 'Interactive project map',
		'Selecciona cualquier proyecto del listado o haz clic en un marcador del mapa para ver su detalle y acceder a la ficha completa.' => 'Select any project from the list or click a map marker to view details and open the full project profile.',
		'Listado de proyectos georreferenciados'                                => 'List of geolocated projects',
		'Mapa interactivo de proyectos de Asociación Impacto Positivo'          => 'Interactive project map of Asociación Impacto Positivo',

		// Apadrinamiento NNA
		'Programa de acompañamiento y protección'                               => 'Support & safeguarding program',
		'Acompañamiento integral bajo estándares de salvaguarda de la niñez y adolescencia: nunca publicamos nombres completos, ubicaciones precisas ni fotografías identificables.' => 'Comprehensive support under child and adolescent safeguarding standards: we never publish full names, exact locations, or identifiable photographs.',
		'Criterios de privacidad y salvaguarda NNA:'                            => 'Child privacy & safeguarding standards:',
		'Todos los perfiles utilizan códigos o alias protegidos y cuentan con revisión interna conforme a la Ley Orgánica de Protección de Datos Personales (LOPDP).' => 'All profiles use protected codes or aliases and undergo internal review under Ecuador’s Organic Law on Personal Data Protection (LOPDP).',
		'Leer política de salvaguarda NNA →'                                    => 'Read child safeguarding policy →',
		'Acompañamiento activo'                                                 => 'Active sponsorship',
		'Disponible para acompañamiento'                                        => 'Available for sponsorship',
		'Apadrinamiento:'                                                       => 'Sponsorship:',
		'Acompañar ($%d / mes)'                                                 => 'Sponsor ($%d / month)',
		'Iniciar acompañamiento ($%d / mes)'                                    => 'Start sponsorship ($%d / month)',
		'Perfil protegido · Salvaguarda NNA'                                    => 'Protected profile · Child Safeguarding',
		'Este cupo cuenta actualmente con acompañamiento activo.'               => 'This slot currently has active sponsorship support.',
		'Este perfil cumple los estándares internos de protección de datos y salvaguarda infantil.' => 'This profile meets our internal data protection and child safeguarding standards.',
		'Actualmente los cupos de acompañamiento se coordinan directamente con nuestro equipo técnico. También puedes respaldar el fondo general de niñez y educación.' => 'Sponsorship slots are currently coordinated directly with our technical team. You can also support the general childhood and education fund.',
		'Consultar o aportar al programa'                                       => 'Inquire or support the program',
		'Proceso transparente y seguro'                                         => 'Transparent and secure process',
		'Cómo funciona el acompañamiento mensual'                               => 'How monthly sponsorship works',
		'Eliges un cupo protegido'                                              => 'Choose a protected slot',
		'Seleccionas un código protegido o el fondo general de acompañamiento escolar y comunitario.' => 'Select a protected code or the general educational and community support fund.',
		'Confirmación y referencia'                                             => 'Confirmation & reference',
		'Recibes un código de seguimiento único y el detalle transparente de cómo se canaliza el aporte.' => 'You receive a unique tracking reference code and clear details on how your gift is channeled.',
		'Acompañamiento en territorio'                                          => 'Field support',
		'Los recursos fortalecen insumos escolares, acompañamiento educativo y actividades comunitarias seguras.' => 'Resources fund school supplies, educational support, and safe community activities.',
		'Reportes periódicos'                                                   => 'Periodic reports',
		'Compartimos informes programáticos de avance resguardando siempre la identidad y privacidad del NNA.' => 'We share programmatic progress updates while strictly safeguarding the child’s identity and privacy.',
		'Preguntas frecuentes'                                                  => 'Frequently asked questions',
		'Dudas habituales sobre el apadrinamiento'                              => 'Common questions about sponsorship',
		'¿Por qué no se muestran fotografías ni nombres completos?'             => 'Why are photos and full names not displayed?',
		'Por principio ético y en cumplimiento de la LOPDP del Ecuador, protegemos la dignidad, seguridad e identidad de niñas, niños y adolescentes evitando cualquier exposición pública identificable.' => 'Out of ethical commitment and compliance with Ecuador’s LOPDP, we protect the dignity, safety, and identity of children and adolescents by avoiding any identifiable public exposure.',
		'¿Cómo sé que mi aporte mensual llega al programa?'                     => 'How do I know my monthly gift reaches the program?',
		'Cada aporte recibe un código de referencia y se integra en los reportes programáticos y balances publicados en nuestra sección de Transparencia.' => 'Every gift receives a reference code and is accounted for in the programmatic reports and financial summaries published in our Transparency section.',
		'¿Puedo modificar o cancelar mi acompañamiento cuando lo necesite?'     => 'Can I adjust or cancel my sponsorship whenever I need to?',
		'Sí. Puedes pausar, ajustar el monto o dar de baja tu compromiso mensual en cualquier momento escribiendo a nuestro canal oficial.' => 'Yes. You can pause, adjust the amount, or end your monthly commitment at any time by writing to our official channel.',

		// Cómo apoyar / Donar y Cooperación (page-donar.php)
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
		'Aportes mediante transferencia bancaria y canales seguros habilitados, con comprobante y código de seguimiento.' => 'Contributions via bank transfer and enabled secure channels, complete with receipt and reference code.',
		'Donación Individual'                                                   => 'Individual Donation',
		'Registrar mi aporte'                                                   => 'Register my donation',
		'Empresas y responsabilidad social'                                     => 'Companies & corporate social responsibility',
		'Alianzas y patrocinio técnico o financiero'                            => 'Technical or financial partnerships & sponsorships',
		'Cofinanciamiento de proyectos, aportes en especie, voluntariado corporativo o respaldo a una de las ocho líneas de acción.' => 'Project co-funding, in-kind contributions, corporate volunteering, or support for one of the eight action areas.',
		'Contactar para alianzas'                                               => 'Contact for partnerships',
		'Cooperación internacional y fundaciones'                               => 'International cooperation & foundations',
		'Subvenciones y proyectos en territorio'                                => 'Grants and field programs',
		'Documentación institucional, informes técnicos y coordinación bilingüe (ES/EN) para convocatorias y acuerdos de cooperación.' => 'Institutional documentation, technical reports, and bilingual (ES/EN) coordination for grants and cooperation agreements.',
		'Descargar dossier institucional (PDF)'                                 => 'Download institutional profile (PDF)',
		'Solicitar dossier institucional'                                       => 'Request institutional dossier',
		'Transparencia sobre medios de pago y comisiones'                       => 'Transparency on payment methods and fees',
		'Cuenta bancaria institucional:'                                        => 'Institutional bank account:',
		'Canales en línea habilitados:'                                         => 'Enabled online channels:',
		'Cooperación internacional, embajadas y fundaciones'                    => 'International cooperation, embassies & foundations',
		'Información institucional y debida diligencia'                         => 'Institutional profile & due diligence',
		'Ver repositorio de Transparencia →'                                    => 'View Transparency repository →',
		'Dossier institucional (PDF)'                                           => 'Institutional Profile (PDF)',
		'Perfil organizacional, líneas de acción, capacidad técnica y marco de gobernanza para evaluadores y aliados.' => 'Organizational profile, action areas, technical capacity, and governance framework for evaluators and partners.',
		'Dossier en Español (PDF)'                                              => 'Institutional Profile — Spanish (PDF)',
		'Institutional Profile (EN PDF)'                                        => 'Institutional Profile (EN PDF)',
		'Transferencias internacionales y patrocinio fiscal'                    => 'International wire transfers & fiscal sponsorship',
		'Identificación jurídica y contacto directo'                            => 'Legal registration & direct contact',
		'RUC:'                                                                  => 'Tax ID (RUC):',
		'Registro legal:'                                                       => 'Legal registration:',
		'Mesa de cooperación:'                                                  => 'Cooperation desk:',

		// Biblioteca y Libros (page-biblioteca.php)
		'Conocimiento compartido'                                               => 'Shared knowledge',
		'Biblioteca comunitaria y publicaciones'                                => 'Community library and publications',
		'Guías prácticas, manuales y recursos de acceso abierto para comunidades, equipos técnicos y organizaciones aliadas.' => 'Practical guides, manuals, and open-access resources for communities, technical teams, and partner organizations.',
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
		'Próximamente compartiremos guías, manuales y materiales de acceso abierto en esta sección.' => 'We will soon share guides, manuals, and open-access resources in this section.',
		'Fondo editorial propio'                                                => 'In-house publishing',
		'Libros propios de la asociación'                                       => 'Books published by the association',
		'Publicaciones y libros elaborados por Asociación Impacto Positivo.'    => 'Publications and books produced by Asociación Impacto Positivo.',
		'Comprar (Ecuador)'                                                     => 'Buy (Ecuador)',
		'Compra internacional'                                                  => 'International purchase',
		'Disponible mediante consulta directa con la asociación.'               => 'Available upon direct inquiry with the association.',

		// Transparencia (page-transparencia.php)
		'Rendición de cuentas abierta'                                          => 'Open accountability',
		'Transparencia y gobernanza'                                            => 'Transparency and governance',
		'Repositorio organizado por año y categoría para consultar informes anuales, estados financieros, estatutos, auditorías y políticas de salvaguarda.' => 'Repository organized by year and category for annual reports, financial statements, bylaws, audits, and safeguarding policies.',
		'Identidad jurídica y cumplimiento'                                     => 'Legal identity & compliance',
		'Datos legales y gobernanza'                                            => 'Legal registration & governance',
		'RUC institucional'                                                     => 'Institutional Tax ID (RUC)',
		'Acuerdo Ministerial / SUIOS'                                           => 'Ministerial Agreement / SUIOS Registry',
		'Registro legal'                                                        => 'Legal registration',
		'Año de constitución'                                                   => 'Year founded',
		'Representación legal'                                                  => 'Legal representation',
		'Filtrar documentos de transparencia'                                   => 'Filter transparency documents',
		'Año fiscal'                                                            => 'Fiscal year',
		'Ej. 2026'                                                              => 'E.g. 2026',
		'Categoría'                                                             => 'Category',
		'Todas las categorías'                                                  => 'All categories',
		'Filtrar documentos'                                                    => 'Filter documents',
		'Ver todos'                                                             => 'View all',
		'Descargar documento'                                                   => 'Download document',
		'Los informes anuales y documentos de rendición de cuentas estarán disponibles en esta sección próximamente.' => 'Annual reports and accountability documents will be available in this section soon.',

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
		'Autorizo el tratamiento de mis datos para responder esta consulta conforme a la' => 'I authorize the processing of my data to respond to this inquiry in accordance with the',
		'Datos oficiales'                                                       => 'Official contact details',
		'Ubicación:'                                                            => 'Location:',
		'Dirección:'                                                            => 'Address:',
		'Correo oficial:'                                                       => 'Official email:',
		'Cooperación y alianzas:'                                               => 'Cooperation & partnerships:',
		'Teléfono:'                                                             => 'Phone:',

		// Privacidad y Salvaguarda (page-privacidad.php)
		'Privacidad y Salvaguarda'                                              => 'Privacy & Safeguarding',
		'Marco legal y protección de derechos'                                  => 'Legal framework & rights protection',
		'Política de Privacidad, Protección de Datos y Salvaguarda NNA'         => 'Privacy, Data Protection & Child Safeguarding Policy',
		'1. Protección de Datos Personales (LOPDP Ecuador)'                     => '1. Personal Data Protection (Ecuador LOPDP)',
		'%1$s%2$s trata los datos personales proporcionados voluntariamente a través de los formularios de contacto y registro de aportes conforme a la Ley Orgánica de Protección de Datos Personales del Ecuador (LOPDP).' => '%1$s%2$s processes personal data voluntarily provided through contact and contribution forms in accordance with Ecuador’s Organic Law on Personal Data Protection (LOPDP).',
		'Finalidad:'                                                            => 'Purpose:',
		'responder consultas, gestionar donaciones y enviar reportes de seguimiento cuando la persona titular lo autorice.' => 'responding to inquiries, processing donations, and sending follow-up reports when authorized by the data subject.',
		'Derechos ARCO+:'                                                       => 'Data Subject Rights (ARCO+):',
		'puedes ejercer tus derechos de acceso, rectificación, actualización, eliminación, oposición y portabilidad comunicándote con nuestro equipo a través de' => 'you may exercise your rights of access, rectification, update, deletion, objection, and portability by contacting our team via',
		'nuestro canal oficial de contacto'                                     => 'our official contact channel',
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
		'Canal de reporte confidencial:'                                        => 'Confidential reporting channel:',
		'cualquier alerta o consulta sobre salvaguarda puede dirigirse de manera confidencial a' => 'any safeguarding alert or inquiry may be directed confidentially to',
		'cualquier alerta o consulta sobre salvaguarda puede dirigirse de manera confidencial a través de' => 'any safeguarding alert or inquiry may be directed confidentially through',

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
		'org_city'           => 'Ecuador',
		'legal_registry'     => '',
		'footer_summary'     => 'Non-profit organization dedicated to fostering participatory social development, community well-being, and sustainability alongside communities in Ecuador.',
		'hero_kicker'        => 'Asociación Impacto Positivo · Ecuador',
		'hero_title'         => 'We advance community-led initiatives with purpose, closeness, and accountability.',
		'hero_subtitle'      => 'We coordinate participatory projects across eight action areas together with local communities, allied professionals, and donors in Ecuador and abroad.',
		'hero_cta_primary'   => 'Explore projects',
		'hero_cta_secondary' => 'How to support',
		'step_1_title'       => 'Choose how to contribute',
		'step_1_desc'        => 'Support the association’s general work, a specific action area, an active project, or our child sponsorship program.',
		'step_2_title'       => 'Clear and verifiable process',
		'step_2_desc'        => 'We transparently disclose available donation methods, potential bank or processing fees, and corresponding receipts.',
		'step_3_title'       => 'Follow-up and accountability',
		'step_3_desc'        => 'We publish implementation progress, field stories, and downloadable reports in our Transparency portal.',
		'nosotros_intro'     => 'Asociación Impacto Positivo works from a participatory, rights-based approach, strengthening local capacities and technical partnerships for comprehensive community well-being.',
		'mision_draft'       => 'To promote holistic development, inclusion, and resilience for communities in Ecuador through participatory projects in education, health, solidarity economy, environmental sustainability, human rights, community leadership, sports, and gender equality, with ethical and transparent management.',
		'vision_draft'       => 'To be a benchmark organization recognized for collaborative community work, technical rigor, and open accountability, contributing to fairer, healthier, more diverse, and sustainable territories.',
		'valores_draft'      => "Dignity and Human Rights | We recognize every person as a rights-holder and protagonist of their own development.\nTransparency and Accountability | We communicate clearly about our management, scope, learnings, and stewardship of resources.\nParticipation and Co-responsibility | We build solutions alongside local organizations and community leaders.\nInclusion and Equality | We foster discrimination-free environments that respect diversity and advance gender equality.\nSustainability | We drive lasting processes that care for local livelihoods and ecosystems.",
		'donate_fee_note'    => 'Bank transfers and online payment methods may apply processing or intermediary fees depending on the selected method and country of origin.',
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
