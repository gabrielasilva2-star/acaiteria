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
    <a href="#">Início</a>
    <a href="#cardapio">Cardápio</a>
    <a href="#contato">Contato</a>
  </nav>
</header>

<section class="banner">
    <div class="banner-texto">
        <h1>Açaí do Melhor Jeito</h1>
        <p>Mais cremoso, mais sabor, mais felicidade.</p>
        <a href="#cardapio" class="btn">Ver Cardápio</a>
    </div>
    <img src="img/banner.jpg" alt="Açaí">
</section>

<section style="padding:40px; text-align:center">
    <h2>Por que escolher nosso açaí?</h2>
    <p>✔️ Ingredientes selecionados</p>
    <p>✔️ Entrega rápida</p>
    <p>✔️ Atendimento de qualidade</p>
</section>

<section class="hero" id="inicio">
  <h2>Açaí na Garrafa</h2>
  <p>Sabor, energia e tradição</p>

  <div class="redes-sociais">
      <a href="https://www.instagram.com/mimmo_acai" target="_blank" class="insta">
          Instagram
      </a>

      <a href="https://wa.me/5587996566636" target="_blank" class="whats">
          WhatsApp
      </a>
  </div>

</section>

<section id="cardapio">
  <h3>Cardápio</h3>
  <?php include 'cardapio.php'; ?>
</section>

<footer id="contato">
  © 2025 - Mimmo Açaí - Contato: (87) 99656-6636
</footer>

</body>
</html>
