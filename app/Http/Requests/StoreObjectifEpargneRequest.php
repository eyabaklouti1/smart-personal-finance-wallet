<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreObjectifEpargneRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isUtilisateur()
            ?? false;
    }


    public function rules(): array
    {
        return [

            'nom' => [
                'required',
                'string',
                'max:120',
            ],


            'montant_cible' => [
                'required',
                'numeric',
                'decimal:0,3',
                'gt:0',
            ],


            'date_limite' => [
                'required',
                'date',
            ],
        ];
    }


    public function messages(): array
    {
        return [

            'nom.required' =>
                'Le nom de l’objectif est obligatoire.',

            'montant_cible.required' =>
                'Le montant cible est obligatoire.',

            'montant_cible.gt' =>
                'Le montant cible doit être strictement positif.',

            'montant_cible.decimal' =>
                'Le montant cible ne peut pas contenir plus de 3 décimales.',

            'date_limite.required' =>
                'La date limite est obligatoire.',
        ];
    }
}