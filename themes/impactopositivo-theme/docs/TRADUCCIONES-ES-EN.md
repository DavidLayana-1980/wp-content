# Guía de Traducciones ES / EN y Sincronización (Polylang gratuito)

> **Importante:** No se han traducido automáticamente los textos institucionales ni se ha inventado información de la ONG. Este documento lista los bloques que requieren traducción y revisión humana antes de publicar la versión en inglés.

## 1. Configuración de Polylang en WordPress (plugin gratuito GPL)

1. Instalar y activar **Polylang** (versión gratuita desde *Plugins → Añadir nuevo*).
2. Crear dos idiomas en *Idiomas → Idiomas*:
   - **Español (`es`, locale `es_EC`)** — Idioma predeterminado.
   - **English (`en`, locale `en_US`)** — Segundo idioma.
3. En *Idiomas → Ajustes → Modificaciones de URL*:
   - Recomendado: *El idioma se establece desde el nombre del directorio en enlaces permanentes bonitos* y *Ocultar la información de idioma para el idioma predeterminado* (`/` para ES, `/en/` para EN). Polylang generará automáticamente las etiquetas `hreflang="es-EC"`, `hreflang="en-US"` y `x-default`.
4. Verificar en *Idiomas → Ajustes → Tipos de entrada personalizados y taxonomías* que `proyecto`, `apadrinamiento`, `campana`, `recurso_biblioteca`, `documento_transp`, `linea_accion`, `categoria_transparencia` y `tema_biblioteca` estén activos (el plugin `impactopositivo-core` ya los habilita mediante filtros `pll_get_post_types` y `pll_get_taxonomies`).
5. Los campos numéricos y técnicos (meta USD, recaudado, coordenadas lat/lng, estado, fechas, orden, precio) se sincronizan automáticamente mediante `pll_copy_post_metas`: **el equipo solo traduce los textos**.

## 2. Textos del sitio pendientes de traducción y revisión humana (ES → EN)

### A. Cadenas de interfaz del tema (`Text Domain: impactopositivo`)
Traducir mediante **Loco Translate** (plugin gratuito) o archivo `languages/impactopositivo-en_US.po/.mo`:
- Navegación y accesibilidad: *Saltar al contenido principal*, *Nosotros*, *Líneas de Acción*, *Proyectos*, *Biblioteca*, *Transparencia*, *Noticias*, *Contacto*, *Donar*, *Abrir menú de navegación*, *Cerrar menú*.
- Estados y modalidades de proyectos: *En planificación*, *En recaudación*, *En ejecución*, *Ejecutado*, *Pausado*, *Recaudación comunitaria*, *Fondos propios*, *Cooperación externa*, *Financiamiento mixto*.
- Formularios y modal de donación: etiquetas de campos, destino flexible (*Donación general*, *Línea de acción*, *Proyecto o campaña*, *Apadrinamiento NNA*), mensajes de validación y confirmación.
- Biblioteca y Transparencia: filtros de formato/idioma/año y etiquetas de descarga.

### B. Opciones configurables en *Idiomas → Traducciones de cadenas* (grupo `Impacto Positivo`)
- Nombre oficial en inglés (si usan traducción o mantienen *Asociación Impacto Positivo*).
- Textos del Hero (sobretítulo, titular, subtítulo, botones).
- 3 pasos de *Cómo funciona tu apoyo*.
- Borradores validados de Misión, Visión, Valores y descripción del pie de página.
- Instrucciones de transferencia bancaria internacional y nota sobre comisiones.

### C. Las 8 Líneas de Acción (`linea_accion`)
Crear la traducción vinculada en EN en *Proyectos → Líneas de Acción* (validando los nombres oficiales con la organización):
1. Educación y desarrollo de capacidades → *(sugerencia borrador: Education and Capacity Building)*
2. Salud y bienestar → *(Health and Well-being)*
3. Desarrollo económico y economía solidaria → *(Economic Development and Solidarity Economy)*
4. Medio ambiente y resiliencia comunitaria → *(Environment and Community Resilience)*
5. Derechos, inclusión y protección → *(Rights, Inclusion and Protection)*
6. Desarrollo comunitario → *(Community Development)*
7. Deportes y recreación → *(Sports and Recreation)*
8. Género y diversidad → *(Gender and Diversity)*

### D. Páginas institucionales vinculadas (ES ↔ EN)
Crear una página en ES y vincular su equivalente en EN con el mismo *Template*:
- Portada (`front-page.php`)
- Nosotros (`page-nosotros.php`) ↔ About Us
- Cómo apoyar / Donar (`page-donar.php`) ↔ How to Support / Donate
- Biblioteca (`page-biblioteca.php`) ↔ Library
- Transparencia (`page-transparencia.php`) ↔ Transparency
- Contacto (`page-contacto.php`) ↔ Contact
- Privacidad y Salvaguarda (`page-privacidad.php`) ↔ Privacy & Safeguarding
