<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class PasswordResetService
{
    private const CODE_DURATION = 10;

    private const RESET_DURATION = 5;

    private function digest(string $value): string
    {
        return hash_hmac(
            'sha256',
            $value,
            config('app.key')
        );
    }

    /**
     * Génère un code à 6 chiffres.
     */
    public function createCode(User $user): string
    {
        $code = str_pad(
            (string) random_int(0, 999999),
            6,
            '0',
            STR_PAD_LEFT
        );

        DB::transaction(function () use ($user, $code) {

            // Supprimer les anciens codes
            $user->tokensReinitialisation()->delete();

            // Créer le nouveau code
            $user->tokensReinitialisation()->create([
                'token' => $this->digest($code),

                'date_creation' => now(),

                'date_expiration' => now()->addMinutes(
                    self::CODE_DURATION
                ),
            ]);
        });

        return $code;
    }

    /**
     * Vérifie le code envoyé par l'utilisateur.
     */
    public function verifyCode(
        User $user,
        string $code
    ): ?array {

        $token = $user
            ->tokensReinitialisation()
            ->latest('date_creation')
            ->first();

        if (! $token) {
            return null;
        }

        // Code expiré
        if ($token->date_expiration->isPast()) {
            $token->delete();

            return null;
        }

        // Code incorrect
        if (! hash_equals(
            $token->token,
            $this->digest($code)
        )) {
            return null;
        }

        /*
         * Le code est correct.
         * On le remplace par une autorisation temporaire.
         */
        $grant = Str::random(64);

        $token->update([
            'token' => $this->digest($grant),

            'date_creation' => now(),

            'date_expiration' => now()->addMinutes(
                self::RESET_DURATION
            ),
        ]);

        return [
            'token_id' => $token->id,
            'grant' => $grant,
        ];
    }

    /**
     * Enregistre le nouveau mot de passe.
     */
    public function resetPassword(
        User $user,
        int $tokenId,
        string $grant,
        string $newPassword
    ): bool {

        $token = $user
            ->tokensReinitialisation()
            ->find($tokenId);

        if (! $token) {
            return false;
        }

        if ($token->date_expiration->isPast()) {
            $token->delete();

            return false;
        }

        if (! hash_equals(
            $token->token,
            $this->digest($grant)
        )) {
            return false;
        }

        DB::transaction(function () use (
            $user,
            $newPassword
        ) {

            $user->forceFill([
                'password' => Hash::make($newPassword),
                'remember_token' => Str::random(60),
            ])->save();

            // Le token ne peut plus être réutilisé
            $user->tokensReinitialisation()->delete();
        });

        return true;
    }
}
