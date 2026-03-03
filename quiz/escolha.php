
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Quiz de Futebol</title>
  <link rel="stylesheet" href="css/escolha.css">
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">
</head>
<body>
  <form class="card" method="POST" action="quiz.php">
    <h2>Olá, <strong>Bolzani</strong>! Escolha sua competição:</h2>
    
    <div class="opcoes">
      <label class="option">
        <input type="radio" name="competicao" value="champions" required>
        <img src="img/champions.png" alt="Champions League">
        <span>Champions</span>
      </label>

      <label class="option">
        <input type="radio" name="competicao" value="copa">
        <img src="img/copa.png" alt="Copa do Mundo">
        <span>Copa do Mundo</span>
      </label>
    </div>

    <button class="btn" type="submit">Ir para o Quiz</button>
  </form>
</body>
</html>

