<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $dados = $request->safe()->only(['name', 'email']);

        if ($request->hasFile('foto')) {
            if ($request->user()->foto) {
                Storage::disk('public')->delete($request->user()->foto);
            }
            $dados['foto'] = $request->file('foto')->store('perfis', 'public');
        } elseif ($request->boolean('remover_foto')) {
            if ($request->user()->foto) {
                Storage::disk('public')->delete($request->user()->foto);
            }
            $dados['foto'] = null;
        }

        $request->user()->fill($dados);

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    public function updateAddress(Request $request): RedirectResponse
    {
        $request->merge([
            'cep' => preg_replace('/\D/', '', (string) $request->cep),
            'estado' => strtoupper(trim((string) $request->estado)),
        ]);

        $dados = $request->validate([
            'cep' => ['nullable', 'regex:/^\d{8}$/'],
            'rua' => ['nullable', 'string', 'max:255'],
            'numero' => ['nullable', 'string', 'max:20'],
            'complemento' => ['nullable', 'string', 'max:255'],
            'bairro' => ['nullable', 'string', 'max:255'],
            'cidade' => ['nullable', 'string', 'max:255'],
            'estado' => ['nullable', 'string', 'size:2'],
        ], [
            'cep.regex' => 'Informe um CEP válido com 8 dígitos.',
            'estado.size' => 'Informe a UF com 2 letras.',
        ]);

        foreach (['cep', 'rua', 'numero', 'complemento', 'bairro', 'cidade', 'estado'] as $campo) {
            $valor = $dados[$campo] ?? null;
            $dados[$campo] = is_string($valor) && trim($valor) === '' ? null : $valor;
        }

        $request->user()->update($dados);

        return Redirect::route('profile.edit')->with('status', 'address-updated');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();
        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
