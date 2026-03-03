<?php 
session_start();

$respostas_corretas = [
    'presidente' => [
        'pergunta' => 'De qual pessoa surgiu a ideia de criar a competição?',
        'resposta' => 'Jacques Ferran e Gabriel Hanot'
    ],
    'criacao' => [
        'pergunta' => 'Em qual ano a competição foi criada?',
        'resposta' => '1955'
    ],
    'barcelona' => [
        'pergunta' => 'Qual é o nome do time na imagem acima?',
        'resposta' => 'Barcelona FC'
    ],
    'Trabzonspor' => [
        'pergunta' => 'Qual é o nome do time da imagem acima?',
        'resposta' => 'Trabzonspor FC'
    ],  
    'Madrid' => [
        'pergunta' => ' Qual é o clube com mais títulos consecutivos na Champions League?',
        'resposta' => 'Real Madrid FC'
    ],
    'Ajax' => [
        'pergunta' => 'Quantos títulos o clube Ajax FC conquistou no campeonato?',
        'resposta' => '4'
    ],
    'gols' => [
        'pergunta' => ' Quantos gols o clube artilheiro da UEFA Champions League fez?',
        'resposta' => '1103'
    ],
    'jogador' => [
        'pergunta' => 'Quem é o artilheiro da UEFA Champions League?',
        'resposta' => 'Cristiano Ronaldo'
    ],
    'assistencia' => [
        'pergunta' => 'Quem é o jogador com mais assistências na UEFA Champions League?',
        'resposta' => 'Cristiano Ronaldo'
    ],
    'Heroi' => [
        'pergunta' => 'Quem é o jogador que está na imagem acima?',
        'resposta' => 'Ferenc Puskás'
    ],
];

$acertos = 0;
$total_perguntas = count($respostas_corretas);
$resultados = [];

foreach ($respostas_corretas as $pergunta => $detalhes) {
    $resposta_correta = trim(strtolower($detalhes['resposta']));
    $resposta_usuario = isset($_SESSION[$pergunta]) ? trim(strtolower($_SESSION[$pergunta])) : 'Não respondida';

    if ($resposta_usuario === $resposta_correta) {
        $acertos++;
    }

    $resultados[] = [
        'pergunta' => $detalhes['pergunta'],
        'resposta_correta' => $detalhes['resposta'],
        'resposta_usuario' => $_SESSION[$pergunta] ?? 'Não respondida',
        'acertou' => $resposta_usuario === $resposta_correta
    ];
}

$porcentagem_acerto = ($acertos / $total_perguntas) * 100;
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz Champions League</title>
    <link rel="stylesheet" href="css/champions.css">
</head>
<body>
    <div class="container">
        <div class="container-resultado">
            <h1>Resultado do Quiz</h1>
            <p>Você acertou <?= $acertos ?> de <?= $total_perguntas ?> perguntas.</p>
            <p>Porcentagem de acerto: <?= round($porcentagem_acerto, 2) ?>%</p>

            <table border="1">
                <tr>
                    <th>Pergunta</th>
                    <th>Sua Resposta</th>
                    <th>Resposta Correta</th>
                    <th>Acertou?</th>
                </tr>
                <?php foreach ($resultados as $resultado): ?>
                    <tr>
                        <td><?= htmlspecialchars($resultado['pergunta']) ?></td>
                        <td><?= htmlspecialchars($resultado['resposta_usuario']) ?></td>
                        <td><?= htmlspecialchars($resultado['resposta_correta']) ?></td>
                        <td class="<?= $acertou ? 'Sim' : 'Não' ?>"></td>

                    </tr>
                <?php endforeach; ?>
            </table>

            <div style="margin-top: 20px;">
                <button onclick="window.location.href='home.php'">Refazer Quiz</button>
            </div>
        </div>
    </div>
</body>
</html>
