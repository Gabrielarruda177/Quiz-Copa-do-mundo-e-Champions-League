<?php
	$gols = $_POST["gols"];
	session_start();
	$_SESSION["gols"] = $gols;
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
            <form action="champions9.php" method="post">
                <p> Quem é o artilheiro da EUFA Champions League?</p>

                    <p><input type="radio" name="jogador" value="Cristiano Ronaldo">Cristiano Ronaldo</p>
                    <p><input type="radio" name="jogador" value="Neymar Júnior">Neymar Júnior</p>
                    <p><input type="radio" name="jogador" value="Lionel Messi">Lionel Messi</p>
                    <p><input type="radio" name="jogador" value="Robert Lewandowski">Robert Lewandowski</p>

                <p><input class="input-button" type="submit" value="Próximo"></p>    
            </form> 
    </div>
</body>
</html>