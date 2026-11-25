<?php

namespace App\Http\Requests\Api;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class IndexLivreRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'per_page' => ['nullable', 'integer', 'min:1', 'max:50'],
            'genre' => ['nullable', 'string', 'exists:genres,slug'],
            'mot_cle' => ['nullable', 'string', 'exists:mot_cles,slug'],
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'per_page.min' => 'Le champ nombre par page doit être au moins 1.',
            'per_page.max' => 'Le champ nombre par page ne peut pas dépasser 50.',
            'genre.exists' => 'La valeur sélectionnée pour le champ genre est invalide.',
            'mot_cle.exists' => 'La valeur sélectionnée pour le champ mot-clé est invalide.',
        ];
    }
}
