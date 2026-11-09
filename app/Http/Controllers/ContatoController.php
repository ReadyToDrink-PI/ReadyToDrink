<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContatoController extends Controller
{
    /** Formulário "Nos envie uma mensagem" da home */
    public function enviar(Request $request)
    {
        $dados = $request->validateWithBag('contato', [
            'nome'     => ['required', 'string', 'max:100'],
            'email'    => ['required', 'email', 'max:150'],
            'mensagem' => ['required', 'string', 'min:10', 'max:2000'],
        ], [
            'nome.required'     => 'Informe seu nome.',
            'email.required'    => 'Informe seu e-mail.',
            'email.email'       => 'Informe um e-mail válido.',
            'mensagem.required' => 'Escreva sua mensagem.',
            'mensagem.min'      => 'A mensagem precisa ter pelo menos 10 letras.',
        ]);

        // Com MAIL_MAILER=log a mensagem aparece em storage/logs/laravel.log
        Mail::raw("Mensagem de {$dados['nome']} <{$dados['email']}>\n\n{$dados['mensagem']}", function ($mail) use ($dados) {
            $mail->to(config('mail.from.address'))
                 ->replyTo($dados['email'], $dados['nome'])
                 ->subject('Contato pelo site - ' . $dados['nome']);
        });

        return redirect(route('home') . '#contatos')->with('sucesso', 'Mensagem enviada! Responderemos em breve.');
    }
}