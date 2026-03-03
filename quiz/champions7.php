<?php
	$Ajax = $_POST["Ajax"];
	session_start();
	$_SESSION["Ajax"] = $Ajax;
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
            <form action="champions8.php" method="post">
                <p> Quantos gols o clube artilheiro da EUFA Champions League fez?</p>

                    <p><input type="radio" name="gols" value="1674">1674</p>
                    <p><input type="radio" name="gols" value="2155">2155</p>
                    <p><input type="radio" name="gols" value="1259">1259</p>
                    <p><input type="radio" name="gols" value="1103">1103</p>

                <p><input class="input-button" type="submit" value="Próximo"></p>    
            </form> 
    </div>
</body>
</html>