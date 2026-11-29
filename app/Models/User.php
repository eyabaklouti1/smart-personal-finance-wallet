<?php

namespace App\Models;

use App\Enums\RoleEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use InvalidArgumentException;
use JsonException;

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
            'role' => 'array',
            'revenu_mensuel' => 'decimal:3',
            'solde' => 'decimal:3',
            'is_active' => 'boolean',
            'suspended_at' => 'datetime',
        ];
    }

    /**
     * Normaliser et valider les rôles avant leur enregistrement.
     *
     * Accepte un RoleEnum, une chaîne ou un tableau de rôles.
     *
     * @throws InvalidArgumentException
     * @throws JsonException
     */
    public function setRoleAttribute($value): void
    {
        if ($value instanceof RoleEnum) {
            $value = [$value->value];
        } elseif (is_string($value)) {
            $value = [$value];
        }

        if (
            ! is_array($value) ||
            ! array_is_list($value) ||
            count($value) === 0
        ) {
            throw new InvalidArgumentException(
                'Le rôle doit être un tableau non vide.'
            );
        }

        $rolesAutorises = array_map(
            fn (RoleEnum $role) => $role->value,
            RoleEnum::cases()
        );

        $roles = [];

        foreach ($value as $role) {

            if ($role instanceof RoleEnum) {
                $role = $role->value;
            }

            if (
                ! is_string($role) ||
                ! in_array($role, $rolesAutorises, true)
            ) {
                throw new InvalidArgumentException(
                    'Un ou plusieurs rôles sont invalides.'
                );
            }

            $roles[] = $role;
        }

        $roles = array_values(array_unique($roles));

        $this->attributes['role'] = json_encode(
            $roles,
            JSON_THROW_ON_ERROR
        );
    }

    /**
     * Récupérer les rôles sous forme de tableau.
     */
    private function getRoles(): array
    {
        $roles = $this->role;

        if ($roles instanceof RoleEnum) {
            return [$roles->value];
        }

        // Compatibilité avec les anciennes données VARCHAR.
        if (is_string($roles)) {
            return [$roles];
        }

        return is_array($roles) ? $roles : [];
    }

    /**
     * Vérifier si l'utilisateur possède le rôle utilisateur.
     */
    public function isUtilisateur(): bool
    {
        return in_array(
            RoleEnum::UTILISATEUR->value,
            $this->getRoles(),
            true
        );
    }

    /**
     * Vérifier si l'utilisateur possède le rôle administrateur.
     */
    public function isAdministrateur(): bool
    {
        return in_array(
            RoleEnum::ADMINISTRATEUR->value,
            $this->getRoles(),
            true
        );
    }

    /**
     * Vérifier le statut du compte.
     */
    public function isActive(): bool
    {
        return (bool) $this->is_active;
    }

    /**
     * Relation avec les tokens de réinitialisation.
     */
    public function tokensReinitialisation(): HasMany
    {
        return $this->hasMany(TokenReinitialisation::class);
    }

    /**
     * Relation avec les transactions.
     */
    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    /**
     * Relation avec les catégories.
     */
    public function categories(): HasMany
    {
        return $this->hasMany(Categorie::class);
    }

    /**
     * Relation avec les budgets.
     */
    public function budgets(): HasMany
    {
        return $this->hasMany(Budget::class);
    }

    /**
     * Relation avec les objectifs d'épargne.
     */
    public function objectifsEpargne(): HasMany
    {
        return $this->hasMany(ObjectifEpargne::class);
    }
}
