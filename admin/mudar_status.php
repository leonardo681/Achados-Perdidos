
<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['tipo'] !== 'professor') {
    header("Location: ../admin/login.php");
    exit();
}
include_once '../includes/config.php';

$id = $_GET['id'];

$stmt = $pdo->prepare("UPDATE itens_achados SET status = 'Achado' WHERE id = ?");
$stmt->execute([$id]);

header("Location: ../area_funcionario.php");
exit();
?>
