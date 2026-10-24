<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Rules\Cpf;
use Carbon\Carbon;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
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

    /** Recebe o formulário e cria o cliente (POST /register) */
    public function store(Request $request): RedirectResponse
    {
        // Guarda o CPF só com números (tira pontos e traço)
        $request->merge(['cpf' => preg_replace('/\D/', '', (string) $request->cpf)]);

        $request->validate([
            'name'     => ['required', 'string', 'max:255'],
             'cpf'      => ['required', new Cpf, 'unique:users,cpf'],
            'dia'      => ['required', 'integer', 'between:1,31'],
            'mes'      => ['required', 'integer', 'between:1,12'],
            'ano'      => ['required', 'integer', 'min:1900', 'max:' . now()->year],
            'email'    => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'termos'   => ['accepted'],
        ], [
            'name.required'     => 'Informe seu nome.',
            'cpf.required'      => 'Informe seu CPF.',
            'cpf.unique'        => 'Este CPF já está cadastrado.',
            'dia.required'      => 'Selecione o dia.',
            'mes.required'      => 'Selecione o mês.',
            'ano.required'      => 'Selecione o ano.',
            'email.required'    => 'Informe seu e-mail.',
            'email.email'       => 'Informe um e-mail válido.',
            'email.unique'      => 'Este e-mail já está cadastrado.',
            'password.required' => 'Crie uma senha.',
            'password.confirmed' => 'A confirmação não é igual à senha.',
            'termos.accepted'   => 'Aceite os Termos e Condições de Uso.',
        ]);

        // Monta a data de nascimento a partir dos 3 selects
        if (! checkdate((int) $request->mes, (int) $request->dia, (int) $request->ano)) {
            throw ValidationException::withMessages(['dia' => 'Data de nascimento inválida.']);
        }

        $nascimento = Carbon::create((int) $request->ano, (int) $request->mes, (int) $request->dia);

        // Bebida alcoólica: só maiores de 18 anos
        if ($nascimento->age < 18) {
            throw ValidationException::withMessages(['dia' => 'É preciso ter 18 anos ou mais para se cadastrar.']);
        }

        $user = User::create([
            'name'            => $request->name,
            'cpf'             => $request->cpf,
            'data_nascimento' => $nascimento,
            'tipo'            => 'cliente',
            'email'           => $request->email,
            'password'        => Hash::make($request->password),
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }
};