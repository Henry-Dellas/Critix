<?php
require_once __DIR__ . '/../config.php';
$pdo = getDBConnection();
$id = $_GET['id'] ?? 0;

$stmt = $pdo->prepare("SELECT imagem FROM filmes WHERE id = ?");
$stmt->execute([$id]);
$stmt->bindColumn('imagem', $imagem, PDO::PARAM_LOB);
$stmt->fetch(PDO::FETCH_BOUND);

if (!empty($imagem)) {
    header("Content-Type: image/jpeg");
    fpassthru($imagem); 
    exit;
} else {
    header("Content-Type: text/plain");
    echo "Imagem não encontrada.";
    exit;
}
