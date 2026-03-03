<?php
	$Madrid = $_POST["Madrid"];
	session_start();
	$_SESSION["Madrid"] = $Madrid;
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
            <form action="champions7.php" method="post">
                <p> Quantos títulos o clube Ajax FC conquistou no campeonato?</p>

                    <p><input class="question-6" type="radio" name="Ajax" value="5">5</p>
                    <p><input class="question-6" type="radio" name="Ajax" value="2">2</p>
                    <p><input class="question-6" type="radio" name="Ajax" value="6">6</p>
                    <p><input class="question-6" type="radio" name="Ajax" value="4">4</p>

                <p><input class="input-button" type="submit" value="Próximo"></p>    
            </form> 
    </div>
</body>
</html>