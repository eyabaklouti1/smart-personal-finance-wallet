<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use App\Enums\TypeCategorie;
use Illuminate\Validation\Rule;

class UpdateCategorieGlobaleRequest extends FormRequest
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
                                    TypeCategorie::GLOBALE->value
                                )
                                ->whereNull('user_id')
                    )
                    ->ignore(
                        $this->route(
                            'categories_globale'
                        )
                    ),
            ],
        ];
    }
    public function messages(): array
    {
        return [
            'nom.required' =>
                'Le nom de la catégorie est obligatoire.',

            'nom.unique' =>
                'Cette catégorie existe déjà dans la liste des catégories globales.',
        ];
    }
}
