<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePensumRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $pensumId = $this->route('pensum')?->id ?? $this->route('id');

        return [
            'id_carrera' => ['required', 'integer', 'exists:carreras,id'],
            'id_semestre' => ['required', 'integer', 'exists:semestres,id'],
            'id_materia' => [
                'required',
                'integer',
                'exists:materias,id',
                Rule::unique('pensums', 'id_materia')
                    ->where(fn ($query) => $query
                        ->where('id_carrera', $this->input('id_carrera'))
                        ->where('id_semestre', $this->input('id_semestre'))
                    )
                    ->ignore($pensumId),
            ],
            'estatus' => ['required', 'boolean'],
        ];
    }

    public function attributes(): array
    {
        return [
            'id_carrera' => 'carrera',
            'id_semestre' => 'semestre',
            'id_materia' => 'materia',
            'estatus' => 'estatus',
        ];
    }

    public function messages(): array
    {
        return [
            'id_materia.unique' => 'Esta materia ya está asignada a ese semestre en la carrera seleccionada.',
        ];
    }
}
