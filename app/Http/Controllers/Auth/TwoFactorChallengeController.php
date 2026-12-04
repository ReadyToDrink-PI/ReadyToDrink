<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class TwoFactorChallengeController extends Controller
{
    public function create(Request $request): View|RedirectResponse
    {
        $user = $this->pendingUser($request);

        if (! $user) {
            return redirect()->route('login');
        }

        if ($user->two_factor_confirmed_at !== null && Auth::id() === $user->id) {
            return redirect()->intended(route('dashboard', absolute: false));
        }

        if (! $user->two_factor_code || ! $user->two_factor_expires_at) {
            $this->enviarCodigo($user);
            $user->refresh();
        }

        return view('auth.two-factor-challenge', [
            'email' => $user->email,
            'expiresAt' => $user->two_factor_expires_at,
            'canResendAt' => $user->two_factor_last_sent_at?->addSeconds(60),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $this->pendingUser($request);

        if (! $user) {
            return redirect()->route('login')->with('erro', 'Sessão de verificação expirada. Faça login novamente.');
        }

        $request->validate([
            'code' => ['required', 'digits:6'],
        ], [
            'code.required' => 'Informe o código recebido por e-mail.',
            'code.digits' => 'O código deve ter 6 dígitos.',
        ]);

        if (! $user->two_factor_code || ! $user->two_factor_expires_at || $user->two_factor_expires_at->isPast()) {
            throw ValidationException::withMessages([
                'code' => 'Código expirado. Solicite um novo código.',
            ]);
        }

        if ($user->two_factor_attempts >= 5) {
            throw ValidationException::withMessages([
                'code' => 'Excesso de tentativas. Solicite um novo código.',
            ]);
        }

        if (! Hash::check($request->string('code')->value(), $user->two_factor_code)) {
            $user->forceFill([
                'two_factor_attempts' => $user->two_factor_attempts + 1,
            ])->save();

            $restantes = max(0, 5 - $user->two_factor_attempts);
            $mensagem = $restantes > 0
                ? "Código incorreto. Você ainda tem {$restantes} tentativa(s)."
                : 'Excesso de tentativas. Solicite um novo código.';

            throw ValidationException::withMessages(['code' => $mensagem]);
        }

        $user->forceFill([
            'two_factor_code' => null,
            'two_factor_expires_at' => null,
            'two_factor_attempts' => 0,
            'two_factor_confirmed_at' => now(),
        ])->save();

        Auth::login($user, $request->boolean('remember', $request->session()->pull('two_factor_remember', false)));
        $request->session()->forget(['two_factor_user_id', 'two_factor_code_alert']);
        $request->session()->regenerate();

        $intended = $request->session()->pull('two_factor_intended', route('dashboard', absolute: false));

        return redirect()->to($intended);
    }

    public function resend(Request $request): RedirectResponse
    {
        $user = $this->pendingUser($request);

        if (! $user) {
            return redirect()->route('login')->with('erro', 'Sessão de verificação expirada. Faça login novamente.');
        }

        $cooldown = 60;
        if ($user->two_factor_last_sent_at && $user->two_factor_last_sent_at->diffInSeconds(now()) < $cooldown) {
            $espera = $cooldown - $user->two_factor_last_sent_at->diffInSeconds(now());

            return back()->with('erro', "Aguarde {$espera} segundo(s) para solicitar um novo código.");
        }

        $this->enviarCodigo($user);

        return back()->with('status', 'Um novo código foi gerado.');
    }

    public static function enviarCodigo(User $user): void
    {
        $codigo = (string) random_int(100000, 999999);

        $user->forceFill([
            'two_factor_code' => Hash::make($codigo),
            'two_factor_expires_at' => now()->addMinutes(3),
            'two_factor_attempts' => 0,
            'two_factor_last_sent_at' => now(),
            'two_factor_confirmed_at' => null,
        ])->save();

        // Temporário: exibe o código na tela enquanto o envio por e-mail não está configurado.
        session(['two_factor_code_alert' => $codigo]);
    }

    private function pendingUser(Request $request): ?User
    {
        $id = $request->session()->get('two_factor_user_id');

        if ($id) {
            return User::query()->find($id);
        }

        $authUser = $request->user();

        if ($authUser instanceof User && $authUser->two_factor_confirmed_at === null) {
            $request->session()->put('two_factor_user_id', $authUser->id);

            return $authUser;
        }

        return null;
    }
}
