<?php
session_start(); 

$competicao = $_POST['competicao'];

$_SESSION['competicao'] = $competicao;

if ($competicao == "champions") {
    header("Location: quiz_champions.php");
} elseif ($competicao == "copa") {
    header("Location: quiz_copa.php");
}
exit; //
?>

