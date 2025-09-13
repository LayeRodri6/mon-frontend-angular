<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CategorieRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'categorie' => ['required',
                'string',
                'max:255',
                Rule::unique('categories')->whereNull('deleted_at')]

        ];
    }

    public function messages()
    {
        return [
            'categorie.required' => 'Le nom de la catégorie est obligatoire',
            'categorie.string' => 'Le nom doit être une chaîne de caractères',
            'categorie.max' => 'Le nom ne doit pas dépasser 255 caractères',
            'categorie.unique' => 'Cette catégorie existe déjà'
        ];
    }
}
