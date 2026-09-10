<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\CodeReinitialisationMail;
use App\Mail\PasswordChangedMail;
use App\Models\User;
use App\Services\PasswordResetService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class PasswordResetCodeController extends Controller
{
    public function __construct(
        private PasswordResetService $passwordResetService
    ) {
    }

    public function createRequestForm(): View
    {
        return view('auth.forgot-password');
    }

    public function sendCode(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => [
                'required',
                'email',
            ],
        ]);

        $email = strtolower(
            trim($request->email)
        );

        $request->session()->put(
            'password_reset_email',
            $email
        );

        $user = User::where(
            'email',
            $email
        )->first();

        if ($user) {
            $code = $this
                ->passwordResetService
                ->createCode($user);

            Mail::to($user->email)->send(
                new CodeReinitialisationMail(
                    $code,
                    $user->prenom
                )
            );
        }

        return redirect()
            ->route('password.code.form')
            ->with(
                'status',
                'Si un compte correspond à cette adresse, un code a été envoyé.'
            );
    }

    public function createVerifyForm(
        Request $request
    ): View|RedirectResponse {

        if (! $request->session()->has(
            'password_reset_email'
        )) {
            return redirect()
                ->route('password.request');
        }

        return view('auth.verify-reset-code');
    }

    public function verifyCode(
        Request $request
    ): RedirectResponse {

        $request->validate([
            'code' => [
                'required',
                'digits:6',
            ],
        ]);

        $email = $request
            ->session()
            ->get('password_reset_email');

        $user = User::where(
            'email',
            $email
        )->first();

        if (! $user) {
            return back()->withErrors([
                'code' => 'Code invalide ou expiré.',
            ]);
        }

        $result = $this
            ->passwordResetService
            ->verifyCode(
                $user,
                $request->code
            );

        if (! $result) {
            return back()->withErrors([
                'code' => 'Code invalide ou expiré.',
            ]);
        }

        $request->session()->put(
            'password_reset_token_id',
            $result['token_id']
        );

        $request->session()->put(
            'password_reset_grant',
            $result['grant']
        );

        return redirect()
            ->route('password.reset');
    }

    public function createResetForm(
        Request $request
    ): View|RedirectResponse {

        if (
            ! $request->session()->has('password_reset_email')
            ||
            ! $request->session()->has('password_reset_token_id')
            ||
            ! $request->session()->has('password_reset_grant')
        ) {
            return redirect()
                ->route('password.request');
        }

        return view('auth.reset-password');
    }

    public function reset(
        Request $request
    ): RedirectResponse {

        $request->validate([
            'password' => [
                'required',
                'confirmed',
                Password::defaults(),
            ],
        ]);

        $email = $request
            ->session()
            ->get('password_reset_email');

        $tokenId = $request
            ->session()
            ->get('password_reset_token_id');

        $grant = $request
            ->session()
            ->get('password_reset_grant');

        $user = User::where(
            'email',
            $email
        )->first();

        if (! $user) {
            return redirect()
                ->route('password.request');
        }

        $success = $this
            ->passwordResetService
            ->resetPassword(
                $user,
                (int) $tokenId,
                $grant,
                $request->password
            );

        if (! $success) {
            return redirect()
                ->route('password.request')
                ->withErrors([
                    'email' => 'La demande a expiré. Veuillez recommencer.',
                ]);
        }

        Mail::to($user->email)->send(
            new PasswordChangedMail(
                $user->prenom
            )
        );

        $request->session()->forget([
            'password_reset_email',
            'password_reset_token_id',
            'password_reset_grant',
        ]);

        return redirect()
            ->route('login')
            ->with(
                'status',
                'Votre mot de passe a été réinitialisé avec succès.'
            );
    }
}