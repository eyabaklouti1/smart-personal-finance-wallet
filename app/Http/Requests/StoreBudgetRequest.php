<?php

namespace App\Http\Requests;

use App\Enums\TypeCategorie;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreBudgetRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isUtilisateur()
            ?? false;
    }


    public function rules(): array
    {
        return [

            'categorie_id' => [
                'required',
                'integer',

                /*
                 * La catégorie doit exister,
                 * ne pas être système,
                 * et être accessible au user.
                 */
                Rule::exists(
                    'categories',
                    'id'
                )->where(
                    function ($query) {

                        $query
                            ->where(
                                'is_system',
                                false
                            )
                            ->where(
                                function ($query) {

                                    /*
                                     * Globale normale.
                                     */
                                    $query->where(
                                        function ($query) {

                                            $query
                                                ->where(
                                                    'type',
                                                    TypeCategorie::GLOBALE->value
                                                )
                                                ->whereNull(
                                                    'user_id'
                                                );
                                        }
                                    )

                                    /*
                                     * Ou personnelle.
                                     */
                                    ->orWhere(
                                        function ($query) {

                                            $query
                                                ->where(
                                                    'type',
                                                    TypeCategorie::PERSONNALISEE->value
                                                )
                                                ->where(
                                                    'user_id',
                                                    $this->user()->id
                                                );
                                        }
                                    );
                                }
                            );
                    }
                ),

                /*
                 * Un seul budget actif :
                 *
                 * user
                 * + catégorie
                 * + mois
                 */
                Rule::unique(
                    'budgets',
                    'categorie_id'
                )
                    ->where(
                        fn ($query) =>
                            $query
                                ->where(
                                    'user_id',
                                    $this->user()->id
                                )
                                ->where(
                                    'mois',
                                    $this->input('mois')
                                )
                                ->whereNull(
                                    'deleted_at'
                                )
                    ),
            ],


            'montant_limite' => [
                'required',
                'numeric',
                'decimal:0,3',
                'gt:0',
            ],


            /*
             * Format :
             *
             * 2026-10
             */
            'mois' => [
                'required',
                'regex:/^\d{4}-(0[1-9]|1[0-2])$/',
            ],
        ];
    }


    public function messages(): array
    {
        return [

            'categorie_id.required' =>
                'La catégorie est obligatoire.',

            'categorie_id.exists' =>
                'La catégorie sélectionnée n’est pas disponible.',

            'categorie_id.unique' =>
                'Un budget existe déjà pour cette catégorie et ce mois.',


            'montant_limite.required' =>
                'Le montant limite est obligatoire.',

            'montant_limite.gt' =>
                'Le montant limite doit être strictement positif.',

            'montant_limite.decimal' =>
                'Le montant limite ne peut pas contenir plus de 3 décimales.',


            'mois.required' =>
                'Le mois est obligatoire.',

            'mois.regex' =>
                'Le mois doit être au format AAAA-MM.',
        ];
    }
}