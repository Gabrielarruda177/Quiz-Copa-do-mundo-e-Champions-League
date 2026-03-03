<?php
	$rapido = $_POST["rapido"];
	session_start();
	$_SESSION["rapido"] = $rapido;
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
            <form action="copa6.php" method="post">
                <p>Qual foi a primeira seleção africana a chegar às quartas de final de uma Copa do Mundo?</p>
                 
                    <p><input type="radio" name="africa" value="Nigéria">Nigéria</p>
                    <p><input type="radio" name="africa" value="Camarões">Camarões</p>
                    <p><input type="radio" name="africa" value="Angola">Angola </p>
                    <p><input type="radio" name="africa" value="Senegal">Senegal</p>

                <p><input type="submit" value="Próximo"></p>    
            </form> 
</div>
</body>
</html>