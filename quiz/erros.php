<?php
session_start();
$respostas = $_SESSION["respostas"] ?? [];
$nome = $_SESSION["nome"] ?? "Visitante";

// Filtra apenas os erros
$erros = array_filter($respostas, fn($res) => $res["correto"] === "❌");
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Respostas Incorretas</title>
    <link rel="stylesheet" href="css/erros.css">
</head>
<body>
    <div class="container">
        <h2 class="titulo">👀 Olá, <?php echo htmlspecialchars($nome); ?>! Veja abaixo suas respostas incorretas:</h2>

        <p class="resumo">Você errou <?php echo count($erros); ?> de <?php echo count($respostas); ?> perguntas.</p>

        <?php foreach ($erros as $resposta): ?>
            <div class="bloco-resposta erro">
                <h3><?php echo htmlspecialchars($resposta['pergunta']); ?></h3>

                <p class="erro">❌ Sua resposta: <strong><?php echo htmlspecialchars($resposta['resposta']) ?: 'Não respondida'; ?></strong></p>

                <?php if (!empty($resposta['resposta_correta'])): ?>
                    <p class="correta">✅ Resposta correta: <strong><?php echo htmlspecialchars($resposta['resposta_correta']); ?></strong></p>
                <?php else: ?>
                    <p class="correta">✅ Resposta correta: <em>Não definida</em></p>
                <?php endif; ?>

                <hr class="linha">
            </div>
        <?php endforeach; ?>

        <div class="botoes">
            <a href="resultado.php" class="botao">🔁 Ver resultado completo</a>
            <a href="index.php" class="botao voltar">🏠 Voltar ao início</a>
        </div>
    </div>

    <?php
    // Limpa as respostas da sessão
    $_SESSION["respostas"] = [];
    ?>
</body>
</html>
