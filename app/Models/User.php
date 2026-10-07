<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Enums\RoleEnum;
use Illuminate\Database\Eloquent\Relations\HasMany;

//#[Fillable(['name', 'email', 'password'])]
//#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'nom',
        'prenom',
        'email',
        'password',
        'revenu_mensuel',
        'solde',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',

            'password' => 'hashed',

            'role' => RoleEnum::class,

            'revenu_mensuel' => 'decimal:3',

            'solde' => 'decimal:3',
        ];
    }

    public function isUtilisateur(): bool
    {
        return $this->role === RoleEnum::UTILISATEUR;
    }

    public function isAdministrateur(): bool
    {
        return $this->role === RoleEnum::ADMINISTRATEUR;
    }

    public function tokensReinitialisation(): HasMany
    {
        return $this->hasMany(TokenReinitialisation::class);
    }
    //Ajouter les relation entre user et transactions , user et categories
    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    public function categories(): HasMany
    {
        return $this->hasMany(Categorie::class);
    }

    //sprint3
    public function budgets(): HasMany
    {
        return $this->hasMany(
            Budget::class
        );
    }


    public function objectifsEpargne(): HasMany
    {
        return $this->hasMany(
            ObjectifEpargne::class
        );
    }
}
