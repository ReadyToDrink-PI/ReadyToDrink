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
        ]);

        event(new Registered($user));

        // MUDANÇA: não faz login automático. Volta para a tela de login com um aviso.
        return redirect()->route('login')->with('status', 'Cadastro realizado! Agora é só entrar.');
    }
}
