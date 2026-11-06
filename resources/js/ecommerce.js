
document.addEventListener('DOMContentLoaded', () => {

    // CARDS DE PRODUTOS
    const products = document.querySelectorAll('.product-card');

    // CONFIGURAÇÃO
    const productsPerPage = 9;

    const totalPages = Math.ceil(
        products.length / productsPerPage
    );

    const pagination = document.querySelector('#pages');

    let currentPage = 1;

    // EXIBIR PRODUTOS DA PÁGINA ATUAL
    function showPage(page) {

        currentPage = page;

        products.forEach((product, index) => {

            const start = (page - 1) * productsPerPage;
            const end = start + productsPerPage;

            product.style.display =
                index >= start && index < end
                    ? 'block'
                    : 'none';

        });

        createPagination();
    }

    // CRIAR BOTÕES
    function createPagination() {

        pagination.innerHTML = '';

        // VOLTAR
        const previous = document.createElement('button');

        previous.textContent = '<';
        previous.disabled = currentPage === 1;

        previous.addEventListener('click', () => {
            showPage(currentPage - 1);
        });

        pagination.appendChild(previous);

        // NÚMEROS
        for (let i = 1; i <= totalPages; i++) {

            const button = document.createElement('button');

            button.textContent = String(i).padStart(2, '0');

            if (i === currentPage) {
                button.classList.add('active');
            }

            button.addEventListener('click', () => {
                showPage(i);
            });

            pagination.appendChild(button);
        }

        // AVANÇAR
        const next = document.createElement('button');

        next.textContent = '>';

        next.disabled = currentPage === totalPages;

        next.addEventListener('click', () => {
            showPage(currentPage + 1);
        });

        pagination.appendChild(next);
    }

    // INICIAR
    if (products.length > 0) {
        showPage(1);
    }

});
