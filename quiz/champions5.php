<?php
	$Trabzonspor = $_POST["Trabzonspor"];
	session_start();
	$_SESSION["Trabzonspor"] = $Trabzonspor;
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
            <form action="champions6.php" method="post">
                <p> Qual é o clube com mais títulos consecutivos na Champions League?</p>

                    <p><input type="radio" name="Madrid" value="Liveropool FC">Liveropool FC</p>
                    <p><input type="radio" name="Madrid" value="Arsenal FC">Arsenal FC</p>
                    <p><input type="radio" name="Madrid" value="Real Madrid FC">Real Madrid FC</p>
                    <p><input type="radio" name="Madrid" value="Manchester City FC">Manchester City FC</p>

                <p><input class="input-button" type="submit" value="Próximo"></p>    
            </form> 
    </div>
</body>
</html>