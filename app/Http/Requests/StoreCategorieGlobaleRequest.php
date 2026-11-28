<?php

namespace App\Http\Requests;

use App\Enums\TypeCategorie;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCategorieGlobaleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdministrateur()
        ?? false;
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
                /*
                 * Pas deux catégories globales
                 * avec le même nom.
                 */
                Rule::unique('categories', 'nom')
                    ->where(
                        fn ($query) => $query
                            ->where(
                                'type',
                                TypeCategorie::GLOBALE->value
                            )
                            ->whereNull('user_id')
                    ),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'nom.required' => 'Le nom de la catégorie est obligatoire.',

            'nom.max' => 'Le nom de la catégorie ne doit pas dépasser 100 caractères.',

            'nom.unique' => 'Cette catégorie existe déjà dans la liste des catégories globales.',
        ];
    }
}
