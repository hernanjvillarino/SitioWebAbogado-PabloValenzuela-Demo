@extends('layouts.app')

@push('head')
<meta name="geo.region" content="AR-B">
<meta name="geo.placename" content="Pilar, Buenos Aires">
<meta property="og:type" content="website">
<meta property="og:locale" content="es_AR">
<meta property="og:site_name" content="{{ $estudio['nombre'] }}">
<meta property="og:title" content="{{ $estudio['seo']['titulo_compartir'] }}">
<meta property="og:description" content="{{ $estudio['seo']['descripcion_compartir'] }}">
<meta property="og:url" content="{{ url('/').'/' }}">
<meta property="og:image" content="{{ asset('assets/img/compartir.jpg') }}">
<meta property="og:image:type" content="image/jpeg">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:image:alt" content="Estudio Jurídico Valenzuela: reclamamos la indemnización que le corresponde">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $estudio['seo']['titulo_compartir'] }}">
<meta name="twitter:description" content="{{ $estudio['seo']['descripcion_compartir'] }}">
<meta name="twitter:image" content="{{ asset('assets/img/compartir.jpg') }}">
<link rel="preload" href="{{ asset('assets/img/libros.webp') }}" as="image" type="image/webp" fetchpriority="high">
<script type="application/ld+json">{!! json_encode($jsonLd, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP) !!}</script>
@endpush

@section('body')
<a class="skip" href="#contenido">Saltar al contenido</a>
<div class="bar" id="bar" aria-hidden="true"></div>
<nav id="nav" aria-label="Principal">
  <a class="logo" href="#inicio">Estudio Jurídico Valenzuela<small>y Asociados · Pilar</small></a>
  <ul><li><a href="#areas">Áreas</a></li><li><a href="#proceso">Cómo trabajamos</a></li><li><a href="#estudio">El estudio</a></li><li><a href="#faq">Preguntas</a></li><li><a href="#contacto">Contacto</a></li></ul>
  <a class="btn" href="#contacto">Hacer una consulta</a>
</nav>

<header class="hero" id="inicio">
  <div class="bg" aria-hidden="true"><picture><source srcset="{{ asset('assets/img/libros.webp') }}" type="image/webp"><img id="bgimg" src="{{ asset('assets/img/libros.jpg') }}" alt="" width="1344" height="756" fetchpriority="high"></picture></div>
  <div class="veil" aria-hidden="true"></div>
  <div class="copy" id="hcopy">
    <p class="kicker">Abogados en Pilar y CABA · Accidentes y despidos</p>
    <h1>Reclamamos la indemnización que le corresponde</h1>
    <p>Somos un estudio especializado en el reclamo de indemnizaciones. Si sufrió un accidente laboral, de tránsito o recientemente fue despedido, podemos ayudarlo.</p>
    <div class="cta"><a class="btn fill" href="#contacto">Hacer una consulta</a><a class="btn" href="#areas">Ver áreas de práctica</a></div>
  </div>
</header>

<main id="contenido">
<section class="band areas" id="areas" aria-labelledby="t-areas">
  <div class="wrap">
    <header class="rv"><h2 id="t-areas">Tres áreas, un mismo objetivo: que cobre lo que es suyo</h2><p>Cada caso se analiza en detalle antes de iniciar cualquier reclamo. Le explicamos sus opciones con claridad y sin letra chica.</p></header>
    <div class="stack-cards" id="cards">
      <article class="card">
        <div class="ill"><svg viewBox="0 0 400 300" preserveAspectRatio="xMidYMid slice" aria-hidden="true"><rect width="400" height="300" fill="#5e1420"/><g transform="translate(10 10)" fill="#a8414f"><path d="M110 200a90 90 0 0 1 180 0z"/><rect x="92" y="196" width="216" height="24" rx="6"/></g><g fill="#ece6e1"><path d="M110 200a90 90 0 0 1 180 0z"/><rect x="92" y="196" width="216" height="24" rx="6"/></g><g fill="#7d1d2c"><rect x="186" y="112" width="28" height="70" rx="8" opacity=".55"/><rect x="92" y="208" width="216" height="5" opacity=".35"/></g></svg></div>
        <div class="txt"><h3>Accidentes laborales</h3><p>Accidentes en el lugar de trabajo, en el trayecto (in itinere) y enfermedades profesionales.</p><ul><li>Reclamos ante la ART y comisiones médicas</li><li>Rechazos de siniestro y altas prematuras</li><li>Diferencias en el porcentaje de incapacidad</li></ul><a class="btn red" href="#contacto" data-tipo="Accidente laboral">Consultar mi caso</a></div>
      </article>
      <article class="card">
        <div class="ill"><svg viewBox="0 0 400 300" preserveAspectRatio="xMidYMid slice" aria-hidden="true"><rect width="400" height="300" fill="#5e1420"/><g transform="translate(10 10)" fill="#a8414f"><rect x="160" y="40" width="80" height="196" rx="16"/><rect x="190" y="236" width="20" height="50"/></g><g fill="#ece6e1"><rect x="160" y="40" width="80" height="196" rx="16"/><rect x="190" y="236" width="20" height="50"/></g><circle cx="200" cy="84" r="24" fill="#c23a3a"/><circle cx="200" cy="138" r="24" fill="#7d1d2c" opacity=".35"/><circle cx="200" cy="192" r="24" fill="#7d1d2c" opacity=".35"/></svg></div>
        <div class="txt"><h3>Accidentes de tránsito</h3><p>Choques, atropellos y accidentes en moto, auto, colectivo o como peatón.</p><ul><li>Daños físicos, incapacidad y gastos médicos</li><li>Daños materiales del vehículo</li><li>Reclamos a aseguradoras y responsables</li></ul><a class="btn red" href="#contacto" data-tipo="Accidente de tránsito">Consultar mi caso</a></div>
      </article>
      <article class="card">
        <div class="ill"><svg viewBox="0 0 400 300" preserveAspectRatio="xMidYMid slice" aria-hidden="true"><rect width="400" height="300" fill="#5e1420"/><rect x="120" y="60" width="170" height="210" fill="#a8414f"/><rect x="110" y="50" width="170" height="210" fill="#ece6e1"/><g fill="#7d1d2c"><rect x="132" y="80" width="110" height="10"/><rect x="132" y="104" width="126" height="6" opacity=".5"/><rect x="132" y="120" width="120" height="6" opacity=".5"/><rect x="132" y="136" width="126" height="6" opacity=".5"/><rect x="132" y="152" width="90" height="6" opacity=".5"/></g><circle cx="236" cy="216" r="26" fill="none" stroke="#7d1d2c" stroke-width="4"/></svg></div>
        <div class="txt"><h3>Despidos</h3><p>Despidos sin causa, con causa discutible o trabajo no registrado.</p><ul><li>Cálculo de indemnización por antigüedad y preaviso</li><li>Telegramas y cartas documento</li><li>Multas por empleo no registrado</li></ul><a class="btn red" href="#contacto" data-tipo="Despido">Consultar mi caso</a></div>
      </article>
    </div>
  </div>
</section>

<figure class="photo" id="photo">
  <picture><source srcset="{{ asset('assets/img/foto.webp') }}" type="image/webp"><img src="{{ asset('assets/img/foto.jpg') }}" alt="Abogado explicando un documento a un cliente que firma en el escritorio del estudio" width="1344" height="756" loading="lazy" decoding="async"></picture>
  <figcaption class="rv"><p>Le explicamos cada documento antes de que lo firme</p><span>Atención personal en el estudio de Pilar</span></figcaption>
</figure>

<section class="band steps" id="proceso" aria-labelledby="t-proceso">
  <div class="wrap">
    <div class="intro rv"><h2 id="t-proceso">Cómo trabajamos su caso</h2><p>Un proceso claro, con un abogado a cargo de principio a fin y comunicación permanente.</p></div>
    <ol class="line" id="line"><li class="fillbar" id="fill" aria-hidden="true"></li>
      <li class="step rv"><div class="dot" aria-hidden="true">1</div><h3>Consulta inicial</h3><p>Nos cuenta qué pasó, por WhatsApp, teléfono, email o en el estudio. Revisamos la documentación que tenga a mano.</p></li>
      <li class="step rv"><div class="dot" aria-hidden="true">2</div><h3>Análisis y estrategia</h3><p>Evaluamos el caso, estimamos el reclamo posible y le explicamos los pasos, tiempos y costos antes de empezar.</p></li>
      <li class="step rv"><div class="dot" aria-hidden="true">3</div><h3>Reclamo</h3><p>Iniciamos la instancia que corresponda: intimación, comisión médica, mediación o juicio.</p></li>
      <li class="step rv"><div class="dot" aria-hidden="true">4</div><h3>Seguimiento y cobro</h3><p>Le informamos cada novedad del expediente hasta el cobro de la indemnización.</p></li>
    </ol>
  </div>
</section>

<section class="band about" id="estudio" aria-labelledby="t-estudio">
  <div class="wrap">
    <div class="portrait rv"><picture><source srcset="{{ asset('assets/img/abogado.webp') }}" type="image/webp"><img src="{{ asset('assets/img/abogado.jpg') }}" alt="{{ $estudio['abogado'] }}, abogado en Pilar, en su estudio" width="864" height="1152" loading="lazy" decoding="async"></picture><span>{{ $estudio['abogado'] }}</span></div>
    <div class="rv">
      <h2 id="t-estudio">{{ $estudio['abogado'] }}</h2>
      @if (filled($estudio['matricula']))
        <p class="muted small matricula">Matrícula {{ $estudio['matricula'] }}</p>
      @endif
      <p class="lead">Abogado con estudio en Pilar, provincia de Buenos Aires. Acompañamos a trabajadores y víctimas de accidentes en cada etapa del reclamo, con atención personal y trato directo.</p>
      <p class="muted">Atendemos en {{ $estudio['zona'] }}, con consultas presenciales o a distancia.</p>
      <div class="facts"><div><b>Pilar</b><span>Atención presencial</span></div><div><b>WhatsApp</b><span>Respuesta en el día</span></div><div><b>A distancia</b><span>Consultas por videollamada</span></div></div>
    </div>
  </div>
</section>

<section class="band faq" id="faq" aria-labelledby="t-faq">
  <div class="wrap">
    <h2 class="rv" id="t-faq">Preguntas frecuentes</h2>
    @foreach ($estudio['faq'] as [$pregunta, $respuesta])
    <details class="rv"><summary>{{ $pregunta }}</summary><p>{{ $respuesta }}</p></details>
    @endforeach
  </div>
</section>

<section class="band contact" id="contacto" aria-labelledby="t-contacto">
  <div class="wrap">
    <div class="rv">
      <h2 id="t-contacto">Cuéntenos su caso</h2>
      <p class="lead">Lo llamamos para orientarlo sobre los próximos pasos.</p>
      <dl>
        <div><dt>WhatsApp y teléfono</dt><dd>@foreach ($estudio['telefonos'] as $tel)<a class="plain" href="https://wa.me/{{ $tel['whatsapp'] }}" target="_blank" rel="noopener noreferrer">{{ $tel['texto'] }}</a>@if (! $loop->last)<br>@endif @endforeach</dd></div>
        <div><dt>Email</dt><dd><a class="plain" href="mailto:{{ $estudio['email'] }}">{{ $estudio['email'] }}</a></dd></div>
        <div><dt>Dirección</dt><dd>{{ $estudio['direccion']['calle'] }}, {{ $estudio['direccion']['localidad'] }}<br><a class="small" href="{{ $estudio['direccion']['maps'] }}" target="_blank" rel="noopener noreferrer">Ver en Google Maps ↗</a></dd></div>
        <div><dt>Horario</dt><dd>{{ $estudio['horario'] }}</dd></div>
      </dl>
    </div>

    <form class="rv" id="form-contacto" method="POST" action="{{ route('contacto.enviar') }}" novalidate>
      @csrf
      <input type="hidden" name="_t" value="{{ $formToken }}">
      <p class="form-title">Envíe su consulta</p>

      <p class="status{{ session('contacto_error') ? ' error' : '' }}" id="form-status" role="status" aria-live="polite" @unless (session('contacto_ok') || session('contacto_error') || $errors->any()) hidden @endunless>{{ session('contacto_ok') ?? session('contacto_error') ?? ($errors->any() ? 'Revise los datos marcados.' : '') }}</p>

      <div class="hp" aria-hidden="true">
        <label>No completar este campo<input type="text" name="sitio_web" tabindex="-1" autocomplete="off"></label>
      </div>

      <label>Nombre y apellido
        <input name="nombre" required maxlength="80" autocomplete="name" value="{{ old('nombre') }}" @error('nombre') aria-invalid="true" @enderror>
        @error('nombre')<span class="field-error">{{ $message }}</span>@enderror
      </label>
      <label>Teléfono
        <input name="telefono" type="tel" required maxlength="25" autocomplete="tel" inputmode="tel" value="{{ old('telefono') }}" @error('telefono') aria-invalid="true" @enderror>
        @error('telefono')<span class="field-error">{{ $message }}</span>@enderror
      </label>
      <label><span>Email <span class="opt">(opcional)</span></span>
        <input name="email" type="email" maxlength="120" autocomplete="email" value="{{ old('email') }}" @error('email') aria-invalid="true" @enderror>
        @error('email')<span class="field-error">{{ $message }}</span>@enderror
      </label>
      <label>Tipo de caso
        <select name="tipo" id="tipo" required @error('tipo') aria-invalid="true" @enderror>
          @foreach ($estudio['tipos_caso'] as $tipo)
            <option @selected(old('tipo') === $tipo)>{{ $tipo }}</option>
          @endforeach
        </select>
        @error('tipo')<span class="field-error">{{ $message }}</span>@enderror
      </label>
      <label><span>Breve descripción <span class="opt">(opcional)</span></span>
        <textarea name="mensaje" rows="4" maxlength="2000" @error('mensaje') aria-invalid="true" @enderror>{{ old('mensaje') }}</textarea>
        @error('mensaje')<span class="field-error">{{ $message }}</span>@enderror
      </label>
      <button class="btn red" type="submit">Enviar consulta</button>
      <p class="privacy">Usamos sus datos solo para responder su consulta. La información que nos envía es confidencial.</p>
    </form>
  </div>
</section>
</main>

<footer>
  <div class="wrap">
    <span>{{ $estudio['nombre'] }} · <a href="{{ $estudio['direccion']['maps'] }}" target="_blank" rel="noopener noreferrer">{{ $estudio['direccion']['calle'] }}, {{ $estudio['direccion']['localidad'] }}</a> · {{ $estudio['horario_corto'] }}</span>
    <span>@foreach ($estudio['telefonos'] as $tel){{ $tel['texto'] }}@if (! $loop->last) · @endif @endforeach · <a href="mailto:{{ $estudio['email'] }}">{{ $estudio['email'] }}</a></span>
    <span class="legal">{{ $estudio['abogado'] }}@if (filled($estudio['matricula'])) · Matrícula {{ $estudio['matricula'] }}@endif · © {{ date('Y') }}</span>
  </div>
</footer>
<a class="wa" href="https://wa.me/{{ $estudio['telefonos'][0]['whatsapp'] }}" target="_blank" rel="noopener noreferrer" aria-label="Escribir por WhatsApp al {{ $estudio['telefonos'][0]['texto'] }}"><svg aria-hidden="true" focusable="false" width="28" height="28" viewBox="0 0 24 24" fill="#fff"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2zm5.3 14.1c-.2.6-1.3 1.2-1.8 1.2s-1 .2-3.4-.7a11.6 11.6 0 0 1-4.6-4.1c-.4-.6-1-1.7-1-3s.7-1.9 1-2.2.6-.3.8-.3h.6c.2 0 .4 0 .6.5l.9 2.1c0 .2.1.3 0 .5l-.4.6-.4.5c-.1.1-.3.3-.1.6a8 8 0 0 0 1.5 1.8 7 7 0 0 0 2.1 1.3c.3.1.4.1.6-.1l.8-1c.2-.3.4-.2.6-.1l2 .9c.3.2.4.2.5.4s0 .8-.3 1.1z"/></svg></a>
<script src="{{ \App\Support\Asset::url('assets/js/site.js') }}" defer></script>
@endsection
