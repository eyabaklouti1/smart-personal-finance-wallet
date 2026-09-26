<?php

namespace App\Http\Requests;
use App\Enums\TypeTransaction;
use App\Enums\TypeCategorie;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTransactionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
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
                Rule::enum(TypeTransaction::class),
            ],

            'categorie_id' => [
                'required',
                'integer',

                Rule::exists('categories', 'id')
                    ->where(function ($query) {

                        $query->where(function ($query) {
                            $query
                                ->where(
                                    'type',
                                    TypeCategorie::GLOBALE->value
                                )
                                ->whereNull('user_id');
                        })

                        ->orWhere(function ($query) {
                            $query
                                ->where(
                                    'type',
                                    TypeCategorie::PERSONNALISEE->value
                                )
                                ->where(
                                    'user_id',
                                    $this->user()->id
                                );
                        });
                    }),
            ],

           'description' => [
                'required',
                'string',
                'max:1000',
            ],
        ];
    }
    public function messages(): array
{
    return [
        'montant.decimal' =>
            'Le montant ne peut pas contenir plus de 3 décimales.',
        'date.before_or_equal' =>
            'La date de la transaction ne peut pas être dans le futur.',
        'description.required' =>
            'La description de la transaction est obligatoire.',
    ];
}
}
