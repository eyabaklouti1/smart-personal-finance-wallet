<?php

namespace App\Models;

use App\Enums\TypeCategorie;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Categorie extends Model
{
    /*
     * Nom officiel de la catégorie technique
     * utilisée par les mouvements d'épargne.
     */
    public const NOM_CATEGORIE_EPARGNE =
        'Objectif d’épargne';


    protected $fillable = [
        'nom',
        'type',
        'user_id',
        'is_system',
    ];


    protected function casts(): array
    {
        return [
            'type' =>
                TypeCategorie::class,

            'is_system' =>
                'boolean',
        ];
    }


    public function utilisateur(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'user_id'
        );
    }


    public function transactions(): HasMany
    {
        return $this->hasMany(
            Transaction::class
        );
    }


    public function budgets(): HasMany
    {
        return $this->hasMany(
            Budget::class
        );
    }


    public function estGlobale(): bool
    {
        return $this->type ===
            TypeCategorie::GLOBALE;
    }


    public function estPersonnalisee(): bool
    {
        return $this->type ===
            TypeCategorie::PERSONNALISEE;
    }


    public function estSysteme(): bool
    {
        return $this->is_system;
    }
}