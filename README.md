# 🍷 Ready Drink

Plataforma web de venda de bebidas que conecta **quem compra** a **quem vende**: mais praticidade para o cliente e mais controle para o administrador.

Projeto de estudo (PI) feito com Laravel e Tailwind CSS. Funciona no computador e no celular, e tem tema escuro e claro.

---

## ✨ O que o sistema faz

**👀 Visitante (sem conta)**
- 🏠 Abre a home, o catálogo e a página de cada bebida, com as **avaliações e comentários** de outros clientes.
- 🔞 Ao entrar, confirma se tem 18 anos ou mais. Quem responde "Não" é levado para fora do site.
- 🚫 Pode navegar, mas **não pode comprar** sem se cadastrar.
- 📩 Pode enviar uma mensagem pelo formulário de **Contatos**.

**🛒 Cliente**
- Cadastro com nome, CPF (validado), nascimento (só maiores de 18), e-mail e senha. Depois do cadastro volta ao login.
- Clica na bebida para ver os **detalhes** (ingredientes, origem, restrições, avaliações e bebidas semelhantes) e clica em **Comprar**.
- ⭐ **Avalia** as bebidas com nota de 1 a 5 estrelas e um comentário (e pode atualizar a própria avaliação depois).
- Confere o **carrinho** (quantidades, cupom, endereço), vai para o **pagamento** (Pix, cartão ou pagar na entrega) e acompanha tudo em **Meus pedidos**.
- Edita os próprios dados, a senha ou exclui a conta em **Meu perfil**.

**🛠️ Administrador**
- 📊 **Visão geral:** pedidos, vendas, clientes, produtos publicados e top produtos, por semana, mês ou ano.
- 📦 **Pedidos:** vê todos os pedidos e **muda o status** (Pendente, Recebido, Preparando, Pronto, Entregue, Cancelado). Vê endereço e forma de pagamento.
- 🍾 **Produtos:** criar, editar, excluir e publicar, com foto, preço, categoria, tags, ingredientes, origem, estabelecimento e restrições.
- 🏷️ **Categorias e tags:** cadastra uma vez e escolhe no formulário do produto.
- 👥 **Clientes:** lista com busca (só consulta).
- ⭐ **Avaliações:** pode excluir comentários inadequados direto na página da bebida.

---

## 🧰 Tecnologias

| Parte | Tecnologia |
|---|---|
| Back-end | Laravel (versão mais recente) + PHP |
| Login e cadastro | Laravel Breeze (Blade) |
| Visual | Tailwind CSS v4 (sem CSS próprio, só classes) |
| Interações | Alpine.js (carrossel, menus, janelas) e JavaScript simples (filtro) |
| Build do front-end | Vite + npm |
| Banco de dados | MySQL ou SQLite |
| Fontes | Cinzel, Cinzel Decorative, Abril Fatface e Figtree |

---

## 📋 O que instalar antes

PHP (versão exigida pelo seu Laravel), Composer, Node.js (LTS) e npm, MySQL (ou SQLite) e Git.

---

## 🚀 Como baixar e rodar

### 1️⃣ Baixar o projeto

```bash
git clone https://github.com/ReadyToDrink-PI/ReadyToDrink.git
cd ReadyToDrink
```

### 2️⃣ Instalar as dependências

```bash
composer install
npm install
```

### 3️⃣ Criar o `.env` e a chave

```bash
# Windows (CMD)
copy .env.example .env

# Mac, Linux ou Git Bash
cp .env.example .env

php artisan key:generate
```

### 4️⃣ Configurar o banco

**SQLite (mais simples):** deixe só `DB_CONNECTION=sqlite` no `.env`, apague as outras linhas `DB_*` e crie o arquivo vazio `database/database.sqlite`.

**MySQL:** crie um banco vazio (ex.: `readydrink`) e ajuste:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=readydrink
DB_USERNAME=root
DB_PASSWORD=
```

Confira também:

```env
APP_URL=http://127.0.0.1:8000
APP_LOCALE=pt_BR
MAIL_MAILER=log
```

> Com `MAIL_MAILER=log`, os e-mails (recuperar senha e o formulário de contato) ficam em `storage/logs/laravel.log`. Para enviar de verdade, configure um SMTP (Gmail, Mailtrap...) no `.env`.

### 5️⃣ Criar as tabelas e os dados iniciais

```bash
php artisan migrate
php artisan db:seed --class=CategoriaSeeder
php artisan db:seed --class=CatalogoSeeder
php artisan db:seed --class=AdminSeeder
php artisan db:seed --class=ContaSeeder
php artisan db:seed --class=ProdutoSeeder
php artisan storage:link
```

`storage:link` deixa as fotos dos produtos visíveis. **Sem ele as imagens não aparecem.**

### 6️⃣ Colocar as imagens do site

Salve em `public/img/`:

| Arquivo | Onde aparece |
|---|---|
| `logo.png` | menu, rodapé e telas de login |
| `placeholder.svg` | espaços ainda sem imagem |
| `carrossel/carrossel_1.png`, `_2.png`, `_3.png` | carrossel da home |
| `ecommerce-hero.png` | topo do catálogo |
| `footer.png` | ilustração vermelha da base do rodapé (opcional) |
| imagens de login e cadastro | veja o `imagem="..."` em `resources/views/auth/` |

### 7️⃣ Ligar o sistema

Abra **dois terminais** na pasta do projeto e deixe os dois abertos:

```bash
# Terminal 1: o site
php artisan serve

# Terminal 2: CSS e JavaScript
npm run dev
```

Acesse **http://127.0.0.1:8000**.

---

## 🔑 Acessos de teste

| Tipo | E-mail | Senha |
|---|---|---|
| Administrador | `admin@readydrink.com` | `Admin@12345` |
| Cliente | crie em **Cadastrar** | a que você escolher |

⚠️ Troque a senha do administrador em *Meu perfil → Alterar senha* no primeiro acesso.

Para promover uma conta existente a administrador:

```bash
php artisan tinker
```
```php
App\Models\User::where('email', 'seu@email.com')->update(['tipo' => 'admin']);
```

---

## 🔄 Como o fluxo funciona

```
Visitante ─► Home (pergunta "18+?") ─► clica na bebida ─► Página do produto
     │                                         │
     │                                  "Comprar" pede login
     │
     └─► Cadastrar ─► volta ao Login ─► Entrar ─► Home (cliente)

Cliente ─► Página da bebida ─► ⭐ nota + comentário (opcional)

Cliente ─► Comprar ─► Carrinho (quantidade, cupom, endereço)
        ─► Comprar ─► Pagamento (Pix, cartão ou na entrega)
        ─► Pedido PENDENTE ─► Meus pedidos

Admin ─► vê o pedido PENDENTE ─► confirma e muda o status até ENTREGUE (ou CANCELADO)
```

### 📦 Status do pedido

| Status | Quem define | Significado |
|---|---|---|
| 🟡 Pendente | automático | Acabou de ser feito, aguardando a loja |
| 🔵 Recebido | admin | A loja confirmou o pedido |
| 🟠 Preparando | admin | Está sendo separado |
| 🟣 Pronto | admin | Pronto para sair |
| 🟢 Entregue | admin | Chegou ao cliente |
| 🔴 Cancelado | admin | Cancelado |

---

## 💳 Pagamento

A tela de pagamento é **simulada** (demonstração): ninguém é cobrado e os dados do cartão **nunca são salvos**. Ela valida o formulário (número de cartão com o algoritmo de Luhn, validade, CVV), cria o pedido e guarda só a forma de pagamento escolhida.

Cartão de teste: `4111 1111 1111 1111`, qualquer validade futura e qualquer CVV.

**Para cobrar de verdade**, é preciso um gateway de pagamento. Os mais usados no Brasil: Mercado Pago, Stripe, Pagar.me e Asaas. O caminho é: criar a cobrança pela API do gateway (com a chave secreta no `.env`), levar o cliente ao pagamento e receber a confirmação por **webhook** (uma rota do site que o gateway chama). Em desenvolvimento, o webhook precisa de um endereço público (ex.: ngrok). A troca é feita dentro de `PagamentoController@store`.

---

## ⭐ Página do produto e avaliações

A página `/produto/{id}` segue o protótipo do Figma:

- **Galeria** da foto (com miniaturas e setas quando houver mais de uma) e **painel da empresa** com nome, nota média, preço, origem, **quantidade (− / +)**, o botão 🛒 (só adiciona ao carrinho) e **Comprar** (vai ao carrinho).
- **Abas** (Descrição, Ingredientes, Localização e Origem) que trocam sem recarregar a página.
- **Avaliações:** nota média, total de votos, filtro por nota (1 a 5 estrelas) e lista de comentários com rolagem.
- **Semelhantes:** as 4 bebidas mais parecidas com a que está aberta.

### Como funcionam as avaliações

| Regra | Detalhe |
|---|---|
| Quem avalia | Só cliente logado. O visitante vê um convite para entrar, e o admin não avalia |
| O que enviar | Nota de 1 a 5 e comentário opcional (até 500 letras) |
| Uma por pessoa | Cada cliente tem uma avaliação por bebida. Enviar de novo **atualiza** a anterior |
| Excluir | O próprio autor ou o admin |
| Nome exibido | Só o primeiro nome |

### Como as bebidas semelhantes são escolhidas

Cada bebida publicada ganha pontos em relação à que está aberta, e aparecem as 4 com mais pontos:

| Critério | Pontos |
|---|---|
| Mesma categoria | +3 |
| Cada tag em comum | +2 |
| Cada ingrediente em comum | +1 |
| Mesma origem (nacional ou internacional) | +1 |
| Preço até 30% parecido | +1 |

Bebidas sem nenhum ponto não aparecem. Por isso, quanto mais tags e ingredientes o admin cadastra, melhores ficam as sugestões.

---

## 🗺️ Principais páginas

| Quem | Endereço | O que é |
|---|---|---|
| Todos | `/` | Home com as bebidas por categoria |
| Todos | `/bebidas` | Catálogo com busca e filtros |
| Todos | `/produto/{id}` | Detalhes, avaliações e bebidas semelhantes |
| Todos | `/faq` | Perguntas frequentes |
| Todos | `/login`, `/register`, `/forgot-password` | Entrar, cadastrar, recuperar senha |
| Cliente | `/carrinho` | Carrinho |
| Cliente | `/pagamento` | Pagamento |
| Cliente | `/meus-pedidos` | Pedidos e status |
| Cliente e admin | `/profile` | Meu perfil |
| Admin | `/admin` | Visão geral |
| Admin | `/admin/pedidos` | Pedidos e status |
| Admin | `/admin/produtos` | Catálogo de produtos |
| Admin | `/admin/categorias` | Categorias e tags |
| Admin | `/admin/clientes` | Lista de clientes |

Quem não é administrador e tenta abrir `/admin/...` recebe erro 403.

---

## 📁 Onde fica cada coisa

```
app/
 ├─ Http/Controllers/
 │   ├─ HomeController.php            Home
 │   ├─ EcommerceController.php       Catálogo e filtros
 │   ├─ ProdutoDetalheController.php  Página do produto (detalhes, avaliações e semelhantes)
 │   ├─ AvaliacaoController.php       Salvar e excluir avaliações
 │   ├─ CarrinhoController.php        Carrinho, cupom e endereço
 │   ├─ PagamentoController.php       Pagamento (simulado) e criação do pedido
 │   ├─ PedidoController.php          Meus pedidos
 │   ├─ ContatoController.php         Formulário de contatos
 │   ├─ ProfileController.php         Perfil
 │   ├─ Auth/                         Login, cadastro, senha (Breeze)
 │   └─ Admin/                        Painel do admin
 ├─ Http/Middleware/EnsureUserIsAdmin.php
 ├─ Models/                           User, Produto, Categoria, Tag, Avaliacao, Pedido, PedidoItem, CarrinhoItem
 ├─ Services/Carrinho.php             Contas do carrinho (subtotal, frete, cupom, total)
 └─ Rules/Cpf.php
database/migrations/                  Estrutura das tabelas
database/seeders/                     Categorias e administrador
resources/
 ├─ css/app.css                       Cores, fontes, tema claro e classes prontas
 ├─ js/ecommerce.js                   Slider de preço e ingredientes do filtro
 └─ views/
     ├─ home, produto, cart, pagamento, faq, ecommerce
     ├─ pedidos/                      Meus pedidos
     ├─ admin/                        Telas do painel
     ├─ layouts/                      app, guest, navigation, filter
     ├─ components/                   card-produto, secao-produtos, footer, estrelas, ...
     └─ partials/                     head, avisos
routes/web.php                        Rotas do site
```

### 🗄️ Banco de dados

- **users**: nome, e-mail, CPF, nascimento, `tipo` (`cliente`, `admin`...) e senha.
- **categorias** e **tags**: cadastradas pelo admin.
- **produtos**: nome, descrição, preço, categoria, imagem, destaque, publicado, estabelecimento, origem, ingredientes e restrições.
- **produto_tag**: tabela pivot que liga produtos e tags.
- **avaliacoes**: nota (1 a 5) e comentário de cada cliente em cada produto (uma avaliação por pessoa em cada bebida).
- **carrinho_itens**: o carrinho de cada cliente.
- **pedidos** e **pedido_itens**: compras, com endereço, frete, desconto, cupom, forma de pagamento e status.

---

## 🎨 Cores, fontes e tema

Definidos em `resources/css/app.css`: preto `#000000`, branco `#FFFFFF` e vermelho `#B41019`. O botão ◐ alterna o tema claro/escuro. As classes `preto` e `branco` significam "cor do fundo" e "cor do texto" e se invertem no tema claro. O catálogo fica sempre escuro (`<x-app-layout forcar-escuro>`).

---

## 🆕 Atualizações

**Versão atual**
- ✅ **Nova página do produto**, seguindo o Figma: galeria, painel da empresa com **quantidade (− / +)**, abas (Descrição, Ingredientes, Localização e Origem), avaliações e semelhantes.
- ✅ **Avaliações:** nota de 1 a 5 e comentário, média e total de votos, filtro por nota e exclusão pelo autor ou pelo admin.
- ✅ **Bebidas semelhantes** calculadas a partir da bebida aberta (categoria, tags, ingredientes, origem e faixa de preço).

**Versão anterior**
- ✅ **Correção:** a relação `Categoria::produtos()` usava a coluna errada (`id_categoria`); agora usa `categoria_id`. Era o motivo de o cliente não ver os produtos.
- ✅ Home mostra **todos** os produtos publicados, uma seção por categoria.
- ✅ Cards só com **foto, nome, preço e botão Comprar**; clicar no card abre a **página do produto**.
- ✅ Nova **página do produto** (ingredientes, origem, restrições, tags e "você também pode gostar").
- ✅ Nova **tela de pagamento** (Pix, cartão e pagar na entrega), simulada.
- ✅ Pedido novo nasce **Pendente** (antes aparecia verde, como se estivesse pronto). Cada status tem a sua cor.
- ✅ **Rodapé** em todas as telas, com a ilustração `footer.png`.
- ✅ **FAQ** no menu, já com menu e rodapé.
- ✅ **Formulário de contato** redesenhado e funcionando (envia e-mail).

**Antes**
- Carrinho no banco, com cupom `DRINKS10` e frete grátis a partir de R$ 100.
- Conversão de todo o CSS próprio (home, carrinho, catálogo e filtro) para **Tailwind**, e carrossel em Alpine.
- Catálogo com filtros: categoria, preço, estabelecimento, origem, ingredientes e restrições.
- Painel do admin: visão geral, pedidos, produtos (com tags em tabela pivot e categorias), clientes.
- Cadastro volta ao login, janela de 18+ e tema claro/escuro.

---

## 🩺 Problemas comuns

| Sintoma | O que fazer |
|---|---|
| Tela sem estilo | O `npm run dev` precisa estar rodando |
| Fotos dos produtos não aparecem | Rode `php artisan storage:link` |
| Cliente não vê produtos | O produto precisa estar **Publicado**; confira também o `Categoria.php` (`hasMany(Produto::class)`) |
| `Target class ... does not exist` | Falta um arquivo ou a pasta está errada. Rode `composer dump-autoload` |
| `View [...] not found` | O arquivo não está na pasta certa de `resources/views` |
| Erro depois de copiar arquivos novos | Rode `php artisan optimize:clear` |
| Erro de coluna ou tabela não encontrada (ex.: `avaliacoes`) | Rode `php artisan migrate` |
| A página do produto não mostra semelhantes | Eles só aparecem se houver bebidas com categoria, tags ou ingredientes em comum |
| Não consigo entrar como admin | Rode `php artisan db:seed --class=AdminSeeder` |
| Qualquer outro erro | Veja a última mensagem em `storage/logs/laravel.log` |

---

## 🔮 Limitações e próximos passos

- O pagamento é **simulado** (veja a seção Pagamento).
- A pergunta de 18+ da home funciona só no navegador. A proteção real é que **comprar exige cadastro**, e o cadastro confere a idade no servidor.
- O admin consulta os clientes, mas não edita nem exclui.
- A galeria da página do produto aceita várias fotos, mas hoje cada produto tem **uma** (falta o envio de várias fotos no admin).
- Qualquer cliente logado pode avaliar uma bebida, mesmo sem ter comprado.
- O bloco "Empresa" mostra o nome do estabelecimento; ainda não existe o endereço dele.
- Ideias: gateway de pagamento real, e-mail ao cliente quando o status muda, painel de mensagens de contato, Distribuidoras e Adegas com os próprios produtos.

---

## 🔒 Segurança

- **Nunca** envie o `.env` para o GitHub.
- Troque a senha do administrador de teste antes de publicar o sistema.
- Nunca guarde número de cartão no banco: use sempre um gateway de pagamento.

---

Feito por estudantes como projeto integrador. 🥂
