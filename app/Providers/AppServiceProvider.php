<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // En producción todos los enlaces generados usan https.
        if ($this->app->isProduction() && str_starts_with((string) config('app.url'), 'https://')) {
            URL::forceScheme('https');
        }

        // Datos del estudio disponibles en todas las vistas.
        View::share('estudio', config('estudio'));

        // Límite de envíos del formulario de contacto por IP:
        // 5 intentos cada 10 minutos y 20 por día (cuentan también los envíos con errores).
        RateLimiter::for('contacto', function (Request $request) {
            $mensaje = 'Recibimos varias consultas desde su conexión. Espere unos minutos o escríbanos por WhatsApp.';
            $respuesta = function (Request $request, array $headers) use ($mensaje) {
                if ($request->expectsJson()) {
                    return response()->json(['ok' => false, 'message' => $mensaje], 429, $headers);
                }

                return redirect()->to(url('/').'#contacto')
                    ->with('contacto_error', $mensaje)
                    ->withInput($request->except(['_token', '_t', 'sitio_web']));
            };

            return [
                Limit::perMinutes(10, 5)->by('contacto-10m|'.$request->ip())->response($respuesta),
                Limit::perDay(20)->by('contacto-dia|'.$request->ip())->response($respuesta),
            ];
        });
    }
}
