<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMateriaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $materiaId = $this->route('materia')?->id ?? $this->route('id');

        return [
            'codigo' => [
                'required',
                'string',
                'max:255',
                Rule::unique('materias', 'codigo')->ignore($materiaId),
            ],
            'nombre' => ['required', 'string', 'max:255'],
            'unidades_creditos' => ['required', 'integer', 'min:0', 'max:30'],
            'id_tipo_materia' => ['required', 'integer', 'exists:tipo_materia,id'],
            'estatus' => ['required', 'boolean'],
        ];
    }

    public function attributes(): array
    {
        return [
            'codigo' => 'código',
            'nombre' => 'nombre de la materia',
            'unidades_creditos' => 'unidades de crédito',
            'id_tipo_materia' => 'tipo de materia',
            'estatus' => 'estatus',
        ];
    }

    public function messages(): array
    {
        return [
            'codigo.unique' => 'Ya existe una materia registrada con ese código.',
            'id_tipo_materia.exists' => 'El tipo de materia seleccionado no es válido.',
        ];
    }
}
