<?php
session_start();
if ($_SESSION['competicao'] != 'copa') {
    header("Location: escolha.php");
}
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

            <form action="copa1.php" method="post">
                <p>Qual país tem o maior número de títulos da Copa do Mundo? </p>
                    <p><input type="radio" name="titulos" value="Alemanha">Alemanha</p>
                    <p><input type="radio" name="titulos" value="Itália">Itália</p>
                    <p><input type="radio" name="titulos" value="Brasil">Brasil</p>
                    <p><input type="radio" name="titulos" value="Argentina">Argentina</p>   
                <p
             ><input type="submit" value="Próximo"></p>    
            </form> 
</div>
</body>
</html>