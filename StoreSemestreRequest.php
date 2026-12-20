<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreSemestreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $semestreId = $this->route('semestre')?->id ?? $this->route('id');

        return [
            'nombre' => [
                'required',
                'string',
                'max:255',
                Rule::unique('semestres', 'nombre')->ignore($semestreId),
            ],
            'estatus' => ['required', 'boolean'],
        ];
    }

    public function attributes(): array
    {
        return [
            'nombre' => 'nombre del semestre',
            'estatus' => 'estatus',
        ];
    }

    public function messages(): array
    {
        return [
            'nombre.unique' => 'Ese semestre ya se encuentra registrado.',
        ];
    }
}
