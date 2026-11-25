<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class MotCle extends Model
{
    use HasFactory;

    protected $table = 'mot_cles';

    protected $fillable = [
        'nom',
        'slug',
    ];

    public function livres(): BelongsToMany
    {
        return $this->belongsToMany(Livre::class, 'livre_mot_cle', 'mot_cle_id', 'livre_id')
            ->withTimestamps();
    }
}
