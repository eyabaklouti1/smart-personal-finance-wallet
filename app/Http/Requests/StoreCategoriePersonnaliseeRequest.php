<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use App\Enums\TypeCategorie;
use Illuminate\Validation\Rule;


class StoreCategoriePersonnaliseeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }


    /**
     * Nettoyer le nom avant validation.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'nom' => trim((string) $this->nom),
        ]);
    }



    public function rules(): array
    {
        return [
            'nom' => [
                'required',
                'string',
                'max:100',

                /*
                 * Le même utilisateur ne peut pas avoir
                 * deux catégories personnalisées
                 * portant le même nom.
                 */
                Rule::unique('categories', 'nom')
                    ->where(
                        fn ($query) =>
                            $query
                                ->where(
                                    'type',
                                    TypeCategorie::PERSONNALISEE->value
                                )
                                ->where(
                                    'user_id',
                                    $this->user()->id
                                )
                    ),
            ],
        ];

        
    }

    public function messages(): array
    {
        return [
            'nom.required' => 'Le nom de la catégorie est obligatoire.',
            'nom.string' => 'Le nom de la catégorie doit être un texte.',
            'nom.max' => 'Le nom de la catégorie ne doit pas dépasser 100 caractères.',
            'nom.unique' =>'Cette catégorie existe déjà dans votre liste de catégories.',
        ];
    }
}
