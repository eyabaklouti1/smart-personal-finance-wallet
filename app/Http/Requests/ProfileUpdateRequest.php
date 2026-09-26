<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest
{
    public function rules(): array
    {
        $rules = [
            'nom' => [
                'required',
                'string',
                'max:255',
            ],

            'prenom' => [
                'required',
                'string',
                'max:255',
            ],

            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',

                Rule::unique('users', 'email')
                    ->ignore($this->user()->id),
            ],
        ];

        /*
         * Les informations financières concernent
         * uniquement les utilisateurs.
         */
        if ($this->user()->isUtilisateur()) {

            $rules['revenu_mensuel'] = [
                'required',
                'numeric',
                'decimal:0,3',
                'min:0',
            ];

            $rules['solde'] = [
                'prohibited', //solde  → non modifiable depuis le profil

            ];
        } else {

            /*
             * Empêche un administrateur d'envoyer
             * manuellement ces champs.
             */
            $rules['revenu_mensuel'] = [
                'prohibited',
            ];

            $rules['solde'] = [
                'prohibited',
            ];
        }

        return $rules;
    }
}
