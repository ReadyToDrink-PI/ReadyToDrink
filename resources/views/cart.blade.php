<!DOCTYPE html>
<html lang="pt-BR">
<head>
    @include('partials.head')

    @vite(['resources/css/cart.css'])
</head>
<body>
    @include('layouts.navigation')

    <main class="cart-page">

        <div class="cart-content">

            <div class="cart-progress">
                <h1>Check</h1>
            </div>

            <section class="cart-empty">
                <h2>Seu carrinho está vazio!</h2>
                <p>Não há pedidos no carrinho.</p>

                <a href="{{ route('home') }}">Explorar bebidas</a>
            </section>

            <section class="cart-summary">

                <div class="delivery-address">
                    <h2>Endereço da entrega</h2>
                </div>

                <div class="cart-costs">

                    <div>
                        <span>Sub.total</span>
                        <span>R$ 0,00</span>
                    </div>

                    <div>
                        <span>Frete</span>
                        <span>---</span>
                    </div>

                    <div>
                        <span>Cupons</span>
                        <span>---</span>
                    </div>

                </div>

                <div class="cart-total">
                    <span>Total</span>
                    <span>R$ 0,00</span>
                </div>

            </section>

            <div class="cart-actions">

                <button type="button" class="buy-button">
                    Comprar
                </button>

                <a href="{{ route('home') }}" class="continue-button">Continuar comprando</a>

            </div>

        </div>

    </main>
</body>
</html>
