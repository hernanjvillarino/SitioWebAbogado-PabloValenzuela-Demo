<?php

namespace Tests\Feature;

use App\Mail\NuevaConsulta;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class SitioTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Mail::fake();
        RateLimiter::clear('contacto-10m|127.0.0.1');
        RateLimiter::clear('contacto-dia|127.0.0.1');
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class);
    }

    private function datos(array $extra = []): array
    {
        return array_merge([
            'nombre' => 'Juana Pérez',
            'telefono' => '11 5555-1234',
            'email' => 'juana@example.com',
            'tipo' => 'Despido',
            'mensaje' => 'Me despidieron ayer.',
            '_t' => Crypt::encryptString((string) (time() - 10)),
            'sitio_web' => '',
        ], $extra);
    }

    public function test_home_carga_con_datos_y_cabeceras_de_seguridad(): void
    {
        $r = $this->get('/');
        $r->assertOk()
            ->assertSee('info@estudiovalenzuela.com.ar')
            ->assertSee('Pedro Lagrave 684')
            ->assertDontSee('Demo')
            ->assertDontSee('Matrícula')
            ->assertHeader('X-Frame-Options', 'DENY')
            ->assertHeader('X-Content-Type-Options', 'nosniff');
        $this->assertStringContainsString("script-src 'self'", $r->headers->get('Content-Security-Policy'));
    }

    public function test_matricula_se_muestra_cuando_se_configura(): void
    {
        config(['estudio.matricula' => 'T° 1 F° 23 CASI']);
        $this->app['view']->share('estudio', config('estudio'));
        $this->get('/')->assertSee('Matrícula T° 1 F° 23 CASI');
    }

    public function test_consulta_valida_envia_mail_a_info(): void
    {
        $this->postJson('/contacto', $this->datos())->assertOk()->assertJson(['ok' => true]);
        Mail::assertSent(NuevaConsulta::class, fn ($m) => $m->hasTo('info@estudiovalenzuela.com.ar')
            && $m->hasReplyTo('juana@example.com'));
    }

    public function test_envio_sin_javascript_redirige_con_mensaje(): void
    {
        $this->post('/contacto', $this->datos())->assertRedirect()->assertSessionHas('contacto_ok');
        Mail::assertSent(NuevaConsulta::class);
    }

    public function test_validacion_rechaza_datos_invalidos(): void
    {
        $this->postJson('/contacto', $this->datos([
            'nombre' => "Juan\r\nBcc: x@y.com",
            'telefono' => 'abc',
            'tipo' => 'Inventado',
            'email' => 'no-es-mail',
        ]))->assertStatus(422)->assertJsonValidationErrors(['nombre', 'telefono', 'tipo', 'email']);
        Mail::assertNothingSent();
    }

    public function test_honeypot_descarta_sin_enviar(): void
    {
        $this->postJson('/contacto', $this->datos(['sitio_web' => 'http://spam.example']))->assertOk();
        Mail::assertNothingSent();
    }

    public function test_envio_instantaneo_o_sin_token_se_descarta(): void
    {
        $this->postJson('/contacto', $this->datos(['_t' => Crypt::encryptString((string) time())]))->assertOk();
        $this->postJson('/contacto', $this->datos(['_t' => 'falso']))->assertOk();
        Mail::assertNothingSent();
    }

    public function test_limite_de_envios_por_ip(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->postJson('/contacto', $this->datos())->assertOk();
        }
        $this->postJson('/contacto', $this->datos())->assertStatus(429);
    }

    public function test_seo_basico(): void
    {
        $html = $this->get('/')->assertOk()->getContent();
        $this->assertStringContainsString('<title>Abogados en Pilar', $html);
        $this->assertStringContainsString('<link rel="canonical" href="'.url('/').'/">', $html);
        $this->assertStringContainsString('og:image" content="'.url('/').'/assets/img/compartir.jpg', $html);
        $this->assertSame(1, substr_count($html, '<h1'));
        preg_match('#<script type="application/ld\+json">(.*?)</script>#s', $html, $m);
        $json = json_decode($m[1], true, 512, JSON_THROW_ON_ERROR);
        $this->assertSame('FAQPage', end($json['@graph'])['@type']);

        $this->get('/robots.txt')->assertOk()->assertSee('Sitemap: '.url('/sitemap.xml'));
        $this->get('/sitemap.xml')->assertOk()->assertHeader('Content-Type', 'application/xml; charset=UTF-8');
    }

    public function test_pagina_404_propia(): void
    {
        $this->get('/no-existe')->assertNotFound()->assertSee('Página no encontrada');
    }
}
