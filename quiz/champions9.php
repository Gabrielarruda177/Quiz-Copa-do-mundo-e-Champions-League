<?php
	$jogador = $_POST["jogador"];
	session_start();
	$_SESSION["jogador"] = $jogador;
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
            <form action="champions10.php" method="post">
                <p> Quem é o jogador com mais assitências na EUFA Champions League?</p>

                    <p><input type="radio" name="assitencia" value="Kevin De Bruyne">Kevin De Bruyne</p>
                    <p><input type="radio" name="assitencia" value="Iniesta">Iniesta</p>
                    <p><input type="radio" name="assitencia" value="Xavi">Xavi</p>
                    <p><input type="radio" name="assitencia" value="Cristiano Ronaldo">Cristiano Ronaldo</p>

                <p><input class="input-button" type="submit" value="Próximo"></p>    
            </form> 
    </div>
</body>
</html>