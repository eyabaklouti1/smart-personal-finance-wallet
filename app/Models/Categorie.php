<?php

namespace App\Models;

use App\Enums\TypeCategorie;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Categorie extends Model
{
    protected $fillable = [
        'nom',
        'type',
        'user_id',
    ];

    protected function casts(): array
    {
        return [
            'type' => TypeCategorie::class,
        ];
    }

    public function utilisateur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    public function estGlobale(): bool
    {
        return $this->type === TypeCategorie::GLOBALE;
    }

    public function estPersonnalisee(): bool
    {
        return $this->type === TypeCategorie::PERSONNALISEE;
    }
}