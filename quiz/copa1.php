<?php
	$titulos = $_POST["titulos"];
	session_start();
	$_SESSION["titulos"] = $titulos;
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <title>Quiz Copa do Mundo</title>
    <link rel="stylesheet" href="css/copa.css">

</head>
<body>
<div class="container">
            <form action="copa2.php" method="post">
                <p>Em que ano a Copa do Mundo foi realizada pela primeira vez? </p>
                 
                    <p><input type="radio" name="inicio" value="1930">1930</p>
                    <p><input type="radio" name="inicio" value="1940">1940</p>
                    <p><input type="radio" name="inicio" value="1950">1950</p>
                    <p><input type="radio" name="inicio" value="1960">1960</p>

                <p><input type="submit" value="Próximo"></p>    
            </form> 
</div>
</body>
</html>