<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Mimmo Açaí | Açaíteria</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<header>
    <h1>Mimmo Açaí</h1>
    <nav>
        <a href="#inicio">Início</a>
        <a href="#servicos">Serviços</a>
        <a href="#cardapio">Cardápio</a>
        <a href="#contato">Contato</a>
    </nav>
</header>

<section class="hero" id="inicio">
    <div class="hero-overlay"></div>

    <div class="hero-content">
        <h2>Mimmo Açaí</h2>
        <p>Sabor, energia e tradição</p>

        <div class="hero-botoes">
            <a href="#cardapio" class="btn-hero">Ver Cardápio</a>
            <a href="https://wa.me/5587996566636" target="_blank" class="btn-hero outline">
                Pedir no Whats
            </a>
        </div>
    </div>
</section>



<section id="servicos" style="padding:50px 20px; text-align:center">
    <h2>Nossos Serviços</h2>

    <div class="cardapio-container">

        <div class="card">
            <h3>🍧 Cardápio</h3>
            <p>Conheça nossos sabores e tamanhos</p>
            <a href="#cardapio" class="btn-whats">Ver Cardápio</a>
        </div>

        <div class="card">
            <h3>📸 Instagram</h3>
            <p>Acompanhe novidades e promoções</p>
            <a href="https://www.instagram.com/mimmo_acai" target="_blank" class="insta">
                Abrir Instagram
            </a>
        </div>

        <div class="card">
            <h3>💬 WhatsApp</h3>
            <p>Faça seu pedido rápido pelo Whats</p>
            <a href="https://wa.me/5587996566636" target="_blank" class="whats">
                Chamar no Whats
            </a>
        </div>

    </div>
</section>

<section style="padding:40px; text-align:center">
    <h2>Por que escolher nosso açaí?</h2>
    <p>✔️ Ingredientes selecionados</p>
    <p>✔️ Entrega rápida</p>
    <p>✔️ Atendimento de qualidade</p>
</section>

<section id="cardapio">
    <h3 style="text-align:center">Cardápio</h3>

    <?php include "cardapio.php"; ?>

</section>

<footer id="contato">
    © 2025 - Mimmo Açaí <br>
    Contato: (87) 99656-6636
</footer>

<a href="https://wa.me/5587996566636" target="_blank" class="whats-float">
    💬
</a>

</body>
</html>
