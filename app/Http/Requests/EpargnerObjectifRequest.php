<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EpargnerObjectifRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isUtilisateur()
            ?? false;
    }


    public function rules(): array
    {
        return [
            'montant' => [
                'required',
                'numeric',
                'decimal:0,3',
                'gt:0',
            ],
        ];
    }


    public function messages(): array
    {
        return [
            'montant.gt' =>
                'Le montant à épargner doit être strictement positif.',
        ];
    }
}