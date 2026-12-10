<?php

/*
| index.php para public_html (Opción A del LEEME).
| El código de Laravel vive FUERA de public_html, en la carpeta indicada abajo.
| Si la renombra, cambie también este valor.
*/

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

$laravel = __DIR__.'/../estudio-valenzuela';

if (file_exists($maintenance = $laravel.'/storage/framework/maintenance.php')) {
    require $maintenance;
}

require $laravel.'/vendor/autoload.php';

/** @var Application $app */
$app = require_once $laravel.'/bootstrap/app.php';

// Los archivos públicos (css, js, imágenes) están en esta carpeta.
$app->usePublicPath(__DIR__);

$app->handleRequest(Request::capture());
