<?php

namespace App\Http\Controllers\Auth;

use App\Enums\RoleEnum;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Notifications\NouvelleInscriptionNotification;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nom' => [
                'required',
                'string',
                'max:255',
            ],

            'prenom' => [
                'required',
                'string',
                'max:255',
            ],

            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                'unique:users,email',
            ],

            'revenu_mensuel' => [
                'required',
                'numeric',
                'decimal:0,3',
                'min:0',
            ],

            'solde' => [
                'required',
                'numeric',
                'decimal:0,3',
                'min:0',
            ],

            'password' => [
                'required',
                'confirmed',
                Rules\Password::defaults(),
            ],
        ]);

        // 1. Création de l'utilisateur
        $user = new User;

        $user->nom = $validated['nom'];
        $user->prenom = $validated['prenom'];
        $user->email = $validated['email'];

        // Le cast hashed du modèle User assure le hachage.
        $user->password = $validated['password'];

        // Attribution du rôle utilisateur au format JSON.
        // Le rôle ne provient jamais du formulaire.
        $user->role = [
            RoleEnum::UTILISATEUR->value,
        ];

        $user->revenu_mensuel = $validated['revenu_mensuel'];
        $user->solde = $validated['solde'];

        $user->save();

        // 2. Événement Laravel d'inscription
        event(new Registered($user));

        // 3. Notification aux administrateurs
        $nomComplet = trim(
            $user->prenom . ' ' . $user->nom
        );

        $administrateurs = User::all()->filter(
            function (User $compte) {
                $roles = $compte->role;

                if (is_string($roles)) {
                    $roles = json_decode($roles, true);
                }

                return is_array($roles)
                    && in_array(
                        RoleEnum::ADMINISTRATEUR->value,
                        $roles,
                        true
                    );
            }
        );

        foreach ($administrateurs as $administrateur) {
            $administrateur->notify(
                new NouvelleInscriptionNotification(
                    $user->id,
                    $nomComplet
                )
            );
        }

        // 4. Connexion automatique
        Auth::login($user);

        // 5. Redirection vers le dashboard
        return redirect()->route('dashboard');
    }
}
