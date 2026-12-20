<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCarreraRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $carreraId = $this->route('carrera')?->id ?? $this->route('id');

        return [
            'codigo' => [
                'required',
                'string',
                'max:255',
                Rule::unique('carreras', 'codigo')->ignore($carreraId),
            ],
            'nombre' => [
                'required',
                'string',
                'max:255',
                Rule::unique('carreras', 'nombre')->ignore($carreraId),
            ],
            'estatus' => ['required', 'boolean'],
        ];
    }

    public function attributes(): array
    {
        return [
            'codigo' => 'código de carrera',
            'nombre' => 'nombre de la carrera',
            'estatus' => 'estatus',
        ];
    }

    public function messages(): array
    {
        return [
            'codigo.unique' => 'Ya existe una carrera registrada con ese código.',
            'nombre.unique' => 'Ya existe una carrera registrada con ese nombre.',
        ];
    }
}
