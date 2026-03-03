<?php
	$inicio = $_POST["inicio"];
	session_start();
	$_SESSION["inicio"] = $inicio;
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
            <form action="copa3.php" method="post">
                <p>Quem é o maior artilheiro da história da Copa do Mundo? </p>
                 
                    <p><input type="radio" name="artilheiro" value="Ronaldo Nazário">Ronaldo Nazário</p>
                    <p><input type="radio" name="artilheiro" value="Miroslav Klose">Miroslav Klose</p>
                    <p><input type="radio" name="artilheiro" value="Lionel Messi"> Lionel Messi</p>
                    <p><input type="radio" name="artilheiro" value="Pelé">Pelé</p>

                <p><input type="submit" value="Próximo"></p>    
                <form action="copa1.php" method="post">

            </form> 
</form>
</div>
</body>
</html>