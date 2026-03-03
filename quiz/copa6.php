<?php
	$africa = $_POST["africa"];
	session_start();
	$_SESSION["africa"] = $africa;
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
            <form action="copa7.php" method="post">
                <p>Qual foi o maior placar registrado em uma partida da Copa do Mundo?</p>
                 
                    <p><input type="radio" name="goleada" value="7-1<"> 7-1</p>
                    <p><input type="radio" name="goleada" value=" 8-1"> 8-1</p>
                    <p><input type="radio" name="goleada" value="10-2">10-2</p>
                    <p><input type="radio" name="goleada" value="10-1">10-1</p>

                <p><input type="submit" value="Próximo"></p>    
            </form> 
</div>
</body>
</html>