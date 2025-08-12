<?php
session_start();

if (isset($_GET['nome']) && !empty($_GET['nome'])) {
    $_SESSION['nome'] = $_GET['nome'];
    header('Location: mostra.php');
    exit();
} else {
    
    header('Location: primeira.php');
    exit();
}
?>