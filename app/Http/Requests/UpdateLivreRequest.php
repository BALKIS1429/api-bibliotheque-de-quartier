<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateLivreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->can('update', $this->route('livre')) ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'titre' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', Rule::unique('livres', 'slug')->ignore($this->route('livre'))],
            'auteur' => ['required', 'string', 'max:255'],
            'resume' => ['nullable', 'string'],
            'annee_publication' => ['required', 'integer', 'min:1500', 'max:2100'],
            'nombre_exemplaires' => ['required', 'integer', 'min:1', 'max:100'],
            'disponible' => ['sometimes', 'boolean'],
            'date_acquisition' => ['nullable', 'date'],
            'genre_id' => ['required', 'integer', 'exists:genres,id'],
            'mot_cles' => ['nullable', 'array'],
            'mot_cles.*' => ['integer', 'exists:mot_cles,id'],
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
            'titre.required' => 'Le champ titre est obligatoire.',
            'titre.max' => 'Le titre ne peut pas dépasser 255 caractères.',
            'slug.required' => 'Le champ slug est obligatoire.',
            'slug.unique' => 'La valeur du champ slug est déjà utilisée.',
            'auteur.required' => 'Le champ auteur est obligatoire.',
            'annee_publication.required' => 'Le champ année de publication est obligatoire.',
            'annee_publication.integer' => 'Le champ année de publication doit être un nombre entier.',
            'annee_publication.min' => 'Le champ année de publication doit être au moins 1500.',
            'nombre_exemplaires.required' => 'Le champ nombre d\'exemplaires est obligatoire.',
            'nombre_exemplaires.integer' => 'Le champ nombre d\'exemplaires doit être un nombre entier.',
            'nombre_exemplaires.min' => 'Le champ nombre d\'exemplaires doit être au moins 1.',
            'disponible.boolean' => 'Le champ disponibilité doit être vrai ou faux.',
            'date_acquisition.date' => 'Le champ date d\'acquisition doit être une date valide.',
            'genre_id.required' => 'Le champ genre est obligatoire.',
            'genre_id.exists' => 'Le genre sélectionné est invalide.',
            'mot_cles.array' => 'Le champ mots-clés doit être une liste.',
            'mot_cles.*.exists' => 'Un des mots-clés sélectionnés est invalide.',
        ];
    }
}
