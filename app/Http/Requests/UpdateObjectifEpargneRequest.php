<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateObjectifEpargneRequest extends FormRequest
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


            /*
             * Protection :
             *
             * le formulaire ne peut jamais
             * modifier directement
             * montant_actuel.
             */
            'montant_actuel' => [
                'prohibited',
            ],
        ];
    }
}