# Guía de Arquitectura Bilingüe ES / EN (Polylang gratuito)

## 1. Cómo funciona la arquitectura implementada (sin duplicar plantillas)

Todo el tema `impactopositivo-theme` y el plugin `impactopositivo-core` funcionan ahora con una arquitectura unificada:

1. **Cadenas de interfaz (`Impacto Positivo UI`) y opciones del sitio (`Impacto Positivo`):**
   - `plugins/impactopositivo-core/includes/i18n.php` registra automáticamente todas las cadenas de interfaz en **Idiomas → Traducciones de cadenas** (`pll_register_string`).
   - Todas las plantillas usan `ip_t()`, `ip_te()` y `ip_ta()` (que consultan primero Polylang, luego un diccionario base en inglés si aún no se ha personalizado la cadena en el panel, y por último gettext nativo de WordPress si Polylang se desactiva).
   - Los formularios AJAX (donación y contacto) y los textos de `main.js` / `map.js` respetan el idioma activo (`es` o `en`).
2. **Rutas y enlaces conscientes del idioma:**
   - `ip_home_url()`, `ip_blog_url()`, `ip_archive_url()` e `ip_get_page_url()` resuelven automáticamente el enlace de la versión en español (`/`) o inglés (`/en/`) usando `pll_home_url()` y `pll_get_post()`.
3. **CPTs, taxonomías y metadatos sincronizados:**
   - `proyecto`, `apadrinamiento`, `campana`, `recurso_biblioteca`, `documento_transp` y las taxonomías `linea_accion`, `categoria_transparencia` y `tema_biblioteca` se registran automáticamente en Polylang (`pll_get_post_types` y `pll_get_taxonomies`).
   - Los campos técnicos (metas USD, recaudado, coordenadas lat/lng, fechas, estados, precios, URLs de archivos, acento y orden de líneas) se sincronizan automáticamente mediante `pll_copy_post_metas` y `pll_copy_term_metas`. Los textos se traducen libremente por idioma.

---

## 2. Pasos exactos en el panel de WordPress (LocalWP y Hostinger)

1. **Idiomas → Idiomas:**
   - Confirma **Español (`es`, locale `es_EC`)** como **idioma predeterminado** (estrella marcada) e **English (`en`, locale `en_US`)** como segundo idioma.
   - Si WordPress estaba instalado en inglés, cambia **Ajustes → Generales → Idioma del sitio** a **Español**.
2. **Idiomas → Ajustes → Modificaciones de URL:**
   - Selecciona *"El idioma se establece desde el nombre del directorio en enlaces permanentes bonitos"* y activa *"Ocultar la información de idioma para el idioma predeterminado"* (`/` para ES, `/en/` para EN).
   - En **Idiomas → Ajustes → Tipos de entrada personalizados y taxonomías**, verifica que estén marcados todos los CPTs y taxonomías del proyecto y guarda.
3. **Crear y vincular las páginas en inglés (`+` en la columna EN de Páginas):**
   - **Inicio** ↔ **Home** *(crítico: sin esta página en EN vinculada a la portada estática, `/en/` devuelve 404).*
   - **Nosotros** (`page-nosotros.php`) ↔ **About Us** (`about-us`, misma plantilla `Nosotros y Mapa de Territorios`).
   - **Cómo apoyar / Donar** (`page-donar.php`) ↔ **How to Support / Donate** (`donate`, plantilla `Cómo Apoyar y Donar`).
   - **Biblioteca** (`page-biblioteca.php`) ↔ **Library** (`library`, plantilla `Biblioteca y Libros Propios`).
   - **Transparencia** (`page-transparencia.php`) ↔ **Transparency** (`transparency`, plantilla `Transparencia y Rendición de Cuentas`).
   - **Contacto** (`page-contacto.php`) ↔ **Contact** (`contact`, plantilla `Contacto y Alianzas`).
   - **Privacidad** (`page-privacidad.php`) ↔ **Privacy & Safeguarding** (`privacy`, plantilla `Privacidad, LOPDP y Salvaguarda NNA`).
   - **Noticias** (página de entradas en *Ajustes → Lectura*) ↔ **News** (`news`).
4. **Traducir las 8 Líneas de Acción (`Proyectos → Líneas de Acción`)** usando el botón `+` en EN (mientras no se creen, el tema muestra automáticamente los 8 nombres y descripciones base en inglés):
   - Educación y desarrollo de capacidades ↔ *Education and Capacity Building*
   - Salud y bienestar ↔ *Health and Well-being*
   - Desarrollo económico y economía solidaria ↔ *Economic Development and Solidarity Economy*
   - Medio ambiente y resiliencia comunitaria ↔ *Environment and Community Resilience*
   - Derechos, inclusión y protección ↔ *Rights, Inclusion and Protection*
   - Desarrollo comunitario ↔ *Community Development*
   - Deportes y recreación ↔ *Sports and Recreation*
   - Género y diversidad ↔ *Gender and Diversity*
5. **Idiomas → Traducciones de cadenas:**
   - Filtra por el grupo **`Impacto Positivo`** para revisar y aprobar las traducciones en inglés de los textos editables del Hero, Misión, Visión, Valores, pasos de transparencia y datos bancarios.
   - Si deseas ajustar cualquier etiqueta de interfaz, filtra por **`Impacto Positivo UI`** y edítala directamente (sobrescribe el texto base sin tocar código).
6. **Apariencia → Menús:**
   - Si usas menús personalizados de WordPress, crea un menú para **Menú Principal Español** y otro para **Menú Principal English** y asígnalos en sus ubicaciones correspondientes de Polylang.
7. **Ajustes → Enlaces permanentes:**
   - Haz clic en **Guardar cambios** (dos veces si es necesario) para regenerar las reglas de `/en/` y purga la caché de LiteSpeed en Hostinger.
