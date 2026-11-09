// Classes Tailwind dos itens que o JavaScript cria na hora
const CLASSE_CHIP = 'inline-flex items-center gap-2 rounded-xl bg-[#F2F2F2] px-2.5 py-1.5 text-[11px] font-bold capitalize text-black';
const CLASSE_REMOVER = 'cursor-pointer border-0 bg-transparent p-0 text-[17px] leading-none text-[#85000D]';
const CLASSE_SUGESTAO = 'block w-full cursor-pointer rounded-lg border-0 bg-transparent px-3 py-2 text-left text-xs capitalize text-white transition hover:bg-vermelho focus:bg-vermelho focus:outline-none';

document.addEventListener('DOMContentLoaded', () => {
    configurarPrecos();
    configurarIngredientes();
});

/* =========================================
   PREÇOS: slider + campos digitáveis
========================================= */

function configurarPrecos() {
    const secao = document.querySelector('#prices');

    if (!secao) {
        return;
    }

    const rangeMin = secao.querySelector('[data-price-range="min"]');
    const rangeMax = secao.querySelector('[data-price-range="max"]');
    const numeroMin = secao.querySelector('[data-price-number="min"]');
    const numeroMax = secao.querySelector('[data-price-number="max"]');
    const labelMin = secao.querySelector('[data-price-label="min"]');
    const labelMax = secao.querySelector('[data-price-label="max"]');
    const trilha = secao.querySelector('[data-price-track]');

    if (!rangeMin || !rangeMax || !numeroMin || !numeroMax) {
        return;
    }

    const limiteMin = Number(rangeMin.min);
    const limiteMax = Number(rangeMax.max);

    const formatarMoeda = (valor) => new Intl.NumberFormat('pt-BR', {
        style: 'currency',
        currency: 'BRL',
    }).format(Number(valor) || 0);

    const limitar = (valor) => Math.min(limiteMax, Math.max(limiteMin, Number(valor) || 0));

    const desenhar = (origem = null) => {
        let minimo = limitar(rangeMin.value);
        let maximo = limitar(rangeMax.value);

        if (minimo > maximo) {
            if (origem === 'numero-min') {
                minimo = maximo;
            } else {
                maximo = minimo;
            }
        }

        rangeMin.value = minimo;
        rangeMax.value = maximo;

        if (origem !== 'numero-min') {
            numeroMin.value = minimo.toFixed(2);
        }

        if (origem !== 'numero-max') {
            numeroMax.value = maximo.toFixed(2);
        }

        if (labelMin) {
            labelMin.textContent = formatarMoeda(minimo);
        }

        if (labelMax) {
            labelMax.textContent = formatarMoeda(maximo);
        }

        if (trilha) {
            const intervalo = limiteMax - limiteMin || 1;

            trilha.style.setProperty('--faixa-inicio', `${((minimo - limiteMin) / intervalo) * 100}%`);
            trilha.style.setProperty('--faixa-fim', `${100 - ((maximo - limiteMin) / intervalo) * 100}%`);
        }
    };

    rangeMin.addEventListener('input', () => desenhar('range-min'));
    rangeMax.addEventListener('input', () => desenhar('range-max'));

    numeroMin.addEventListener('input', () => {
        if (numeroMin.value === '') {
            return;
        }

        rangeMin.value = limitar(numeroMin.value);
        desenhar('numero-min');
    });

    numeroMax.addEventListener('input', () => {
        if (numeroMax.value === '') {
            return;
        }

        rangeMax.value = limitar(numeroMax.value);
        desenhar('numero-max');
    });

    [numeroMin, numeroMax].forEach((campo) => {
        campo.addEventListener('blur', () => {
            if (campo.value === '') {
                campo.value = campo === numeroMin ? rangeMin.value : rangeMax.value;
            }

            desenhar();
        });
    });

    desenhar();
}

/* =========================================
   INGREDIENTES: sugestões do banco + chips
========================================= */

function configurarIngredientes() {
    document.querySelectorAll('[data-ingredient-picker]').forEach((picker) => {
        const campo = picker.querySelector('[data-ingredient-search]');
        const lista = picker.querySelector('[data-ingredient-suggestions]');
        const areaSelecionados = picker.querySelector('[data-ingredient-selected]');
        const fixos = Array.from(picker.querySelectorAll('[data-ingredient-fixed] input[type="checkbox"]'));

        if (!campo || !lista) {
            return;
        }

        let sugestoes = [];

        try {
            sugestoes = JSON.parse(picker.dataset.ingredients || '[]');
        } catch {
            sugestoes = [];
        }

        const normalizar = (texto) => String(texto ?? '').trim().toLocaleLowerCase('pt-BR');

        const mapaFixos = new Map(
            fixos.map((item) => [normalizar(item.value), item])
        );

        const nomesSelecionados = () => {
            const nomes = new Set(
                fixos
                    .filter((item) => item.checked)
                    .map((item) => normalizar(item.value))
            );

            picker.querySelectorAll('[data-ingredient-value]').forEach((item) => {
                nomes.add(normalizar(item.value));
            });

            return nomes;
        };

        const criarChip = (nome) => {
            const chip = document.createElement('span');
            chip.className = CLASSE_CHIP;
            chip.dataset.ingredientChip = '';

            const valor = document.createElement('input');
            valor.type = 'hidden';
            valor.name = 'ingredients[]';
            valor.value = nome;
            valor.dataset.ingredientValue = '';

            const texto = document.createElement('span');
            texto.textContent = nome;

            const remover = document.createElement('button');
            remover.type = 'button';
            remover.className = CLASSE_REMOVER;
            remover.dataset.ingredientRemove = '';
            remover.setAttribute('aria-label', `Remover ${nome}`);
            remover.textContent = '×';

            chip.append(valor, texto, remover);
            areaSelecionados?.appendChild(chip);
        };

        const adicionar = (nome) => {
            const chave = normalizar(nome);

            if (nomesSelecionados().has(chave)) {
                return;
            }

            const opcaoFixa = mapaFixos.get(chave);

            if (opcaoFixa) {
                opcaoFixa.checked = true;
            } else {
                criarChip(nome);
            }

            campo.value = '';
            renderizar();
            campo.focus();
        };

        const renderizar = () => {
            const termo = normalizar(campo.value);

            lista.innerHTML = '';

            if (termo === '') {
                lista.hidden = true;
                campo.setAttribute('aria-expanded', 'false');
                return;
            }

            const selecionados = nomesSelecionados();

            const encontrados = sugestoes
                .filter((nome) => {
                    const chave = normalizar(nome);

                    return chave.includes(termo) && !selecionados.has(chave);
                })
                .slice(0, 8);

            if (encontrados.length === 0) {
                lista.hidden = true;
                campo.setAttribute('aria-expanded', 'false');
                return;
            }

            encontrados.forEach((nome) => {
                const item = document.createElement('li');
                const botao = document.createElement('button');

                botao.type = 'button';
                botao.className = CLASSE_SUGESTAO;
                botao.textContent = nome;

                botao.addEventListener('click', () => adicionar(nome));

                item.appendChild(botao);
                lista.appendChild(item);
            });

            lista.hidden = false;
            campo.setAttribute('aria-expanded', 'true');
        };

        campo.addEventListener('input', renderizar);
        campo.addEventListener('focus', renderizar);

        campo.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                lista.hidden = true;
                campo.setAttribute('aria-expanded', 'false');
                return;
            }

            if (event.key === 'Enter') {
                const primeiraSugestao = lista.querySelector('button');

                if (primeiraSugestao && !lista.hidden) {
                    event.preventDefault();
                    adicionar(primeiraSugestao.textContent);
                }
            }
        });

        fixos.forEach((item) => item.addEventListener('change', renderizar));

        areaSelecionados?.addEventListener('click', (event) => {
            const botao = event.target.closest('[data-ingredient-remove]');

            if (!botao) {
                return;
            }

            botao.closest('[data-ingredient-chip]')?.remove();
            renderizar();
        });

        document.addEventListener('click', (event) => {
            if (!picker.contains(event.target)) {
                lista.hidden = true;
                campo.setAttribute('aria-expanded', 'false');
            }
        });
    });
}