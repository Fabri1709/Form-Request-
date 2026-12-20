<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePrelacionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $prelacionId = $this->route('prelacion')?->id ?? $this->route('id');

        return [
            'id_carrera' => ['required', 'integer', 'exists:carreras,id'],
            'id_materia_prelada' => [
                'required',
                'integer',
                'exists:materias,id',
                'different:id_materia_preladora',
            ],
            'id_materia_preladora' => [
                'required',
                'integer',
                'exists:materias,id',
                Rule::unique('prelaciones', 'id_materia_preladora')
                    ->where(fn ($query) => $query
                        ->where('id_carrera', $this->input('id_carrera'))
                        ->where('id_materia_prelada', $this->input('id_materia_prelada'))
                    )
                    ->ignore($prelacionId),
            ],
            'estatus' => ['required', 'boolean'],
        ];
    }

    public function attributes(): array
    {
        return [
            'id_carrera' => 'carrera',
            'id_materia_prelada' => 'materia prelada',
            'id_materia_preladora' => 'materia preladora',
            'estatus' => 'estatus',
        ];
    }

    public function messages(): array
    {
        return [
            'id_materia_prelada.different' => 'La materia prelada y la materia preladora deben ser distintas.',
            'id_materia_preladora.unique' => 'Esta prelación ya existe para la carrera seleccionada.',
        ];
    }
}
