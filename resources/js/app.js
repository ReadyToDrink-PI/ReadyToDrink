import './transicao-pagina';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

/** Atualiza todos os contadores do carrinho sem recarregar a página. */
window.atualizarContadorCarrinho = function (quantidade) {
    document.querySelectorAll('[data-carrinho-contador]').forEach((contador) => {
        contador.textContent = quantidade > 99 ? '99+' : String(quantidade);
        contador.classList.toggle('hidden', quantidade === 0);
        contador.classList.toggle('flex', quantidade > 0);
    });
};

/** Adiciona o produto do card ao carrinho via fetch, mantendo o usuário na página. */
window.carrinhoRapido = function () {
    return {
        enviando: false,
        mensagem: '',
        erro: '',

        async adicionar(evento) {
            const formulario = evento.target;

            this.enviando = true;
            this.mensagem = '';
            this.erro = '';

            try {
                const resposta = await fetch(formulario.action, {
                    method: 'POST',
                    headers: {
                        Accept: 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: new FormData(formulario),
                });

                const dados = await resposta.json().catch(() => ({}));

                if (! resposta.ok) {
                    throw new Error(dados.message || 'Não foi possível adicionar ao carrinho.');
                }

                this.mensagem = dados.mensagem || 'Adicionado ao carrinho!';
                window.atualizarContadorCarrinho(dados.quantidade ?? 0);

                setTimeout(() => {
                    this.mensagem = '';
                }, 3000);
            } catch (erro) {
                this.erro = erro.message;
            } finally {
                this.enviando = false;
            }
        },
    };
};

Alpine.start();
