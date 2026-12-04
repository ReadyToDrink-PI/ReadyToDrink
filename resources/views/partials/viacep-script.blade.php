<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('viaCepEndereco', (inicial = {}) => ({
            cep: inicial.cep || '',
            rua: inicial.rua || '',
            bairro: inicial.bairro || '',
            cidade: inicial.cidade || '',
            estado: inicial.estado || '',
            mensagem: '',
            ultimoCepConsultado: '',
            controller: null,

            async buscarCep() {
                const cepLimpo = (this.cep || '').replace(/\D/g, '').slice(0, 8);
                this.cep = cepLimpo.replace(/^(\d{5})(\d)/, '$1-$2');

                if (cepLimpo.length < 8) {
                    this.mensagem = '';
                    return;
                }

                if (cepLimpo === this.ultimoCepConsultado) {
                    return;
                }

                if (this.controller) {
                    this.controller.abort();
                }
                this.controller = new AbortController();
                this.ultimoCepConsultado = cepLimpo;
                this.mensagem = 'Buscando CEP...';

                try {
                    const response = await fetch(`https://viacep.com.br/ws/${cepLimpo}/json/`, {
                        signal: this.controller.signal,
                        headers: { 'Accept': 'application/json' },
                    });

                    if (!response.ok) {
                        throw new Error('Resposta inválida');
                    }

                    const data = await response.json();

                    if (data.erro) {
                        this.mensagem = 'CEP não encontrado. Verifique e preencha manualmente.';
                        return;
                    }

                    this.rua = data.logradouro || this.rua;
                    this.bairro = data.bairro || this.bairro;
                    this.cidade = data.localidade || this.cidade;
                    this.estado = data.uf || this.estado;
                    this.mensagem = 'Endereço preenchido automaticamente. Confira os dados.';
                } catch (error) {
                    if (error.name === 'AbortError') {
                        return;
                    }
                    this.mensagem = 'Não foi possível consultar o CEP agora. Você pode preencher manualmente.';
                }
            },
        }));
    });
</script>
