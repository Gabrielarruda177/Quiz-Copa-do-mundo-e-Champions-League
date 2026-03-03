<?php
	$Escobar = $_POST["Escobar"];
	session_start();
	$_SESSION["Escobar"] = $Escobar;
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
            <form action="copa5.php" method="post">
                     <p>Qual jogador marcou o gol mais rápido da história das Copas? </p>
                 
                        <p><input type="radio" name="rapido" value="Hakan Şükür">Hakan Şükür</p>
                        <p><input type="radio" name="rapido" value="Geoff Hurst">Geoff Hurst</p>
                        <p><input type="radio" name="rapido" value="Pelé">Pelé</p>
                        <p><input type="radio" name="rapido" value="Neymar">Neymar</p>

                     <p><input type="submit" value="Próximo"></p>    
            </form> 
</div>
</body>
</html>