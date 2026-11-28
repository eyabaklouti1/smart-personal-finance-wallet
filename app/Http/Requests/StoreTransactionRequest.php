<?php

namespace App\Http\Requests;

use App\Enums\TypeCategorie;
use App\Enums\TypeTransaction;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTransactionRequest extends FormRequest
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

            'date' => [
                'required',
                'date',
                'before_or_equal:today',
            ],

            'type' => [
                'required',
                Rule::enum(
                    TypeTransaction::class
                ),
            ],

            'categorie_id' => [
                'required',
                'integer',

                Rule::exists(
                    'categories',
                    'id'
                )->where(
                    function ($query) {

                        /*
                         * Une transaction manuelle
                         * ne peut jamais utiliser
                         * une catégorie système.
                         */
                        $query
                            ->where(
                                'is_system',
                                false
                            )
                            ->where(
                                function ($query) {

                                    /*
                                     * Catégorie globale.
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
                                     * Ou catégorie personnalisée
                                     * appartenant au user.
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
            ],

            'description' => [
                'required',
                'string',
                'max:1000',
            ],

            /*
             * Champs réservés au système.
             */
            'origine' => [
                'prohibited',
            ],

            'objectif_epargne_id' => [
                'prohibited',
            ],
        ];
    }

    public function messages(): array
    {
        return [

            'montant.decimal' => 'Le montant ne peut pas contenir plus de 3 décimales.',

            'montant.gt' => 'Le montant doit être strictement positif.',

            'date.before_or_equal' => 'La date de la transaction ne peut pas être dans le futur.',

            'categorie_id.exists' => 'La catégorie sélectionnée n’est pas disponible.',

            'description.required' => 'La description de la transaction est obligatoire.',

            'origine.prohibited' => 'L’origine de la transaction est gérée automatiquement par le système.',

            'objectif_epargne_id.prohibited' => 'Le lien avec un objectif d’épargne est géré automatiquement par le système.',
        ];
    }
}
