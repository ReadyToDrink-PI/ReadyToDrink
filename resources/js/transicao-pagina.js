const CHAVE_SESSAO = 'transicaoPagina';
const DURACAO_SAIDA = 420;

const html = document.documentElement;
const overlay = document.getElementById('transicao-pagina');
const reduzirMovimento = window.matchMedia('(prefers-reduced-motion: reduce)');

const textosTransicao = {
    pt: 'Preparando o próximo gole',
    en: 'Pouring your next drink',
    es: 'Preparando el próximo trago',
};

/** Usa o idioma preferido do navegador; mantém português se não houver tradução. */
function idiomaDaTransicao() {
    const idiomas = navigator.languages?.length ? navigator.languages : [navigator.language];

    for (const idioma of idiomas) {
        const prefixo = idioma?.toLowerCase().split('-')[0];

        if (prefixo && Object.prototype.hasOwnProperty.call(textosTransicao, prefixo)) {
            return prefixo;
        }
    }

    return 'pt';
}

const idiomaTransicao = idiomaDaTransicao();
const legendaTransicao = document.querySelector('[data-transicao-legenda]');

if (legendaTransicao) {
    legendaTransicao.textContent = textosTransicao[idiomaTransicao];
    legendaTransicao.lang = idiomaTransicao;
}

/** Remove o estado da transição (usado ao voltar de uma página pelo cache do navegador). */
function limparEstado() {
    html.classList.remove('transicao-pendente', 'transicao-saindo');
    overlay?.classList.remove('ativa');

    try {
        sessionStorage.removeItem(CHAVE_SESSAO);
    } catch {
        // Armazenamento indisponível: segue sem a transição entre páginas.
    }
}

/** Na página nova, espera o conteúdo aparecer e faz o preto sumir aos poucos. */
function revelarPagina() {
    if (!html.classList.contains('transicao-pendente')) {
        return;
    }

    window.setTimeout(() => {
        html.classList.add('transicao-saindo');
        window.setTimeout(limparEstado, DURACAO_SAIDA);
    }, 140);
}

/** Escurece a tela, enche a taça e só então navega. */
function iniciarTransicao(destino) {
    if (!overlay || reduzirMovimento.matches) {
        window.location.assign(destino);

        return;
    }

    try {
        sessionStorage.setItem(CHAVE_SESSAO, '1');
    } catch {
        // Se não der para guardar a marca, a próxima página apenas não terá o fade-out.
    }

    html.classList.remove('transicao-pendente', 'transicao-saindo');
    overlay.classList.add('ativa');

    let navegou = false;

    const navegar = () => {
        if (navegou) {
            return;
        }

        navegou = true;
        window.location.assign(destino);
    };

    overlay.querySelector('.transicao-liquido')?.addEventListener('animationend', navegar, { once: true });

    // Caso a animação não rode (CSS lento, aba em segundo plano etc.)
    window.setTimeout(navegar, 1400);
}

/** Intercepta somente links internos comuns; formulários e links externos seguem normais. */
document.addEventListener('click', (event) => {
    if (event.defaultPrevented || event.button !== 0) {
        return;
    }

    if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) {
        return;
    }

    const alvo = event.target instanceof Element ? event.target : null;
    const link = alvo?.closest('a[href]');

    if (!link) {
        return;
    }

    if ((link.target && link.target !== '_self') || link.hasAttribute('download')) {
        return;
    }

    if (link.dataset.semTransicao !== undefined) {
        return;
    }

    const href = link.getAttribute('href');

    if (!href || href.startsWith('#') || /^(mailto|tel|javascript):/i.test(href)) {
        return;
    }

    const destino = new URL(link.href, window.location.href);

    if (destino.origin !== window.location.origin || destino.href === window.location.href) {
        return;
    }

    event.preventDefault();
    iniciarTransicao(destino.href);
});

window.addEventListener('pageshow', (event) => {
    if (event.persisted) {
        limparEstado();
    }
});

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', revelarPagina, { once: true });
} else {
    revelarPagina();
}
