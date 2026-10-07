<?php

namespace App\Models;

use App\Enums\OrigineTransaction;
use App\Enums\TypeTransaction;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Transaction extends Model
{
    use HasFactory, SoftDeletes;


    protected $fillable = [
        'user_id',
        'categorie_id',
        'objectif_epargne_id',
        'montant',
        'date',
        'type',
        'origine',
        'description',
    ];


    protected function casts(): array
    {
        return [
            'montant' =>
                'decimal:3',

            'date' =>
                'date',

            'type' =>
                TypeTransaction::class,

            'origine' =>
                OrigineTransaction::class,
        ];
    }


    public function utilisateur(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'user_id'
        );
    }


    public function categorie(): BelongsTo
    {
        return $this->belongsTo(
            Categorie::class
        );
    }


    public function objectifEpargne(): BelongsTo
    {
        return $this
            ->belongsTo(
                ObjectifEpargne::class,
                'objectif_epargne_id'
            )
            ->withTrashed(); //L’objectif est soft-deleted, mais une ancienne transaction doit toujours pouvoir savoir :
                            //Cette transaction concernait PC Gaming
    }


    /*
     * Transactions financières saisies
     * manuellement par l'utilisateur.
     */
    public function scopeManuelles(
        Builder $query
    ): Builder {

        return $query->where(
            'origine',
            OrigineTransaction::MANUELLE->value
        );
    }


    /*
     * Transactions générées par
     * les objectifs d'épargne.
     */
    public function scopeObjectifEpargne(
        Builder $query
    ): Builder {

        return $query->where(
            'origine',
            OrigineTransaction::OBJECTIF_EPARGNE->value
        );
    }
}