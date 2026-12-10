<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ContactoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Quita caracteres de control (evita inyección de cabeceras y texto basura).
     */
    protected function prepareForValidation(): void
    {
        $limpiar = fn ($v, bool $multilinea = false) => is_string($v)
            ? trim(preg_replace($multilinea ? '/[^\P{C}\n\t]/u' : '/\p{C}/u', '', str_replace("\r\n", "\n", $v)) ?? '')
            : $v;

        $this->merge([
            'nombre' => $limpiar($this->input('nombre')),
            'telefono' => $limpiar($this->input('telefono')),
            'email' => $limpiar($this->input('email')),
            'tipo' => $limpiar($this->input('tipo')),
            'mensaje' => $limpiar($this->input('mensaje'), true),
        ]);
    }

    public function rules(): array
    {
        return [
            'nombre' => ['required', 'string', 'min:2', 'max:80', "regex:/^[\pL\pM\s'.\-]+$/u"],
            'telefono' => ['required', 'string', 'min:6', 'max:25', 'regex:/^[0-9+()\s\-]+$/'],
            'email' => ['nullable', 'string', 'max:120', 'email:rfc,strict'],
            'tipo' => ['required', 'string', Rule::in(config('estudio.tipos_caso'))],
            'mensaje' => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'nombre.required' => 'Ingrese su nombre y apellido.',
            'nombre.min' => 'El nombre es demasiado corto.',
            'nombre.max' => 'El nombre es demasiado largo.',
            'nombre.regex' => 'El nombre solo puede tener letras y espacios.',
            'telefono.required' => 'Ingrese un teléfono de contacto.',
            'telefono.min' => 'El teléfono parece incompleto.',
            'telefono.max' => 'El teléfono es demasiado largo.',
            'telefono.regex' => 'El teléfono solo puede tener números, espacios y los signos + - ( ).',
            'email.email' => 'El email no es válido.',
            'email.max' => 'El email es demasiado largo.',
            'tipo.required' => 'Elija el tipo de caso.',
            'tipo.in' => 'Elija un tipo de caso de la lista.',
            'mensaje.max' => 'La descripción puede tener hasta 2000 caracteres.',
        ];
    }
}
