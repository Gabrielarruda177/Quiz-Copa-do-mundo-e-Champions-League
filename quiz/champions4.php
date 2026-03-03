<?php
	$barcelona = $_POST["barcelona"];
	session_start();
	$_SESSION["barcelona"] = $barcelona;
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
            <form action="champions5.php" method="post">
            <img class="tranbzonspor-img" src="../quiz/img/tranbzonspor.png">
                <p> Qual é o nome do time da imagem acima?</p>

                    <p><input type="radio" name="Trabzonspor" value="Estrela Vermelha FC">Estrela Vermelha FC</p>
                    <p><input type="radio" name="Trabzonspor" value="Dynamo Zagreb FC">Dynamo Zagreb FC</p>
                    <p><input type="radio" name="Trabzonspor" value="Steaua București FC">Steaua București FC</p>
                    <p><input type="radio" name="Trabzonspor" value="Trabzonspor FC">Trabzonspor FC</p>

                <p><input class="input-button" type="submit" value="Próximo"></p>    
            </form> 
    </div>
</body>
</html>