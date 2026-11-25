<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Livre extends Model
{
    use HasFactory;

    protected $fillable = [
        'genre_id',
        'titre',
        'slug',
        'auteur',
        'resume',
        'annee_publication',
        'nombre_exemplaires',
        'disponible',
        'date_acquisition',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'annee_publication' => 'integer',
            'nombre_exemplaires' => 'integer',
            'disponible' => 'boolean',
            'date_acquisition' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function genre(): BelongsTo
    {
        return $this->belongsTo(Genre::class);
    }

    public function motCles(): BelongsToMany
    {
        return $this->belongsToMany(MotCle::class, 'livre_mot_cle', 'livre_id', 'mot_cle_id')
            ->withTimestamps();
    }
}
