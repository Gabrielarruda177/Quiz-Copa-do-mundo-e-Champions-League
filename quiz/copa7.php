<?php
	$goleada = $_POST["goleada"];
	session_start();
	$_SESSION["goleada"] = $goleada;
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Copa</title>
    <title>Quiz Copa do Mundo</title>
    <link rel="stylesheet" href="css/copa.css">
</head>
<body>
<div class="container">
            <form action="copa8.php" method="post">
                <p>Qual seleção venceu a Copa do Mundo de 2018? </p>
                 
                    <p><input type="radio" name="vencedor" value="França">França</p>
                    <p><input type="radio" name="vencedor" value=" Brasil"> Brasil</p>
                    <p><input type="radio" name="vencedor" value="Alemanha">Alemanha</p>
                    <p><input type="radio" name="vencedor" value="Argentina">Argentina</p>

                <p><input type="submit" value="Próximo"></p>    
            </form> 
</div>
</body>
</html>