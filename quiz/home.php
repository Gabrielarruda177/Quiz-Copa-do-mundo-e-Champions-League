<?php
session_start(); 
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bem-vindo</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <div class="formulario">
            <form action="escolha.php" method="post">
                <p>Digite o seu nome: 
                    <input type="text" name="nome" placeholder="Digite seu nome..." required>
                </p>
                <p><input type="submit" value="Próximo"></p>
            </form>
        </div>
    </div>  
</body>
</html>
