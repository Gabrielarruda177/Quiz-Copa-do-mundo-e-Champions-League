<?php
$artilheiro = $_POST["artilheiro"];
session_start();
$_SESSION["artilheiro"] = $artilheiro;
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
            <form action="copa4.php" method="post">
                <p>Qual jogador colombiano foi tragicamente assassinado após marcar um gol contra na Copa do Mundo de 1994? </p>
                 
                    <p><input type="radio" name="Escobar" value="Carlos Valderrama">Carlos Valderrama</p>
                    <p><input type="radio" name="Escobar" value="Faustino Asprilla">Faustino Asprilla</p>
                    <p><input type="radio" name="Escobar" value="Andrés Escobar">Andrés Escobar</p>
                    <p><input type="radio" name="Escobar" value="Freddy Rincón">Freddy Rincón</p>

                <p><input type="submit" value="Próximo"></p>    
            </form> 
</div>
</body>
</html>