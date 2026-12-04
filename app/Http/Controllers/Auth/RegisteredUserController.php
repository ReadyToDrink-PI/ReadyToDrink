<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Rules\Cpf;
use Carbon\Carbon;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /** Mostra a tela de cadastro (GET /register) */
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->merge([
            'cpf' => preg_replace('/\D/', '', (string) $request->cpf),
            'email' => strtolower(trim((string) $request->email)),
            'cep' => preg_replace('/\D/', '', (string) $request->cep),
            'estado' => strtoupper(trim((string) $request->estado)),
        ]);

        $dados = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'cpf' => ['required', new Cpf, 'unique:users,cpf'],
            'dia' => ['required', 'integer', 'between:1,31'],
            'mes' => ['required', 'integer', 'between:1,12'],
            'ano' => ['required', 'integer', 'min:1900', 'max:'.now()->year],
            'tipo' => ['required', Rule::in(array_keys(User::TIPOS))],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'termos' => ['accepted'],
            'cep' => ['nullable', 'regex:/^\d{8}$/'],
            'rua' => ['nullable', 'string', 'max:255'],
            'numero' => ['nullable', 'string', 'max:20'],
            'complemento' => ['nullable', 'string', 'max:255'],
            'bairro' => ['nullable', 'string', 'max:255'],
            'cidade' => ['nullable', 'string', 'max:255'],
            'estado' => ['nullable', 'string', 'size:2'],
        ], [
            'name.required' => 'Informe seu nome.',
            'cpf.required' => 'Informe seu CPF.',
            'cpf.unique' => 'Este CPF já está cadastrado.',
            'dia.required' => 'Selecione o dia.',
            'mes.required' => 'Selecione o mês.',
            'ano.required' => 'Informe o ano de nascimento.',
            'tipo.required' => 'Escolha o tipo de cadastro.',
            'tipo.in' => 'Tipo de cadastro inválido.',
            'email.required' => 'Informe seu e-mail.',
            'email.email' => 'Informe um e-mail válido.',
            'email.unique' => 'Este e-mail já está cadastrado.',
            'password.required' => 'Crie uma senha.',
            'password.confirmed' => 'A confirmação não é igual à senha.',
            'termos.accepted' => 'Aceite os Termos e Condições de Uso.',
            'cep.regex' => 'Informe um CEP válido com 8 dígitos.',
            'estado.size' => 'Informe a UF com 2 letras.',
        ]);

        if (! checkdate((int) $request->mes, (int) $request->dia, (int) $request->ano)) {
            throw ValidationException::withMessages(['dia' => 'Data de nascimento inválida.']);
        }

        $nascimento = Carbon::create((int) $request->ano, (int) $request->mes, (int) $request->dia);

        if ($nascimento->age < 18) {
            throw ValidationException::withMessages(['dia' => 'É preciso ter 18 anos ou mais para se cadastrar.']);
        }

        $user = User::create([
            'name' => $dados['name'],
            'cpf' => $dados['cpf'],
            'data_nascimento' => $nascimento,
            'tipo' => $dados['tipo'],
            'email' => $dados['email'],
            'password' => Hash::make($dados['password']),
            'cep' => $request->filled('cep') ? $request->string('cep')->value() : null,
            'rua' => $request->string('rua')->trim()->value() ?: null,
            'numero' => $request->string('numero')->trim()->value() ?: null,
            'complemento' => $request->string('complemento')->trim()->value() ?: null,
            'bairro' => $request->string('bairro')->trim()->value() ?: null,
            'cidade' => $request->string('cidade')->trim()->value() ?: null,
            'estado' => $request->filled('estado') ? $request->string('estado')->value() : null,
        ]);

        event(new Registered($user));

        $request->session()->put('two_factor_user_id', $user->id);
        $request->session()->put('two_factor_intended', route('dashboard', absolute: false));
        TwoFactorChallengeController::enviarCodigo($user);

        return redirect()->route('two-factor.challenge')->with('status', 'Cadastro realizado! Confirme o código enviado ao seu e-mail.');
    }
}
