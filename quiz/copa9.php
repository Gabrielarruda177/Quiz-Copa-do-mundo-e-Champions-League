<?php
	$Var = $_POST["Var"];
	session_start();
	$_SESSION["Var"] = $Var;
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
            <form action="ResultadoCopa.php" method="post">
                <p>Qual seleção ganhou a Copa invicta pela última vez?</p>
                 
                    <p><input type="radio" name="invicto" value="Brasil em 2002">Brasil em 2002</p>
                    <p><input type="radio" name="invicto" value="Espanha em 2010">Espanha em 2010</p>
                    <p><input type="radio" name="invicto" value="França em 2018">França em 2018</p>
                    <p><input type="radio" name="invicto" value="Brasil em 1958">Brasil em 1958</p>

                <p><input type="submit" value="Próximo"></p>    
            </form> 
</div>
</body>
</html>