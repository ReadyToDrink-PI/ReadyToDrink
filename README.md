# 🍷 Ready To Drink?

Plataforma web de venda de bebidas que conecta **quem compra** a **quem vende**: mais praticidade para o cliente e mais controle para o administrador.

Projeto de estudo (PI) feito com Laravel. Funciona no computador e no celular, e tem tema escuro e claro.

---

## ✨ O que o sistema faz

**👀 Visitante (sem conta)**
- 🏠 Abre a home e vê as bebidas publicadas, por categoria e em destaque.
- 🔞 Ao entrar, confirma se tem 18 anos ou mais. Quem responde "Não" é levado para fora do site.
- 🚫 Pode navegar, mas **não pode comprar** sem se cadastrar.

**🛒 Cliente**
- Cadastro com nome, CPF (validado), data de nascimento (só maiores de 18), e-mail e senha.
- Depois de se cadastrar, volta para a tela de login e entra com a conta nova.
- Compra bebidas, acompanha o status em **Meus pedidos** e edita os próprios dados, a senha ou exclui a conta em **Meu perfil**.
- Recupera a senha pelo "Esqueceu a senha?".

**🛠️ Administrador**
- 📊 **Visão geral:** pedidos, vendas, clientes, produtos publicados e top produtos, por semana, mês ou ano.
- 👥 **Clientes:** lista com busca (só consulta, sem editar nem excluir).
- 🍾 **Produtos:** criar, editar, excluir e publicar, com foto, nome, preço, descrição, categoria e tags.
- 🏷️ **Categorias e tags:** cadastra uma vez e depois escolhe no formulário do produto.
- 📦 **Pedidos:** vê todos os pedidos e muda o status (Recebido, Preparando, Pronto, Entregue, Cancelado).

---

## 🧰 Tecnologias

| Parte | Tecnologia |
|---|---|
| Back-end | Laravel (versão mais recente) + PHP |
| Login e cadastro | Laravel Breeze (Blade) |
| Visual | Tailwind CSS v4 |
| Interações | Alpine.js (já vem com o Breeze) e JavaScript simples |
| Build do front-end | Vite + npm |
| Banco de dados | MySQL (ou SQLite) |
| Fontes | Cinzel, Cinzel Decorative, Abril Fatface e Figtree |

---

## 📋 O que instalar antes

- **PHP** (a versão exigida pelo seu Laravel, normalmente 8.2 ou superior)
- **Composer**
- **Node.js** (versão LTS) e **npm**
- **MySQL** (XAMPP, Laragon ou similar). Se preferir, dá para usar SQLite.
- **Git**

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

### 3️⃣ Criar o arquivo de configuração

```bash
# Windows (CMD)
copy .env.example .env

# Mac, Linux ou Git Bash
cp .env.example .env
```

Depois gere a chave do app:

```bash
php artisan key:generate
```

### 4️⃣ Configurar o banco de dados

Crie um banco vazio (ex.: `readydrink`) e ajuste estas linhas no `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=readydrink
DB_USERNAME=root
DB_PASSWORD=

APP_URL=http://127.0.0.1:8000
APP_LOCALE=pt_BR
```

> **Usar SQLite no lugar do MySQL?** Deixe `DB_CONNECTION=sqlite`, apague as outras linhas `DB_*` e crie o arquivo `database/database.sqlite`.

### 5️⃣ Criar as tabelas e os dados iniciais

```bash
php artisan migrate
php artisan db:seed --class=CategoriaSeeder
php artisan db:seed --class=AdminSeeder
php artisan storage:link
```

- `migrate` cria as tabelas (usuários, produtos, categorias, tags, pedidos).
- `CategoriaSeeder` cadastra as categorias iniciais.
- `AdminSeeder` cria o administrador de teste.
- `storage:link` deixa as fotos dos produtos visíveis no site. **Sem esse comando as imagens não aparecem.**

### 6️⃣ Colocar as imagens do site

Salve em `public/img/`:

- `logo.png`: o logo do Ready Drink
- as imagens das telas de login, cadastro e recuperação de senha (os nomes estão no `imagem="..."` de cada arquivo em `resources/views/auth/`, por exemplo `whisky.png`)

### 7️⃣ Ligar o sistema

Abra **dois terminais** na pasta do projeto e deixe os dois abertos:

```bash
# Terminal 1: o site
php artisan serve

# Terminal 2: o CSS e o JavaScript
npm run dev
```

Acesse **http://127.0.0.1:8000**.

---

## 🔑 Acessos de teste

| Tipo | E-mail | Senha |
|---|---|---|
| Administrador | `admin@readydrink.com` | `Admin@12345` |
| Cliente | crie em **Cadastrar** | a que você escolher |

⚠️ **Troque a senha do administrador** em *Meu perfil → Alterar senha* logo no primeiro acesso, e nunca use essa senha de teste num servidor público.

Para transformar uma conta existente em administrador:

```bash
php artisan tinker
```
```php
App\Models\User::where('email', 'seu@email.com')->update(['tipo' => 'admin']);
```

Para recuperar senha sem e-mail configurado, deixe `MAIL_MAILER=log` no `.env`: o link de redefinição aparece em `storage/logs/laravel.log`.

---

## 🔄 Como o fluxo funciona

```
Visitante ──► Home (pergunta "18+?") ──► navega, mas "Comprar" pede login
     │
     ├─► Cadastrar ──► volta para o Login ──► Entrar ──► Home (cliente)
     │
Cliente ──► Comprar ──► Meus pedidos (acompanha o status)

Admin ──► Login ──► /admin ──► Pedidos · Produtos · Clientes · Categorias e tags
```

Depois do login, a rota `/dashboard` decide para onde ir: **admin vai para `/admin`** e **cliente vai para a home**.

---

## 🗺️ Principais páginas

| Quem | Endereço | O que é |
|---|---|---|
| Todos | `/` | Home com as bebidas |
| Todos | `/login`, `/register`, `/forgot-password` | Entrar, cadastrar, recuperar senha |
| Cliente | `/meus-pedidos` | Pedidos do cliente |
| Cliente e admin | `/profile` | Meu perfil |
| Admin | `/admin` | Visão geral |
| Admin | `/admin/pedidos` | Pedidos e status |
| Admin | `/admin/produtos` | Catálogo de produtos |
| Admin | `/admin/categorias` | Categorias e tags |
| Admin | `/admin/clientes` | Lista de clientes |

Quem não é administrador e tenta abrir `/admin/...` recebe o erro 403.

---

## 📁 Onde fica cada coisa

```
app/
 ├─ Http/Controllers/
 │   ├─ HomeController.php            Home pública
 │   ├─ PedidoController.php          Compras do cliente
 │   ├─ ProfileController.php         Perfil
 │   ├─ Auth/                         Login, cadastro, senha (Breeze)
 │   └─ Admin/                        Painel do admin
 ├─ Http/Middleware/EnsureUserIsAdmin.php   Barra quem não é admin
 ├─ Http/Requests/ProdutoRequest.php        Regras do formulário de produto
 ├─ Models/                           User, Produto, Categoria, Tag, Pedido, PedidoItem
 └─ Rules/Cpf.php                     Validação de CPF
database/
 ├─ migrations/                       Estrutura das tabelas
 └─ seeders/                          Categorias e administrador
resources/
 ├─ css/app.css                       Cores, fontes, tema claro e classes prontas
 └─ views/                            Telas (Blade)
routes/
 ├─ web.php                           Rotas do site
 └─ auth.php                          Rotas de login e cadastro (Breeze)
```

### 🗄️ Banco de dados

- **users**: nome, e-mail, CPF, nascimento, `tipo` (`cliente` ou `admin`) e senha.
- **categorias** e **tags**: cadastradas pelo admin.
- **produtos**: nome, descrição, preço, categoria, imagem, destaque e publicado.
- **produto_tag**: tabela pivot que liga cada produto às suas tags (um produto tem várias tags, e uma tag está em vários produtos).
- **pedidos** e **pedido_itens**: compras dos clientes e o que foi comprado.

---

## 🎨 Cores, fontes e tema

Definidos em `resources/css/app.css`:

- Cores: **preto** `#000000`, **branco** `#FFFFFF` e **vermelho** `#B41019`
- Fontes: Cinzel, Cinzel Decorative e Abril Fatface
- **Tema claro/escuro:** o botão ◐ do menu alterna e lembra a escolha no navegador. As classes `preto` e `branco` significam "cor do fundo" e "cor do texto", e se invertem no tema claro.

---

## 🩺 Problemas comuns

| Sintoma | O que fazer |
|---|---|
| Tela sem estilo (tudo branco e sem CSS) | O `npm run dev` precisa estar rodando. Se der `Can't resolve 'tailwindcss'`, rode `npm install` de novo |
| Fotos dos produtos não aparecem | Rode `php artisan storage:link` |
| `Target class ... does not exist` | Falta um arquivo ou a pasta está errada. Confira o nome e rode `composer dump-autoload` |
| `View [...] not found` | O arquivo da tela não está na pasta certa de `resources/views` |
| Erro depois de copiar arquivos novos | Rode `php artisan optimize:clear` |
| Não consigo entrar como admin | Rode `php artisan db:seed --class=AdminSeeder` e use o login da tabela de acessos de teste |
| Qualquer outro erro | Veja a última mensagem em `storage/logs/laravel.log` |

---

## 🔮 Limitações atuais e próximos passos

- Cada pedido tem **um produto** (com quantidade). Ainda não há carrinho nem pagamento.
- A pergunta de 18+ da home funciona só no navegador. A proteção real é que **comprar exige cadastro**, e o cadastro confere a idade no servidor.
- O admin consulta os clientes, mas não edita nem exclui. Cada cliente cuida dos próprios dados.
- Próximas ideias: carrinho, pagamento, endereço de entrega, perfis de Distribuidora e Adega, e notificações de pedido.

---

## 🔒 Segurança

- **Nunca** envie o arquivo `.env` para o GitHub (ele já vem ignorado pelo `.gitignore` do Laravel).
- Troque a senha do administrador de teste antes de publicar o sistema.

---
