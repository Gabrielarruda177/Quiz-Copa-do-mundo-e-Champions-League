<?php
	$presidente = $_POST["presidente"];
	session_start();
	$_SESSION["presidente"] = $presidente;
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
            <form action="champions3.php" method="post">
                <p> Em qual ano a competição foi criada?</p>

                    <p><input type="radio" name="criacao" value="1955">1955</p>
                    <p><input type="radio" name="criacao" value="1967">1967</p>
                    <p><input type="radio" name="criacao" value="1978">1978</p>
                    <p><input type="radio" name="criacao" value="1945">1945</p>

                <p><input class="input-button" type="submit" value="Próximo"></p>    
            </form> 
    </div>
</body>
</html>