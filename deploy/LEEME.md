# Sitio web · Estudio Jurídico Valenzuela y Asoc.

Sitio en PHP + Laravel 13, listo para hosting compartido de Donweb (no hace falta SSH ni Composer: la carpeta `vendor/` ya viene incluida). No usa base de datos.

## Qué hay en este zip

| Carpeta | Dónde va | Qué es |
|---|---|---|
| `estudio-valenzuela/` | **Fuera** de `public_html` (al mismo nivel) | El código, la configuración (`.env`) y las librerías. Nunca queda visible desde la web. |
| `public_html/` | Su contenido va **dentro** de `public_html` | Solo lo público: `index.php`, estilos, imágenes, fuentes. |

## Requisitos del hosting

- **PHP 8.3 o superior** (en el panel de Donweb, elegir la versión de PHP del dominio: 8.3 o 8.4).
- Extensiones habituales (vienen activas en Donweb): openssl, mbstring, tokenizer, xml, ctype, fileinfo, intl (opcional).
- **Certificado SSL activo** (https). El sitio fuerza https y las cookies son seguras: sin SSL el formulario no funciona.
- Casilla de correo **web@estudiovalenzuela.com.ar** creada (es la que envía) y **info@estudiovalenzuela.com.ar** (es la que recibe).

## Instalación (Opción A, recomendada)

1. En el Administrador de archivos (o por FTP), abrir la carpeta donde está `public_html`.
2. Hacer una copia de seguridad de lo que haya en `public_html` y borrar el `index.html` de bienvenida si existe.
3. Subir el zip a esa carpeta (al lado de `public_html`, no adentro) y descomprimirlo. Debe quedar así:
   ```
   /  (carpeta de su usuario)
   ├── estudio-valenzuela/
   └── public_html/
       ├── .htaccess
       ├── index.php
       └── assets/ ...
   ```
   Si el descompresor creó `public_html` dentro de otra carpeta, mueva el contenido de esa `public_html` a la `public_html` real.
4. Verificar que los archivos ocultos se hayan subido: `public_html/.htaccess` y `estudio-valenzuela/.env` (en el Administrador de archivos, activar "mostrar archivos ocultos").
5. Permisos: las carpetas `estudio-valenzuela/storage` y `estudio-valenzuela/bootstrap/cache` (con todo su contenido) deben poder escribirse: **755** para carpetas y **644** para archivos. El `.env` puede quedar en **600** o **640**.
6. Configurar el mail (ver abajo) y abrir el sitio. Después, seguir los pasos de SEO del final.

## Instalación (Opción B, solo si no puede escribir fuera de public_html)

Subir el **contenido** de `estudio-valenzuela/` directamente dentro de `public_html` (no usar la carpeta `public_html/` del zip). El archivo `.htaccess` de la raíz redirige todo a `public/` y bloquea el acceso a `.env`, `vendor`, `storage`, etc. Funciona, pero la Opción A es más segura.

## Configuración (archivo `estudio-valenzuela/.env`)

Editar con el editor del Administrador de archivos. Lo que hay que completar:

```
APP_URL=https://www.estudiovalenzuela.com.ar     # la dirección real (con o sin www)

MAIL_HOST=mail.estudiovalenzuela.com.ar          # servidor SMTP que indica Donweb
MAIL_PORT=465
MAIL_SCHEME=smtps                                # 465 = smtps · 587 = smtp
MAIL_USERNAME=web@estudiovalenzuela.com.ar
MAIL_PASSWORD=la-contraseña-de-la-casilla-web
MAIL_FROM_ADDRESS=web@estudiovalenzuela.com.ar
```

- **Servidor SMTP y puerto:** en el panel de Donweb, en Correo, abrir los datos de configuración de la casilla `web@` (servidor de correo saliente). Copiar el servidor y el puerto que figuran ahí.
- **Destino de las consultas:** `ESTUDIO_EMAIL=info@estudiovalenzuela.com.ar`.
- **Matrícula:** cuando la tenga, completar `ESTUDIO_MATRICULA="T° XX F° XXX C.A.S.I."` (el texto que corresponda). Mientras esté vacía no aparece en el sitio. Se muestra debajo del nombre del abogado y en el pie.
- `APP_KEY` ya viene generada. No compartirla ni cambiarla.
- **No cambiar** `APP_DEBUG=false` ni `APP_ENV=production`.

Teléfonos, dirección, horario y tipos de caso se editan en `estudio-valenzuela/config/estudio.php`.

## Probar que todo funciona

1. Abrir `https://www.estudiovalenzuela.com.ar` y revisar que cargue con estilos e imágenes.
2. Abrir `https://www.estudiovalenzuela.com.ar/.env`: debe dar **error 403 o 404** (nunca mostrar el archivo).
3. Enviar una consulta de prueba desde el formulario (esperar unos segundos antes de enviar) y revisar que llegue a info@.
4. Si el formulario dice "No pudimos enviar la consulta", revisar los datos SMTP. El detalle del error queda en `estudio-valenzuela/storage/logs/`.

## Seguridad incluida

- Código y `.env` fuera de la carpeta pública; `.htaccess` bloquea archivos ocultos y sensibles, sin listado de carpetas.
- HTTPS obligatorio, HSTS, cookies `Secure` + `HttpOnly` + `SameSite`, sesión cifrada.
- Content-Security-Policy estricta (sin scripts ni estilos externos o en línea; las fuentes están alojadas en el propio sitio, sin Google Fonts).
- Cabeceras `X-Frame-Options`, `X-Content-Type-Options`, `Referrer-Policy`, `Permissions-Policy`, COOP/CORP; se oculta `X-Powered-By`.
- Formulario: token CSRF, validación del lado del servidor, limpieza de caracteres de control (evita inyección de cabeceras de mail), mail en texto plano, campo trampa (honeypot) y tiempo mínimo de envío contra robots, y límite de 5 intentos cada 10 minutos y 20 por día por IP.
- `APP_DEBUG=false`: ante un error se muestra una página propia sin datos técnicos.
- No guarda datos personales: la consulta solo se envía por mail.

## Actualizar el sitio más adelante

Reemplazar los archivos modificados por FTP. Si cambia CSS o JS, el sitio fuerza la descarga de la versión nueva automáticamente. Si cambia algo en `config/` o `.env`, no hace falta hacer nada más (no se usa caché de configuración).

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
