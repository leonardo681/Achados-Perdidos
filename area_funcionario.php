<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Área do Funcionário</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['tipo'] !== 'professor') {
    header("Location: admin/login.php");
    exit();
}
include_once 'includes/config.php';
include_once 'includes/header.php';

$conexao = mysqli_connect("localhost", "root", "", "fmp_login");

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['mudar_status'])) {
    $id_item = intval($_POST['item_id']);
    $novo_status = ($_POST['status'] == 'Achado') ? 'Perdido' : 'Achado';
    mysqli_query($conexao, "UPDATE itens_achados SET status = '$novo_status' WHERE id = $id_item");
}

$resultado = mysqli_query($conexao, "
            SELECT itens_achados.*, categorias.nome AS categoria_nome
            FROM itens_achados
            LEFT JOIN categorias ON itens_achados.categoria_id = categorias.id
        ");
?>

<h2>Área do Funcionário</h2>
    <div style="text-align: center; margin-top: 15px;">
  <a href='cadastro_item.php'>Cadastrar Novo Objeto</a>
</div><br>

<p>Bem-vindo, <?php echo $_SESSION['nome']; ?>!</p>

<table border="1" cellpadding="10" cellspacing="0">
    <tr>
        <th>Foto</th>
        <th>Nome</th>
        <th>Categoria</th>
        <th>Local</th>
        <th>Data e Hora</th>
        <th>Status</th>
        <th>Ação</th>
    </tr>
    <?php while ($item = mysqli_fetch_assoc($resultado)) : ?>
    <tr>
        <td><img src="uploads/<?php echo $item['imagem']; ?>" alt="Foto" width="100"></td>
        <td><?php echo htmlspecialchars($item['nome_item']); ?></td>
        <td><?php echo htmlspecialchars($item['categoria_nome']); ?></td>
        <td><?php echo htmlspecialchars($item['local_sala']); ?></td>
        <td><?php echo htmlspecialchars($item['data_hora']); ?></td>
        <td><?php echo htmlspecialchars($item['status']); ?></td>
        <td>
            <form method="post">
                <input type="hidden" name="item_id" value="<?php echo $item['id']; ?>">
                <input type="hidden" name="status" value="<?php echo $item['status']; ?>">
                <button type="submit" name="mudar_status">Mudar para <?php echo ($item['status'] == 'Achado') ? 'Perdido' : 'Achado'; ?></button>
            </form>
        </td>
    </tr>
    <?php endwhile; ?>
</table>
<div style="text-align: center; margin-top: 15px;">
  <a href="includes/logout.php" style="color: blue;">Sair</a>
</div>
<?php include_once 'includes/footer.php'; ?>

</body>
</html>
