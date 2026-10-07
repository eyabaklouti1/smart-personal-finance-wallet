<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class ObjectifEpargne extends Model
{
    use HasFactory, SoftDeletes;


    protected $table =
        'objectifs_epargne';


    /*
     * IMPORTANT :
     *
     * montant_actuel n'est PAS fillable.
     *
     * Il ne pourra donc pas être modifié
     * directement depuis un formulaire CRUD.
     */
    protected $fillable = [
        'user_id',
        'nom',
        'montant_cible',
        'date_limite',
    ];


    protected function casts(): array
    {
        return [
            'montant_cible' =>
                'decimal:3',

            'montant_actuel' =>
                'decimal:3',

            'date_limite' =>
                'date',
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
            Transaction::class,
            'objectif_epargne_id'
        );
    }
}