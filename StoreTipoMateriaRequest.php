<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTipoMateriaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $tipoMateriaId = $this->route('tipo_materia')?->id ?? $this->route('id');

        return [
            'nombre' => [
                'required',
                'string',
                Rule::in(['Teórica', 'Práctica', 'Laboratorio']),
                Rule::unique('tipo_materia', 'nombre')->ignore($tipoMateriaId),
            ],
            'estatus' => ['required', 'boolean'],
        ];
    }

    public function attributes(): array
    {
        return [
            'nombre' => 'tipo de materia',
            'estatus' => 'estatus',
        ];
    }

    public function messages(): array
    {
        return [
            'nombre.in' => 'El tipo de materia debe ser Teórica, Práctica o Laboratorio.',
            'nombre.unique' => 'Este tipo de materia ya está registrado.',
        ];
    }
}
