<?php
session_start();
if ($_SESSION['competicao'] != 'champions') {
    header("Location: escolha.php"); 
}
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
            <form action="champions2.php" method="post">
                <p> De qual pessoa surgiu a ideia de criar a competição?</p>

                    <p><input type="radio" name="presidente" value="Gianni Infantino">Gianni Infantino</p>
                    <p><input type="radio" name="presidente" value="Jacques Ferran e Gabriel Hanot">Jacques Ferran e Gabriel Hanot</p>
                    <p><input type="radio" name="presidente" value="Ednaldo Rodrigues">Ednaldo Rodrigues</p>
                    <p><input type="radio" name="presidente" value="Victor Montagliani">Victor Montagliani</p>

                <p><input class="input-button" type="submit" value="Próximo"></p>    
            </form> 
    </div>
</body>
</html>
