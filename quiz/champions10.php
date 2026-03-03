<?php
	$assitencia = $_POST["assitencia"];
	session_start();
	$_SESSION["assitencia"] = $assitencia;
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
            <form action="ResultadoChampions.php" method="post">
            <img class="puskas-img" src="../quiz/img/puskas.png">
                <p> Quem é o jogador que está na imagem acima?</p>

                    <p><input type="radio" name="Heroi" value="Ferenc Puskás">Ferenc Puskás</p>
                    <p><input type="radio" name="Heroi" value="Eusébio">Eusébio</p>
                    <p><input type="radio" name="Heroi" value="Cruyff">Cruyff</p>
                    <p><input type="radio" name="Heroi" value="Yashin">Yashin</p>

                <p><input class="input-button" type="submit" value="Próximo"></p>    
            </form> 
    </div>
</body>
</html>