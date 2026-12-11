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
