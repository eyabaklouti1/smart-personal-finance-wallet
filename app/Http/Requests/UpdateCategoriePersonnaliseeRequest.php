<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use App\Enums\TypeCategorie;
use Illuminate\Validation\Rule;

class UpdateCategoriePersonnaliseeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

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
                Rule::unique(
                        'categories',
                        'nom'
                    )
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
                        )
                        ->ignore(
                            $this->route(
                                'categories_personnalisee'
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
            'nom.unique' =>
                'Cette catégorie existe déjà dans votre liste de catégories.',
        ];
    }
}
