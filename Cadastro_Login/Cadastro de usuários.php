<?php
session_start();
if(isset($_SESSION["usuarios"]))
{
    header("location: ../Filmes/index.php");
    exit;
}
if(!empty($_POST["usuario"]) and !empty($_POST["senha"]))
{
    require_once __DIR__ . '/../config.php';
    $conn = getDBConnection();

    $stmt = $conn->prepare("SELECT * FROM usuarios WHERE nome = :nome AND senha = :senha");
    $stmt->execute([':nome' => $_POST['usuario'], ':senha' => $_POST['senha']]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if(!empty($usuario))
    {
        $_SESSION["usuarios"] = $usuario["nome"];
        $_SESSION["email"] = $usuario["email"];
        header("location: ../Filmes/index.php");
        exit;
    }
}
?>
