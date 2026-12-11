# Instalación con "Subir mi sitio" (Donweb) · Estudio Jurídico Valenzuela

Zip: `subir-mi-sitio.zip`. Se descomprime **directamente dentro de `public_html`**. El `.htaccess` de la raíz manda las visitas a la carpeta `public/` y bloquea `.env`, `vendor`, `storage`, `config`, etc. (probado: todos devuelven error 403).

## Antes de subir
1. En el panel de Donweb, elegir **PHP 8.3 o superior** para el dominio.
2. Activar el **certificado SSL** (el sitio fuerza https y sin SSL no carga).
3. Si `public_html` tiene un `index.html` de bienvenida, borrarlo.

## Subir
1. "Subir mi sitio" → carpeta raíz `public_html` → elegir `subir-mi-sitio.zip`.
2. Verificar en el Administrador de archivos (con "mostrar archivos ocultos") que estén `public_html/.htaccess` y `public_html/.env`. Dentro de `public_html` tienen que verse directamente `app`, `public`, `vendor`, `storage`, etc. (no una subcarpeta extra).
3. Permisos: carpetas `storage` y `bootstrap/cache` con 755 (archivos 644). `.env` puede ir en 600 o 640.

## Configurar `public_html/.env`
```
APP_URL=https://www.estudiovalenzuela.com.ar     # con o sin www, como quede el dominio
MAIL_HOST=mail.estudiovalenzuela.com.ar          # verificar el servidor SMTP en el panel de Donweb
MAIL_PORT=465                                    # 465 → MAIL_SCHEME=smtps · 587 → MAIL_SCHEME=smtp
MAIL_PASSWORD=contraseña-de-web@
ESTUDIO_MATRICULA=                               # completar cuando esté (vacía = no se muestra)
```
No cambiar `APP_KEY`, `APP_DEBUG=false` ni `APP_ENV=production`.

## Probar
- `https://www.estudiovalenzuela.com.ar` carga con estilos e imágenes.
- `https://www.estudiovalenzuela.com.ar/.env` debe dar **403** (nunca mostrar el archivo).
- Enviar una consulta de prueba (esperar unos segundos antes de enviar) y verificar que llegue a info@.
- Si falla el envío, el detalle queda en `public_html/storage/logs/`.

## Importante
- No borrar ni editar el `.htaccess` de la raíz ni los `.htaccess` dentro de las carpetas: son los que protegen los archivos privados.
- El zip contiene la clave del sitio y, una vez cargada, la contraseña de mail: no compartirlo.

## SEO: Google Search Console (una vez que el sitio esté online con https)

Sirve para que Google indexe el sitio rápido y para ver con qué búsquedas lo encuentran.

1. Entrar a [search.google.com/search-console](https://search.google.com/search-console) con la cuenta de Google del estudio.
2. "Agregar propiedad" → tipo **Dominio** → escribir `estudiovalenzuela.com.ar`.
3. Google muestra un registro **TXT** (empieza con `google-site-verification=...`). Copiarlo.
4. En el panel de Donweb → DNS del dominio → **agregar registro**: Tipo `TXT`, Nombre `estudiovalenzuela.com.ar` (o `@`), Contenido: el texto copiado. **No borrar** el TXT existente `v=spf1 ...` (es el del mail).
5. Volver a Search Console y tocar **Verificar** (si falla, esperar una hora y reintentar).
6. Menú **Sitemaps** → escribir `sitemap.xml` → Enviar.
7. Menú **Inspección de URLs** → pegar `https://www.estudiovalenzuela.com.ar/` → "Solicitar indexación".

## SEO: Perfil de Empresa de Google (ficha en Google Maps)

Es lo que más pesa en búsquedas locales como "abogado accidentes Pilar".

1. Entrar a [business.google.com](https://business.google.com) con la cuenta del estudio → "Agregar empresa".
2. Nombre: **Estudio Jurídico Valenzuela y Asoc.** (el nombre real, sin agregar palabras clave: Google lo penaliza).
3. Categoría principal: **Abogado**. Secundarias: **Abogado laboralista**, **Abogado especializado en lesiones personales**.
4. Dirección: Pedro Lagrave 684, Pilar. Zona de servicio: Pilar y Ciudad Autónoma de Buenos Aires.
5. Teléfono 11 3031-3907, sitio web `https://www.estudiovalenzuela.com.ar`, horario lunes a viernes de 9 a 17.
6. Verificar la ficha con el método que ofrezca Google (video, llamada o postal).
7. Subir fotos (frente del estudio, oficina, el Dr. Valenzuela) y pedir reseñas a clientes satisfechos: es lo que más ayuda a aparecer arriba en el mapa.

Los datos tienen que coincidir exactamente con los del sitio (nombre, dirección, teléfono, horario). Si alguno cambia, cambiarlo en los dos lados (`config/estudio.php` en el sitio).

## SEO incluido en el sitio

- Título y descripción pensados para búsquedas locales (Pilar y CABA).
- Imagen y textos para compartir el link (WhatsApp, Facebook, LinkedIn, X): `assets/img/compartir.jpg`.
- Datos estructurados para Google: estudio jurídico, abogado, dirección, teléfonos, horario, zona y preguntas frecuentes. Se pueden validar en [search.google.com/test/rich-results](https://search.google.com/test/rich-results).
- `sitemap.xml` y `robots.txt` automáticos (usan la dirección de `APP_URL`).
- URL canónica, un solo título principal (H1), textos alternativos en imágenes, imágenes WebP livianas y fuentes locales.
- Los textos de título, descripción y preguntas frecuentes se editan en `config/estudio.php`.
