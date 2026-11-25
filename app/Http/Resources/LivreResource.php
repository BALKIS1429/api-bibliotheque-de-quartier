<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LivreResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'titre' => $this->titre,
            'slug' => $this->slug,
            'auteur' => $this->auteur,
            'resume' => $this->resume,
            'annee_publication' => $this->annee_publication,
            'nombre_exemplaires' => $this->nombre_exemplaires,
            'disponible' => $this->disponible,
            'date_acquisition' => $this->date_acquisition?->toDateString(),
            'genre' => new GenreResource($this->whenLoaded('genre')),
            'mot_cles' => MotCleResource::collection($this->whenLoaded('motCles')),
            'proprietaire' => $this->whenLoaded('user', fn () => $this->user->name),
            'cree_le' => $this->created_at?->toIso8601String(),
        ];
    }
}
