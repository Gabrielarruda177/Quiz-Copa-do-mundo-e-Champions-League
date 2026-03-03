<?php
	$vencedor = $_POST["vencedor"];
	session_start();
	$_SESSION["vencedor"] = $vencedor;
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
            <form action="copa9.php" method="post">
                <p>Em que Copa foi usada pela primeira vez a tecnologia do VAR?</p>
                 
                    <p><input type="radio" name="Var" value="1950">1950</p>
                    <p><input type="radio" name="Var" value="2006">2006</p>
                    <p><input type="radio" name="Var" value="1962">1962</p>
                    <p><input type="radio" name="Var" value="2018">2018</p>

                <p><input type="submit" value="Próximo"></p>    
            </form> 
</div>
</body>
</html>