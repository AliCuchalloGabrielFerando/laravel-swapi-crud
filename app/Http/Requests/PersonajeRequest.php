<?php

namespace App\Http\Requests;

use App\Enums\Genero;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PersonajeRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nombre' => ['required', 'string', 'min:3', 'max:100'],
            'altura' => ['nullable', 'integer', 'min:1', 'max:300'],
            'masa' => ['nullable', 'integer', 'min:1', 'max:500'],
            'color_cabello' => ['nullable', 'string', 'max:100'],
            'color_ojos' => ['nullable', 'string', 'max:100'],
            'planeta_origen' => ['nullable', 'string', 'max:100'],
            'genero' => ['required', Rule::enum(Genero::class)],
        ];
    }

    public function messages(): array
    {
        return [
            'nombre.required' => 'El nombre es obligatorio.',
            'nombre.string' => 'El nombre debe ser una cadena de texto.',
            'nombre.min' => 'El nombre debe tener al menos :min caracteres.',
            'nombre.max' => 'El nombre no puede tener más de :max caracteres.',
            'altura.integer' => 'La altura debe ser un número entero.',
            'altura.max' => 'La altura no puede ser mayor que :max.',
            'masa.integer' => 'La masa debe ser un número entero.',
            'masa.max' => 'La masa no puede ser mayor que :max.',
            'color_cabello.string' => 'El color de cabello debe ser una cadena de texto.',
            'color_cabello.max' => 'El color de cabello no puede tener más de :max caracteres.',
            'color_ojos.string' => 'El color de ojos debe ser una cadena de texto.',
            'color_ojos.max' => 'El color de ojos no puede tener más de :max caracteres.',
            'planeta_origen.string' => 'El planeta de origen debe ser una cadena de texto.',
            'planeta_origen.max' => 'El planeta de origen no puede tener más de :max caracteres.',
            'genero.required' => 'El género es obligatorio.',
            'genero.enum' => 'El género seleccionado no es válido.',
        ];
    }
}
