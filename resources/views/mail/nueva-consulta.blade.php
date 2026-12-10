Nueva consulta desde el sitio web

Nombre:    {!! $datos['nombre'] !!}
Teléfono:  {!! $datos['telefono'] !!}
Email:     {!! ($datos['email'] ?? null) ?: '(no indicó)' !!}
Tipo:      {!! $datos['tipo'] !!}

Descripción:
{!! ($datos['mensaje'] ?? null) ?: '(sin descripción)' !!}

--
Enviado el {!! now()->format('d/m/Y H:i') !!} desde la IP {!! $ip !!}.
Para responder, use el teléfono o el botón Responder (si dejó su email).
