# Sitio web · Estudio Jurídico Valenzuela y Asoc.

Sitio institucional del estudio (Pilar, Buenos Aires) en PHP 8.3+ y Laravel 13. Una sola página con efectos de scroll y formulario de contacto que envía las consultas por SMTP (desde web@ hacia info@estudiovalenzuela.com.ar). No usa base de datos.

- Instalación en Donweb y configuración de mail: [`deploy/LEEME.md`](deploy/LEEME.md)
- Armar el zip para subir: `deploy/armar-zip.sh`
- Datos del estudio (teléfonos, dirección, horario): `config/estudio.php`
- Matrícula: variable `ESTUDIO_MATRICULA` en `.env` (vacía = no se muestra)

## Desarrollo local

```bash
composer install
cp .env.example .env && php artisan key:generate
# para probar sin SMTP ni https:
#   MAIL_MAILER=log  SESSION_SECURE_COOKIE=false  APP_URL=http://127.0.0.1:8000
php artisan serve
php artisan test
```

## Estructura relevante

- `resources/views/home.blade.php`: la página
- `public/assets/`: CSS, JS, fuentes (alojadas localmente) e imágenes
- `app/Http/Controllers/ContactoController.php`, `app/Http/Requests/ContactoRequest.php`, `app/Mail/NuevaConsulta.php`: formulario
- `app/Http/Middleware/SecurityHeaders.php`: CSP y cabeceras de seguridad
- `app/Providers/AppServiceProvider.php`: límite de envíos del formulario
