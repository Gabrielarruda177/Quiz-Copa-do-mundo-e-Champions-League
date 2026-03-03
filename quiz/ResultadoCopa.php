<?php 
session_start();

$respostas_corretas = [
    'titulos' => [
        'pergunta' => 'Qual país tem o maior número de títulos da Copa do Mundo?',
        'resposta' => 'Brasil'
    ],
    'inicio' => [
        'pergunta' => 'Em que ano a Copa do Mundo foi realizada pela primeira vez?',
        'resposta' => '1930'
    ],
    'artilheiro' => [
        'pergunta' => 'Quem é o maior artilheiro da história da Copa do Mundo?',
        'resposta' => 'Miroslav Klose'
    ],
    'Escobar' => [
        'pergunta' => 'Qual jogador colombiano foi tragicamente assassinado após marcar um gol contra na Copa do Mundo de 1994?',
        'resposta' => 'Andrés Escobar'
    ],  
    'rapido' => [
        'pergunta' => 'Qual jogador marcou o gol mais rápido da história das Copas?',
        'resposta' => 'Hakan Şükür'
    ],
    'africa' => [
        'pergunta' => 'Qual foi a primeira seleção africana a chegar às quartas de final de uma Copa do Mundo?',
        'resposta' => 'Camarões'
    ],
    'goleada' => [
        'pergunta' => 'Qual foi o maior placar registrado em uma partida da Copa do Mundo?',
        'resposta' => '10-1'
    ],
    'vencedor' => [
        'pergunta' => 'Qual seleção venceu a Copa do Mundo de 2018?',
        'resposta' => 'França'
    ],
    'Var' => [
        'pergunta' => 'Em que Copa foi usada pela primeira vez a tecnologia do VAR?',
        'resposta' => '2018'
    ],
    'invicto' => [
        'pergunta' => 'Qual seleção ganhou a Copa invicta pela última vez?',
        'resposta' => 'França em 2018'
    ],
];

$acertos = 0;
$total_perguntas = count($respostas_corretas);
$resultados = [];

foreach ($respostas_corretas as $pergunta => $detalhes) {
    $resposta_correta = $detalhes['resposta'];
    $resposta_usuario = isset($_SESSION[$pergunta]) ? $_SESSION[$pergunta] : 'Não respondida';

    if ($resposta_usuario === $resposta_correta) {
        $acertos++;
    }

    $resultados[] = [
        'pergunta' => $detalhes['pergunta'],
        'resposta_correta' => $resposta_correta,
        'resposta_usuario' => $resposta_usuario,
        'acertou' => $resposta_usuario === $resposta_correta
    ];
}

$porcentagem_acerto = ($acertos / $total_perguntas) * 100;
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Resultado do Quiz</title>
    <link rel="stylesheet" href="css/copa.css">
</head>
<body>
    <div class="container">
        <div class="result-container">
            <h1 class="result-text">Resultado do Quiz</h1>
            <p class="result-text">Você acertou <?= $acertos ?> de <?= $total_perguntas ?> perguntas.</p>
            <p class="result-text">Porcentagem de acerto: <?= round($porcentagem_acerto, 2) ?>%</p>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Pergunta</th>
                        <th>Sua Resposta</th>
                        <th>Resposta Correta</th>
                        <th>Acertou?</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($resultados as $resultado): ?>
                        <tr>
                            <td><?= $resultado['pergunta'] ?></td>
                            <td><?= $resultado['resposta_usuario'] ?></td>
                            <td><?= $resultado['resposta_correta'] ?></td>
                            <td><?= $resultado['acertou'] ? 'Sim' : 'Não' ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <button onclick="window.location.href='index.php'">Refazer Quiz</button>
    </div>
</body>
</html>
