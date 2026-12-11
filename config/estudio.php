<?php

/*
|--------------------------------------------------------------------------
| Datos del estudio
|--------------------------------------------------------------------------
| Todo lo que se muestra en el sitio (teléfonos, dirección, mail, matrícula)
| se edita acá o en el archivo .env, sin tocar las vistas.
*/

return [

    'nombre' => 'Estudio Jurídico Valenzuela y Asoc.',
    'abogado' => 'Dr. Pablo Matías Valenzuela',

    // Matrícula profesional. Completar en .env: ESTUDIO_MATRICULA="T° XX F° XXX CAXXX"
    // Mientras esté vacía no se muestra en el sitio.
    'matricula' => env('ESTUDIO_MATRICULA', ''),

    // Casilla que recibe las consultas del formulario y que se muestra en el sitio.
    'email' => env('ESTUDIO_EMAIL', 'info@estudiovalenzuela.com.ar'),

    'telefonos' => [
        ['texto' => '11 3031-3907', 'whatsapp' => '5491130313907'],
        ['texto' => '11 3182-6193', 'whatsapp' => '5491131826193'],
    ],

    'direccion' => [
        'calle' => 'Pedro Lagrave 684',
        'localidad' => 'Pilar',
        'provincia' => 'Buenos Aires',
        'cp' => '',
        'maps' => 'https://www.google.com/maps/search/?api=1&query=Pedro+Lagrave+684%2C+Pilar%2C+Buenos+Aires',
    ],

    'horario' => 'Lunes a viernes de 9 a 17 h',
    'horario_corto' => 'Lun a vie 9 a 17 h',
    'zona' => 'Pilar y CABA',

    'tipos_caso' => [
        'Accidente laboral',
        'Accidente de tránsito',
        'Despido',
        'Otro',
    ],

    // Textos para buscadores y para cuando se comparte el link (WhatsApp, Facebook).
    'seo' => [
        'titulo' => 'Abogados en Pilar: accidentes laborales, de tránsito y despidos | Estudio Valenzuela',
        'descripcion' => 'Reclamamos su indemnización por accidente laboral (ART), de tránsito o despido. Estudio jurídico en Pilar con atención en Pilar y CABA. Consulte por WhatsApp.',
        'titulo_compartir' => 'Estudio Jurídico Valenzuela · Abogados en Pilar',
        'descripcion_compartir' => 'Accidentes laborales, de tránsito y despidos. Le explicamos sus opciones con claridad. Atención en Pilar y CABA.',
    ],

    // Preguntas frecuentes (se muestran en la página y se informan a Google).
    'faq' => [
        ['¿Cuánto cuesta la primera consulta?', 'En la primera consulta conocemos su caso y le explicamos sus opciones. Antes de iniciar cualquier reclamo le informamos con claridad cómo se acuerdan los honorarios.'],
        ['¿Qué hago si la ART rechazó mi accidente?', 'El rechazo puede discutirse. Guarde la notificación y toda la documentación médica, y consúltenos lo antes posible porque hay plazos para actuar.'],
        ['Me despidieron, ¿qué tengo que firmar?', 'No firme nada sin asesorarse. Antes de responder un telegrama o aceptar una liquidación, revisemos juntos si los montos son correctos.'],
        ['¿Tengo que viajar al estudio?', 'No es necesario. Podemos avanzar por WhatsApp, videollamada y correo electrónico, y coordinar una reunión presencial en Pilar cuando haga falta.'],
    ],

    // Tiempo mínimo (segundos) entre que se carga la página y se envía el
    // formulario. Los robots suelen enviar en menos de 1 segundo.
    'tiempo_minimo_formulario' => 3,
];
