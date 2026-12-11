<?php

use App\Http\Controllers\ContactoController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ContactoController::class, 'home'])->name('home');

Route::post('/contacto', [ContactoController::class, 'enviar'])
    ->middleware('throttle:contacto')
    ->name('contacto.enviar');

Route::get('/robots.txt', function () {
    $texto = "User-agent: *\nAllow: /\nDisallow: /contacto\n\nSitemap: ".url('/sitemap.xml')."\n";

    return response($texto, 200)->header('Content-Type', 'text/plain; charset=UTF-8');
})->name('robots');

Route::get('/sitemap.xml', function () {
    return response()
        ->view('sitemap', [], 200)
        ->header('Content-Type', 'application/xml; charset=UTF-8');
})->name('sitemap');
