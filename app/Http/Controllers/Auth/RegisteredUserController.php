<?php

namespace App\Http\Controllers\Auth;

use App\Enums\RoleEnum;
use App\Http\Controllers\Controller;
use App\Models\User;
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

        event(new Registered($user));

        Auth::login($user);

        return redirect()->route('dashboard');
    }
}
