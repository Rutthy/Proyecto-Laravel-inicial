<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ValidationVehiculoUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'marca' => ['required', 'string', 'max:255'],
            'modelo' => ['required', 'string', 'max:255'],
            'anio' => ['required', 'integer', 'between:1900,2025'], // Rango ajustable
            'color' => ['required', 'string', 'max:7'], // Código hexadecimal
        ];
    }

    public function messages(): array
    {
        return [
            'marca.required' => 'El campo marca es obligatorio.',
            'marca.string' => 'El campo marca debe ser texto.',
            'marca.max' => 'El campo marca no debe superar los 255 caracteres.',

            'modelo.required' => 'El campo modelo es obligatorio.',
            'modelo.string' => 'El campo modelo debe ser texto.',
            'modelo.max' => 'El campo modelo no debe superar los 255 caracteres.',

            'anio.required' => 'El campo año es obligatorio.',
            'anio.integer' => 'El campo año debe ser un número entero.',
            'anio.between' => 'El campo año debe estar entre 1900 y 2025.',

            'color.required' => 'El campo color es obligatorio.',
            'color.string' => 'El campo color debe ser texto.',
            'color.max' => 'El campo color no debe superar los 7 caracteres.',
        ];
    }
}
