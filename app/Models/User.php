<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Enums\RoleEnum;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

// #[Fillable(['name', 'email', 'password'])]
// #[Hidden(['password', 'remember_token'])]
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

            // Gestion des utilisateurs
            'is_active' => 'boolean',
            'suspended_at' => 'datetime',
        ];
    }

    // Vérification du rôle utilisateur
    public function isUtilisateur(): bool
    {
        return $this->role === RoleEnum::UTILISATEUR;
    }

    // Vérification du rôle administrateur
    public function isAdministrateur(): bool
    {
        return $this->role === RoleEnum::ADMINISTRATEUR;
    }

    // Vérification du statut du compte
    public function isActive(): bool
    {
        return (bool) $this->is_active;
    }

    // Relation avec les tokens de réinitialisation
    public function tokensReinitialisation(): HasMany
    {
        return $this->hasMany(TokenReinitialisation::class);
    }

    // Relation avec les transactions
    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    // Relation avec les catégories
    public function categories(): HasMany
    {
        return $this->hasMany(Categorie::class);
    }

    // Relations Sprint 3
    public function budgets(): HasMany
    {
        return $this->hasMany(Budget::class);
    }

    public function objectifsEpargne(): HasMany
    {
        return $this->hasMany(ObjectifEpargne::class);
    }
}