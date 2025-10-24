<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ValidationVehiculoRequest extends FormRequest
{
    /**
     * Determina si el usuario está autorizado.
     */
    public function authorize(): bool
    {
        return true; // Puedes cambiarlo según tus necesidades de autorización
    }

    /**
     * Reglas de validación para registrar un vehículo.
     */
    public function rules(): array
    {
        return [
            'marca' => ['required', 'string', 'max:255'],
            'modelo' => ['required', 'string', 'max:255'],
            'anio' => ['required', 'integer', 'between:1900,2025'], // Ajusta el rango si quieres
            'color' => ['required', 'string', 'max:7'], // max 7 porque es un código hexadecimal tipo #ffffff
        ];
    }

    /**
     * Mensajes personalizados para los errores.
     */
    public function messages(): array
    {
        return [
            'marca.required' => 'La marca del vehículo es obligatoria.',
            'marca.string' => 'La marca debe ser un texto.',
            'marca.max' => 'La marca no debe exceder los 255 caracteres.',

            'modelo.required' => 'El modelo del vehículo es obligatorio.',
            'modelo.string' => 'El modelo debe ser un texto.',
            'modelo.max' => 'El modelo no debe exceder los 255 caracteres.',

            'anio.required' => 'El año del vehículo es obligatorio.',
            'anio.integer' => 'El año debe ser un número entero.',
            'anio.between' => 'El año debe estar entre 1900 y 2025.',

            'color.required' => 'El color es obligatorio.',
            'color.string' => 'El color debe ser un texto válido.',
            'color.max' => 'El color no debe exceder los 7 caracteres.',
        ];
    }
}
