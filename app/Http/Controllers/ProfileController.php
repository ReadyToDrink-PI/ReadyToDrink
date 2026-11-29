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
    /** Mostra o formulário de perfil (GET /profile) */
    public function edit(Request $request): View
    {
        // $request->user() é o usuário logado; a view usa essa variável $user.
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /** Salva nome, e-mail e foto do perfil (PATCH /profile) */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        // fill() só altera os campos validados pelo ProfileUpdateRequest.
        $dados = $request->safe()->only(['name', 'email']);

        // Enviar nova foto apaga a antiga; o checkbox remove a foto atual.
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

        // Se o e-mail mudou, ele precisa ser verificado novamente.
        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        // Volta para a mesma tela com a mensagem "profile-updated".
        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /** Exclui a conta do usuário logado (DELETE /profile) */
    public function destroy(Request $request): RedirectResponse
    {
        // O formulário pede a senha atual antes de apagar a conta.
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();          // encerra a sessão
        $user->delete();         // apaga o usuário (pedidos caem junto por cascade)

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/'); // volta para a home
    }
}
