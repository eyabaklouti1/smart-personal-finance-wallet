<?php

namespace App\Models;

use App\Enums\TypeTransaction;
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
        'montant',
        'date',
        'type',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'montant' => 'decimal:3',
            'date' => 'date',
            'type' => TypeTransaction::class,
        ];
    }

    public function utilisateur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function categorie(): BelongsTo
    {
        return $this->belongsTo(Categorie::class);
    }
}