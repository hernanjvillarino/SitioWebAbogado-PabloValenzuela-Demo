<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NuevaConsulta extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * @param  array{nombre:string,telefono:string,email:?string,tipo:string,mensaje:?string}  $datos
     */
    public function __construct(public array $datos, public string $ip)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Nueva consulta web: '.$this->datos['tipo'].' · '.$this->datos['nombre'],
            replyTo: ! empty($this->datos['email'])
                ? [new Address($this->datos['email'], $this->datos['nombre'])]
                : [],
        );
    }

    public function content(): Content
    {
        // Solo texto plano: no se interpreta HTML de lo que escribió el visitante.
        return new Content(text: 'mail.nueva-consulta');
    }
}
