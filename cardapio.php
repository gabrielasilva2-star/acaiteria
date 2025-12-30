<?php
include __DIR__ . "/config/db.php";

$sql = "SELECT * FROM cardapio WHERE ativo = 1";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Cardápio | Açaíteria</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<section class="produtos">
    <h2 style="text-align:center; margin-bottom:30px;">🍧 Nosso Cardápio</h2>

    <div class="cardapio-container">

        <?php if ($result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>

                <div class="card">
                    <img src="img/<?php echo htmlspecialchars($row['imagem']); ?>"
                         alt="<?php echo htmlspecialchars($row['nome']); ?>">

                    <h4 class="produto-nome">
                        <?php echo htmlspecialchars($row['nome']); ?>
                    </h4>

                    <p class="produto-desc">
                        <?php echo htmlspecialchars($row['descricao']); ?>
                    </p>

                    <strong class="produto-preco">
                        R$ <?php echo number_format($row['preco'], 2, ',', '.'); ?>
                    </strong>

                    <a class="btn-whats"
                       href="https://wa.me/5587996566636?text=<?php 
                           echo urlencode('Olá! Quero o produto: ' . $row['nome']); 
                       ?>"
                       target="_blank">
                        Pedir no WhatsApp
                    </a>
                </div>

            <?php endwhile; ?>
        <?php else: ?>
            <p style="text-align:center;">Nenhum produto disponível no momento.</p>
        <?php endif; ?>

    </div>
</section>

<!-- BOTÃO FIXO WHATSAPP -->
<a href="https://wa.me/5587996566636" class="whatsapp" target="_blank">💬</a>

</body>
</html>
