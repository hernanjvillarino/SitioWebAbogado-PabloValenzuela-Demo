<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactoRequest;
use App\Mail\NuevaConsulta;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;
use Throwable;

class ContactoController extends Controller
{
    private const OK = 'Gracias. Recibimos su consulta y lo contactaremos a la brevedad.';

    private const ERROR = 'No pudimos enviar la consulta en este momento. Por favor, escríbanos por WhatsApp o llámenos.';

    public function home(): View
    {
        return view('home', [
            // Marca de tiempo cifrada: permite detectar envíos automáticos instantáneos.
            'formToken' => Crypt::encryptString((string) time()),
            'jsonLd' => $this->datosEstructurados(),
        ]);
    }

    /**
     * Datos estructurados (schema.org) para que Google muestre la ficha del estudio.
     */
    private function datosEstructurados(): array
    {
        $e = config('estudio');

        return array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'LegalService',
            'name' => $e['nombre'],
            'url' => url('/'),
            'image' => asset('assets/img/foto.jpg'),
            'email' => $e['email'],
            'telephone' => array_map(fn ($t) => '+'.$t['whatsapp'], $e['telefonos']),
            'address' => array_filter([
                '@type' => 'PostalAddress',
                'streetAddress' => $e['direccion']['calle'],
                'addressLocality' => $e['direccion']['localidad'],
                'addressRegion' => $e['direccion']['provincia'],
                'postalCode' => $e['direccion']['cp'] ?: null,
                'addressCountry' => 'AR',
            ]),
            'openingHours' => 'Mo-Fr 09:00-17:00',
            'areaServed' => ['Pilar', 'Ciudad Autónoma de Buenos Aires'],
            'founder' => ['@type' => 'Person', 'name' => $e['abogado']],
        ]);
    }

    public function enviar(ContactoRequest $request): JsonResponse|RedirectResponse
    {
        // Anti-spam: si el campo trampa vino completo o el envío fue demasiado rápido,
        // se responde "éxito" sin enviar nada, para no darle pistas al robot.
        if ($this->pareceRobot($request)) {
            Log::notice('Consulta descartada por anti-spam', ['ip' => $request->ip()]);

            return $this->responder($request, true, self::OK);
        }

        $datos = $request->safe()->only(['nombre', 'telefono', 'email', 'tipo', 'mensaje']);

        try {
            Mail::to(config('estudio.email'))->send(new NuevaConsulta($datos, (string) $request->ip()));
        } catch (Throwable $e) {
            Log::error('No se pudo enviar el mail de consulta', ['error' => $e->getMessage()]);

            return $this->responder($request, false, self::ERROR, 503);
        }

        return $this->responder($request, true, self::OK);
    }

    private function pareceRobot(Request $request): bool
    {
        if (filled($request->input('sitio_web'))) {
            return true;
        }

        try {
            $cargado = (int) Crypt::decryptString((string) $request->input('_t'));
        } catch (DecryptException) {
            return true;
        }

        $transcurrido = time() - $cargado;

        return $transcurrido < (int) config('estudio.tiempo_minimo_formulario')
            || $transcurrido > 60 * 60 * 24;
    }

    private function responder(Request $request, bool $ok, string $mensaje, int $status = 200): JsonResponse|RedirectResponse
    {
        if ($request->expectsJson()) {
            return response()->json(['ok' => $ok, 'message' => $mensaje], $ok ? 200 : $status);
        }

        return redirect()->to(url('/').'#contacto')
            ->with($ok ? 'contacto_ok' : 'contacto_error', $mensaje)
            ->withInput($ok ? [] : $request->except(['_token', '_t', 'sitio_web']));
    }
}
