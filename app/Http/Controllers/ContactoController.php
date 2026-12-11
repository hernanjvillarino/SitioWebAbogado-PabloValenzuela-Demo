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
     * Datos estructurados (schema.org) para que Google entienda quién es el
     * estudio, dónde está, cómo contactarlo y qué temas atiende.
     */
    private function datosEstructurados(): array
    {
        $e = config('estudio');
        $home = url('/').'/';

        $estudio = array_filter([
            '@type' => ['LegalService', 'LocalBusiness'],
            '@id' => $home.'#estudio',
            'name' => $e['nombre'],
            'alternateName' => 'Estudio Valenzuela',
            'description' => $e['seo']['descripcion'],
            'url' => $home,
            'image' => asset('assets/img/compartir.jpg'),
            'logo' => asset('apple-touch-icon.png'),
            'email' => $e['email'],
            'telephone' => '+'.$e['telefonos'][0]['whatsapp'],
            'address' => array_filter([
                '@type' => 'PostalAddress',
                'streetAddress' => $e['direccion']['calle'],
                'addressLocality' => $e['direccion']['localidad'],
                'addressRegion' => $e['direccion']['provincia'],
                'postalCode' => $e['direccion']['cp'] ?: null,
                'addressCountry' => 'AR',
            ]),
            'hasMap' => $e['direccion']['maps'],
            'openingHoursSpecification' => [[
                '@type' => 'OpeningHoursSpecification',
                'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'],
                'opens' => '09:00',
                'closes' => '17:00',
            ]],
            'areaServed' => [
                ['@type' => 'City', 'name' => 'Pilar, Buenos Aires'],
                ['@type' => 'City', 'name' => 'Ciudad Autónoma de Buenos Aires'],
            ],
            'contactPoint' => array_map(fn ($t) => [
                '@type' => 'ContactPoint',
                'telephone' => '+'.$t['whatsapp'],
                'contactType' => 'customer service',
                'availableLanguage' => 'es',
            ], $e['telefonos']),
            'knowsAbout' => ['Accidentes laborales', 'Reclamos a ART', 'Accidentes de tránsito', 'Despidos', 'Indemnizaciones', 'Derecho laboral'],
            'hasOfferCatalog' => [
                '@type' => 'OfferCatalog',
                'name' => 'Áreas de práctica',
                'itemListElement' => array_map(fn ($area) => [
                    '@type' => 'Offer',
                    'itemOffered' => ['@type' => 'Service', 'name' => $area],
                ], ['Accidentes laborales', 'Accidentes de tránsito', 'Despidos']),
            ],
            'founder' => ['@id' => $home.'#abogado'],
        ]);

        $abogado = array_filter([
            '@type' => 'Person',
            '@id' => $home.'#abogado',
            'name' => $e['abogado'],
            'jobTitle' => 'Abogado',
            'image' => asset('assets/img/abogado.jpg'),
            'worksFor' => ['@id' => $home.'#estudio'],
            'identifier' => filled($e['matricula']) ? 'Matrícula '.$e['matricula'] : null,
        ]);

        return [
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'WebSite',
                    '@id' => $home.'#sitio',
                    'name' => $e['nombre'],
                    'url' => $home,
                    'inLanguage' => 'es-AR',
                    'publisher' => ['@id' => $home.'#estudio'],
                ],
                $estudio,
                $abogado,
                [
                    '@type' => 'FAQPage',
                    '@id' => $home.'#preguntas',
                    'mainEntity' => array_map(fn ($qa) => [
                        '@type' => 'Question',
                        'name' => $qa[0],
                        'acceptedAnswer' => ['@type' => 'Answer', 'text' => $qa[1]],
                    ], $e['faq']),
                ],
            ],
        ];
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
