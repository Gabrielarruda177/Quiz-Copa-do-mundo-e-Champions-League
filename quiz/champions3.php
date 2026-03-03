<?php
	$criacao = $_POST["criacao"];
	session_start();
	$_SESSION["criacao"] = $criacao;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz Champions League</title>
    <link rel="stylesheet" href="css/champions.css">
</head>
<body>
    <div class="container">
            <form action="champions4.php" method="post">
                <img class="barcelona-img" src="../quiz/img/barcelona.png">
                <p> Qual é o nome do time na imagem acima ?</p>

                    <p><input type="radio" name="barcelona" value="Benfica FC">Benfica FC</p>
                    <p><input type="radio" name="barcelona" value=">Borussia Dortmund FC">Borussia Dortmund FC</p>
                    <p><input type="radio" name="barcelona" value="Inter de Milão FC">Inter de Milão FC</p>
                    <p><input type="radio" name="barcelona" value="Barcelona FC">Barcelona FC</p>

                <p><input class="input-button" type="submit" value="Próximo"></p>    
            </form> 
    </div>
</body>
</html>